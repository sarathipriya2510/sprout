<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "00001_subject_allocation_master". //Updated Table Name.
 *
 * @property int $id
 * @property string $grade
 * @property string $section
 */
class SubjectAllocationMaster extends ActiveRecord
{
    public static function tableName()
    {
        return '00001_subject_allocation_master'; //Updated Table Name.
    }

    public function rules()
    {
        return [
            [['grade', 'section'], 'required'],
            [['grade', 'section'], 'string', 'max' => 50],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'grade' => 'Grade',
            'section' => 'Section',
        ];
    }
}