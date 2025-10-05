<?php

namespace app\controllers;

use app\components\Helper;
use app\models\InvoiceMaster;
use app\models\Invoice;
use app\models\NotAttentedTermsHistory;
use app\models\Transaction;
use yii\helpers\ArrayHelper;
use app\models\SpecialProgramStudents;
use Yii;
use DateTime;

class SpecialProgramPaymentsApiController extends \yii\rest\Controller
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
    public function actionGetSpecialProgramCategory()
    {
      // pr($_REQUEST);
      $studentId = isset($_REQUEST['studentId']) ? $_REQUEST['studentId'] : '';
      $schoolCode = Helper::getSchoolCode();
      $studentInfo = SpecialProgramStudents::find()->joinwith('specialprogramnames')->where([$schoolCode.'special_program_students.id'=>$studentId])->asArray()->one();
      // pr($studentInfo);
      $specialProgramName = ucfirst($studentInfo['specialprogramnames']['special_program_name']);
      $specialProgramId = $studentInfo['specialprogramnames']['id'];
      $specialProgramCategory = $studentInfo['specialprogramnames']['category'];
      $data = [0 => $specialProgramName,1=>$specialProgramId,2=>$specialProgramCategory];
      echo json_encode($data);
      exit();
    }
    public function actionCreatePayment()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $postData = \yii::$app->request->post();
        // pr($postData);

    //     $statusArray = explode(',',$postData['status']);
    //     $notAttentedStatusArray = explode(',',$postData['notAttentedStatus']);
    //    $invoiceData['status']=$statusArray;
    //    $invoiceData['notAttentedStatus']=$notAttentedStatusArray;
       $invoiceData1=$_POST['Invoice'];
       $resultArray = array_merge($invoiceData1);
        date_default_timezone_set('Asia/Kolkata');
        $paymentDate = date('Y-m-d', strtotime($postData['paymentDate']));
        $paymentDateWithTime = $paymentDate . ' ' . date('H:i:s');
        $invoiceMaster = new InvoiceMaster();
        $LastRecord = InvoiceMaster::find()->orderBy(['id' => SORT_DESC])->asArray()->one();
        if (!empty($LastRecord)) {
            $invoiceMasterId = $LastRecord['id'] + 1;
        } else {
            $invoiceMasterId = 1;
        }
     
        $companyInfo = \app\components\Helper::getCompanyInfo();
        $invoiceNumber = $companyInfo['invoice_payment_prefix'] . '/' . $invoiceMasterId . '/' . date('Y');
        $invoiceMaster->invoice_date = isset($postData['paymentDate']) ? $paymentDateWithTime : '';
        $invoiceMaster->academic_year = isset($postData['academicYear']) ? $postData['academicYear'] : '';
        $invoiceMaster->invoice_number = isset($invoiceNumber) ? $invoiceNumber : '';
        $invoiceMaster->payment_mode = isset($postData['paymentMode']) ? $postData['paymentMode'] : '';
        $invoiceMaster->special_program_student_id = isset($postData['studentId']) ? $postData['studentId'] : '';
        $invoiceMaster->sub_total = isset($postData['subtotal']) ? $postData['subtotal'] : '';
        $invoiceMaster->discount = isset($postData['discount']) ? $postData['discount'] : '';
        $invoiceMaster->total_amount = isset($postData['grandtotal']) ? $postData['grandtotal'] : '';
       
        if (!$invoiceMaster->save()) {
            pr($invoiceMaster->getErrors());
        }
       
        $invoiceItemsContainer = $this->invoiceReformat($resultArray);
      
        foreach ($invoiceItemsContainer as $invoiceData) {
            // pr1($invoiceData);
            $paymentMonth = date('Y-m', DateTime::createFromFormat('m/Y', $invoiceData['paymentMonth'])->getTimestamp());

        //   pr($paymentMonth);
            $invoice = new Invoice();
            $invoice->academic_year = isset($postData['academicYear']) ? $postData['academicYear'] : '';
            $invoice->invoice_master_id = $invoiceMaster->id;
            $invoice->invoice_date = $paymentDateWithTime;
            $invoice->special_program_student_id = isset($postData['studentId']) ? $postData['studentId'] : '';
            if (isset($postData['availableAdmissionFees']) && $postData['availableAdmissionFees'] == 1) {

                $invoice->fees_type = 1;
                $invoice->payment_month =NULL;
            }
            else{
                $invoice->payment_month = isset($invoiceData['paymentMonth']) ? $paymentMonth : '';
                $invoice->fees_type = NULL;
            }
          $invoice->paid_amount = isset($invoiceData['totalAmount']) ? $invoiceData['totalAmount'] : '';
            //   pr($invoice);
            if (!$invoice->save()) {
                pr($invoice->getErrors());
            }
       
    }

        $transaction = new Transaction();
        $transaction->type = 1;
        $transaction->source_type = 16;
        $transaction->transaction_type = 10;
        $transaction->academic_year = isset($postData['academicYear']) ? $postData['academicYear'] : '';
        if ($postData['paymentMode'] == 2 || $postData['paymentMode'] == 3 || $postData['paymentMode'] == 4) {
            $transaction->bank_id = isset($postData['bankAccount']) ? $postData['bankAccount'] : '';
        }
        $transaction->transaction_date = isset($postData['paymentDate']) ? $paymentDateWithTime : '';
        $transaction->payment_mode = isset($postData['paymentMode']) ? $postData['paymentMode'] : '';
        $transaction->invoice_id = isset($invoiceMaster->id) ? $invoiceMaster->id : '';
        $transaction->special_program_student_id = isset($postData['studentId']) ? $postData['studentId'] : '';
        $transaction->amount = isset($postData['grandtotal']) ? $postData['grandtotal'] : '';
        $transaction->total_amount = isset($postData['grandtotal']) ? $postData['grandtotal'] : '';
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

}
