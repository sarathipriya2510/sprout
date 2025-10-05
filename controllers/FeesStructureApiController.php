<?php

namespace app\controllers;

use app\components\Helper;
use app\models\Grade;
use app\models\FeesStructure;
use app\models\AcademicYear;
use app\models\FeesType;
use yii\helpers\ArrayHelper;
use Yii;

class FeesStructureApiController extends \yii\rest\Controller
{
    public function actionCreateFeesStructure()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $postData = \yii::$app->request->post();
        //    pr($postData);
        $feesStructure = new FeesStructure;

        $feesStructure->academic_year = isset($postData['academicYear'])?$postData['academicYear']:'';
        $feesStructure->grade_id = isset($postData['gradeId'])?$postData['gradeId']:'';
        $feesStructure->fees_type = isset($postData['feesType'])?$postData['feesType']:'';
        // $feesStructure->due_date = isset($postData['dueDate'])?date('Y-m-d', strtotime($postData['dueDate'])):null;
        if($postData['dueDate']!=''){
        $feesStructure->due_date = date('Y-m-d', strtotime($postData['dueDate']));
        }else{
            $feesStructure->due_date ='';  
        }
        $feesStructure->amount = isset($postData['amount'])?$postData['amount']:'';
        $feesStructure->fine_amount = isset($postData['fineAmount'])?$postData['fineAmount']:'';
        // pr($feesStructure);
        try {
            if (!$feesStructure->save()) {
                pr($feesStructure->getErrors());
                $result['msg'] = "Fees Structure not created";
                $result['Response'] = "failed";
            } else {
                $result['msg'] = "Fees Structure created successfully";
                $result['Response'] = "ok";
                $result['data'] = $feesStructure;
            }
        } catch (\Exception $e) {
            $result['Response'] = "failed";
            $result['message'] = 'Unexpected Error';
            pr($e);
        }

        echo json_encode($result);
        die();
    }

    public function actionUpdateFeesStructure()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $postData = \yii::$app->request->post();
        //  pr($postData);
        $feesStructureInfo = FeesStructure::find()->where(['id' => $postData['id']])->one();
        // pr($feesStructure);
        if ($postData['editacademicYear'] == $feesStructureInfo['academic_year']) {
            $feesStructure = FeesStructure::find()->where(['id' => $postData['id']])->one();
        } else {
            $feesStructure = new FeesStructure;
        }
        $feesStructure->academic_year = $postData['editacademicYear'];
        $feesStructure->grade_id = $postData['editgradeId'];
        $feesStructure->fees_type = $postData['editfeesType'];
        if($postData['dueDate']!=''){
            $feesStructure->due_date = date('Y-m-d', strtotime($postData['dueDate']));
            }else{
                $feesStructure->due_date ='';  
            }
        $feesStructure->amount = $postData['editamount'];
        $feesStructure->fine_amount = $postData['editfineAmount'];
        // pr($feesStructure);
        try {
            if (!$feesStructure->save()) {
                pr($feesStructure->getErrors());
                $result['msg'] = "Fees Structure not updated";
                $result['Response'] = "failed";
            } else {
                $result['msg'] = "Fees Structure updated successfully";
                $result['Response'] = "ok";
                $result['data'] = $feesStructure;
            }
        } catch (\Exception $e) {
            $result['Response'] = "failed";
            $result['message'] = 'Unexpected Error';
            pr($e);
        }

        echo json_encode($result);
        die();
    }

    public function actionDeleteFeesStructure()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $postData = \yii::$app->request->post();
        // pr($postData);
        $feesStructure = FeesStructure::deleteAll(['id' => $postData['id']]);
        try {
            if ($feesStructure != 0) {
                // pr($attendance->getErrors());
                $result['msg'] = "Fees Structure Details not Deleted";
                $result['Response'] = "failed";
            } else {
                $result['msg'] = "Fees Structure Details Deleted Successfully";
                $result['Response'] = "ok";
                $result['data'] = $feesStructure;
            }
        } catch (\Exception $e) {
            $result['Response'] = "failed";
            $result['message'] = 'Unexpected Error';
            pr($e);
        }

        echo json_encode($result);
        die();
    }

    public function actionGetFeesStructureDetails()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $getData = \yii::$app->request->Get();
        // pr($getData);
        $currentAcademicYearInfo = AcademicYear::find()->orderby(['id' => SORT_DESC])->one();
        // $currentAcademicYear = isset($getData['academicYear']) ? $getData['academicYear'] : $currentAcademicYearInfo['id'];
        $currentAcademicYear = isset($_SESSION['academicYearId']) ? $_SESSION['academicYearId'] : '';

        // if(!empty($getData['academicYear'])){
        $getFeesData = FeesStructure::find()->where(['academic_year' => $currentAcademicYear])->orderby(['id' => SORT_DESC])->asArray()->all();
        // }else{
        //     $getFeesData = FeesStructure::find()->orderby(['id' => SORT_DESC])->asArray()->all();
        // }
        $feesStructureList = [];
        foreach ($getFeesData as $feesData) {
            $feesDataList = [];
            $feesDataList['id'] = $feesData['id'];
            $feesDataList['gradeName'] = isset($feesData['grade_id']) ? \app\components\Helper::getGradeInfo($feesData['grade_id']) : '';
            $feesDataList['feesType'] = isset($feesData['fees_type']) ? \app\components\Helper::feesTypeInfo($feesData['fees_type']) : '';
            $feesDataList['amount'] = isset($feesData['amount']) ? number_format((float) $feesData['amount'], 2, '.', '') : '0.00';
            $feesDataList['dueDate'] = isset($feesData['due_date']) ? date('d-m-Y', strtotime($feesData['due_date'])) : '';
            $feesDataList['fineAmount'] = isset($feesData['fine_amount']) ? number_format((float) $feesData['fine_amount'], 2, '.', '') : '0.00';
            $feesStructureList[] = $feesDataList;
        }
        try {
            if (!empty($feesStructureList)) {

                $result['Response'] = "Success";
                $result['code'] = 200;
                $result['msg'] = "Get Fees Structure Successfully";
                $result['data'] = $feesStructureList;
            } else {
                $result['Response'] = "Failed";
                $result['code'] = 401;
                $result['data'] = "No Fees Structure Exist";
            }
        } catch (\Exception $e) {
            $result['Response'] = "Failed";
            $result['code'] = 401;
            $result['message'] = 'Unexpected Error';
            pr($e);
        }
        echo json_encode($result);
        die();
    }
}
