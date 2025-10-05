<?php

use dektrium\user\migrations\Migration;

/**
 * Class m230727_153727_create_table_sibling
 */
class m230727_153727_create_table_sibling extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function Up()
    {
        $this->createTable('{{%sibling_enquiry}}', [
            'id' => $this->primaryKey(),
            'enquiry_date' =>$this->timestamp()->null(),
            'enquiry_id' =>$this->integer(11)->null(),
            'student_name' =>$this->string(255)->null(),
            'sibling_name' =>$this->string(255)->null(),
            'admission_for' =>$this->integer(11)->null(),
            'dob' =>$this->timestamp()->null(),
            'age' => $this->integer(11)->null(),
            'next_followup_date' => $this->timestamp()->null(),
            'enquiry_status' => $this->integer(11)->null(),
            'description' => $this->string(255)->null(),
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
        $this->dropTable('{{%sibling_enquiry}}');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230727_153727_create_table_sibling cannot be reverted.\n";

        return false;
    }
    */
}
