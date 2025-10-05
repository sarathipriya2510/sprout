<?php

use dektrium\user\migrations\Migration;

/**
 * Class m230425_080302_alter_table_invoice_master
 */
class m230425_080302_alter_table_invoice_master extends Migration
{
    /**
     * @inheritdoc
     */
    public function Up()
    {
        $this->addColumn('{{%invoice_master}}','academic_year',  $this->integer(11)->null().' AFTER id');
    }

    /**
     * @inheritdoc
     */
    public function safeDown()
    {
        $this->dropColumn('{{%invoice_master}}','academic_year');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230425_080302_alter_table_invoice_master cannot be reverted.\n";

        return false;
    }
    */
}
