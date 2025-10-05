<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "device_logs".
 *
 * @property int $id
 * @property string|null $school_code
 * @property int|null $student_id
 * @property string|null $phone_number
 * @property string|null $device_token
 * @property int|null $created_by
 * @property string|null $created_on
 * @property int|null $updated_by
 * @property string|null $updated_on
 */
class DeviceLogs extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'device_logs';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['student_id', 'created_by', 'updated_by'], 'integer'],
            [['created_on', 'updated_on'], 'safe'],
            [['school_code', 'phone_number'], 'string', 'max' => 50],
            [['device_token'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'school_code' => 'School Code',
            'student_id' => 'Student ID',
            'phone_number' => 'Phone Number',
            'device_token' => 'Device Token',
            'created_by' => 'Created By',
            'created_on' => 'Created On',
            'updated_by' => 'Updated By',
            'updated_on' => 'Updated On',
        ];
    }
}
