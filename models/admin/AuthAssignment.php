<?php

namespace app\models\admin;
/**
 * Role Child.
 */
class AuthAssignment extends \app\models\BaseModel {
    /**
     * @inheritdoc
     */

    // public static function tableName()
    // {
    //     return '{{%auth_assignment}}';
    // }
    // public static function getDb() {	
    //     return \Yii::$app->get('db');
    // }

     public static $tableNameValue ='auth_assignment';

    public static function tableName() {    
        return parent::tableName();
    }
    
    public static function getDb() {
        return parent::getMainDb();
    }

    public function getUser()
    {
        return $this->hasOne(UserInfo::className(), ['id' => 'user_id']);
    }
    
}
