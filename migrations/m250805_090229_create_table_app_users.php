<?php

use dektrium\user\migrations\Migration;

class m250805_090229_create_table_app_users extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
          $this->createTable('{{%app_users}}', [
            'id' => $this->primaryKey(),
            'user_id' => $this->string(255)->null(),
            'password' => $this->string(255)->null(),
            'employee_id' => $this->integer(11)->null(),
            'role' => $this->integer(11)->defaultValue(1),
            'reset_password' => $this->integer(11)->defaultValue(1),
            'status' =>  $this->integer(11)->defaultValue(1),
            'created_by' => $this->integer(11)->null(),
            'created_on' => $this->datetime()->null(),
            'updated_by' => $this->integer(11)->null(),
            'updated_on' => $this->datetime()->null(),
                ], $this->tableOptions);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
         $this->dropTable('{{%app_users}}');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m250805_090229_create_table_app_users cannot be reverted.\n";

        return false;
    }
    */
}
