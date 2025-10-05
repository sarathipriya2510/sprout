<?php

namespace app\controllers;

use app\components\Helper;
use app\models\Grade;
use app\models\FeesType;
use app\models\FeesStructure;
use app\models\SpecialProgramFeesCategory;
use app\models\SpecialProgramNames;
use yii\helpers\ArrayHelper;
use Yii;

class FeesmasterApiController extends \yii\rest\Controller
{
    public function actionCreateGrade()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $postData = \yii::$app->request->post();
        //    pr($postData);

        $grade = new Grade;

        $grade->grade_name = isset($postData['courseName']) ? $postData['courseName']:'';
        $grade->description = $postData['description'];

        try {
            if (!$grade->save()) {
                pr($grade->getErrors());
                $result['msg'] = "Grade not created";
                $result['Response'] = "failed";
            } else {
                $result['msg'] = "Grade created successfully";
                $result['Response'] = "ok";
                $result['data'] = $grade;
            }
        } catch (\Exception $e) {
            $result['Response'] = "failed";
            $result['message'] = 'Unexpected Error';
            pr($e);
        }

        echo json_encode($result);
        die();
    }

    public function actionUpdateGrade()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $postData = \yii::$app->request->post();
        //  pr($postData);

        $grade = Grade::find()->where(['id' => $postData['id']])->one();
        $grade->grade_name = isset($postData['courseName']) ? $postData['courseName']:'';
        $grade->description = $postData['description'];

        try {
            if (!$grade->save()) {
                pr($grade->getErrors());
                $result['msg'] = "Grade not updated";
                $result['Response'] = "failed";
            } else {
                $result['msg'] = "Grade updated successfully";
                $result['Response'] = "ok";
                $result['data'] = $grade;
            }
        } catch (\Exception $e) {
            $result['Response'] = "failed";
            $result['message'] = 'Unexpected Error';
            pr($e);
        }

        echo json_encode($result);
        die();
    }

    public function actionGetGradeDetails()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $getData = \yii::$app->request->Get();
        $getCourseData = Grade::find()->orderby(['id' => SORT_DESC])->asArray()->all();

        $courseList = [];
        foreach ($getCourseData as $courseData) {
            $courseDataList = [];
            $courseDataList['id'] = $courseData['id'];
            $courseDataList['gradeName'] = ucfirst($courseData['grade_name']);
            $courseDataList['description'] = ucfirst($courseData['description']);
            $courseList[] = $courseDataList;
        }
        try {
            if (!empty($courseList)) {

                $result['Response'] = "Success";
                $result['code'] = 200;
                $result['msg'] = "Get Grade Names Successfully";
                $result['data'] = $courseList;
            } else {
                $result['Response'] = "Failed";
                $result['code'] = 401;
                $result['data'] = "No Grade Names Exist";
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

    public function actionCreateProgram()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $postData = \yii::$app->request->post();
        //    pr($postData);

        $programName = new SpecialProgramNames();

        $programName->special_program_name = isset($postData['programName']) ? $postData['programName']:'';
        $programName->category = isset($postData['category']) ? $postData['category']:'';
        $programName->amount = isset($postData['amount']) ? $postData['amount']:'';
        $programName->description = isset($postData['description']) ? $postData['description']:'';

        try {
            if (!$programName->save()) {
                pr($programName->getErrors());
                $result['msg'] = "Special program name not created";
                $result['Response'] = "failed";
            } else {
                $result['msg'] = "Special program name created successfully";
                $result['Response'] = "ok";
                $result['data'] = $programName;
            }
        } catch (\Exception $e) {
            $result['Response'] = "failed";
            $result['message'] = 'Unexpected Error';
            pr($e);
        }

        echo json_encode($result);
        die();
    }

    public function actionUpdateProgram()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $postData = \yii::$app->request->post();
        //  pr($postData);

        $programName = SpecialProgramNames::find()->where(['id' => $postData['id']])->one();
        $programName->special_program_name = isset($postData['programName']) ? $postData['programName']:'';
        $programName->category = isset($postData['category']) ? $postData['category']:'';
        $programName->amount = isset($postData['amount']) ? $postData['amount']:'';
        $programName->description = isset($postData['description']) ? $postData['description']:'';

        try {
            if (!$programName->save()) {
                pr($programName->getErrors());
                $result['msg'] = "Grade not updated";
                $result['Response'] = "failed";
            } else {
                $result['msg'] = "Grade updated successfully";
                $result['Response'] = "ok";
                $result['data'] = $programName;
            }
        } catch (\Exception $e) {
            $result['Response'] = "failed";
            $result['message'] = 'Unexpected Error';
            pr($e);
        }

        echo json_encode($result);
        die();
    }

    public function actionGetProgramDetails()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $getData = \yii::$app->request->Get();
        $getProgramData = SpecialProgramNames::find()->orderby(['id' => SORT_DESC])->asArray()->all();
        $categoryInfo = Yii::$app->params['category'];
        $courseList = [];
        foreach ($getProgramData as $programData) {
            $courseDataList = [];
            $courseDataList['id'] = $programData['id'];
            $courseDataList['programName'] = isset($programData['special_program_name']) ? ucfirst($programData['special_program_name']):'';
            // $courseDataList['category'] = isset($programData['category']) ? $categoryInfo[$programData['category']]:'';
            $courseDataList['amount'] = isset($programData['amount']) ?  number_format($programData['amount'], 2, '.', ','):'';
            $courseDataList['description'] = isset($programData['description']) ? ucfirst($programData['description']):'';
            $courseList[] = $courseDataList;
        }
        try {
            if (!empty($courseList)) {

                $result['Response'] = "Success";
                $result['code'] = 200;
                $result['msg'] = "Get Special program Names Successfully";
                $result['data'] = $courseList;
            } else {
                $result['Response'] = "Failed";
                $result['code'] = 401;
                $result['data'] = "No Special Program Names Exist";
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

    public function actionCreateFeesType()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $postData = \yii::$app->request->post();
        //    pr($postData);

        $feesType = new FeesType;

        $feesType->fees_type = $postData['feesType'];
        $feesType->description = $postData['description'];

        try {
            if (!$feesType->save()) {
                pr($feesType->getErrors());
                $result['msg'] = "Fees type not created";
                $result['Response'] = "failed";
            } else {
                $result['msg'] = "Fees type created successfully";
                $result['Response'] = "ok";
                $result['data'] = $feesType;
            }
        } catch (\Exception $e) {
            $result['Response'] = "failed";
            $result['message'] = 'Unexpected Error';
            pr($e);
        }

        echo json_encode($result);
        die();
    }

    public function actionUpdateFeesType()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $postData = \yii::$app->request->post();
        //  pr($postData);

        $feesType = FeesType::find()->where(['id' => $postData['id']])->one();
        $feesType->fees_type = $postData['feesType'];
        $feesType->description = $postData['description'];

        try {
            if (!$feesType->save()) {
                pr($feesType->getErrors());
                $result['msg'] = "Fees type not updated";
                $result['Response'] = "failed";
            } else {
                $result['msg'] = "Fees type updated successfully";
                $result['Response'] = "ok";
                $result['data'] = $feesType;
            }
        } catch (\Exception $e) {
            $result['Response'] = "failed";
            $result['message'] = 'Unexpected Error';
            pr($e);
        }

        echo json_encode($result);
        die();
    }

    public function actionGetFeesTypeDetails()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $getData = \yii::$app->request->Get();
        $getFeesData = FeesType::find()->orderby(['id' => SORT_DESC])->asArray()->all();

        $feesTypeList = [];
        foreach ($getFeesData as $feesData) {
            $feesTypeDataList = [];
            $feesTypeDataList['id'] = $feesData['id'];
            $feesTypeDataList['feesType'] = ucfirst($feesData['fees_type']);
            $feesTypeDataList['description'] = ucfirst($feesData['description']);
            $feesTypeList[] = $feesTypeDataList;
        }
        try {
            if (!empty($feesTypeList)) {

                $result['Response'] = "Success";
                $result['code'] = 200;
                $result['msg'] = "Get Fees Type Successfully";
                $result['data'] = $feesTypeList;
            } else {
                $result['Response'] = "Failed";
                $result['code'] = 401;
                $result['data'] = "No Fees Type Exist";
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

    public function actionCreateFeesCategory()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $postData = \yii::$app->request->post();
        //    pr($postData);

        $feesCategory = new SpecialProgramFeesCategory();

        $feesCategory->fees_category = $postData['feesCategory'];
        $feesCategory->description = $postData['description'];

        try {
            if (!$feesCategory->save()) {
                pr($feesCategory->getErrors());
                $result['msg'] = "Fees category not created";
                $result['Response'] = "failed";
            } else {
                $result['msg'] = "Fees category created successfully";
                $result['Response'] = "ok";
                $result['data'] = $feesCategory;
            }
        } catch (\Exception $e) {
            $result['Response'] = "failed";
            $result['message'] = 'Unexpected Error';
            pr($e);
        }

        echo json_encode($result);
        die();
    }

    public function actionUpdateFeesCategory()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $postData = \yii::$app->request->post();
        //  pr($postData);

        $feesCategory = SpecialProgramFeesCategory::find()->where(['id' => $postData['id']])->one();
        $feesCategory->fees_category = $postData['feesCategory'];
        $feesCategory->description = $postData['description'];

        try {
            if (!$feesCategory->save()) {
                pr($feesCategory->getErrors());
                $result['msg'] = "Fees category not updated";
                $result['Response'] = "failed";
            } else {
                $result['msg'] = "Fees category updated successfully";
                $result['Response'] = "ok";
                $result['data'] = $feesCategory;
            }
        } catch (\Exception $e) {
            $result['Response'] = "failed";
            $result['message'] = 'Unexpected Error';
            pr($e);
        }

        echo json_encode($result);
        die();
    }

    public function actionGetFeesCategoryDetails()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $getData = \yii::$app->request->Get();
        $getFeesCategoryData = SpecialProgramFeesCategory::find()->orderby(['id' => SORT_DESC])->asArray()->all();

        $feesCategoryList = [];
        foreach ($getFeesCategoryData as $feesCategory) {
            $feesCategoryDataList = [];
            $feesCategoryDataList['id'] = $feesCategory['id'];
            $feesCategoryDataList['feesCategory'] = ucfirst($feesCategory['fees_category']);
            $feesCategoryDataList['description'] = ucfirst($feesCategory['description']);
            $feesCategoryList[] = $feesCategoryDataList;
        }
        try {
            if (!empty($feesCategoryList)) {

                $result['Response'] = "Success";
                $result['code'] = 200;
                $result['msg'] = "Get Fees Category Successfully";
                $result['data'] = $feesCategoryList;
            } else {
                $result['Response'] = "Failed";
                $result['code'] = 401;
                $result['data'] = "No Fees Category Exist";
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
