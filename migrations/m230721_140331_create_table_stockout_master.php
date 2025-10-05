<?php

use dektrium\user\migrations\Migration;

/**
 * Class m230721_140331_create_table_stockout_master
 */
class m230721_140331_create_table_stockout_master extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function Up()
    {
        $this->createTable('{{%stockout_master}}', [
            'id' => $this->primaryKey(),
            'stockout_date' =>$this->timestamp()->null(),
            'class_id' =>$this->integer(11)->null(),
            'section_id' =>$this->integer(11)->null(),
            'student_id' =>$this->integer(11)->null(),
            'academic_year_id' =>$this->integer(11)->null(),
            'description' => $this->string(256)->null(),
            'created_by' => $this->integer(11)->null(),
            'created_on' => $this->timestamp()->null(),
            'updated_by' => $this->integer(11)->null(),
            'updated_on' => $this->timestamp()->null(),
        ], $this->tableOptions);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%stockout_master}}');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230721_140331_create_table_stockout_master cannot be reverted.\n";

        return false;
    }
    */
}
