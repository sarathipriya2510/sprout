<?php

use kartik\grid\GridView;
use yii\helpers\Html;
use yii\web\View;
use yii\helpers\Url;
use yii\bootstrap\Modal;
use app\models\Employee;
use app\models\Transaction;
use app\models\InvoiceMaster;
use app\models\Loan;
use yii\helpers\ArrayHelper;
use kartik\widgets\ActiveForm;
use kartik\builder\FormGrid;
use kartik\builder\Form;

// pr($_GET['transactionId']);
$type = Yii::$app->params['transactionType'];
$this->params['breadcrumbs'][] = ['label'=>'Transaction Activity','url'=>'transaction'];
$this->params['breadcrumbs'][] = ucfirst($type[$_GET['transactionId']]);
$startDate = date('m/d/Y', strtotime($startDate));
$endDate = date('m/d/Y', strtotime($endDate));

// pr($model);
?>

<style>
    .revenue {
        background-color: #ab4293;
    }

    thead a {
        color: white !important;

    }

    #modalPaymentinButton {
        height: 50px;
        width: 152px;
        border-radius: 10px;
        background-color: #00B300 !important;
        font-size: 15px;
        font-weight: bold;
        color: white;
        border-color: #06bb06 !important;
    }

    #modalPaymentoutButton {
        height: 50px;
        width: 152px;
        border-radius: 10px;
        background-color: #fd002c !important;
        font-size: 15px;
        font-weight: bold;
        color: white;
        border-color: #ff0038 !important;
    }
    #modalCreditButton {
        height: 50px;
        width: 152px;
        border-radius: 10px;
        background-color: #0a0499  !important;
        font-size: 15px;
        font-weight: bold;
        color: white;
        border-color: #0a0499  !important;
    }
    .widget.widget-bank {
        background: #eab718;
        border-radius: 10px;
        color: white;
    }

    .widget.widget-cash {
        background: #6c3de5;
        border-radius: 10px;
        color: white;
    }

    .widget.widget-pettycash {
        background: #f75858;
        border-radius: 10px;
        color: white;
    }

    .iconpick {
        color: red;
    }

    .date {
        text-align: right;
        font-family: cambria;
        font-size: 14px !important;
    }

    .datepick {
        height: 42px;
        padding: 6px;
        width: 100% !important;
        border-radius: 4px;
        border: 2px solid #D5D5D5;
        text-indent: 40px;
        color: red;
    }

    .ranges {
        display: none;
    }

    #color {
        color: green;
        font-size: 20px !important;
    }

    .type {
        color: rgb(241, 6, 6) !important;
        width: 100% !important;
        height: 40px !important;
        border-width: 1px !important;
        border-style: solid !important;
        border-color: rgb(213, 213, 213) !important;
        border-image: initial !important;
        font-weight: bold;
        font-size: 13px;
        margin-top:-2px;
    }

    .btn-danger {
        margin-top: 22px;
    }

    .btn {
        font-weight: bold !important;
        padding: 4px 20px !important;
        line-height: 25px !important;
    }

    .search-container {
        background: #d8d5cd;
        border-radius: 10px;
        color: white;
        margin-top: 10px;

    }
    .period{
        margin-top: 2px;
    font-size: 12px;
    color: red;
    font-weight:600;
    }

    .widget-infos {
        background-color: #042d4d;
        font-weight: bold;
        text-align: center;
    }

</style>

<div class="row">
    <div class="col-md-6 text-left add-label" style="font-size: 20px">
        <i class="fa fa-database" aria-hidden="true"></i> Transaction Activity - [<?php echo $type[$_GET['transactionId']];?>]
    </div>

</div>

<link href=" <?php echo $homeUrl . 'web/lib/css/daterangepicker.css' ?>" rel="stylesheet" type="text/css">

