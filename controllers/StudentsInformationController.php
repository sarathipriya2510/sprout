<?php

namespace app\controllers;

use Yii;
use yii\web\NotFoundHttpException;
use yii\helpers\ArrayHelper;
use app\models\StudentCourses;
use app\models\StudentMaster;
use app\models\AcademicYear;
use yii\helpers\Url;
use app\components\MenuHelper;
use app\components\Helper;
use app\models\InvoiceMaster;
use app\models\FeesStructure;
use app\models\NotAttentedTermsHistory;


/**
 * EquipmentGroupController implements the CRUD actions for EquipmentGroup model.
 */
class StudentsInformationController extends BaseController
{
  public function actionIndex()
  {
    $route = $this->route;
    $academicYearId = isset($_SESSION['academicYearId']) ? $_SESSION['academicYearId'] :'';
    $actionList = MenuHelper::getActionHelper($route);
    $visibleList = MenuHelper::getActionVisibleHelper($route);
    $currentAcademicYearInfo = AcademicYear::find()->orderby(['id' => SORT_DESC])->asArray()->one(); 
    // pr($academicYearId); $academicYearId = isset($_SESSION['academicYearId']) ? $_SESSION['academicYearId'] : '';
//pr($_SESSION['academicYearId']);
    $schoolCode = Helper::getSchoolCode();
    // $getData = StudentMaster::find()->joinwith('studentcourses')->where([$schoolCode.'student_master.status'=>1])->andwhere([$schoolCode.'student_courses.academic_year'=>$academicYearId])->orderby(['id' => SORT_DESC])->asArray()->all();
      $getData = StudentCourses::find()->joinwith('studentmaster')->where([$schoolCode.'student_courses.course_status'=>1])->andwhere([$schoolCode.'student_courses.academic_year'=>$_SESSION['academicYearId']])->orderby([$schoolCode.'student_courses.updated_on' => SORT_DESC])->asArray()->All();
    $domainUrl = Yii::$app->params['domain_url'];
    $genderList = Yii::$app->params['gender'];
    $gradeList= \app\components\Helper::getAllGrade();
    $sectionsList= \app\components\Helper::getAllSection();
    if ($currentAcademicYearInfo !== null && $academicYearId == $currentAcademicYearInfo['id']) {
      $permissionAccess = 1;
  } else {
      $permissionAccess = 0;
  }

    // pr($getData);
    return $this->render('index', [
      'domainUrl' => $domainUrl,
      'actionList' => $actionList,
      'visibleList' => $visibleList, 
      'genderList'=>$genderList,
      'gradeList'=>$gradeList,
      'sectionsList'=>$sectionsList,
      'getData' => $getData,
      'currentAcademicYearInfo'=>$currentAcademicYearInfo,
      'permissionAccess'=>$permissionAccess
    ]);
  }

  public function actionCreate()
  {
    $domainUrl = Yii::$app->params['domain_url'];
    $model = new StudentMaster();
    // pr($model);
    $academicYearId = isset($_SESSION['academicYearId']) ? $_SESSION['academicYearId'] :'';
    $gradeList= \app\components\Helper::getAllGrade();
    $bloodGroupList= \app\components\Helper::getAllBloodGroup();
    $referenceTypeList= \app\components\Helper::getAllReferenceType();
    $academicYearList= \app\components\Helper::getAllAcademicYear();
    $sectionsList= \app\components\Helper::getAllSection();
    $currentAcademicYearInfo=AcademicYear::find()->orderBy(['id' => SORT_DESC])->asArray()->one();
    $medicalProblem = Yii::$app->params['medicalProblem'];
    $gender = Yii::$app->params['gender'];
    $vaccinatedStatus = Yii::$app->params['vaccineStatus'];
    $medicalProblemStatus = Yii::$app->params['vaccineStatus'];
    $religion = Yii::$app->params['religion'];
    $siblingList=\app\components\Helper::getAllCurrentAcademicstudentssibling($academicYearId);
    // pr()
    $getEnquiryLink=$domainUrl.'enquiry/index';
    return $this->renderAjax(
      'create',
      [
        'domainUrl' => $domainUrl,
        'model' => $model,
        'gradeList'=>$gradeList,
        'referenceTypeList'=>$referenceTypeList,
        'bloodGroupList'=>$bloodGroupList,
        'academicYearList'=>$academicYearList,
        'sectionsList'=>$sectionsList,
        'medicalProblem'=>$medicalProblem,
        'gender'=>$gender,
        'academicYearId'=>$academicYearId,
        'vaccinatedStatus'=>$vaccinatedStatus,
              'medicalProblemStatus'=>$medicalProblemStatus,
        'religion'=>$religion,
        'currentAcademicYearInfo'=>$currentAcademicYearInfo,
        'siblingList'=>$siblingList,
        'getEnquiryLink'=>$getEnquiryLink
    ]);
  }

