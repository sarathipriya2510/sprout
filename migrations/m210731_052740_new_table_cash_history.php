<?php

use dektrium\user\migrations\Migration;

/**
 * Class m210731_052740_new_table_cash_history
 */
class m210731_052740_new_table_cash_history extends Migration
{
    /**
     * @inheritdoc
     */
    public function Up()
    {
        $this->createTable('{{%cash_history}}', [
            'id' => $this->primaryKey(),
            'transaction_date'=> $this->date()->null(),
            'total_amount' => $this->integer(11)->null(),
            'transfer_amount' => $this->integer(11)->null(),
            'transfer_type' => $this->integer(11)->null(),
            'bank_id' => $this->integer(11)->null(),
            'created_by' => $this->integer()->notNull(),
            'created_on' => $this->timestamp()->null(),
            'updated_by' => $this->string(50)->null(),
            'updated_on' => $this->timestamp()->null(),
        ], $this->tableOptions);
    }

    /**
     * @inheritdoc
     */
    public function safeDown()
    {
        $this->dropTable('{{%cash_history}}');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m210731_052740_new_table_cash_history cannot be reverted.\n";

        return false;
    }
    */
}
