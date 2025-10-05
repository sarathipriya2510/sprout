<?php

namespace app\controllers;

use Yii;
use yii\web\NotFoundHttpException;
use yii\helpers\ArrayHelper;
use app\models\StudentAdmissionMaster;
use app\models\StudentsHistory;
use app\models\AcademicYear;
use app\models\Transaction;
use app\models\FeesStructure;
use app\models\Invoice;
use app\models\InvoiceMaster;
use yii\helpers\Url;
use app\components\MenuHelper;
use app\components\Helper;

/**
 * EquipmentGroupController implements the CRUD actions for EquipmentGroup model.
 */
class StudentsHistoryController extends BaseController 
{
  public function actionIndex() {
    // pr($_REQUEST);
    $currentAcademicYearInfo=AcademicYear::find()->orderBy(['id' => SORT_DESC])->asArray()->one();
    $currentAcademicYear = $currentAcademicYearInfo['id'];
    $academicYear = isset($_REQUEST['academicYear']) ? $_REQUEST['academicYear'] : '';
    if(!empty($academicYear)){
    $getData=StudentsHistory::find()->where(['educational_academic_year'=>$academicYear])->orderby(['id'=>SORT_DESC])->asArray()->all();
    }else{
      $getData=StudentAdmissionMaster::find()->orderby(['id'=>SORT_DESC])->asArray()->all();
    }
    // pr($getData);
    $gradeList= \app\components\Helper::getAllGrade();
    $bloodGroupList= \app\components\Helper::getAllBloodGroup();
    $referenecTypeList= \app\components\Helper::getAllReferenceType();
    $academicYearList= \app\components\Helper::getAllAcademicYear();
    $sectionsList= \app\components\Helper::getAllSection();
    
    $medicalProblem = Yii::$app->params['medicalProblem'];
    $vaccineStatus = Yii::$app->params['vaccineStatus'];
    $religion = Yii::$app->params['religion'];
    $status = Yii::$app->params['status'];
      $domainUrl=Yii::$app->params['domain_url'];
      $getLastRecord=StudentAdmissionMaster::find()->orderBy(['id' => SORT_DESC])->asArray()->one();
    
       // pr($getLastRecord);
       if(!empty($getLastRecord)){
        $newAdmissionId=$getLastRecord['id']+1;
        }else{
        $newAdmissionId=1;
        }

        if($newAdmissionId<10) {
        $newAdmissionId="0".$newAdmissionId;
        }

        $companyInfo = \app\components\Helper::getCompanyInfo();
        $admissionCodePrefix = $companyInfo['admission_prefix'];
        //pr($admissionCodePrefix);
        $admissionNumber=$admissionCodePrefix.$newAdmissionId;
      //  pr($getData); 
       $rollNumber=substr($currentAcademicYearInfo['academic_year'],2,-5).$companyInfo['rollno_prefix'].$newAdmissionId;
      //  pr($rollNumber);
    return $this->render('index',['domainUrl'=>$domainUrl,'gradeList'=>$gradeList,'getData'=>$getData,'academicYearList'=>$academicYearList,'currentAcademicYearInfo'=>$currentAcademicYearInfo,
  'admissionNumber'=>$admissionNumber,'rollNumber'=>$rollNumber,'medicalProblem'=>$medicalProblem,'vaccineStatus'=>$vaccineStatus,'referenecTypeList'=>$referenecTypeList,'religion'=>$religion,
'bloodGroupList'=>$bloodGroupList,'academicYear'=>$academicYear,'status'=>$status,'sectionsList'=>$sectionsList,'currentAcademicYear'=>$currentAcademicYear,]);
  }

  public function actionGetStudentDetails($id)
  {
    // pr($id);
    $studentsPrevInfo = StudentsHistory::find()->where(['OR',['id' => $id],['student_history_id'=>$id]])->asArray()->All();
    // pr($studentsPrevInfo);
    $studentsCurrentInfo = Admission::find()->where(['student_history_id' => $id])->asArray()->one();
    $studentPhoto = Yii::$app->params['domain_url'].'/uploads/photos/photos/photos/'.$studentsCurrentInfo['student_photo'];
    $domainUrl=Yii::$app->params['domain_url'];
   
    return $this->render(
      'student_details',
      [
        'domainUrl'=>$domainUrl,
        'studentsPrevInfo'=>$studentsPrevInfo,
        'studentsCurrentInfo' => $studentsCurrentInfo,
        'studentPhoto'=>$studentPhoto,
      ]
    );
  }

}