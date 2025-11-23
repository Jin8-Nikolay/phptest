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
        $ids = array_unique(array_merge(
            UserActivitiesRepository::getRecentUniqueUserIds(),
            UserActivityLogsRepository::getUsersWithAtLeastThreeViewsLast24Hours()
        ));

        if (empty($ids)) {
            return;
        }

        $template = Yii::$app->mailer->compose()
            ->setFrom('noreply@example.com')
            ->setSubject('Тема листа')
            ->setTextBody('Текст листа')
            ->setHtmlBody('<p>HTML версія листа</p>');

        foreach (UsersRepository::getBatchedUsers(['IN', 'id', $ids]) as $user) {
            $message = clone $template;
            $message->setTo($user->email)->send();
        }
    }
}
