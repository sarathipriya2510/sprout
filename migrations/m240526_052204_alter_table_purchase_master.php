<?php

use dektrium\user\migrations\Migration;

/**
 * Class m240526_052204_alter_table_purchase_master
 */
class m240526_052204_alter_table_purchase_master extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function Up()
    {
        $this->addColumn('{{%material_purchase_master}}','remarks',  $this->text()->null().' AFTER supplier_id');
        $this->addColumn('{{%material_purchase_master}}','gst_type',  $this->integer(11)->defaultValue(2).' AFTER remarks');
        $this->addColumn('{{%material_purchase_master}}','discount',   $this->decimal(19,4)->null().' AFTER gst_amount');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
       
        $this->dropColumn('{{%material_purchase_master}}','remarks');
        
        $this->dropColumn('{{%material_purchase_master}}','gst_type');
        
        $this->dropColumn('{{%material_purchase_master}}','discount');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m240526_052204_alter_table_purchase_master cannot be reverted.\n";

        return false;
    }
    */
}
