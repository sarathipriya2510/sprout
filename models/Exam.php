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
class Exam extends BaseModel
{
    /**
     * @inheritdoc
     */
    // public static function tableName()
    // {
    //     return 'blood_group';
    // }

    public static $tableNameValue ='exam';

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
            [['exam','description'], 'safe'],
            
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'exam' => 'Exam',
            'description' => 'Description',
            
            'created_by' => 'Created By',
            'created_on' => 'Created On',
            'updated_by' => 'Updated By',
            'updated_on' => 'Updated On',
        ];
    }

   
  
}
