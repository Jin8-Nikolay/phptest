<?php

namespace app\repositories\mongodb;

use app\models\mysql\Users;
use yii\db\BatchQueryResult;

class UsersRepository
{
    public static function getBatchedUsers(array $condition): BatchQueryResult
    {
        return Users::find()->where($condition)->batch(500);
    }
}
