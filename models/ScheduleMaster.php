<?php

namespace app\models;

use Yii;
use app\models\BaseModel;
use app\components\ScheduleComponent;

/**
 * This is the model class for table "schedule_master".
 *
 * @property integer $id
 * @property integer $parent_id
 * @property string $start_date
 * @property string $start_time
 * @property string $end_date
 * @property string $end_time
 * @property integer $location_id
 * @property integer $group_id
 * @property integer $schedule_action
 * @property integer $schedule_type
 * @property string $schedule_title
 * @property string $schedule_color
 * @property string $remarks
 * @property integer $draft_status
 * @property integer $commit_status
 * @property integer $status
 * @property integer $created_by
 * @property string $created_on
 * @property integer $updated_by
 * @property string $updated_on
 * @property string $system_datetime
 *
 * @property ScheduleHistory[] $scheduleHistories
 * @property GroupMaster $group
 * @property Location $location
 */
class ScheduleMaster extends BaseModel
{
    const SCHEDULE_TYPE_ALL = 1;
    const SCHEDULE_TYPE_GROUP = 2;
    const SCHEDULE_TYPE_SCHOOL = 3;

    var $commitIds = [];

    public function fields()
    {
        return array_merge(parent::fields(), ['startdate', 'enddate', 'starttime', 'endtime', 'startdatetime', 'enddatetime']);
    }

