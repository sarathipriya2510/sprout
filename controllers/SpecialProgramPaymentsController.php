<?php

namespace app\controllers;

use Yii;
use yii\web\NotFoundHttpException;
use yii\helpers\ArrayHelper;
use app\models\SpecialProgramStudents;
use app\models\Transaction;
use app\models\InvoiceMaster;
use app\models\Invoice;
use yii\helpers\Url;
use app\components\MenuHelper;
use app\components\Helper;
use app\models\NotAttentedTermsHistory;
use kartik\mpdf\Pdf;
use DateTime;
/**
 * EquipmentGroupController implements the CRUD actions for EquipmentGroup model.
 */
class SpecialProgramPaymentsController extends BaseController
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
    $previousOneDay = date('Y-m-d', (strtotime('-1 day', strtotime($eDate))));
    $academicYearId =isset($_SESSION['academicYearId']) ? $_SESSION['academicYearId'] :'';
    date_default_timezone_set('Asia/Kolkata');
    $getStartDate = date('Y-m-d', strtotime($sDate));
    $getStartDateWithTime = $getStartDate . ' ' . date('00:00:00');
    $getEndDate = date('Y-m-d', strtotime($eDate));
    $getEndDateWithTime = $getEndDate . ' ' . date('23:59:59');
    $startDate = $getStartDateWithTime;
    $endDate = $getEndDateWithTime;
    $schoolCode = Helper::getSchoolCode();
    $getData = InvoiceMaster::find()->joinwith('specialprogramstudents')->where(['between', $schoolCode.'invoice_master.invoice_date', $startDate, $endDate])->andwhere(['!=',$schoolCode.'invoice_master.special_program_student_id',''])
    ->andwhere([$schoolCode.'invoice_master.academic_year'=>$academicYearId])->orderby(['id' => SORT_DESC])->asArray()->all();
    // $getData = InvoiceMaster::find()->joinwith('specialprogramstudents')
    // ->andwhere(['invoice_master.academic_year'=>$academicYearId])->orderby(['id' => SORT_DESC])->asArray()->all();
    $domainUrl = Yii::$app->params['domain_url'];
    return $this->render('index', [
      'domainUrl' => $domainUrl,
      'actionList' => $actionList,
      'visibleList' => $visibleList, 
      'getData' => $getData
    ]);
  }

  public function actionCreate()
  {
    $domainUrl = Yii::$app->params['domain_url'];
    $model = new InvoiceMaster();
    // pr($model);
    $studentsList = Helper::getSpecialProgramStudentsInfo();
    $paymentMode = Yii::$app->params['paymentMode'];
    unset($paymentMode[4], $paymentMode[5]);
    $allBankAccountList = \app\components\Helper::getAllBankAccount();
    $allSpecialProgramCategory = \app\components\Helper::getAllSpecialProgramFeesCategory();
    $academicYearId =isset($_SESSION['academicYearId']) ? $_SESSION['academicYearId'] :'';
    date_default_timezone_set('Asia/Kolkata');
    $selectedMonthYear = Yii::$app->request->get('selectedMonth', date('Y-m'));
    $dateObject = DateTime::createFromFormat('Y-m', $selectedMonthYear);
    $sDate = date($selectedMonthYear . '-01');
  
    $startingDate = date('Y-m-d 00:00:00', strtotime($sDate));
    $selectedMonth = date('m/Y', strtotime($startingDate));
    return $this->renderAjax(
      'create',
      [
        'domainUrl' => $domainUrl,
        'model' => $model,
        'studentsList'=>$studentsList,
        'paymentMode'=>$paymentMode,
        'allBankAccountList'=>$allBankAccountList,
        'allSpecialProgramCategory' => $allSpecialProgramCategory,
        'academicYearId'=>$academicYearId,
        'selectedMonth'=>$selectedMonth
      ]
    );
  }

 
  
  public function actionGetInvoiceDetails()
  {
    $studentId = isset($_REQUEST['studentId']) ? $_REQUEST['studentId'] : '';
    $category = Yii::$app->params['category'];
    $schoolCode = Helper::getSchoolCode();
    $studentInfo = SpecialProgramStudents::find()->joinwith('specialprogramnames')->where([$schoolCode.'special_program_students.id'=>$studentId])->asArray()->one();
    $specialProgramCategory = $studentInfo['specialprogramnames']['category'];
    // pr($specialProgramCategory);
    $allSpecialProgramCategory = \app\components\Helper::getAllSpecialProgramFeesCategory();
    $pendingPaymentList = \app\components\Helper::getInvoiceInfo($studentId);
  //  pr($pendingPaymentList);
    $paymentContainer = [];
    foreach ($pendingPaymentList as $paymentData) {
      if (empty($paymentData['NA'])) {
        if ($paymentData['payableAmount'] != 0 ) {
          $paymentValue['paymentMonthName'] = isset($paymentData['paymentMonthName']) ? $paymentData['paymentMonthName']:'';
          $paymentValue['paymentMonth'] = isset($paymentData['paymentMonth']) ? $paymentData['paymentMonth']:'';
          $paymentValue['totalAmount'] = isset($paymentData['totalAmount']) ? $paymentData['totalAmount']:'';
          $paymentValue['paidAmount'] = isset($paymentData['paidAmount']) ? $paymentData['paidAmount']:'';
          $paymentValue['payableAmount'] = isset($paymentData['payableAmount']) ? $paymentData['payableAmount']:'';
          $paymentContainer[]=$paymentValue;  
    }
  }
}
      $paidAmount = 0;
      $balanceAMount = 0;
          $pendingPaymentCount = count($paymentContainer);
          $paidAmount = Invoice::find()->where(['special_program_student_id' => $studentId])->andwhere(['special_program_fees_category' =>NULL])->sum('paid_amount');
          $balanceAmount =  $studentInfo['specialprogramnames']['amount']-$paidAmount;
          // pr($paymentContainer);
    return $this->renderPartial(
      'invoice_details',
      [
        'specialProgramCategory'=>$specialProgramCategory,
        'allSpecialProgramCategory' => $allSpecialProgramCategory,
        'pendingPaymentList'=>$pendingPaymentList,
        'pendingPaymentCount'=>$pendingPaymentCount,
        'paymentContainer'=>$paymentContainer,
        'studentInfo'=>$studentInfo,
        'paidAmount'=>$paidAmount,
        'balanceAmount'=>$balanceAmount
      ]
    );
  }


  public function actionGetPendingInvoice()
  {
    $studentId = isset($_REQUEST['studentId']) ? $_REQUEST['studentId'] : '';
    $pendingPaymentList = \app\components\Helper::getInvoiceInfo($studentId);
  //  pr($pendingPaymentList);
    $paymentContainer = [];
    foreach ($pendingPaymentList as $paymentData) {
      if (empty($paymentData['NA'])) {
        if ($paymentData['payableAmount'] != 0 ) {
          $paymentValue['paymentMonthName'] = isset($paymentData['paymentMonthName']) ? $paymentData['paymentMonthName']:'';
          $paymentValue['paymentMonth'] = isset($paymentData['paymentMonth']) ? $paymentData['paymentMonth']:'';
          $paymentValue['totalAmount'] = isset($paymentData['totalAmount']) ? $paymentData['totalAmount']:'';
          $paymentValue['paidAmount'] = isset($paymentData['paidAmount']) ? $paymentData['paidAmount']:'';
          $paymentValue['payableAmount'] = isset($paymentData['payableAmount']) ? $paymentData['payableAmount']:'';
          $paymentContainer[]=$paymentValue;  
    }
  }
}
$data = [0 => $paymentContainer];
echo json_encode($data);
exit();
  }

  public function actionPdf($id)
{
  $domainUrl = Yii::$app->params['domain_url'];
  $schoolCode = Helper::getSchoolCode();
  $invoiceMasterTable = $schoolCode . 'invoice_master'; // Table name with school code

  $getInvoiceMasterInfo = InvoiceMaster::find()->joinwith('invoice')->joinwith('specialprogramstudents')
    ->where([$invoiceMasterTable . '.id' => $id]) // Corrected where clause
    ->asArray()->one();

  $specialProgramCategory = \app\components\Helper::getSpecialProgramCategory($getInvoiceMasterInfo['specialprogramstudents']['program_id']);
  $studentName = \app\components\Helper::getSpecialProgramStudentName($getInvoiceMasterInfo['special_program_student_id']);

    $invoiceTable = $schoolCode . 'invoice'; // Table name with school code
  $invoiceItemsInfo = Invoice::find()->joinwith('specialprogramstudents')->joinwith('spfeescategory')
    ->where([$invoiceTable . '.invoice_master_id' => $id])
    ->asArray()->all();

  $companyInfo = \app\components\Helper::getCompanyInfo();
  $companyName = $companyInfo['company_name'];

  $companyLogo = $domainUrl . '/lib/img/system/' . $companyInfo['company_logo'];
  $schoolQuote = $companyInfo['school_quote'];
  $certification = $companyInfo['street'];
  $street = $companyInfo['street'];
  $city = $companyInfo['city'];
  $pincode = $companyInfo['pincode'];
  $contactNumber = $companyInfo['contact_number'];
  $words = \app\components\Helper::numtowords2($getInvoiceMasterInfo['total_amount']);
  
  $paymentMode = Yii::$app->params['paymentMode'];
  $invoiceNumber = $studentName . '-' . $getInvoiceMasterInfo['invoice_number'];

  $content = $this->renderPartial('payment_challan_pdf_new', [
    'getInvoiceMasterInfo' => $getInvoiceMasterInfo, 'words' => $words, 'companyLogo' => $companyLogo, 'companyInfo' => $companyInfo,
    'invoiceItemsInfo' => $invoiceItemsInfo, 'specialProgramCategory' => $specialProgramCategory, 'paymentMode' => $paymentMode, 'domainUrl' => $domainUrl, 'getInvoiceMasterInfo' => $getInvoiceMasterInfo
  ]);

  $pdf = new Pdf([
    'mode' => Pdf::MODE_UTF8,
    'content' => $content,
    'cssFile' => '@vendor/kartik-v/yii2-mpdf/assets/pdf.css',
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
            }',
      'format' => 'A5',  
        'orientation' => Pdf::ORIENT_LANDSCAPE,
    'destination' => Pdf::DEST_BROWSER,  
    'filename' => isset($invoiceNumber) ? $invoiceNumber . '.' . 'pdf' : 'Receipt' . '.' . 'pdf',
    'methods' => [
      'SetHeader' => ("<table width='100%'>
               <tr><td width='10%' rowspan='4'><img width='25%' src='$companyLogo' width='100' height='100' ></td><td width='90%' align='center' style='font-weight:bold;font-size:35px;vertical-align:bottom;'>$companyName </td></tr>
                <tr><td style='font-weight:bold;font-size:13px;padding-left:375px;vertical-align:top;'> $schoolQuote </td></tr>
                <tr><td align='center' style='font-weight:bold;font-size:15px;vertical-align:top;'>  </td></tr>
                <tr><td align='center' style='font-size:11px;vertical-align:top;'> $street,$city - $pincode. <span>☎</span><span style='font-size:11px;'> $contactNumber<br></td></tr>
                <tr><td class='border' colspan='2' align='center'><span style='font-weight:bold;font-size:13px;'>FEE RECEIPT</span></td></tr></table>"),
      'SetFooter' => ("
                <div style='width:100%; text-align:left; font-size: 8px;'>This is computer generated receipt and does not require signature.
                </div>")
    ],
  ]);

  $pdf->options['defaultheaderline'] = 0;
  return $pdf->render();
}
}
