<?php

use dektrium\user\migrations\Migration;

/**
 * Class m220311_071543_new_table_fees_type
 */
class m220311_071543_new_table_fees_type extends Migration
{
    /**
     * @inheritdoc
     */
    public function Up()
    {
        $this->createTable('{{%fees_type}}', [
            'id' => $this->primaryKey(),
            'fees_type' => $this->string(256)->null(),
            'description' => $this->string(256)->null(),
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
        $this->dropTable('{{%fees_type}}');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m220311_071543_new_table_fees_type cannot be reverted.\n";

        return false;
    }
    */
}
