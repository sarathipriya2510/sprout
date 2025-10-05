<?php

use dektrium\user\migrations\Migration;

/**
 * Class m220323_063708_new_table_transaction
 */
class m220323_063708_new_table_transaction extends Migration
{
    /**
     * @inheritdoc
     */
    public function Up()
    {
        $this->createTable('{{%transaction}}', [
            'id' => $this->primaryKey(),
            'type' =>$this->integer()->null(), //1-credit ,2-debit
            'academic_year' =>$this->integer(11)->null(),
            'source_type'=> $this->integer()->null(),
            'transaction_type'=> $this->integer()->null(),
            'payment_mode' => $this->integer()->null(),
            'transaction_date'=> $this->datetime()->null(),
            'bank_id' => $this->integer()->null(),
            'student_id' => $this->integer()->null(),
            'invoice_id' => $this->integer()->null(),
            'expense_category_id' => $this->integer()->null(),
            'loan_id' => $this->integer()->null(),
            'party_id' => $this->integer()->null(),
            'employee_id' => $this->integer()->null(),
            'amount' => $this->float()->null(),
            'tax_amount' => $this->float()->null(),
            'total_amount' => $this->float()->null(),
            'bank_name' => $this->string(256)->null(),
            'payment_reference_number' => $this->string(256)->null(),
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
        $this->dropTable('{{%transaction}}');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m220323_063708_new_table_transaction cannot be reverted.\n";

        return false;
    }
    */
}
