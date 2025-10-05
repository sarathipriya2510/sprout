<?php

use dektrium\user\migrations\Migration;

/**
 * Class m220314_115824_new_table_reference
 */
class m220314_115824_new_table_reference_type extends Migration
{
    /**
     * @inheritdoc
     */
    public function Up()
    {
        $this->createTable('{{%reference_type}}', [
            'id' => $this->primaryKey(),
            'reference_type' => $this->string(256)->null(),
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
        $this->dropTable('{{%reference_type}}');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m220314_115824_new_table_reference cannot be reverted.\n";

        return false;
    }
    */
}
