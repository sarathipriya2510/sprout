<?php

use dektrium\user\migrations\Migration;

/**
 * Class m220802_065900_new_table_employees
 */
class m220802_065900_new_table_employees extends Migration
{
    /**
     * @inheritdoc
     */
    public function Up()
    {
        $this->createTable('{{%employees}}', [
            'id' => $this->primaryKey(),
            'employee_id' => $this->string(256)->null(),
            'joining_date' => $this->date()->null(),
            'probation_period_date' => $this->date()->null(),
            'relieving_date' => $this->date()->null(),
            'employee_name' => $this->string(256)->null(),
            'gender' => $this->integer(11)->null(),
            'date_of_birth' => $this->date()->null(),
            'mobile_number' => $this->string(50)->null(),
            'emergency_contact_number' => $this->string(50)->null(),
            'email' => $this->string(50)->null(),
            'designation' => $this->integer(11)->null(),
            'basic_salary' => $this->float()->null(),
            'status' => $this->integer(11)->null(),
            'class_taken' => $this->integer(11)->null(),
            'aadhar_number' => $this->integer(11)->null(),
            'account_number' =>$this->integer(11)->null(),
            'ifs_code' => $this->string(256)->null(),
            'bank_name' => $this->string(256)->null(),
            'branch_name' => $this->string(256)->null(),
            'street' => $this->string(256)->null(),
            'city' => $this->string(256)->null(),
            'pincode' => $this->integer(10)->null(),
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
        $this->dropTable('{{%employees}}');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m220802_065900_new_table_employees cannot be reverted.\n";

        return false;
    }
    */
}
