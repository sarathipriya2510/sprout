<?php

use dektrium\user\migrations\Migration;

/**
 * Class m220614_081322_new_table_student_course_names
 */
class m220614_081322_new_table_student_courses extends Migration
{
    /**
     * @inheritdoc
     */
    public function Up()
    {
        $this->createTable('{{%student_courses}}', [
            'id' => $this->primaryKey(),
            'student_id' => $this->integer(11)->null(),
            'joining_date' => $this->datetime()->null(),
            'academic_year' => $this->integer(11)->null(),
            'class' => $this->integer(11)->null(),
            'section' => $this->integer(11)->null(),
            'course_status' => $this->integer(11)->null(),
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
        $this->dropTable('{{%student_courses}}');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m220614_081322_new_table_student_course_names cannot be reverted.\n";

        return false;
    }
    */
}
