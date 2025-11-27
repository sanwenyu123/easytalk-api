<?php

namespace app\services;

use app\models\Settings;

class SettingsService
{
    public function getSettings($userId)
    {
        $settings = Settings::findOne(['user_id' => $userId]);
        if (!$settings) {
            // Default settings
            return [
                'difficulty' => 'intermediate',
                'playbackSpeed' => 1.0,
                'voiceName' => 'Kore'
            ];
        }
        return [
            'difficulty' => $settings->difficulty,
            'playbackSpeed' => (float)$settings->playback_speed,
            'voiceName' => $settings->voice_name
        ];
    }

    public function updateSettings($userId, $data)
    {
        $settings = Settings::findOne(['user_id' => $userId]);
        if (!$settings) {
            $settings = new Settings();
            $settings->user_id = $userId;
        }

        if (isset($data['difficulty'])) $settings->difficulty = $data['difficulty'];
        if (isset($data['playbackSpeed'])) $settings->playback_speed = $data['playbackSpeed'];
        if (isset($data['voiceName'])) $settings->voice_name = $data['voiceName'];

        if ($settings->save()) {
            return ['success' => true];
        }
        return ['success' => false, 'errors' => $settings->errors];
    }
}
