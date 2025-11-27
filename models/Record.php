<?php

namespace app\models;

use yii\db\ActiveRecord;

class Record extends ActiveRecord
{
    public static function tableName()
    {
        return 'record';
    }

    public function rules()
    {
        return [
            [['user_id', 'type', 'content'], 'required'],
            [['user_id', 'timestamp'], 'integer'],
            [['type', 'content', 'source_scenario'], 'string'],
        ];
    }
}
