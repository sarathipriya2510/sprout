<?php


use yii\widgets\ActiveForm;
use yii\helpers\Html;
use kartik\select2\Select2;
use yii\web\View;
use app\models\Cash;
use app\models\Client;
use app\models\InvoiceMaster;
use app\models\Project;
use yii\bootstrap\Modal;
use yii\helpers\ArrayHelper;
use kartik\grid\GridView;
use yii\helpers\Url;
use app\models\CategoryMaster;
// pr(Yii::$app->request->queryParams);
$transactionDate=isset(Yii::$app->request->queryParams['CashHistorySearch']['transaction_date'])? Yii::$app->request->queryParams['CashHistorySearch']['transaction_date']:'';
$paymentModeId=isset(Yii::$app->request->queryParams['CashHistorySearch']['transfer_type'])? Yii::$app->request->queryParams['CashHistorySearch']['transfer_type']:'';
// pr($paymentModeId);
?>
<legend class="text-info"><small>Cash Transfer</small></legend>

<div class="row">
<div class="col-md-3">
    <div class="widget widget-info widget-padding-sm">
        <div class="owl-carousel owl-theme" id="owl-example" style="opacity: 1; display: block;">
            <div class="owl-wrapper-outer"><div class="owl-wrapper" style="width: 1452px; left: 0px; display: block; transition: all 1000ms ease; transform: translate3d(0px, 0px, 0px);"><div class="owl-item" style="width: 242px;"><div>
                            <div class="widget-title">Total Amount</div> <br><br>
                            <div class="widget-subtitle"><?php echo isset($cash) ? (number_format((float)$cash, 2, '.', '')) : '0.00';
 ?></div>
                            <div class="widget-int"></div>
                        </div></div></div></div>
        </div>
    </div>
</div>
<div class="col-md-3">
    <div class="widget widget-info widget-padding-sm">
        <div class="owl-carousel owl-theme" id="owl-example" style="opacity: 1; display: block;">
            <div class="owl-wrapper-outer"><div class="owl-wrapper" style="width: 1452px; left: 0px; display: block; transition: all 1000ms ease; transform: translate3d(0px, 0px, 0px);"><div class="owl-item" style="width: 242px;"><div>
                            <div class="widget-title">Bank Transfer</div> <br><br>
                            <div class="widget-subtitle"><?php echo isset($bankTransferAmount) ? (number_format((float)$bankTransferAmount, 2, '.', '')) : '0.00'; ?></div>
                            <div class="widget-int"></div>
                        </div></div></div></div>
        </div>
    </div>
</div>
<div class="col-md-3">
    <div class="widget widget-info widget-padding-sm">
        <div class="owl-carousel owl-theme" id="owl-example" style="opacity: 1; display: block;">
            <div class="owl-wrapper-outer"><div class="owl-wrapper" style="width: 1452px; left: 0px; display: block; transition: all 1000ms ease; transform: translate3d(0px, 0px, 0px);"><div class="owl-item" style="width: 242px;"><div>
                            <div class="widget-title">Pettycash Transfer</div> <br><br>
                            <div class="widget-subtitle"><?php echo isset($pettycashTransferAmount) ? (number_format((float)$pettycashTransferAmount, 2, '.', '')) : '0.00'; ?></div>
                            <div class="widget-int"></div>
                        </div></div></div></div>
        </div>
    </div>
</div>
<div class="col-md-2 hide">
    <div class="widget widget-info widget-padding-sm">
        <div class="owl-carousel owl-theme" id="owl-example" style="opacity: 1; display: block;">
            <div class="owl-wrapper-outer"><div class="owl-wrapper" style="width: 1452px; left: 0px; display: block; transition: all 1000ms ease; transform: translate3d(0px, 0px, 0px);"><div class="owl-item" style="width: 242px;"><div>
                            <div class="widget-title">Cash Expense</div> <br><br>
                            <div class="widget-subtitle"><?php echo isset($cashExpenseAmount) ? (number_format((float)$cashExpenseAmount, 2, '.', '')) : '0.00'; ?></div>
                            <div class="widget-int"></div>
                        </div></div></div></div>
        </div>
    </div>
</div>
<div class="col-md-2 hide">
    <div class="widget widget-info widget-padding-sm">
        <div class="owl-carousel owl-theme" id="owl-example" style="opacity: 1; display: block;">
            <div class="owl-wrapper-outer"><div class="owl-wrapper" style="width: 1452px; left: 0px; display: block; transition: all 1000ms ease; transform: translate3d(0px, 0px, 0px);"><div class="owl-item" style="width: 242px;"><div>
                            <div class="widget-title">Balance Amount</div> <br><br>
                            <div class="widget-subtitle"><?php echo isset($balance) ? (number_format((float)$balance, 2, '.', '')) : '0.00'; ?></div>
                            <div class="widget-int"></div>
                        </div></div></div></div>
        </div>
    </div>
</div>
</div>

