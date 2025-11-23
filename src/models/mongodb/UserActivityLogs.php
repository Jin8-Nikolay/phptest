<?php

namespace app\models\mongodb;

use app\models\enums\UserAction;
use yii\mongodb\ActiveRecord;

class UserActivityLogs extends ActiveRecord
{
    public int $user_id;
    public UserAction $action;
    public string $created_at;
}
