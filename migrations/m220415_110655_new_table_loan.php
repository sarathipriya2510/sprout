<?php

use dektrium\user\migrations\Migration;

/**
 * Class m220415_110655_new_table_loan
 */
class m220415_110655_new_table_loan extends Migration
{
    /**
     * @inheritdoc
     */
    public function Up()
    {
        $this->createTable('{{%loan}}', [
            'id' => $this->primaryKey(),
            'party_id' => $this->integer(11)->null(),
            'payment_mode' => $this->integer(11)->null(),
            'transaction_date' =>  $this->timestamp()->null(),
            'loan_number' => $this->string(256)->null(),
            'total_amount' =>  $this->float()->notNull(),
            'payment_reference_number' => $this->string(256)->null(),
            'bank_name' => $this->string(256)->null(),
            'remarks' => $this->string(256)->null(),
            'created_by' => $this->integer()->null(),
            'created_on' => $this->datetime()->null(),
            'updated_by' => $this->integer()->null(),
            'updated_on' => $this->datetime()->null(),
                ], $this->tableOptions);
    }

    /**
     * @inheritdoc
     */
    public function safeDown()
    {
        $this->dropTable('{{%loan}}');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m220415_110655_new_table_loan cannot be reverted.\n";

        return false;
    }
    */
}
