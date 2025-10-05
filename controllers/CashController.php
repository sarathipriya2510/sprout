<?php

namespace app\controllers;

use Yii;

use app\models\Cash;
use app\models\Transaction;
use app\models\CashHistory;
use app\models\CashHistorySearch;
use yii\helpers\ArrayHelper;
use app\models\CategoryMaster;
use yii\data\ArrayDataProvider;
use app\models\BankAccount;

class CashController extends BaseController {

 

  
public function actionIndex() {
      
    $domainUrl=Yii::$app->params['domain_url'];
    $academicYearId = isset($_SESSION['academicYearId']) ? $_SESSION['academicYearId'] :'';
        $transferType = Yii::$app->params['paymentMode'];
        $companyInfo = \app\components\Helper::getCompanyInfo();
        $needPettycashTransaction = isset($companyInfo['need_pettycash_transaction']) ? $companyInfo['need_pettycash_transaction']:'';
        if($needPettycashTransaction==1){
            unset($transferType[1],$transferType[2],$transferType[3]);
        }else{
            unset($transferType[5],$transferType[2],$transferType[3]);
        }
     
            $createdDate=isset($companyInfo['incorporation_date']) ? $companyInfo['incorporation_date']:'';
            $dateVariable      = strtotime(date('Y-m-d'));
            $last90Days = date('Y-m-d', strtotime('-90 days', $dateVariable));
            $dateVariable      = strtotime(date('Y-m-d'));//your date variable goes here
            $before_29_days = date('Y-m-d', strtotime('-29 days', $dateVariable));
            $paymentId =  isset($_REQUEST['paymentId'])?$_REQUEST['paymentId']:'';
            $sDate = isset($_REQUEST['sdate'])?$_REQUEST['sdate']:$last90Days;
            $eDate =  isset($_REQUEST['edate'])?$_REQUEST['edate']:date('Y-m-d');
            $currentdate= date('Y-m-d');
            date_default_timezone_set('Asia/Kolkata');
            $getStartDate=date('Y-m-d', strtotime($sDate));
          $getStartDateWithTime= $getStartDate.' '.date('00:00:00');
          $getEndDate=date('Y-m-d', strtotime($eDate));
          $getEndDateWithTime= $getEndDate.' '.date('23:59:59');
          $startDate = $getStartDateWithTime;
          $endDate = $getEndDateWithTime;
            $startDateDisp = Yii::$app->formatter->asDate($startDate, 'php:M d,Y');
            $endDateDisp = Yii::$app->formatter->asDate($endDate, 'php:M d,Y');
            $dataRange = $startDateDisp . " - " . $endDateDisp;
            //    pr($endDate);
            $paymentMode = \Yii::$app->params['paymentMode'];
            $cashHistoryQuery = CashHistory::find();
            $cashHistoryQuery=$cashHistoryQuery
            ->andwhere(['academic_year'=>$academicYearId])
            ->andwhere(['between', 'transaction_date', $startDate, $endDate]);
        if(!empty($paymentId))
        {
            $cashHistoryQuery = $cashHistoryQuery->andwhere(['transfer_type'=> $paymentId]);
        }
       
    $cashHistoryQuery=  $cashHistoryQuery->orderBy(['transaction_date'=>SORT_DESC])->asArray()->all();
            // $cashHistoryQuery = CashHistory::find()->where(['between', 'transaction_date', $startDate, $endDate])
            // ->orderBy(['id'=>SORT_DESC])->asArray()->all();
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
          
            $cashData=Transaction::find()->where(['type'=>1])->andwhere(['academic_year'=>$academicYearId])->andwhere(['payment_mode'=>1])->sum('total_amount');
            $cashSum= !empty($cashData) ? $cashData : 0;

            //$transferAmount = CashHistory::find()->andwhere(['between', 'transaction_date', $startDate, $endDate])->sum('amount');
            $bankTransferAmount = CashHistory::find()->where(['transfer_type'=>4])->andwhere(['academic_year'=>$academicYearId])->sum('transfer_amount');
            $pettycashTransferAmount = CashHistory::find()->where(['transfer_type'=>5])->andwhere(['academic_year'=>$academicYearId])->sum('transfer_amount');
            // $cashExpenseAmount = CashHistory::find()->where(['transfer_type'=>43])->sum('transfer_amount');
            //pr($cashExpenseAmount);
            $transferAmount=$bankTransferAmount+$pettycashTransferAmount;
            $cash= $cashData-$transferAmount;
            // pr($bankTransferAmount);
            $balance= $cashSum - $transferAmount; 
            $homeUrl=Yii::$app->homeUrl;
            $allBankAccountList = \app\components\Helper::getAllBankAccount();
            $bankAccountInfo=BankAccount::find()->asArray()->All();
            return $this->render('index', ['cash' => $cash,
            'transferType'=>$transferType,
            'homeUrl'=>$homeUrl,
            'startDate'=>$startDate,
            'endDate'=>$endDate,
            'academicYearId'=>$academicYearId,
            'domainUrl'=>$domainUrl,
            'needPettycashTransaction'=>$needPettycashTransaction,
            'paymentId'=>$paymentId,
            'allBankAccountList'=>$allBankAccountList,
            'dataRange'=>$dataRange,
            'getData' => $cashHistoryQueryFilter,
            'cashSum'=>$cashSum,
            'bankTransferAmount'=>$bankTransferAmount,
            'pettycashTransferAmount'=>$pettycashTransferAmount,
            'transferAmount'=>$transferAmount,
            'balance'=>$balance,
            'bankAccountInfo'=>$bankAccountInfo,
        ]);
   
    }
    
