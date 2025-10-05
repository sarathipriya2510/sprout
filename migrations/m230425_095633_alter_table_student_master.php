<?php

use dektrium\user\migrations\Migration;

/**
 * Class m230425_095633_alter_table_student_master
 */
class m230425_095633_alter_table_student_master extends Migration
{
    /**
     * @inheritdoc
     */
    public function Up()
    {
        $this->addColumn('{{%student_master}}','academic_year',  $this->integer(11)->null().' AFTER id');
    }

    /**
     * @inheritdoc
     */
    public function safeDown()
    {
        $this->dropColumn('{{%student_master}}','academic_year');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230425_095633_alter_table_student_master cannot be reverted.\n";

        return false;
    }
    */
}
