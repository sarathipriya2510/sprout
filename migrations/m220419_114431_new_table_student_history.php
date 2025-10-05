<?php

use dektrium\user\migrations\Migration;

/**
 * Class m220419_114431_new_table_student_history
 */
class m220419_114431_new_table_student_history extends Migration
{
    /**
     * @inheritdoc
     */
    public function Up()
    {
        $this->createTable('{{%student_history}}', [
            'id' => $this->primaryKey(),
            'student_id' => $this->integer(11)->null(),
            'class' => $this->integer(11)->null(),
            'section' => $this->integer(11)->null(),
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
        $this->dropTable('{{%student_history}}');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m220419_114431_new_table_student_history cannot be reverted.\n";

        return false;
    }
    */
}
