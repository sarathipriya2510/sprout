<?php

use dektrium\user\migrations\Migration;

/**
 * Class m230731_060845_alter_table_company_info
 */
class m230731_060845_alter_table_company_info extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function Up()
    {
        $this->addColumn('{{%company_info}}','material_purchase_prefix',  $this->string(255)->null().' AFTER need_pettycash_transaction');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%company_info}}','material_purchase_prefix');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230731_060845_alter_table_company_info cannot be reverted.\n";

        return false;
    }
    */
}
