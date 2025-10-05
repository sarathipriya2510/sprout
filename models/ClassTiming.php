<?php
namespace app\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "00001_class_timing".
 *
 * @property int $id
 * @property string $session_name
 * @property string $start_time
 * @property string $end_time
 * @property int|null $created_by
 * @property int|null $updated_by
 */

    class ClassTiming extends BaseModel
{
    /**
     * @inheritdoc
     */
    // public static function tableName()
    // {
    //     return 'student_courses';
    // }

    public static $tableNameValue ='class_timing';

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
            [['session_name', 'start_time', 'end_time'], 'required'],
            [['session_name'], 'string', 'max' => 255],
            [['created_by', 'updated_by'], 'integer'],
            [['start_time', 'end_time'], 'match', 'pattern' => '/^\d{2}:\d{2}$/', 'message' => 'Time format should be HH:MM'],
            ['end_time', 'compare', 'compareAttribute' => 'start_time', 'operator' => '>', 'message' => 'End time must be later than start time'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'session_name' => 'Session Name',
            'start_time' => 'Start Time',
            'end_time' => 'End Time',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
        ];
    }

    /**
     * Override save method to automatically populate timestamps.
     */
    public function beforeSave($insert)
    {
        if ($insert) {
            $this->created_by = Yii::$app->user->isGuest ? null : Yii::$app->user->id;
        } else {
            $this->updated_by = Yii::$app->user->isGuest ? null : Yii::$app->user->id;
        }

        return parent::beforeSave($insert);
    }
}
