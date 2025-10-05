<?php

use dektrium\user\migrations\Migration;

/**
 * Class m220409_064610_new_table_invoice
 */
class m220409_064610_new_table_invoice extends Migration
{
    /**
     * @inheritdoc
     */
    public function Up()
    {
        $this->createTable('{{%invoice}}', [
            'id' => $this->primaryKey(),
            'invoice_master_id' => $this->integer()->null(),
            'student_id' => $this->integer(11)->null(),
            'course_id' => $this->integer(11)->null(),
            'invoice_date' => $this->datetime()->null(),
            'fees_type' => $this->integer()->null(),
            'description' => $this->string()->null(),
            'paid_amount' => $this->float()->null(),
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
        $this->dropTable('{{%invoice}}');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m220409_064610_new_table_invoice cannot be reverted.\n";

        return false;
    }
    */
}
