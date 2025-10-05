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
class SiblingEnquiry extends BaseModel
{
    /**
     * @inheritdoc
     */
    // public static function tableName()
    // {
    //     return 'sibling_enquiry';
    // }

    
    public static $tableNameValue ='sibling_enquiry';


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
            [['enquiry_date','student_name','admission_for','dob','age','student_id','next_followup_date','enquiry_status','description'], 'safe'],
            
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'created_by' => 'Created By',
            'created_on' => 'Created On',
            'updated_by' => 'Updated By',
            'updated_on' => 'Updated On',
        ];
    }
    public function getEnquiryfollowup()
    {
        return $this->hasOne(EnquiryFollowupHistory::className(), ['sibling_enquiry_id' => 'id'])->orderby(['id' => SORT_DESC]);
    }
    public function getEnquiry()
    {
        return $this->hasOne(Enquiry::className(), ['id' => 'enquiry_id'])->orderby(['id' => SORT_DESC]);
    }
   
  
}
