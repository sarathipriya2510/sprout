<?php

use dektrium\user\migrations\Migration;

/**
 * Class m230425_080433_alter_table_invoice_items
 */
class m230425_080433_alter_table_invoice_items extends Migration
{
    /**
     * @inheritdoc
     */
    public function Up()
    {
        $this->addColumn('{{%invoice}}','academic_year',  $this->integer(11)->null().' AFTER id');
    }

    /**
     * @inheritdoc
     */
    public function safeDown()
    {
        $this->dropColumn('{{%invoice}}','academic_year');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230425_080433_alter_table_invoice_items cannot be reverted.\n";

        return false;
    }
    */
}
