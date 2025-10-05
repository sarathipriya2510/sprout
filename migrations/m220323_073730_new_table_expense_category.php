<?php

use dektrium\user\migrations\Migration;

/**
 * Class m220323_073730_new_table_expense_category
 */
class m220323_073730_new_table_expense_category extends Migration
{
    /**
     * @inheritdoc
     */
    public function Up()
    {
        $this->createTable('{{%expense_category}}', [
            'id' => $this->primaryKey(),
            'expense_category' => $this->string(256)->null(),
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
        $this->dropTable('{{%expense_category}}');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m220323_073730_new_table_expense_category cannot be reverted.\n";

        return false;
    }
    */
}
