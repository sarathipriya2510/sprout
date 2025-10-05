<?php

use kartik\grid\GridView;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\bootstrap\Modal;
use app\models\Transaction;
use kartik\widgets\ActiveForm;
use kartik\builder\Form;
use kartik\builder\FormGrid;
use yii\web\View;
use app\components\Helper;
use yii\helpers\ArrayHelper;

$this->params['breadcrumbs'][] = ['label' => 'Student Fees Details', 'url' => ['index']];
// pr($model);
$this->params['breadcrumbs'][] = ucfirst($studentInfo['first_name']) . ' ' . ucfirst($studentInfo['last_name']);
$currentDate = date('d-m-Y');

?>
<link href="<?php echo $domainUrl . 'web/lib/css/main.css'; ?>" rel="stylesheet" type="text/css" />
<style>
    .feesHead{
        font-size: 23px;
        font-weight:  bold;
        color: #8f8d8d !important;
        text-decoration: underline;
        }
        .table > thead > tr > th {
  text-transform: initial;
  font-weight: 600;
  border-top: none;
  background: rgba(234, 241, 255, 0.74);
  border-right: none;
  border-left: none;
  padding-top: 0;
  padding-bottom: 0;
  padding-left: 0;
  -webkit-transition: all 0.1s ease;
  transition: all 0.1s ease;
  padding: 10px 21px 10px 21px;
  color: #515365;
  font-weight: 600;
  font-size: 14px;
  letter-spacing: 0px;
  white-space: nowrap;
  }
  .status{
    display: inline;
    padding: 0.2em 0.6em 0.3em;
    font-size: 75%;
    font-weight: 700;
    line-height: 1;
    color: #fff;
    text-align: center;
    white-space: nowrap;
    vertical-align: baseline;
    border-radius: 0.25em;
  }
  .btn {
    border-radius: 6px;
  }
</style>

<div class="row">

  <div class="col-md-12 feesHead">
Student Information
  </div>

</div>
<div class="row">
  
    <table class="table" >
       
        <tbody>
            <tr>

                <td ></td>

            </tr>
            
            <tr>
               
            <td rowspan="3"><img width='70%' src='<?php echo $studentPhoto; ?>'></td>
                <td>Student Name</td>
                <td><?php echo ucfirst($studentInfo['first_name']).' '.ucfirst($studentInfo['last_name']); ?></td>
                <td> Class & Section</td>
                <td ><?php echo \app\components\Helper::getGradeInfo($studentInfo['class']); ?> - (<?php echo ucfirst($studentInfo['section']);?>)</td>

            </tr>
            <tr>
         
                <td> Father Name </td>
                <td><?php echo ucfirst($studentInfo['father_name']); ?></td>
                <td>Admission Number</td>
                <td><?php echo $studentInfo['admission_no']; ?></td>
            </tr>
            <tr>
         
            <td>Mobile Number</td>
                <td><?php echo ucfirst($studentInfo['phone_number']); ?></td>
                <td>Roll Number</td>
                <td ><?php echo $studentInfo['roll_no']; ?></td>
            </tr>

        </tbody>
    </table>
</div>
  
