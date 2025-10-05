<?php

use dektrium\user\migrations\Migration;

/**
 * Class m230325_190546_new_table_credit_account_details
 */
class m230325_190546_new_table_credit_account_details extends Migration
{
    /**
     * @inheritdoc
     */
    public function Up()
    {
        $this->createTable('{{%credit_transaction}}', [
            'id' => $this->primaryKey(),
            'academic_year' =>$this->integer(11)->null(),
            'transaction_date'=> $this->datetime()->null(),
            'party_id' => $this->integer(11)->null(),
            'total_amount' => $this->float()->null(),
            'document' => $this->string(256)->null(),
            'remarks' => $this->string(256)->null(),
            'created_by' => $this->integer()->null(),
            'created_on' => $this->timestamp()->null(),
            'updated_by' => $this->integer()->null(),
            'updated_on' => $this->timestamp()->null(),
        ], $this->tableOptions);
    }

    /**
     * @inheritdoc
     */
    public function safeDown()
    {
        $this->dropTable('{{%credit_transaction}}');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230325_190546_new_table_credit_account_details cannot be reverted.\n";

        return false;
    }
    */
}
