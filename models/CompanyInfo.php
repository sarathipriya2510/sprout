<?php

namespace app\models;
use app\models\BaseModel;


/**
 * This is the model class for table "System Settings".
 */
class CompanyInfo extends BaseModel
{
   
    // public static function tableName()
    // {
    //     return '{{%company_info}}';
    // }

    public static $tableNameValue ='company_info';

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
            [['invoice_payment_prefix','employee_prefix','material_purchase_prefix','rollno_prefix','admission_prefix','company_name','school_quote','company_logo','gst_no','website','email','contact_number','invoice_prefix','invoice_payment_prefix','street','state','city','school_register_no','pincode','incorporation_date',
            'customer_prefix','material_purchase_prefix','certification','need_pettycash_transaction'], 'safe'],
            
        ];
    
    }

    
}
