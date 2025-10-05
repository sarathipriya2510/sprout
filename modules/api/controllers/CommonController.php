<?php

namespace app\modules\api\controllers;

use app\components\ApiHelper;
use Yii;


class CommonController extends \yii\rest\Controller
{


    public function actionGetWeeklyReports()
    {

        $postdata = ApiHelper::GetPostData();
        $required = ['year_month', 'week', 'student_id', 'academic_year', 'class', 'section', 'schoolCode'];
        foreach ($required as $feild) {
            if (!isset($postdata[$feild]) || trim($postdata[$feild]) === '') {
                return $this->asJson(ApiHelper::ResponseData("Failed", "401", "requried data missing " . $feild));
            }
        }

        $class = $postdata['class'];
        $section = $postdata['section'];
        $academic_year = $postdata['academic_year'];
        $student_id = $postdata['student_id'];
        $week = $postdata['week'];
        $year_month = $postdata['year_month'];
        $school_code = $postdata['schoolCode'];
        $weekly_reports_master_table = Yii::$app->db2->quoteTableName($school_code . 'weekly_reports_master');
        $weekly_reports_table = Yii::$app->db2->quoteTableName($school_code . 'weekly_reports');
        $subjecttable = Yii::$app->db2->quoteTableName($school_code . 'subject');

        try {


            $getweekly_mastr_Reports = (new \yii\db\Query())->select(['student_weekly_photo','id', 'year_month', 'week', 'student_id', 'academic_year', 'class', 'section', 'behaviour_participation', 'meal_time', 'motor_skill', 'teacher_remarks'])->from($weekly_reports_master_table)->where([
                'week' => $week,
                'student_id' => $student_id,
                'academic_year' => $academic_year,
                'class' => $class,
                'section' => $section,
                'year_month' => $year_month

            ])
                ->one(Yii::$app->db2);



            if (empty($getweekly_mastr_Reports)) {
                return $this->asJson(ApiHelper::ResponseData("Failed", "401", "weekly repots master data not Found"));
            }

            $getmaster_id = $getweekly_mastr_Reports['id'];

            $getweekly_Reports = (new \yii\db\Query())->select(['wrt.id', 'wrt.weekly_reports_master_id', 'wrt.subject', 'wrt.topic', 'wrt.remarks', 'st.subject_name'])->from($weekly_reports_table . ' wrt')->leftJoin($subjecttable . ' st', 'wrt.subject=st.id')->where([
                'weekly_reports_master_id' => $getmaster_id
            ])->all(\yii::$app->db2);

            if (empty($getweekly_Reports)) {
                return $this->asJson(ApiHelper::ResponseData("Failed", "401", "weekly reports data not Found"));
            }
            $data = [];
            foreach ($getweekly_Reports as $feilds) {
                $data[] = [
                    "id" => $feilds['id'],
                    "weekly_reports_master_id" => $feilds['weekly_reports_master_id'],
                    "subject_id" => $feilds['subject'],
                    "subject" => $feilds['subject_name'],
                    "topic" => $feilds['topic'],
                    "remarks" => $feilds['remarks']
                ];
            }



            return [
                'status' => 'Success',
                'code' => 200,
                'message' => 'weekly data fetched succesfully',
                'master_data' => $getweekly_mastr_Reports,
                'data' => $data
            ];
        } catch (\Exception $e) {
            return [
                'status' => 'Failed',
                'code' => 500,
                'message' => $e->getMessage()
            ];
        }
    }

    public function actionGetAppNotification()
    {

        $postData = ApiHelper::GetPostData();
        $required = ['schoolCode', 'academic_year', 'date'];
        for ($i = 0; $i < count($required); $i++) {
            if (!isset($postData[$required[$i]]) || trim($postData[$required[$i]]) === '') {
                return [
                    'status' => 'Failed',
                    'code' => 400,
                    'message' => 'missing  required feild ' . $required[$i]
                ];
            }
        }
        $school_code = trim($postData['schoolCode']);
        $academic_year = trim($postData['academic_year']);
        $date = date('Y-m-d', strtotime(trim($postData['date'])));
        // $startDate = date('Y-m-d', strtotime($date . ' -3 months'));
        $notification_table = $school_code . 'app_notification';

        try {

            $getappnotification = (new \yii\db\Query())->select(['id', 'type', 'academic_year', 'date', 'student_id', 'message'])->from($notification_table)->where([
                'academic_year' => $academic_year,
                //->andWhere(['between', 'date', $startDate, $date])

            ])
                ->orderBy(['date' => SORT_DESC])->all(\Yii::$app->db2);
            if (empty($getappnotification)) {
                return [
                    'status' => 'Failed',
                    'code' => 404,
                    'message' => 'App notification not found'
                ];
            } else {
                return [
                    'status' => 'Success',
                    'code' => 200,
                    'message' => 'App notification data fetched successfully',
                    'data' => $getappnotification
                ];
            }
        } catch (\Exception $e) {
            return [
                'status' => 'Failed',
                'code' => 500,
                'message' => $e->getMessage()
            ];
        }
    }

    public function actionGetAppCompanyInfo()
    {
        $postData = ApiHelper::GetPostData();
        $required = ['schoolCode'];
        foreach ($required as $feild) {
            if (!isset($postData[$feild]) || trim($postData[$feild]) === '') {
                return [
                    'status' => 'Failed',
                    'code' => 400,
                    'message' => 'missing  required feild ' . $feild
                ];
            }
        }

        $school_code = trim($postData['schoolCode']);
        $companyinfoTable = $school_code . 'company_info';
        try {
            $getcompanyDetails = (new \yii\db\Query())->select(['company_name', 'app_inout', 'app_weekly_reports', 'app_fees'])->from($companyinfoTable)->one(Yii::$app->db2);
            if (empty($getcompanyDetails)) {
                return [
                    'status' => 'Failed',
                    'code' => 404,
                    'message' => 'Company info Details not found'
                ];
            } else {
                return [
                    'status' => 'Success',
                    'code' => 200,
                    'message' => 'Company Info data fetched successfully',
                    'data' => $getcompanyDetails
                ];
            }
        } catch (\Exception $e) {
            return [
                'status' => 'Failed',
                'code' => 500,
                'message' => $e->getMessage()
            ];
        }
    }
}
