<?php

namespace app\models;
use app\models\BaseModel;
use Yii;

/**
 * This is the model class for table "transaction".
 *
 * @property int $id
 * @property int $type
 * @property int $payment_mode
 * @property string $transaction_date
 * @property int $order_id
 * @property int $vehicle_id
 * @property int $employee_id
 * @property int $receivedfrom_id
 * @property int $receivedfrom_type
 * @property int $source_type
 * @property double $amount
 * @property double $total_amount
 * @property int $created_by
 * @property string $created_on
 * @property int $updated_by
 * @property string $updated_on
 */
class Transaction extends BaseModel
{
    /**
     * @inheritdoc
     */
    // public static function tableName()
    // {
    //     return 'transaction';
    // }


    public static $tableNameValue ='transaction';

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
            [['academic_year','type','source_type','payment_mode','transaction_date','student_id','invoice_id','party_id','fees_type','amount','discount','fine_amount', 'total_amount', 'tax_amount',
            'bank_name','payment_reference_number', 'remarks','document','employee_id'], 'safe'],
           
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'type' => 'Type',
            'payment_mode' => 'Payment Mode',
            'transaction_date' => 'Transaction Date',
            'order_id' => 'Order ID',
            'vehicle_id' => 'Vehicle ID',
            'employee_id' => 'Employee ID',
            'receivedfrom_id' => 'Receivedfrom ID',
            'receivedfrom_type' => 'Receivedfrom Type',
            'source_type' => 'Source Type',
            'amount' => 'Amount',
            'total_amount' => 'Total Amount',
            'created_by' => 'Created By',
            'created_on' => 'Created On',
            'updated_by' => 'Updated By',
            'updated_on' => 'Updated On',
        ];
    }
    public function getStudentmaster()
    {
        return $this->hasOne(StudentMaster::className(), ['id' => 'student_id']);
    }
    public function getInvoicemaster()
    {
        return $this->hasOne(InvoiceMaster::className(), ['id' => 'invoice_id']);
    }
    public function getLoan()
    {
        return $this->hasOne(Loan::className(), ['id' => 'loan_id']);
    }
    public function getParties()
    {
        return $this->hasOne(Parties::className(), ['id' => 'party_id']);
    }
    public function getSpecialprogramstudents()
    {
        return $this->hasOne(SpecialProgramStudents::className(), ['id' => 'special_program_student_id']);
    }
    public function getExpensetype()
    {
        return $this->hasOne(ExpenseCategory::className(), ['id' => 'expense_category_id']);
    }
    public function getFeestype()
    {
        return $this->hasOne(FeesType::className(), ['id' => 'fees_type']);
    }
    public function getEmployees()
    {
        return $this->hasOne(Employees::className(), ['id' => 'employee_id']);
    }
}
