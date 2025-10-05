<?php

namespace app\models\admin;
use app\models\pmt\Project;
use yii\db\ActiveRecord;
use yii\db\Expression;
use yii\data\ActiveDataProvider;
use app\models\Employee;

use Yii;

/**
 * This is the model class for table "task_user".
 *
 * @property int $id
 * @property int|null $user_id
 * @property int|null $project_id
 * @property int|null $task_id
 * @property string|null $latitude
 * @property string|null $longitude
 * @property string|null $date
 * @property string|null $working_hours
 * @property string|null $created_at
 * @property int|null $created_by
 * @property string|null $updated_at
 * @property int|null $updated_by
 */
class UserTask extends \app\models\BaseModel
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'user_task';
    }

    // public static function getDb() {
    //     return parent::getMainDb();
    // }
    public static function getDb() {
        return parent::getDb();
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id','created_by', 'updated_by'], 'integer'],
            [['date', 'created_at', 'updated_at', 'latitude', 'longitude', 'duration_hours','duration_minutes','photopath','checkin_address','checkout_address','post_code','device_type'], 'safe'],
            // [['description'], 'string', 'max' => 256],
        ];
    }

    public function behaviors()
    {
        return [
            [
                'class' => 'yii\behaviors\BlameableBehavior',
                'createdByAttribute' => 'created_by',
                'updatedByAttribute' => 'updated_by',
            ],
            'timestamp' => [
                'class' => 'yii\behaviors\TimestampBehavior',
                'attributes' => [
                    ActiveRecord::EVENT_BEFORE_INSERT => ['created_at', 'updated_at'],
                    ActiveRecord::EVENT_BEFORE_UPDATE => ['updated_at'],
                ],
                'value' => new Expression('CURDATE()'),
            ],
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
            'project_id' => 'Project ID',
            'task_id' => 'Task ID',
            'date' => 'Date',
            'working_hours' => 'Working Hours',
            'latitude' => 'Latitude',
            'longitude' => 'Longitude',
            'created_at' => 'Created At',
            'created_by' => 'Created By',
            'updated_at' => 'Updated At',
            'updated_by' => 'Updated By',
        ];
    }
    public function getProject(){
        return $this->hasOne(Project::className(), ['id' => 'project_id']);
    }

    public function search($params,$startDate,$endDate,$userId)
    {
        if($userId=='') {

            $query = UserTask::find()->with('user')->groupBy(['user_id', 'date'])->where(['>=', 'date', $startDate])->andWhere(['<=', 'date', $endDate])->andWhere(['is_delete' => 0])->orderBy(['date' => SORT_ASC]);
        }else{
            $query = UserTask::find()->with('user')->where(['user_id'=>$userId])->andwhere(['>=', 'date', $startDate])->andWhere(['<=', 'date', $endDate])->andWhere(['is_delete' => 0])->orderBy(['date' => SORT_ASC]);

        }
       // $query = UserTask::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            //'pagination' => [
               // 'pageSize' => 100,
           // ],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
   

        return $dataProvider;
    }
}
