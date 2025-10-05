<?php

namespace app\controllers;

use Yii;
use app\components\MenuHelper;
use app\models\Invoice;
use yii\web\NotFoundHttpException;
use app\models\Cash;
use app\models\Transaction;
use app\models\BankAccount;
use app\models\CompanyInfo;
use app\models\AcademicYear;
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

class AccountsController extends BaseController
{

    public function actionTransaction()
    {
        // pr($_REQUEST);
        $companyInfo = \app\components\Helper::getCompanyInfo();
        $academicYearId = isset($_SESSION['academicYearId']) ? $_SESSION['academicYearId'] :'';
        $createdDate=isset($companyInfo['incorporation_date'])? $companyInfo['incorporation_date']:'';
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
$needPettycashTransaction = isset($companyInfo['need_pettycash_transaction']) ? $companyInfo['need_pettycash_transaction']:'';
$transactionType = \Yii::$app->params['transactionType'];
$currentAcademicYearInfo = AcademicYear::find()->orderby(['id' => SORT_DESC])->asArray()->one(); 
$type = \Yii::$app->params['type'];
            $transactionQuery = Transaction::find();
                $transactionQuery=$transactionQuery
                ->andwhere(['academic_year'=>$academicYearId])
                ->andwhere(['between', 'transaction_date', $startDate, $endDate])
                ->andwhere(['!=', 'type',3])
                ->andwhere(['!=', 'type',4]);
            $transactionQueryFilter=[];
            if(!empty($typeId))
            {
                $transactionQuery = $transactionQuery->andwhere(['type'=> $typeId]);
            }
           
        $transactionQuery=  $transactionQuery->orderBy(['transaction_date'=>SORT_DESC])->asArray()->all();
    //    pr($transactionQuery);
    $transactionDataContainer=[];
    foreach($transactionQuery as $transactionData){
        $creditAmount= Transaction::find()->where(['type'=>1])->andwhere(['academic_year'=>$academicYearId])->andWhere(['transaction_type'=>$transactionData['transaction_type']])->andwhere(['between', 'transaction_date', $startDate, $endDate])->sum('total_amount');           
        $debitAmount=Transaction::find()->where(['type'=>2])->andwhere(['academic_year'=>$academicYearId])->andWhere(['transaction_type'=>$transactionData['transaction_type']])->andwhere(['between', 'transaction_date', $startDate, $endDate])->sum('total_amount');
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
// pr($transactionDataContainer);
    $temp = array_unique(array_column($transactionDataContainer, 'TransactionType'));
    $unique_arr = array_intersect_key($transactionDataContainer, $temp);
//  pr($unique_arr);
$transactionType = \Yii::$app->params['transactionType'];
unset($transactionType[1],$transactionType[2],$transactionType[3],$transactionType[4],$transactionType[8],$transactionType[9],$transactionType[10],$transactionType[11],$transactionType[12]);
$paymentOutTransactionType = \Yii::$app->params['transactionType'];
unset($paymentOutTransactionType[1],$paymentOutTransactionType[3],$paymentOutTransactionType[4],$paymentOutTransactionType[5],$paymentOutTransactionType[8],$paymentOutTransactionType[10],$paymentOutTransactionType[11],$paymentOutTransactionType[12]);     
$arrayDataProvider = new ArrayDataProvider([
            'allModels' => $unique_arr,
            'pagination' => false,
        ]);
        // pr($arrayDataProvider);
        // $arrayDataProvider->pagination = ['PageSize'=>20];
        $homeUrl=Yii::$app->homeUrl;
        $domainUrl=Yii::$app->params['domain_url'];
        $bankAccountInfo=BankAccount::find()->asArray()->All();
        $paymentType = \Yii::$app->params['type'];
        $paymentModeList = \Yii::$app->params['paymentMode'];
        unset($paymentModeList[4],$paymentModeList[5]);
        $outPaymentModeList = \Yii::$app->params['paymentMode'];
        if($needPettycashTransaction == 1){ 
        unset($outPaymentModeList[4]);
        }else{
            unset($outPaymentModeList[5],$outPaymentModeList[4]);
        }
        $creditTransactionType = \Yii::$app->params['transactionType'];
unset($creditTransactionType[1],$creditTransactionType[2],$creditTransactionType[3],$creditTransactionType[4],$creditTransactionType[5],$creditTransactionType[8],$creditTransactionType[9],$creditTransactionType[10],$creditTransactionType[11],$creditTransactionType[12]);

        $allExpenseCategoryList = \app\components\Helper::getAllExpenseCategory();
        $allBankAccountList = \app\components\Helper::getAllBankAccount();
        $partiesList = \app\components\Helper::getAllParties();
        $employeesList = \app\components\Helper::getAllEmployees();
        // if($academicYearId == $currentAcademicYearInfo['id']){
        //     $permissionAccess = 1;
        //   }else{
        //     $permissionAccess = 0;
        //   } 
        if ($currentAcademicYearInfo !== null && $academicYearId == $currentAcademicYearInfo['id']) {
            $permissionAccess = 1;
        } else {
            $permissionAccess = 0;
        }
        return $this->render('transaction', [
            'searchModel'=>[],
            'createdDate'=>$createdDate,
            'homeUrl'=>$homeUrl,
            'academicYearId'=>$academicYearId,
            'dataProvider' => $arrayDataProvider,
            'permissionAccess'=>$permissionAccess,
            'typeId' => $typeId,
            'sDate'=>$getStartDate,
            'eDate'=>$getEndDate,
            'startDate'=>$startDate,
            'endDate'=>$endDate,
            'dateRange'=> $dateRange,
            'domainUrl'=>$domainUrl,
            'needPettycashTransaction'=>$needPettycashTransaction,
            'paymentType'=>$paymentType,
            'allExpenseCategoryList'=>$allExpenseCategoryList,
            'partiesList'=>$partiesList,
            'employeesList'=>$employeesList,
            'paymentModeList'=>$paymentModeList,
            'outPaymentModeList'=>$outPaymentModeList,
            'transactionType'=>$transactionType,
            'paymentOutTransactionType'=>$paymentOutTransactionType,
            'creditTransactionType'=>$creditTransactionType,
            'bankAccountInfo'=>$bankAccountInfo,
            'getData'=>$unique_arr,
            'allBankAccountList'=>$allBankAccountList,
            // 'createdDate' =>$inco,
            // 'bankBalance' => Helper::getCurrentBankBalance(),
            'cashBalance' => Helper::getCurrentCashBalance(),
            'pettycashBalance' => Helper::getCurrentPettycashBalance(),
        
        ]);
    }
    
    public function actionGetTransactionHistory($transactionId=null,$typeId=null,$partyId=null,$employeeId=null,$paymentId=null,$startDate=null,$endDate=null)
    {
        //    pr($_REQUEST);
            $getTransactionId = $_REQUEST['transactionId'];  
            $getPaymentId = $_REQUEST['paymentId'];    
            $getStartDate  = $_REQUEST['startDate'];                
            $getEndDate  = $_REQUEST['endDate']; 
            $getTypeId =  $_REQUEST['typeId'];
            $getPartyId =  $_REQUEST['partyId'];
            $getEmployeeId =  $_REQUEST['employeeId'];
            $academicYearId =isset($_SESSION['academicYearId']) ? $_SESSION['academicYearId'] :'';
            date_default_timezone_set('Asia/Kolkata');
        $getStartDateWithTime = $getStartDate . ' ' . date('00:00:00');
        $getEndDateWithTime = $getEndDate . ' ' . date('23:59:59');
        $startDate = $getStartDateWithTime;
        $endDate = $getEndDateWithTime;
            $startDateDisp = Yii::$app->formatter->asDate($startDate, 'php:M d,Y');
            $endDateDisp = Yii::$app->formatter->asDate($endDate, 'php:M d,Y');
            $dateRange = $startDateDisp . " - " . $endDateDisp;
// pr($endDateDisp);
$schoolCode = Helper::getSchoolCode();
$transactionType = \Yii::$app->params['transactionType'];
            $transactionQuery = Transaction::find()->joinwith('invoicemaster')->joinwith('studentmaster')->joinwith('expensetype')->joinwith('loan')->joinwith('parties')
            ->joinwith('employees')->joinwith('specialprogramstudents');
                $transactionQuery=$transactionQuery
                ->andwhere([$schoolCode.'transaction.academic_year'=>$academicYearId])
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
                ->andwhere(['academic_year'=>$academicYearId])
                ->andwhere(['expense_category_id'=>$transactionQueryData['expense_category_id']])
                ->select('sum(total_amount) as totalAmount')
                ->asArray()->one();
                $totalAmount = !empty($expenseInfo['totalAmount'])?$expenseInfo['totalAmount']:0;
                $expenseData['TransactionType']=isset($transactionQueryData['transaction_type'])?$transactionType[$transactionQueryData['transaction_type']]:'';
                $expenseData['EmployeeName']=isset($transactionQueryData['employee_id'])? \app\components\Helper::getEmployeeName($transactionQueryData['employee_id']):'';
                $expenseData['PartyName']=isset($transactionQueryData['party_id'])? \app\components\Helper::getPartyName($transactionQueryData['party_id']):'';
                $expenseData['PaymentId']=isset($transactionQueryData['payment_mode'])?$transactionQueryData['payment_mode']:'';
                $expenseData['TransactionDate'] = isset($transactionQueryData['transaction_date']) ? Yii::$app->formatter->asDate($transactionQueryData['transaction_date'], 'php:d-m-Y'):'';
                $expenseData['TransactionId'] = isset($transactionQueryData['transaction_type'])? $transactionQueryData['transaction_type']:'';
                $expenseData['ExpenseCategoryId'] = isset($transactionQueryData['expense_category_id'])? $transactionQueryData['expense_category_id']:'';
                $expenseData['StartDate']=$getStartDate;
                $expenseData['EndDate']=$getEndDate;
                $expenseData['ExpenseCategory'] = 
                isset($transactionQueryData['expense_category_id'], $transactionQueryData['expensetype']['expense_category']) 
                    ? ucfirst($transactionQueryData['expensetype']['expense_category']) 
                    : '';
            
                    // $expenseData['ExpenseCategory'] = isset($transactionQueryData['expense_category_id'])?ucfirst($transactionQueryData['expensetype']['expense_category']):''; 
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
        // $bankAccount=$bankInfo['bank_name'];
        $transactionType = \Yii::$app->params['transactionType'];
        $type = \Yii::$app->params['type'];
        $paymentMode = \Yii::$app->params['paymentMode'];
        // unset($paymentMode[4]);
        $allExpenseCategoryList = \app\components\Helper::getAllExpenseCategory();
        $allPartiesList = \app\components\Helper::getAllParties();
        $allEmployeeList = \app\components\Helper::getAllEmployees();
        return $this->render('transaction_history', [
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
            'allPartiesList'=>$allPartiesList,
            'allEmployeeList'=>$allEmployeeList,
            'paymentMode'=>$paymentMode,
            'transactionType'=>$transactionType,
            'createdDate' => Helper::getCompanyInfo()['incorporation_date'],
            // 'bankBalance' => Helper::getCurrentBankBalance(),
            'cashBalance' => Helper::getCurrentCashBalance(),
            'pettycashBalance' => Helper::getCurrentPettycashBalance(),
        
        ]);
    }

    public function actionInternalExpenseHistory($transactionId=null,$paymentId=null,$expenseCategoryId=null,$startDate=null,$endDate=null)
    {
        //    pr($_REQUEST);
            $getTypeId = $_REQUEST['transactionId']; 
            $getExpensecategoryId = $_REQUEST['expenseCategoryId'];   
            $getPaymentId = $_REQUEST['paymentId'];    
            $getStartDate  = $_REQUEST['startDate'];                
            $getEndDate  = $_REQUEST['endDate']; 
           $academicYearId = isset($_SESSION['academicYearId']) ? $_SESSION['academicYearId'] :'';
      
            date_default_timezone_set('Asia/Kolkata');
        $getStartDateWithTime = $getStartDate . ' ' . date('00:00:00');
        $getEndDateWithTime = $getEndDate . ' ' . date('23:59:59');
        $startDate = $getStartDateWithTime;
        $endDate = $getEndDateWithTime;
            $startDateDisp = Yii::$app->formatter->asDate($startDate, 'php:M d,Y');
            $endDateDisp = Yii::$app->formatter->asDate($endDate, 'php:M d,Y');
            $dateRange = $startDateDisp . " - " . $endDateDisp;

            $transactionQuery = Transaction::find()->joinwith('expensetype');
                $transactionQuery=$transactionQuery
                ->where(['type'=>2])->andwhere(['source_type'=>2])
                ->andwhere(['academic_year'=>$academicYearId])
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
       
        return $this->render('internal_expense_history', [
            'searchModel'=>[],
            'homeUrl'=>$homeUrl,
            'dataProvider' => $arrayDataProvider,
            'typeId' => $getTypeId,
            'paymentId' => $getPaymentId,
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
            // 'bankBalance' => Helper::getCurrentBankBalance(),
            'cashBalance' => Helper::getCurrentCashBalance(),
            'pettycashBalance' => Helper::getCurrentPettycashBalance(),
        
        ]);
    }

    public function actionExport($typeId = null, $sDate = null, $eDate = null)
{
    date_default_timezone_set('Asia/Kolkata');

    $startDate = date('Y-m-d 00:00:00', strtotime($sDate));
    $endDate = date('Y-m-d 23:59:59', strtotime($eDate));

    $startDateDisp = Yii::$app->formatter->asDate($startDate, 'php:M d,Y');
    $endDateDisp = Yii::$app->formatter->asDate($endDate, 'php:M d,Y');
    $dateRange = $startDateDisp . " - " . $endDateDisp;

    $type = Yii::$app->params['type'];
    $transactionType = Yii::$app->params['transactionType'];

    $typeName = !empty($typeId) ? $type[$typeId] : 'All';
    $projectData = $this->getAllStatusData($typeId, $sDate, $eDate);
    $resultData = json_decode($projectData, true);

    // Spreadsheet setup
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();
    $sheet->setTitle('Transaction Report');

    // Headers
    $sheet->setCellValue('B1', 'Transaction Report List');
    $sheet->mergeCells('B1:D1');

    $sheet->setCellValue('A2', 'Date Range :');
    $sheet->setCellValue('B2', $dateRange);
    $sheet->setCellValue('C2', 'Transaction Type :');
    $sheet->setCellValue('D2', $typeName);

    $sheet->setCellValue('A3', '');

    // Table Headers
    if ($typeId == 1) {
        $sheet->setCellValue('A4', 'Transaction Type');
        $sheet->setCellValue('B4', 'Credit Amount');
    } elseif ($typeId == 2) {
        $sheet->setCellValue('A4', 'Transaction Type');
        $sheet->setCellValue('B4', 'Debit Amount');
    } else {
        $sheet->setCellValue('A4', 'Transaction Type');
        $sheet->setCellValue('B4', 'Credit');
        $sheet->setCellValue('C4', 'Debit');
    }

    $row = 5;
    foreach ($resultData as $data) {
        $sheet->setCellValue('A' . $row, $transactionType[$data['TransactionType']] ?? '');
        if ($typeId == 1) {
            $sheet->setCellValue('B' . $row, $data['CreditAmount']);
        } elseif ($typeId == 2) {
            $sheet->setCellValue('B' . $row, $data['DebitAmount']);
        } else {
            $sheet->setCellValue('B' . $row, $data['CreditAmount']);
            $sheet->setCellValue('C' . $row, $data['DebitAmount']);
        }
        $row++;
    }

    // Style Title
//     $sheet->getStyle('B1')->getFont()->setBold(true)->setSize(13)->getColor()->setRGB('000080');
//     $sheet->getStyle('A2:D3')->getFont()->setBold(true)->setSize(12);
// $sheet->getStyle('A2')->getFont()->getColor()->setRGB('FF2F00');
// $sheet->getStyle('C2')->getFont()->getColor()->setRGB('FF2F00');
// $sheet->getStyle('A3')->getFont()->getColor()->setRGB('FF2F00');
// $sheet->getStyle('C3')->getFont()->getColor()->setRGB('FF2F00');
//     $sheet->getStyle('B2,D2,B3,D3')->getFont()->getColor()->setRGB('3D85C6');

    // Header Row
    $lastCol = ($typeId == 1 || $typeId == 2) ? 'B' : 'C';
    $sheet->getStyle("A4:{$lastCol}4")->getFont()->setBold(true)->getColor()->setRGB('000080');

    // Autosize columns
    foreach (range('A', $lastCol) as $col) {
        $sheet->getColumnDimension($col)->setAutoSize(true);
    }

    // Clean output buffer
    if (ob_get_length()) {
        ob_end_clean();
    }

    // Download headers
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment;filename="Transaction_Report.xls"');
    header('Cache-Control: max-age=0');

    $writer = new Xls($spreadsheet);
    $writer->save('php://output');
    Yii::$app->end();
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
                $creditAmount= Transaction::find()->where(['type'=>1])->andWhere(['transaction_type'=>$transactionData['transaction_type']])->andwhere(['between', 'transaction_date', $startDate, $endDate])->sum('total_amount');           
                $debitAmount=Transaction::find()->where(['type'=>2])->andWhere(['transaction_type'=>$transactionData['transaction_type']])->andwhere(['between', 'transaction_date', $startDate, $endDate])->sum('total_amount');
                $datacontainer['TransactionDate'] = isset($transactionData['transaction_date']) ? Yii::$app->formatter->asDate($transactionData['transaction_date'], 'php:d-m-Y'):'';
                    $datacontainer['TransactionType']=$transactionData['transaction_type'];
                    $datacontainer['PaymentId']=$transactionData['payment_mode'];
                    $datacontainer['ExpenseCategoryId']=$transactionData['expense_category_id'];
                    $datacontainer['StartDate']=$getStartDate;
                    $datacontainer['EndDate']=$getEndDate;
                    $datacontainer['CreditAmount']=$creditAmount;
                    $datacontainer['DebitAmount']=$debitAmount;
                    // $datacontainer['Type']=$transactionData['type'];
                    $transactionDataContainer[]=$datacontainer;
            }
        
            $temp = array_unique(array_column($transactionDataContainer, 'TransactionType'));
            $unique_arr = array_intersect_key($transactionDataContainer, $temp);
        //  pr($unique_arr);
        return json_encode($unique_arr);
    }
    public function actionTransactionhistoryexportss($transactionTypeId = null,$typeId=null,$partyId = null,$employeeId = null,$paymentId = null, $sDate = null, $eDate = null)
    {
        //    pr($transactionTypeId);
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
        // pr($partyId);
        $transactionType = Yii::$app->params['transactionType'];
        $paymentType = Yii::$app->params['paymentMode'];
        $dataList = [];
        $transactionType = !empty($transactionTypeId) ? $transactionType[$transactionTypeId] : 'All';
        $partyName = !empty($partyId) ? \app\components\Helper::getPartyName($partyId) : 'All';
        $employeeName = !empty($employeeId) ? \app\components\Helper::getEmployeeName($employeeId) : 'All';
        $paymentMode = !empty($paymentId) ? $paymentType[$paymentId] : 'All';
        $transactionHistoryData = $this->getAllTransactionHistoryData($transactionTypeId, $typeId,$partyId, $employeeId,$paymentId, $sDate, $eDate);
        // pr($transactionHistoryData);
        $resultData = json_decode($transactionHistoryData, true);
        if($transactionTypeId!=2){
        // pr($resultData);
        $dataList[0] = ['', '', 'Transaction History Report List', ''];
        $dataList[1] = ['Date Range : ', $dateRange,'Transaction Type : ', $transactionType,];
        if($transactionTypeId==9){
        $dataList[2] = ['Employee Name : ', $employeeName,'Payment Mode : ', $paymentMode];
        $dataList[3] = [''];
        $dataList[4] = [' Date', 'Payment Mode', 'Employee Name', 'Description', 'Credit', 'Debit'];
        }else{
            if($transactionTypeId==1 || $transactionTypeId==10){
                $dataList[2] = ['Payment Mode : ', $paymentMode];
        $dataList[3] = [''];
        $dataList[4] = [' Date', 'Payment Mode', 'Description', 'Credit'];
            }else{
            $dataList[2] = ['Party Name : ', $partyName,'Payment Mode : ', $paymentMode];
        $dataList[3] = [''];
        $dataList[4] = [' Date', 'Payment Mode', 'Party Name', 'Description', 'Credit', 'Debit'];
            }
        }

        foreach ($resultData as $transactionInfoData) {
            $res = '';
            if ($transactionInfoData['type'] == 1 && $transactionInfoData['source_type'] == 1) {
                if ($transactionInfoData['remarks'] != '') {
                    $res=ucfirst($transactionInfoData['invoicemaster']['invoice_number']).' - '.ucfirst($transactionInfoData['studentmaster']['first_name']).' '.ucfirst($transactionInfoData['studentmaster']['last_name']).' - '.'[Student Fees Payment]'.' - '.$transactionInfoData['remarks'];
        }else{
            $res=ucfirst($transactionInfoData['invoicemaster']['invoice_number']).' - '.ucfirst($transactionInfoData['studentmaster']['first_name']).' '.ucfirst($transactionInfoData['studentmaster']['last_name']).' - '.'[Student Fees Payment]';
        } 
         
        }
        if ($transactionInfoData['type'] == 1 && $transactionInfoData['source_type'] == 5) {
            if ($transactionInfoData['remarks'] != '') {
            $res = 'Capital Deposit'.' - '.ucfirst($transactionInfoData['parties']['party_name']).' - '.ucfirst($transactionInfoData['remarks']);
}else{
    $res = 'Capital Deposit'.' - '.ucfirst($transactionInfoData['parties']['party_name']);
}
}
if ($transactionInfoData['type'] == 1 && $transactionInfoData['source_type'] == 6) {
if ($transactionInfoData['remarks'] != '') {
$res = 'Loan Credit'.' - '.$transactionInfoData['loan']['loan_number'].' - '.ucfirst($transactionInfoData['parties']['party_name']).' - '.ucfirst($transactionInfoData['remarks']);
}else{
$res = 'Loan Credit'.' - '.$transactionInfoData['loan']['loan_number'].' - '.ucfirst($transactionInfoData['parties']['party_name']);
}
}

if ($transactionInfoData['type'] == 1 && $transactionInfoData['source_type'] == 16) {
        if ($transactionInfoData['remarks'] != '') {
            $res=ucfirst($transactionInfoData['invoicemaster']['invoice_number']).' - '.ucfirst($transactionInfoData['specialprogramstudents']['student_name']).' - '.\app\components\Helper::getSpecialProgramName($transactionInfoData['specialprogramstudents']['program_id']).' - '.$transactionInfoData['remarks'];
}else{
    $res=ucfirst($transactionInfoData['invoicemaster']['invoice_number']).' - '.ucfirst($transactionInfoData['specialprogramstudents']['student_name']).' - '.\app\components\Helper::getSpecialProgramName($transactionInfoData['specialprogramstudents']['program_id']);
} 
 
}

if ($transactionInfoData['type'] == 1 && $transactionInfoData['source_type'] == 7) {
if ($transactionInfoData['parties']['party_name'] != '') {
if ($transactionInfoData['remarks'] != '') {
$res = 'Other Income'.' - '.ucfirst($transactionInfoData['parties']['party_name']).' - '.ucfirst($transactionInfoData['remarks']);
}else{
$res = 'Other Income'.' - '.ucfirst($transactionInfoData['parties']['party_name']);
}
}else{
if ($transactionInfoData['remarks'] != '') {
$res = 'Other Income'.' - '.ucfirst($transactionInfoData['remarks']);
}else{
$res = 'Other Income';
}
}
}

if ($transactionInfoData['type'] == 1 && $transactionInfoData['source_type'] == 14) {
    if ($transactionInfoData['employees']['employee_name'] != '') {
    if ($transactionInfoData['remarks'] != '') {
    $res = 'Salary Advance Repayment From '.ucfirst($transactionInfoData['employees']['employee_name']).' - '.ucfirst($transactionInfoData['remarks']);
}else{
$res = 'Salary Advance Repayment From '.ucfirst($transactionInfoData['employees']['employee_name']);
}
    }
}

if ($transactionInfoData['type'] == 2 && $transactionInfoData['source_type'] == 8) {
if ($transactionInfoData['remarks'] != '') {
$res = 'Loan Repayment'.' - '.ucfirst($transactionInfoData['parties']['party_name']).' - '.ucfirst($transactionInfoData['remarks']);
}else{
$res = 'Loan Repayment'.' - '.ucfirst($transactionInfoData['parties']['party_name']);
}
}
if ($transactionInfoData['type'] == 2 && $transactionInfoData['source_type'] == 9) {
if ($transactionInfoData['remarks'] != '') {
$res = 'Other Expense'.' - '.ucfirst($transactionInfoData['remarks']);
}else{
$res = 'Other Expense';
}
}

if ($transactionInfoData['type'] == 2 && $transactionInfoData['source_type'] == 13) {
    if ($transactionInfoData['employees']['employee_name'] != '') {
if ($transactionInfoData['remarks'] != '') {
$res = 'Salary advance given to '.ucfirst($transactionInfoData['employees']['employee_name']).' - '.ucfirst($transactionInfoData['remarks']);
}else{
$res = 'Salary Advance given to '.ucfirst($transactionInfoData['employees']['employee_name']);
}
    }
}

if ($transactionInfoData['type'] == 3 && $transactionInfoData['source_type'] == 15) {
    if ($transactionInfoData['employees']['employee_name'] != '') {
if ($transactionInfoData['remarks'] != '') {
$res = 'Advance amount Rs.'.$transactionInfoData['total_amount'].' detected from '.ucfirst($transactionInfoData['employees']['employee_name']).' salary - '.ucfirst($transactionInfoData['remarks']);
}else{
$res = 'Advance amount Rs.'.$transactionInfoData['total_amount'].' detected from '.ucfirst($transactionInfoData['employees']['employee_name']).' salary.';
}
    }
}

        if ($transactionInfoData['type'] == 1 && $transactionInfoData['source_type'] == 3) {
            $res = 'Cash in Hand Transfered to Bank Account'.' - '.\app\components\Helper::getBankAccount($transactionInfoData['bank_id']);
}
if ($transactionInfoData['type'] == 1 && $transactionInfoData['source_type'] == 4) {
            $res = 'Cash in Hand Transfered to Pettycash';
}

if ($transactionInfoData['type'] == 1 && $transactionInfoData['source_type'] == 12) {
    $res = \app\components\Helper::getBankAccount($transactionInfoData['bank_id']).' - [Account Opening Balance]';
}

if ($transactionInfoData['type'] == 2 && $transactionInfoData['source_type'] == 10) {
    $res = 'Debited Amount From the Cash In Hand Balance For Bank Transfer';
}
if ($transactionInfoData['type'] == 2 && $transactionInfoData['source_type'] == 11) {
    $res = 'Debited Amount From the Cash In Hand Balance For Pettycash Transfer';
}
                        
                                    // pr($res);
                                    if($transactionInfoData['type']==1){
                                        if($transactionInfoData['transaction_type']==9){
            $dataList[] = [Yii::$app->formatter->asDate($transactionInfoData['transaction_date'], 'php:d-m-Y'),$paymentType[$transactionInfoData['payment_mode']],ucfirst($transactionInfoData['employees']['employee_name']),$res,$transactionInfoData['total_amount'],''];
                                        }else{
                                            if($transactionInfoData['transaction_type']==1 || $transactionInfoData['transaction_type']==10){
                                                $dataList[] = [Yii::$app->formatter->asDate($transactionInfoData['transaction_date'], 'php:d-m-Y'),$paymentType[$transactionInfoData['payment_mode']],$res,$transactionInfoData['total_amount']];
                                            }else{
                                                $dataList[] = [Yii::$app->formatter->asDate($transactionInfoData['transaction_date'], 'php:d-m-Y'),$paymentType[$transactionInfoData['payment_mode']],ucfirst($transactionInfoData['parties']['party_name']),$res,$transactionInfoData['total_amount'],''];
                                            }
                                            }
                                    }else if($transactionInfoData['type']==2){
                                        if($transactionInfoData['transaction_type']==9){
                                        $dataList[] = [Yii::$app->formatter->asDate($transactionInfoData['transaction_date'], 'php:d-m-Y'),$paymentType[$transactionInfoData['payment_mode']],ucfirst($transactionInfoData['employees']['employee_name']),$res,'',$transactionInfoData['total_amount']];
                                        }else{
                                            if($transactionInfoData['parties']!=''){
                                            $dataList[] = [Yii::$app->formatter->asDate($transactionInfoData['transaction_date'], 'php:d-m-Y'),$paymentType[$transactionInfoData['payment_mode']],ucfirst($transactionInfoData['parties']['party_name']),$res,'',$transactionInfoData['total_amount']];
                                            }else{
                                                $dataList[] = [Yii::$app->formatter->asDate($transactionInfoData['transaction_date'], 'php:d-m-Y'),$paymentType[$transactionInfoData['payment_mode']],'',$res,'',$transactionInfoData['total_amount']];         
                                            }
                                        }
                                    }else{
                                        $dataList[] = [Yii::$app->formatter->asDate($transactionInfoData['transaction_date'], 'php:d-m-Y'),'',ucfirst($transactionInfoData['employees']['employee_name']),$res,'',''];
                                    }
        
    }
    // pr($dataList);
        $file = \Yii::createObject([
            'class' => 'codemix\excelexport\ExcelFile',

            'sheets' => [
                'Transaction History List' => [
                    'data' => $dataList,
                    'styles' => [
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
                        'C2' => [
                            'font' => [
                                'bold' => true,
                                'color' => ['rgb' => 'ff2f00'],
                                'size' => 12,
                                'name' => 'Calibri'

                            ]
                        ],
                        'A3' => [
                            'font' => [
                                'bold' => true,
                                'color' => ['rgb' => 'ff2f00'],
                                'size' => 12,
                                'name' => 'Calibri'

                            ]
                        ],
                        'C3' => [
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
                                'color' => ['rgb' => '3d85c6'],
                                'size' => 12,
                                'name' => 'Calibri'

                            ]
                        ],
                        'D2' => [
                            'font' => [
                                'bold' => true,
                                'color' => ['rgb' => '3d85c6'],
                                'size' => 12,
                                'name' => 'Calibri'

                            ]
                        ],
                        'B3' => [
                            'font' => [
                                'bold' => true,
                                'color' => ['rgb' => '3d85c6'],
                                'size' => 12,
                                'name' => 'Calibri'

                            ]
                        ],
                        'D3' => [
                            'font' => [
                                'bold' => true,
                                'color' => ['rgb' => '3d85c6'],
                                'size' => 12,
                                'name' => 'Calibri'

                            ]
                        ],
                        'A5:Z5' => [
                            'font' => [
                                'bold' => true,
                                // 'color' => ['rgb' => '359AFF'],
                                'color' => ['rgb' => '000080'],
                                'size' => 12,
                                'name' => 'Calibri'

                            ]
                        ]

                    ]
                ],
            ]
        ]);
    }else{
        $dataList[0] = ['Transaction History Report List', ''];
        $dataList[1] = ['Date Range : ', $dateRange];
        $dataList[2] = ['Transaction Type : ', $transactionType];
        $dataList[3] = [''];
        $dataList[4] = ['Internal Expense Category','Debit Amount'];
        foreach ($resultData as $data) {
            // pr($data);
            $dataList[] = [$data['ExpenseCategory'],$data['DebitAmount']];
        }
        $file = \Yii::createObject([
            'class' => 'codemix\excelexport\ExcelFile',

            'sheets' => [
                'Transaction History Report' => [
                    'data' => $dataList,
                    'styles' => [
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
                        'C2' => [
                            'font' => [
                                'bold' => true,
                                'color' => ['rgb' => 'ff2f00'],
                                'size' => 12,
                                'name' => 'Calibri'

                            ]
                        ],
                        'A3' => [
                            'font' => [
                                'bold' => true,
                                'color' => ['rgb' => 'ff2f00'],
                                'size' => 12,
                                'name' => 'Calibri'

                            ]
                        ],
                        'C3' => [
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
                                'color' => ['rgb' => '3d85c6'],
                                'size' => 12,
                                'name' => 'Calibri'

                            ]
                        ],
                        'D2' => [
                            'font' => [
                                'bold' => true,
                                'color' => ['rgb' => '3d85c6'],
                                'size' => 12,
                                'name' => 'Calibri'

                            ]
                        ],
                        'B3' => [
                            'font' => [
                                'bold' => true,
                                'color' => ['rgb' => '3d85c6'],
                                'size' => 12,
                                'name' => 'Calibri'

                            ]
                        ],
                        'D3' => [
                            'font' => [
                                'bold' => true,
                                'color' => ['rgb' => '3d85c6'],
                                'size' => 12,
                                'name' => 'Calibri'

                            ]
                        ],
                        'A5:Z5' => [
                            'font' => [
                                'bold' => true,
                                // 'color' => ['rgb' => '359AFF'],
                                'color' => ['rgb' => '000080'],
                                'size' => 12,
                                'name' => 'Calibri'

                            ]
                        ]

                    ]
                ],
            ]
        ]);
    }
        if ($file->send('Transaction History Report.xlsx')) {
            return $this->redirect('status');
        }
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

    $transactionType = Yii::$app->params['transactionType'];
    $paymentType = Yii::$app->params['paymentMode'];
    $dataList = [];
    $transactionTypeName = !empty($transactionTypeId) ? $transactionType[$transactionTypeId] : 'All';
    $partyName = !empty($partyId) ? \app\components\Helper::getPartyName($partyId) : 'All';
    $employeeName = !empty($employeeId) ? \app\components\Helper::getEmployeeName($employeeId) : 'All';
    $paymentMode = !empty($paymentId) ? $paymentType[$paymentId] : 'All';
    $transactionHistoryData = $this->getAllTransactionHistoryData($transactionTypeId, $typeId, $partyId, $employeeId, $paymentId, $sDate, $eDate);
    $resultData = json_decode($transactionHistoryData, true);

    if ($transactionTypeId != 2) {
        $dataList[0] = ['', '', 'Transaction History Report List', ''];
        $dataList[1] = ['Date Range : ', $dateRange, 'Transaction Type : ', $transactionTypeName];

        if ($transactionTypeId == 9) {
            $dataList[2] = ['Employee Name : ', $employeeName, 'Payment Mode : ', $paymentMode];
            $dataList[3] = [''];
            $dataList[4] = ['Date', 'Payment Mode', 'Employee Name', 'Description', 'Credit', 'Debit'];
        } elseif ($transactionTypeId == 1 || $transactionTypeId == 10) {
            $dataList[2] = ['Payment Mode : ', $paymentMode];
            $dataList[3] = [''];
            $dataList[4] = ['Date', 'Payment Mode', 'Description', 'Credit'];
        } else {
            $dataList[2] = ['Party Name : ', $partyName, 'Payment Mode : ', $paymentMode];
            $dataList[3] = [''];
            $dataList[4] = ['Date', 'Payment Mode', 'Party Name', 'Description', 'Credit', 'Debit'];
        }

        foreach ($resultData as $transactionInfoData) {

            $res = '';
            if ($transactionInfoData['type'] == 1 && $transactionInfoData['source_type'] == 1) {
                if ($transactionInfoData['remarks'] != '') {
                    $res=ucfirst($transactionInfoData['invoicemaster']['invoice_number']).' - '.ucfirst($transactionInfoData['studentmaster']['first_name']).' '.ucfirst($transactionInfoData['studentmaster']['last_name']).' - '.'[Student Fees Payment]'.' - '.$transactionInfoData['remarks'];
        }else{
            $res=ucfirst($transactionInfoData['invoicemaster']['invoice_number']).' - '.ucfirst($transactionInfoData['studentmaster']['first_name']).' '.ucfirst($transactionInfoData['studentmaster']['last_name']).' - '.'[Student Fees Payment]';
        } 
         
        }
        if ($transactionInfoData['type'] == 1 && $transactionInfoData['source_type'] == 5) {
            if ($transactionInfoData['remarks'] != '') {
            $res = 'Capital Deposit'.' - '.ucfirst($transactionInfoData['parties']['party_name']).' - '.ucfirst($transactionInfoData['remarks']);
}else{
    $res = 'Capital Deposit'.' - '.ucfirst($transactionInfoData['parties']['party_name']);
}
}
if ($transactionInfoData['type'] == 1 && $transactionInfoData['source_type'] == 6) {
if ($transactionInfoData['remarks'] != '') {
$res = 'Loan Credit'.' - '.$transactionInfoData['loan']['loan_number'].' - '.ucfirst($transactionInfoData['parties']['party_name']).' - '.ucfirst($transactionInfoData['remarks']);
}else{
$res = 'Loan Credit'.' - '.$transactionInfoData['loan']['loan_number'].' - '.ucfirst($transactionInfoData['parties']['party_name']);
}
}

if ($transactionInfoData['type'] == 1 && $transactionInfoData['source_type'] == 16) {
        if ($transactionInfoData['remarks'] != '') {
            $res=ucfirst($transactionInfoData['invoicemaster']['invoice_number']).' - '.ucfirst($transactionInfoData['specialprogramstudents']['student_name']).' - '.\app\components\Helper::getSpecialProgramName($transactionInfoData['specialprogramstudents']['program_id']).' - '.$transactionInfoData['remarks'];
}else{
    $res=ucfirst($transactionInfoData['invoicemaster']['invoice_number']).' - '.ucfirst($transactionInfoData['specialprogramstudents']['student_name']).' - '.\app\components\Helper::getSpecialProgramName($transactionInfoData['specialprogramstudents']['program_id']);
} 
 
}

if ($transactionInfoData['type'] == 1 && $transactionInfoData['source_type'] == 7) {
if ($transactionInfoData['parties']['party_name'] != '') {
if ($transactionInfoData['remarks'] != '') {
$res = 'Other Income'.' - '.ucfirst($transactionInfoData['parties']['party_name']).' - '.ucfirst($transactionInfoData['remarks']);
}else{
$res = 'Other Income'.' - '.ucfirst($transactionInfoData['parties']['party_name']);
}
}else{
if ($transactionInfoData['remarks'] != '') {
$res = 'Other Income'.' - '.ucfirst($transactionInfoData['remarks']);
}else{
$res = 'Other Income';
}
}
}

if ($transactionInfoData['type'] == 1 && $transactionInfoData['source_type'] == 14) {
    if ($transactionInfoData['employees']['employee_name'] != '') {
    if ($transactionInfoData['remarks'] != '') {
    $res = 'Salary Advance Repayment From '.ucfirst($transactionInfoData['employees']['employee_name']).' - '.ucfirst($transactionInfoData['remarks']);
}else{
$res = 'Salary Advance Repayment From '.ucfirst($transactionInfoData['employees']['employee_name']);
}
    }
}

if ($transactionInfoData['type'] == 2 && $transactionInfoData['source_type'] == 8) {
if ($transactionInfoData['remarks'] != '') {
$res = 'Loan Repayment'.' - '.ucfirst($transactionInfoData['parties']['party_name']).' - '.ucfirst($transactionInfoData['remarks']);
}else{
$res = 'Loan Repayment'.' - '.ucfirst($transactionInfoData['parties']['party_name']);
}
}
if ($transactionInfoData['type'] == 2 && $transactionInfoData['source_type'] == 9) {
if ($transactionInfoData['remarks'] != '') {
$res = 'Other Expense'.' - '.ucfirst($transactionInfoData['remarks']);
}else{
$res = 'Other Expense';
}
}

if ($transactionInfoData['type'] == 2 && $transactionInfoData['source_type'] == 13) {
    if ($transactionInfoData['employees']['employee_name'] != '') {
if ($transactionInfoData['remarks'] != '') {
$res = 'Salary advance given to '.ucfirst($transactionInfoData['employees']['employee_name']).' - '.ucfirst($transactionInfoData['remarks']);
}else{
$res = 'Salary Advance given to '.ucfirst($transactionInfoData['employees']['employee_name']);
}
    }
}

if ($transactionInfoData['type'] == 3 && $transactionInfoData['source_type'] == 15) {
    if ($transactionInfoData['employees']['employee_name'] != '') {
if ($transactionInfoData['remarks'] != '') {
$res = 'Advance amount Rs.'.$transactionInfoData['total_amount'].' detected from '.ucfirst($transactionInfoData['employees']['employee_name']).' salary - '.ucfirst($transactionInfoData['remarks']);
}else{
$res = 'Advance amount Rs.'.$transactionInfoData['total_amount'].' detected from '.ucfirst($transactionInfoData['employees']['employee_name']).' salary.';
}
    }
}

        if ($transactionInfoData['type'] == 1 && $transactionInfoData['source_type'] == 3) {
            $res = 'Cash in Hand Transfered to Bank Account'.' - '.\app\components\Helper::getBankAccount($transactionInfoData['bank_id']);
}
if ($transactionInfoData['type'] == 1 && $transactionInfoData['source_type'] == 4) {
            $res = 'Cash in Hand Transfered to Pettycash';
}

if ($transactionInfoData['type'] == 1 && $transactionInfoData['source_type'] == 12) {
    $res = \app\components\Helper::getBankAccount($transactionInfoData['bank_id']).' - [Account Opening Balance]';
}

if ($transactionInfoData['type'] == 2 && $transactionInfoData['source_type'] == 10) {
    $res = 'Debited Amount From the Cash In Hand Balance For Bank Transfer';
}
if ($transactionInfoData['type'] == 2 && $transactionInfoData['source_type'] == 11) {
    $res = 'Debited Amount From the Cash In Hand Balance For Pettycash Transfer';
}
                        
                                    // pr($res);
                                    if($transactionInfoData['type']==1){
                                        if($transactionInfoData['transaction_type']==9){
            $dataList[] = [Yii::$app->formatter->asDate($transactionInfoData['transaction_date'], 'php:d-m-Y'),$paymentType[$transactionInfoData['payment_mode']],ucfirst($transactionInfoData['employees']['employee_name']),$res,$transactionInfoData['total_amount'],''];
                                        }else{
                                            if($transactionInfoData['transaction_type']==1 || $transactionInfoData['transaction_type']==10){
                                                $dataList[] = [Yii::$app->formatter->asDate($transactionInfoData['transaction_date'], 'php:d-m-Y'),$paymentType[$transactionInfoData['payment_mode']],$res,$transactionInfoData['total_amount']];
                                            }else{
                                                $dataList[] = [Yii::$app->formatter->asDate($transactionInfoData['transaction_date'], 'php:d-m-Y'),$paymentType[$transactionInfoData['payment_mode']],ucfirst($transactionInfoData['parties']['party_name']),$res,$transactionInfoData['total_amount'],''];
                                            }
                                            }
                                    }else if($transactionInfoData['type']==2){
                                        if($transactionInfoData['transaction_type']==9){
                                        $dataList[] = [Yii::$app->formatter->asDate($transactionInfoData['transaction_date'], 'php:d-m-Y'),$paymentType[$transactionInfoData['payment_mode']],ucfirst($transactionInfoData['employees']['employee_name']),$res,'',$transactionInfoData['total_amount']];
                                        }else{
                                            if($transactionInfoData['parties']!=''){
                                            $dataList[] = [Yii::$app->formatter->asDate($transactionInfoData['transaction_date'], 'php:d-m-Y'),$paymentType[$transactionInfoData['payment_mode']],ucfirst($transactionInfoData['parties']['party_name']),$res,'',$transactionInfoData['total_amount']];
                                            }else{
                                                $dataList[] = [Yii::$app->formatter->asDate($transactionInfoData['transaction_date'], 'php:d-m-Y'),$paymentType[$transactionInfoData['payment_mode']],'',$res,'',$transactionInfoData['total_amount']];         
                                            }
                                        }
                                    }else{
                                        $dataList[] = [Yii::$app->formatter->asDate($transactionInfoData['transaction_date'], 'php:d-m-Y'),'',ucfirst($transactionInfoData['employees']['employee_name']),$res,'',''];
                                    }

           
        }
    } else {
        $dataList[0] = ['Transaction History Report List', ''];
        $dataList[1] = ['Date Range : ', $dateRange];
        $dataList[2] = ['Transaction Type : ', $transactionTypeName];
        $dataList[3] = [''];
        $dataList[4] = ['Internal Expense Category', 'Debit Amount'];

        foreach ($resultData as $data) {
            $dataList[] = [$data['ExpenseCategory'], $data['DebitAmount']];
        }
    }

    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();
    $sheet->setTitle('Transaction History Report');

    $rowNum = 1;
    foreach ($dataList as $rowData) {
        $col = 'A';
        foreach ($rowData as $cellValue) {
            $sheet->setCellValue($col . $rowNum, $cellValue);
            $col++;
        }
        $rowNum++;
    }

    $highestColumn = $sheet->getHighestColumn();
    $sheet->getStyle('A1:' . $highestColumn . '1')->getFont()->setBold(true)->setSize(13)->getColor()->setRGB('000080');
    $sheet->getStyle('A2:D3')->getFont()->setBold(true)->setSize(12)->getColor()->setRGB('ff2f00');
    $sheet->getStyle('B2:D3')->getFont()->getColor()->setRGB('3d85c6');
    $sheet->getStyle('A5:' . $highestColumn . '5')->getFont()->setBold(true)->setSize(12)->getColor()->setRGB('000080');

    foreach (range('A', $highestColumn) as $col) {
        $sheet->getColumnDimension($col)->setAutoSize(true);
    }

    $filename = 'Transaction_History_Report.xls';
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header("Content-Disposition: attachment; filename=\"$filename\"");
    header('Cache-Control: max-age=0');

    $writer = new Xls($spreadsheet);
    $writer->save('php://output');
    exit;
}


    public function getAllTransactionHistoryData($transactionTypeId = null, $typeId=null,$partyId=null,$employeeId=null,$paymentId = null, $sDate = null, $eDate = null)
    {
        $total = 0;
        $schoolCode = Helper::getSchoolCode();
        $getStartDate = date('Y-m-d', strtotime($sDate));
        $getStartDateWithTime = $getStartDate . ' ' . date('00:00:00');
        $getEndDate = date('Y-m-d', strtotime($eDate));
        $getEndDateWithTime = $getEndDate . ' ' . date('17:59:59');
        $startDate = $getStartDateWithTime;
        $endDate = $getEndDateWithTime;
        $transactionInfo = Transaction::find()
        ->joinwith('expensetype')->joinwith('studentmaster')->joinwith('invoicemaster')->joinwith('loan')->joinwith('parties')
        ->joinwith('employees') ->joinwith('specialprogramstudents')
        ->where(['between', $schoolCode.'transaction.transaction_date', $startDate, $endDate]);
// pr($partyId);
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
     
        return json_encode($transactionDataContainer);
    }

    public function actionInternalexpenseexport($transactionTypeId = null, $paymentId = null, $expenseCategoryId = null, $sDate = null, $eDate = null)
{
    date_default_timezone_set('Asia/Kolkata');
    $startDate = date('Y-m-d 00:00:00', strtotime($sDate));
    $endDate = date('Y-m-d 23:59:59', strtotime($eDate));
    $startDateDisp = Yii::$app->formatter->asDate($startDate, 'php:M d,Y');
    $endDateDisp = Yii::$app->formatter->asDate($endDate, 'php:M d,Y');
    $dateRange = "$startDateDisp - $endDateDisp";

    $transactionTypeList = Yii::$app->params['transactionType'];
    $paymentTypeList = Yii::$app->params['paymentMode'];
    $expenseTypeList = \app\components\Helper::getAllExpenseCategory();

    $transactionType = $transactionTypeList[$transactionTypeId] ?? 'All';
    $paymentMode = $paymentTypeList[$paymentId] ?? 'All';
    $expenseCategory = $expenseTypeList[$expenseCategoryId] ?? 'All';

    $data = $this->getAllInternalExpenseData($transactionTypeId, $paymentId, $expenseCategoryId, $sDate, $eDate);
    $resultData = json_decode($data, true);

    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();
    $sheet->setTitle('Internal Expense List');

    $sheet->fromArray([
        ['', '', 'Internal Expense Transaction Report List', ''],
        ['Date Range : ', $dateRange, 'Transaction Type : ', $transactionType],
        ['Payment Mode : ', $paymentMode, 'Expense Category : ', $expenseCategory],
        [''],
        ['Date', 'Payment Mode', 'Description', 'Debit Amount']
    ], null, 'A1');

    $row = 6;
    foreach ($resultData as $transaction) {
        $desc = '';
        if ($transaction['type'] == 2 && $transaction['source_type'] == 2) {
            $category = ucfirst($transaction['expensetype']['expense_category']);
            $remarks = ucfirst($transaction['remarks'] ?? '');
            $employee = $transaction['employee_id'] ? \app\components\Helper::getEmployeeName($transaction['employee_id']) : '';
            $desc = $category;
            if ($employee) $desc .= " - $employee";
            if ($remarks) $desc .= " - $remarks";
            $desc .= ' - [Internal Expense]';
        }
        $sheet->fromArray([
            Yii::$app->formatter->asDate($transaction['transaction_date'], 'php:d-m-Y'),
            $paymentTypeList[$transaction['payment_mode']] ?? '',
            $desc,
            $transaction['total_amount']
        ], null, "A$row");
        $row++;
    }

    $sheet->getStyle('A1:Z1')->getFont()->setBold(true)->setSize(13)->getColor()->setRGB('000080');
    $sheet->getStyle('A2:A3')->getFont()->setBold(true)->setSize(12)->getColor()->setRGB('ff2f00');
    $sheet->getStyle('C2:C3')->getFont()->setBold(true)->setSize(12)->getColor()->setRGB('ff2f00');
    $sheet->getStyle('B2:B3')->getFont()->setBold(true)->setSize(12)->getColor()->setRGB('3d85c6');
    $sheet->getStyle('D2:D3')->getFont()->setBold(true)->setSize(12)->getColor()->setRGB('3d85c6');
    $sheet->getStyle('A5:Z5')->getFont()->setBold(true)->setSize(12)->getColor()->setRGB('000080');

    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="Internal Expense Transaction History Report.xls"');
    header('Cache-Control: max-age=0');

    $writer = new Xls($spreadsheet);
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
        $transactionQuery=$transactionQuery
        ->where(['type'=>2])->andwhere(['source_type'=>2])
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