  public function actionUpdate()
  {
    // pr($_REQUEST);
    $id = $_REQUEST['id'];
    $currentAcademicYearInfo=AcademicYear::find()->orderBy(['id' => SORT_DESC])->asArray()->one();
    //  $allAcademicYear=AcademicYear::find()->orderBy(['id' => SORT_DESC])->asArray()->all();
    // pr($allAcademicYear);
  $model = $this->findModel($id);
  $model2 =  StudentCourses::find()->where(['student_id'=>$id])->andwhere(['academic_year'=>$_SESSION['academicYearId']])->asArray()->one();
//  pr($model2);
  // pr($model2);
  if(!empty($model['student_photo'])){
$studentPhoto = Yii::$app->params['domain_url'] . '/uploads/student_photo/' .$id.'/'.$model['student_photo'];

  }else{
    $studentPhoto = Yii::$app->params['domain_url'] . '/lib/img/no_image.png';

  }
   if(!empty($model['father_photo'])){
     $fatherPhoto = Yii::$app->params['domain_url'] . '/uploads/father_photo/' .$id.'/'.$model['father_photo'];
   }else{
    $fatherPhoto = Yii::$app->params['domain_url'] . '/lib/img/no_image.png';

  }
    if(!empty($model['mother_photo'])){
 $motherPhoto = Yii::$app->params['domain_url'] . '/uploads/mother_photo/' .$id.'/'.$model['mother_photo'];
    }else{
    $motherPhoto = Yii::$app->params['domain_url'] . '/lib/img/no_image.png';

  }
     if(!empty($model['aadhar_document'])){
      $aadharDoc = Yii::$app->params['domain_url'] . '/uploads/aadhar_document/'.$id.'/'.$model['aadhar_document'];
     }else{
    $aadharDoc = '';

  }
   if(!empty($model['birth_document'])){
 $birthDoc = Yii::$app->params['domain_url'] . '/uploads/birth_document/' .$id.'/'.$model['birth_document'];
   }else{
    $birthDoc = '';

  }
  
        $domainUrl = Yii::$app->params['domain_url'];
        $gradeList= \app\components\Helper::getAllGrade();
    $bloodGroupList= \app\components\Helper::getAllBloodGroup();
   
    $referenceTypeList= \app\components\Helper::getAllReferenceType();
    $academicYearList= \app\components\Helper::getAllAcademicYear();
    $sectionsList= \app\components\Helper::getAllSection();
 
    $medicalProblem = Yii::$app->params['medicalProblem'];
    $gender = Yii::$app->params['gender'];
    $vaccinatedStatus = Yii::$app->params['vaccineStatus'];
    $medicalProblemStatus = Yii::$app->params['vaccineStatus'];
    $religion = Yii::$app->params['religion'];
    $academicYearId = isset($_SESSION['academicYearId']) ? $_SESSION['academicYearId'] :'';
    $siblingList=\app\components\Helper::getAllCurrentAcademicstudentssibling($academicYearId);

// pr($model->sibling);
// pr($siblingList);
// pr($model);
    return $this->renderAjax('update', [
               'model' => $model,
               'model2'=>$model2,
               'id'=>$id,
              'domainUrl'=>$domainUrl,
              'gradeList'=>$gradeList,
              'referenceTypeList'=>$referenceTypeList,
              'bloodGroupList'=>$bloodGroupList,
              'academicYearList'=>$academicYearList,
              'sectionsList'=>$sectionsList,
              'medicalProblem'=>$medicalProblem,
              'gender'=>$gender,
              'vaccinatedStatus'=>$vaccinatedStatus,
              'medicalProblemStatus'=>$medicalProblemStatus,
              'religion'=>$religion,
              'currentAcademicYearInfo'=>$currentAcademicYearInfo,
              'studentPhoto'=>$studentPhoto,
              'fatherPhoto'=>$fatherPhoto,
              'motherPhoto'=>$motherPhoto,
              'siblingList'=>$siblingList,
              'aadharDoc'=>$aadharDoc,
              'birthDoc'=>$birthDoc
              ]);
  }


