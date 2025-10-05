<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

class Subject extends BaseModel
{
    /**
     * @inheritdoc
     */
    // public static function tableName()
    // {
    //     return 'student_courses';
    // }

    public static $tableNameValue ='subject';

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
            [['subject_code', 'subject_name'], 'required'],
            [['subject_name', 'subject_code'], 'string', 'max' => 255],
            ['subject_code', 'unique', 'message' => 'This subject code has already been taken.'],
            ['subject_name', 'unique', 'message' => 'This subject name has already been taken.'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'subject_name' => 'Subject Name',
            'subject_code' => 'Subject Code',
        ];
    }

}