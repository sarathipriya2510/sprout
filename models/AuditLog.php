<?php

namespace app\models;

use app\models\BaseModel;
use yii\db\ActiveRecord;
use yii\db\Expression;
use yii\web\User;
use app\modules\reports\components\Reporthelper;
use yii\data\ArrayDataProvider;

/**
 * This is the model class for table "audit_log".
 *
 * @property integer $id
 * @property string $uri
 * @property string $method
 * @property string $group
 * @property string $requested_by
 * @property string $requested_on
 * @property string $system_datetime
 */
class AuditLog extends BaseModel
{
    const LOG_GROUP_COMMON = 'common';

    public function behaviors()
    {
        return [
            [
                'class' => 'yii\behaviors\BlameableBehavior',
                'createdByAttribute' => 'requested_by',
                'attributes' => [
                    ActiveRecord::EVENT_BEFORE_INSERT => ['requested_by'],
                ],
            ],
            'timestamp' => [
                'class' => 'yii\behaviors\TimestampBehavior',
                'attributes' => [
                    ActiveRecord::EVENT_BEFORE_INSERT => ['requested_on'],
                ],
                'value' => new Expression('CURDATE()'),
            ],
        ];
    }

    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%audit_log}}';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['uri'], 'required'],
            [['uri', 'method', 'group'], 'string'],
            [['requested_on', 'system_datetime', 'action_name'], 'safe'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'uri' => 'Uri',
            'method' => 'Method',
            'group' => 'Group',
            'requested_by' => 'Requested By',
            'requested_on' => 'Requested On',
            'system_datetime' => 'System Datetime',
        ];
    }

    public function getAutiLogByReport($startDate, $endDate)
    {
        $q1 = AuditLog::find()->with(['user'])->where(['>', 'requested_on', $startDate])->andWhere(['<', 'requested_on', $endDate])->andWhere(['=', 'method', 'POST']);
        $dataValue = $q1->asArray()->all();
        $formatedData = $this->formatUtilByReport($dataValue);
        $provider = new ArrayDataProvider([
            'allModels' => $formatedData,
            'pagination' => false,
            'sort' => [
                'attributes' => ['name'],
            ],

        ]);

        return $provider;

    }

    public function getAutiLogByMonth($startDate, $endDate)
    {

        $q1 = AuditLog::find()->with(['user'])->where(['>', 'requested_on', $startDate])->andWhere(['<', 'requested_on', $endDate])->andWhere(['=', 'method', 'POST']);
        $dataValue = $q1->asArray()->all();
        $formatedData = $this->formatUtilByMonth($dataValue);
        $provider = new ArrayDataProvider([
            'allModels' => $formatedData,
            'pagination' => false,
            'sort' => [
                'attributes' => ['name'],
            ],

        ]);

        return $provider;

    }
    private function formatUtilByMonth1($data){
        pr($data);
    }

    public function formatUtilByMonth($data)
    {
        $formatData = [];
        $reportTypes = Reporthelper::$reportsType;
        if (!empty($data)) {
            foreach ($data as $d) {
//                echo $d['action_name'];
//                pr(array_keys($reportTypes));
                if (in_array($d['action_name'], array_keys($reportTypes))) {
                    if (isset($d['user'])) {
                        $formatData[$d['user']['username']]['user_name'] = $d['user']['username'];
                        $reportKey = date("m", strtotime($d['requested_on']));
                        if (isset($formatData[$d['user']['username']][$reportKey])) {
                            $formatData[$d['user']['username']][$reportKey] = $formatData[$d['user']['username']][$reportKey] + 1;
                        } else {

                            $formatData[$d['user']['username']][$reportKey] = 1;
                        }
                    }
                }
            }

        }

        $monthlist=$this->getMonthlyList();
        if (!empty($formatData)) {
            foreach ($formatData as &$f) {
                foreach ($monthlist as $reportKey) {
                    $dt = \DateTime::createFromFormat('!m', $reportKey);
                    $monthVal= $dt->format('F');
                    if (!isset($f[$reportKey])) {

                        $f[$monthVal] = 0;
                    }else{

                        $f[$monthVal] =$f[$reportKey];
                        unset($f[$reportKey]);
                    }

                }
            }
        }

        $formatData = array_values($formatData);


        return $formatData;

    }

    public function formatUtilByReport($data)
    {
        $formatData = [];
        $reportTypes = Reporthelper::$reportsType;
        if (!empty($data)) {
            foreach ($data as $d) {
//                echo $d['action_name'];
//                pr(array_keys($reportTypes));
                if (in_array($d['action_name'], array_keys($reportTypes))) {
                    if (isset($d['user'])) {
                        $formatData[$d['user']['username']]['user_name'] = $d['user']['username'];
                        $reportKey = str_replace("-", "_", $d['action_name']);
                        if (isset($formatData[$d['user']['username']][$reportKey])) {
                            $formatData[$d['user']['username']][$reportKey] = $formatData[$d['user']['username']][$reportKey] + 1;
                        } else {

                            $formatData[$d['user']['username']][$reportKey] = 1;
                        }
                    }
                }
            }

        }

        $reportType = array_keys($reportTypes);
        if (!empty($formatData)) {
            foreach ($formatData as &$f) {
                foreach ($reportType as $report) {
                    $reportKey = str_replace("-", "_", $report);
                    if (!isset($f[$reportKey])) {
                        $f[$reportKey] = 0;
                    }
                }
            }
        }

        $formatData = array_values($formatData);
        return $formatData;

    }

    public function getMultiKey($array)
    {

        function array_keys_multi(array $array)
        {
            $keys = array();
            foreach ($array as $key => $value) {
                $keys[] = $key;
                if (is_array($array[$key])) {
                    $keys = array_merge($keys, array_keys_multi($array[$key]));
                }
            }
            return $keys;
        }
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(UserInfo::className(), ['id' => 'requested_by']);
    }



}
