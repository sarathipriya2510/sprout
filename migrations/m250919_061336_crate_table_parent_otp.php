<?php

use dektrium\user\migrations\Migration;

class m250919_061336_crate_table_parent_otp extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%parent_app_otp}}', [
            'id' => $this->primaryKey(),
            'date' => $this->datetime()->null(),
            'student_id' => $this->integer()->null(),
            'message' => 'MEDIUMTEXT',
            'mobile_number' => $this->string(255)->null()
        ], $this->tableOptions);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%parent_app_otp}}');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m250919_061336_crate_table_parent_otp cannot be reverted.\n";

        return false;
    }
    */
}
