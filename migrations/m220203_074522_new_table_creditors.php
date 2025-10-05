<?php

use dektrium\user\migrations\Migration;

/**
 * Class m220203_074522_new_table_creditors
 */
class m220203_074522_new_table_creditors extends Migration
{
    /**
     * @inheritdoc
     */
    public function Up()
    {
        $this->createTable('{{%creditors}}', [
            'id' => $this->primaryKey(),
            'customer_id'=> $this->integer(11)->null(),
            'invoice_id'=> $this->integer(11)->null(),
            'transaction_date' =>  $this->timestamp()->null(),
            'total_amount' =>  $this->float()->notNull(),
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
        $this->dropTable('{{%creditors}}');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m220203_074522_new_table_creditors cannot be reverted.\n";

        return false;
    }
    */
}
