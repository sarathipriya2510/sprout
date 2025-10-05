<?php

namespace app\models;
use app\models\BaseModel;
use Yii;

/**
 * This is the model class for table "consultant".
 *
 * @property int $id
 * @property int $created_by
 * @property string $created_at
 * @property string $updated_by
 * @property string $updated_at
 */
class Employees extends BaseModel
{
    /**
     * @inheritdoc
     */
    // public static function tableName()
    // {
    //     return 'employees';
    // }


    public static $tableNameValue ='employees';

    public static function tableName() {    
        return parent::tableName();
    }
    
    public static function getDb() {
        return parent::getDb();
    }


    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['employee_id','joining_date','probation_period_date','relieving_date','employee_name','gender','date_of_birth','mobile_number',
            'emergency_contact_number','email','designation','basic_salary','status','class_taken','aadhar_number','account_number','ifs_code',
            'bank_name','branch_name','street','city','pincode'], 'safe'],
            
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'fees_type' => 'Fees Type',
            'description' => 'Description',
            'created_by' => 'Created By',
            'created_at' => 'Created On',
            'updated_by' => 'Updated By',
            'updated_at' => 'Updated On',
        ];
    }

   
  
}
