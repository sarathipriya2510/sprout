<?php

namespace app\models;
use app\models\BaseModel;
use Yii;

/**
 * This is the model class for table "consultant".
 *
 * @property int $id
 * @property int $created_by
 * @property string $created_on
 * @property string $updated_by
 * @property string $updated_on
 */
class StockoutMaster extends BaseModel
{
    /**
     * @inheritdoc
     */
    // public static function tableName()
    // {
    //     return 'stockout_master';
    // }


    public static $tableNameValue ='stockout_master';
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
            [['stockout_date','class_id','section_id','student_id','academic_year_id','description'], 'safe'],
            
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'material_name' => 'Material Name',
            'description' => 'Description',
            'created_by' => 'Created By',
            'created_on' => 'Created On',
            'updated_by' => 'Updated By',
            'updated_on' => 'Updated On',
        ];
    }

    public function getStockoutitems()
    {
        return $this->hasMany(StockoutItems::className(), ['stockout_master_id' => 'id']);
    }
  
}
