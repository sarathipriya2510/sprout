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
class Capital extends BaseModel
{
    /**
     * @inheritdoc
     */
    // public static function tableName()
    // {
    //     return 'capital';
    // }

    public static $tableNameValue ='capital';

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
            [['financial_year','party_id','payment_mode','transaction_date','total_amount','payment_reference_number','bank_name','remarks'], 'safe'],
            
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'fees_type' => 'Fees Type',
            'description' => 'Description',
            'created_by' => 'Created By',
            'created_on' => 'Created On',
            'updated_by' => 'Updated By',
            'updated_on' => 'Updated On',
        ];
    }

    public function getParties()
    {
        return $this->hasOne(Parties::className(), ['id' => 'party_id']);
    }
  
}
