<?php

use dektrium\user\migrations\Migration;

/**
 * Class m230110_071907_new_table_special_course_names
 */
class m230110_071907_new_table_special_course_names extends Migration
{
    /**
     * @inheritdoc
     */
    public function Up()
    {
        $this->createTable('{{%special_program_names}}', [
            'id' => $this->primaryKey(),
            'special_program_name' => $this->string(256)->null(),
            'category' => $this->integer(11)->null(),
            'amount' => $this->float()->null(),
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
        $this->dropTable('{{%special_program_names}}');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230110_071907_new_table_special_course_names cannot be reverted.\n";

        return false;
    }
    */
}
