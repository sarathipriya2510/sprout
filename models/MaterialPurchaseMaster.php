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
class MaterialPurchaseMaster extends BaseModel
{
    /**
     * @inheritdoc
     */
    // public static function tableName()
    // {
    //     return 'material_purchase_master';
    // }


    
    public static $tableNameValue ='material_purchase_master';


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
            [['supplier_id','academic_year','receipt_number','purchase_date','received_date','order_status','sub_total','gst_amount','total_amount','description'], 'safe'],
            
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

    public function getPurchaseitems()
    {
        return $this->hasMany(MaterialPurchaseItems::className(), ['purchase_master_id' => 'id']);
    }
      public function getPurchasepayment()
    {
        return $this->hasMany(PurchasePayment::className(), ['purchase_master_id' => 'id']);
    }
  
}
