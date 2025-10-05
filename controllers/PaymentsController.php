<?php

namespace app\controllers;

use Yii;
use yii\web\NotFoundHttpException;
use yii\helpers\ArrayHelper;

use app\models\StudentCourses;
use app\models\InvoiceMaster;
use app\models\Invoice;
use app\models\Transaction;
use app\models\AcademicYear;
use app\models\FeesStructure;
use app\models\StudentMaster;
use yii\helpers\Url;
use app\components\MenuHelper;
use app\components\Helper;
use app\models\NotAttentedTermsHistory;
use kartik\mpdf\Pdf;
use Mpdf\Tag\Legend;

/**
 * EquipmentGroupController implements the CRUD actions for EquipmentGroup model.
 */
class PaymentsController extends BaseController
{
  public function actionIndex()
  {
    $academicYearId =isset($_SESSION['academicYearId']) ? $_SESSION['academicYearId'] :'';
    $route = $this->route;
    $actionList = MenuHelper::getActionHelper($route);
    $visibleList = MenuHelper::getActionVisibleHelper($route);
    $dateVariable      = strtotime(date('Y-m-d'));
    $last90Days = date('Y-m-d', strtotime('-90 days', $dateVariable));
    $sDate = isset($_REQUEST['startDate']) ? $_REQUEST['startDate'] : $last90Days;
    $eDate =  isset($_REQUEST['endDate']) ? $_REQUEST['endDate'] : date('Y-m-d');
    $previousOneDay = date('Y-m-d', (strtotime('-1 day', strtotime($eDate))));

    date_default_timezone_set('Asia/Kolkata');
    $getStartDate = date('Y-m-d', strtotime($sDate));
    $getStartDateWithTime = $getStartDate . ' ' . date('00:00:00');
    $getEndDate = date('Y-m-d', strtotime($eDate));
    $getEndDateWithTime = $getEndDate . ' ' . date('23:59:59');
    $startDate = $getStartDateWithTime;
    $endDate = $getEndDateWithTime;
    $schoolCode = Helper::getSchoolCode();
    $getData = InvoiceMaster::find()->joinwith('studentmaster')->where(['!=',$schoolCode.'invoice_master.student_id',''])->andwhere([$schoolCode.'invoice_master.academic_year'=>$academicYearId])->orderby(['id' => SORT_DESC])->asArray()->all();
    // pr($getData);
    $currentAcademicYearInfo = AcademicYear::find()->orderby(['id' => SORT_DESC])->asArray()->one(); 
    // pr($academicYearId);
    if ($currentAcademicYearInfo !== null && $academicYearId == $currentAcademicYearInfo['id']) {
      $permissionAccess = 1;
  } else {
      $permissionAccess = 0;
  }

    $domainUrl = Yii::$app->params['domain_url'];
    return $this->render('index', [
      'domainUrl' => $domainUrl,
      'actionList' => $actionList,
      'visibleList' => $visibleList, 
      'getData' => $getData,
      'academicYearId'=>$academicYearId,
      'permissionAccess'=>$permissionAccess
    ]);
  }

  public function actionCreate()
  {
    $domainUrl = Yii::$app->params['domain_url'];
    $model = new InvoiceMaster();
    // pr($model);
    $studentList = Helper::getStudentInfo();
    $paymentMode = Yii::$app->params['paymentMode'];
    unset($paymentMode[4], $paymentMode[5]);
    $gradeList = \app\components\Helper::getAllGrade();
    $sectionList = \app\components\Helper::getAllSection();
    $feesTypeList = \app\components\Helper::getAllFeesType();
    $allBankAccountList = \app\components\Helper::getAllBankAccount();
    $academicYearId = $_SESSION['academicYearId'];
    return $this->renderAjax(
      'create',
      [
        'domainUrl' => $domainUrl,
        'model' => $model,
        'studentList'=>$studentList,
        'paymentMode'=>$paymentMode,
        'gradeList'=>$gradeList,
        'sectionList'=>$sectionList,
        'feesTypeList'=>$feesTypeList,
        'allBankAccountList'=>$allBankAccountList,
        'academicYearId'=>$academicYearId,
      ]
    );
  }

  
  public function actionGetFeesDetails()
  {
    $studentCourseId = isset($_REQUEST['courseId']) ? $_REQUEST['courseId'] : '';
    $totalAmount = 0;
    $schoolCode = Helper::getSchoolCode();
    $studentCourseInfo = StudentCourses::find()->where(['id'=>$studentCourseId])->asArray()->one();
    $getStudentId= $studentCourseInfo['student_id'];
    $pendingFeesTypeList = Invoice::find()->joinWith('invoicemaster')->where([$schoolCode.'invoice.student_id' => $getStudentId])->andWhere([$schoolCode.'invoice.academic_year'=>$_SESSION['academicYearId']])->asArray()->all();
    // $totalAmount = Invoice::find()->joinWith('invoicemasterdata')->where(['category_type' => 1])->andwhere(['!=','fees_type','NULL'])->andwhere(['invoice.student_id' => $studentCourseId])->sum('paid_amount');
    // pr($pendingFeesTypeList);
    $paymentMode = Yii::$app->params['paymentMode'];
  
    $feesDataContainer=[];
    if(!empty($pendingFeesTypeList))
{
  foreach ($pendingFeesTypeList as $feesStructureDetails) {

    if($feesStructureDetails['paid_amount']>0){
      $feesStructureData['feesType'] = isset($feesStructureDetails['fees_type']) ? \app\components\Helper::getFeesTypeInfo($feesStructureDetails['fees_type']) : '';
      $feesStructureData['paymentMode'] = $paymentMode[$feesStructureDetails['invoicemaster']['payment_mode']];
      $feesStructureData['paidAmount'] = $feesStructureDetails['paid_amount'];
      // $feesStructureData['totalAmount'] = $totalAmount;
  
      $feesDataContainer[] = $feesStructureData;
    }
   
  
}
}    
return $this->renderPartial(
      'outstanding_balance',
      [
        'feesDataContainer' => $feesDataContainer,
      ]
    );
  }

