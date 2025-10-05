<?php

namespace app\models;

use app\models\BaseModel;
use app\models\AuthAssignment;

class Employee extends BaseModel
{
    /**
     * @inheritdoc
     */
    // public static function tableName()
    // {
    //     return '{{%user}}';
    // }

    public static $tableNameValue ='user';

    public static function tableName() {    
        return parent::tableName();
    }
    
    public static function getDb() {
        return parent::getMainDb();
    }


    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['username','password_hash'],'safe'],
           [['name','mobile_number','email'],'safe'],
           ['email', 'email','message'=>"Please enter valid email "]

        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            
            'father_name'=>'Father Name',
            'address'=>'Address',
            'last_name' => 'Last Name',
            'age'=>'Age',
            'blood_group'=>'Blood Group',
            'pan_number'=>'PAN Number',
            'mobile_number' =>'Mobile Number',
            'basic_salary' =>'Basic Salary',
            'travel_allowance'=>'Travel Allowance',
            'house_rent_allowance'=>'House Rent Allowance', 
            'increment_details'=>'Increment Details',
            'email'=>'Email',
            'employee_id' =>'Employee ID',
            'gender' =>'Gender',
            'prev_exp'=>'Previous Experience',
            'exp_asc'=>'Experience in ASC',
            'bank'=>'Bank',
            'account_no'=>'Account Number',
            'branch'=>'Branch',
            'ifsc'=>'IFSC',
            'date_of_birth' =>'Date Of Birth',
            'date_of_join' => 'Date Of Join',
            'created_by' => 'Created By',
           'created_at' => 'Created On',
           'updated_at' => 'Updated On',
           'updated_by' => 'Updated By',
            'qualification' => 'Qualification',
            'designation' => 'Designation',
            'employee_type' => 'Employee Type',
            'address' => 'Address',
        ];
    }

    public function getDesignation()
    {
        return $this->hasOne(Employee::className(), ['id' => 'empid']);
    }
    public function getEmployeetype()
    {
        return $this->hasOne(Employee::className(), ['id' => 'empid']);
    }
    public function getRolename()
    {
        return $this->hasOne(AuthAssignment::className(), ['user_id' => 'id']);
    }

    
}
