<?php

namespace app\models\admin;
/**
 * Role Child.
 */
class RoleChild extends \yii\db\ActiveRecord {
    /**
     * @inheritdoc
     */

    public static function tableName()
    {
        return '{{%auth_item_child}}';
    }
    public static function getDb() {	
        return \Yii::$app->get('db2');
    }
}