<div class="row">



    <div class="widget search-container">

     <?php if($_GET['transactionId']!=2){?>
        <div class="col-md-2">
    <?php
            echo FormGrid::widget([
                'formName' => 'transaction',
                'rows' => [
                    [
                        'attributes' => [

                            'type' => [
                                'type' => Form::INPUT_DROPDOWN_LIST,
                                'items' => \Yii::$app->params['type'],
                                'options' => ['prompt' => 'All', 'class' => ' from-control type'],
                                'value' => $typeId,
                                'label' => 'Type',
                                'labelOptions' => ['class' => 'form control-label', 'style' => 'color:red;'],
                            ],

                        ],

                    ],

                ]
            ]);
            ?>
                </div>
                <?php if($transactionId==9){ ?>
                <div class="col-md-3">
            <?php
            echo FormGrid::widget([
                // 'form' => $form,
                'formName' => 'transaction',
                //  'autoGenerateColumns' => true,
                'rows' => [
                    [
                        // 'columns' =>3,
                        // 'autoGenerateColumns' => true,
                        'attributes' => [

                            'employeeName' => [
                                'type' => Form::INPUT_DROPDOWN_LIST,
                                'items' => $allEmployeeList,
                                'options' => ['prompt' => 'All', 'class' => ' from-control type'],
                                'value' => $employeeId,
                                'label' => 'Employee Name',
                                'labelOptions' => ['class' => 'form control-label', 'style' => 'color:red'],
                            ],

                        ],

                    ],

                ]
            ]);
            ?>
        </div>
        <?php }else if($transactionId==5 || $transactionId==6 || $transactionId==7){ ?>
                <div class="col-md-3">
            <?php
            echo FormGrid::widget([
                // 'form' => $form,
                'formName' => 'transaction',
                //  'autoGenerateColumns' => true,
                'rows' => [
                    [
                        // 'columns' =>3,
                        // 'autoGenerateColumns' => true,
                        'attributes' => [

                            'partyName' => [
                                'type' => Form::INPUT_DROPDOWN_LIST,
                                'items' => $allPartiesList,
                                'options' => ['prompt' => 'All', 'class' => ' from-control type'],
                                'value' => $partyId,
                                'label' => 'Party Name',
                                'labelOptions' => ['class' => 'form control-label', 'style' => 'color:red'],
                            ],

                        ],

                    ],

                ]
            ]);
            ?>
        </div>
        <?php } ?>
        <div class="col-md-2">
            <?php
            echo FormGrid::widget([
                // 'form' => $form,
                'formName' => 'transaction',
                //  'autoGenerateColumns' => true,
                'rows' => [
                    [
                        // 'columns' =>3,
                        // 'autoGenerateColumns' => true,
                        'attributes' => [

                            'paymentMode' => [
                                'type' => Form::INPUT_DROPDOWN_LIST,
                                'items' => $paymentMode,
                                'options' => ['prompt' => 'All', 'class' => ' from-control type'],
                                'value' => $paymentId,
                                'label' => 'Payment Mode',
                                'labelOptions' => ['class' => 'form control-label', 'style' => 'color:red'],
                            ],

                        ],

                    ],

                ]
            ]);
            ?>
        </div>
       <?php } ?>
       <div class="col-md-3">
        <div class="period">Transaction Period
            <i class="glyphicon glyphicon-calendar fa fa-calendar iconpick" style="top: 30px;right: 97px;"></i>&nbsp;
            <input type="text" class="datepick" name="daterange" data-url="<?php echo Url::toRoute("get-transaction-history"); ?>" value="<?php echo $startDate . " - " . $endDate; ?>" style="margin-top:0px"/>

        </div>
        </div>
        <div class="col-md-2">
            <?= Html::submitButton('Search', ['class' => 'btn btn-danger btnformat searchbutton', 'id' => 'searchdate']) ?>

        </div>

       
    </div>
</div>
</div>
</div>
<div class="page-content-wrap">
    <!-- <div class="panel panel-default"> -->

    <!-- panel-body -->


    <?php
$totalCreditSum = 0;
$totalDebitSum = 0;
$totalDebitexpenseSum = 0;

if(!empty($dataProvider)){
    // pr($dataProvider);
    
    $gettotalArray=$dataProvider->allModels;
    foreach ($gettotalArray as $transaction) {
        // pr($transaction);
        if( $transaction['TransactionId'] !=2){
        if ($transaction['type'] ==1 && $transaction['total_amount'] >0) {
                        $totalCreditSum +=$transaction['total_amount'];
                    }
                    if ($transaction['type'] ==2 && $transaction['total_amount'] >0) {
                          $totalDebitSum +=$transaction['total_amount'];
                      }
                    }else{
                    //    pr($transaction); 
                       $totalDebitSum +=$transaction['DebitAmount'];
                    }
    }
}


