<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "post_req_log".
 *
 * @property int $id
 * @property string|null $url
 * @property int|null $user_id
 * @property int|null $company_id
 * @property string|null $company_code
 * @property string|null $post_data
 * @property string|null $module
 * @property string|null $action
 * @property string|null $controller
 * @property string|null $created_at
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property string|null $updated_at
 */
class PostRequestLog extends \app\models\BaseModel
{
    /**
     * {@inheritdoc}
     */
    // public static function tableName()
    // {
    //     return 'post_req_log';
    // }

     public static $tableNameValue ='post_req_log';

    public static function tableName() {    
        return parent::tableName();
    }
    
    public static function getDb() {
        return parent::getMainDb();
    }



    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'company_id', 'created_by', 'updated_by'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            //[['url', 'post_data', 'module', 'action', 'controller'], 'string', 'max' => 255],
            [['company_code'], 'string', 'max' => 256],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'url' => 'Url',
            'user_id' => 'User ID',
            'company_id' => 'Company ID',
            'company_code' => 'Company Code',
            'post_data' => 'Post Data',
            'module' => 'Module',
            'action' => 'Action',
            'controller' => 'Controller',
            'created_at' => 'Created At',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
            'updated_at' => 'Updated At',
        ];
    }
}
