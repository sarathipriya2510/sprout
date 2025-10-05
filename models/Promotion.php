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
class Promotion extends BaseModel
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'student_promotion';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['student_id','from_academic_year','to_academic_year','from_class','to_class','from_section','to_section'], 'safe'],
            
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

   
  
}
