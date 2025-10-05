<?php

use dektrium\user\migrations\Migration;

/**
 * Class m230717_100703_create_new_table_item_category
 */
class m230717_100703_create_new_table_item_category extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function Up()
    {
        $this->createTable('{{%category}}', [
            'id' => $this->primaryKey(),
            'category' =>$this->string(256)->null(),
            'description' => $this->string(256)->null(),
            'created_by' => $this->integer()->null(),
            'created_on' => $this->timestamp()->null(),
            'updated_by' => $this->integer()->null(),
            'updated_on' => $this->timestamp()->null(),
        ], $this->tableOptions);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%category}}');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230717_100703_create_new_table_item_category cannot be reverted.\n";

        return false;
    }
    */
}