<?php
 

 if ($dataProvider) {
    // pr($dataProvider);
   
       
    echo GridView::widget([
        
        'dataProvider' => $dataProvider,
        'responsiveWrap' =>false,
        'columns' => [
            ['class' => 'kartik\grid\SerialColumn', 'mergeHeader' => false,],
            [
                'class' => 'kartik\grid\ExpandRowColumn', 'mergeHeader' => false,
                'width' => '50px',
                'value' => function ($model, $key, $index, $column) {
                    return GridView::ROW_COLLAPSED;
                },
                'detail' => function ($model, $key, $index, $column) {
                  $paymentInfo=Transaction::find()->where(['student_id'=>$model['studentId']])->andwhere(['fees_type'=>$model['feesType']])->asArray()->one();
        // pr($paymentInfo);
            
                    return Yii::$app->controller->renderPartial('/fees-collection/view', [
                        'model' => $paymentInfo,
                    ]);
                },
                'headerOptions' => ['class' => 'kartik-sheet-style'],
                'expandOneOnly' => true
            ],
            [
                'attribute' => 'fees_type',
                'header' => '<div style="width:80px;">Fees Type</div>',
                'value' => function($model, $key, $index) {
                  // pr($model);
                  return $model['feesGroup'];
              },
            ],
            [
                'attribute' => 'due_date',
                'header' => '<div style="width:100px;">Due Date</div>',
                'value' => function($model, $key, $index) {
                return $model['dueDate'];
            },
            ],
            [
              'attribute' => 'payment Status',
              'value' => function($model, $key, $index) {
                 
                 if($model['balanceAmount'] == 0){ 
                   $result='Paid';
                      return "<span class='status' style='background-color:#66aa18; font-weight:bold'>".$result."</span>";
                 }
                 else if($model['balanceAmount']<$model['amount']){
                  $result='Partial';
                  return "<span class='status' style='background-color:#ff9801; font-weight:bold'>".$result."</span>";
                 }
                 else {
                  $result="Unpaid";
                 return "<span class='status' style='background-color:#e91e63; font-weight:bold'>".$result."</span>";
                   }
                          
              },
              'vAlign' => 'middle',
              'format' => 'raw',
              'width' => '150px',
              'noWrap' => true
          ],
          [
            'attribute' => 'amount',
            'header' => '<div style="width:100px;">Amount</div>',
            'value' => function($model, $key, $index) {
            return isset($model['amount'])?number_format($model['amount'], 2 ,'.',',') :'0.00';
        },
        ],
        [
          'attribute' => 'paid_amount',
          'header' => '<div style="width:100px;">Paid Amount</div>',
          'value' => function($model, $key, $index) {
            return isset($model['paidAmount'])?number_format($model['paidAmount'], 2 ,'.',',') :'0.00';
      },
      ],
      [
        'attribute' => 'balance_amount',
        'header' => '<div style="width:100px;">Balance Amount</div>',
        'value' => function($model, $key, $index) {
          return isset($model['balanceAmount'])?number_format($model['balanceAmount'], 2 ,'.',',') :'0.00';
    },
    ],
            [
                'class' => 'kartik\grid\ActionColumn',
                'mergeHeader' => false,
                'vAlign' => 'middle',
                'header' => '<div style="width:80px;">Actions</div>',
                'template' => '{payment}{print}',
                // 'template'=>$actionList,
                'buttons' => [
                     'payment' => function ($url, $model, $key) {
                            
                                return Html::a('<span class="glyphicon glyphicon-plus icons"></span>', Url::to(['invoice/update', 'id' => $model['feesType']]),
                                    [
                                        'title' => Yii::t('app', 'Payment'),
                                        'data-pjax' => '0',
                                        'class'=>'updateinv',
                                       'data-target'=>"#create-payment",
                                        
                                    ]
                                );
                            
                            },
                 
                    'print' => function ($url, $model, $key) {
                          
                                return Html::a('<span class="glyphicon glyphicon-print icons"></span>', Url::to(['invoice/invoice', 'id' => $model['feesType']]),
                                    [
                                        'title' => Yii::t('app', 'Print'),
                                        'data-pjax' => '0',
                                        
                                    ]
                                );
                            
                            },
                           
                ],
            ]
          ],
'containerOptions' => ['style' => 'overflow: auto'], // only set when $responsive = false
        'beforeHeader' => [
            [
                'columns' => [
                  
                   
                ],],

        ],
        'headerRowOptions' => ['class' => 'kartik-sheet-style'],
        'filterRowOptions' => ['class' => 'kartik-sheet-style'],
        'pjax' => false, // pjax is set to always true for this demo
        // set your toolbar
        'toolbar' => [
            '{export}',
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
                'filename' => 'Invoice History',
            ],
            GridView::PDF => [
                'filename' => 'Invoice History',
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
        


  // check the configuration for grid columns by clicking button above
    

      
]);
}

?>                                   
<?= $this->registerJs(
  "$(document).on('ready pjax:success', function() {  // 'pjax:success' use if you have used pjax
    $('.payment').click(function(e){
       e.preventDefault();      
       $('#modal').modal('show')
                  .find('#modalcontent')
                  .load($(this).attr('href'));  
   });
});
");
?>

<?php
$this->registerJs("$(function() {
   $('#modalInvoice').click(function(e) {
     e.preventDefault();
     $('#create').modal('show').find('#modalcreate')
     .load($(this).attr('href'));
   });
});");
?>



<?= $this->registerJs(

  "$(document).on('ready pjax:success', function() {  // 'pjax:success' use if you have used pjax
    $('.updateinv').click(function(e){
       e.preventDefault();      
       $('#updateinvoice').modal('show')
                  .find('#modalupdate')
                  .load($(this).attr('href'));  
   });
});
", View::POS_READY); ?>

<?= $this->registerJs("
    $(function(){
$('.updaterecipt').click(function() {
    $('#recepitmodal').modal('show')
    .find('#modalContent')
    .load($(this).attr('value'));
   
});
});

 ", View::POS_READY); ?>