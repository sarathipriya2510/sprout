<?php

use dektrium\user\migrations\Migration;

/**
 * Class m221229_055545_new_table_capital
 */
class m221229_055545_new_table_capital extends Migration
{
    /**
     * @inheritdoc
     */
    public function Up()
    {
        $this->createTable('{{%capital}}', [
            'id' => $this->primaryKey(),
            'party_id' => $this->integer(11)->null(),
            'payment_mode' => $this->integer(11)->null(),
            'transaction_date' =>  $this->timestamp()->null(),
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
        $this->dropTable('{{%capital}}');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221229_055545_new_table_capital cannot be reverted.\n";

        return false;
    }
    */
}
