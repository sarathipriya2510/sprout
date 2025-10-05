<?php

use dektrium\user\migrations\Migration;

/**
 * Class m230111_113944_new_table_special_program_fees_category
 */
class m230111_113944_new_table_special_program_fees_category extends Migration
{
    /**
     * @inheritdoc
     */
    public function Up()
    {
        $this->createTable('{{%special_program_fees_category}}', [
            'id' => $this->primaryKey(),
            'fees_category' => $this->string(256)->null(),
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
        $this->dropTable('{{%special_program_fees_category}}');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230111_113944_new_table_special_program_fees_category cannot be reverted.\n";

        return false;
    }
    */
}
