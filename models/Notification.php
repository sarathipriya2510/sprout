<?php

namespace app\models;
use yii\data\ArrayDataProvider;


/**
 * This is the model class for table "{{%notification}}".
 *
 * @property integer $id
 * @property integer $location_id
 * @property integer $pole_id
 * @property integer $alarm_id
 * @property integer $fault_id
 * @property integer $user_group_id
 * @property integer $ack_user_id
 * @property string $ack_on
 * @property string $read_on
 * @property string $send_on
 * @property string $message_content
 * @property string $created_by
 * @property string $created_on
 * @property string $updated_by
 * @property string $updated_on
 * @property string $system_datetime
 */
class Notification extends BaseModel
{
    
    public static function tableName()
    {
        return '{{%notification}}';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
           
            [['master_id', 'user_id',  ], 'integer'],
            [[ 'send_on', 'message_content', 'created_on', 'updated_on', 'system_datetime',], 'safe'],
            [['created_by', 'updated_by'], 'string'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'send_on' => 'Send On',
            'message_content' => 'Description',
            'created_by' => 'Created By',
            'created_on' => 'Created On',
            'updated_by' => 'Updated By',
            'updated_on' => 'Last Communication',
            'system_datetime' => 'System Datetime',
           
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    
     
    
}
