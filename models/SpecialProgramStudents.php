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
class SpecialProgramStudents extends BaseModel
{
    /**
     * @inheritdoc
     */
    // public static function tableName()
    // {
    //     return 'special_program_students';
    // }

    public static $tableNameValue ='special_program_students';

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
            [['admission_date','admission_number','student_name','gender','class_id','program_id','date_of_birth','age','contact_no','check_whatsapp_no','whatsapp_no','father_name','mother_name','address',
        'reference_type','status','remarks'], 'safe'],
            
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

    public function getspecialprogramnames()
    {
        return $this->hasOne(SpecialProgramNames::className(), ['id' => 'program_id']);
    }

}