  protected function findModel($id)
  {
      if (($model = StudentMaster::findOne($id)) !== null) {
          return $model;
      } else {
          throw new NotFoundHttpException('The requested page does not exist.');
      }
  }

  public function actionCheckMobileNumber() {
                               
    $mobileNumber=$_REQUEST['mobileNumber'];
    $existId=$_REQUEST['id'];
    $checkMobileNumber=[];
    if($existId==0){
       $checkMobileNumber=StudentMaster::find()->where(['contact_number'=>$mobileNumber])->asArray()->one();
    }else{
       $checkMobileNumber=StudentMaster::find()->where(['contact_number'=>$mobileNumber])->andwhere(['!=','id',$existId])->asArray()->one();
    }
    if(!empty($checkMobileNumber)){
         return 1;
    }else{
         return 0;
    }
  
  }

  public function actionCheckEducationDetails() {
    $studentId=$_REQUEST['studentId'];
    $academicYear=$_REQUEST['academicYear'];
    $className=$_REQUEST['className'];
    $checkEducation=[];
       $checkEducation=StudentCourses::find()->where(['student_id'=>$studentId])->andwhere(['OR',['class'=>$className],['academic_year'=>$academicYear]])->asArray()->all();
    if(!empty($checkEducation)){
         return 1;
    }else{
         return 0;
    }
  
  }




  public function actionChangeStatus($id)
  {
    // pr($id);
    $domainUrl = Yii::$app->params['domain_url'];
    $model = StudentMaster::find()->where(['id'=>$id])->asArray()->one();
    $model2 = StudentCourses::find()->where(['student_id'=>$id])->orderBy(['id' => SORT_DESC])->asArray()->one();
    $statusList = Yii::$app->params['status'];
    return $this->renderAjax(
      'change_status',
      [
        'id'=>$id,
        'domainUrl' => $domainUrl,
        'model' => $model,
        'model2'=>$model2,
        'statusList'=>$statusList
      ]
    );
  }

  public function actionDelete() {
    // pr('ff');
    $id  = $_POST["id"];
    StudentMaster::deleteAll(['id'=>$id]);
    StudentCourses::deleteAll(['student_id'=>$id]);
    return true;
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
  $currentYearWithMonth = date("Y-m", strtotime($currentDate));
  $academicYearId = isset($_SESSION['academicYearId']) ? $_SESSION['academicYearId']:'';
// pr($currentYearWithMonth);
$schoolCode = Helper::getSchoolCode();
  $model = StudentMaster::find()->joinwith('studentallcourses')->where([$schoolCode.'student_master.id'=>$id])->asArray()->one();
  $model2 = StudentCourses::find()->where(['student_id'=>$id])->orderby(['id' => SORT_DESC])->asArray()->All();
  // pr($model);
  $genderList = Yii::$app->params['gender'];
  $vaccinatedStatus = Yii::$app->params['vaccineStatus'];
  $courseStatus = Yii::$app->params['status'];
  return $this->render('view', [
    'domainUrl'=>$domainUrl,
    'model'=>$model,
    'model2'=>$model2,
    'startDate'=>$startDate,
    'endDate'=>$endDate,
    'genderList'=>$genderList,
    'vaccinatedStatus'=>$vaccinatedStatus,
    'courseStatus'=>$courseStatus
  ]);
 }
 
  
  
}