<div class="customer-form form-vertical">
    <?php $form = ActiveForm::begin(['id' => 'active-form','validateOnSubmit' => false,'options' => ['autocomplete' => 'off']]); ?>
    <div class="row hide" id="error-message"><div class="col-md-12 warning"></div></div>
    <div class="row">
    <div class="col-md-3">     
                <?=
                        $form->field($cashHistory, 'transaction_date', [
                            'template' => "{label}\n
                <div class='col-md-12 col-xs-12'>
                        {input}<span class='glyphicon glyphicon-calendar form-control-feedback'></span>\n
                        {hint}\n
                        {error}
                </div>",
                    'labelOptions' => ['class' => 'col-md-12 col-xs-12 control-label', 'style' => 'color:black'],
                     
                ])->textInput([])->label('Date')
                ?>
            </div>  

    <div class="col-md-2 hide">
    <?=
            $form->field($cashHistory, 'total_amount', [
                'template' => "{label}\n
                    <div >
                            {input}\n
                            {hint}\n
                            {error}
                    </div>",
                    'labelOptions' => ['class' => 'form control-label', 'style' => 'color:black'],
            ])->hiddenInput(['placeholder' => "Total Amount" ,'value'=>$cash,'readonly'=>true])->label(false)
            ?>
        </div>
       <div class="col-md-2">
      
       <?=
            $form->field($cashHistory, 'transfer_amount', [
                'template' => "{label}\n
                    <div >
                            {input}\n
                            {hint}\n
                            {error}
                    </div>",
                    'labelOptions' => ['class' => 'form control-label', 'style' => 'color:black'],
            ])->textInput(['placeholder' => "0.00"])->label('Transfer Amount')
            ?>
           
           <h5 class="error-msg1 hide text-danger" id="err1" style="font-size: 11px;"> </h5>
        </div>
        <div class="col-md-3" style="padding-top: 6px;">
            <?=
            $form->field($cashHistory, 'transfer_type', [
                'template' => "{label}\n
      <div >
            {input}\n
            {hint}\n
            {error}
      </div>",
                'labelOptions' => ['class' => ' control-label', 'style' => 'color:black'],
            ])->dropDownList($transferType,['prompt' => 'Please select', 'class'=>'select from-control' ])->label('Transfer to')
            ?>
            <h5 class="error-msg2 hide text-danger" id="err2" style="font-size: 11px;"> </h5>
        </div>
        <div class="col-md-1" style="padding-top: 28px;">
        <?= Html::submitButton($cashHistory->isNewRecord ? 'Submit' : 'Update', ['class' => $cashHistory->isNewRecord ? 'btn btn-success ' : 'btn btn-primary pull-right']) ?>
        </div>
        </div>
       
      <?php ActiveForm::end(); ?>  
</div>
</div>

<div class="modal" tabindex="-1" role="dialog" id="mi-modal" style="top: 50px;">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Confirmation</h5>
       
      </div>
      <div class="modal-body">
        <p>Are you want to submit the data?</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" id="modal-btn-si" >OK</button>
        <button type="button" class="btn btn-secondary"  id="modal-btn-no">Cancel</button>
      </div>
    </div>
  </div>
</div>
   
      

     