?>

<div class="row">  <div class="col-md-6"></div><div class="col-md-2">
<div class="widget widget-infos widget-padding-sm" > Total Credit <br>₹<?php echo number_format((float)$totalCreditSum, 2, '.', '');  ?> </div>
</div>
<div class="col-md-2">
    
<div class="widget widget-infos widget-padding-sm" >  Total Debit  <br>₹<?php echo number_format((float)$totalDebitSum, 2, '.', ''); ?> </div>
</div>
</div>
    <div class="panel-body ">
        <?php
        if ($dataProvider) {
            // pr($dataProvider);
            $type = Yii::$app->params['paymentMode'];

            echo GridView::widget([
                //'id' => 'kv-grid-demo',
                'dataProvider' => $dataProvider,
                // 'filterModel' => $searchModel,
                'responsiveWrap' => false,
                'columns' => [
                    ['class' => 'kartik\grid\SerialColumn', 'mergeHeader' => false,],
                    [
                        'attribute' => 'transaction_date',
                        'header' => '<div style="width:70px;"> Date</div>',
                        'value' => function ($model, $key, $index) {
                            // pr($model);
                            if($model['TransactionId']!=2){
                            return Yii::$app->formatter->asDate($model['transaction_date'], 'php:d-m-Y');
                            }else{
                                return Yii::$app->formatter->asDate($model['TransactionDate'], 'php:d-m-Y');
                            }
                        },

                        'vAlign' => 'middle',
                        'format' => 'raw',
                        'visible' => ($_GET['transactionId'] != 2   ? true : false),
                        'noWrap' => true
                    ],
                    [
                        'attribute' => 'payment_mode',
                        'header' => '<div style="width:100px;">Payment Mode</div>',
                        'filter' =>  Yii::$app->params['paymentMode'],
                        'filterType' => GridView::FILTER_SELECT2,
                        'filterWidgetOptions' => [
                            'options' => ['prompt' => ''],
                            'pluginOptions' => [
                                'allowClear' => true,

                            ],
                        ],
                        'value' => function ($model, $key, $index) {
                            // pr($model);
                            if($model['TransactionId']!=2){
                                $paymentMode = Yii::$app->params['paymentMode'];
                            return $res = isset($model['payment_mode']) ? $paymentMode[$model['payment_mode']] : '-';
                            }else{
                                return $res='';
                            }
                        },

                        'vAlign' => 'middle',
                        'format' => 'raw',
                        'visible' => ($_GET['transactionId'] != 2   ? true : false),
                        'noWrap' => true

                    ],
                    [
                        'attribute' => 'employee_id',
                        'header' => '<div style="width:100px;">Employee Name</div>',
                        // 'filter' =>  $allPartiesList,
                        'filterType' => GridView::FILTER_SELECT2,
                        'filterWidgetOptions' => [
                            'options' => ['prompt' => ''],
                            'pluginOptions' => [
                                'allowClear' => true,

                            ],
                        ],
                        'value' => function ($model, $key, $index) {
                            // pr($model);
                            if($model['employee_id']!=''){
                            return $res = isset($model['employee_id']) ? \app\components\Helper::getEmployeeName($model['employee_id']) : '-';
                            }else{
                                return $res='';
                            }
                        },

                        'vAlign' => 'middle',
                        'format' => 'raw',
                        'visible' => ($_GET['transactionId'] == 9  ? true : false),
                        'noWrap' => true

                    ],
                    [
                        'attribute' => 'party_id',
                        'header' => '<div style="width:100px;">Party Name</div>',
                        // 'filter' =>  $allPartiesList,
                        'filterType' => GridView::FILTER_SELECT2,
                        'filterWidgetOptions' => [
                            'options' => ['prompt' => ''],
                            'pluginOptions' => [
                                'allowClear' => true,

                            ],
                        ],
                        'value' => function ($model, $key, $index) {
                            // pr($model);
                            if($model['party_id']!=''){
                            return $res = isset($model['party_id']) ? \app\components\Helper::getPartyName($model['party_id']) : '-';
                            }else{
                                return $res='';
                            }
                        },

                        'vAlign' => 'middle',
                        'format' => 'raw',
                        'visible' => ($_GET['transactionId'] == 5 || $_GET['transactionId'] ==6 || $_GET['transactionId'] ==7  ? true : false),
                        'noWrap' => true

                    ],
                    [
                        'attribute' => 'remarks',
                        'header' => '<div style="width:150px;">Description</div>',
                        'value' => function ($model, $key, $index) {
                            // pr($model);  
                            if($model['TransactionId']!=2){
                            $res = '';
                            $uploadInvoice = Yii::$app->params['domain_url'] . '/uploads/documents/documents/invoice/' . $model['document'];
                            $uploadCreditInvoice = Yii::$app->params['domain_url'] . '/uploads/documents/documents/credit_invoice/' . $model['document'];
                         
                            if ($model['type'] == 1 && $model['source_type'] == 1) {
                                $invoiceInfo = InvoiceMaster::find()->where(['id'=>$model['invoice_id']])->asArray()->one();
                                    if ($model['remarks'] != '') {
                                        $res=ucfirst($model['invoicemaster']['invoice_number']).' - '.ucfirst($model['studentmaster']['first_name']).' '.ucfirst($model['studentmaster']['last_name']).' - '.\app\components\Helper::getGradeInfo($invoiceInfo['class']).' - '.$model['remarks'];
                            }else{
                                $res=ucfirst($model['invoicemaster']['invoice_number']).' - '.ucfirst($model['studentmaster']['first_name']).' '.ucfirst($model['studentmaster']['last_name']).' - '.\app\components\Helper::getGradeInfo($invoiceInfo['class']);
                            } 
                             
                            }
                            if ($model['type'] == 1 && $model['source_type'] == 5) {
                                if ($model['remarks'] != '') {
                                $res = 'Capital Deposit'.' - '.ucfirst($model['remarks']);
                    }else{
                        $res = 'Capital Deposit';
                    }
                }
                if ($model['type'] == 1 && $model['source_type'] == 6) {
                    if ($model['remarks'] != '') {
                    $res = 'Loan Credit'.' - '.$model['loan']['loan_number'].' - '.ucfirst($model['parties']['party_name']).' - '.ucfirst($model['remarks']);
        }else{
            $res = 'Loan Credit'.' - '.$model['loan']['loan_number'].' - '.ucfirst($model['parties']['party_name']);
        }
    }
    if ($model['type'] == 1 && $model['source_type'] == 7) {
        if ($model['party_id']!='') {
        if ($model['remarks'] != '') {
        $res = 'Other Income'.' - '.ucfirst($model['parties']['party_name']).' - '.ucfirst($model['remarks']);
}else{
$res = 'Other Income'.' - '.ucfirst($model['parties']['party_name']);
}
        }else{
            if ($model['remarks'] != '') {
            $res = 'Other Income'.' - '.ucfirst($model['remarks']);
        }else{
        $res = 'Other Income';
        }
        }
}

if ($model['type'] == 1 && $model['source_type'] == 14) {
    if ($model['employees']['employee_name'] != '') {
    if ($model['remarks'] != '') {
    $res = 'Salary Advance Repayment From '.ucfirst($model['employees']['employee_name']).' - '.ucfirst($model['remarks']);
}else{
$res = 'Salary Advance Repayment From '.ucfirst($model['employees']['employee_name']);
}
    }
}

if ($model['type'] == 1 && $model['source_type'] == 16) {
    $invoiceInfo = InvoiceMaster::find()->where(['id'=>$model['invoice_id']])->asArray()->one();
        if ($model['remarks'] != '') {
            $res=ucfirst($model['invoicemaster']['invoice_number']).' - '.ucfirst($model['specialprogramstudents']['student_name']).' - '.\app\components\Helper::getSpecialProgramName($model['specialprogramstudents']['program_id']).' - '.$model['remarks'];
}else{
    $res=ucfirst($model['invoicemaster']['invoice_number']).' - '.ucfirst($model['specialprogramstudents']['student_name']).' - '.\app\components\Helper::getSpecialProgramName($model['specialprogramstudents']['program_id']);
} 
 
}
if ($model['source_type'] == 8) {
    $getType=Loan::find()->where(['id'=>$model['loan_id']])->asArray()->one();
    $loanType=$getType['loan_type'];

    if($model['document']!=''){
if ($model['remarks'] != '') {
      if($loanType ==1){
        $res = 'Loan Repayment '.' - '.ucfirst($model['parties']['party_name']).' - '.ucfirst($model['remarks']).'  - <a href="' . $uploadInvoice . '" download><i class="fa fa-download" aria-hidden="true"></i></a>';
}else{
$res = 'Loan  '.' - '.ucfirst($model['parties']['party_name']).'  - <a href="' . $uploadInvoice . '" download><i class="fa fa-download" aria-hidden="true"></i></a>';
}
      }else{
        if($loanType ==1){
            $res = 'Loan Repayment '.' - '.ucfirst($model['parties']['party_name']).' - '.'  - <a href="' . $uploadInvoice . '" download><i class="fa fa-download" aria-hidden="true"></i></a>';
    }else{
    $res = 'Loan  '.' - '.ucfirst($model['parties']['party_name']).'  - <a href="' . $uploadInvoice . '" download><i class="fa fa-download" aria-hidden="true"></i></a>';
    }
      }

    }else{
     
        if ($model['remarks'] != '') {
          
            if($loanType ==1){
                $res = 'Loan Repayment '.' - '.ucfirst($model['parties']['party_name']).' - '.ucfirst($model['remarks']);
            }else {
                $res = 'Loan '.' - '.ucfirst($model['parties']['party_name']).' - '.ucfirst($model['remarks']); 
            }
           
            }else{
                if($loanType ==1){
                    $res = 'Loan Repayment '.' - '.ucfirst($model['parties']['party_name']);
                }else{
                    $res = 'Loan '.' - '.ucfirst($model['parties']['party_name']); 
                }
            }
    }
}
if ($model['type'] == 2 && $model['source_type'] == 9) {
    if($model['document']!=''){
if ($model['remarks'] != '') {
$res = 'Other Expense'.' - '.ucfirst($model['remarks']).'  - <a href="' . $uploadInvoice . '" download><i class="fa fa-download" aria-hidden="true"></i></a>';
}else{
$res = 'Other Expense'.'  - <a href="' . $uploadInvoice . '" download><i class="fa fa-download" aria-hidden="true"></i></a>';
}
    }else{
        if ($model['remarks'] != '') {
            $res = 'Other Expense'.' - '.ucfirst($model['remarks']);
        }else{
        $res = 'Other Expense';
        }
    }
}

if ($model['type'] == 2 && $model['source_type'] == 13) {
    if($model['document']!=''){
    if ($model['employees']['employee_name'] != '') {
if ($model['remarks'] != '') {
$res = 'Salary advance given to '.ucfirst($model['employees']['employee_name']).' - '.ucfirst($model['remarks']).'  - <a href="' . $uploadInvoice . '" download><i class="fa fa-download" aria-hidden="true"></i></a>';
}else{
$res = 'Salary Advance given to '.ucfirst($model['employees']['employee_name']).'  - <a href="' . $uploadInvoice . '" download><i class="fa fa-download" aria-hidden="true"></i></a>';
}
    }
}else{
    if ($model['employees']['employee_name'] != '') {
        if ($model['remarks'] != '') {
        $res = 'Salary advance given to '.ucfirst($model['employees']['employee_name']).' - '.ucfirst($model['remarks']);
        }else{
        $res = 'Salary Advance given to '.ucfirst($model['employees']['employee_name']);
        }
            }
}
}

if ($model['type'] == 3 && $model['source_type'] == 15) {
    if($model['document']!=''){
    if ($model['employees']['employee_name'] != '') {
if ($model['remarks'] != '') {
$res = 'Advance amount Rs.'.$model['total_amount'].' detected from '.ucfirst($model['employees']['employee_name']).' salary - '.ucfirst($model['remarks']).'  - <a href="' . $uploadInvoice . '" download><i class="fa fa-download" aria-hidden="true"></i></a>';
}else{
$res = 'Advance amount Rs.'.$model['total_amount'].' detected from '.ucfirst($model['employees']['employee_name']).' salary.'.'  - <a href="' . $uploadInvoice . '" download><i class="fa fa-download" aria-hidden="true"></i></a>';
}
    }
}else{
    if ($model['employees']['employee_name'] != '') {
        if ($model['remarks'] != '') {
        $res = 'Advance amount Rs.'.$model['total_amount'].' detected from '.ucfirst($model['employees']['employee_name']).' salary - '.ucfirst($model['remarks']);
        }else{
        $res = 'Advance amount Rs.'.$model['total_amount'].' detected from '.ucfirst($model['employees']['employee_name']).' salary.';
        }
            }
}
}

if ($model['type'] == 2 && $model['source_type'] == 18) {
    if($model['document']!=''){
    if ($model['remarks'] != '') {
    $res = 'Credit Repayment'.' - '.ucfirst($model['parties']['party_name']).' - '.ucfirst($model['remarks']).'  - <a href="' . $uploadCreditInvoice . '" download><i class="fa fa-download" aria-hidden="true"></i></a>';
    }else{
    $res = 'Credit Repayment'.' - '.ucfirst($model['parties']['party_name']).'  - <a href="' . $uploadCreditInvoice . '" download><i class="fa fa-download" aria-hidden="true"></i></a>';
    }
}else{
    if ($model['remarks'] != '') {
        $res = 'Credit Repayment'.' - '.ucfirst($model['parties']['party_name']).' - '.ucfirst($model['remarks']);
        }else{
        $res = 'Credit Repayment'.' - '.ucfirst($model['parties']['party_name']);
        }
}
    }

                            if ($model['type'] == 1 && $model['source_type'] == 3) {
                                $res = 'Cash in Hand Transfered to Bank Account'.' - '.\app\components\Helper::getBankAccount($model['bank_id']);
                    }
                    if ($model['type'] == 1 && $model['source_type'] == 4) {
                                $res = 'Cash in Hand Transfered to Pettycash';
                    }
                    if ($model['type'] == 1 && $model['source_type'] == 12) {
                        $res = \app\components\Helper::getBankAccount($model['bank_id']).' - [Account Opening Balance]';
            }
                    if ($model['type'] == 2 && $model['source_type'] == 10) {
                        $res = 'Debited Amount From the Cash In Hand Balance For Bank Transfer';
            }
            if ($model['type'] == 2 && $model['source_type'] == 11) {
                $res = 'Debited Amount From the Cash In Hand Balance For Pettycash Transfer';
            }  if ($model['type'] == 2 && $model['source_type'] == 17) {
                $res = $model['remarks'];
            }
                            return $res;
                        }else{
                            return  Html::a($model['ExpenseCategory'], ['expense-history', 'transactionId' => $model['TransactionType'],'expenseCategoryId' => $model['ExpenseCategoryId'],'paymentId' => '','startDate' => $model['StartDate'],'endDate'=>$model['EndDate']], [ 'data-pjax'=>"0"]);
                        }
                        },


                        'vAlign' => 'middle',
                        'format' => 'raw',
                        'noWrap' => true
                    ],

                    [
                        'attribute' => 'total_amount',

                        'header' => '<div style="width:50px;">Credit</div>',

                        'value' => function ($model) {
                            //pr($model);
                            $res = 0;
                            $transactionId=$model['TransactionId'];
                            if($model['TransactionId']!=2){
                            if ($model['type'] == 1) {
                                $totalAmount = number_format((float)$model['total_amount'], 2, '.', '');
                                $res =  $totalAmount ? $totalAmount : '-';
                            } else {
                                $res =  '-';
                            } 
                        }else{
                            $res= number_format((float)$model['CreditAmount'], 2, '.', '');
                        }
                        return $res;
                        },

                        'vAlign' => 'middle',
                        'visible' => ($_GET['transactionId'] ==1 || $_GET['transactionId'] ==3 || $_GET['transactionId'] ==4 || $_GET['transactionId'] ==5 || $_GET['transactionId'] ==6 || $_GET['transactionId'] ==7 || $_GET['transactionId'] ==8 || $_GET['transactionId'] ==9 || $_GET['transactionId'] ==10 ? true : false),
                        'format' => 'raw',
                        'noWrap' => true
                    ],
                    [
                        'attribute' => 'total_amount',

                        'header' => '<div style="width:50px;">Debit</div>',

                        'value' => function ($model) {
                            // pr($model);
                            $res = 0;
                            if($model['TransactionId']!=2){
                            if ($model['type'] == 2) {
                                $totalAmount = number_format((float)$model['total_amount'], 2, '.', '');
                                $res =  $totalAmount ? $totalAmount : '-';
                            } else {
                                $res =  '-';
                            }

                        }else{
                            $res= number_format((float)$model['DebitAmount'], 2, '.', '');
                        }
                        return $res;
                        },
                        'vAlign' => 'middle',
                        'format' => 'raw',
                        'visible' => ($_GET['transactionId'] ==2 || $_GET['transactionId'] ==3 || $_GET['transactionId'] ==5 || $_GET['transactionId'] ==4 || $_GET['transactionId'] ==6 || $_GET['transactionId'] ==7 || $_GET['transactionId'] ==9 || $_GET['transactionId'] ==11 || $_GET['transactionId'] ==12 ? true : false),
                        'noWrap' => true
                    ],
                [
                    'attribute' => 'History',
                    'contentOptions' => ['style' => 'width:50px; text-align:center;','class'=>'skip-export'],
                    'value' => function($model,$url) { 
                        // pr($model);
                        $startDate=$model['StartDate'];
                        $endDate=$model['EndDate'];
                        $expenseCategoryId=$model['ExpenseCategoryId'];
                        $transactionId=$model['TransactionId'];
                        $paymentId=$model['PaymentId'];
                        $url='internal-expense-history?transactionId='.$transactionId.'&paymentId='.''.'&expenseCategoryId='.$expenseCategoryId.'&startDate='.$startDate.'&endDate='.$endDate;
                        return Html::a(
                            '<span class="fa fa-history" style=font-size:20px;></span>',
                            $url, 
                            [
                                'title' => 'History' 
                            ]
                        );
                
                        
                    },   
                          
                    'vAlign' => 'middle',
                    'format' => 'raw',
                     'visible' => ($_GET['transactionId'] == 2  ? true : false),
                    'noWrap' => true
                ],
            // }

                ],
                'containerOptions' => ['style' => 'overflow: auto'], // only set when $responsive = false

                'beforeHeader' => [],
                'headerRowOptions' => ['class' => 'kartik-sheet-style'],
                'filterRowOptions' => ['class' => 'kartik-sheet-style'],
                'pjax' => false,
                'toolbar' =>  [
                    [
                        'content' => '<span><a class="btn btn-dataTable downloadstyle"
                href="transactionhistoryexport?transactionTypeId=' . $_GET['transactionId'] .'&typeId='.$_GET['typeId'].'&partyId='.$_GET['partyId'].'&employeeId='.$_GET['employeeId'].'&paymentId='.$_GET['paymentId'].'&sDate=' . $startDate . '&eDate=' . $endDate . '" data-pjax="0" target="_blank"><i id="color" class="fa fa-file-excel-o" aria-hidden="true"></i>Download</a>
                </span>',

                    ],
                ],
                'export' => [
                    'fontAwesome' => true,
                    'showConfirmAlert' => false
                ],
                // parameters from the demo form
                'bordered' => true,
                'striped' => true,
                'condensed' => true,
                'responsive' => true,
                'hover' => true,
                //'showPageSummary' => true,
                'panel' => [
                    'type' => GridView::TYPE_PRIMARY,
                    'heading' => '',

                ],
                'exportConfig' => [
                    GridView::EXCEL => [
                        'filename' => 'payment Reports',

                    ],
                    GridView::PDF => [
                        'filename' => 'Transation Reports',
                        'showHeader' => true,
                        'showPageSummary' => false,
                        'showFooter' => true,
                        'showCaption' => true,


                        'config' => [
                            //'cssInline' =>'table{direction:0}' ,
                            'methods' => [
                                'SetHeader' => [
                                    ['odd' => '', 'even' => '']
                                ],
                                'SetFooter' => [
                                    ['odd' => '', 'even' => '']
                                ],
                            ],
                            //'contentBefore'=>'<div style="font-size:30px; text-align:center; text-decoration:underline;">List Of Clients</div>'
                        ],
                    ]


                ],
            ]);
        }


        ?>
        <!-- </div> -->


    </div>


