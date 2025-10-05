<?php

use dektrium\user\migrations\Migration;

/**
 * Class m220311_060019_new_table_grade_names
 */
class m220311_060019_new_table_grade_names extends Migration
{
    /**
     * @inheritdoc
     */
    public function Up()
    {
        $this->createTable('{{%grade_names}}', [
            'id' => $this->primaryKey(),
            'grade_name' => $this->string(256)->null(),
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
        $this->dropTable('{{%grade_names}}');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m220311_060019_new_table_grade_names cannot be reverted.\n";

        return false;
    }
    */
}
