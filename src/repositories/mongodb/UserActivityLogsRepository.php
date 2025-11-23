<?php

namespace app\repositories\mongodb;

use app\models\enums\UserAction;
use app\models\mongodb\UserActivityLogs;
use MongoDB\BSON\UTCDateTime;

class UserActivityLogsRepository
{
    public static function getUsersWithAtLeastThreeViewsLast24Hours(): array
    {
        $pipeline = [
            [
                '$match' => [
                    'action' => UserAction::VIEW_PRODUCT->value,
                    'created_at' => ['$gte' => new UTCDateTime((time() - 24 * 60 * 60) * 1000)],
                ]
            ],
            [
                '$group' => [
                    '_id' => '$user_id',
                    'viewCount' => ['$sum' => 1],
                ]
            ],
            ['$match' => ['viewCount' => ['$gte' => 3]]],
            ['$project' => ['user_id' => '$_id', '_id' => 0]],
        ];

        $result = UserActivityLogs::getCollection()->aggregate($pipeline);

        return array_map(fn($doc) => $doc['user_id'], iterator_to_array($result));
    }
}
