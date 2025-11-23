<?php

namespace app\actions;

use app\repositories\mongodb\UserActivitiesRepository;
use app\repositories\mongodb\UserActivityLogsRepository;
use app\repositories\mongodb\UsersRepository;
use Yii;

class NotifierActiveUsersAction
{
    public function handle()
    {
        $mysqlUsersIds = UserActivitiesRepository::getRecentUniqueUserIds();
        $mongodbUsersIds = UserActivityLogsRepository::getUsersWithAtLeastThreeViewsLast24Hours();

        foreach (UsersRepository::getBatchedUsers([
            'IN', 'id', array_unique(array_merge($mysqlUsersIds, $mongodbUsersIds))
        ]) as $user) {
            Yii::$app->mailer->compose()
                ->setFrom('noreply@example.com')
                ->setTo($user->email)
                ->setSubject('Тема листа')
                ->setTextBody('Текст листа')
                ->setHtmlBody('<p>HTML версія листа</p>')
                ->send();
        }
    }
}