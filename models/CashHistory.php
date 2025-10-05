<?php

namespace app\models;

use Yii;
use app\models\BaseModel;
/**
 * This is the model class for table "cash_history".
 *
 * @property int $id
 * @property int $total_amount
 * @property int $transfer_amount
 * @property int $created_by
 * @property string $created_on
 * @property string $updated_by
 * @property string $updated_on
 */
class CashHistory extends BaseModel
{
    /**
     * @inheritdoc
     */
    // public static function tableName()
    // {
    //     return 'cash_history';
    // }

    public static $tableNameValue ='cash_history';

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
           
         
            [['transaction_date','total_amount','transfer_amount', 'transfer_type','bank_id'], 'safe'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'total_amount' => 'Total Amount',
            'transfer_amount' => 'Transfer Amount',
            'created_by' => 'Created By',
            'created_on' => 'Created On',
            'updated_by' => 'Updated By',
            'updated_on' => 'Updated On',
        ];
    }
}
