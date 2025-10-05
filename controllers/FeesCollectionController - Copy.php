<?php

namespace app\controllers;

use Yii;
use yii\web\NotFoundHttpException;
use yii\helpers\ArrayHelper;
use app\models\Admission;
use app\models\Transaction;
use app\models\AcademicYear;
use app\models\FeesStructure;
use yii\helpers\Url;
use app\components\MenuHelper;
use app\components\Helper;

/**
 * EquipmentGroupController implements the CRUD actions for EquipmentGroup model.
 */
class FeesCollectionController extends BaseController 
{
  public function actionIndex() {
    // pr($_REQUEST);
    $class =  isset($_REQUEST['class']) ? $_REQUEST['class'] : '';
    $className=\app\components\Helper::getGradeInfo($class);
    if(!empty($class)){
    $getData=Admission::find()->where(['class'=>$class])->orderby(['id'=>SORT_DESC])->asArray()->all();
    }else{
    $getData=Admission::find()->orderby(['id'=>SORT_DESC])->asArray()->all(); 
    }
    // pr($getData);
    $gradeList= \app\components\Helper::getAllGrade();
    $bloodGroupList= \app\components\Helper::getAllBloodGroup();
    $referenecTypeList= \app\components\Helper::getAllReferenceType();
    $academicYearList= \app\components\Helper::getAllAcademicYear();
    $medicalProblem = Yii::$app->params['medicalProblem'];
    $vaccineStatus = Yii::$app->params['vaccineStatus'];
    $religion = Yii::$app->params['religion'];
      $domainUrl=Yii::$app->params['domain_url'];
      $getLastRecord=Admission::find()->orderBy(['id' => SORT_DESC])->asArray()->one();
      $currentAcademicYearInfo=AcademicYear::find()->orderBy(['id' => SORT_DESC])->asArray()->one();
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
      //  pr($admissionNumber); 
       $rollNumber=substr($currentAcademicYearInfo['academic_year'],2,-5).$companyInfo['rollno_prefix'].$newAdmissionId;
      //  pr($rollNumber);
    return $this->render('index',['domainUrl'=>$domainUrl,'gradeList'=>$gradeList,'getData'=>$getData,'academicYearList'=>$academicYearList,'currentAcademicYearInfo'=>$currentAcademicYearInfo,
  'admissionNumber'=>$admissionNumber,'rollNumber'=>$rollNumber,'medicalProblem'=>$medicalProblem,'vaccineStatus'=>$vaccineStatus,'referenecTypeList'=>$referenecTypeList,'religion'=>$religion,
  'className'=>$className,'bloodGroupList'=>$bloodGroupList]);
  }

  public function actionPaymentDetails($id) {
    // pr($id);
    $domainUrl=Yii::$app->params['domain_url'];
    $paymentMode=Yii::$app->params['paymentMode'];
  $studentInfo=Admission::find()->where(['id'=>$id])->asArray()->one();
  $studentPhoto = Yii::$app->params['domain_url'].'/lib/img/system/'.$studentInfo['student_photo'];
  $feesStructureInfo=FeesStructure::find()->joinwith('admission')->where(['fees_structure.grade_id'=>$studentInfo['class']])->orderby(['id'=>SORT_DESC])->asArray()->all();
//  pr($feesStructureInfo);
  $paymentList=[];
  foreach($feesStructureInfo as $feesStructureValue){
    $paymentDataList=[];
    $paymentInfo=Transaction::find()->where(['student_id'=>$feesStructureValue['admission']['id']])->andwhere(['fees_type'=>$feesStructureValue['fees_type']])->asArray()->one();
    $paymentDataList['id']=$feesStructureValue['id'];
    $paymentDataList['feesType']=isset($feesStructureValue['fees_type'])?$feesStructureValue['fees_type']:'';
    // $paymentDataList['status']=isset($feesStructureValue['transaction']['status'])?$feesStructureValue['transaction']['status']:'';
    $paymentDataList['feesGroup']=isset($feesStructureValue['grade_id'])?\app\components\Helper::getGradeInfo($feesStructureValue['admission']['class']).'('.\app\components\Helper::getFeesTypeInfo($feesStructureValue['fees_type']).')':'';
    $paymentDataList['dueDate']=isset($feesStructureValue['due_date'])?date('d-m-Y', strtotime($feesStructureValue['due_date'])):'';
    $paymentDataList['amount']=isset($feesStructureValue['amount'])?$feesStructureValue['amount']:'';
    $paymentDataList['fineAmount']=isset($feesStructureValue['fine_amount'])?$feesStructureValue['fine_amount']:'';
    $paymentDataList['paymentMode']=isset($paymentInfo['transaction_mode'])?$paymentMode[$paymentInfo['transaction_mode']]:'';
    $paymentDataList['paymentDate']=isset($paymentInfo['transaction_date'])?date('d-m-Y', strtotime($paymentInfo['transaction_date'])):'';
    $paymentDataList['paidAmount']=isset($paymentInfo['total_amount'])?$paymentInfo['total_amount']:'';
    $paymentDataList['discount']=isset($paymentInfo['discount'])?$paymentInfo['discount']:'';
    $balanceAmount=$feesStructureValue['amount']-$paymentInfo['amount'];
    $paymentDataList['balanceAmount']=isset($balanceAmount)?$balanceAmount:'';
    $paymentList[]=$paymentDataList;
  }
  // pr($paymentList);  
  return $this->render('payment_details', [
      'domainUrl'=>$domainUrl,
      'paymentMode'=>$paymentMode,
      'studentInfo'=>$studentInfo,
      'studentPhoto'=>$studentPhoto,
                'feesStructureInfo' => $feesStructureInfo,
                'paymentList'=>$paymentList,
          
    ]);
}

