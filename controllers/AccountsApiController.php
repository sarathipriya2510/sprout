<?php

namespace app\controllers;

use app\components\Helper;
use app\models\Transaction;
use app\models\CashHistory;
use app\models\Loan;
use app\models\Capital;
use app\models\Parties;
use app\models\Accounts;
use app\models\AcademicYear;
use app\models\FeesType;
use yii\helpers\ArrayHelper;
use yii\data\ArrayDataProvider;
use yii\web\UploadedFile;
use app\models\Creditors;
use app\models\SalaryHistory;
use yii\helpers\VarDumper;
use Yii;

class AccountsApiController extends \yii\rest\Controller
{
    public function actionGetTransactionDetails()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
       
        $getData = \yii::$app->request->Get();
        // pr($getData);
        $companyInfo = \app\components\Helper::getCompanyInfo();
        $createdDate=$companyInfo['incorporation_date'];
        $dateVariable      = strtotime(date('Y-m-d'));
        $last90Days = date('Y-m-d', strtotime('-90 days', $dateVariable));
        $sDate = isset($_REQUEST['startDate'])?$_REQUEST['startDate']:$last90Days;
        $eDate =  isset($_REQUEST['endDate'])?$_REQUEST['endDate']:date('Y-m-d');
        $typeId =  isset($_REQUEST['typeId'])?$_REQUEST['typeId']:'';
        $previousOneDay= date('Y-m-d',(strtotime ( '-1 day' , strtotime ( $eDate) ) ));
            date_default_timezone_set('Asia/Kolkata');
        $getStartDate = date('Y-m-d', strtotime($sDate));
        $getStartDateWithTime = $getStartDate . ' ' . date('00:00:00');
        $getEndDate = date('Y-m-d', strtotime($eDate));
        $getEndDateWithTime = $getEndDate . ' ' . date('23:59:59');
        $startDate = $getStartDateWithTime;
        $endDate = $getEndDateWithTime;
            $startDateDisp = Yii::$app->formatter->asDate($startDate, 'php:M d,Y');
            $endDateDisp = Yii::$app->formatter->asDate($endDate, 'php:M d,Y');
            $dateRange = $startDateDisp . " - " . $endDateDisp;
// pr($getStartDate);
$transactionType = \Yii::$app->params['transactionType'];
$type = \Yii::$app->params['type'];
           
            $transactionQuery = Transaction::find();
                $transactionQuery=$transactionQuery
                ->andwhere(['between', 'transaction_date', $startDate, $endDate]);
            $transactionQueryFilter=[];
            if(!empty($typeId))
            {
                $transactionQuery = $transactionQuery->andwhere(['type'=> $typeId]);
            }
           
        $transactionQuery=  $transactionQuery->orderBy(['transaction_date'=>SORT_DESC])->asArray()->all();
    //    pr($transactionQuery);
    $transactionDataContainer=[];
    foreach($transactionQuery as $transactionData){
        $creditAmount= Transaction::find()->where(['type'=>1])->andWhere(['transaction_type'=>$transactionData['transaction_type']])->andwhere(['between', 'transaction_date', $startDate, $endDate])->sum('total_amount');           
        $debitAmount=Transaction::find()->where(['type'=>2])->andWhere(['transaction_type'=>$transactionData['transaction_type']])->andwhere(['between', 'transaction_date', $startDate, $endDate])->sum('total_amount');
        // pr($debitAmount);
        $datacontainer['TransactionDate'] = isset($transactionData['transaction_date']) ? Yii::$app->formatter->asDate($transactionData['transaction_date'], 'php:d-m-Y'):'';
            $datacontainer['TransactionType']=isset($transactionData['transaction_type'])?$transactionType[$transactionData['transaction_type']]:'';
            $datacontainer['StartDate']=isset($getStartDate)?$getStartDate:'';
            $datacontainer['EndDate']=isset($getEndDate)?$getEndDate:'';
            $datacontainer['CreditAmount']=isset($creditAmount)? number_format((float)$creditAmount, 2, '.', ''):'';
            $datacontainer['DebitAmount']=isset($debitAmount)?number_format((float)$debitAmount, 2, '.', ''):'';
            $datacontainer['Type']=isset($transactionData['type'])?$transactionData['type']:'';
            $datacontainer['TransactionId']=isset($transactionData['transaction_type'])?$transactionData['transaction_type']:'';
            $datacontainer['PaymentId']=isset($transactionData['payment_mode'])?$transactionData['payment_mode']:'';
            $transactionDataContainer[]=$datacontainer;
    }

