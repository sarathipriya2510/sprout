<?php

namespace app\models;
use app\models\Employee;

use Yii;
use yii\data\ActiveDataProvider;

/**
 * This is the model class for table "log".
 *
 * @property int $id
 * @property string|null $level
 * @property string|null $category
 * @property float|null $log_time
 * @property string|null $prefix
 * @property string|null $message
 */
class CustomMobileErrorLog extends \app\models\BaseModel
{
    public $remarks;
    /**
     * {@inheritdoc}
     */
    // public static function tableName()
    // {
    //     return 'custom_mobile_log';
    // }

     public static $tableNameValue ='custom_mobile_log';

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
            [['error_time','user_id','url','error_title','error_file','error_line','error_type','error_level','status'], 'safe'],

        ];
    }
    public function getUser()
    {
        // Assuming the Employee model has a primary key named 'id'
        return $this->hasOne(Employee::class, ['id' => 'user_id']);
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'level' => 'Level',
            'category' => 'Category',
            'log_time' => 'Log Time',
            'prefix' => 'Prefix',
            'message' => 'Message',
        ];
    }

    public function mobilesearch($params)
    {
//pr($params);
        $postdata=isset($params['CustomMobileErrorLog'])?$params['CustomMobileErrorLog']:[];
        $date=!empty($postdata)?date('Y-m-d',strtotime($postdata['error_time'])):date('Y-m-d');
        if(isset($postdata['error_time']) && empty($postdata['user_id'])) {
            // pr(date('Y-m-d',strtotime($postdata['current_date'])));
            $query = CustomMobileErrorLog::find()->where(['between', 'error_time', "$date 00:00:00", "$date 23:59:59"])->orderBy(['id' => SORT_DESC]);

        }
        else if(isset($postdata['current_date']) && !empty($postdata['user_id'])) {
            $query = CustomMobileErrorLog::find()->where(['between', 'error_time', "$date 00:00:00", "$date 23:59:59"])->andWhere(['user_id'=>$postdata['user_id']])->orderBy(['id' => SORT_DESC]);
        }
        else{
            $query = CustomMobileErrorLog::find()->where(['between', 'error_time', "$date 00:00:00", "$date 23:59:59"])->orderBy(['id' => SORT_DESC]);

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