  public function actionGetFeesType()
  {
    $studentCourseId = isset($_REQUEST['courseId']) ? $_REQUEST['courseId'] : '';
    $paymentDate = isset($_REQUEST['paymentDate']) ? date('Y-m-d', strtotime($_REQUEST['paymentDate'])) : '';
    $studentCourseInfo = StudentCourses::find()->where(['id' => $studentCourseId])->orderby(['id' => SORT_DESC])->asArray()->one();

  $checkHaveSiblings = StudentMaster::find()->where(['id' => $studentCourseId])->asArray()->one();
  $haveSiblings = $checkHaveSiblings['have_sibling'] ?? 2;


        if($studentCourseInfo['is_new_student']==0 || $haveSiblings ==1){
          $pendingFeesTypeList = FeesStructure::find()->where(['grade_id'=>$studentCourseInfo['class']])->andwhere(['academic_year'=>$studentCourseInfo['academic_year']])
          ->andwhere(['!=','fees_type',1])->asArray()->all();    
  
         }else{
            $pendingFeesTypeList = FeesStructure::find()->where(['grade_id'=>$studentCourseInfo['class']])->andwhere(['academic_year'=>$studentCourseInfo['academic_year']])->asArray()->all();
          }

    $feesDataContainer = [];
    $totalAmount = 0;
    $paidAmount = 0;
    if (!empty($pendingFeesTypeList)) {
      foreach ($pendingFeesTypeList as $feesStructureDetails) {
        $notAttentedTermsInfo = NotAttentedTermsHistory::find()->where(['student_id'=>$studentCourseInfo['student_id']])->andwhere(['course_id'=>$studentCourseId])
        ->andwhere(['fees_type'=>$feesStructureDetails['fees_type']])->asArray()->one();
        if(empty($notAttentedTermsInfo)){
        $paidAmount = Invoice::find()->where(['fees_type'=>$feesStructureDetails['fees_type']])->andwhere(['course_id'=>$studentCourseId])->sum('paid_amount');
        //  pr($paidAmount);
        if($paidAmount<$feesStructureDetails['amount'] || $paidAmount==0){
        $feesStructureData['feesCategoryId'] = isset($feesStructureDetails['fees_type']) ? $feesStructureDetails['fees_type'] : '';
        $feesStructureData['feesCategory'] = isset($feesStructureDetails['fees_type']) ? \app\components\Helper::getFeesTypeInfo($feesStructureDetails['fees_type']) : '';
        $feesStructureData['dueDate'] = isset($feesStructureDetails['due_date']) ? date('d-m-Y', strtotime($feesStructureDetails['due_date'])) : '';
        $feesStructureData['amount'] = $feesStructureDetails['amount'];
        $feesStructureData['paidAmount'] = $paidAmount;
        $payableAmount = $feesStructureDetails['amount']-$paidAmount;
        if($payableAmount>0){
        $feesStructureData['payableAmount'] = $payableAmount;
        }else{
          $feesStructureData['payableAmount'] = 0;
        }
      $totalAmount =$totalAmount+$feesStructureData['payableAmount'];
        $feesStructureData['totalAmount'] = isset($totalAmount) ? number_format($totalAmount, 2, '.', ',') : '';
        $feesDataContainer[] = $feesStructureData;
      }
    }
    }
    }
  
    return $this->renderPartial(
      'fees_details',
      [
        'feesDataContainer' => $feesDataContainer,
      ]
    );
  }

  

