<?php

use dektrium\user\migrations\Migration;

/**
 * Class m221219_100214_new_table_materials
 */
class m221219_100214_new_table_materials extends Migration
{
    /**
     * @inheritdoc
     */
    public function Up()
    {
        $this->createTable('{{%materials}}', [
            'id' => $this->primaryKey(),
            'material_name' => $this->string(256)->null(),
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
        $this->dropTable('{{%materials}}');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221219_100214_new_table_materials cannot be reverted.\n";

        return false;
    }
    */
}
