<?php

use dektrium\user\migrations\Migration;

/**
 * Class m241110_143234_alter_table_student_courses
 */
class m241110_143234_alter_table_student_courses extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function Up()
    {
        $this->addColumn('{{%student_courses}}','is_new_student',  $this->integer(11)->defaultValue(1).' AFTER id');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%student_courses}}','is_new_student');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m241110_143234_alter_table_student_courses cannot be reverted.\n";

        return false;
    }
    */
}
