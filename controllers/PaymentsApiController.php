<?php

namespace app\controllers;

use app\components\Helper;
use app\models\Admission;
use app\models\InvoiceMaster;
use app\models\Invoice;
use app\models\StudentCourses;
use app\models\Transaction;
use app\models\NotAttentedTermsHistory;
use yii\helpers\ArrayHelper;
use app\models\StudentMaster;
use app\models\FeesType;

use app\models\AcademicYear;

use app\models\FeesStructure;
use Yii;

class PaymentsApiController extends \yii\rest\Controller
{

    public function actionGetPaymentDetails()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $getData = \yii::$app->request->Get();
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
        // pr($endDate);
        $getInvoiceData = InvoiceMaster::find()->joinwith('admission')->where(['between', 'invoice_date', $startDate, $endDate])->orderby(['id' => SORT_DESC])->asArray()->all();

        $paymentList = [];
        foreach ($getInvoiceData as $invoiceData) {
            $invoiceDataList = [];
            $invoiceDataList['id'] = $invoiceData['id'];
            $invoiceDataList['startDate'] = $sDate;
            $invoiceDataList['endDate'] = $eDate;
            $invoiceDataList['paymentDate'] = date('d-m-Y', strtotime($invoiceData['invoice_date']));
            $invoiceDataList['invoiceNumber'] = $invoiceData['invoice_number'];
            $invoiceDataList['admissionNumber'] = $invoiceData['admission']['admission_no'];
            $invoiceDataList['rollNumber'] = $invoiceData['admission']['roll_no'];
            $invoiceDataList['studentName'] = ucfirst($invoiceData['admission']['first_name']) . ' ' . ucfirst($invoiceData['admission']['last_name']);
            $invoiceDataList['paidAmount'] = number_format((float) $invoiceData['total_amount'], 2, '.', '');
            $paymentList[] = $invoiceDataList;
        }
        try {
            if (!empty($paymentList)) {

                $result['Response'] = "Success";
                $result['code'] = 200;
                $result['msg'] = "Get Payment Details Successfully";
                $result['data'] = $paymentList;
            } else {
                $result['Response'] = "Failed";
                $result['code'] = 401;
                $result['data'] = "No Payment Details Exist";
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


    

  public function actionGetStatus()
  {
    // pr($_REQUEST);
    $studentCourseId = isset($_REQUEST['courseId']) ? $_REQUEST['courseId'] : '';
    $paymentDate = isset($_REQUEST['paymentDate']) ? date('Y-m-d', strtotime($_REQUEST['paymentDate'])) : '';
    $studentCourseInfo = StudentCourses::find()->where(['id' => $studentCourseId])->orderby(['id' => SORT_DESC])->asArray()->one();
    // pr($studentCourseInfo);
    $invoiceInfo = Invoice::find()->where(['student_id'=>$studentCourseInfo['student_id']])->andwhere(['course_id'=>$studentCourseId])->asArray()->all();
  //  pr($invoiceInfo);
      if($studentCourseInfo['is_new_student']==1){
        $pendingFeesTypeList = FeesStructure::find()->where(['grade_id'=>$studentCourseInfo['class']])->andwhere(['academic_year'=>$studentCourseInfo['academic_year']])->asArray()->all();
        }else{
          $pendingFeesTypeList = FeesStructure::find()->where(['grade_id'=>$studentCourseInfo['class']])->andwhere(['academic_year'=>$studentCourseInfo['academic_year']])
          ->andwhere(['!=','fees_type',1])->asArray()->all();    
        }
  
    $feesDataContainer = [];
    $totalAmount = 0;
    if (!empty($pendingFeesTypeList)) {
      foreach ($pendingFeesTypeList as $feesStructureDetails) {
        $paidAmount = Invoice::find()->where(['fees_type'=>$feesStructureDetails['fees_type']])->andwhere(['course_id'=>$studentCourseId])->sum('paid_amount');
        if($paidAmount!=$feesStructureDetails['amount']){
        $feesStructureData['feesCategoryId'] = isset($feesStructureDetails['fees_type']) ? $feesStructureDetails['fees_type'] : '';
        $feesStructureData['feesCategory'] = isset($feesStructureDetails['fees_type']) ? \app\components\Helper::getFeesTypeInfo($feesStructureDetails['fees_type']) : '';
        $feesStructureData['dueDate'] = isset($feesStructureDetails['due_date']) ? date('d-m-Y', strtotime($feesStructureDetails['due_date'])) : '';
        $feesStructureData['amount'] = $feesStructureDetails['amount'];
            $feesStructureData['paidAmount'] = $paidAmount;
            $feesStructureData['payableAmount'] = $feesStructureDetails['amount']-$paidAmount;
          $totalAmount =$totalAmount+$feesStructureData['payableAmount'];
        $feesStructureData['totalAmount'] = isset($totalAmount) ? number_format($totalAmount, 2, '.', ',') : '';
        $feesDataContainer[] = $feesStructureData;
      }
    }
    }
  $data=[0=>$feesDataContainer];
  echo json_encode($data);
  exit();
}

  public function actionGetFees()
  {
    // pr($_REQUEST);
    $studentId = isset($_REQUEST['studentId']) ? $_REQUEST['studentId'] : '';
    $feesType = isset($_REQUEST['feesType']) ? $_REQUEST['feesType'] : '';
    $studentInfo = StudentMaster::find()->where(['id' => $studentId])->asArray()->one();
    // pr($studentInfo);
    $feesInfo = FeesStructure::find()->where(['id' => $feesType])->andwhere(['grade_id' => $studentInfo['class']])->asArray()->one();
    $amount = isset($feesInfo['amount']) ? number_format((float)$feesInfo['amount'], 2, '.', '') : '';
    $data = [0 => $amount];
    echo json_encode($data);
    exit();
  }

  public function actionGetInvoiceData()
  {
    // pr($_REQUEST);
    $invoiceMasterId = isset($_REQUEST['id']) ? $_REQUEST['id'] : '';
    $invoiceMasterInfo = InvoiceMaster::find()->where(['id' => $invoiceMasterId])->asArray()->one();
    $totalAmount = isset($invoiceMasterInfo['total_amount'])? number_format((float) $invoiceMasterInfo['total_amount'], 2, '.', ''):'';
    $data=[0=>$totalAmount];
    echo json_encode($data);
    exit();
  }


    public function actionGetInvoiceDetails()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $getData = \yii::$app->request->Get();
        // pr($getData);
        $invoiceMasterId = $_REQUEST['id'];
        $getInvoiceData = Invoice::find()->where(['invoice_master_id'=>$invoiceMasterId])->asArray()->all();
        $paymentMode = Yii::$app->params['paymentMode'];
// pr($getInvoiceData);
        $paymentList = [];
        foreach ($getInvoiceData as $invoiceData) {
            $invoiceDataList = [];
            $totalAmount = 0;
            $invoiceDataList['feesType'] = isset($invoiceData['fees_type'])? \app\components\Helper::getFeesTypeInfo($invoiceData['fees_type']):'';
            $invoiceDataList['amount'] = isset($invoiceData['paid_amount'])? number_format((float) $invoiceData['paid_amount'], 2, '.', ''):'';
            $totalAmount = $totalAmount+$invoiceData['paid_amount'];
            $invoiceDataList['totalAmount'] = isset($totalAmount)? number_format((float) $totalAmount, 2, '.', ''):'';
            $paymentList[] = $invoiceDataList;
        }
        try {
            if (!empty($paymentList)) {

                $result['Response'] = "Success";
                $result['code'] = 200;
                $result['msg'] = "Get Payment Details Successfully";
                $result['data'] = $paymentList;
            } else {
                $result['Response'] = "Failed";
                $result['code'] = 401;
                $result['data'] = "No Payment Details Exist";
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



    public function actionGetStudentDetails()
    {
      // pr($_REQUEST);
      $currentAcademicYearInfo = AcademicYear::find()->orderby(['id' => SORT_DESC])->one();
      $className = isset($_REQUEST['className']) ? $_REQUEST['className'] : '';
      $section = isset($_REQUEST['section']) ? $_REQUEST['section'] : '';
      $schoolCode = Helper::getSchoolCode();
      $studentInfo = StudentCourses::find()->joinwith('studentmaster')->where([$schoolCode.'student_courses.class' => $className])->andwhere([$schoolCode.'student_courses.section' => $section])
      ->andwhere([$schoolCode.'student_courses.academic_year' => $currentAcademicYearInfo['id']])
      ->andwhere([$schoolCode.'student_master.status'=>1])->asArray()->all();
      // pr($studentInfo);
      $studentsList = [];
      foreach ($studentInfo as $studentData) {
        $studentName = ucfirst($studentData['studentmaster']['first_name']);
        $studentsList[$studentData['id']] = $studentName;
      }
      $data = ['studentsList' => $studentsList];
      echo json_encode($data);
      exit();
    }

    public function actionCreatePayment()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $postData = \yii::$app->request->post();
        // pr($postData);
        $notAttentedStatusArray = explode(',',$postData['notAttentedStatus']);
        $invoiceData['notAttentedStatus']=$notAttentedStatusArray;
        $statusArray = explode(',',$postData['status']);
        $invoiceData['status']=$statusArray;
        $invoiceData1=$_POST['Invoice'];
       $resultArray = array_merge($invoiceData1,$invoiceData);
    //    pr($resultArray);
    $studentCourseInfo = StudentCourses::find()->where(['id'=>$postData['courseId']])->asArray()->one();
        date_default_timezone_set('Asia/Kolkata');
        $paymentDate = date('Y-m-d', strtotime($postData['paymentDate']));
        $paymentDateWithTime = $paymentDate . ' ' . date('H:i:s');
        if($postData['subtotal']>0){
        $invoiceMaster = new InvoiceMaster();
        $LastRecord = InvoiceMaster::find()->orderBy(['id' => SORT_DESC])->asArray()->one();
        if (!empty($LastRecord)) {
            $invoiceMasterId = $LastRecord['id'] + 1;
        } else {
            $invoiceMasterId = 1;
        }
     
        $companyInfo = \app\components\Helper::getCompanyInfo();
        $invoiceNumber = $companyInfo['invoice_payment_prefix'] . '/' . $invoiceMasterId . '/' . date('Y');
        $invoiceMaster->academic_year = isset($postData['academicYear']) ? $postData['academicYear'] : '';
        $invoiceMaster->invoice_date = isset($postData['paymentDate']) ? $paymentDateWithTime : '';
        $invoiceMaster->invoice_number = isset($invoiceNumber) ? $invoiceNumber : '';
        $invoiceMaster->payment_mode = isset($postData['paymentMode']) ? $postData['paymentMode'] : '';
        $invoiceMaster->student_id = isset($studentCourseInfo['student_id']) ? $studentCourseInfo['student_id'] : '';
        $invoiceMaster->class = isset($postData['class']) ? $postData['class'] : '';
        $invoiceMaster->section = isset($postData['section']) ? $postData['section'] : '';
        $invoiceMaster->sub_total = isset($postData['subtotal']) ? $postData['subtotal'] : '';
        $invoiceMaster->discount = isset($postData['discount']) ? $postData['discount'] : '';
        $invoiceMaster->fine_amount = isset($postData['fineAmount']) ? $postData['fineAmount'] : '';
        $invoiceMaster->total_amount = isset($postData['grandtotal']) ? $postData['grandtotal'] : '';
        // pr($invoiceMaster);
        if (!$invoiceMaster->save()) {
            pr($invoiceMaster->getErrors());
        }
        $invoiceContainer = $this->invoiceReformat($resultArray);
        // pr($invoiceContainer);
        foreach ($invoiceContainer as $invoiceData) {
            if($invoiceData['status']!=0){
            $invoice = new Invoice();
            $invoice->invoice_master_id = $invoiceMaster->id;
            $invoice->academic_year = isset($postData['academicYear']) ? $postData['academicYear'] : '';
            $invoice->student_id = isset($studentCourseInfo['student_id']) ? $studentCourseInfo['student_id'] : '';
            $invoice->course_id = isset($postData['courseId']) ? $postData['courseId'] : '';
            $invoice->fees_type = isset($invoiceData['feesCategory']) ? $invoiceData['feesCategory'] : '';
            $invoice->paid_amount = isset($invoiceData['payableAmount']) ? $invoiceData['payableAmount'] : '';
            $invoice->invoice_date = $paymentDateWithTime;
            //   pr($invoice); 
            if (!$invoice->save()) {
                pr($invoice->getErrors());
            }
        }
        if($invoiceData['notAttentedStatus']!=0){
            $notAttentedTerms = new NotAttentedTermsHistory();
            $notAttentedTerms->student_id = isset($studentCourseInfo['student_id']) ? $studentCourseInfo['student_id'] : '';
            $notAttentedTerms->course_id = isset($postData['courseId']) ? $postData['courseId'] : '';
            $notAttentedTerms->fees_type = isset($invoiceData['feesCategory']) ? $invoiceData['feesCategory'] : '';
            $notAttentedTerms->total_amount = isset($invoiceData['notAttentedStatus']) ? $invoiceData['notAttentedStatus'] : '';
            if (!$notAttentedTerms->save()) {
                pr($notAttentedTerms->getErrors());
            }
        }
        }
        $transaction = new Transaction();
        $transaction->type = 1;
        $transaction->source_type = 1;
        $transaction->transaction_type = 1;
        $transaction->academic_year = isset($postData['academicYear']) ? $postData['academicYear'] : '';
        // if ($postData['paymentMode'] == 2 || $postData['paymentMode'] == 3 || $postData['paymentMode'] == 4) {
            $transaction->bank_id = isset($postData['bankAccount']) ? $postData['bankAccount'] : '';
        // }
        $transaction->transaction_date = isset($postData['paymentDate']) ? $paymentDateWithTime : '';
        $transaction->payment_mode = isset($postData['paymentMode']) ? $postData['paymentMode'] : '';
        $transaction->invoice_id = isset($invoiceMaster->id) ? $invoiceMaster->id : '';
        $transaction->student_id = isset($studentCourseInfo['student_id']) ? $studentCourseInfo['student_id'] : '';
        $transaction->amount = isset($invoiceMaster->total_amount) ? $invoiceMaster->total_amount : '';
        $transaction->total_amount = isset($invoiceMaster->total_amount) ? $invoiceMaster->total_amount : '';
        $transaction->bank_name = isset($postData['bankName']) ? $postData['bankName'] : '';
        $transaction->payment_reference_number = isset($postData['referenceNumber']) ? $postData['referenceNumber'] : '';
        $transaction->remarks = isset($postData['description']) ? $postData['description'] : '';
        // pr($transaction);
        $resultData = ['invoiceMaster' => $invoiceMaster, 'invoice' => $invoice, 'transaction' => $transaction];
        try {
            if (!$transaction->save()) {

                pr($transaction->getErrors());
                $result['msg'] = "Failed to Create Payment";
                $result['code'] = 401;
                $result['response'] = "Failed";
            } else {
                $result['msg'] = "Payment Created Successfully";
                $result['code'] = 200;
                $result['response'] = "Success";
                $result['data'] = $resultData;
            }
        } catch (\Exception $e) {
            $result['response'] = "Failed";
            $result['code'] = 401;
            $result['message'] = 'Unexpected Error';
            pr($e);
        }


        return [
            'data' => $invoiceMaster

        ];
    }else{
        $invoiceContainer = $this->invoiceReformat($resultArray);
        // pr($invoiceContainer);
        foreach ($invoiceContainer as $invoiceData) {
        if($invoiceData['notAttentedStatus']!=0){
            $notAttentedTerms = new NotAttentedTermsHistory();
            $notAttentedTerms->student_id = isset($studentCourseInfo['student_id']) ? $studentCourseInfo['student_id'] : '';
            $notAttentedTerms->course_id = isset($postData['courseId']) ? $postData['courseId'] : '';
            $notAttentedTerms->fees_type = isset($invoiceData['feesCategory']) ? $invoiceData['feesCategory'] : '';
            $notAttentedTerms->total_amount = isset($invoiceData['notAttentedStatus']) ? $invoiceData['notAttentedStatus'] : '';
        try {
            if (!$notAttentedTerms->save()) {

                pr($notAttentedTerms->getErrors());
                $result['msg'] = "Failed to Create Payment";
                $result['code'] = 401;
                $result['response'] = "Failed";
            } else {
                $result['msg'] = "Payment Created Successfully";
                $result['code'] = 200;
                $result['response'] = "Success";
                $result['data'] = $notAttentedTerms;
            }
        } catch (\Exception $e) {
            $result['response'] = "Failed";
            $result['code'] = 401;
            $result['message'] = 'Unexpected Error';
            pr($e);
        }

    }
}
        return [
            'data' => $notAttentedTerms

        ];

    }
        // echo json_encode($result);
        die();
    }

    public function actionUpdatePayment()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $postData = \yii::$app->request->post();
        // pr($postData);
        $invoiceMaster = InvoiceMaster::find()->Where(['id' => $postData['id']])->one();
        $originalInvoiceInfo = Invoice::find()->where(['invoice_master_id' => $invoiceMaster['id']])->asArray()->All();
        // pr($originalInvoiceInfo);
        $originalInvoiceIds = [];
        foreach ($originalInvoiceInfo as $invData) {
            $originalInvoiceIds[$invData['id']] = $invData['id'];
        }
        date_default_timezone_set('Asia/Kolkata');
        $paymentDate = date('Y-m-d', strtotime($postData['paymentDate']));
        $paymentDateWithTime = $paymentDate . ' ' . date('H:i:s');
        $studentAdmissionInfo = Admission::find()->where(['id' => $postData['studentName']])->asArray()->one();
        // $invoiceMaster = new InvoiceMaster();
        // $LastRecord = InvoiceMaster::find()->orderBy(['id' => SORT_DESC])->asArray()->one();
        // if (!empty($LastRecord)) {
        //     $invoiceMasterId = $LastRecord['id'] + 1;
        // } else {
        //     $invoiceMasterId = 1;
        // }
        // $companyInfo = \app\components\Helper::getCompanyInfo();
        // $invoiceNumber = $companyInfo['invoice_payment_prefix'] . '/' . $invoiceMasterId . '/' . date('Y');
        $invoiceMaster->invoice_date = isset($postData['paymentDate']) ? $paymentDateWithTime : '';
        $invoiceMaster->invoice_number = isset($invoiceMaster['invoice_number']) ? $invoiceMaster['invoice_number'] : '';
        $invoiceMaster->payment_mode = isset($postData['paymentMode']) ? $postData['paymentMode'] : '';
        $invoiceMaster->student_id = isset($postData['studentName']) ? $postData['studentName'] : '';
        $invoiceMaster->class = isset($studentAdmissionInfo['class']) ? $studentAdmissionInfo['class'] : '';
        $invoiceMaster->section = isset($studentAdmissionInfo['section']) ? $studentAdmissionInfo['section'] : '';
        $invoiceMaster->sub_total = isset($postData['subtotal']) ? $postData['subtotal'] : '';
        $invoiceMaster->discount = isset($postData['discount']) ? $postData['discount'] : '';
        $invoiceMaster->fine_amount = isset($postData['fineAmount']) ? $postData['fineAmount'] : '';
        $invoiceMaster->total_amount = isset($postData['grandtotal']) ? $postData['grandtotal'] : '';
        // pr($invoiceMaster);
        if (!$invoiceMaster->save()) {
            pr($invoiceMaster->getErrors());
        }
        $invoiceContainer = $this->invoiceReformat($postData['Invoice']);
            // pr($invoiceContainer);
            foreach ($invoiceContainer as $invoiceData) {

                $currentInvoiceIds = (array_flip($postData['Invoice']['id']));
                $deletedIds = [];
                foreach ($originalInvoiceIds as $ids) {
                    if (!array_key_exists($ids, $currentInvoiceIds)) {
                        $deletedIds[] = $ids;
                    }
                    if ($deletedIds) {
                        Invoice::deleteAll(['id' => $deletedIds]);
                    }
                }
                $invoiceId = $invoiceData['id'];
                if ($invoiceData['id'] == '') {
                    $invoice = new Invoice();
                } else {
                    $invoice = Invoice::findOne($invoiceData['id']);
                }
        
            $invoice->invoice_master_id = $invoiceMaster->id;
            $invoice->student_id = isset($postData['studentName']) ? $postData['studentName'] : '';
            $invoice->fees_type = isset($invoiceData['editfeesType']) ? $invoiceData['editfeesType'] : '';
            // $invoice->description = isset($invoiceData['description']) ? $invoiceData['description'] : '';
            $invoice->payable_amount = isset($invoiceData['editamount']) ? $invoiceData['editamount'] : '';
            $invoice->paid_amount = isset($invoiceData['editamount']) ? $invoiceData['editamount'] : '';
            $invoice->invoice_date = $paymentDateWithTime;
            //   pr($invoice);
            if (!$invoice->save()) {
                pr($invoice->getErrors());
            }
        }
        $transaction = Transaction::find()->Where(['invoice_id' => $postData['id']])->one();
        $transaction->type = 1;
        $transaction->source_type = 1;
        $transaction->transaction_type = 1;
        if ($postData['paymentMode'] == 3 || $postData['paymentMode'] == 4) {
            $transaction->bank_id = 1;
        }
        $transaction->transaction_date = isset($postData['paymentDate']) ? $paymentDateWithTime : '';
        $transaction->payment_mode = isset($postData['paymentMode']) ? $postData['paymentMode'] : '';
        $transaction->invoice_id = isset($invoiceMaster->id) ? $invoiceMaster->id : '';
        $transaction->student_id = isset($postData['studentName']) ? $postData['studentName'] : '';
        $transaction->amount = isset($invoiceMaster->total_amount) ? $invoiceMaster->total_amount : '';
        $transaction->total_amount = isset($invoiceMaster->total_amount) ? $invoiceMaster->total_amount : '';
        $transaction->bank_name = isset($postData['bankName']) ? $postData['bankName'] : '';
        $transaction->payment_reference_number = isset($postData['referenceNumber']) ? $postData['referenceNumber'] : '';
        $transaction->remarks = isset($postData['description']) ? $postData['description'] : '';
        // pr($transaction);
        $resultData = ['invoiceMaster' => $invoiceMaster, 'invoice' => $invoice, 'transaction' => $transaction];
        try {
            if (!$transaction->save()) {

                pr($transaction->getErrors());
                $result['msg'] = "Failed to Update Payment";
                $result['code'] = 401;
                $result['response'] = "Failed";
            } else {
                $result['msg'] = "Payment Updated Successfully";
                $result['code'] = 200;
                $result['response'] = "Success";
                $result['data'] = $resultData;
            }
        } catch (\Exception $e) {
            $result['response'] = "Failed";
            $result['code'] = 401;
            $result['message'] = 'Unexpected Error';
            pr($e);
        }


        return [
            'data' => $invoiceMaster

        ];


        // echo json_encode($result);
        die();
    }

    protected function invoiceReformat($invoiceDatas)
    {

        $invKeysvalue = array_keys($invoiceDatas);
        $invoiceData = array_values($invoiceDatas);
        $invTotalCount = count(array_values($invoiceData[0]));

        $invoiceContainer = [];
        for ($i = 0; $i < $invTotalCount; $i++) {
            $invTemp = [];
            foreach ($invKeysvalue as $key) {
                $invTemp[$key] = isset($invoiceDatas[$key][$i]) ? $invoiceDatas[$key][$i] : '';
            }
            $invoiceContainer[] = $invTemp;
        }
        return $invoiceContainer;
    }

    public function actionDelete()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $postData = \yii::$app->request->post();
        // pr($postData);
        $invoiceMaster = InvoiceMaster::deleteAll(['id' => $postData['id']]);
        $invoice = Invoice::deleteAll(['invoice_master_id' => $postData['id']]);
        $transaction = Transaction::deleteAll(['invoice_id' => $postData['id']]);
        $resultData = ['invoiceMaster' => $invoiceMaster, 'invoice' => $invoice,'transaction'=>$transaction];
        try {
            if ($invoiceMaster != 0 && $invoice != 0 && $transaction !=0) {
                // pr($labours->getErrors());
                $result['msg'] = "Payment Details not Deleted";
                $result['Response'] = "failed";
            } else {
                $result['msg'] = "Payment Details Deleted Successfully";
                $result['Response'] = "ok";
                $result['data'] = $resultData;
            }
        } catch (\Exception $e) {
            $result['Response'] = "failed";
            $result['message'] = 'Unexpected Error';
            pr($e);
        }

        echo json_encode($result);
        die();
    }

    public function actionCheckPaymentStatus()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $postData = \yii::$app->request->post();
       
        $studentCourseId = $postData['studentId'];
        $getStudentId=StudentCourses::find()->where(['id'=>$studentCourseId])->asArray()->one();
        $studentId=$getStudentId['student_id'];
$classId = $postData['classId'];
$academicYearId = $_SESSION['academicYearId'] ?? '';
$checkHaveSiblings = StudentMaster::find()->where(['id' => $studentCourseId])->asArray()->one();
    $haveSiblings = $checkHaveSiblings['have_sibling'] ?? 2;

// Total Fees from FeesStructure

 if($getStudentId['is_new_student']==0 || $haveSiblings ==1){
        $getTotalFees = FeesStructure::find()->where(['grade_id'=>$classId])->andwhere(['academic_year'=>$academicYearId])
        ->andwhere(['!=','fees_type',1])->sum('amount');  

       }else{
          $getTotalFees = FeesStructure::find()->where(['grade_id'=>$classId])->andwhere(['academic_year'=>$academicYearId])->sum('amount');
        }


// Paid Fees and Discount from InvoiceMaster
$invoiceQuery = InvoiceMaster::find()
    ->where([
        'class' => $classId,
        'academic_year' => $academicYearId,
        'student_id' => $studentId
    ]);

// Sum of paid amount
$getPaidFees = clone $invoiceQuery;
$paidAmount = $getPaidFees->sum('total_amount');

$getDiscount = clone $invoiceQuery;
$studentDiscount = $getDiscount->sum('discount');



// Total paid amount + discount + concession
$totalPaidAmount = $paidAmount + $studentDiscount;
// pr($studentDiscount);
// Final balance
$balanceAmount = $getTotalFees - $totalPaidAmount;
// pr($balanceAmount);
   return $balanceAmount;

 
        

    }


}
