<?php

use dektrium\user\migrations\Migration;

/**
 * Class m241210_094128_alter_table_students_courses
 */
class m241210_094128_alter_table_students_courses extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function Up()
    {
        $this->addColumn('{{%student_master}}','have_sibling',  $this->integer(11)->defaultValue(2).' AFTER father_occupation');
        $this->addColumn('{{%student_master}}','sibling',  $this->integer(11)->null(2).' AFTER have_sibling');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%student_master}}','have_sibling');
        $this->dropColumn('{{%student_master}}','sibling');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m241210_094128_alter_table_students_courses cannot be reverted.\n";

        return false;
    }
    */
}
