<?php

namespace app\models;

use yii\db\ActiveRecord;


    class SubjectAllocationMaster extends BaseModel
    {
        /**
         * @inheritdoc
         */
        // public static function tableName()
        // {
        //     return 'student_courses';
        // }
    
        public static $tableNameValue ='subject_allocation_master';
    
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
            [['grade_id', 'section_id'], 'required'],
            [['grade_id', 'section_id'], 'integer'],
        ];
    }

    public function getSubjectAllocations()
    {
        return $this->hasMany(SubjectAllocations::class, ['subject_allocation_master_id' => 'id']);
    }
}
