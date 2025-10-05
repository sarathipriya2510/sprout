<?php

namespace app\models;

use app\models\Employee;
use Yii;
use yii\data\ActiveDataProvider;
use yii\db\ActiveRecord;

class MobileApiLog extends \app\models\BaseModel
{
    // public static function tableName()
    // {
    //     return 'mobile_api_logs';
    // }
      public static $tableNameValue ='mobile_api_logs';

    public static function tableName() {    
        return parent::tableName();
    }
    
    public static function getDb() {
        return parent::getMainDb();
    }

    public function rules()
    {
        return [
            [['request_data', 'response_data','error_time','user_id'], 'required'],
            [['request_data', 'response_data'], 'string'],
        ];
    }
    public function getUser()
    {
        // Assuming the Employee model has a primary key named 'id'
        return $this->hasOne(Employee::class, ['id' => 'user_id']);
    }
    public function mobilesearch($params)
    {
//pr($params);
        $postdata=isset($params['MobileApiLog'])?$params['MobileApiLog']:[];
        $date=!empty($postdata)?date('Y-m-d',strtotime($postdata['error_time'])):date('Y-m-d');
        if(isset($postdata['error_time']) && empty($postdata['user_id'])) {
            // pr(date('Y-m-d',strtotime($postdata['current_date'])));
            $query = MobileApiLog::find()->where(['between', 'error_time', "$date 00:00:00", "$date 23:59:59"])->orderBy(['id' => SORT_DESC]);

        }
        else if(isset($postdata['current_date']) && !empty($postdata['user_id'])) {
            $query = MobileApiLog::find()->where(['between', 'error_time', "$date 00:00:00", "$date 23:59:59"])->andWhere(['user_id'=>$postdata['user_id']])->orderBy(['id' => SORT_DESC]);
        }
        else{
            $query = MobileApiLog::find()->where(['between', 'error_time', "$date 00:00:00", "$date 23:59:59"])->orderBy(['id' => SORT_DESC]);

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