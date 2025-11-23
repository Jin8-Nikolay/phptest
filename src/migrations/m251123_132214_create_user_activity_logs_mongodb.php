<?php

use yii\mongodb\Migration;

class m251123_132214_create_user_activity_logs_mongodb extends Migration
{
    public function up()
    {
        $this->createCollection('user_activity_logs');
    }

    public function down()
    {
        $this->dropCollection('user_activity_logs');
    }
}
