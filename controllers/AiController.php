<?php

namespace app\controllers;

use Yii;
use app\services\AiService;
use app\services\ChatHistoryService;

class AiController extends ApiController
{
    private $aiService;

    public function init()
    {
        parent::init();
        $this->aiService = new AiService();
    }

    public function actionChat()
    {
        $user = $this->getAuthUser();
        if (!$user) return ['success' => false, 'message' => 'Unauthorized'];

        $audioBase64 = Yii::$app->request->post('audioBase64');
        $scenario = Yii::$app->request->post('scenario');
        $difficulty = Yii::$app->request->post('difficulty');

        $apiKey = Yii::$app->params['geminiApiKey'];
        if (!$apiKey) return ['success' => false, 'message' => 'API Key not configured'];

        return $this->aiService->chat($user->id, $audioBase64, $scenario, $difficulty, $apiKey);
    }

    public function actionHistory()
    {
        $user = $this->getAuthUser();
        if (!$user) return ['success' => false, 'message' => 'Unauthorized'];

        $scenarioId = Yii::$app->request->get('scenarioId');
        if (!$scenarioId) return ['success' => false, 'message' => 'Scenario ID required'];

        $historyService = new ChatHistoryService();
        $history = $historyService->getHistory($user->id, $scenarioId);

        return ['success' => true, 'data' => $history];
    }

    public function actionTts()
    {
        $user = $this->getAuthUser();
        if (!$user) return ['success' => false, 'message' => 'Unauthorized'];

        $text = Yii::$app->request->post('text');
        $voiceName = Yii::$app->request->post('voiceName', 'Kore');

        $apiKey = Yii::$app->params['geminiApiKey'];
        if (!$apiKey) return ['success' => false, 'message' => 'API Key not configured'];

        return $this->aiService->tts($text, $voiceName, $apiKey);
    }
}