<?php
if ($dataProvider) {
   // pr($dataProvider);
    echo GridView::widget([

        'dataProvider' => $dataProvider,
        // 'filterModel' => $searchModel,
        'responsiveWrap' =>false,
        'columns' => [
            ['class' => 'kartik\grid\SerialColumn', 'mergeHeader' => false,],
            [
                'attribute' => 'transaction_date',
                'header' => '<div style="width:50px;"> Date</div>',
                'value' => function($model, $key, $index) {
                    return Yii::$app->formatter->asDate($model->transaction_date, 'php:d-m-Y');
                },
                'filterType' => GridView::FILTER_DATE,
                'filterWidgetOptions' => ([
                'pluginOptions' => [
                'format' => 'yyyy-mm-dd',
            ]
        ]),
                'vAlign' => 'middle',
                'format' => 'raw',
            
                'noWrap' => true
            ],
            [
                'attribute' => 'transfer_type',
                'header' => '<div style="width:200px;">Transaction Mode</div>',
                'value' => function($model, $key, $index) {
                    $transferType = Yii::$app->params['paymentMode'];
                   return isset($transferType[$model->transfer_type]) ? $transferType[$model->transfer_type] :'-'; 
                            
                },
                'filter' => $transferType,
                'filterType' => GridView::FILTER_SELECT2,
                'filterWidgetOptions' => [
                    'options' => ['prompt' => ''],
                    'pluginOptions' => [
                        'allowClear' => true,
                        
                    ],
                ],
              ],
       
       
            [
                'attribute' => 'total_amount',
                'header' => '<div style="width:50px;">Total Amount</div>',
                'value' => function($model, $key, $index) {
                    //pr($model);
                  return isset($model->total_amount) ?  number_format((float)$model->total_amount, 2, '.', '') :'-';
                },
                'vAlign' => 'middle',
                'format' => 'raw',
             
                'noWrap' => true
            ],
            [
                'attribute' => 'transfer_amount',
                'header' => '<div style="width:50px;">Transfer Amount</div>',
                'value' => function($model, $key, $index) {
                 
                  return isset($model->transfer_amount) ?  number_format((float)$model->transfer_amount, 2, '.', '')  :'-';
                },
                'vAlign' => 'middle',
                'format' => 'raw',
               
                'noWrap' => true
            ],
            // [
            //     'attribute' => '',
            //     'header' => '<div style="width:80px;">Current Balance</div>',
            //     'value' => function($model, $key, $index) {
            //         $balanceAmount= $model->total_amount - $model->amount;
            //       return isset($balanceAmount) ? $balanceAmount :0;
            //     },
            //     'vAlign' => 'middle',
            //     'format' => 'raw',
               
            //     'noWrap' => true
            // ],
           
            ],
        'containerOptions' => ['style' => 'overflow: auto'], // only set when $responsive = false
        'beforeHeader' => [
            [
                'columns' => [
                    ['content' => 'Cash Transfer  History', 'options' => ['align'=>'center','colspan' => 7, 'class' => 'hide', 'style' => 'font-size:18px']],
                ],],
            
        ],
        'headerRowOptions' => ['class' => 'kartik-sheet-style'],
        'filterRowOptions' => ['class' => 'kartik-sheet-style'],
        'pjax' => false, // pjax is set to always true for this demo
        // set your toolbar
        'toolbar' =>  [
            [
                'content' => '<span><a class="btn btn-dataTable downloadstyle"
href="export?paymentModeId='.$paymentModeId.'&transactionDate='.$transactionDate.'" data-pjax="0" target="_blank"><i id="color" class="fa fa-file-excel-o" aria-hidden="true"></i>Download</a>
</span>',

            ],
        ],
        // set export properties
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
        'persistResize' => false,
        'exportConfig' => [GridView::EXCEL => [
                'filename' => 'Cash Transfer History',
            ],
            GridView::PDF => [
                'filename' => 'Cash Transfer History',
                'showHeader' => true,
                'showPageSummary' => true,
                'showFooter' => true,
                'showCaption' => true,
                'config' => [
                    'methods' => [
                        'SetHeader' => [
                            ['odd' => '', 'even' => '']
                        ],
                        'SetFooter' => [
                            ['odd' => '', 'even' => '']
                        ],
                    ],
                ],
            ]]
    ]);
}
?>



<?php
   $this->registerJs("
    
    $('#cashhistory-transaction_date').datetimepicker({
        defaultDate: new Date(),
        format: 'DD-MM-YYYY'
        
    });
 
 ", View::POS_READY); 
?>

<script src="<?php echo $domain_url?>/web/lib/js/jquery.min.js" type="text/javascript"></script>
 <script> 

$(document).ready(function(e) {
  var totalAmount = <?=$cashSum?>;
  

if(totalAmount ==0){
  $("#cashhistory-amount").prop("readonly", true);
}


$("form#active-form").submit(function(e) { 
    var transferAmount= $('#cashhistory-transfer_amount').val();
       var transferType= $('#cashhistory-transfer_type').val();
       var cashAmount = $('#cashhistory-total_amount').val();
       console.log('cashAmount',cashAmount);
       if (transferAmount == '') {
        $('.error-msg1').removeClass("hide");
      $('.error-msg1').html("Transfer Amount cannot be blank.");
      return false;
          }else{
            $('.error-msg1').addClass("hide");
          }

          if(transferAmount==0 || !transferAmount.match(/^[0-9]*([.,][0-9]+)?$/) ) {
    $('.error-msg1').removeClass("hide");
        $('.error-msg1').html("Transfer Amount must be a number or float number.");
        return false;
    }else{
            $('.error-msg1').addClass("hide");
        }
        if(Number(transferAmount) > Number(cashAmount)) {

$('.error-msg1').removeClass("hide");
$('.error-msg1').html("Transfer Amount is greater than Total amount.");
  return false;
}else{
  $('.error-msg1').addClass("hide");
}

        if (transferType == '') {
        $('.error-msg2').removeClass("hide");
      $('.error-msg2').html("Transfer type cannot be blank.");
      return false;
          }else{
            $('.error-msg2').addClass("hide");
          }

         

          e.preventDefault();
                $("#mi-modal").modal('show');
                $("#modal-btn-si").on("click", function(){
                 
                  e.currentTarget.submit();
                  $("#mi-modal").modal('hide');
                });

                $("#modal-btn-no").on("click", function(){
                      
                  $("#mi-modal").modal('hide');
                });

              });



   $("#cashhistory-amount").change(function () {
    $('.error-msg1').addClass("hide");
});
      });

</script>


<script>
$(document).ready(function () {

    $("#cashhistory-transfer_amount").change(function () {
        var value= $(this).val();
      
        if(value==''){
            $('.error-msg1').removeClass("hide");
      $('.error-msg1').html("Transfer To cannot be blank.");
        }else{
            $('.error-msg1').addClass("hide");
        }
      
});
 $("#cashhistory-transfer_type").change(function () {
        var value= $(this).val();
      
        if(value==''){
            $('.error-msg2').removeClass("hide");
      $('.error-msg2').html("Transfer To cannot be blank.");
        }else{
            $('.error-msg2').addClass("hide");
        }
      
});

});
</script>

