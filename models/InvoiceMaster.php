<?php

namespace app\models;
use app\models\BaseModel;
use Yii;

/**
 * This is the model class for table "consultant".
 *
 * @property int $id
 * @property int $created_by
 * @property string $created_on
 * @property string $updated_by
 * @property string $updated_on
 */
class InvoiceMaster extends BaseModel
{
    /**
     * @inheritdoc
     */
    // public static function tableName()
    // {
    //     return 'invoice_master';
    // }

    
    public static $tableNameValue ='invoice_master';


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
            [['invoice_date','invoice_number','payment_mode','student_id','class','sub_total','discount','fine_amount','total_amount'], 'safe'],
            
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'grade_name' => 'Grade Name',
            'description' => 'Description',
            'created_by' => 'Created By',
            'created_on' => 'Created On',
            'updated_by' => 'Updated By',
            'updated_on' => 'Updated On',
        ];
    }

    public function getStudentmaster()
    {
        return $this->hasOne(StudentMaster::className(), ['id' => 'student_id']);
    }
    public function getSpecialprogramstudents()
    {
        return $this->hasOne(SpecialProgramStudents::className(), ['id' => 'special_program_student_id']);
    }
    public function getInvoice()
    {
        return $this->hasMany(Invoice::className(), ['invoice_master_id' => 'id']);
    }
    public function getGrade()
    {
        return $this->hasOne(Grade::className(), ['id' => 'class']);
    }
}
