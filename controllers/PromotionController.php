<?php

namespace app\controllers;

use Yii;
use yii\web\NotFoundHttpException;
use yii\helpers\ArrayHelper;
use app\models\Admission;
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
class PromotionController extends BaseController 
{
  public function actionIndex() {
    // pr($_REQUEST);
    $academicYear = isset($_REQUEST['academicYear']) ? $_REQUEST['academicYear'] : '';
    $studentName = isset($_REQUEST['studentName']) ? $_REQUEST['studentName'] : '';
    $class = isset($_REQUEST['class']) ? $_REQUEST['class'] : '';
    $section = isset($_REQUEST['section']) ? $_REQUEST['section'] : '';
    $currentAcademicYearInfo=AcademicYear::find()->orderBy(['id' => SORT_DESC])->asArray()->one();
    // pr($currentAcademicYearInfo);
    if(!empty($class) && !empty($section)){
    $studentInfo = StudentsHistory::find()->where(['educational_academic_year'=>$academicYear])->andwhere(['class'=>$class])->andwhere(['section'=>$section])->orderby(['id'=>SORT_DESC])->asArray()->all();
    }else{
      $studentInfo = StudentsHistory::find()->asArray()->all();
    }
    $studentsNameList = [];
    foreach ($studentInfo as $studentData) {
    $studentsName = ucfirst($studentData['first_name']). ' '.ucfirst($studentData['last_name']);
    $studentsNameList[$studentData['id']] = $studentsName;
    }
    // pr($studentsNameList);
    $getData=Admission::find()->where(['academic_year'=>$currentAcademicYearInfo['id']])->orderby(['id'=>SORT_DESC])->asArray()->all();
    $gradeList= \app\components\Helper::getAllGrade();
    $bloodGroupList= \app\components\Helper::getAllBloodGroup();
    $referenecTypeList= \app\components\Helper::getAllReferenceType();
    $academicYearList= \app\components\Helper::getAllAcademicYear();
    // pr($academicYearList);
    $sectionsList= \app\components\Helper::getAllSection();
    
    $medicalProblem = Yii::$app->params['medicalProblem'];
    $vaccineStatus = Yii::$app->params['vaccineStatus'];
    $religion = Yii::$app->params['religion'];
      $domainUrl=Yii::$app->params['domain_url'];
     
    return $this->render('index',['domainUrl'=>$domainUrl,'gradeList'=>$gradeList,'getData'=>$getData,'academicYearList'=>$academicYearList,'currentAcademicYearInfo'=>$currentAcademicYearInfo,
 'medicalProblem'=>$medicalProblem,'vaccineStatus'=>$vaccineStatus,'referenecTypeList'=>$referenecTypeList,'religion'=>$religion,
'bloodGroupList'=>$bloodGroupList,'sectionsList'=>$sectionsList,'studentsNameList'=>$studentsNameList,'class'=>$class,'section'=>$section,'studentName'=>$studentName,'academicYear'=>$academicYear]);
  }

