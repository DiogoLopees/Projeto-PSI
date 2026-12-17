<?php

namespace common\models;

use yii\db\ActiveRecord;

class AuthAssignment extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%auth_assignment}}';
    }

}