<?php

// use yii\db\Migration;
use dektrium\user\migrations\Migration;


class m250616_055546_create_table_mobile_api_logs extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function Up()
    {
        $this->createTable('{{%mobile_api_logs}}', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer(11)->null(),
            'url' => $this->text()->null(),
            'request_data' => $this->text()->null(),
            'response_data' => $this->text()->null(),
            'error_time' => $this->text()->null(),
            'created_by' => $this->integer(11)->null(),
            'created_on' => $this->timestamp()->null(),
            'updated_by' => $this->integer(11)->null(),
            'updated_on' => $this->timestamp()->null(),
        ], $this->tableOptions);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%mobile_api_logs}}');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m250616_055546_create_table_mobile_api_logs cannot be reverted.\n";

        return false;
    }
    */
}
