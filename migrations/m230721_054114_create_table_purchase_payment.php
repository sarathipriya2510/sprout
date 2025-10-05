<?php

use dektrium\user\migrations\Migration;

/**
 * Class m230721_054114_create_table_purchase_payment
 */
class m230721_054114_create_table_purchase_payment extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function Up()
    {
        $this->createTable('{{%purchase_payment}}', [
            'id' => $this->primaryKey(),
            'purchase_master_id' =>$this->integer(11)->null(),
            'payment_date' =>$this->timestamp()->null(),
            'payment_mode' =>$this->integer(11)->null(),
            'payment_ref_no' =>$this->string(256)->null(),
            'bank_account_id' =>$this->integer(11)->null(),
            'paid_amount' =>$this->float()->null(),
            'description' => $this->string(256)->null(),
            'created_by' => $this->integer(11)->null(),
            'created_on' => $this->timestamp()->null(),
            'updated_by' => $this->integer(11)->null(),
            'updated_on' => $this->timestamp()->null(),
        ], $this->tableOptions);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%purchase_payment}}');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230721_054114_create_table_purchase_payment cannot be reverted.\n";

        return false;
    }
    */
}
