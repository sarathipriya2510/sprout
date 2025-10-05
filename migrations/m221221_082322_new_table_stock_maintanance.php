<?php

use dektrium\user\migrations\Migration;

/**
 * Class m221221_082322_new_table_stock_maintanance
 */
class m221221_082322_new_table_stock_maintanance extends Migration
{
    /**
     * @inheritdoc
     */
    public function Up()
    {
        $this->createTable('{{%stock_maintanance}}', [
            'id' => $this->primaryKey(),
            'academic_year_id' => $this->integer(11)->null(),
            'category_id' => $this->integer()->null(),
            'item_id' => $this->integer()->null(),
            'item_count' => $this->integer()->null(),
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
        $this->dropTable('{{%stock_maintanance}}');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221221_082322_new_table_stock_maintanance cannot be reverted.\n";

        return false;
    }
    */
}
