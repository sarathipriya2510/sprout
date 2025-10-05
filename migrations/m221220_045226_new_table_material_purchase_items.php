<?php

use dektrium\user\migrations\Migration;

/**
 * Class m221220_045226_new_table_material_purchase_items
 */
class m221220_045226_new_table_material_purchase_items extends Migration
{
    /**
     * @inheritdoc
     */
    public function Up()
    {
        $this->createTable('{{%purchase_items}}', [
            'id' => $this->primaryKey(),
            'academic_year_id' => $this->integer(11)->null(),
            'purchase_master_id' => $this->integer()->null(),
            'purchase_date' => $this->timestamp()->null(),
            'received_date' => $this->timestamp()->null(),
            'category_id' => $this->integer()->null(),
            'item_id' => $this->integer()->null(),
            'description' => $this->string(256)->null(),
            'quantity' =>   $this->integer(11)->null(),           
            'price' => $this->decimal(19,4)->null(),
            'total_amount'=>$this->decimal(19,4)->null(),
            'created_by' => $this->integer(11)->null(),
            'created_on' => $this->timestamp()->null(),
            'updated_by' => $this->integer(11)->null(),
            'updated_on' => $this->timestamp()->null(),
                ], $this->tableOptions);
    }

    /**
     * @inheritdoc
     */
    public function safeDown()
    {
        $this->dropTable('{{%purchase_items}}');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221220_045226_new_table_material_purchase_items cannot be reverted.\n";

        return false;
    }
    */
}
