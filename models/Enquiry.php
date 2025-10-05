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
class Enquiry extends BaseModel
{
    /**
     * @inheritdoc
     */
    // public static function tableName()
    // {
    //     return 'students_enquiry';
    // }

    
    public static $tableNameValue ='students_enquiry';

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
            [['enquiry_type','enquiry_date','student_name','admission_for','date_of_birth','age','transport_need','father_name',
            'father_contact_number','father_email','father_occupation','mother_name','mother_contact_number','mother_email','mother_occupation',
            'address','contact_number','whatsapp_number','reference_type','next_followup_date','status','remarks'], 'safe'],
            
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
        return $this->hasOne(EnquiryFollowupHistory::className(), ['student_enquiry_id' => 'id'])->orderby(['id' => SORT_DESC]);
    }
    //  public function getSiblingenquiryfollowup()
    // {
    //     return $this->hasOne(EnquiryFollowupHistory::className(), ['sibling_enquiry_id' => 'id'])->orderby(['id' => SORT_DESC]);
    // }
    public function getSiblings()
    {
        return $this->hasMany(SiblingEnquiry::className(), ['enquiry_id' => 'id']);
    }
  
}