  public function actionGetAdmissionDetails()
  {
    $id = $_REQUEST['id'];
    // pr($id);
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
    $section = isset($admissionInfo['section']) ?  \app\components\Helper::getSectionInfo($admissionInfo['section']) : '';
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
    $sectionsList= \app\components\Helper::getAllSection();
    // pr($bloodGroupList);
    $data = [0 => $oldStudent, 1 => $admissionDate, 2 =>$academicYear, 3 =>$admissionNo, 4 =>$rollNo, 5 =>$firstName, 6 =>$lastName,
      7 =>$dob, 8 =>$class, 9 =>$section, 10 =>$motherTongue, 11 =>$contactNo, 12 =>$nationality, 13 =>$religion, 14 =>$community, 15 =>$city,
      16 =>$pinNo, 17=>$address, 18=>$bloodGroup, 19=>$vaccine, 20=>$medicalProblem, 21=>$medicalIssue, 22=>$fatherName, 23=>$fatherContactNumber,
      24=>$fatherOccupation, 25=>$femail, 26=>$fphoto, 27=>$motherName, 28=>$motherContactNumber, 29=>$motherOccupation, 30=>$memail, 31=>$mphoto,
      32=>$guardianName, 33=>$guardianContactNumber, 34=>$guardianOccupation, 35=>$gemail, 36=>$gphoto,
    'bloodGroupList'=>$bloodGroupList,'gradeList'=>$gradeList,'referenecTypeList'=>$referenecTypeList,'academicYearList'=>$academicYearList,
    'religionInfo'=>$religionInfo,'vaccineStatusInfo'=>$vaccineStatusInfo,'medicalProblemInfo'=>$medicalProblemInfo,'sectionsList'=>$sectionsList];
    // pr($data);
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

    public function actionPaymentHistory() {
      // pr($_REQUEST);
      $studentId = $_REQUEST['id'];
      $domainUrl=Yii::$app->params['domain_url'];
      $studentInfo = Admission::find()->where(['id'=>$studentId])->asArray()->one();
      // pr($studentInfo);
      $studentPhoto = Yii::$app->params['domain_url'].'/uploads/photos/photos/photos/'.$studentInfo['student_photo'];
      $feesStructureInfo=FeesStructure::find()->joinwith('invoice')->where(['grade_id'=>$studentInfo['class']])->andwhere(['academic_year'=>$studentInfo['academic_year']])
      ->orderby(['id'=>SORT_DESC])->asArray()->all();
      //  pr($feesStructureInfo);
        $paymentContainer=[];
        foreach($feesStructureInfo as $feesStructureValue){
          // pr($feesStructureValue['id']);
          $paymentDataList=[];
         
          $invoiceMasterInfo=InvoiceMaster::find()->where(['id'=>$feesStructureValue['invoice']['invoice_master_id']])->asArray()->one();
          // pr($invoiceMasterInfo);
          $paymentDataList['id']=$feesStructureValue['id'];
          $paymentDataList['studentId']=isset($feesStructureValue['admission']['id'])?$feesStructureValue['admission']['id']:'';
          $paymentDataList['feesType']=isset($feesStructureValue['fees_type'])?$feesStructureValue['fees_type']:'';
          $paymentDataList['paidFeesType']=isset($feesStructureValue['invoice']['fees_type'])?$feesStructureValue['invoice']['fees_type']:'';
          $paymentDataList['feesGroup']=isset($feesStructureValue['grade_id'])?\app\components\Helper::getGradeInfo($feesStructureValue['grade_id']).'('.\app\components\Helper::getFeesTypeInfo($feesStructureValue['fees_type']).')':'';
          $paymentDataList['dueDate']=isset($feesStructureValue['due_date'])?date('d-m-Y', strtotime($feesStructureValue['due_date'])):'';
          $paymentDataList['paymentDate']=isset($feesStructureValue['invoice']['invoice_date'])?date('d-m-Y', strtotime($feesStructureValue['invoice']['invoice_date'])):'';
          $paymentDataList['amount']=isset($feesStructureValue['amount'])?$feesStructureValue['amount']:'';
          $paymentDataList['fineAmount']=isset($invoiceMasterInfo['fine_amount'])?$invoiceMasterInfo['fine_amount']:'0.00';
          $paymentDataList['discount']=isset($invoiceMasterInfo['discount'])?$invoiceMasterInfo['discount']:'0.00';
          $paymentDataList['paidAmount']=isset($feesStructureValue['invoice']['paid_amount'])?$feesStructureValue['invoice']['paid_amount']:'0.00';
          $balanceAmount=0;
          $balanceAmount=($feesStructureValue['invoice']['paid_amount']+$invoiceMasterInfo['discount'])-$feesStructureValue['amount'];
          $paymentDataList['balanceAmount']=isset($balanceAmount)?$balanceAmount:'0.00';
          $paymentContainer[]=$paymentDataList;
      }
        // pr($paymentContainer); 
      return $this->render('payment_history', [
        'domainUrl'=>$domainUrl,
        'studentInfo'=>$studentInfo,
        'studentPhoto'=>$studentPhoto,
        'paymentContainer'=>$paymentContainer,
                
      ]);
  }
  public function actionGetStudentName() {
  $academicYear = $_REQUEST['academicYear'];
  $className = $_REQUEST['className'];
  $section = $_REQUEST['section'];
            // pr($academicYear);
            $studentsInfo = StudentsHistory::find()->Where(['educational_academic_year' => $academicYear])->andWhere(['class' => $className])
            ->andWhere(['section' => $section])->asArray()->all();
            // pr($studentsInfo);
            $studentsNameList = [];
            foreach ($studentsInfo as $studentsData) {
            $studentName = ucfirst($studentsData['first_name']).' '.ucfirst($studentsData['last_name']);
            $studentsNameList[$studentsData['id']] = $studentName;
            }
            $data = ['studentsNameList' => $studentsNameList];
    echo json_encode($data);
          }

          public function actionGetStudentDetails()
  {
    // pr($_REQUEST);
    $studentName = $_REQUEST['studentName'];
    $studentInfo = StudentsHistory::find()->where(['id' => $studentName])->asArray()->one();
    $studentPhoto = Yii::$app->params['domain_url'].'/uploads/photos/photos/photos/'.$studentInfo['student_photo'];
    $domainUrl=Yii::$app->params['domain_url'];
    $academicYearList= \app\components\Helper::getAllAcademicYear();
    $gradeList = \app\components\Helper::getAllGrade();
    $sectionList = \app\components\Helper::getAllSection();
    return $this->renderPartial(
      'student_details',
      [
        'domainUrl'=>$domainUrl,
        'academicYearList'=>$academicYearList,
        'studentInfo' => $studentInfo,
        'studentPhoto'=>$studentPhoto,
        'gradeList'=>$gradeList,
        'sectionList'=>$sectionList,
      ]
    );
  }

}