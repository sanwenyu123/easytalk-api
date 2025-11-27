<?php

namespace app\models;

use yii\db\ActiveRecord;

class Settings extends ActiveRecord
{
    public static function tableName()
    {
        return 'settings';
    }

    public function rules()
    {
        return [
            [['user_id'], 'required'],
            [['user_id'], 'integer'],
            [['difficulty', 'voice_name'], 'string'],
            [['playback_speed'], 'number'],
        ];
    }
}
