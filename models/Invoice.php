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
class Invoice extends BaseModel
{
    /**
     * @inheritdoc
     */
    // public static function tableName()
    // {
    //     return 'invoice';
    // }

    
    public static $tableNameValue ='invoice';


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
            [['invoice_master_id','invoice_date','student_id','course_id','fees_type','description','paid_amount'], 'safe'],
            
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

    public function getAdmission()
    {
        return $this->hasOne(Admission::className(), ['id' => 'student_id']);
    }
    public function getFeestype()
    {
        return $this->hasOne(FeesType::className(), ['id' => 'fees_type']);
    }
    public function getSpfeescategory()
    {
        return $this->hasOne(SpecialProgramFeesCategory::className(), ['id' => 'special_program_fees_category']);
    }
     public function getInvoicemaster()
    {
        return $this->hasOne(InvoiceMaster::className(), ['student_id' => 'student_id']);
    }
    public function getSpecialprogramstudents()
    {
        return $this->hasOne(SpecialProgramStudents::className(), ['id' => 'special_program_student_id']);
    }
}
