<?php

use dektrium\user\migrations\Migration;

/**
 * Class m220415_111028_new_table_parties
 */
class m220415_111028_new_table_parties extends Migration
{
    /**
     * @inheritdoc
     */
    public function Up()
    {
        $this->createTable('{{%parties}}', [
            'id' => $this->primaryKey(),
            'party_name' => $this->string(256)->null(),
            'email' => $this->string(256)->null(),
            'phone_number' =>  $this->string(256)->null(),
            'gst_no' => $this->string(256)->null(),
            'address' => $this->string(256)->null(),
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
        $this->dropTable('{{%parties}}');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m220415_111028_new_table_parties cannot be reverted.\n";

        return false;
    }
    */
}
