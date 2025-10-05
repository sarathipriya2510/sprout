<?php

use dektrium\user\migrations\Migration;

/**
 * Class m230721_103206_alter_table_transaction
 */
class m230721_103206_alter_table_transaction extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function Up()
    {
        $this->addColumn('{{%transaction}}','purchase_payment_id',  $this->string(256)->null().' AFTER document');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%transaction}}','purchase_payment_id');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230721_103206_alter_table_transaction cannot be reverted.\n";

        return false;
    }
    */
}
