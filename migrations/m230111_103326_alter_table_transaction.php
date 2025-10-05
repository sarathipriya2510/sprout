<?php

use dektrium\user\migrations\Migration;

/**
 * Class m230111_103326_alter_table_transaction
 */
class m230111_103326_alter_table_transaction extends Migration
{
    /**
     * @inheritdoc
     */
    public function Up()
    {
        $this->addColumn('{{%transaction}}','special_program_student_id',  $this->integer(11)->null().' AFTER student_id');
    }

    /**
     * @inheritdoc
     */
    public function safeDown()
    {
        $this->dropColumn('{{%transaction}}','special_program_student_id');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230111_103326_alter_table_transaction cannot be reverted.\n";

        return false;
    }
    */
}
