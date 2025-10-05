<?php

namespace app\models;

use Yii;
use yii\data\ActiveDataProvider;

/**
 * This is the model class for table "tbl_devices_details".
 *
 * @property int $id
 * @property int $user_id
 * @property string $device_model
 * @property string $manufacture
 * @property string $os
 * @property string $os_version
 * @property string $platform
 * @property string $battery_level
 * @property string $device_language
 */
class DevicesDetails extends \app\models\BaseModel
{
    /**
     * {@inheritdoc}
     */
    // public static function tableName()
    // {
    //     return 'devices_details';
    // }
      public static $tableNameValue ='devices_details';

    public static function tableName() {    
        return parent::tableName();
    }
    
    public static function getDb() {
        return parent::getMainDb();
    }


    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'device_model', 'manufacture', 'os', 'os_version', 'platform', 'battery_level', 'device_language','current_date'], 'required'],
            [['user_id'], 'integer'],
            [['device_model', 'manufacture', 'os', 'os_version', 'platform', 'battery_level', 'device_language'], 'string', 'max' => 256],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'User ID',
            'device_model' => 'Device Model',
            'manufacture' => 'Manufacture',
            'os' => 'Os',
            'os_version' => 'Os Version',
            'platform' => 'Platform',
            'battery_level' => 'Battery Level',
            'device_language' => 'Device Language',
        ];
    }

    public function getUser()
    {
        // Assuming the Employee model has a primary key named 'id'
        return $this->hasOne(Employee::class, ['id' => 'user_id']);
    }

    public function search($params)
    {
        $postdata=isset($params['DevicesDetails'])?$params['DevicesDetails']:[];
        $date=!empty($postdata)?date('Y-m-d',strtotime($postdata['current_date'])):date('Y-m-d');
        if(isset($postdata['current_date']) && empty($postdata['user_id'])) {
            // pr(date('Y-m-d',strtotime($postdata['current_date'])));
            $query = DevicesDetails::find()->where(['between', 'current_date', "$date 00:00:00", "$date 23:59:59"])->orderBy(['id' => SORT_DESC]);

        }
        else if(isset($postdata['current_date']) && !empty($postdata['user_id'])) {
            $query = DevicesDetails::find()->where(['between', 'current_date', "$date 00:00:00", "$date 23:59:59"])->andWhere(['user_id'=>$postdata['user_id']])->orderBy(['id' => SORT_DESC]);
        }
        else{
            $query = DevicesDetails::find()->where(['between', 'current_date', "$date 00:00:00", "$date 23:59:59"])->orderBy(['id' => SORT_DESC]);

        }



        // Join with the Employee table to search by user_id
        $query->joinWith(['user']);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => $query->count(),
            ],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }


        $query->andFilterWhere([
            'user_id' => $this->user_id,

        ]);


        return $dataProvider;
    }


}
