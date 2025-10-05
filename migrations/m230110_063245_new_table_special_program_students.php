<?php

use dektrium\user\migrations\Migration;

/**
 * Class m230110_063245_new_table_special_program_students
 */
class m230110_063245_new_table_special_program_students extends Migration
{
    /**
     * @inheritdoc
     */
    public function Up()
    {
        $this->createTable('{{%special_program_students}}', [
            'id' => $this->primaryKey(),
            'academic_year' => $this->integer(11)->null(),
            'admission_date' => $this->datetime()->null(),
            'admission_no' => $this->string(256)->null(),
            'student_name' => $this->string(256)->null(),
            'gender' => $this->integer(11)->null(),
            'class_id' => $this->integer(11)->null(),
            'program_id' => $this->integer(11)->null(),
            'date_of_birth' => $this->date()->null(),
            'age' => $this->integer(11)->null(),
            'contact_no' => $this->string(256)->null(),
            'check_whatsapp_no' => $this->string(256)->null(),
            'whatsapp_no' => $this->string(256)->null(),
            'father_name' => $this->string(256)->null(),
            'mother_name' => $this->string(256)->null(),
            'address' => $this->string(256)->null(),
            'reference_type' => $this->integer(11)->null(),
            'status' => $this->integer(11)->null(),
            'remarks' => $this->string(256)->null(),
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
        $this->dropTable('{{%special_program_students}}');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230110_063245_new_table_special_program_students cannot be reverted.\n";

        return false;
    }
    */
}
