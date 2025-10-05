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
class AcademicYear extends BaseModel
{
    /**
     * @inheritdoc
     */
    // public static function tableName()
    // {
    //     return 'academic_year';
    // }

    public static $tableNameValue ='academic_year';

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
            [['academic_year','description'], 'safe'],
            
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'academic_year' => 'Academic Year',
            'description' => 'Description',
            'created_by' => 'Created By',
            'created_on' => 'Created On',
            'updated_by' => 'Updated By',
            'updated_on' => 'Updated On',
        ];
    }

   
  
}
