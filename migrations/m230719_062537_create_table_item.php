<?php

use dektrium\user\migrations\Migration;

/**
 * Class m230719_062537_create_table_item
 */
class m230719_062537_create_table_item extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function Up()
    {
        $this->createTable('{{%item}}', [
            'id' => $this->primaryKey(),
            'item' =>$this->string(256)->null(),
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
        $this->dropTable('{{%item}}');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230719_062537_create_table_item cannot be reverted.\n";

        return false;
    }
    */
}
