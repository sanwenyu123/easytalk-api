<?php

namespace app\services;

use app\models\Record;

class RecordService
{
    public function getUserRecords($userId)
    {
        return Record::find()->where(['user_id' => $userId])->orderBy(['timestamp' => SORT_DESC])->all();
    }

    public function createRecord($userId, $data)
    {
        $model = new Record();
        $model->load($data, '');
        $model->user_id = $userId;
        $model->timestamp = time();

        // Check for duplicates
        $exists = Record::find()->where([
            'user_id' => $userId,
            'type' => $model->type,
            'content' => $model->content
        ])->exists();

        if ($exists) {
            return ['success' => false, 'message' => 'Already saved'];
        }

        if ($model->save()) {
            return ['success' => true, 'data' => $model];
        }
        return ['success' => false, 'errors' => $model->errors];
    }

    public function deleteRecord($userId, $id)
    {
        $model = Record::findOne(['id' => $id, 'user_id' => $userId]);
        if ($model) {
            $model->delete();
            return ['success' => true];
        }
        return ['success' => false, 'message' => 'Not found'];
    }
}
