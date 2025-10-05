<?php

use kartik\grid\GridView;
use yii\helpers\Html;
use yii\web\View;
use yii\helpers\Url;
use yii\bootstrap\Modal;
use app\models\Employee;
use app\models\Transaction;
use app\models\Loan;
use yii\helpers\ArrayHelper;
use kartik\widgets\ActiveForm;
use kartik\builder\FormGrid;
use kartik\builder\Form;
use app\models\Booking;
use app\models\Companies;
use app\models\PurchaseOrderVehicleMaster;
use app\models\PurchaseOrderVehiclePayment;
use app\models\PurchaseOrderSparePartsMaster;
use app\models\Supplier;
use app\models\Creditors;
use app\models\EnquiryMaster;

// pr($_GET['expenseCategoryId']);
$type = Yii::$app->params['transactionType'];
$allExpenseCategoryList = \app\components\Helper::getAllExpenseCategory();
$this->params['breadcrumbs'][] = ['label'=>'Pettycash Transaction Activity','url'=>'index'];
$this->params['breadcrumbs'][] = ['label'=>$type[$_GET['transactionId']],'url'=>'pettycash-transaction-history'.'?transactionId='.$_GET['transactionId'].'&paymentId='.$_GET['paymentId'].'&startDate='.$_GET['startDate'].'&endDate='.$_GET['endDate']];
if($_GET['expenseCategoryId']!=''){
$this->params['breadcrumbs'][] = ucfirst($allExpenseCategoryList[$_GET['expenseCategoryId']]);
}else{
    $this->params['breadcrumbs'][] = 'All';
}
$startDate = date('m/d/Y', strtotime($startDate));
$endDate = date('m/d/Y', strtotime($endDate));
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
        margin-top:-1px;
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
</style>

<div class="row">
    <div class="col-md-6 text-left add-label" style="font-size: 20px">
        <i class="fa fa-database" aria-hidden="true"></i> Pettycash Internal Expense Transaction Activity - [<?php if($_GET['expenseCategoryId']!=''){
            echo $allExpenseCategoryList[$_GET['expenseCategoryId']];
            }else{
                echo 'All';
                }
                ?>]
 
    </div>

</div>

<link href=" <?php echo $homeUrl . 'web/lib/css/daterangepicker.css' ?>" rel="stylesheet" type="text/css">

<div class="row">
  
    <div class="widget search-container">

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

                            'expenseType' => [
                                'type' => Form::INPUT_DROPDOWN_LIST,
                                'items' => \app\components\Helper::getAllExpenseCategory(),
                                'options' => ['prompt' => 'All', 'class' => ' from-control type'],
                                'value' => $expenseCategoryId,
                                'label' => 'Expense Type',
                                'labelOptions' => ['class' => 'form control-label', 'style' => 'color:red'],
                            ],

                        ],

                    ],

                ]
            ]);
            ?>
        </div>
      
        <div class="col-md-3">
        <div class="period">Transaction Period
            <i class="glyphicon glyphicon-calendar fa fa-calendar iconpick" style="top: 30px;right: 97px;"></i>&nbsp;
            <input type="text" class="datepick" name="daterange" data-url="<?php echo Url::toRoute("pettycash-internal-expense-history"); ?>" value="<?php echo $startDate . " - " . $endDate; ?>" style="margin-top:0px"/>

        </div>
        </div>
        <div class="col-md-3">
            <?= Html::submitButton('Search', ['class' => 'btn btn-danger btnformat searchbutton', 'id' => 'searchdate']) ?>

        </div>
      
    </div>
