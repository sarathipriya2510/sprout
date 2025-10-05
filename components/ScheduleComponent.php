<?php

namespace app\components;

use app\models\Location;
use app\models\ScheduleMaster;
use app\models\ScheduleHistory;
use app\models\GroupMaster;
use app\models\CommitMaster;
use app\models\MessageOut;

class ScheduleComponent
{
    public function saved($model, $insert = false)
    {
        if(in_array($model->schedule_type, [ScheduleMaster::SCHEDULE_TYPE_ALL,ScheduleMaster::SCHEDULE_TYPE_GROUP])) {
            $this->_cloneSchools($model);
        }
    }

    protected function _cloneSchools($model)
    {
        $schools = $this->_getSchools($model);

        foreach($schools as $school)
        {
            $clone = new ScheduleMaster;
            $clone->attributes = $model->attributes;

            $clone->schedule_type = ScheduleMaster::SCHEDULE_TYPE_SCHOOL;
            $clone->parent_id = $model->id;
            $clone->location_id = $school->id;
            $clone->startdate = $model->start_date;
            $clone->enddate = $model->end_date;
            $clone->starttime = $model->start_time;
            $clone->endtime = $model->end_time;
            $clone->is_holiday = $model->is_holiday;
            $clone->session_id = $model->session_id;
            $clone->group_id = null;
            if($clone->validate()) {
                $clone->save();
            }
        }
    }

    protected function _getSchools($model)
    {
        if($model->schedule_type == ScheduleMaster::SCHEDULE_TYPE_ALL && empty($model->group_id)) {
            $schools = Location::find()->all();
        } elseif($model->schedule_type == ScheduleMaster::SCHEDULE_TYPE_GROUP && !empty($model->group_id)) {
            $schools = Location::find()->where(['group_id' => $model->group_id])->all();
        }
        return $schools;
    }

    public function updated($model, $changedAttributes)
    {
        $this->_backup($model, $changedAttributes);

        if(isset($changedAttributes['draft_status']) && $changedAttributes['draft_status'] == 0 && !is_null($model->location_id)) {
            $period = $this->_getDatesFromRange($model->startdate, $model->enddate);

            foreach ($period as $date) {
                $network = $model->location->networkConfiguration;
                if(count($network) > 0) {
                    foreach ($network as $value) {
                        $commit = new CommitMaster;
                        $commit->asset_id = $value->asset_master_id;
                        $commit->schedule_id = $model->id;
                        $commit->location_id = $model->location_id;
                        $commit->ip_address = $value->ip_address;
                        $commit->port_no = $value->server_port;
                        $commit->schedule_action = $model->schedule_action;
                        $commit->date = $date;
                        $commit->start_time = $model->start_time;
                        $commit->end_time = $model->end_time;
                        $commit->tag = CommitMaster::TAG_SCHEDULE;
                        if($commit->validate()) {
                            $commit->save();
                        }
                    }
                }
            }
        }

        if($model->parent_id == 0) {
            $schedules = ScheduleMaster::find()->where(['parent_id' => $model->id])->all();

            foreach ($schedules as $schedule) {
                $schedule->start_date = $model->start_date;
                $schedule->end_date = $model->end_date;
                $schedule->start_time = $model->start_time;
                $schedule->end_time = $model->end_time;
                $schedule->schedule_action = $model->schedule_action;
                $schedule->schedule_title = $model->schedule_title;
                $schedule->schedule_color = $model->schedule_color;
                $schedule->remarks = $model->remarks;
                $schedule->draft_status = $model->draft_status;
                $schedule->commit_status = $model->commit_status;
                $schedule->status = $model->status;
                $schedule->is_holiday = $model->is_holiday;
                $schedule->session_id = $model->session_id;
                $schedule->starttime = $model->start_time;
                $schedule->endtime = $model->end_time;
                if($schedule->validate()) {
                    $schedule->save();
                }
            }
        }
    }

    private function _getDatesFromRange($start, $end, $format = 'Y-m-d') {
        $array = array();
        $interval = new \DateInterval('P1D');

        $realEnd = new \DateTime($end);
        $realEnd->add($interval);

        $period = new \DatePeriod(new \DateTime($start), $interval, $realEnd);

        foreach($period as $date) {
            $array[] = $date->format($format);
        }

        return $array;
    }

    protected function _backup($model, $changedAttributes)
    {
        $backup = new ScheduleHistory();
        $scheduleBackup = ['ScheduleHistory' => $model->toArray()];
        $scheduleBackup['ScheduleHistory']['schedule_master_id'] = $model->id;
        $scheduleBackup['ScheduleHistory']['id'] = null;

        foreach ($changedAttributes as $key => $value) {
            $scheduleBackup['ScheduleHistory'][$key] = $value;
        }

        $backup->load($scheduleBackup);
        if($backup->validate()) {
            $backup->save();
        }
    }

    public function commit($ids) {
        if($ids > 0) {
            $schedules = ScheduleMaster::find()->where(['in', 'id', $ids])->all();

            foreach ($schedules as $schedule) {
                $schedule->draft_status = 1;

                if($schedule->validate()) {
                    $schedule->save();
                }
            }
        }
    }

    public function messageOut($model)
    {
        $message = new MessageOut;
        $message->ip_address = $model->ip_address;
        $message->port_no = $model->port_no;
        $message->location_id = $model->assetRelation->pole_id;
        $message->message_id = $model->id;
        if($model->tag == CommitMaster::TAG_SCHEDULE) {
            $message->message_code = $message::SCHEDULE_MESSAGE_CODE;
        } else if($model->tag == CommitMaster::TAG_REMOTE_OFF) {
            $message->message_code = $message::REMOTEOFF_MESSAGE_CODE;
        } else if ($model->tag == CommitMaster::TAG_SESSION) {
            $message->message_code = $message::SESSION_MESSAGE_CODE;
        }else if ($model->tag == CommitMaster::TAG_MANUALACTIVATION_ON) {
            $message->message_code = $message::MANUALACTIVATION_ON_ASSOCIATED_MESSAGE_CODE;
        }else if ($model->tag == CommitMaster::TAG_MANUALACTIVATION_OFF) {
            $message->message_code = $message::MANUALACTIVATION_OFF_ASSOCIATED_MESSAGE_CODE;
        }else if ($model->tag == CommitMaster::TAG_COMMUNICATION_FAILURE) {
            $message->message_code = $message::COMMUNICATION_STATUS_CODE;
        }

        $message->message_value = $message->format($model);
        if($message->validate()) {
            $message->save();
        } else {
           $fail = $message->rors();
           pr($fail);
        }
    }
}
