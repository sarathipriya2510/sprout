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
class FeesStructure extends BaseModel
{
    /**
     * @inheritdoc
     */
    // public static function tableName()
    // {
    //     return 'fees_structure';
    // }


    
    public static $tableNameValue ='fees_structure';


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
            [['academic_year','fees_type','due_date','amount','fine_amount'], 'safe'],
            
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'grade_name' => 'Grade Name',
            'description' => 'Description',
            'created_by' => 'Created By',
            'created_on' => 'Created On',
            'updated_by' => 'Updated By',
            'updated_on' => 'Updated On',
        ];
    }

   
    public function getAdmission()
    {
        return $this->hasOne(Admission::className(), ['class' => 'grade_id']);
    }
  
    public function getInvoice()
    {
        return $this->hasOne(Invoice::className(), ['fees_type' => 'id']);
    }
    
    public function getTransaction()
    {
        return $this->hasOne(Transaction::className(), ['fees_type' => 'fees_type']);
    }
    public function getGrade()
    {
        return $this->hasOne(Grade::className(), ['id' => 'grade_id']);
    }
}
