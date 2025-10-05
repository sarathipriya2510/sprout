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
class StudentsHistory extends BaseModel
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'student_history';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['prev_educational_academic_year','educational_academic_year','admission_date','admission_no','roll_no','first_name','gender','academic_year','last_name','date_of_birth','class','section','nationality','religion',
            'community','mother_tongue','city','pin_no','phone_number','student_photo','address','old_student','father_name','father_contact_no','previous_class','previous_section','status',
            'father_occupation','father_email_id','father_photo','mother_name','mother_contact_no','mother_occupation','mother_email_id','mother_photo',
            'guardian_name','guardian_contact_no','guardian_occupation','guardian_email_id','guardian_photo','blood_group','vaccine_status',
            'medical_problem','medical_problem_description'], 'safe'],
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
  
}
