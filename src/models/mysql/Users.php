<?php

namespace app\models\mysql;

use yii\db\ActiveRecord;

class Users extends ActiveRecord
{
    public int $id;
    public string $email;
    public bool $is_active;

    public static function tableName(): string
    {
        return 'users';
    }
}
