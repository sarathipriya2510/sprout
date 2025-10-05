<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "attendance".
 *
 * @property int $id
 * @property string $attendance_date
 * @property string $labour_id
 * @property string $project_id
 * @property int $shift
 * @property int $salary_id
 * @property int $created_by
 * @property string $created_on
 * @property int $updated_by
 * @property string $updated_on
 */
class Attendance extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    // public static function tableName()
    // {
    //     return 'attendance';
    // }

    public static $tableNameValue ='attendance';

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
            [['attendance_date', 'created_on', 'updated_on','remarks'], 'safe'],
            [['shift', 'salary_id', 'created_by', 'updated_by'], 'integer'],
            [['labour_id', 'project_id'], 'string', 'max' => 256],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'attendance_date' => 'Attendance Date',
            'labour_id' => 'Labour ID',
            'project_id' => 'Project ID',
            'shift' => 'Shift',
            'salary_id' => 'Salary ID',
            'created_by' => 'Created By',
            'created_on' => 'Created On',
            'updated_by' => 'Updated By',
            'updated_on' => 'Updated On',
        ];
    }
}
