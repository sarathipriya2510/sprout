<?php

use dektrium\user\migrations\Migration;

/**
 * Class m221220_045215_new_table_material_purchase_master
 */
class m221220_045215_new_table_material_purchase_master extends Migration
{
    /**
     * @inheritdoc
     */
    public function Up()
    {
        $this->createTable('{{%material_purchase_master}}', [
            'id' => $this->primaryKey(),
            'academic_year_id' => $this->integer(11)->null(),
            'supplier_id' => $this->integer(11)->null(),
            'receipt_number' => $this->string(256),
            'purchase_date' => $this->timestamp()->null(),
            'received_date' => $this->timestamp()->null(),
            'order_status' => $this->string(256)->null(),
            'sub_total' => $this->decimal(19,4)->null(),
            'gst_amount'=> $this->decimal(19,4)->null(),
            'grand_total' => $this->decimal(19,4)->null(),
            'created_by' => $this->integer()->null(),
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
        $this->dropTable('{{%material_purchase_master}}');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221220_045215_new_table_material_purchase_master cannot be reverted.\n";

        return false;
    }
    */
}
