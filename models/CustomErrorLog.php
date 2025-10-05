<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "log".
 *
 * @property int $id
 * @property string|null $level
 * @property string|null $category
 * @property float|null $log_time
 * @property string|null $prefix
 * @property string|null $message
 */
class CustomErrorLog extends \app\models\BaseModel
{
    /**
     * {@inheritdoc}
     */
    // public static function tableName()
    // {
    //     return 'custom_error_log';
    // }

    public static $tableNameValue ='custom_error_log';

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
            [['error_time','use_id','url','error_title','error_file','error_line','error_type','error_level','status'], 'safe'],

        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'level' => 'Level',
            'category' => 'Category',
            'log_time' => 'Log Time',
            'prefix' => 'Prefix',
            'message' => 'Message',
        ];
    }
}
