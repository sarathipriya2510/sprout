<?php

use dektrium\user\migrations\Migration;

/**
 * Class m221130_082834_new_table_students_enquiry
 */
class m221130_082834_new_table_students_enquiry extends Migration
{
    /**
     * @inheritdoc
     */
    public function Up()
    {
        $this->createTable('{{%students_enquiry}}', [
            'id' => $this->primaryKey(),
            'enquiry_type' => $this->integer(11)->null(),
            'enquiry_date' => $this->datetime()->null(),
            'student_name' => $this->string(256)->null(),
            'admission_for' => $this->text()->null(),
            'date_of_birth' => $this->date()->null(),
            'age' => $this->integer(50)->null(),
            'transport_need' => $this->integer(11)->null(),
            'father_name' => $this->string(256)->null(),
            'father_contact_number' => $this->string(256)->null(),
            'father_email' => $this->string(256)->null(),
            'father_occupation' => $this->string(256)->null(),
            'mother_name' => $this->string(256)->null(),
            'mother_contact_number' => $this->string(256)->null(),
            'mother_email' => $this->string(256)->null(),
            'mother_occupation' => $this->string(256)->null(),
            'address' => $this->string(50)->null(),
            'contact_number' => $this->string(256)->null(),
            'whatsapp_number' => $this->string(256)->null(),
            'reference_type' => $this->integer(11)->null(),
            'next_followup_date' => $this->datetime()->null(),
            'status' => $this->integer(11)->null(),
            'remarks' => $this->string(256)->null(),
            'attended_by' => $this->string(256)->null(),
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
        $this->dropTable('{{%students_enquiry}}');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221130_082834_new_table_students_enquiry cannot be reverted.\n";

        return false;
    }
    */
}