    public function init()
    {
        $this->status = 0;
        $this->draft_status = 0;
        $this->commit_status = 0;
        $this->schedule_action = 0;
        $this->schedule_color = '#0000FF';
        // $this->starttime = Yii::$app->formatter->asTime('00:00:00');
        // $this->endtime = Yii::$app->formatter->asTime('23:59:59');

        parent::init();
    }

    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%schedule_master}}';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['schedule_action', 'schedule_type', 'is_holiday', 'draft_status', 'commit_status', 'status'], 'integer'],
            // [['start_date', 'start_time', 'end_date', 'end_time'], 'safe'],
            [['schedule_type', 'schedule_action', 'schedule_title', 'schedule_color', 'startdate', 'enddate'], 'required'],
            [['schedule_type'], 'scheduleCondition'],
            [['remarks'], 'string'],
            [['schedule_title'], 'string', 'max' => 256],
            [['schedule_color'], 'string', 'max' => 50],
            ['endtime', 'shouldBeHigh'],
            ['enddate', 'shouldBeHigh']
        ];
    }

    public function scheduleCondition($attribute_name, $params)
    {
        if($this->schedule_type == self::SCHEDULE_TYPE_GROUP) {
            if(empty($this->group_id)) {
                $this->addError($attribute_name, "Group can't be empty");

                return false;
            }
        } else if($this->schedule_type == self::SCHEDULE_TYPE_SCHOOL) {
            if(empty($this->location_id)) {
                $this->addError($attribute_name, "School can't be empty");

                return false;
            }
        }

        return true;
    }

    public function shouldBeHigh($attribute_name, $params)
    {
        $startdate = new \DateTime($this->start_date);
        $starttime = new \DateTime($this->start_time);

        $enddate = new \DateTime($this->end_date);
        $endtime = new \DateTime($this->end_time);

        $start = new \DateTime($startdate->format('Y-m-d') .' ' .$starttime->format('H:i:s'));
        $end = new \DateTime($enddate->format('Y-m-d') .' ' .$endtime->format('H:i:s'));

        if($this->schedule_action == 0) {
            $start = new \DateTime($startdate->format('Y-m-d'));
            $end = new \DateTime($enddate->format('Y-m-d'));
        }

        if($start->getTimestamp() > $end->getTimestamp()) {
            $this->addError($attribute_name, "End time should be greater than start datetime");

            return false;
        }

        return true;
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'parent_id' => 'Parent ID',
            'start_date' => 'Start Date',
            'startdate'  => 'Start Date',
            'start_time' => 'Start Time',
            'starttime' => 'Start Time',
            'end_date' => 'End Date',
            'enddate' => 'End Date',
            'end_time' => 'End Time',
            'endtime' => 'End Time',
            'location_id' => 'Location ID',
            'group_id' => 'Group ID',
            'schedule_action' => 'Schedule Action',
            'schedule_type' => 'Schedule Type',
            'schedule_title' => 'Event',
            'schedule_color' => 'Event Color',
            'remarks' => 'Remarks',
            'draft_status' => 'Draft Status',
            'commit_status' => 'Commit Status',
            'status' => 'Status',
            'created_by' => 'Created By',
            'created_on' => 'Created On',
            'updated_by' => 'Updated By',
            'updated_on' => 'Updated On',
            'system_datetime' => 'System Datetime',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUpdatedBy()
    {
        return $this->hasOne(User::className(), ['id' => 'updated_by']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCreatedBy()
    {
        return $this->hasOne(User::className(), ['id' => 'created_by']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getScheduleHistories()
    {
        return $this->hasMany(ScheduleHistory::className(), ['schedule_master_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getGroup()
    {
        return $this->hasOne(GroupMaster::className(), ['id' => 'group_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getLocation()
    {
        return $this->hasOne(Location::className(), ['id' => 'location_id']);
    }

    public function afterSave($insert, $changedAttributes)
    {
        $component = new ScheduleComponent();
        if($insert) {
            $component->saved($this, $insert);
        } else {
            $component->updated($this, $changedAttributes);
        }

        parent::afterSave($insert, $changedAttributes);
    }

    public function getScheduleLabel()
    {

        $sdateTime=Yii::$app->formatter->asDate($this->start_date,'php:d-m-Y')." ".date('G:i:s', strtotime($this->start_time));
        $edateTime=Yii::$app->formatter->asDate($this->end_date,'php:d-m-Y')." ".date('G:i:s', strtotime($this->end_time));
        $eventType=($this->schedule_action==1)?"ON":"OFF";
        return $this->schedule_title.'~'.$sdateTime . '-'. $edateTime . '~'.$eventType;
    }

    public function updateCommitStatus($ids)
    {
        $condition = ['and',
            ['commit_status' => 0],
            ['in', 'id', $ids],
        ];

        ScheduleMaster::updateAll(['commit_status' => 1], $condition);
    }

    public function getStartdate()
    {
        if($this->start_date) {
            return Yii::$app->formatter->asDate($this->start_date);
        }

        return $this->start_date;
    }

    public function setStartDate($value)
    {
        return $this->start_date = $value;
    }

    public function setEndDate($value)
    {
        return $this->end_date = $value;
    }

    public function getEnddate()
    {
        if($this->end_date) {
            return Yii::$app->formatter->asDate($this->end_date);
        }

        return $this->end_date;
    }

    public function setEndTime($value)
    {
        // if(empty($value)) {
        //     return Yii::$app->formatter->asTime('23:59:59');
        // } else {
        //
        // }
        return $this->end_time = Yii::$app->formatter->asTime($value);
    }

    public function setStartTime($value)
    {
        // if(empty($value)) {
        //     return $this->start_time = Yii::$app->formatter->asTime('00:00:00');
        // } else {
        //
        // }
        return $this->start_time = Yii::$app->formatter->asTime($value);
    }


    public function getStarttime()
    {
        if($this->start_time) {
            return Yii::$app->formatter->asTime($this->start_time);
        }

        return $this->start_time;
    }

    public function getEndtime()
    {
        if($this->end_time) {
            return Yii::$app->formatter->asTime($this->end_time);
        }

        return $this->end_time;
    }

    public function getStartdatetime()
    {
        return $this->startdate . ' ' . $this->starttime;
    }

    public function getEnddatetime()
    {
        return $this->enddate . ' ' . $this->endtime;
    }
   public function getUnCommitCount()
    { 
        $unCommitCount = ScheduleMaster::find()
        ->where(['parent_id'=>0,'draft_status'=>0])->count();        
        return $unCommitCount;
    }
    
       public function getTimelist() {
        for ($i = 0; $i <= 23; $i++) {
            $get[$i] = $i;
        }
        return $get;
    }

    public function getMinuteslist() {
        for ($i=0; $i<= 59; $i++) {
            if($i<10 && $i!=0) {
                $i="0".$i;
            }
            $get[$i] = $i;
        }
        return $get;
    }

    
    
}