<?php

use dektrium\user\migrations\Migration;

/**
 * Class m220802_072341_new_table_designation
 */
class m220802_072341_new_table_designation extends Migration
{
    /**
     * @inheritdoc
     */
    public function Up()
    {
        $this->createTable('{{%designation}}', [
            'id' => $this->primaryKey(),
            'designation' => $this->string(256)->null(),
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
        $this->dropTable('{{%designation}}');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m220802_072341_new_table_designation cannot be reverted.\n";

        return false;
    }
    */
}