    $temp = array_unique(array_column($transactionDataContainer, 'TransactionType'));
    $unique_arr = array_intersect_key($transactionDataContainer, $temp);
//  pr($unique_arr);
        try {
            if (!empty($unique_arr)) {

                $result['Response'] = "Success";
                $result['code'] = 200;
                $result['msg'] = "Get Transaction Data Successfully";
                $result['data'] = $unique_arr;
            } else {
                $result['Response'] = "Failed";
                $result['code'] = 401;
                $result['data'] = "No Transaction Data Exist";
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

    public function actionGetTransferDetails()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
       
        $getData = \yii::$app->request->Get();
        // pr($getData);
        $companyInfo = \app\components\Helper::getCompanyInfo();
        $createdDate=$companyInfo['incorporation_date'];
        $dateVariable      = strtotime(date('Y-m-d'));
        $last90Days = date('Y-m-d', strtotime('-90 days', $dateVariable));
        $sDate = isset($_REQUEST['startDate'])?$_REQUEST['startDate']:$last90Days;
        $eDate =  isset($_REQUEST['endDate'])?$_REQUEST['endDate']:date('Y-m-d');
        $typeId =  isset($_REQUEST['typeId'])?$_REQUEST['typeId']:'';
        $previousOneDay= date('Y-m-d',(strtotime ( '-1 day' , strtotime ( $eDate) ) ));
            date_default_timezone_set('Asia/Kolkata');
        $getStartDate = date('Y-m-d', strtotime($sDate));
        $getStartDateWithTime = $getStartDate . ' ' . date('00:00:00');
        $getEndDate = date('Y-m-d', strtotime($eDate));
        $getEndDateWithTime = $getEndDate . ' ' . date('23:59:59');
        $startDate = $getStartDateWithTime;
        $endDate = $getEndDateWithTime;
            $startDateDisp = Yii::$app->formatter->asDate($startDate, 'php:M d,Y');
            $endDateDisp = Yii::$app->formatter->asDate($endDate, 'php:M d,Y');
            $dateRange = $startDateDisp . " - " . $endDateDisp;
// pr($getStartDate);
$transactionType = \Yii::$app->params['transactionType'];
$paymentMode = \Yii::$app->params['paymentMode'];
           
$cashHistoryQuery = CashHistory::find()->where(['between', 'transaction_date', $startDate, $endDate])
->orderBy(['id'=>SORT_DESC])->asArray()->all();
//    pr($cashHistoryQuery);
$cashHistoryQueryFilter=[];
foreach ($cashHistoryQuery as $cashHistoryQueryData) {
        $datacontainer['TransferDate'] = isset($cashHistoryQueryData['transaction_date']) ? Yii::$app->formatter->asDate($cashHistoryQueryData['transaction_date'], 'php:d-m-Y'):'';
            $datacontainer['StartDate']=isset($getStartDate)?$getStartDate:'';
            $datacontainer['EndDate']=isset($getEndDate)?$getEndDate:'';
            $datacontainer['TotalAmount']=isset($cashHistoryQueryData['total_amount'])? number_format((float)$cashHistoryQueryData['total_amount'], 2, '.', ''):'';
            $datacontainer['TransferAmount']=isset($cashHistoryQueryData['transfer_amount'])?number_format((float)$cashHistoryQueryData['transfer_amount'], 2, '.', ''):'';
            $datacontainer['TranasferType']=isset($cashHistoryQueryData['transfer_type'])?$paymentMode[$cashHistoryQueryData['transfer_type']]:'';
            $cashHistoryQueryFilter[]=$datacontainer;
    }
    // pr($cashHistoryQueryFilter);
        try {
            if (!empty($cashHistoryQueryFilter)) {

                $result['Response'] = "Success";
                $result['code'] = 200;
                $result['msg'] = "Get Cash Transfer Data Successfully";
                $result['data'] = $cashHistoryQueryFilter;
            } else {
                $result['Response'] = "Failed";
                $result['code'] = 401;
                $result['data'] = "No Cash Transfer Data Exist";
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

   
    public function actionCreatePaymentOut()
    {
        \Yii::$app->response->format = \yii\web\Response:: FORMAT_JSON;
     
        $postData = \yii::$app->request->post();
        // pr1($postData);
        // pr($_FILES);
        $model= new Transaction();
        if ($model->load($_FILES)) {
            $sfilenameDoc = '';
            $supload = UploadedFile::getInstance($model, 'document');
            if (!empty($supload)) {
                $directoryPath = 'uploads/documents';
                if (!file_exists($directoryPath)) {
                    mkdir($directoryPath);
                }
                $dirname = 'documents';
                $Subfolder = "documents";
                $folder = 'uploads/documents/' . $dirname . '/';
                $sfileName = 'uploads/documents/' . $dirname . '/' . $Subfolder . '/';

                if (file_exists($sfileName)) {
                    $sfilenameDoc = $sfileName . $supload->baseName . '_' . time() . '.' . $supload->extension;
                } else {
                    if (file_exists($folder)) {
                        mkdir('uploads/documents/' . $dirname . '/' . $Subfolder . '/');
                        $sfilenameDoc = $sfileName . $supload->baseName . '_' . time() . '.' . $supload->extension;
                    } else {
                        mkdir('uploads/documents/' . $dirname . '/');
                        mkdir('uploads/documents/' . $dirname . '/' . $Subfolder . '/');
                        $sfilenameDoc = $sfileName . $supload->baseName . '_' . time() . '.' . $supload->extension;
                    }
                }
                $supload->saveAs($sfilenameDoc);
                $sfileName = $supload->baseName . '_' . time() . '.' . $supload->extension;
            }
            $model->document = isset($sfileName) ? $sfileName : '';
        }
        date_default_timezone_set('Asia/Kolkata');
        $paymentDate=date('Y-m-d', strtotime($postData['paymentDate']));
        $dateWithTime= $paymentDate.' '.date('H:i:s');
        $salaryDetectionStatus = isset($postData['salaryDetect'])? $postData['salaryDetect']:'';
            if($salaryDetectionStatus==1){
                $model->type = 3;
            }else{
            $model->type = 2;
            }
                $model->transaction_type = isset($postData['transactionType'])? $postData['transactionType']:'';
                if($postData['transactionType']==2){
                    $model->source_type = 2;
                }
                if($postData['transactionType']==6){

                    $loan= new Loan();
                    $loan->academic_year=isset($postData['academicYear'])?$postData['academicYear']:'';
                    $loan->loan_type = 2;  //1-borrow 2-issued for loan type
                 
                    $loan->loan_number= isset($postData['loanNumber'])?$postData['loanNumber']:'';
                    $loan->party_id= isset($postData['partyName'])?$postData['partyName']:'';
                    $loan->payment_mode= isset($postData['paymentMode'])?$postData['paymentMode']:'';
                    $loan->transaction_date= isset($postData['paymentDate'])?$dateWithTime:'';
                    $loan->total_amount=isset($postData['totalAmount'])?$postData['totalAmount']:'';
                    $loan->bank_name=isset($postData['bankName'])?$postData['bankName']:'';
                    $loan->payment_reference_number=isset($postData['referenceNumber'])?$postData['referenceNumber']:'';
                    $loan->remarks=isset($postData['description'])?$postData['description']:'';
                    if (!$loan->save()) {
                        pr($loan->getErrors());
                    }
                 
                    $model->loan_id=isset($loan['id'])?$loan['id']:'';


                    $model->source_type = 8;




                }
                if($postData['transactionType']==7){
                    $model->source_type = 9;
                }
                if($postData['transactionType']==8){
                    $model->source_type = 12;
                }
                if($postData['transactionType']==9){
                    if($salaryDetectionStatus==1){
                    $model->source_type = 15;
                    }else{
                        $model->source_type = 13;     
                    }
                }
                if($postData['paymentMode']==2 || $postData['paymentMode']==3){
                    $model->bank_id = isset($postData['bankAccount'])?$postData['bankAccount']:'';
                }
                $model->expense_category_id=isset($postData['expenseCategoryId'])?$postData['expenseCategoryId']:'';
                $model->academic_year=isset($postData['academicYear'])?$postData['academicYear']:'';
                $model->party_id=isset($postData['partyName'])?$postData['partyName']:'';
                $model->employee_id=isset($postData['employeeName'])?$postData['employeeName']:'';
            $model->transaction_date= isset($postData['paymentDate'])?$dateWithTime:'';
            $model->payment_mode=isset($postData['paymentMode'])?$postData['paymentMode']:'';
            $model->amount=isset($postData['totalAmount'])?$postData['totalAmount']:'';
            $model->total_amount=isset($postData['totalAmount'])?$postData['totalAmount']:'';
            $model->bank_name=isset($postData['bankName'])?$postData['bankName']:'';
            $model->payment_reference_number=isset($postData['referenceNumber'])?$postData['referenceNumber']:'';
            $model->remarks=isset($postData['description'])?$postData['description']:'';
        // pr($model);
             try {
                if (!$model->save()) {
                   
                    pr($model->getErrors());
                    $result['msg'] = "Failed to Create Payment";
                    $result['code'] = 401;
                    $result['response']="Failed";
                    }else{
                        if($postData['transactionType']==2 && $postData['expenseCategoryId']==1){
                            $salaryHistory = new SalaryHistory();
                            $salaryHistory->employee_id = isset($postData['employeeName'])?$postData['employeeName']:'';
                            $salaryHistory->salary_updated_date =  isset($postData['paymentDate'])?$dateWithTime:'';
                            $salaryHistory->last_updated_salary = isset($postData['totalAmount'])?$postData['totalAmount']:'';
                            $salaryHistory->current_salary = isset($postData['totalAmount'])?$postData['totalAmount']:'';  
                            $salaryHistory->remarks = isset($postData['description']) ? $postData['description']:'';
                            if (!$salaryHistory->save()) {
                                pr($salaryHistory->getErrors());
                            }
                        }
                    $result['msg'] ="Payment Created Successfully";
                    $result['code'] = 200;
                    $result['response']="Success";
                    $result['data'] = $model;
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

    public function actionCreatePaymentIn()
    {
        \Yii::$app->response->format = \yii\web\Response:: FORMAT_JSON;
     
        $postData = \yii::$app->request->post();
        // pr($postData);
        date_default_timezone_set('Asia/Kolkata');
        $paymentDate=date('Y-m-d', strtotime($postData['paymentDate']));
        $dateWithTime= $paymentDate.' '.date('H:i:s');
            $model= new Transaction();
            $model->type = 1;
            $model->transaction_type = isset($postData['transactionType'])?$postData['transactionType']:'';
            if($postData['transactionType']==5){
                $model3= new Capital();
                $model3->academic_year = $_SESSION['academicYearId'];
                $model3->party_id= isset($postData['partyName'])?$postData['partyName']:'';
                $model3->payment_mode= isset($postData['paymentMode'])?$postData['paymentMode']:'';
                $model3->transaction_date= isset($postData['paymentDate'])?$dateWithTime:'';
                $model3->total_amount=isset($postData['totalAmount'])?$postData['totalAmount']:'';
                $model3->bank_name=isset($postData['bankName'])?$postData['bankName']:'';
                $model3->payment_reference_number=isset($postData['referenceNumber'])?$postData['referenceNumber']:'';
                $model3->remarks=isset($postData['description'])?$postData['description']:'';
                if (!$model3->save()) {
                    pr($model3->getErrors());
                }
                $model->source_type=5;
            }
            if($postData['transactionType']==6){
                $model2= new Loan();
                $LastRecord = Loan::find()->orderBy(['id' => SORT_DESC])->asArray()->one();
                if (!empty($LastRecord)) {
                    $loanId = $LastRecord['id'] + 1;
                } else {
                    $loanId = 1;
                }
                $model2->loan_type = 1;  //1-borrow 2-issued for loan type
                $companyInfo = \app\components\Helper::getCompanyInfo();
                $loanNumber = $companyInfo['loan_prefix'] . '/' . $loanId . '/' . date('Y');
                $model2->academic_year = $_SESSION['academicYearId'];
                $model2->loan_number= isset($loanNumber)?$loanNumber:'';
                $model2->party_id= isset($postData['partyName'])?$postData['partyName']:'';
                $model2->payment_mode= isset($postData['paymentMode'])?$postData['paymentMode']:'';
                $model2->transaction_date= isset($postData['paymentDate'])?$dateWithTime:'';
                $model2->total_amount=isset($postData['totalAmount'])?$postData['totalAmount']:'';
                $model2->bank_name=isset($postData['bankName'])?$postData['bankName']:'';
                $model2->payment_reference_number=isset($postData['referenceNumber'])?$postData['referenceNumber']:'';
                $model2->remarks=isset($postData['description'])?$postData['description']:'';
                if (!$model2->save()) {
                    pr($model2->getErrors());
                }
                $model->source_type=8;
                $model->loan_id=isset($model2['id'])?$model2['id']:'';
            }
            if($postData['transactionType']==7){
                $model->source_type=7;
            }
            if($postData['transactionType']==9){
                $model->source_type=14;
            }
    
                if($postData['paymentMode']==2 || $postData['paymentMode']==3){
                    $model->bank_id = isset($postData['bankAccount'])?$postData['bankAccount']:'';
                }
            $model->transaction_date= isset($postData['paymentDate'])?$dateWithTime:'';
            $model->academic_year=isset($postData['academicYear'])?$postData['academicYear']:'';
            $model->payment_mode= isset($postData['paymentMode'])?$postData['paymentMode']:'';
            $model->party_id= isset($postData['partyName'])?$postData['partyName']:'';
            $model->employee_id= isset($postData['employeeName'])?$postData['employeeName']:'';
            $model->amount=isset($postData['totalAmount'])?$postData['totalAmount']:'';
            $model->total_amount=isset($postData['totalAmount'])?$postData['totalAmount']:'';
            $model->bank_name=isset($postData['bankName'])?$postData['bankName']:'';
            $model->payment_reference_number=isset($postData['referenceNumber'])?$postData['referenceNumber']:'';
            $model->remarks=isset($postData['description'])?$postData['description']:'';
        // pr($model);
             try {
                if (!$model->save()) {
                   
                    pr($model->getErrors());
                    $result['msg'] = "Failed to Create Payment";
                    $result['code'] = 401;
                    $result['response']="Failed";
                    }else{
                    $result['msg'] ="Payment Created Successfully";
                    $result['code'] = 200;
                    $result['response']="Success";
                    $result['data'] = $model;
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

    
    public function actionCreateCashTransfer()
    {
        \Yii::$app->response->format = \yii\web\Response:: FORMAT_JSON;
     
        $postData = \yii::$app->request->post();
        // pr($postData);
        date_default_timezone_set('Asia/Kolkata');
        $transferDate=date('Y-m-d', strtotime($postData['transferDate']));
        $dateWithTime= $transferDate.' '.date('H:i:s');
        $cashHistory= new CashHistory();
        $cashHistory->transaction_date = isset($postData['transferDate']) ? $dateWithTime :'';
        $cashHistory->academic_year=isset($postData['academicYear'])?$postData['academicYear']:'';
        $cashHistory->total_amount =isset($postData['totalAmount']) ? $postData['totalAmount'] :'';
        $cashHistory->transfer_amount =isset($postData['transferAmount']) ? $postData['transferAmount'] :'';
        $cashHistory->transfer_type = isset($postData['transferType']) ? $postData['transferType'] :'';
        $cashHistory->bank_id = isset($postData['bankAccount'])?$postData['bankAccount']:'';
        if (!$cashHistory->save()) {
            pr($cashHistory->getErrors());
        }
           
        $cashDebit = new Transaction();
        $cashDebit->type = 2;
    $cashDebit->transaction_date=isset($postData['transferDate'])?$dateWithTime:'';
    $cashDebit->academic_year=isset($postData['academicYear'])?$postData['academicYear']:'';
    $cashDebit->payment_mode=1;
    $cashDebit->amount=isset($postData['transferAmount'])?$postData['transferAmount']:'';
    $cashDebit->total_amount=isset($postData['transferAmount'])?$postData['transferAmount']:'';
// pr($cashDebit);
        if($postData['transferType'] ==4 ){
            // $cashDebit->bank_id = isset($postData['bankAccount'])?$postData['bankAccount']:'';
            $cashDebit->transaction_type = 3;
        $cashDebit->source_type = 10; 
        $cashDebit->remarks = 'Cash in hand transferred to Bank';
        }else{
            $cashDebit->transaction_type = 4;
        $cashDebit->source_type = 11;
        $cashDebit->remarks = 'Cash in hand transferred to Petty Cash';
        }
        if (!$cashDebit->save()) {
            pr($cashDebit->getErrors());
        }
        $model = new Transaction();
        $model->type = 1;
        $model->academic_year=isset($postData['academicYear'])?$postData['academicYear']:'';
    $model->transaction_date=isset($postData['transferDate'])?$dateWithTime:'';
    $model->payment_mode=isset($postData['transferType'])?$postData['transferType']:'';
    $model->amount=isset($postData['transferAmount'])?$postData['transferAmount']:'';
    $model->total_amount=isset($postData['transferAmount'])?$postData['transferAmount']:'';
// pr($bank);
        if($postData['transferType'] ==4 ){
            $model->bank_id = isset($postData['bankAccount'])?$postData['bankAccount']:'';
            $model->transaction_type = 3;
        $model->source_type = 3; 
        $model->remarks = 'Cash in hand transferred to Bank';
        }else{
            $model->transaction_type = 4;
        $model->source_type = 4;
        $model->remarks = 'Cash in hand transferred to Petty Cash';
        }
             try {
                if (!$model->save()) {
                   
                    pr($model->getErrors());
                    $result['msg'] = "Failed to Create Cash Transfer";
                    $result['code'] = 401;
                    $result['response']="Failed";
                    }else{
                    $result['msg'] ="Cash Transfer Created Successfully";
                    $result['code'] = 200;
                    $result['response']="Success";
                    $result['data'] = $model;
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
    public function actionCreateCredit()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $postData = Yii::$app->request->post();
        // pr($_FILES); // Consider removing this in production

        date_default_timezone_set('Asia/Kolkata');

        $paymentDate = isset($postData['paymentDate']) ? $postData['paymentDate'] : null; // Get the date as is from post

        $model = new Creditors();

        // Handle file upload (No Changes Needed Here)
        $sfileName = null;
        try {
            if ($model->load($_FILES)) {
                $supload = UploadedFile::getInstance($model, 'document');

                if ($supload) {
                    $directoryPath = 'uploads/documents';
                    if (!file_exists($directoryPath)) {
                        mkdir($directoryPath, 0777, true);  // Create recursively
                    }
                    $dirname = 'documents';
                    $subfolder = "credit_invoice";
                    $folder = 'uploads/documents/' . $dirname . '/';
                    $sfileNamePath = 'uploads/documents/' . $dirname . '/' . $subfolder . '/';

                    // Ensure directories exist
                    if (!file_exists($folder)) {
                        mkdir($folder, 0777, true);
                    }
                    if (!file_exists($sfileNamePath)) {
                        mkdir($sfileNamePath, 0777, true);
                    }

                    $sfileName = $sfileNamePath . $supload->baseName . '_' . time() . '.' . $supload->extension;

                    if ($supload->saveAs($sfileName)) {
                        $model->document = substr($sfileName, 8); // Save relative path

                    } else {
                        // Handle file save error
                        $result['msg'] = "File upload failed.";
                        $result['code'] = 500;
                        $result['response'] = "Failed";
                        echo json_encode($result);
                        die();
                    }
                }
            }
        } catch (\Exception $e) {
            $result['msg'] = "File upload error: " . $e->getMessage();
            $result['code'] = 500;
            $result['response'] = "Failed";
            echo json_encode($result);
            die();
        }

        // Assign data and save model
        $model->academic_year = $_SESSION['academicYearId'];
        $model->party_id = isset($postData['partyName']) ? $postData['partyName'] : '';

        // Date Conversion and Validation
        if ($paymentDate) {
            try {
                // Check if the date is in the correct format yyyy-mm-dd
                $dateObject = \DateTime::createFromFormat('Y-m-d', $paymentDate);
                if ($dateObject) {
                   $model->transaction_date = $paymentDate . ' ' . date('H:i:s'); // Use prepared date;
                } else {
                    // Attempt to create date from other formats
                    $dateObject = \DateTime::createFromFormat('m/d/Y', $paymentDate);

                     if ($dateObject) {
                       $model->transaction_date = $dateObject->format('Y-m-d') . ' ' . date('H:i:s'); // Use prepared date;
                    } else {
                       $dateObject = \DateTime::createFromFormat('d-m-Y', $paymentDate);
                        if ($dateObject) {
                           $model->transaction_date = $dateObject->format('Y-m-d') . ' ' . date('H:i:s'); // Use prepared date;
                        }
                        else {
                        $result['msg'] = "Invalid date format. Please use YYYY-MM-DD, MM/DD/YYYY or DD-MM-YYYY.";
                        $result['code'] = 400;
                        $result['response'] = "Failed";
                        echo json_encode($result);
                        die();
                        }
                     }
                }

            } catch (\Exception $e) {
                $result['msg'] = "Invalid date: " . $e->getMessage();
                $result['code'] = 400;
                $result['response'] = "Failed";
                echo json_encode($result);
                die();
            }
        } else {
            $model->transaction_date = null; // Or set a default date if appropriate
        }

        $model->total_amount = isset($postData['totalAmount']) ? $postData['totalAmount'] : '';
        $model->remarks = isset($postData['description']) ? $postData['description'] : '';

        try {
            if (!$model->save()) {
               // Use VarDumper::dumpAsString for better error output
               $errors = VarDumper::dumpAsString($model->getErrors());
                $result['msg'] = "Failed to Create Credit Transaction.  Validation Errors: " . $errors;
                $result['code'] = 401;
                $result['response'] = "Failed";
            } else {
                $result['msg'] = "Credit Transaction Created Successfully";
                $result['code'] = 200;
                $result['response'] = "Success";
                $result['data'] = $model;
            }
        } catch (\Exception $e) {
            $result['response'] = "Failed";
            $result['code'] = 401;
            $result['message'] = 'Unexpected Error: ' . $e->getMessage();
           // Use VarDumper::dumpAsString for better error output
           $exceptionDetails = VarDumper::dumpAsString($e);
            $result['exception'] = $exceptionDetails; // Add exception details to the response (for debugging)

        }

        echo json_encode($result);
        die();
    }

    public function actionCapitalWithdraw()
    {
        \Yii::$app->response->format = \yii\web\Response:: FORMAT_JSON;
     
        $postData = \yii::$app->request->post();
        // pr($postData);
        date_default_timezone_set('Asia/Kolkata');
        $paymentDate=date('Y-m-d', strtotime($postData['date']));
        $dateWithTime= $paymentDate.' '.date('H:i:s');
            $model= new Transaction();
            $model->academic_year = $_SESSION['academicYearId'];
            $model->type = 2;
            $model->transaction_type = 5;
            $model->source_type = 16;
            if($postData['paymentMode']==2 || $postData['paymentMode']==3 || $postData['paymentMode']==4){
            $model->bank_id = isset($postData['bankAccount'])?$postData['bankAccount']:'';
            }
            $model->party_id=isset($postData['partyId'])?$postData['partyId']:'';
            $model->transaction_date= isset($postData['date'])?$dateWithTime:'';
            $model->payment_mode=isset($postData['paymentMode'])?$postData['paymentMode']:'';
            $model->amount=isset($postData['totalAmount'])?$postData['totalAmount']:'';
            $model->total_amount=isset($postData['totalAmount'])?$postData['totalAmount']:'';
            $model->bank_name=isset($postData['bankName'])?$postData['bankName']:'';
            $model->payment_reference_number=isset($postData['referenceNumber'])?$postData['referenceNumber']:'';
            $model->remarks=isset($postData['description'])?$postData['description']:'';
        // pr($model);
             try {
                if (!$model->save()) {
                   
                    pr($model->getErrors());
                    $result['msg'] = "Failed to Create Capital Withdraw";
                    $result['code'] = 401;
                    $result['response']="Failed";
                    }else{
                    $result['msg'] ="Capital Withdraw Created Successfully";
                    $result['code'] = 200;
                    $result['response']="Success";
                    $result['data'] = $model;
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

    public function actionLoanRepayment()
    {
        \Yii::$app->response->format = \yii\web\Response:: FORMAT_JSON;
     
        $postData = \yii::$app->request->post();
        // pr($postData);
        date_default_timezone_set('Asia/Kolkata');
        $paymentDate=date('Y-m-d', strtotime($postData['date']));
        $dateWithTime= $paymentDate.' '.date('H:i:s');
            $model= new Transaction();
            $model->academic_year = $_SESSION['academicYearId'];
            // $model->type = 2;
            if($postData['loanType']==1){
                $model->type = 2;
            }else if($postData['loanType']==2){
                $model->type = 1;
            }

            $model->transaction_type = 6;
            $model->source_type = 8;
            if($postData['paymentMode']==2 || $postData['paymentMode']==3 || $postData['paymentMode']==4){
            $model->bank_id = isset($postData['bankAccount'])?$postData['bankAccount']:'';
            }
            $model->party_id=isset($postData['partyId'])?$postData['partyId']:'';
            $model->loan_id=isset($postData['loanId'])?$postData['loanId']:'';
            $model->transaction_date= isset($postData['date'])?$dateWithTime:'';
            $model->payment_mode=isset($postData['paymentMode'])?$postData['paymentMode']:'';
            $model->amount=isset($postData['totalAmount'])?$postData['totalAmount']:'';
            $model->total_amount=isset($postData['totalAmount'])?$postData['totalAmount']:'';
            $model->bank_name=isset($postData['bankName'])?$postData['bankName']:'';
            $model->payment_reference_number=isset($postData['referenceNumber'])?$postData['referenceNumber']:'';
            $model->remarks=isset($postData['description'])?$postData['description']:'';
        // pr($model);
             try {
                if (!$model->save()) {
                   
                    pr($model->getErrors());
                    $result['msg'] = "Failed to Create Payment";
                    $result['code'] = 401;
                    $result['response']="Failed";
                    }else{
                    $result['msg'] ="Payment Created Successfully";
                    $result['code'] = 200;
                    $result['response']="Success";
                    $result['data'] = $model;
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

    public function actionGetLoanDetails()
    {
        \Yii::$app->response->format = \yii\web\Response:: FORMAT_JSON;
         $getData = \yii::$app->request->Get();
         $getLoanData=Loan::find()->orderBy(['id' => SORT_DESC])->asArray()->all();
            $loanInfoContainer=[];
             foreach($getLoanData as $loanInfo){
                $paidAmount=0;
              $paidAmount = Transaction::find()->where(['type'=>2])->andwhere(['source_type'=>8])->andwhere(['loan_id'=>$loanInfo['id']])->sum('total_amount');
              $balanceAmount = $loanInfo['total_amount']-$paidAmount;
                 $loanData['id']=$loanInfo['id'];
                 $loanData['loanNumber']=isset($loanInfo['loan_number'])? $loanInfo['loan_number']:'';
                 $loanData['partyName']=isset($loanInfo['party_id'])? \app\components\Helper::getPartyName($loanInfo['party_id']):'';
                 $loanData['loanAmount']=isset($loanInfo['total_amount'])? $loanInfo['total_amount']:'';
                 $loanData['paidAmount']=isset($paidAmount)? $paidAmount:'';
                 $loanData['balanceAmount']=isset($balanceAmount)? $balanceAmount:'';
                 $loanInfoContainer[]=$loanData;
             }
             try{
                if (!empty($loanInfoContainer)) {
                    
                    $result['Response'] = "Success";
                    $result['code'] = 200;
                    $result['msg'] ="Get Loan Details Successfully";
                    $result['data'] = $loanInfoContainer;
                    
                } else {
                    $result['Response'] = "Failed";
                    $result['code'] = 401;
                    $result['data'] = "No Loan Records Found";
        
                }
            }
            catch (\Exception $e) {
                $result['Response'] = "Failed";
                $result['code'] = 401;
                 $result['message'] = 'Unexpected Error';
                 pr($e);
               
            }
            echo json_encode($result);
                die();
                
    }

    public function actionGetCapitalDetails()
    {
        \Yii::$app->response->format = \yii\web\Response:: FORMAT_JSON;
         $getData = \yii::$app->request->Get();
         $getData = Capital::find()->orderby(['id' => SORT_DESC])->asArray()->all();
  $capitalInfoContainer=[];
  foreach($getData as $capitalInfo){
      $partyId= $capitalInfo['party_id'];
      $capital[$partyId][]=isset($capitalInfo['total_amount'])? $capitalInfo['total_amount']:'';
      $capitalInfoContainer = $capital;
  }
  $partiesList= Parties::find()->asArray()->all();
  $capitalContainer = [];
  foreach($partiesList as $value ){
    if (array_key_exists($value['id'], $capitalInfoContainer)) {
      $withdrawAmount = 0;
   $withdrawAmount = Transaction::find()->where(['type'=>2])->andwhere(['source_type'=>16])->andwhere(['party_id'=>$value['id']])->sum('total_amount');
      $capitalData['id']=isset($value['id'])? $value['id']:'';
      $capitalData['partyName']=isset($value['id'])? \app\components\Helper::getPartyName($value['id']):'';
      $capitalAmount = (array_sum($capitalInfoContainer[$value['id']]));
      $capitalData['capitalAmount']= $capitalAmount;
      $capitalData['withdrawAmount']= isset($withdrawAmount) ? $withdrawAmount:'';
      $capitalData['balanceAmount']= $capitalAmount-$withdrawAmount;
     $capitalContainer[] = $capitalData;
    }
  }
             try{
                if (!empty($capitalContainer)) {
                    
                    $result['Response'] = "Success";
                    $result['code'] = 200;
                    $result['msg'] ="Get Capital Transaction Details Successfully";
                    $result['data'] = $capitalContainer;
                    
                } else {
                    $result['Response'] = "Failed";
                    $result['code'] = 401;
                    $result['data'] = "No Capital Transaction Records Found";
        
                }
            }
            catch (\Exception $e) {
                $result['Response'] = "Failed";
                $result['code'] = 401;
                 $result['message'] = 'Unexpected Error';
                 pr($e);
               
            }
            echo json_encode($result);
                die();
                
    }

    
    public function actionGetCreditorsDetails()
    {
        \Yii::$app->response->format = \yii\web\Response:: FORMAT_JSON;
         $getData = \yii::$app->request->Get();
         $getData = Creditors::find()->orderby(['id' => SORT_DESC])->asArray()->all();
         $creditInfoContainer=[];
         foreach($getData as $creditInfo){
             $partyId= $creditInfo['party_id'];
             $creditDetails[$partyId][]=isset($creditInfo['total_amount'])? $creditInfo['total_amount']:'';
             $creditInfoContainer = $creditDetails;
         }
         $partiesList= Parties::find()->asArray()->all();
         $creditDataContainer = [];
         foreach($partiesList as $value ){
           if (array_key_exists($value['id'], $creditInfoContainer)) {
             $creditRepaymentAmount = 0;
          $creditRepaymentAmount = Transaction::find()->where(['type'=>2])->andwhere(['source_type'=>18])->andwhere(['party_id'=>$value['id']])->sum('total_amount');
             $creditData['partyId']=isset($value['id'])? $value['id']:'';
             $creditData['partyName']=isset($value['id'])? \app\components\Helper::getPartyName($value['id']):'';
             $creditAmount = (array_sum($creditInfoContainer[$value['id']]));
             $creditData['creditAmount']= $creditAmount;
             $creditData['creditRepaymentAmount']= isset($creditRepaymentAmount) ? $creditRepaymentAmount:'';
             $creditData['balanceAmount']= $creditAmount-$creditRepaymentAmount;
            $creditDataContainer[] = $creditData;
           }
         }
             try{
                if (!empty($creditDataContainer)) {
                    
                    $result['Response'] = "Success";
                    $result['code'] = 200;
                    $result['msg'] ="Get Credit Transaction Details Successfully";
                    $result['data'] = $creditDataContainer;
                    
                } else {
                    $result['Response'] = "Failed";
                    $result['code'] = 401;
                    $result['data'] = "No Credit Transaction Records Found";
        
                }
            }
            catch (\Exception $e) {
                $result['Response'] = "Failed";
                $result['code'] = 401;
                 $result['message'] = 'Unexpected Error';
                 pr($e);
               
            }
            echo json_encode($result);
                die();
                
    }

    public function actionCreditRepayment()
    {
        \Yii::$app->response->format = \yii\web\Response:: FORMAT_JSON;
     
        $postData = \yii::$app->request->post();
        // pr($postData);
        date_default_timezone_set('Asia/Kolkata');
        $paymentDate=date('Y-m-d', strtotime($postData['date']));
        $dateWithTime= $paymentDate.' '.date('H:i:s');
            $model= new Transaction();
            $model->academic_year = $_SESSION['academicYearId'];
            $model->type = 2;
            $model->transaction_type = 12;
            $model->source_type = 18;
            if($postData['paymentMode']==2 || $postData['paymentMode']==3 || $postData['paymentMode']==4){
            $model->bank_id = isset($postData['bankAccount'])?$postData['bankAccount']:'';
            }
            $model->party_id=isset($postData['partyId'])?$postData['partyId']:'';
            $model->transaction_date= isset($postData['date'])?$dateWithTime:'';
            $model->payment_mode=isset($postData['paymentMode'])?$postData['paymentMode']:'';
            $model->amount=isset($postData['totalAmount'])?$postData['totalAmount']:'';
            $model->total_amount=isset($postData['totalAmount'])?$postData['totalAmount']:'';
            $model->bank_name=isset($postData['bankName'])?$postData['bankName']:'';
            $model->payment_reference_number=isset($postData['referenceNumber'])?$postData['referenceNumber']:'';
            $model->remarks=isset($postData['description'])?$postData['description']:'';
        // pr($model);
             try {
                if (!$model->save()) {
                   
                    pr($model->getErrors());
                    $result['msg'] = "Failed to Create Payment";
                    $result['code'] = 401;
                    $result['response']="Failed";
                    }else{
                    $result['msg'] ="Payment Created Successfully";
                    $result['code'] = 200;
                    $result['response']="Success";
                    $result['data'] = $model;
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

    public function actionGetBankBalance()
{
  $bankAccount = isset($_REQUEST['bankAccount']) ? $_REQUEST['bankAccount'] : '';
  $bankBalance = \app\components\Helper::getCurrentBankBalance($bankAccount);
//   pr($bankBalance);
$data=[0=>$bankBalance];
echo json_encode($data);
exit();
}

public function actionGetExpenseCategory()
{
  $expenseCategoryId = $_REQUEST['expenseCategoryId'];
  $expenseCategory = \app\components\Helper::getExpenseCategory($expenseCategoryId);
$data=[0=>$expenseCategory];
echo json_encode($data);
exit();
}

public function actionGetAdvanceDetails()
{
  $employeeId = $_REQUEST['employeeId'];
  $advanceDebitAmount = 0;
  $advanceCreditAmount = 0;
  $salaryDetectionAmount = 0;
  $balanceAmount = 0;
 $advanceDebitAmount= Transaction::find()->where(['employee_id'=>$employeeId])->andwhere(['type'=>2])->andwhere(['transaction_type'=>9])->sum('total_amount');
 $advanceCreditAmount= Transaction::find()->where(['employee_id'=>$employeeId])->andwhere(['source_type'=>14])->sum('total_amount');
 $salaryDetectionAmount= Transaction::find()->where(['employee_id'=>$employeeId])->andwhere(['source_type'=>15])->sum('total_amount');
 $balanceAmount = $advanceDebitAmount-($advanceCreditAmount+$salaryDetectionAmount);
// pr1($advanceDebitAmount); 
// pr($advanceCreditAmount); 
$data=[0=>$balanceAmount];
echo json_encode($data);
exit();
}


}
