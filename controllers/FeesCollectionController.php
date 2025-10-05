<?php

namespace app\controllers;

use Yii;
use yii\web\NotFoundHttpException;
use yii\helpers\ArrayHelper;
use app\models\Admission;
use app\models\Invoice;
use app\models\Transaction;
use app\models\AcademicYear;
use app\models\FeesStructure;
use kartik\mpdf\Pdf;
use yii\helpers\Url;
use app\components\MenuHelper;
use app\components\Helper;
use yii\data\ArrayDataProvider;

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
    unset($paymentMode[4],$paymentMode[5]);
    $schoolCode = Helper::getSchoolCode();
  $studentInfo=Admission::find()->where(['id'=>$id])->asArray()->one();
  $studentPhoto = Yii::$app->params['domain_url'].'/uploads/photos/photos/photos/'.$studentInfo['student_photo'];
  $feesStructureInfo=FeesStructure::find()->joinwith('admission')->where([$schoolCode.'fees_structure.grade_id'=>$studentInfo['class']])->orderby(['id'=>SORT_DESC])->asArray()->all();
//  pr($studentPhoto);
  $paymentList=[];
  foreach($feesStructureInfo as $feesStructureValue){
    $paymentDataList=[];
   
    $paymentInfo=Invoice::find()->where(['student_id'=>$id])->andwhere(['fees_type'=>$feesStructureValue['fees_type']])->asArray()->one();
    $paymentDataList['id']=$feesStructureValue['id'];
    $paymentDataList['studentId']=isset($feesStructureValue['admission']['id'])?$feesStructureValue['admission']['id']:'';
    $paymentDataList['feesType']=isset($feesStructureValue['fees_type'])?$feesStructureValue['fees_type']:'';
    $paymentDataList['feesGroup']=isset($feesStructureValue['grade_id'])?\app\components\Helper::getGradeInfo($feesStructureValue['admission']['class']).'('.\app\components\Helper::getFeesTypeInfo($feesStructureValue['fees_type']).')':'';
    $paymentDataList['dueDate']=isset($feesStructureValue['due_date'])?date('d-m-Y', strtotime($feesStructureValue['due_date'])):'';
    $paymentDataList['amount']=isset($feesStructureValue['amount'])?$feesStructureValue['amount']:'';
    $paymentDataList['fineAmount']=isset($feesStructureValue['fine_amount'])?$feesStructureValue['fine_amount']:'0.00';
    $paymentDataList['discount']=isset($paymentInfo['discount'])?$paymentInfo['discount']:'0.00';
    $paymentDataList['paidAmount']=isset($paymentInfo['total_amount'])?$paymentInfo['total_amount']:'0.00';
    $balanceAmount=0;
    $balanceAmount=$feesStructureValue['amount']-$paymentInfo['amount'];
    $paymentDataList['balanceAmount']=isset($balanceAmount)?$balanceAmount:'0.00';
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

    public function actionPrint($id) {
      $query = Transaction::find()
               ->joinWith('admission')
               ->joinWith('invoice')
               ->where(['transaction.fees_type' => $id])
               ->asArray()->one();
              //  pr($query);
               $invoiceNumber=$query['invoice']['invoice_number'];
               $feesType=\app\components\Helper::getFeesTypeInfo($query['fees_type']);
               $transactionMode=Yii::$app->params['paymentMode'];
               $paymentMode = implode(' / ', $transactionMode);
               $companyInfo = \app\components\Helper::getCompanyInfo();
              // pr($query);
               $companyLogo = Yii::$app->params['domain_url'].'/lib/img/system/'.$companyInfo['company_logo'];
               $companyName = $companyInfo['company_name'];
               $quote = $companyInfo['school_quote'];
               $contactNumber = $companyInfo['contact_number'];
               $street = $companyInfo['street'];
               $city = $companyInfo['city'];
               $pincode = $companyInfo['pincode'];
               $addressCompany = \app\components\Helper::getAddress($companyInfo);
     
      if($query['total_amount']!=0) {
          $word = \app\components\Helper::numtowords2($query['total_amount']);
      }else{
          $word ="-" ;
      }
     
      $content = $this->renderPartial('paymentchallan_form', [
          'model' => $query,
          'companyInfo'=>$companyInfo,
          'companyLogo' =>$companyLogo,
          'addressCompany' => $addressCompany,
          'paymentMode'=>$paymentMode,
          'word'=>$word,
          'feesType'=>$feesType,
          
      ]);

      $pdf = new Pdf([
          'mode' => Pdf::MODE_UTF8, // leaner size using standard fonts
          'content' => $content,
          'cssFile' => '@vendor/kartik-v/yii2-mpdf/assets/pdf.css',
          // any css to be embedded if required
          'marginTop' => 5,
          'cssInline' => 'table,.new_head, .borderbox {font-size:13px !important; font-family:"arial";} .text-bold{  font-family:"arial";}
          .contact{ font-weight:bold;} .school{ font-weight:bold;font-size:21px !important;} .quote{ font-weight:bold;font-size:14px !important;} 
          .address{ font-weight:bold;font-size:12px !important;}  .receipt{ background-color: black;border: 1px solid black; color: white;font-weight:bold;}',
          // set mPDF properties on the fly
          'format' => Pdf::FORMAT_A5,
          'destination' => Pdf::DEST_DOWNLOAD,   
          'filename' => isset($invoiceNumber)? $invoiceNumber.'.' .'pdf':'Receipt'.'.' .'pdf',
          'methods' => [
              'SetHeader' => ("<table width='100%' border='0'> <tr><td class='contact' valign='top' align='right'>CONTACT: $contactNumber</td></tr>
              <tr><td class='school' valign='top' align='center'>$companyName </td></tr>
              <tr><td class='quote' valign='top' align='right'>$quote</td></tr>
              <tr><td class='address' valign='top' align='center'>$street, $city - $pincode </td></tr></table>")],
      ]);
  
      return $pdf->render();
  }
  
}