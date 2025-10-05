<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "00010_student_attendance_log".
 *
 * @property int $id
 * @property string $academic_year
 * @property int $student_id
 * @property string $date
 * @property string|null $check_in_time
 * @property string|null $check_out_time
 * @property string|null $status
 * @property int|null $created_by
 * @property string|null $created_on
 * @property int|null $updated_by
 * @property string|null $updated_on
 */
class StudentAttendanceLog extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'student_attendance_log';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['academic_year', 'student_id', 'date'], 'required'],
            [['student_id', 'created_by', 'updated_by'], 'integer'],
            [['date', 'check_in_time', 'check_out_time', 'created_on', 'updated_on'], 'safe'],
            [['academic_year'], 'string', 'max' => 9],
            [['status'], 'string', 'max' => 10],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'academic_year' => 'Academic Year',
            'student_id' => 'Student ID',
            'date' => 'Date',
            'check_in_time' => 'Check In Time',
            'check_out_time' => 'Check Out Time',
            'status' => 'Status',
            'created_by' => 'Created By',
            'created_on' => 'Created On',
            'updated_by' => 'Updated By',
            'updated_on' => 'Updated On',
        ];
    }

    /**
     * Get Student Details (optional relation)
     */
    
}
