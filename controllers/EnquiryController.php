<?php

namespace app\controllers;

use Yii;
use yii\web\NotFoundHttpException;
use yii\helpers\ArrayHelper;
use app\models\Enquiry;
use app\models\EnquiryFollowupHistory;
use yii\helpers\Url;
use app\components\MenuHelper;
use app\components\Helper;
use yii\db\ActiveQuery;

use app\models\SiblingEnquiry;
use DateTime;
/**
 * EquipmentGroupController implements the CRUD actions for EquipmentGroup model.
 */
class EnquiryController extends BaseController 
{
 public function actionIndex()
{
    $route = $this->route;
    $actionList = MenuHelper::getActionHelper($route);
    $visibleList = MenuHelper::getActionVisibleHelper($route);
    $typeId = Yii::$app->request->get('typeId', '');

    date_default_timezone_set('Asia/Kolkata');

    $sDate = $_REQUEST['startDate'] ?? date('Y-m-01'); // 1st day of current month
$eDate = $_REQUEST['endDate'] ?? date('Y-m-t'); 

    $startDate = date('Y-m-d 00:00:00', strtotime($sDate));
    $endDate   = date('Y-m-d 23:59:59', strtotime($eDate));
// pr1($startDate);
// pr($endDate);
    $query = Enquiry::find()
        ->alias('se')
        ->joinWith('enquiryfollowup ef')
        ->joinWith(['siblings sib' => function (ActiveQuery $q) {
            $q->joinWith('enquiryfollowup sef');
        }])
        ->where([
            'or',
            ['between', 'se.enquiry_date', $startDate, $endDate],
            ['between', 'sib.enquiry_date', $startDate, $endDate]
        ])
        ->orderBy(['se.enquiry_date' => SORT_DESC, 'se.id' => SORT_DESC])
        ->asArray();

    if ($typeId === '0' || $typeId === '1') {
        $query->andWhere(['se.enquiry_type' => $typeId]);
    }

    $getData = $query->all();

    // Count joined
    $joinedCount = 0;
    foreach ($getData as $enquiry) {
        $isJoined = false;

        // Main enquiry joined
        if (!empty($enquiry['status']) && $enquiry['status'] == 4) {
            $isJoined = true;
        }

        // Main follow-up joined
        if (!empty($enquiry['enquiryfollowup']['enquiry_status']) &&
            $enquiry['enquiryfollowup']['enquiry_status'] == 4) {
            $isJoined = true;
        }

        // Sibling joined
        if (!empty($enquiry['siblings'])) {
            foreach ($enquiry['siblings'] as $sibling) {
                if (
                    (!empty($sibling['enquiry_status']) && $sibling['enquiry_status'] == 4) ||
                    (!empty($sibling['enquiryfollowup']['enquiry_status']) && $sibling['enquiryfollowup']['enquiry_status'] == 4)
                ) {
                    $joinedCount++;
                }
            }
        }

        if ($isJoined) {
            $joinedCount++;
        }
    }

    $domainUrl = Yii::$app->params['domain_url'];
    $enquiryStatus = Yii::$app->params['enquiryStatus'];
    $totalEnquiryCount = count($getData);
    $currentRole = Yii::$app->user->identity->role ?? 'Guest';

    return $this->render('index', [
        'domainUrl' => $domainUrl,
        'actionList' => $actionList,
        'visibleList' => $visibleList,
        'getData' => $getData,
        'enquiryStatus' => $enquiryStatus,
        'typeId' => $typeId,
        'totalEnquiryCount' => $totalEnquiryCount,
        'getTotalJoinedCount' => $joinedCount,
        'currentRole' => $currentRole,
        'startDate' => $startDate,
        'endDate' => $endDate,
    ]);
}


  public function actionCreate()
  {
    $domainUrl = Yii::$app->params['domain_url'];
    $model = new Enquiry();
    // pr($model);
    $courseNameList= \app\components\Helper::getAllGrade();
    $referenceTypeList= \app\components\Helper::getAllReferenceType();
    $enquiryStatus = Yii::$app->params['enquiryStatus'];
    $enquiryType = Yii::$app->params['enquiryType'];
    $employeesList = \app\components\Helper::getActiveEmployees();
    return $this->renderAjax(
      'create',
      [
        'domainUrl' => $domainUrl,
        'model' => $model,
        'courseNameList' => $courseNameList,
        'referenceTypeList' => $referenceTypeList,
        'enquiryStatus'=>$enquiryStatus,
        'enquiryType'=>$enquiryType,
        'employeesList'=>$employeesList
      ]
    );
  }

