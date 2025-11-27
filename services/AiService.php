<?php

namespace app\services;

use Yii;

class AiService
{
    private $apiUrl = 'https://generativelanguage.googleapis.com/v1beta/models/';
    private $chatHistoryService;

    public function __construct()
    {
        $this->chatHistoryService = new ChatHistoryService();
    }

    public function chat($userId, $audioBase64, $scenario, $difficulty, $apiKey)
    {
        // Using gemini-2.0-flash as it is a standard model
        $model = 'gemini-2.0-flash';
        $url = $this->apiUrl . $model . ':generateContent?key=' . $apiKey;

        $systemInstruction = "Role: English Tutor. Context: {$scenario}. Diff: {$difficulty}. Task: 1. Transcribe audio. 2. Reply in English. Constraint: Reply MUST be < 30 words. Simple grammar. Keep conversation going. Format: JSON only.";

        $payload = [
            'contents' => [
                [
                    'parts' => [
                        ['inlineData' => ['mimeType' => 'audio/webm', 'data' => $audioBase64]],
                        ['text' => 'Output JSON: { "transcription": "...", "reply": "..." }']
                    ]
                ]
            ],
            'generationConfig' => [
                'responseMimeType' => 'application/json',
                'responseSchema' => [
                    'type' => 'OBJECT',
                    'properties' => [
                        'transcription' => ['type' => 'STRING'],
                        'reply' => ['type' => 'STRING']
                    ],
                    'required' => ['transcription', 'reply']
                ]
            ]
        ];

        $payload['systemInstruction'] = ['parts' => [['text' => $systemInstruction]]];

        $response = $this->makeRequest($url, $payload);
        if (!$response) return ['success' => false, 'message' => 'Gemini API failed'];

        $responseData = json_decode($response, true);

        if (isset($responseData['error'])) {
            return ['success' => false, 'message' => $responseData['error']['message']];
        }

        $text = $responseData['candidates'][0]['content']['parts'][0]['text'] ?? null;

        if ($text) {
            $data = json_decode($text, true);

            // Save history
            $this->chatHistoryService->saveMessage($userId, $scenario, 'user', $data['transcription']);
            $this->chatHistoryService->saveMessage($userId, $scenario, 'bot', $data['reply']);

            return ['success' => true, 'data' => $data];
        }
        return ['success' => false, 'message' => 'Invalid response from AI'];
    }

    public function tts($text, $voiceName, $apiKey)
    {
        // Use experimental model for Audio generation features
        $model = 'gemini-2.5-flash-preview-tts';
        $url = $this->apiUrl . $model . ':generateContent?key=' . $apiKey;

        $payload = [
            'contents' => [['parts' => [['text' => $text]]]],
            'generationConfig' => [
                'responseModalities' => ['AUDIO'],
                'speechConfig' => [
                    'voiceConfig' => [
                        'prebuiltVoiceConfig' => ['voiceName' => $voiceName]
                    ]
                ]
            ]
        ];

        $response = $this->makeRequest($url, $payload);
        if (!$response) return ['success' => false, 'message' => 'Gemini API failed'];

        $responseData = json_decode($response, true);

        if (isset($responseData['error'])) {
            return ['success' => false, 'message' => $responseData['error']['message']];
        }

        $base64Audio = $responseData['candidates'][0]['content']['parts'][0]['inlineData']['data'] ?? null;

        if ($base64Audio) {
            return ['success' => true, 'audioBase64' => $base64Audio];
        }
        return ['success' => false, 'message' => 'No audio generated'];
    }

    private function makeRequest($url, $data)
    {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);

        // Disable SSL verification for development/proxy compatibility
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            Yii::error('Curl error: ' . curl_error($ch));
            return null;
        }

        curl_close($ch);
        return $response;
    }
}
