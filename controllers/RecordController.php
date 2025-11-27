<?php

namespace app\controllers;

use Yii;
use app\services\RecordService;

class RecordController extends ApiController
{
    private $recordService;

    public function init()
    {
        parent::init();
        $this->recordService = new RecordService();
    }

    public function actionIndex()
    {
        $user = $this->getAuthUser();
        if (!$user) return ['success' => false, 'message' => 'Unauthorized'];

        $records = $this->recordService->getUserRecords($user->id);
        return ['success' => true, 'data' => $records];
    }

    public function actionCreate()
    {
        $user = $this->getAuthUser();
        if (!$user) return ['success' => false, 'message' => 'Unauthorized'];

        return $this->recordService->createRecord($user->id, Yii::$app->request->post());
    }

    public function actionDelete($id)
    {
        $user = $this->getAuthUser();
        if (!$user) return ['success' => false, 'message' => 'Unauthorized'];

        return $this->recordService->deleteRecord($user->id, $id);
    }
}
