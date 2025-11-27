<?php

namespace app\services;

use app\models\ChatHistory;

class ChatHistoryService
{
    public function saveMessage($userId, $scenarioId, $role, $content)
    {
        $model = new ChatHistory();
        $model->user_id = $userId;
        $model->scenario_id = $scenarioId;
        $model->role = $role;
        $model->content = $content;
        $model->created_at = time();
        return $model->save();
    }

    public function getHistory($userId, $scenarioId)
    {
        return ChatHistory::find()
            ->where(['user_id' => $userId, 'scenario_id' => $scenarioId])
            ->orderBy(['created_at' => SORT_ASC])
            ->all();
    }
}
