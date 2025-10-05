<?php

namespace app\models;

use app\models\BaseModel;

/**
 * This is the model class for table "area".
 *
 * @property integer $id
 * @property integer $area_code
 * @property string $area_name
 * @property integer $category_master_id
 * @property string $remark
 * @property string $created_by
 * @property string $created_on
 * @property string $updated_on
 * @property string $updated_by
 * @property string $system_datetime
 */
class Sales extends BaseModel
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%workorder}}';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['customer'], 'required'],
            [['po_number', 'receipient','date','address','status','delivery_date','payment_terms'], 'safe']
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'customer' => 'Customer',
            'po_number' => 'PO Number',
            'receipient'=> 'Receipient',
            'date' => 'Date',
            'address' => 'Address',
            'status' => 'Status',
            'delivery_date' => 'Delivery Date',
            'payment_terms' => 'Payment Terms',
            
        ];
    }

  
}
