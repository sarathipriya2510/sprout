<?php

use dektrium\user\migrations\Migration;

/**
 * Class m220312_103318_new_table_academic
 */
class m220312_103318_new_table_academic_year extends Migration
{
    /**
     * @inheritdoc
     */
    public function Up()
    {
        $this->createTable('{{%academic_year}}', [
            'id' => $this->primaryKey(),
            'academic_year' => $this->string(256)->null(),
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
        $this->dropTable('{{%academic_year}}');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m220312_103318_new_table_academic cannot be reverted.\n";

        return false;
    }
    */
}
