<?php

use dektrium\user\migrations\Migration;

/**
 * Class m220323_063238_new_table_student_admission
 */
class m220323_063238_new_table_student_master extends Migration
{
    /**
     * @inheritdoc
     */
    public function Up()
    {
        $this->createTable('{{%student_master}}', [
            'id' => $this->primaryKey(),
            'admission_date' => $this->datetime()->null(),
            'admission_no' => $this->string(256)->null(),
            'first_name' => $this->string(256)->null(),
            'last_name' => $this->string(256)->null(),
            'date_of_birth' => $this->datetime()->null(),
            'gender' => $this->integer(11)->null(),
            'speaking_languages' => $this->text()->null(),
            'food_type' => $this->integer(11)->null(),
            'reference_type' => $this->integer(11)->null(),
            'street' => $this->string(256)->null(),
            'city' => $this->string(256)->null(),
            'pincode' => $this->integer(11)->null(),
            'student_photo' => $this->string(256)->null(),
            'father_name' => $this->string(256)->null(),
            'father_contact_no' => $this->string(256)->null(),
            'father_occupation' => $this->string(256)->null(),
            'father_email_id' => $this->string(256)->null(),
            'father_photo' => $this->string(256)->null(),
            'mother_name' => $this->string(256)->null(),
            'mother_contact_no' => $this->string(256)->null(),
            'mother_occupation' => $this->string(256)->null(),
            'mother_email_id' => $this->string(256)->null(),
            'mother_photo' => $this->string(256)->null(),
            'emergency_contact_name' => $this->string(256)->null(),
            'emergency_contact_no' => $this->string(256)->null(),
            'blood_group' => $this->integer(11)->null(),
            'vaccinated_status' => $this->integer(11)->null(),
            'medical_problem_status' => $this->integer(11)->null(),
            'medical_problem_description' => $this->string(256)->null(),
            'status' => $this->integer(11)->null(),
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
        $this->dropTable('{{%student_master}}');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m220323_063238_new_table_student_admission cannot be reverted.\n";

        return false;
    }
    */
}
