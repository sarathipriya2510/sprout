<?php

use dektrium\user\migrations\Migration;

/**
 * Class m230526_102955_alter_table_transaction
 */
class m230526_102955_alter_table_transaction extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function Up()
    {
        $this->addColumn('{{%transaction}}','document',  $this->string(256)->null().' AFTER total_amount');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%transaction}}','document');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230526_102955_alter_table_transaction cannot be reverted.\n";

        return false;
    }
    */
}
