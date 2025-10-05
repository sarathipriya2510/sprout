<?php

use dektrium\user\migrations\Migration;

/**
 * Class m220331_052426_new_table_invoice
 */
class m220331_052426_new_table_invoice_master extends Migration
{
    /**
     * @inheritdoc
     */
    public function Up()
    {
        $this->createTable('{{%invoice_master}}', [
            'id' => $this->primaryKey(),
            'invoice_date' => $this->datetime()->null(),
            'invoice_number' => $this->string(256)->null(),
            'payment_mode' => $this->integer()->null(),
            'student_id' => $this->integer()->null(),
            'class' => $this->integer()->null(),
            'section' => $this->integer()->null(),
            'sub_total' => $this->float()->null(),
            'discount' => $this->float()->null(),
            'fine_amount' => $this->float()->null(),
            'total_amount' => $this->float()->null(),
            'created_by' => $this->integer(11)->null(),
            'created_on' => $this->datetime()->null(),
            'updated_by' => $this->integer(11)->null(),
            'updated_on' => $this->datetime()->null(),
                ], $this->tableOptions);
    }

    /**
     * @inheritdoc
     */
    public function safeDown()
    {
        $this->dropTable('{{%invoice_master}}');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m220331_052426_new_table_invoice cannot be reverted.\n";

        return false;
    }
    */
}
