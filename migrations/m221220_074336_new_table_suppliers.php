<?php

use dektrium\user\migrations\Migration;

/**
 * Class m221220_074336_new_table_suppliers
 */
class m221220_074336_new_table_suppliers extends Migration
{
    /**
     * @inheritdoc
     */
    public function Up()
    {
        $this->createTable('{{%suppliers}}', [
            'id' => $this->primaryKey(),
            'supplier_name' => $this->string(256)->null(),
            'mobile_number' =>  $this->string(256)->null(),
            'email' =>  $this->string(256)->null(),
            'contact_person_name' =>  $this->string(256)->null(),
            'contact_person_number'=> $this->string(256)->null(),
            'address' =>  $this->string(256)->null(),
            'remarks'=> $this->string(256)->null(),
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
        $this->dropTable('{{%suppliers}}');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221220_074336_new_table_suppliers cannot be reverted.\n";

        return false;
    }
    */
}
