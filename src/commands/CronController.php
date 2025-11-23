<?php

namespace app\commands;

use app\actions\NotifierActiveUsersAction;
use yii\console\Controller;

class CronController extends Controller
{
    public function actionNotifierActiveUsers(): void
    {
        (new NotifierActiveUsersAction())->handle();
    }
}
