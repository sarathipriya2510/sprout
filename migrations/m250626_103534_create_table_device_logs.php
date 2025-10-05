<?php

// use yii\db\Migration;
use dektrium\user\migrations\Migration;


class m250626_103534_create_table_device_logs extends Migration
{
    
    /**
     * {@inheritdoc}
     */
    public function up()
    {
        $this->createTable('{{%device_logs}}', [
            'id' => $this->primaryKey(),
            'school_code' => $this->string(50)->null(),
            'student_id' => $this->integer()->null(),
            'phone_number' => $this->string(50)->null(),
            'device_token' => $this->string(255)->null(), 
            'created_by' => $this->integer()->null(),
            'created_on' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_by' => $this->integer()->null(),
            'updated_on' => $this->timestamp()->null(),
        ], $this->tableOptions);
    }


    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%device_logs}}');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m250626_075934_create_table_device_logs cannot be reverted.\n";

        return false;
    }
    */
}
