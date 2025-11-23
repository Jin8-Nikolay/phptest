<?php

use yii\db\Migration;

class m251123_132232_create_user_activities_mysql extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('user_activities', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->notNull(),
            'activity_type' => "ENUM('banner_click','promo_view','message_read') NOT NULL",
            'activity_data' => $this->text(),
            'created_at' => $this->dateTime()->notNull(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('user_activities');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m251123_132232_create_user_activities_mysql cannot be reverted.\n";

        return false;
    }
    */
}
