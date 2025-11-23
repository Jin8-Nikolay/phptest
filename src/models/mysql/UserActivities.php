<?php

namespace app\models\mysql;

use app\models\enums\UserActivityType;
use yii\db\ActiveRecord;

class UserActivities extends ActiveRecord
{
    public int $id;
    public int $user_id;
    public UserActivityType $activity_type;
    public string $activity_data;
    public string $created_at;

    public static function tableName(): string
    {
        return 'user_activities';
    }
}
