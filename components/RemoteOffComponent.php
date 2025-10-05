<?php

namespace app\components;

use app\models\Location;
use app\models\ScheduleMaster;
use app\models\ScheduleHistory;
use app\models\GroupMaster;
use app\models\CommitMaster;
use app\models\MessageOut;

class RemoteOffComponent
{
    public function process($commit)
    {
        if(!empty($commit['schedule_type'])) {
            if($commit['schedule_type'] == ScheduleMaster::SCHEDULE_TYPE_ALL) {
                $this->_allOff();
            } else if($commit['schedule_type'] == ScheduleMaster::SCHEDULE_TYPE_GROUP) {
                if(isset($commit['group_id']) && !empty($commit['group_id'])) {
                    foreach ($commit['group_id'] as $group) {
                        $this->_groupOff($group);
                    }
                }
            } else if($commit['schedule_type'] = ScheduleMaster::SCHEDULE_TYPE_SCHOOL) {
                if(isset($commit['location_id']) && !empty($commit['location_id'])) {
                    foreach ($commit['location_id'] as $school) {
                        $this->_schoolOff($school);
                    }
                }
            }
        }
    }

    public function _allOff()
    {
        $schools = $this->_getSchools(ScheduleMaster::SCHEDULE_TYPE_ALL);
        foreach ($schools as $school) {
            $this->_schoolOff($school);
        }
    }

    public function _groupOff($groupId)
    {
        $schools = $this->_getSchools(ScheduleMaster::SCHEDULE_TYPE_GROUP, $groupId);
        foreach ($schools as $school) {
            $this->_schoolOff($school);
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

    public function _schoolOff($location)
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
                    $commit->tag = CommitMaster::TAG_REMOTE_OFF;
                    $commit->location_id = $model->id;
                    $commit->ip_address = $value->ip_address;
                    $commit->port_no = $value->server_port;
                    $commit->schedule_action = 0;
                    if($commit->validate()) {
                        $commit->save();
                    }
                }
            }
        }
    }
}