    public function actionExport($transactionDate=null,$paymentModeId=null)
    {
       // pr($transactionDate);
        date_default_timezone_set('Asia/Kolkata');
        $getStartDate=date('Y-m-d', strtotime($transactionDate));
        $getStartDateWithTime= $getStartDate.' '.date('00:00:00');
        $getEndDate=date('Y-m-d', strtotime($transactionDate));
        $getEndDateWithTime= $getEndDate.' '.date('17:59:59');
        $startDate = $getStartDateWithTime;
        $endDate = $getEndDateWithTime;
        if(!empty($transactionDate)){
        $startDateDisp = Yii::$app->formatter->asDate($startDate, 'php:M d,Y');
        }else{
            $startDateDisp = "All";
        }
        $endDateDisp = Yii::$app->formatter->asDate($endDate, 'php:M d,Y');
        $dateRange = $startDateDisp . " - " . $endDateDisp;
        // pr($startDateDisp);
    $type = Yii::$app->params['paymentMode'];
            $dataList = [];
            $paymentMode = !empty($paymentModeId) ? $type[$paymentModeId] : 'All';
            $projectData = $this->getAllStatusData($transactionDate,$paymentModeId);
            // pr($projectData);
            $resultData = json_decode($projectData, true);
            $dataList[0] = ['','','','Cash Transfer  History'];
            $dataList[1] = ['Transfer Date : ',$startDateDisp,'Payment Mode : ',$paymentMode];
            $dataList[2] = [];
            $dataList[3] = [ 'Date','Payment Mode' ,'Total Amount','Transfer Amount'];
            
            foreach ($resultData as $data) {
                //pr($data);
                $dataList[] = array_values($data);
            }
            $file = \Yii::createObject([
                'class' => 'codemix\excelexport\ExcelFile',
         
                'sheets' => [
                    'Client List' => [
                        'data' => $dataList,
                        'styles'=>[
                            'A1:Z1' => [
                                'font' => [
                                    'bold' => true,
                                    'color' => ['rgb' => '000080'],
                                
                                    'size' => 13,
                                    'name' => 'Calibri'
                                    
                                ]
                            ],
                            'A2' => [
                                'font' => [
                                    'bold' => true,
                                    'color' => ['rgb' => 'ff2f00'],
                                    'size' => 12,
                                    'name' => 'Calibri'
                                    
                                ]
                            ],
                            'B2' => [
                                'font' => [
                                    'bold' => true,
                                    // 'color' => ['rgb' => '359AFF'],
                                    'color' => ['rgb' => '0F51F6'],
                                    'size' => 12,
                                    'name' => 'Calibri'
                                    
                                ]
                                ],
                                'C2' => [
                                    'font' => [
                                        'bold' => true,
                                        'color' => ['rgb' => 'ff2f00'],
                                        'size' => 12,
                                        'name' => 'Calibri'
                                        
                                    ]
                                ],
                                'D2' => [
                                    'font' => [
                                        'bold' => true,
                                        'color' => ['rgb' => '0F51F6'],
                                        'size' => 12,
                                        'name' => 'Calibri'
                                        
                                    ]
                                ],
                                'A4:Z4' => [
                                    'font' => [
                                        'bold' => true,
                                        'color' => ['rgb' => '000080'],
                                    
                                        'size' => 12,
                                        'name' => 'Calibri'
                                        
                                    ]
                                ]
                              
                        ]
                    ],
                ]
            ]);
            if ($file->send('Cash Transfer History Report.xlsx')) {
                return $this->redirect('status');
            }
   }
   public function getAllStatusData($transactionDate=null,$paymentModeId=null){
    $total=0;
    $getStartDate=date('Y-m-d', strtotime($transactionDate));
    $getStartDateWithTime= $getStartDate.' '.date('00:00:00');
    $getEndDate=date('Y-m-d', strtotime($transactionDate));
    $getEndDateWithTime= $getEndDate.' '.date('17:59:59');
      $startDate = $getStartDateWithTime;
      $endDate = $getEndDateWithTime;
    //   pr($paymentModeId);
    $statusInfo = CashHistory::find()
    ->orderBy(['transaction_date'=>SORT_DESC])->asArray()->all();

    $type = Yii::$app->params['paymentMode'];

    if(!empty($transactionDate)){
        // pr('if');
        $statusInfo = CashHistory::find()->Where(['between', 'transaction_date',$startDate, $endDate])->orderBy(['transaction_date'=>SORT_DESC])->asArray()->all();
    }
    if(!empty($paymentModeId)){
        // pr('if');
        $statusInfo = CashHistory::find()->Where(['transfer_type' => $paymentModeId])->orderBy(['transaction_date'=>SORT_DESC])->asArray()->all();
    }
    if(!empty($transactionDate) && !empty($paymentModeId)){
        // pr('if');
        $statusInfo = CashHistory::find()->Where(['between', 'transaction_date',$startDate, $endDate])->andWhere(['transfer_type' => $paymentModeId])->orderBy(['transaction_date'=>SORT_DESC])->asArray()->all();
    }
    //    pr($statusInfo);
    $statusDataContainer = [];
    if(!empty($statusInfo)) {
        foreach($statusInfo as  $statusInfoDetails){
                    $statusData=[];
                    $statusData['Date'] = Yii::$app->formatter->asDate($statusInfoDetails['transaction_date'], 'php:d-m-Y');
                    $statusData['paymentMode'] = ucfirst($type[$statusInfoDetails['transfer_type']]); 
                    $statusData['totalAmount'] = $statusInfoDetails['total_amount'];
                    $statusData['transferAmount'] = $statusInfoDetails['transfer_amount'];
                    $statusDataContainer[]=$statusData; 
        }
    }
    //pr($statusDataContainer);
    return json_encode($statusDataContainer);
} 
    
    


   



}
