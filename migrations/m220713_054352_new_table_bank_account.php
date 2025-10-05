<?php

use dektrium\user\migrations\Migration;

/**
 * Class m220713_054352_new_table_bank_account
 */
class m220713_054352_new_table_bank_account extends Migration
{
    /**
     * @inheritdoc
     */
    public function Up()
    {
        $this->createTable('{{%bank_account}}', [
            'id' => $this->primaryKey(),
            'account_holder_name' => $this->string(256)->null(),
            'account_number' => $this->integer(50)->null(),
            'opening_balance_date' =>$this->datetime()->null(),
            'opening_balance_amount' =>$this->float()->null(),
            'bank_name' => $this->string(256)->null(),
            'branch_name' => $this->string(256)->null(),
            'ifs_code' => $this->string(256)->null(),
            'upi_qr_code' => $this->string(256)->null(),
            'remarks' => $this->string(256)->null(),
            'delete_status' => $this->integer(11)->defaultValue(0),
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
        $this->dropTable('{{%bank_account}}');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m220713_054352_new_table_bank_account cannot be reverted.\n";

        return false;
    }
    */
}
