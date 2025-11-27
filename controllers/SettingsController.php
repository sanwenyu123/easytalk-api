<?php

namespace app\controllers;

use Yii;
use app\services\SettingsService;

class SettingsController extends ApiController
{
    private $settingsService;

    public function init()
    {
        parent::init();
        $this->settingsService = new SettingsService();
    }

    public function actionView()
    {
        $user = $this->getAuthUser();
        if (!$user) return ['success' => false, 'message' => 'Unauthorized'];

        return ['success' => true, 'data' => $this->settingsService->getSettings($user->id)];
    }

    public function actionUpdate()
    {
        $user = $this->getAuthUser();
        if (!$user) return ['success' => false, 'message' => 'Unauthorized'];

        return $this->settingsService->updateSettings($user->id, Yii::$app->request->post());
    }
}
