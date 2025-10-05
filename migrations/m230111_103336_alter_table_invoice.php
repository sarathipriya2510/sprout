<?php

use dektrium\user\migrations\Migration;

/**
 * Class m230111_103336_alter_table_invoice
 */
class m230111_103336_alter_table_invoice extends Migration
{
    /**
     * @inheritdoc
     */
    public function Up()
    {
        $this->addColumn('{{%invoice}}','special_program_student_id',  $this->integer(11)->null().' AFTER student_id');
        $this->addColumn('{{%invoice}}','special_program_fees_category',  $this->integer(11)->null().' AFTER fees_type');
        $this->addColumn('{{%invoice}}','payment_month',  $this->string(255)->null().' AFTER special_program_fees_category');
    }

    /**
     * @inheritdoc
     */
    public function safeDown()
    {
        $this->dropColumn('{{%invoice}}','special_program_student_id');
        $this->dropColumn('{{%invoice}}','special_program_fees_category');
        $this->dropColumn('{{%invoice}}','payment_month');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230111_103336_alter_table_invoice cannot be reverted.\n";

        return false;
    }
    */
}
