<?php

use dektrium\user\migrations\Migration;

/**
 * Class m230111_103357_alter_table_invoice_master
 */
class m230111_103357_alter_table_invoice_master extends Migration
{
    /**
     * @inheritdoc
     */
    public function Up()
    {
        $this->addColumn('{{%invoice_master}}','special_program_student_id',  $this->integer(11)->null().' AFTER student_id');
    }

    /**
     * @inheritdoc
     */
    public function safeDown()
    {
        $this->dropColumn('{{%invoice_master}}','special_program_student_id');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230111_103357_alter_table_invoice_master cannot be reverted.\n";

        return false;
    }
    */
}
