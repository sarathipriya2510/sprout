<?php

namespace app\models;

use yii\db\ActiveRecord;

class StudentExamMarks extends BaseModel
{
    public static function tableName()
    {
        return 'student_exam_marks';
    }

    public function rules()
    {
        return [
            [['academic_year', 'class', 'section', 'exam_term', 'roll_no', 'subject_name', 'student_name', 'marks'], 'required'],
            [['academic_year', 'roll_no', 'marks', 'created_by', 'updated_by'], 'integer'],
            [['class', 'section', 'exam_term', 'subject_name'], 'string', 'max' => 50],
            [['student_name'], 'string', 'max' => 100],
            [['created_on', 'updated_on'], 'safe'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'academic_year' => 'Academic Year',
            'class' => 'Class',
            'section' => 'Section',
            'exam_term' => 'Exam Term',
            'roll_no' => 'Roll Number',
            'subject_name' => 'Subject Name',
            'student_name' => 'Student Name',
            'marks' => 'Marks',
            'created_by' => 'Created By',
            'created_on' => 'Created On',
            'updated_by' => 'Updated By',
            'updated_on' => 'Updated On',
        ];
    }

    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if ($insert) {
                $this->created_on = date('Y-m-d H:i:s');
            }
            $this->updated_on = date('Y-m-d H:i:s');
            return true;
        }
        return false;
    }
}
