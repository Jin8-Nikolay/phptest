<?php

namespace app\repositories\mongodb;

use app\models\mysql\UserActivities;

class UserActivitiesRepository
{
    public static function getRecentUniqueUserIds(): array
    {
        return UserActivities::find()
            ->select('user_id')
            ->distinct()
            ->where(['>=', 'created_at', date('Y-m-d H:i:s', strtotime('-24 hours'))])
            ->column();
    }
}
