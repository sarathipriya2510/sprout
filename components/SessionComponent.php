<?php

namespace app\components;

use Yii;
use app\models\CommitMaster;
use app\models\ScheduleMaster;
use app\models\Location;
use app\models\GroupMaster;

class SessionComponent
{
    public function updateGroupSession($group)
    {
        $sessions = $group->getSessions()->all();
        foreach ($sessions as $session) {
            $this->processSession($group, $session);
        }
    }

    public function updateGroup($session)
    {
        $groups = GroupMaster::find()->all();
        foreach ($groups as $group) {
            $sessionIds = explode(',', $group->sessions_master_ids);
            if(count($sessionIds) > 0 && in_array($session->id, $sessionIds)) {
                $this->processSession($group, $session);
            }
        }
    }

    public function processSession($group, $session)
    {
        $this->process([
            'schedule_type' => ScheduleMaster::SCHEDULE_TYPE_GROUP,
            'group_id' => [
                $group->id
            ],
            'start_time' => $session->start_time,
            'end_time' => $session->end_time
        ]);
    }

    public function process($session)
    {
        if(!empty($session['schedule_type'])) {
            if($session['schedule_type'] == ScheduleMaster::SCHEDULE_TYPE_ALL) {
                $this->_allOn($session);
            } else if($session['schedule_type'] == ScheduleMaster::SCHEDULE_TYPE_GROUP) {
                if(isset($session['group_id']) && !empty($session['group_id'])) {
                    foreach ($session['group_id'] as $group) {
                        $this->_groupOn($group, $session);
                    }
                }
            } else if($session['schedule_type'] = ScheduleMaster::SCHEDULE_TYPE_SCHOOL) {
                if(isset($session['location_id']) && !empty($session['location_id'])) {
                    foreach ($session['location_id'] as $school) {
                        $this->_schoolOn($school, $session);
                    }
                }
            }
        }
    }

    public function _allOn($session)
    {
        $schools = $this->_getSchools(ScheduleMaster::SCHEDULE_TYPE_ALL);
        foreach ($schools as $school) {
            $this->_schoolOn($school, $session);
        }
    }

    public function _groupOn($groupId, $session)
    {
        $schools = $this->_getSchools(ScheduleMaster::SCHEDULE_TYPE_GROUP, $groupId);
        foreach ($schools as $school) {
            $this->_schoolOn($school, $session);
        }
    }



    protected function _getSchools($scheduleType, $groupId=null)
    {
        if($scheduleType == ScheduleMaster::SCHEDULE_TYPE_ALL) {
            $schools = Location::find()->all();
        } elseif($scheduleType == ScheduleMaster::SCHEDULE_TYPE_GROUP && !is_null($groupId)) {
            $schools = Location::find()->where(['group_id' => $groupId])->all();
        }
        return $schools;
    }

    public function _schoolOn($location, $session)
    {
        if(is_numeric($location)) {
            $model = Location::find()->with(['networkConfiguration'])->where(['id' => $location])->one();
        } else {
            $model = $location;
        }

        if (($model) !== null) {
            $network = $model->networkConfiguration;
            if(count($network) > 0) {
                foreach ($network as $value) {
                    $commit = new CommitMaster;
                    $commit->asset_id = $value->asset_master_id;
                    $commit->tag = CommitMaster::TAG_SESSION;
                    $commit->start_time = Yii::$app->formatter->asTime($session['start_time'], 'short');
                    $commit->end_time = Yii::$app->formatter->asTime($session['end_time'], 'short');
                    $commit->location_id = $model->id;
                    $commit->ip_address = $value->ip_address;
                    $commit->port_no = $value->server_port;
                    $commit->schedule_action = 1;
                    if($commit->validate()) {
                        $commit->save();
                    }
                }
            }
        }
    }
}
