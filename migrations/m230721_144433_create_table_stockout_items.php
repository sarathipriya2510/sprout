<?php

use dektrium\user\migrations\Migration;

/**
 * Class m230721_144433_create_table_stockout_items
 */
class m230721_144433_create_table_stockout_items extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function Up()
    {
        $this->createTable('{{%stockout_items}}', [
            'id' => $this->primaryKey(),
            'stockout_date' =>$this->timestamp()->null(),
            'stockout_master_id' =>$this->integer(11)->null(),
           
            'item_id' =>$this->integer(11)->null(),
            'academic_year_id' =>$this->integer(11)->null(),
            'quantity' => $this->integer(11)->null(),
            'created_by' => $this->integer(11)->null(),
            'created_on' => $this->timestamp()->null(),
            'updated_by' => $this->integer(11)->null(),
            'updated_on' => $this->timestamp()->null(),
        ], $this->tableOptions);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%stockout_items}}');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230721_144433_create_table_stockout_items cannot be reverted.\n";

        return false;
    }
    */
}