public function actionTransactionHistory($studentCourseId) {
  $getStudentCourseData=StudentCourses::find()->where(['id'=>$studentCourseId])->asArray()->one();
  
 $classId=isset($getStudentCourseData['class']) ? $getStudentCourseData['class'] :'';
 $studentId=isset($getStudentCourseData['student_id']) ? $getStudentCourseData['student_id'] :'';

 $notAttentedTermsHistoryInfo = NotAttentedTermsHistory::find()->where(['course_id'=>$getStudentCourseData['id']])->asArray()->all();

  $academicYearId = isset($_SESSION['academicYearId']) ? $_SESSION['academicYearId']:'';
  $oldacademicYear=isset($_REQUEST['academicYear']) ? $_REQUEST['academicYear']:'';
  $schoolCode = Helper::getSchoolCode();
  $getStudentInformation=InvoiceMaster::find()->joinwith('invoice')->joinwith('studentmaster')->where([$schoolCode.'invoice_master.student_id'=>$studentId])->andwhere(['class'=>$classId])->andwhere([$schoolCode.'invoice_master.academic_year'=>$oldacademicYear])->asArray()->all();
 
 $getStudentMasterInformation=StudentMaster::find()->where(['id'=>$studentId])->asArray()->one();


  $gradeList= \app\components\Helper::getAllGrade();
  $sectionsList= \app\components\Helper::getAllSection();
 
  $transactionHistoryData=[];
  foreach($getStudentInformation as $listData){
  foreach($listData['invoice'] as $datalist){
    $transactionHistoryDataList=[];
    $transactionHistoryDataList['courseName']=$datalist['course_id'];
    $transactionHistoryDataList['invoiceDate']=$datalist['invoice_date'];
    $transactionHistoryDataList['paidAmount']=$datalist['paid_amount'];
    if(!empty($datalist['description'])){
    $transactionHistoryDataList['description']= \app\components\Helper::getFeesTypeInfo($datalist['fees_type']).' - '.$datalist['description'];
    }else{
      $transactionHistoryDataList['description']= \app\components\Helper::getFeesTypeInfo($datalist['fees_type']);
    }
    $transactionHistoryData[]=$transactionHistoryDataList;
  }
}
  $domainUrl=Yii::$app->params['domain_url'];
 
  $getTotalFeesAmount=FeesStructure::find()->where(['academic_year'=>$oldacademicYear])->andwhere(['grade_id'=>$classId])->sum('amount');
  $paidFees=InvoiceMaster::find()->joinwith('grade')->where(['academic_year'=>$oldacademicYear])->andwhere(['class'=>$classId])->andwhere(['student_id'=>$studentId])->sum('total_amount');
  $discount=InvoiceMaster::find()->joinwith('grade')->where(['academic_year'=>$oldacademicYear])->andwhere(['class'=>$classId])->andwhere(['student_id'=>$studentId])->sum('discount');
  // $notAttentedFeesCategoryAmount = NotAttentedTermsHistory::find()->where(['course_id'=>$getStudentCourseData['id']])->sum('total_amount');
  $notAttentedFeesCategoryAmount = NotAttentedTermsHistory::find()->where(['course_id'=>$getStudentCourseData['id']])->asArray()->all();
  $notAttendedtotalAmount=0;
  // pr($notAttendedtotalAmount);
  foreach($notAttentedFeesCategoryAmount as $value){
if($value['fees_type'] ==1){
  $notAttendedtotalAmount = 0;
  }else{
  $notAttendedtotalAmount = array_sum(array_column($notAttentedFeesCategoryAmount, 'total_amount'));
  }
 }

 
  // pr($notAttendedtotalAmount);
  $checkNewStudents=StudentCourses::find()->where(['student_id'=>$studentId])->andwhere(['class'=>$classId])->andwhere(['academic_year'=>$oldacademicYear])->asArray()->one();
  // pr($checkNewStudents);
  $admissionFeesDiscount=0;
  $checkStudentStatus=isset($checkNewStudents['is_new_student'])?$checkNewStudents['is_new_student']:1;
  // pr($checkStudentStatus);
  
  if($checkNewStudents['is_new_student'] ==0){
    $admissionFeesDiscountData=FeesStructure::find()->where(['academic_year'=>$oldacademicYear])->andwhere(['grade_id'=>$checkNewStudents['class']])->asArray()->one();
    $admissionFeesDiscount=isset($admissionFeesDiscountData['amount']) ? $admissionFeesDiscountData['amount']:'0';
  }
  // pr2($admissionFeesDiscount);
// pr1($classId);
// pr($studentId);
  $balanceAmount=$getTotalFeesAmount - ($paidFees+$discount+$notAttendedtotalAmount+$admissionFeesDiscount);
  // pr1($getTotalFeesAmount);
  // pr($paidFees);

  return $this->render('transaction_history', [
    'domainUrl'=>$domainUrl,
    'gradeList' => $gradeList,
    'sectionsList'=>$sectionsList,
    'transactionHistoryData'=>$transactionHistoryData,
    'notAttentedTermsHistoryInfo'=>$notAttentedTermsHistoryInfo,
    'getStudentInformation'=>$getStudentInformation,
    'getTotalFeesAmount'=>$getTotalFeesAmount,
    'paidFees'=>$paidFees,
    'notAttentedFeesCategoryAmount'=>$notAttentedFeesCategoryAmount,
    'discount'=>$discount,
    'balanceAmount'=>$balanceAmount,
    'getStudentMasterInformation'=>$getStudentMasterInformation,
    'getStudentCourseData'=>$getStudentCourseData,
    'checkStudentStatus'=>$checkStudentStatus,
    'admissionFeesDiscount'=>$admissionFeesDiscount,
    'notAttendedtotalAmount'=>$notAttendedtotalAmount

   
  ]);
 
}

