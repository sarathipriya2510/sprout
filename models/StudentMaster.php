<?php

namespace app\models;
use app\models\BaseModel;
use yii\web\UploadedFile;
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
class StudentMaster extends BaseModel
{
    /**
     * @inheritdoc
     */
    // public static function tableName()
    // {
    //     return 'student_master';
    // }

    public static $tableNameValue ='student_master';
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
            [['aadhar_no','admission_date','admission_no','first_name','gender','last_name','date_of_birth','student_photo','street',
            'city','pincode','father_name','father_contact_no','academic_year',
            'father_occupation','father_email_id','father_photo','mother_name','mother_contact_no','mother_occupation','mother_email_id','mother_photo',
            'emergency_contact_name','emergency_contact_no','blood_group','vaccinated_status',
            'speaking_languages','food_type','medical_problem_status','medical_problem_description','aadhar_number','birth_certificate_number',], 'safe'],
            // [['student_photo'], 'file', 'skipOnEmpty' => false, 'extensions' => 'png, jpg'],
            
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'created_by' => 'Created By',
            'created_on' => 'Created On',
            'updated_by' => 'Updated By',
            'updated_on' => 'Updated On',
        ];
    }

    public function getFeesstructure()
    {
        return $this->hasOne(FeesStructure::className(), ['id' => 'student_id']);
    }
    public function getStudentcourses()
    {
        // return $this->hasMany(StudentCourses::className(), ['student_id' => 'id']);
        return   $this->hasOne(StudentCourses::className(), ['student_id' => 'id'])
    ->andOnCondition(['course_status' => 1]);
    }
    public function getStudentallcourses()
    {
        // return $this->hasMany(StudentCourses::className(), ['student_id' => 'id']);
        return   $this->hasOne(StudentCourses::className(), ['student_id' => 'id']);
    // ->andOnCondition(['course_status' => 1]);
    }

}