</div>
</div>
</div>
<div class="page-content-wrap">
    <!-- <div class="panel panel-default"> -->

    <!-- panel-body -->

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
                        'header' => '<div style="width:50px;"> Date</div>',
                        'value' => function ($model, $key, $index) {
                            // pr($model);
                            return Yii::$app->formatter->asDate($model['transaction_date'], 'php:d-m-Y');
                        },

                        'vAlign' => 'middle',
                        'format' => 'raw',

                        'noWrap' => true
                    ],

                    [
                        'attribute' => 'payment_mode',
                        'header' => '<div style="width:50px;">Payment Mode</div>',
                        'filter' =>  Yii::$app->params['paymentMode'],
                        'filterType' => GridView::FILTER_SELECT2,
                        'filterWidgetOptions' => [
                            'options' => ['prompt' => ''],
                            'pluginOptions' => [
                                'allowClear' => true,

                            ],
                        ],
                        'value' => function ($model, $key, $index) {
                            //pr($model);
                            $paymentMode = Yii::$app->params['paymentMode'];

                            return $res = isset($paymentMode[$model['payment_mode']]) ? $paymentMode[$model['payment_mode']] : '-';
                        },

                        'vAlign' => 'middle',
                        'format' => 'raw',
                        'noWrap' => true

                    ],

                    [
                        'attribute' => 'remarks',
                        'header' => '<div style="width:600px;">Description</div>',
                        'value' => function ($model, $key, $index) {
    
                            $res = '';
                          
                            if ($model['type'] == 2 && $model['source_type'] == 2) {
                                if ($model['remarks'] != '') {
                                    if ($model['employee_id'] != '') {
                                    $res = ucfirst($model['expensetype']['expense_category']) . ' - ' .\app\components\Helper::getEmployeeName($model['employee_id']). ' - ' . ucfirst($model['remarks']).' - '.'[Internal Expense]';
                                    }else{
                                        $res = ucfirst($model['expensetype']['expense_category']) . ' - ' .ucfirst($model['remarks']).' - '.'[Internal Expense]';
                                    }
                                } else {
                                    if ($model['employee_id'] != '') {
                                    $res = ucfirst($model['expensetype']['expense_category']) . ' - '.\app\components\Helper::getEmployeeName($model['employee_id']).' - '.'[Internal Expense]';
                                    }else{
                                        $res = ucfirst($model['expensetype']['expense_category']).' - '.'[Internal Expense]';  
                                    }
                                }
                                    }
                              
                            return $res;
                          
                        },


                        'vAlign' => 'middle',
                        'format' => 'raw',
                        'width' => '450px',
                        'noWrap' => true
                    ],

                    [
                        'attribute' => 'total_amount',

                        'header' => '<div style="width:150px;">Debit Amount</div>',

                        'value' => function ($model) {
                            // pr($model);
                            $res = 0;
                            if ($model['type'] == 2) {
                                $totalAmount = number_format((float)$model['total_amount'], 2, '.', '');
                                $res =  $totalAmount ? $totalAmount : '-';
                            } else {
                                $res =  '-';
                            }

                        return $res;
                        },
                        'vAlign' => 'middle',
                        'format' => 'raw',
                        'width' => '40px',
                        'noWrap' => true
                    ],
               

                ],
                'containerOptions' => ['style' => 'overflow: auto'], // only set when $responsive = false

                'beforeHeader' => [],
                'headerRowOptions' => ['class' => 'kartik-sheet-style'],
                'filterRowOptions' => ['class' => 'kartik-sheet-style'],
                'pjax' => false,
                'toolbar' =>  [
                    [
                        'content' => '<span><a class="btn btn-dataTable downloadstyle"
                        href="internalexpenseexport?transactionTypeId=' . $_GET['transactionId'] . '&expenseCategoryId='.$_GET['expenseCategoryId'].'&paymentId='.$_GET['paymentId'].'&sDate=' . $startDate . '&eDate=' . $endDate . '" data-pjax="0" target="_blank"><i id="color" class="fa fa-file-excel-o" aria-hidden="true"></i>Download</a>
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
    var typeId= <?=$typeId?>;
    var expenseCategoryId= $('#transaction-expensetype').val();
    var paymentId= <?=$getPaymentId?>;
    var getstartDate= $('.datepick').val();
    console.log('expenseCategoryId',expenseCategoryId);
    var splittedvalue = getstartDate.split('-');
    // alert(splittedvalue);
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
location.href = url + '?transactionId=' + typeId + '&paymentId=' + paymentId +'&expenseCategoryId=' + expenseCategoryId +  '&startDate=' + startDateNew +'&endDate='+endDateNew;
    

  
 });
    });
</script>