  public function actionCreateSibling()
  {
    $domainUrl = Yii::$app->params['domain_url'];
    $model = new SiblingEnquiry();
    // pr($model);
    $courseNameList= \app\components\Helper::getAllGrade();
    $enquiryStatus = Yii::$app->params['enquiryStatus'];
    return $this->renderAjax(
      'create_sibling',
      [
        'domainUrl' => $domainUrl,
        'model' => $model,
        'courseNameList' => $courseNameList,
        'enquiryStatus'=>$enquiryStatus
      ]
    );
  }
  public function actionUpdateSibling()
  {
    $domainUrl = Yii::$app->params['domain_url'];
    $id=$_POST['id'];
    $model = SiblingEnquiry::find()->where(['id'=>$id])->one();
    // pr($model);
    $courseNameList= \app\components\Helper::getAllGrade();
    $enquiryStatus = Yii::$app->params['enquiryStatus'];
    return $this->renderAjax(
      'update_sibling',
      [
        'domainUrl' => $domainUrl,
        'model' => $model,
        'courseNameList' => $courseNameList,
        'enquiryStatus'=>$enquiryStatus
      ]
    );
  }

  public function actionView() {
    // pr($_REQUEST);
    $id = isset($_REQUEST['id']) ? $_REQUEST['id'] :'';
    $domainUrl=Yii::$app->params['domain_url'];
    if(empty($id)){
      return $this->render('nodata', [
        'domainUrl'=>$domainUrl
       
      ]);
    }else{
      
      $currentDate = date('Y-m-d');
      date_default_timezone_set('Asia/Kolkata');
      $getStartDate = date('Y-m-d', strtotime($currentDate));
      $getStartDateWithTime = $getStartDate . ' ' . date('00:00:00');
      $getEndDate = date('Y-m-d', strtotime($currentDate));
      $getEndDateWithTime = $getEndDate . ' ' . date('23:59:59');
      $startDate = $getStartDateWithTime;
      $endDate = $getEndDateWithTime;
     
      $classNameList = \app\components\Helper::getAllGrade();
      $enquiryStatus = Yii::$app->params['enquiryStatus'];
      $enquiryType = Yii::$app->params['enquiryType'];
      $schoolCode = Helper::getSchoolCode();
      $model = Enquiry::find()->joinwith('enquiryfollowup')->where([$schoolCode.'students_enquiry.id'=>$id])->asArray()->one();
   
      $referenceType = \app\components\Helper::getReferenceTypeInfo([$model['reference_type']]);
      $getSiblingEnquiry=SiblingEnquiry::find()->joinwith('enquiryfollowup')->where([$schoolCode.'sibling_enquiry.enquiry_id'=>$id])->asArray()->all();
    
  
      return $this->render('view', [
        'domainUrl'=>$domainUrl,
        'model'=>$model,
        'startDate'=>$startDate,
        'endDate'=>$endDate,
        'classNameList'=>$classNameList,
        'enquiryStatus'=>$enquiryStatus,
        'referenceType'=>$referenceType,
        'getSiblingEnquiry'=>$getSiblingEnquiry,
        'enquiryType'=>$enquiryType
      ]);
    }
    
}

  public function actionUpdate()
  {
    // pr($_REQUEST);
    $id = $_REQUEST['id'];
  $model = $this->findModel($id);
  $courseNames = json_decode($model['admission_for']);
        $domainUrl = Yii::$app->params['domain_url'];
        $courseNameList= \app\components\Helper::getAllGrade();
    $referenceTypeList= \app\components\Helper::getAllReferenceType();
    $enquiryStatus = Yii::$app->params['enquiryStatus'];
    $enquiryType = Yii::$app->params['enquiryType'];
    $employeesList = \app\components\Helper::getActiveEmployees();
          return $this->renderAjax('update', [
               'model' => $model,
               'id'=>$id,
              'domainUrl'=>$domainUrl,
              'courseNameList' => $courseNameList,
              'referenceTypeList' => $referenceTypeList,
              'enquiryStatus'=>$enquiryStatus,
              'courseNames'=>$courseNames,
              'enquiryType'=>$enquiryType,
              'employeeslist'=>$employeesList
    ]);
  }


  protected function findModel($id)
  {
      if (($model = Enquiry::findOne($id)) !== null) {
          return $model;
      } else {
          throw new NotFoundHttpException('The requested page does not exist.');
      }
  }

  public function actionDelete() {
    // pr('ff');
    $id  = $_POST["id"];
    Enquiry::deleteAll(['id'=>$id]);
    EnquiryFollowupHistory::deleteAll(['enquiry_student_id'=>$id]);
    return true;
 }
  
}