  public function actionGetAdmissionDetails()
  {
    $id = $_REQUEST['id'];
    //pr($id);
    $religionInfo = Yii::$app->params['religion'];
    $vaccineStatusInfo = Yii::$app->params['vaccineStatus'];
    $medicalProblemInfo = Yii::$app->params['medicalProblem'];
    
    $admissionInfo = Admission::find()->where(['id' => $id])->asArray()->one();
    $oldStudent = isset($admissionInfo['old_student']) ? $admissionInfo['old_student'] : '';
    $admissionDate = date('d-m-Y', strtotime($admissionInfo['admission_date']));
    $academicYear = isset($admissionInfo['academic_year']) ?  \app\components\Helper::getAcademicYearInfo($admissionInfo['academic_year']) : '';
    $admissionNo = isset($admissionInfo['admission_no']) ? $admissionInfo['admission_no'] : '';
    $rollNo = isset($admissionInfo['roll_no']) ? $admissionInfo['roll_no'] : '';
    $firstName = isset($admissionInfo['first_name']) ? $admissionInfo['first_name'] : '';
    $lastName = isset($admissionInfo['last_name']) ? $admissionInfo['last_name'] : '';
    $dob = isset($admissionInfo['date_of_birth']) ? date('d-m-Y', strtotime($admissionInfo['date_of_birth'])) : '';
    $class = isset($admissionInfo['class']) ? \app\components\Helper::getGradeInfo($admissionInfo['class']) : '';
    $section = isset($admissionInfo['section']) ?  $admissionInfo['section'] : '';
    $motherTongue = isset($admissionInfo['mother_tongue']) ? $admissionInfo['mother_tongue'] : '';
    $contactNo = isset($admissionInfo['phone_number']) ? $admissionInfo['phone_number'] : '';
    $nationality = isset($admissionInfo['nationality']) ? $admissionInfo['nationality'] : '';
    $religion = isset($admissionInfo['religion']) ? $religionInfo[$admissionInfo['religion']] : '';
    $community = isset($admissionInfo['community']) ? $admissionInfo['community'] : '';
    $city = isset($admissionInfo['city']) ? $admissionInfo['city'] : '';
    $pinNo = isset($admissionInfo['pin_no']) ? $admissionInfo['pin_no'] : '';
    $address = isset($admissionInfo['address']) ? $admissionInfo['address'] : '';
    $bloodGroup = isset($admissionInfo['blood_group']) ? \app\components\Helper::getBloodGroupInfo($admissionInfo['blood_group']) : '';
    $vaccine = isset($admissionInfo['vaccine_status']) ? $vaccineStatusInfo[$admissionInfo['vaccine_status']] : '';
    $medicalProblem = isset($admissionInfo['medical_problem']) ? $medicalProblemInfo[$admissionInfo['medical_problem']] : '';
    $medicalIssue = isset($admissionInfo['medical_problem_description']) ? $admissionInfo['medical_problem_description'] : '';
    $fatherName = isset($admissionInfo['father_name']) ? $admissionInfo['father_name'] : '';
    $fatherContactNumber = isset($admissionInfo['father_contact_no']) ? $admissionInfo['father_contact_no'] : '';
    $fatherOccupation = isset($admissionInfo['father_occupation']) ? $admissionInfo['father_occupation'] : '';
    $femail = isset($admissionInfo['father_email_id']) ? $admissionInfo['father_email_id'] : '';
    $fphoto = isset($admissionInfo['father_photo']) ? $admissionInfo['father_photo'] : '';
    $motherName = isset($admissionInfo['mother_name']) ? $admissionInfo['mother_name'] : '';
    $motherContactNumber = isset($admissionInfo['mother_contact_no']) ? $admissionInfo['mother_contact_no'] : '';
    $motherOccupation = isset($admissionInfo['mother_occupation']) ? $admissionInfo['mother_occupation'] : '';
    $memail = isset($admissionInfo['mother_email_id']) ? $admissionInfo['mother_email_id'] : '';
    $mphoto = isset($admissionInfo['mother_photo']) ? $admissionInfo['mother_photo'] : '';
    $guardianName = isset($admissionInfo['guardian_name']) ? $admissionInfo['guardian_name'] : '';
    $guardianContactNumber = isset($admissionInfo['guardian_contact_no']) ? $admissionInfo['guardian_contact_no'] : '';
    $guardianOccupation = isset($admissionInfo['guardian_occupation']) ? $admissionInfo['guardian_occupation'] : '';
    $gemail = isset($admissionInfo['guardian_email_id']) ? $admissionInfo['guardian_email_id'] : '';
    $gphoto = isset($admissionInfo['guardian_photo']) ? $admissionInfo['guardian_photo'] : '';
    $gradeList= \app\components\Helper::getAllGrade();
    $bloodGroupList= \app\components\Helper::getAllBloodGroup();
    $referenecTypeList= \app\components\Helper::getAllReferenceType();
    $academicYearList= \app\components\Helper::getAllAcademicYear();
    // pr($bloodGroupList);
    $data = [0 => $oldStudent, 1 => $admissionDate, 2 =>$academicYear, 3 =>$admissionNo, 4 =>$rollNo, 5 =>$firstName, 6 =>$lastName,
      7 =>$dob, 8 =>$class, 9 =>$section, 10 =>$motherTongue, 11 =>$contactNo, 12 =>$nationality, 13 =>$religion, 14 =>$community, 15 =>$city,
      16 =>$pinNo, 17=>$address, 18=>$bloodGroup, 19=>$vaccine, 20=>$medicalProblem, 21=>$medicalIssue, 22=>$fatherName, 23=>$fatherContactNumber,
      24=>$fatherOccupation, 25=>$femail, 26=>$fphoto, 27=>$motherName, 28=>$motherContactNumber, 29=>$motherOccupation, 30=>$memail, 31=>$mphoto,
      32=>$guardianName, 33=>$guardianContactNumber, 34=>$guardianOccupation, 35=>$gemail, 36=>$gphoto,
    'bloodGroupList'=>$bloodGroupList,'gradeList'=>$gradeList,'referenecTypeList'=>$referenecTypeList,'academicYearList'=>$academicYearList,
    'religionInfo'=>$religionInfo,'vaccineStatusInfo'=>$vaccineStatusInfo,'medicalProblemInfo'=>$medicalProblemInfo];
    echo json_encode($data);
  } 
    public function actionCheckMobileNumber() {
                               
      $mobileNumber=$_REQUEST['mobileNumber'];
      $existId=$_REQUEST['id'];
      $checkMobileNumber=[];
      if($existId==0){
         $checkMobileNumber=Admission::find()->where(['mobile_number'=>$mobileNumber])->asArray()->one();
      }else{
         $checkMobileNumber=Admission::find()->where(['mobile_number'=>$mobileNumber])->andwhere(['!=','id',$existId])->asArray()->one();
      }
      if(!empty($checkMobileNumber)){
           return 1;
      }else{
           return 0;
      }
    
    }
  
}