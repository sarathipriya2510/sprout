<?php

namespace app\models;
use app\models\BaseModel;
// use yii\web\UploadedFile;
use Yii;


/**
 * This is the model class for table "student_homework".
 *
 * @property int $id
 * @property string $academic_year
 * @property string $homework_date
 * @property string $class
 * @property string $section
 * @property string $subject
 * @property string $message
 * @property int $created_by
 * @property string $created_at
 * @property int $updated_by
 * @property string $updated_at
 */
class StudentHomework extends BaseModel
{
   /**
     * @inheritdoc
     */
    public static $tableNameValue = 'student_homework';

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['academic_year', 'homework_date', 'class', 'section', 'subject', 'message', 'created_by', 'updated_by'], 'required'],
            [['academic_year'], 'string', 'max' => 10],
            [['class'], 'string', 'max' => 50],
            [['section'], 'string', 'max' => 10],
            [['subject'], 'string', 'max' => 100],
            [['message'], 'string'],
            [['created_by', 'updated_by'], 'integer'],
            [['homework_date'], 'date', 'format' => 'php:Y-m-d'],
            [['created_at', 'updated_at'], 'safe'],
            [['academic_year', 'class', 'section', 'subject', 'message'], 'trim'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'academic_year' => 'Academic Year',
            'homework_date' => 'Homework Date',
            'class' => 'Class',
            'section' => 'Section',
            'subject' => 'Subject',
            'message' => 'Message',
            'created_by' => 'Created By',
            'created_at' => 'Created At',
            'updated_by' => 'Updated By',
            'updated_at' => 'Updated At',
        ];
    }

    public function getStudentmasterinfo()
    {
        return $this->hasOne(StudentMasterInfo::className(), ['student_master_id' => 'id']);
    }

    public function getStudentcourses()
    {
        return $this->hasOne(StudentCourses::className(), ['student_id' => 'id'])
            ->andOnCondition(['course_status' => 1]);
    }

}