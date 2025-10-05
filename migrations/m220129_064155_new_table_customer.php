<?php

use dektrium\user\migrations\Migration;

/**
 * Class m220129_064155_new_table_customer
 */
class m220129_064155_new_table_customer extends Migration
{
    /**
     * @inheritdoc
     */
    public function Up()
    {
        $this->createTable('{{%customer}}', [
            'id' => $this->primaryKey(),
            'customer_code' => $this->string(256)->notNull(),
            'customer_name' => $this->string(256)->notNull(),
            'contact_person_name' => $this->string(256),
            'mobile_number' => $this->string(20),
            'gst_number' => $this->string(20),
            'address' => $this->string(256),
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
        $this->dropTable('{{%customer}}');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m220129_064155_new_table_customer cannot be reverted.\n";

        return false;
    }
    */
}
