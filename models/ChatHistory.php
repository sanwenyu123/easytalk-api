<?php

namespace app\models;

use yii\db\ActiveRecord;

class ChatHistory extends ActiveRecord
{
    public static function tableName()
    {
        return 'chat_history';
    }

    public function rules()
    {
        return [
            [['user_id', 'scenario_id', 'role', 'content'], 'required'],
            [['user_id', 'created_at'], 'integer'],
            [['scenario_id', 'role', 'content'], 'string'],
        ];
    }
}
