<?php

use dektrium\user\migrations\Migration;

/**
 * Class m230329_050023_alter_table_company_information
 */
class m230329_050023_alter_table_company_information extends Migration
{
    /**
     * @inheritdoc
     */
    public function Up()
    {
        $this->addColumn('{{%company_info}}','need_pettycash_transaction',  $this->integer(11)->null().' AFTER gst_no');
    }

    /**
     * @inheritdoc
     */
    public function safeDown()
    {
        $this->dropColumn('{{%company_info}}','need_pettycash_transaction');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230329_050023_alter_table_company_information cannot be reverted.\n";

        return false;
    }
    */
}
