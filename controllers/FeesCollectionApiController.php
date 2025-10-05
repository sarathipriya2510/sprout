<?php

namespace app\controllers;
use app\components\Helper;
use app\models\Admission;
use app\models\Invoice;
use app\models\Transaction;
use yii\helpers\ArrayHelper;
use Yii;

class FeesCollectionApiController extends \yii\rest\Controller
{

        public function actionCreatePayment()
        {
            \Yii::$app->response->format = \yii\web\Response:: FORMAT_JSON;
         
            $postData = \yii::$app->request->post();
            // pr($postData);
            date_default_timezone_set('Asia/Kolkata');
            $paymentDate=date('Y-m-d', strtotime($postData['paymentDate']));
            $paymentDateWithTime= $paymentDate.' '.date('H:i:s');
            $studentAdmissionInfo=Admission::find()->where(['id'=>$postData['studentId']])->asArray()->one();
            $invoice= new Invoice();
                $LastRecord = Invoice::find()->orderBy(['id' => SORT_DESC])->asArray()->one();
                if (!empty($LastRecord)) {
                    $invoiceId = $LastRecord['id'] + 1;
                } else {
                    $invoiceId = 1;
                }
                $companyInfo = \app\components\Helper::getCompanyInfo();
        $invoiceNumber = $companyInfo['invoice_payment_prefix'].'/'.$invoiceId.'/'.date('Y') ;
        $invoice->invoice_date=isset($postData['paymentDate'])?$paymentDateWithTime:'';
        $invoice->invoice_number=isset($invoiceNumber)?$invoiceNumber:'';
        $invoice->payment_mode=isset($postData['paymentMode'])?$postData['paymentMode']:'';
        $invoice->student_id=isset($postData['studentId'])?$postData['studentId']:'';
        $invoice->grade_id=isset($studentAdmissionInfo['class'])?$studentAdmissionInfo['class']:'';
        $invoice->fees_type=isset($postData['feesType'])?$postData['feesType']:'';
        $invoice->amount=isset($postData['amount'])?$postData['amount']:'';
        $invoice->discount=isset($postData['discount'])?$postData['discount']:'';
        $invoice->fine_amount=isset($postData['fineAmount'])?$postData['fineAmount']:'';
        $totalAmount=($invoice->amount+$invoice->fine_amount)-$invoice->discount;
        $invoice->total_amount=isset($totalAmount)?$totalAmount:'';
        // pr($invoice);
        if (!$invoice->save()) {
            pr($invoice->getErrors());
        }
        $transaction= new Transaction();
                $transaction->type = 1;
                $transaction->source_type=1;
                $transaction->transaction_type = 1;
                if($postData['paymentMode']==3 || $postData['paymentMode']==4){
                    $transaction->bank_id = 1;
                }
                $transaction->transaction_date=isset($postData['paymentDate'])?$paymentDateWithTime:'';
                $transaction->payment_mode=isset($postData['paymentMode'])?$postData['paymentMode']:'';
                $transaction->invoice_id=isset($invoice->id)?$invoice->id:'';
                $transaction->student_id=isset($postData['studentId'])?$postData['studentId']:'';
                $transaction->fees_type=isset($postData['feesType'])?$postData['feesType']:'';
                $transaction->amount=isset($invoice->total_amount)? $invoice->total_amount:'';
                $transaction->total_amount=isset($invoice->total_amount)? $invoice->total_amount:'';
                $transaction->bank_name=isset($postData['bankName'])?$postData['bankName']:'';
                $transaction->payment_reference_number=isset($postData['referenceNumber'])?$postData['referenceNumber']:'';
                $transaction->remarks=isset($postData['description'])?$postData['description']:'';
            // pr($transaction);
                 try {
                    if (!$transaction->save()) {
                       
                        pr($transaction->getErrors());
                        $result['msg'] = "Failed to Create Payment";
                        $result['code'] = 401;
                        $result['response']="Failed";
                        }else{
                        $result['msg'] ="Payment Created Successfully";
                        $result['code'] = 200;
                        $result['response']="Success";
                        $result['data'] = $transaction;
                        }
                 
                   }catch (\Exception $e) {
                    $result['response'] = "Failed";
                    $result['code'] = 401;
                     $result['message'] = 'Unexpected Error';
                     pr($e);
                   
            
                }
    
                
            
         
            
        echo json_encode($result);
        die();
    
    
        }
    
}