  public function actionPdf($id) {

    $domainUrl = Yii::$app->params['domain_url'];
    $schoolCode = Helper::getSchoolCode();
    $getInvoiceMasterInfo = InvoiceMaster::find()->joinwith('invoice')->joinwith('studentmaster')
      ->where([$schoolCode.'invoice_master.id' => $id])
      ->asArray()->one();
      $academicYearId =isset($_SESSION['academicYearId']) ? $_SESSION['academicYearId'] :'';
// pr($getInvoiceMasterInfo);
      $className=$getInvoiceMasterInfo['class'];
      $getSibling=$getInvoiceMasterInfo['studentmaster']['have_sibling'];
      // pr($getInvoiceMasterInfo);
      $getAdmissionFees=FeesStructure::find()->where(['academic_year'=>$academicYearId])->andwhere(['grade_id'=>$className])->andwhere(['fees_type'=>1])->asArray()->one();
      $admissionFees=isset($getAdmissionFees['amount']) ?$getAdmissionFees['amount'] :'0';

      $studentCourseInfo = StudentCourses::find()->where(['student_id'=>$getInvoiceMasterInfo['student_id']])->orderby(['id' => SORT_DESC])->asArray()->one();
      $studentName = \app\components\Helper::getStudentName($getInvoiceMasterInfo['student_id']);
      $productInfo = Invoice::find()->joinwith('feestype')
      ->where(['invoice_master_id' => $id])
      ->asArray()->all();
    $companyInfo = \app\components\Helper::getCompanyInfo();
    $companyName = $companyInfo['company_name'];
    // pr($companyName);
    $companyLogo = $domainUrl. '/lib/img/system/' . $companyInfo['company_logo'];
    // pr($getInvoiceMasterInfo);
    $schoolQuote = $companyInfo['school_quote'];
    $street = $companyInfo['street'];
    $city = $companyInfo['city'];
    $pincode = $companyInfo['pincode'];
    $contactNumber = $companyInfo['contact_number'];
    $words = \app\components\Helper::numtowords2($getInvoiceMasterInfo['total_amount']);
    $paymentMode = Yii::$app->params['paymentMode'];
    $invoiceNumber = $studentName.'-'.$getInvoiceMasterInfo['invoice_number'];

    $companynameSize='30px';
   if(strlen($companyName) >25){
    $companynameSize='20px';
   }
    $content = $this->renderPartial('payment_challan_pdf', [
      'getSibling'=>$getSibling,
      'admissionFees'=>$admissionFees,
      'getInvoiceMasterInfo' => $getInvoiceMasterInfo, 'words' => $words, 'companyLogo' => $companyLogo, 'companyInfo' => $companyInfo,
      'productInfo' => $productInfo, 'paymentMode' => $paymentMode, 'domainUrl' => $domainUrl,'studentCourseInfo'=>$studentCourseInfo ]);
   
      $pdf = new Pdf([
        'mode' => Pdf::MODE_UTF8, // leaner size using standard fonts
        'content' => $content,
        'cssFile' => '@vendor/kartik-v/yii2-mpdf/assets/pdf.css',
        // any css to be embedded if required
        'marginTop' => 5,
        'cssInline' => 'table,.new_head, .borderbox {font-size:10px !important; font-family:"Arial";} .text-bold{  font-family:"Arial";}.quote{float:right;}
        table {
          border-collapse: collapse;
      }
        table thead tr th {
          border-top: 1px solid #000000;
          border-bottom: 1px solid #000000;
        }
        .newborder {
          border: 1px solid #D2691E;
        }
        .title{
          display:block;
          clear:both;
        }
        .title .quotes{
          align:right;
        }
        .border {
          border-collapse: collapse;
          border-top-style: solid;
          border-top-width: 1px;
          border-bottom-style: solid;
          border-bottom-width: 1px;
        }' ,
        // set mPDF properties on the fly
          'format' => 'A5',  
        'orientation' => Pdf::ORIENT_LANDSCAPE,
    'destination' => Pdf::DEST_BROWSER,  
        'filename' => isset($invoiceNumber)? $invoiceNumber.'.' .'pdf':'Receipt'.'.' .'pdf',
        'methods' => [
            'SetHeader' => ("<table width='100%'>
           <tr><td width='10%' rowspan='4'><img width='25%' src='$companyLogo' width='100' height='100'></td><td width='90%' align='center' style='font-weight:bold;font-size:$companynameSize;vertical-align:bottom;'>$companyName </td></tr>
            <tr><td style='font-weight:bold;font-size:13px;padding-left:375px;vertical-align:top;'> $schoolQuote </td></tr> 
            <tr><td align='center' style='font-weight:bold;font-size:15px;vertical-align:top;'> &nbsp; </td></tr>
            <tr><td align='center' style='font-size:11px;vertical-align:top;'> $street,$city - $pincode. <span>&#9742;</span><span style='font-size:11px;'> $contactNumber<br></td></tr>
            <tr><td class='border' colspan='2' align='center'><span style='font-weight:bold;font-size:13px;'>FEE RECEIPT</span></td></tr></table>"),
            'SetFooter' => ("
            <div style='width:100%; text-align:left; font-size: 8px;'>This is computer generated receipt and does not require signature.
            </div>")],
    ]);
   //pr($pdf);
   $pdf->options['defaultheaderline'] = 0;
   $pdf->getApi()->SetJS('this.print();');
    return $pdf->render();
}

 

}
