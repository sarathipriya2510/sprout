<?php

namespace app\models;

use yii\db\ActiveRecord;
class SubjectAllocations extends BaseModel
    {
        /**
         * @inheritdoc
         */
        // public static function tableName()
        // {
        //     return 'student_courses';
        // }
    
        public static $tableNameValue ='subject_allocations';
    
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
            [['subject_allocation_master_id', 'subject_id', 'staff_id', 'maximum_class_per_week'], 'integer'],
            [['subject_id', 'staff_id', 'maximum_class_per_week'], 'required'], // Add required validation if needed
        ];
    }

    public function getSubjectAllocationMaster()
    {
        return $this->hasOne(SubjectAllocationMaster::className(), ['id' => 'subject_allocation_master_id']);
    }
}