// public function actionTransactionHistory($studentId) {
//   $getStudentInformation=StudentCourses::find()->joinwith('studentmaster')->where(['student_id'=>$studentId])->asArray()->one();

//   $gradeList= \app\components\Helper::getAllGrade();
//   $sectionsList= \app\components\Helper::getAllSection();
//   $transactionHistoryData=[];
//   foreach($getStudentInformation as $datalist){
//     $transactionHistoryDataList=[];
//     $transactionHistoryDataList['studentId']= $studentId;
//     $transactionHistoryDataList['studentName']= $getStudentInformation['studentmaster']['first_name'].' '.$getStudentInformation['studentmaster']['last_name'];
//     $transactionHistoryDataList['courseName']= $gradeList[$getStudentInformation['class']];
//     $transactionHistoryDataList['sectionName']= $sectionsList[$getStudentInformation['section']];
    
//     $transactionHistoryData[]=$transactionHistoryDataList;
//   }
//   pr($transactionHistoryData);
 
// }

public function actionCheckStatus() {
                               
  $studentId=$_REQUEST['studentId'];
    $studentInfo = StudentMaster::find()->where(['id'=>$studentId])->asArray()->one();
    $status = $studentInfo['status'];
    // pr($status);
  $data=[0=>$status];
  echo json_encode($data);
 }

}
