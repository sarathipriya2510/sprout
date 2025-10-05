<?php

use dektrium\user\migrations\Migration;

/**
 * Class m220311_105407_new_table_blood_group
 */
class m220311_105407_new_table_blood_group extends Migration
{
    /**
     * @inheritdoc
     */
    public function Up()
    {
        $this->createTable('{{%blood_group}}', [
            'id' => $this->primaryKey(),
            'blood_group' => $this->string(256)->null(),
            'description' => $this->string(256)->null(),
            'created_by' => $this->integer()->null(),
            'created_on' => $this->datetime()->null(),
            'updated_by' => $this->integer()->null(),
            'updated_on' => $this->datetime()->null(),
                ], $this->tableOptions);
    }

    /**
     * @inheritdoc
     */
    public function safeDown()
    {
        $this->dropTable('{{%blood_group}}');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m220311_105407_new_table_blood_group cannot be reverted.\n";

        return false;
    }
    */
}
