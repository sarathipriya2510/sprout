<?php

namespace app\models;

use app\models\BaseModel;
use Yii;

/**
 * This is the model class for table "logo".
 *
 * @property int $id
 * @property string|null $name
 * @property string|null $logo
 * @property string|null $banner
 * @property int|null $status
 * @property string|null $created_at
 * @property int|null $created_by
 * @property string|null $updated_at
 * @property int|null $updated_by
 */
class Logo extends BaseModel
{
     const ACTIVATED = 1;
     const DEACTIVATED = 2;
    /**
     * {@inheritdoc}
     */
    // public static function tableName()
    // {
    //     return 'logo';
    // }


    public static $tableNameValue ='logo';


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
            [['status', 'created_by', 'updated_by'], 'integer'],
            [['created_at', 'updated_at', 'gst_number','test_certificate', 'contact_person','address'], 'safe'],
            [['name', 'logo', 'banner','pdf_logo'], 'string', 'max' => 256],
            [['name', 'short_code'], 'required'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Name',
            'logo' => 'Logo',
            'banner' => 'Banner',
            'pdf_logo' => 'PDF Logo',
            'status' => 'Status',
            'address' => 'Address',
            'created_at' => 'Created At',
            'created_by' => 'Created By',
            'updated_at' => 'Updated At',
            'updated_by' => 'Updated By',
        ];
    }
}
