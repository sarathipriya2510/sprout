<?php

namespace app\models;

use Yii;
use app\models\BaseModel;

/**
 * This is the model class for table "register_user".
 *
 * @property integer $id
 * @property string $username
 * @property string $nric
 * @property string $email
 * @property string $phone
 * @property string $birth_date
 * @property string $attachment
 * @property integer $status
 * @property string $created_by
 * @property string $created_on
 * @property string $updated_by
 * @property string $updated_on
 * @property string $system_datetime
 */
class RegisterUser extends BaseModel
{
    const REQUEST_STATUS_QUEUE = 1;
    const REQUEST_STATUS_ACCEPTED = 2;
    const REQUEST_STATUS_REJECTED = 3;
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%register_user}}';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['username', 'nric'], 'required'],
            [['username', 'nric', 'phone', 'attachment'], 'string'],
            //[['birth_date'], 'safe'],
            [['status'], 'integer'],
            [['email'], 'email'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'username' => 'Username',
            'nric' => 'Nric',
            'email' => 'Email',
            'phone' => 'Phone',
           // 'birth_date' => 'Birth Date',
            'attachment' => 'Attachment',
            'status' => 'Status',
            'created_by' => 'Created By',
            'created_on' => 'Created On',
            'updated_by' => 'Updated By',
            'updated_on' => 'Updated On',
            'system_datetime' => 'System Datetime',
        ];
    }
}