</div>

<script src="<?php echo $homeUrl ?>web/lib/js/jquery.min.js" type="text/javascript"></script>
<?= $this->registerJs("
    $(function(){
$('#modalPaymentinButton').click(function() {
    $('#modal').modal('show')
    .find('#modalPaymentin')
    .load($(this).attr('value'));
   
});
});

 ", View::POS_READY); ?>
<?= $this->registerJs("
    $(function(){
$('#modalPaymentoutButton').click(function() {
    $('#modalout').modal('show')
    .find('#modalPaymentout')
    .load($(this).attr('value'));
   
});
});

 ", View::POS_READY); ?>
 <?= $this->registerJs("
    $(function(){
$('#modalCreditButton').click(function() {
    $('#modalcredit').modal('show')
    .find('#modalCreditor')
    .load($(this).attr('value'));
   
});
});

 ", View::POS_READY); ?>
<script>
    $(document).ready(function() {
        // $(function() {
        $('input[name="daterange"]').daterangepicker({
            opens: 'left'
        }, function(start, end, label) {
            console.log("A new date selection was made: " + start.format('YYYY-MM-DD') + ' to ' + end.format('YYYY-MM-DD'));
            var start = start.format('YYYY-MM-DD');
            console.log('start', start);
            var end = end.format('YYYY-MM-DD');
            console.log('end', end);


        });
        $("#searchdate").click(function(){
    var url = $('.datepick').attr('data-url');
    var transactionId= <?=$_GET['transactionId']?>;
    var typeId = $('#transaction-type').val();
    var partyId = $('#transaction-partyname').val();
    var employeeId = $('#transaction-employeename').val();
    var paymentId= $('#transaction-paymentmode').val();
    var getstartDate= $('.datepick').val();
    console.log('paymentId',paymentId);
    var splittedvalue = getstartDate.split('-');
    //alert(splittedvalue);
    var startDate= splittedvalue[0];
    var splittedDate = startDate.split('-');
    console.log('splittedDate',splittedDate);
   var newsDate = startDate.split('/').reverse().join('-');
   var start= newsDate.split(/\s+/).join('');
  
   var splittedvalue1 = start.split('-');
   console.log('newDate',newsDate);
   
   var syear= splittedvalue1[0];
   var sdate= splittedvalue1[1];
   var smonth= splittedvalue1[2];
  var startDateNew= syear+'-'+smonth+'-'+sdate;

//   alert(startDateNew);
  
    var endDate= splittedvalue[1];

    var neweDate = endDate.split('/').reverse().join('-');
    var end= neweDate.split(/\s+/).join('');
  

   var splittedvalue2 = end.split('-');
   console.log('newDate',neweDate);
   var eyear= splittedvalue2[0];
   var edate= splittedvalue2[1];
   var emonth= splittedvalue2[2];
  var endDateNew= eyear+'-'+emonth+'-'+edate;
  console.log('startDateNew',startDateNew);
  console.log('startDateNew',endDateNew);
  if(transactionId!=2){
    if(transactionId==9){
location.href = url + '?transactionId=' + transactionId + '&typeId='+typeId+'&partyId=' + '' +'&employeeId=' + employeeId + '&paymentId=' + paymentId +  '&startDate=' + startDateNew +'&endDate='+endDateNew;
    }else{
        if(transactionId==1 || transactionId==10){
        location.href = url + '?transactionId=' + transactionId + '&typeId='+typeId+'&partyId=' + '' +'&employeeId=' + '' + '&paymentId=' + paymentId +  '&startDate=' + startDateNew +'&endDate='+endDateNew;
        }else{
            location.href = url + '?transactionId=' + transactionId + '&typeId='+typeId+'&partyId=' + partyId +'&employeeId=' + '' + '&paymentId=' + paymentId +  '&startDate=' + startDateNew +'&endDate='+endDateNew;
        }
    } 
}else{
    location.href = url + '?transactionId=' + transactionId + '&typeId='+''+'&partyId=' + '' +'&employeeId=' + ''+ '&paymentId='+'' +  '&startDate=' + startDateNew +'&endDate='+endDateNew;
  }
    

  
 });

    });
</script>