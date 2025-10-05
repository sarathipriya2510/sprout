<?php

namespace app\controllers;

use Yii;
use app\components\MenuHelper;
use app\models\Invoice;
use yii\web\NotFoundHttpException;
use app\models\Cash;
use app\models\Transaction;
use app\models\CompanyInfo;
use app\models\ExpenseType;
use app\models\CashHistory;
use yii\data\ActiveDataProvider;
use yii\web\UploadedFile;
use app\components\Helper;
use yii\data\ArrayDataProvider;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class PettycashController extends BaseController
{

    public function actionIndex()
    {
        // pr($_REQUEST);
        $companyInfo = \app\components\Helper::getCompanyInfo();
        $createdDate=$companyInfo['incorporation_date'];
        $dateVariable      = strtotime(date('Y-m-d'));
        $last90Days = date('Y-m-d', strtotime('-90 days', $dateVariable));
        $sDate = isset($_REQUEST['startDate'])?$_REQUEST['startDate']:date('Y-m-01');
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
           
$transactionInfo = Transaction::find()->where(['payment_mode'=>5])
->andwhere(['between', 'transaction_date', $startDate, $endDate]);
            $transactionQueryFilter=[];
            if(!empty($typeId))
            {
                $transactionInfo = $transactionInfo->andwhere(['type'=> $typeId]);
            }
           
        $transactionInfo=  $transactionInfo->orderBy(['transaction_date'=>SORT_DESC])->asArray()->all();
    //    pr($transactionInfo);
    $transactionDataContainer=[];
    foreach($transactionInfo as $transactionData){
        $creditAmount= Transaction::find()->where(['type'=>1])->andwhere(['payment_mode'=>5])->andWhere(['transaction_type'=>$transactionData['transaction_type']])->andwhere(['between', 'transaction_date', $startDate, $endDate])->sum('total_amount');           
        $debitAmount=Transaction::find()->where(['type'=>2])->andwhere(['payment_mode'=>5])->andWhere(['transaction_type'=>$transactionData['transaction_type']])->andwhere(['between', 'transaction_date', $startDate, $endDate])->sum('total_amount');
        // pr($debitAmount);
        $datacontainer['TransactionDate'] = isset($transactionData['transaction_date']) ? Yii::$app->formatter->asDate($transactionData['transaction_date'], 'php:d-m-Y'):'';
            $datacontainer['TransactionType']=isset($transactionData['transaction_type'])?$transactionType[$transactionData['transaction_type']]:'';
            $datacontainer['StartDate']=isset($getStartDate)?$getStartDate:'';
            $datacontainer['EndDate']=isset($getEndDate)?$getEndDate:'';
            $datacontainer['CreditAmount']=isset($creditAmount)?$creditAmount:'';
            $datacontainer['DebitAmount']=isset($debitAmount)?$debitAmount:'';
            $datacontainer['Type']=isset($transactionData['type'])?$transactionData['type']:'';
            $datacontainer['TransactionId']=isset($transactionData['transaction_type'])?$transactionData['transaction_type']:'';
            $datacontainer['PaymentId']=isset($transactionData['payment_mode'])?$transactionData['payment_mode']:'';
            $transactionDataContainer[]=$datacontainer;
    }

    $temp = array_unique(array_column($transactionDataContainer, 'TransactionType'));
    $unique_arr = array_intersect_key($transactionDataContainer, $temp);
//  pr($unique_arr);
     
        $arrayDataProvider = new ArrayDataProvider([
            'allModels' => $unique_arr,
            'pagination' => false,
        ]);
        // pr($arrayDataProvider);
        // $arrayDataProvider->pagination = ['PageSize'=>20];
        $homeUrl=Yii::$app->homeUrl;
        $domainUrl=Yii::$app->params['domain_url'];
        // $bankInfo=Bank::find()->asArray()->one();
        // $bankAccount=$bankInfo['bank_name'];
        $transactionType = \Yii::$app->params['transactionType'];
        $paymentType = \Yii::$app->params['type'];
        $paymentModeList = \Yii::$app->params['paymentMode'];
        $allExpenseCategoryList = \app\components\Helper::getAllExpenseCategory();


        return $this->render('index', [
            'searchModel'=>[],
            'createdDate'=>$createdDate,
            'homeUrl'=>$homeUrl,
            'dataProvider' => $arrayDataProvider,
            'typeId' => $typeId,
            'sDate'=>$getStartDate,
            'eDate'=>$getEndDate,
            'startDate'=>$startDate,
            'endDate'=>$endDate,
            'dateRange'=> $dateRange,
            'domainUrl'=>$domainUrl,
            'paymentType'=>$paymentType,
            'allExpenseCategoryList'=>$allExpenseCategoryList,
            'paymentModeList'=>$paymentModeList,
            'transactionType'=>$transactionType,
            'getData'=>$unique_arr,
            // 'bankAccount'=>$bankAccount,
            'createdDate' => Helper::getCompanyInfo()['incorporation_date'],
            'creditAmount' => Helper::getPettycashCredit(),
            'debitAmount' => Helper::getPettycashDebit(),
            'balanceAmount' => Helper::getCurrentPettycashBalance(),
        
        ]);
    }
    
    public function actionGetPettycashTransactionHistory($transactionId=null,$typeId=null,$partyId=null,$employeeId=null,$paymentId=null,$startDate=null,$endDate=null)
    {
        //    pr($_REQUEST);
            $getTransactionId = $_REQUEST['transactionId'];  
            $getPaymentId = $_REQUEST['paymentId'];    
            $getTypeId =  $_REQUEST['typeId'];
            $getStartDate  = $_REQUEST['startDate'];                
            $getEndDate  = $_REQUEST['endDate']; 
            $getPartyId =  $_REQUEST['partyId'];
            $getEmployeeId =  $_REQUEST['employeeId'];
      
            date_default_timezone_set('Asia/Kolkata');
        $getStartDateWithTime = $getStartDate . ' ' . date('00:00:00');
        $getEndDateWithTime = $getEndDate . ' ' . date('23:59:59');
        $startDate = $getStartDateWithTime;
        $endDate = $getEndDateWithTime;
            $startDateDisp = Yii::$app->formatter->asDate($startDate, 'php:M d,Y');
            $endDateDisp = Yii::$app->formatter->asDate($endDate, 'php:M d,Y');
            $dateRange = $startDateDisp . " - " . $endDateDisp;
// pr($endDateDisp);
$transactionType = \Yii::$app->params['transactionType'];
$schoolCode = Helper::getSchoolCode();
            $transactionQuery = Transaction::find()->joinwith('expensetype')->joinwith('loan')->joinwith('parties')->joinwith('employees')->where([$schoolCode.'transaction.payment_mode'=>5]);
                $transactionQuery=$transactionQuery
                ->andwhere(['between', $schoolCode.'transaction.transaction_date', $startDate, $endDate]);
                // pr($transactionQuery);
            $transactionQueryFilter=[];
            if(!empty($getTransactionId))
            {
                $transactionQuery = $transactionQuery->andwhere([$schoolCode.'transaction.transaction_type'=> $getTransactionId]);
            }
            if(!empty($getTypeId))
            {
                $transactionQuery = $transactionQuery->andwhere([$schoolCode.'transaction.type'=> $getTypeId]);
            }
        
            if(!empty($getPartyId))
            {
                $transactionQuery = $transactionQuery->andwhere([$schoolCode.'transaction.party_id'=> $getPartyId]);
            }

            if(!empty($getEmployeeId))
            {
                $transactionQuery = $transactionQuery->andwhere([$schoolCode.'transaction.employee_id'=> $getEmployeeId]);
            }

            if(!empty($getPaymentId))
            {
                $transactionQuery = $transactionQuery->andwhere([$schoolCode.'transaction.payment_mode'=> $getPaymentId]);
            }
            
        $transactionQuery=  $transactionQuery->orderBy(['transaction_date'=>SORT_DESC])->asArray()->all();
    //    pr($transactionQuery);
   
        $paymentMode = Yii::$app->params['paymentMode'];
       $transactionDataContainer=[];
       $expenseDataContainer=[];
    foreach ($transactionQuery as $transactionQueryData) {
        if($transactionQueryData['transaction_type']==2){
            
                $expenseInfo = Transaction::find();
                $expenseInfo = $expenseInfo->where(['between', 'transaction_date', $startDate, $endDate]);
                $expenseInfo = $expenseInfo
                ->andwhere(['expense_category_id'=>$transactionQueryData['expense_category_id']])
                ->andwhere(['payment_mode'=>5])
                ->select('sum(total_amount) as totalAmount')
                ->asArray()->one();
                $totalAmount = !empty($expenseInfo['totalAmount'])?$expenseInfo['totalAmount']:0;
                $expenseData['TransactionType']=isset($transactionQueryData['transaction_type'])?$transactionType[$transactionQueryData['transaction_type']]:'';
                $expenseData['PartyName']=isset($transactionQueryData['party_id'])? \app\components\Helper::getPartyName($transactionQueryData['party_id']):'';
                $expenseData['PaymentId']=isset($transactionQueryData['payment_mode'])?$transactionQueryData['payment_mode']:'';
                $expenseData['TransactionDate'] = isset($transactionQueryData['transaction_date']) ? Yii::$app->formatter->asDate($transactionQueryData['transaction_date'], 'php:d-m-Y'):'';
                $expenseData['TransactionId'] = isset($transactionQueryData['transaction_type'])? $transactionQueryData['transaction_type']:'';
                $expenseData['ExpenseCategoryId'] = isset($transactionQueryData['expense_category_id'])? $transactionQueryData['expense_category_id']:'';
                $expenseData['StartDate']=$getStartDate;
                $expenseData['EndDate']=$getEndDate;
             
                    $expenseData['ExpenseCategory'] = isset($transactionQueryData['expense_category_id'])?ucfirst($transactionQueryData['expensetype']['expense_category']):''; 
                    $expenseData['CreditAmount'] = '';
                    $expenseData['DebitAmount'] = $totalAmount;
                                        
                    $expenseDataContainer[]=$expenseData;       
// pr($expenseDataContainer);
            $temp = array_unique(array_column($expenseDataContainer, 'ExpenseCategory'));
    $transactionDataContainer = array_intersect_key($expenseDataContainer, $temp);
        }else{
            $transactionData=$transactionQueryData;
            $transactionData['TransactionId'] = isset($transactionQueryData['transaction_type'])? $transactionQueryData['transaction_type']:'';
        $transactionDataContainer[] = $transactionData;
    }
    }
//    pr($transactionDataContainer);

        $arrayDataProvider = new ArrayDataProvider([
            'allModels' => $transactionDataContainer,
            'pagination' => false,
        ]);
        // pr($arrayDataProvider);
        // $arrayDataProvider->pagination = ['PageSize'=>20];
        $homeUrl=Yii::$app->homeUrl;
        $domainUrl=Yii::$app->params['domain_url'];
        // $bankInfo=Bank::find()->asArray()->one();
        $allPartiesList = \app\components\Helper::getAllParties();
        $transactionType = \Yii::$app->params['transactionType'];
        unset($transactionType[2]);
        $type = \Yii::$app->params['type'];
        $paymentMode = \Yii::$app->params['paymentMode'];
        unset($paymentMode[1],$paymentMode[2],$paymentMode[3],$paymentMode[4]);
        $allExpenseCategoryList = \app\components\Helper::getAllExpenseCategory();
        $allEmployeeList = \app\components\Helper::getAllEmployees();
        return $this->render('pettycash_transaction_history', [
            'searchModel'=>[],
            'homeUrl'=>$homeUrl,
            'dataProvider' => $arrayDataProvider,
            'transactionId' => $getTransactionId,
            'paymentId'=>$getPaymentId,
            'typeId'=>$getTypeId,
            'partyId'=>$getPartyId,
            'employeeId'=>$getEmployeeId,
            'startDate'=>$getStartDate,
            'endDate'=>$getEndDate,
            'dateRange'=> $dateRange,
            'domainUrl'=>$domainUrl,
            'type'=>$type,
            'allExpenseCategoryList'=>$allExpenseCategoryList,
            'paymentMode'=>$paymentMode,
            'transactionType'=>$transactionType,
            'createdDate' => Helper::getCompanyInfo()['incorporation_date'],
            'cashBalance' => Helper::getCurrentCashBalance(),
            'pettycashBalance' => Helper::getCurrentPettycashBalance(),
            'allPartiesList'=>$allPartiesList,
            'allEmployeeList'=>$allEmployeeList,
        
        ]);
    }

    public function actionPettycashInternalExpenseHistory($transactionId=null,$paymentId=null,$expenseCategoryId=null,$startDate=null,$endDate=null)
    {
        //    pr($_REQUEST);
            $getTypeId = $_REQUEST['transactionId']; 
            $getExpensecategoryId = $_REQUEST['expenseCategoryId'];   
            $getPaymentId = $_REQUEST['paymentId'];    
            $getStartDate  = $_REQUEST['startDate'];                
            $getEndDate  = $_REQUEST['endDate']; 
           
      
            date_default_timezone_set('Asia/Kolkata');
        $getStartDateWithTime = $getStartDate . ' ' . date('00:00:00');
        $getEndDateWithTime = $getEndDate . ' ' . date('23:59:59');
        $startDate = $getStartDateWithTime;
        $endDate = $getEndDateWithTime;
            $startDateDisp = Yii::$app->formatter->asDate($startDate, 'php:M d,Y');
            $endDateDisp = Yii::$app->formatter->asDate($endDate, 'php:M d,Y');
            $dateRange = $startDateDisp . " - " . $endDateDisp;

            $transactionQuery = Transaction::find()->joinwith('expensetype')->where(['payment_mode'=>5]);
                $transactionQuery=$transactionQuery
                ->andwhere(['type'=>2])->andwhere(['source_type'=>2])
                ->andwhere(['between', 'transaction_date', $startDate, $endDate]);
    
            $transactionQueryFilter=[];
            if(!empty($getTypeId))
            {
                $transactionQuery = $transactionQuery->andwhere(['transaction_type'=> $getTypeId]);
            }
            if(!empty($getExpensecategoryId))
            {
                $transactionQuery = $transactionQuery->andwhere(['expense_category_id'=> $getExpensecategoryId]);
            }
            if(!empty($getPaymentId))
            {
                $transactionQuery = $transactionQuery->andwhere(['payment_mode'=> $getPaymentId]);
            }
        $transactionQuery=  $transactionQuery->orderBy(['transaction_date'=>SORT_DESC])->asArray()->all();
       $transactionDataContainer=[];
    foreach ($transactionQuery as $transactionQueryData) {
        $transactionDataContainer[] = $transactionQueryData;
    }
        $arrayDataProvider = new ArrayDataProvider([
            'allModels' => $transactionDataContainer,
            'pagination' => false,
        ]);
       
        $homeUrl=Yii::$app->homeUrl;
        $domainUrl=Yii::$app->params['domain_url'];
        // $bankInfo=Bank::find()->asArray()->one();
        // $bankAccount=$bankInfo['bank_name'];
        $transactionType = \Yii::$app->params['transactionType'];
        $type = \Yii::$app->params['type'];
        $paymentMode = \Yii::$app->params['paymentMode'];
        $allExpenseCategoryList = \app\components\Helper::getAllExpenseCategory();
       
        return $this->render('pettycash_internal_expense_history', [
            'searchModel'=>[],
            'homeUrl'=>$homeUrl,
            'dataProvider' => $arrayDataProvider,
            'typeId' => $getTypeId,
            'getPaymentId' => $getPaymentId,
            'expenseCategoryId'=>$getExpensecategoryId,
            'startDate'=>$getStartDate,
            'endDate'=>$getEndDate,
            'dateRange'=> $dateRange,
            'domainUrl'=>$domainUrl,
            'type'=>$type,
            'allExpenseCategoryList'=>$allExpenseCategoryList,
            'paymentMode'=>$paymentMode,
            'transactionType'=>$transactionType,
            // 'bankAccount'=>$bankAccount,
            // 'createdDate' => Helper::getCompanyInfo()['incorporation_date'],
            'cashBalance' => Helper::getCurrentCashBalance(),
            'pettycashBalance' => Helper::getCurrentPettycashBalance(),
        
        ]);
    }

    public function actionExport($typeId = null, $sDate = null, $eDate = null)
{
    date_default_timezone_set('Asia/Kolkata');
    $getStartDate = date('Y-m-d', strtotime($sDate));
    $getStartDateWithTime = $getStartDate . ' 00:00:00';
    $getEndDate = date('Y-m-d', strtotime($eDate));
    $getEndDateWithTime = $getEndDate . ' 23:59:59';
    $startDate = $getStartDateWithTime;
    $endDate = $getEndDateWithTime;
    $startDateDisp = Yii::$app->formatter->asDate($startDate, 'php:M d,Y');
    $endDateDisp = Yii::$app->formatter->asDate($endDate, 'php:M d,Y');
    $dateRange = $startDateDisp . " - " . $endDateDisp;

    $typeArr = Yii::$app->params['type'];
    $transactionType = Yii::$app->params['transactionType'];
    $type = !empty($typeId) ? $typeArr[$typeId] : 'All';

    $projectData = $this->getAllStatusData($typeId, $sDate, $eDate);
    $resultData = json_decode($projectData, true);

    $dataList = [];
    if ($typeId == 1) {
        $dataList[] = ['', 'Transaction Report List', '', ''];
        $dataList[] = ['Date Range : ', $dateRange, 'Transaction Type : ', $type];
        $dataList[] = [''];
        $dataList[] = ['Transaction Type', 'Credit Amount'];

        foreach ($resultData as $data) {
            $dataList[] = [$transactionType[$data['TransactionType']], $data['CreditAmount']];
        }
    } elseif ($typeId == 2) {
        $dataList[] = ['', 'Pettycash Transaction Report List', '', ''];
        $dataList[] = ['Date Range : ', $dateRange, 'Transaction Type : ', $type];
        $dataList[] = [''];
        $dataList[] = ['Transaction Type', 'Debit Amount'];

        foreach ($resultData as $data) {
            $dataList[] = [$transactionType[$data['TransactionType']], $data['DebitAmount']];
        }
    } else {
        $dataList[] = ['', 'Pettycash Transaction Report List', '', ''];
        $dataList[] = ['Date Range : ', $dateRange, 'Transaction Type : ', $type];
        $dataList[] = [''];
        $dataList[] = ['Transaction Type', 'Credit', 'Debit'];

        foreach ($resultData as $data) {
            $dataList[] = [$transactionType[$data['TransactionType']], $data['CreditAmount'], $data['DebitAmount']];
        }
    }

    $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();
    $sheet->setTitle('Pettycash Transaction Report');

    foreach ($dataList as $rowIndex => $row) {
        foreach ($row as $colIndex => $value) {
            $sheet->setCellValueByColumnAndRow($colIndex + 1, $rowIndex + 1, $value);
        }
    }

    $headerStyle = [
        'font' => [
            'bold' => true,
            'color' => ['rgb' => '000080'],
            'size' => 13,
            'name' => 'Calibri'
        ]
    ];
    $highlightStyle = [
        'font' => [
            'bold' => true,
            'color' => ['rgb' => 'ff2f00'],
            'size' => 12,
            'name' => 'Calibri'
        ]
    ];
    $valueStyle = [
        'font' => [
            'bold' => true,
            'color' => ['rgb' => '3d85c6'],
            'size' => 12,
            'name' => 'Calibri'
        ]
    ];

    $sheet->getStyle('A1:Z1')->applyFromArray($headerStyle);
    $sheet->getStyle('A2')->applyFromArray($highlightStyle);
    $sheet->getStyle('C2')->applyFromArray($highlightStyle);
    $sheet->getStyle('A3')->applyFromArray($highlightStyle);
    $sheet->getStyle('C3')->applyFromArray($highlightStyle);
    $sheet->getStyle('B2')->applyFromArray($valueStyle);
    $sheet->getStyle('D2')->applyFromArray($valueStyle);
    $sheet->getStyle('B3')->applyFromArray($valueStyle);
    $sheet->getStyle('D3')->applyFromArray($valueStyle);
    $sheet->getStyle('A4:Z4')->applyFromArray($headerStyle);

    $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xls($spreadsheet);
    $filename = 'Pettycash_Transaction_Report.xls';

    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header("Content-Disposition: attachment;filename=\"$filename\"");
    header('Cache-Control: max-age=0');

    $writer->save('php://output');
    exit;
}
    public function getAllStatusData($typeId = null,$sDate = null, $eDate = null)
    {
        $total = 0;
        $getStartDate = date('Y-m-d', strtotime($sDate));
        $getStartDateWithTime = $getStartDate . ' ' . date('00:00:00');
        $getEndDate = date('Y-m-d', strtotime($eDate));
        $getEndDateWithTime = $getEndDate . ' ' . date('17:59:59');
        $startDate = $getStartDateWithTime;
        $endDate = $getEndDateWithTime;
        $transactionInfo = Transaction::find()
        ->where(['OR',['type'=>1],['type'=>2]])
        ->andwhere(['payment_mode'=>5])
        ->andwhere(['between', 'transaction_date', $startDate, $endDate])
            ->orderBy(['transaction_date' => SORT_DESC])->asArray()->all();
// pr($transactionInfo);
        $transactionType = Yii::$app->params['type'];
    
        if (!empty($typeId)) {
            $transactionInfo = Transaction::find()->where(['between', 'transaction_date', $startDate, $endDate])->andWhere(['type' => $typeId])->orderBy(['transaction_date' => SORT_DESC])->asArray()->all();
        }
      
        //    pr($transactionInfo);
        $transactionDataContainer = [];
            foreach ($transactionInfo as  $transactionData) {
                $creditAmount= Transaction::find()->where(['type'=>1])->andwhere(['payment_mode'=>5])->andWhere(['transaction_type'=>$transactionData['transaction_type']])->andwhere(['between', 'transaction_date', $startDate, $endDate])->sum('total_amount');           
                $debitAmount=Transaction::find()->where(['type'=>2])->andwhere(['payment_mode'=>5])->andWhere(['transaction_type'=>$transactionData['transaction_type']])->andwhere(['between', 'transaction_date', $startDate, $endDate])->sum('total_amount');
                $datacontainer['TransactionDate'] = isset($transactionData['transaction_date']) ? Yii::$app->formatter->asDate($transactionData['transaction_date'], 'php:d-m-Y'):'';
                    $datacontainer['TransactionType']=$transactionData['transaction_type'];
                    $datacontainer['PaymentId']=$transactionData['payment_mode'];
                    $datacontainer['ExpenseCategoryId']=$transactionData['expense_category_id'];
                    $datacontainer['StartDate']=$getStartDate;
                    $datacontainer['EndDate']=$getEndDate;
                    $datacontainer['CreditAmount']=$creditAmount;
                    $datacontainer['DebitAmount']=$debitAmount;
                    $datacontainer['Type']=$transactionData['type'];
                    $transactionDataContainer[]=$datacontainer;
            }
        
            $temp = array_unique(array_column($transactionDataContainer, 'TransactionType'));
            $unique_arr = array_intersect_key($transactionDataContainer, $temp);
        //  pr($unique_arr);
        return json_encode($unique_arr);
    }
   public function actionTransactionhistoryexport($transactionTypeId = null, $typeId = null, $partyId = null, $employeeId = null, $paymentId = null, $sDate = null, $eDate = null)
{
    date_default_timezone_set('Asia/Kolkata');
    $getStartDate = date('Y-m-d', strtotime($sDate));
    $getStartDateWithTime = $getStartDate . ' 00:00:00';
    $getEndDate = date('Y-m-d', strtotime($eDate));
    $getEndDateWithTime = $getEndDate . ' 23:59:59';
    $startDate = $getStartDateWithTime;
    $endDate = $getEndDateWithTime;
    $startDateDisp = Yii::$app->formatter->asDate($startDate, 'php:M d,Y');
    $endDateDisp = Yii::$app->formatter->asDate($endDate, 'php:M d,Y');
    $dateRange = $startDateDisp . " - " . $endDateDisp;

    $transactionTypeArr = Yii::$app->params['transactionType'];
    $paymentType = Yii::$app->params['paymentMode'];

    $transactionType = !empty($transactionTypeId) ? $transactionTypeArr[$transactionTypeId] : 'All';
    $paymentMode = !empty($paymentId) ? $paymentType[$paymentId] : 'All';
    $partyName = !empty($partyId) ? \app\components\Helper::getPartyName($partyId) : 'All';
    $employeeName = !empty($employeeId) ? \app\components\Helper::getEmployeeName($employeeId) : 'All';

    $transactionHistoryData = $this->getAllTransactionHistoryData($transactionTypeId, $typeId, $partyId, $employeeId, $paymentId, $sDate, $eDate);
    $resultData = json_decode($transactionHistoryData, true);

    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    if ($transactionTypeId != 2) {
        $sheet->fromArray(['', '', 'Transaction History Report List', ''], null, 'A1');
        $sheet->fromArray(['Date Range : ', $dateRange, 'Transaction Type : ', $transactionType], null, 'A2');

        if ($transactionTypeId == 9) {
            $sheet->fromArray(['Employee Name : ', $employeeName, 'Payment Mode : ', $paymentMode], null, 'A3');
            $sheet->fromArray([''], null, 'A4');
            $sheet->fromArray(['Date', 'Payment Mode', 'Employee Name', 'Description', 'Credit', 'Debit'], null, 'A5');
        } else {
            $sheet->fromArray(['Party Name : ', $partyName, 'Payment Mode : ', $paymentMode], null, 'A3');
            $sheet->fromArray([''], null, 'A4');
            $sheet->fromArray(['Date', 'Payment Mode', 'Party Name', 'Description', 'Credit', 'Debit'], null, 'A5');
        }

        $row = 6;
        foreach ($resultData as $transactionInfoData) {
            $res = $this->generateDescription($transactionInfoData);

            $formattedDate = Yii::$app->formatter->asDate($transactionInfoData['transaction_date'], 'php:d-m-Y');
            $paymentModeName = $paymentType[$transactionInfoData['payment_mode']] ?? '';
            $party = $transactionInfoData['parties']['party_name'] ?? '';
            $employee = $transactionInfoData['employees']['employee_name'] ?? '';

            if ($transactionInfoData['type'] == 1) {
                if ($transactionInfoData['transaction_type'] == 9) {
                    $sheet->fromArray([$formattedDate, $paymentModeName, $employee, $res, $transactionInfoData['total_amount'], ''], null, 'A' . $row);
                } else {
                    $sheet->fromArray([$formattedDate, $paymentModeName, $party, $res, $transactionInfoData['total_amount'], ''], null, 'A' . $row);
                }
            } elseif ($transactionInfoData['type'] == 2) {
                if ($transactionInfoData['transaction_type'] == 9) {
                    $sheet->fromArray([$formattedDate, $paymentModeName, $employee, $res, '', $transactionInfoData['total_amount']], null, 'A' . $row);
                } else {
                    $sheet->fromArray([$formattedDate, $paymentModeName, $party, $res, '', $transactionInfoData['total_amount']], null, 'A' . $row);
                }
            } else {
                $sheet->fromArray([$formattedDate, '', $employee, $res, '', ''], null, 'A' . $row);
            }
            $row++;
        }
    } else {
        $sheet->fromArray(['Pettycash Transaction History Report List', ''], null, 'A1');
        $sheet->fromArray(['Date Range : ', $dateRange], null, 'A2');
        $sheet->fromArray(['Transaction Type : ', $transactionType], null, 'A3');
        $sheet->fromArray([''], null, 'A4');
        $sheet->fromArray(['Internal Expense Category', 'Debit Amount'], null, 'A5');

        $row = 6;
        foreach ($resultData as $data) {
            $sheet->fromArray([$data['ExpenseCategory'], $data['DebitAmount']], null, 'A' . $row);
            $row++;
        }
    }

    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="Transaction History Report.xls"');
    header('Cache-Control: max-age=0');

    $writer = new Xls($spreadsheet);
    $writer->save('php://output');
    exit;
}

private function generateDescription($data)
{
    $type = $data['type'];
    $source = $data['source_type'];
    $remarks = ucfirst($data['remarks'] ?? '');
    $party = ucfirst($data['parties']['party_name'] ?? '');
    $employee = ucfirst($data['employees']['employee_name'] ?? '');

    if ($type == 1 && $source == 5) return $remarks ? "Capital Deposit - $remarks" : 'Capital Deposit';
    if ($type == 1 && $source == 6) return $remarks ? "Loan Credit - {$data['loan']['loan_number']} - $party - $remarks" : "Loan Credit - {$data['loan']['loan_number']} - $party";
    if ($type == 1 && $source == 7) return $party ? ($remarks ? "Other Income - $party - $remarks" : "Other Income - $party") : ($remarks ? "Other Income - $remarks" : 'Other Income');
    if ($type == 2 && $source == 8) return $remarks ? "Loan Repayment - $party - $remarks" : "Loan Repayment - $party";
    if ($type == 2 && $source == 9) return $party ? ($remarks ? "Other Expense - $party - $remarks" : "Other Expense - $party") : ($remarks ? "Other Expense - $remarks" : 'Other Expense');
    if ($type == 2 && $source == 13) return $employee ? ($remarks ? "Salary advance given to $employee - $remarks" : "Salary advance given to $employee") : '';
    if ($type == 1 && $source == 3) return 'Cash in Hand Transfered to Bank';
    if ($type == 1 && $source == 4) return 'Cash in Hand Transfered to Pettycash';
    if ($type == 2 && $source == 10) return 'Cash in Hand Transfered to Bank';
    if ($type == 2 && $source == 11) return 'Cash in Hand Transfered to Pettycash';

    return '';
}

    public function getAllTransactionHistoryData($transactionTypeId = null, $typeId=null,$partyId=null,$employeeId=null,$paymentId = null, $sDate = null, $eDate = null)
    {
        $total = 0;
        $getStartDate = date('Y-m-d', strtotime($sDate));
        $getStartDateWithTime = $getStartDate . ' ' . date('00:00:00');
        $getEndDate = date('Y-m-d', strtotime($eDate));
        $getEndDateWithTime = $getEndDate . ' ' . date('17:59:59');
        $startDate = $getStartDateWithTime;
        $endDate = $getEndDateWithTime;
        $schoolCode = Helper::getSchoolCode();
        $transactionInfo = Transaction::find()
        ->joinwith('expensetype')->joinwith('loan')->joinwith('parties')->joinwith('employees')->where([$schoolCode.'transaction.payment_mode'=>5])
        ->andwhere(['between', $schoolCode.'transaction.transaction_date', $startDate, $endDate]);
      //pr($transactionInfo);
        $transactionType = Yii::$app->params['type'];
    
        if (!empty($transactionTypeId)) {
            $transactionInfo = $transactionInfo->andwhere(['between', $schoolCode.'transaction.transaction_date', $startDate, $endDate])->andWhere([$schoolCode.'transaction.transaction_type' => $transactionTypeId]);
        }
        if (!empty($typeId)) {
            $transactionInfo = $transactionInfo->andwhere(['between', $schoolCode.'transaction.transaction_date', $startDate, $endDate])->andWhere([$schoolCode.'transaction.type' => $typeId]);
        }
        if (!empty($partyId)) {
            $transactionInfo = $transactionInfo->andwhere(['between', $schoolCode.'transaction.transaction_date', $startDate, $endDate])->andWhere([$schoolCode.'transaction.party_id' => $partyId]);
        }
        if (!empty($employeeId)) {
            $transactionInfo = $transactionInfo->andwhere(['between', $schoolCode.'transaction.transaction_date', $startDate, $endDate])->andWhere([$schoolCode.'transaction.employee_id' => $employeeId]);
        }
        // pr($paymentId);
        if (!empty($paymentId)) {
            $transactionInfo = $transactionInfo->andwhere(['between', $schoolCode.'transaction.transaction_date', $startDate, $endDate])->andWhere([$schoolCode.'transaction.payment_mode' => $paymentId]);
        }
      
    $transactionInfo=  $transactionInfo->orderBy([$schoolCode.'transaction.transaction_date'=>SORT_DESC])->asArray()->all();
    // pr($transactionInfo);
    $transactionType = Yii::$app->params['transactionType'];
        $paymentMode = Yii::$app->params['paymentMode'];
        $transactionDataContainer=[];
       $expenseDataContainer=[];
    foreach ($transactionInfo as $transactionQueryData) {
        if($transactionQueryData['transaction_type']==2){
            
                $expenseInfo = Transaction::find();
                $expenseInfo = $expenseInfo->where(['between', 'transaction_date', $startDate, $endDate]);
                $expenseInfo = $expenseInfo
                ->andwhere(['expense_category_id'=>$transactionQueryData['expense_category_id']])
                ->andwhere(['payment_mode'=>$paymentId])
                ->select('sum(total_amount) as totalAmount')
                ->asArray()->one();
                $totalAmount = !empty($expenseInfo['totalAmount'])?$expenseInfo['totalAmount']:0;
                $expenseData['TransactionType']=isset($transactionQueryData['transaction_type'])?$transactionType[$transactionQueryData['transaction_type']]:'';
                $expenseData['PaymentId']=isset($transactionQueryData['payment_mode'])?$transactionQueryData['payment_mode']:'';
                $expenseData['TransactionDate'] = isset($transactionQueryData['transaction_date']) ? Yii::$app->formatter->asDate($transactionQueryData['transaction_date'], 'php:d-m-Y'):'';
                $expenseData['TransactionId'] = isset($transactionQueryData['transaction_type'])? $transactionQueryData['transaction_type']:'';
                $expenseData['ExpenseCategoryId'] = isset($transactionQueryData['expense_category_id'])? $transactionQueryData['expense_category_id']:'';
                $expenseData['StartDate']=$getStartDate;
                $expenseData['EndDate']=$getEndDate;
             
                    $expenseData['ExpenseCategory'] = isset($transactionQueryData['expense_category_id'])?ucfirst($transactionQueryData['expensetype']['expense_category']):''; 
                    $expenseData['CreditAmount'] = '';
                    $expenseData['DebitAmount'] = $totalAmount;
                                        
                    $expenseDataContainer[]=$expenseData;       
// pr($expenseDataContainer);
            $temp = array_unique(array_column($expenseDataContainer, 'ExpenseCategory'));
    $transactionDataContainer = array_intersect_key($expenseDataContainer, $temp);
        }else{
            $transactionData=$transactionQueryData;
            $transactionData['TransactionId'] = isset($transactionQueryData['transaction_type'])? $transactionQueryData['transaction_type']:'';
        $transactionDataContainer[] = $transactionData;
    }
    }
//    pr($transactionDataContainer);
     
        return json_encode($transactionDataContainer);
    }

    public function actionInternalexpenseexport($transactionTypeId = null, $paymentId = null, $expenseCategoryId = null, $sDate = null, $eDate = null)
{
    date_default_timezone_set('Asia/Kolkata');
    $getStartDate = date('Y-m-d', strtotime($sDate));
    $getStartDateWithTime = $getStartDate . ' 00:00:00';
    $getEndDate = date('Y-m-d', strtotime($eDate));
    $getEndDateWithTime = $getEndDate . ' 23:59:59';
    $startDateDisp = Yii::$app->formatter->asDate($getStartDateWithTime, 'php:M d,Y');
    $endDateDisp = Yii::$app->formatter->asDate($getEndDateWithTime, 'php:M d,Y');
    $dateRange = $startDateDisp . " - " . $endDateDisp;

    $transactionTypeList = Yii::$app->params['transactionType'];
    $paymentTypeList = Yii::$app->params['paymentMode'];
    $expenseTypeList = \app\components\Helper::getAllExpenseCategory();

    $transactionType = $transactionTypeId !== null ? $transactionTypeList[$transactionTypeId] : 'All';
    $paymentMode = $paymentId !== null ? $paymentTypeList[$paymentId] : 'All';
    $expenseCategory = $expenseCategoryId !== null ? $expenseTypeList[$expenseCategoryId] : 'All';

    $internalExpenseTransactionData = $this->getAllInternalExpenseData($transactionTypeId, $paymentId, $expenseCategoryId, $sDate, $eDate);
    $resultData = json_decode($internalExpenseTransactionData, true);

    $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();
    $sheet->setTitle('Pettycash Internal Expense');

    $sheet->fromArray([
        ['', '', 'Pettycash Internal Expense Transaction Report', ''],
        ['Date Range : ', $dateRange, 'Transaction Type : ', $transactionType],
        ['Payment Mode : ', $paymentMode, 'Expense Category : ', $expenseCategory],
        [''],
        ['Date', 'Payment Mode', 'Description', 'Debit Amount']
    ], null, 'A1');

    $row = 6;
    foreach ($resultData as $transactionInfoData) {
        $res = '';
        if ($transactionInfoData['type'] == 2 && $transactionInfoData['source_type'] == 2) {
            $category = ucfirst($transactionInfoData['expensetype']['expense_category']);
            $employee = $transactionInfoData['employee_id'] ? \app\components\Helper::getEmployeeName($transactionInfoData['employee_id']) : '';
            $remarks = $transactionInfoData['remarks'] ?? '';
            $res = $category;
            if ($employee) $res .= ' - ' . $employee;
            if ($remarks) $res .= ' - ' . ucfirst($remarks);
            $res .= ' - [Internal Expense]';
        }
        $sheet->setCellValue("A{$row}", Yii::$app->formatter->asDate($transactionInfoData['transaction_date'], 'php:d-m-Y'));
        $sheet->setCellValue("B{$row}", $paymentTypeList[$transactionInfoData['payment_mode']]);
        $sheet->setCellValue("C{$row}", $res);
        $sheet->setCellValue("D{$row}", $transactionInfoData['total_amount']);
        $row++;
    }

    // Apply styles
    $boldStyle = [
        'font' => ['bold' => true, 'name' => 'Calibri', 'size' => 12, 'color' => ['rgb' => '000080']]
    ];
    $sheet->getStyle('A1:Z1')->applyFromArray($boldStyle);
    $sheet->getStyle('A2:D2')->applyFromArray($boldStyle);
    $sheet->getStyle('A3:D3')->applyFromArray($boldStyle);
    $sheet->getStyle('A5:D5')->applyFromArray($boldStyle);

    $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xls($spreadsheet);
    $filename = 'Pettycash Internal Expense Transaction History Report.xls';

    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header("Content-Disposition: attachment; filename=\"$filename\"");
    header('Cache-Control: max-age=0');

    $writer->save('php://output');
    exit;
}


    public function getAllInternalExpenseData($transactionTypeId = null,$paymentId = null,$expenseCategoryId = null,$sDate = null, $eDate = null)
    {
        $total = 0;
        $getStartDate = date('Y-m-d', strtotime($sDate));
        $getStartDateWithTime = $getStartDate . ' ' . date('00:00:00');
        $getEndDate = date('Y-m-d', strtotime($eDate));
        $getEndDateWithTime = $getEndDate . ' ' . date('17:59:59');
        $startDate = $getStartDateWithTime;
        $endDate = $getEndDateWithTime;
        $getExpensecategoryId = $expenseCategoryId;
        $getPaymentId = $paymentId;
        $getTypeId = $transactionTypeId;
        $transactionQuery = Transaction::find()->joinwith('expensetype');
        $transactionQuery=$transactionQuery->where(['payment_mode'=>5])
        ->andwhere(['type'=>2])->andwhere(['source_type'=>2])
        ->andwhere(['between', 'transaction_date', $startDate, $endDate]);

    $transactionQueryFilter=[];
    if(!empty($getTypeId))
    {
        $transactionQuery = $transactionQuery->andwhere(['transaction_type'=> $getTypeId]);
    }
    if(!empty($getExpensecategoryId))
    {
        $transactionQuery = $transactionQuery->andwhere(['expense_category_id'=> $getExpensecategoryId]);
    }
    if(!empty($getPaymentId))
    {
        $transactionQuery = $transactionQuery->andwhere(['payment_mode'=> $getPaymentId]);
    }
$transactionQuery=  $transactionQuery->orderBy(['transaction_date'=>SORT_DESC])->asArray()->all();
$transactionDataContainer=[];
foreach ($transactionQuery as $transactionQueryData) {
$transactionDataContainer[] = $transactionQueryData;
}
    // pr($transactionDataContainer);
        return json_encode($transactionDataContainer);
    }

}
