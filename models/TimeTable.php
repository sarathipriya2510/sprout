<?php

namespace app\models;

use yii\db\ActiveRecord;


    class TimeTable extends BaseModel
    {
        /**
         * @inheritdoc
         */
        // public static function tableName()
        // {
        //     return 'student_courses';
        // }
    
        public static $tableNameValue ='time_table';
    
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
            [['time_table_id', 'grade_id', 'section_id', 'session_time', 'sunday', 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday'], 'required'],
            [['time_table_id'], 'string', 'max' => 255], // Adjust max length if needed
            [['grade_id', 'section_id', 'sunday', 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday'], 'integer'],
            [['session_time'], 'string'],
            // Add more rules as needed
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'time_table_id' => 'Time Table ID',
            'grade_id' => 'Grade',
            'section_id' => 'Section',
            'session_time' => 'Session Time',
            'sunday' => 'Sunday',
            'monday' => 'Monday',
            'tuesday' => 'Tuesday',
            'wednesday' => 'Wednesday',
            'thursday' => 'Thursday',
            'friday' => 'Friday',
            'saturday' => 'Saturday',
            // Add more labels as needed
        ];
    }
}