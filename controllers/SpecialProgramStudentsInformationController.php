<?php

namespace app\controllers;

use Yii;
use yii\web\NotFoundHttpException;
use yii\helpers\ArrayHelper;
use app\models\SpecialProgramStudents;
use app\models\InvoiceMaster;
use app\models\Invoice;
use app\models\Transaction;
use yii\helpers\Url;
use app\components\MenuHelper;
use app\components\Helper;
use yii\data\ArrayDataProvider;

/**
 * EquipmentGroupController implements the CRUD actions for EquipmentGroup model.
 */
class SpecialProgramStudentsInformationController extends BaseController 
{
  public function actionIndex()
  {
    $route = $this->route;
    $actionList = MenuHelper::getActionHelper($route);
    $visibleList = MenuHelper::getActionVisibleHelper($route);
    $dateVariable      = strtotime(date('Y-m-d'));
    $last90Days = date('Y-m-d', strtotime('-90 days', $dateVariable));
    $sDate = isset($_REQUEST['startDate']) ? $_REQUEST['startDate'] : $last90Days;
    $eDate =  isset($_REQUEST['endDate']) ? $_REQUEST['endDate'] : date('Y-m-d');
    date_default_timezone_set('Asia/Kolkata');
    $getStartDate = date('Y-m-d', strtotime($sDate));
    $getStartDateWithTime = $getStartDate . ' ' . date('00:00:00');
    $getEndDate = date('Y-m-d', strtotime($eDate));
    $getEndDateWithTime = $getEndDate . ' ' . date('23:59:59');
    $startDate = $getStartDateWithTime;
    $endDate = $getEndDateWithTime;
    
    $academicYearId = isset($_SESSION['academicYearId']) ? $_SESSION['academicYearId'] :'';
    $getData = SpecialProgramStudents::find()->where(['academic_year'=>$academicYearId])->orderby(['id' => SORT_DESC])->asArray()->all();
    // pr($getData);
    $currentRole = Yii::$app->user->identity->role ?? 'Guest';
    // pr($currentRole);
    $domainUrl = Yii::$app->params['domain_url'];
    return $this->render('index', [
      'domainUrl' => $domainUrl,
      'actionList' => $actionList,
      'visibleList' => $visibleList, 
      'getData' => $getData,
      'startDate' => $startDate, 
      'endDate' => $endDate,
      'currentRole'=>$currentRole
    ]);
  }

  public function actionCreate()
  {
    $domainUrl = Yii::$app->params['domain_url'];
    $model = new SpecialProgramStudents();
    // pr($model);
    $academicYearId = $_SESSION['academicYearId'];
    $programNameList= \app\components\Helper::getAllSpecialProgramNames();
    $referenceTypeList= \app\components\Helper::getAllReferenceType();
    $gender = Yii::$app->params['gender'];
    $classNameList = \app\components\Helper::getAllGrade();
    return $this->renderAjax(
      'create',
      [
        'domainUrl' => $domainUrl,
        'model' => $model,
        'programNameList' => $programNameList,
        'referenceTypeList' => $referenceTypeList,
        'gender'=>$gender,
        'academicYearId'=>$academicYearId,
        'classNameList'=>$classNameList,
      ]
    );
  }

  public function actionUpdate()
  {
    // pr($_REQUEST);
    $id = $_REQUEST['id'];
  $model = $this->findModel($id);
  $programNameList= \app\components\Helper::getAllSpecialProgramNames();
  $referenceTypeList= \app\components\Helper::getAllReferenceType();
  $gender = Yii::$app->params['gender'];
  $classNameList = \app\components\Helper::getAllGrade();
  $domainUrl = Yii::$app->params['domain_url'];
  $checkWhatsappNumber = isset($model['check_whatsapp_no'])?$model['check_whatsapp_no']:'';
  // pr($checkWhatsappNumber);
          return $this->renderAjax('update', [
               'model' => $model,
               'id'=>$id,
              'domainUrl'=>$domainUrl,
              'programNameList' => $programNameList,
              'referenceTypeList' => $referenceTypeList,
              'gender'=>$gender,
              'classNameList'=>$classNameList,
              'checkWhatsappNumber'=>$checkWhatsappNumber
            ]);
  }

  public function actionView() {
    // pr($_REQUEST);
    $id = $_REQUEST['id'];
    $programNameList= \app\components\Helper::getAllSpecialProgramNames();
    $referenceTypeList= \app\components\Helper::getAllReferenceType();
    $gender = Yii::$app->params['gender'];
    $classNameList = \app\components\Helper::getAllGrade();
    $domainUrl = Yii::$app->params['domain_url'];
    $checkWhatsappNumber = isset($model['check_whatsapp_no'])?$model['check_whatsapp_no']:'';
    $model = SpecialProgramStudents::find()->where(['id'=>$id])->asArray()->one();
    return $this->render('view', [
      'domainUrl'=>$domainUrl,
      'model'=>$model,
      'programNameList' => $programNameList,
      'referenceTypeList' => $referenceTypeList,
      'gender'=>$gender,
      'classNameList'=>$classNameList,
      'checkWhatsappNumber'=>$checkWhatsappNumber
    ]);
}

  protected function findModel($id)
  {
      if (($model = SpecialProgramStudents::findOne($id)) !== null) {
          return $model;
      } else {
          throw new NotFoundHttpException('The requested page does not exist.');
      }
  }

  public function actionDelete() {
    // pr('ff');
    $id  = $_REQUEST['id'];
    SpecialProgramStudents::deleteAll(['id'=>$id]);
    // InvoiceMaster::deleteAll(['special_program_student_id'=>$id]);
    // Invoice::deleteAll(['special_program_student_id'=>$id]);
    // Transaction::deleteAll(['special_program_student_id'=>$id]);
    return true;
 }

    public function actionCheckMobileNumber() {
                               
      $contactNumber=$_REQUEST['contactNumber'];
      $existId=$_REQUEST['id'];
      $checkContactNumber=[];
      if($existId==0){
         $checkContactNumber=SpecialProgramStudents::find()->where(['contact_no'=>$contactNumber])->asArray()->one();
      }else{
         $checkContactNumber=SpecialProgramStudents::find()->where(['contact_no'=>$contactNumber])->andwhere(['!=','id',$existId])->asArray()->one();
      }
      if(!empty($checkContactNumber)){
           return 1;
      }else{
           return 0;
      }
    
    }

    public function actionCheckWhatsappNumber() {
                               
      $whatsappNumber=$_REQUEST['whatsappNumber'];
      $existId=$_REQUEST['id'];
      $checkWhatsappNumber=[];
      if($existId==0){
         $checkWhatsappNumber=SpecialProgramStudents::find()->where(['whatsapp_no'=>$whatsappNumber])->asArray()->one();
      }else{
         $checkWhatsappNumber=SpecialProgramStudents::find()->where(['whatsapp_no'=>$whatsappNumber])->andwhere(['!=','id',$existId])->asArray()->one();
      }
      if(!empty($checkWhatsappNumber)){
           return 1;
      }else{
           return 0;
      }
    
    }


}