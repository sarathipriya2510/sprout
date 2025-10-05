<?php

use kartik\grid\GridView;
use yii\helpers\Html;
use yii\web\View;
use yii\helpers\Url;
use yii\bootstrap\Modal;
use app\models\Transaction;
use yii\helpers\ArrayHelper;
use kartik\widgets\ActiveForm;
use kartik\builder\FormGrid;
use kartik\builder\Form;
use kartik\select2\Select2;

$this->params['breadcrumbs'][] = 'Fees Collection Report';
?>

<style>
    .icons{
        font-size: 20px;
    }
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
        border-color: #00B300 !important;
    }

    #modalPaymentoutButton {
        height: 50px;
        width: 152px;
        border-radius: 10px;
        background-color: #0a0499 !important;
        font-size: 15px;
        font-weight: bold;
        color: white;
        border-color: #0a0499 !important;
    }
    
    #detailviewButton{
        height: 30px;
        width: 100px;
        border-radius: 10px;
        background-color: #ff208b  !important;
        font-size: 13px;
        font-weight: bold;
        color: white;
        border-color: #ff208b  !important;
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
        background: #fd002c;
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
    }
    .btn-danger {
        margin-top: 30px;
    }

    .btn {
        font-weight: bold !important;
        padding: 4px 20px !important;
        line-height: 25px !important;
        margin-top:7px;
    }

    .search-container {
        background: #d8d5cd;
        border-radius: 10px;
        color: red;
        margin-top: 10px;

    }
    .period{
        margin-top: 2px;
    font-size: 12px;
    color: red;
    font-weight:600;
    }
    .downloadstyle{
      font-size:12px;
      font-weight:bold;
    }
    .searchbutton{
      margin-top:30px;
    }
    .widget-title1{
      font-size:15px;
      font-weight:bold;
    }
    .widget.widget-info{
      background-color:#979112 !important;
        }
        .widget-infos{
            background-color:#042d4d;
            font-weight:bold;
            text-align:center;
        }
</style>
<link href="<?php echo $domainUrl.'web/lib/css/main.css';?>" rel="stylesheet" type="text/css" />
<link href=" <?php echo $domainUrl . 'web/lib/css/daterangepicker.css' ?>" rel="stylesheet" type="text/css">
<div class="row">
    <div class="col-md-6 text-left add-label" style="font-size: 25px">

        <i class="fa fa-users" aria-hidden="true"></i> Fees Collection Report
    </div>

</div>

<div class="row">
   
    <div class="widget search-container">
    <div class="col-md-2 hide">
        <div class="period">Payment Month
            <i class="glyphicon glyphicon-calendar fa fa-calendar iconpick" style="top: 35px;right: 80px;"></i>&nbsp;
            <input type="text" class="form-control form-control-1 input-sm datepick" data-url="<?php echo Url::toRoute("fees-collection-report"); ?>">
        </div>
        </div>
    <div class="col-md-3">
    <?php
    echo FormGrid::widget([
      'formName' => 'report',
      'rows' => [
          [
              'attributes' => [

                  'type' => [
                      'type' => Form::INPUT_DROPDOWN_LIST,
                      'items' => $gradeList,
                      'options' => ['prompt' => 'All', 'class' => ' from-control type'],
                      'value' => $classId,
                      'label' => 'Class Name List',
                      'labelOptions' => ['class' => 'form control-label', 'style' => 'color:red;font-size:12px;'],
                  ],

              ],

          ],

      ]
  ]);
            ?>
                </div>
 
        <div class="col-md-4">
          
            <?= Html::submitButton('Search', ['class' => 'btn btn-danger btnformat searchbutton', 'id' => 'searchdate']) ?>

        </div>
     
 </div>
</div>


<div class="row layout-top-spacing" id="cancel-row">

  <div class="col-xl-12 col-lg-12 col-sm-12  layout-spacing">
    <div class="widget-content widget-content-area br-6">
      <table id="zero-config" class="table table-striped" style="width:100%">
        <thead>
          <tr>
            <th width="1%">S.No</th>
           
            <th>Class </th>
            <th>Total Fees</th>
            <th>Paid Amount</th>
            <th>Discount</th>
            <th>Na Term Fees</th>
            <th>Balance Amount</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
        <?php
          if (!empty($studentsArray)) {
            
            foreach ($studentsArray as $key => $studentData) { 
                ?>
              <tr>
                <td><?php echo $key+1;?></td>
                <td><?php echo isset($studentData['className'])? $studentData['className']:''; ?></td>
                <td><?php echo isset($studentData['totalfees'])? $studentData['totalfees']:''; ?></td>
                <td><?php echo isset($studentData['paidfees'])? $studentData['paidfees']:''; ?></td>
                <td><?php echo isset($studentData['discount'])? $studentData['discount']:''; ?></td>
                <td><?php echo isset($studentData['notAttentedFeesCategoryAmount'])? $studentData['notAttentedFeesCategoryAmount']:''; ?></td>
                <td><?php echo isset($studentData['balancefees'])? $studentData['balancefees']:''; ?></td>
                <td data-id="<?php echo $studentData['classId']; ?>" class="skip-export " style="width:100px; text-align:center;">
                            <a class="fa fa-history icons view-item" href="<?php echo $domainUrl.'report/get-payment-collection-details?classId='.$studentData['classId']?>"></a>
                        </td>
              </tr>
          <?php }
          } ?>
        </tbody>

      </table>
    </div>
  </div>

</div>

<script src="<?php echo $domainUrl ?>web/lib/js/jquery.min.js" type="text/javascript"></script>
<script>
    $(document).ready(function() {
        var startDate = new Date();
var fechaFin = new Date();
var FromEndDate = new Date();
var ToEndDate = new Date();




$('.datepick').datepicker({
    autoclose: true,
    minViewMode: 1,
    format: 'mm/yyyy'
}).on('changeDate', function(selected){
        startDate = new Date(selected.date.valueOf());
        startDate.setDate(startDate.getDate(new Date(selected.date.valueOf())));
        $('.to').datepicker('setStartDate', startDate);
    }); 

$('.to').datepicker({
    autoclose: true,
    minViewMode: 1,
    format: 'mm/yyyy'
}).on('changeDate', function(selected){
        FromEndDate = new Date(selected.date.valueOf());
        FromEndDate.setDate(FromEndDate.getDate(new Date(selected.date.valueOf())));
        $('.datepick').datepicker('setEndDate', FromEndDate);
    });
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
    var classId= $('.type').val();
location.href = url + '?classId=' + classId;
    

  
 });

    });
</script>
