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
            <input type="text" class="form-control form-control-1 input-sm datepick" data-url="<?php echo Url::toRoute("fees-collection"); ?>">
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
        <div class="col-md-1">
        <div class="widget widget-infos widget-padding-sm">Play Group 
            <div>
            <?php //echo $playGroupStudents;?>
</div>
</div>
</div>
<div class="col-md-1">
        <div class="widget widget-infos widget-padding-sm">Pre-Kg 
            <div>
                <?php //echo $prekgStudents;?>
            </div>
</div>
</div>
<div class="col-md-1">
        <div class="widget widget-infos widget-padding-sm">Junior-Kg
        <div>
                <?php //echo $juniorkgStudents;?>
            </div>
</div>
</div>
<div class="col-md-1">
        <div class="widget widget-infos widget-padding-sm">Senior-Kg
        <div>
                <?php //echo $seniorkgStudents;?>
            </div>
</div>
</div>
<div class="col-md-1">
        <div class="widget widget-infos widget-padding-sm" style="background-color:#d9431f">Total  
        <div>
                <?php //echo $totalNumberOfStudents;?>
            </div>
</div>
</div>
    </div>
</div>

<div class="row">
<div class="col-md-10"></div>
<div class="col-md-2 text-right" style="padding-bottom:10px;">
<a class="downloadstyle" href="<?php //echo 'export?academicYearId='.$academicYearId.'&classId=' . $classId;?>"><i id="color" class="fa fa-file-excel-o"></i> Download

</a>
          </div>
          </div>
<div class="row layout-top-spacing" id="cancel-row">

  <div class="col-xl-12 col-lg-12 col-sm-12  layout-spacing">
    <div class="widget-content widget-content-area br-6">
      <table id="zero-config" class="table table-striped" style="width:100%">
        <thead>
          <tr>
            <th width="1%">S.No</th>
            <th>Admission No</th>
            <th>Student Name</th>
            <th>Gender</th>
            <th>Contact Number</th>
            <th>Class Name</th>
          </tr>
        </thead>
        <tbody>
        <?php
          if (!empty($studentsArray)) {
            // pr($studentsArray);
            foreach ($studentsArray as $key => $studentData) { 
                ?>
              <tr>
                <td><?php echo $key+1;?></td>
                <td><?php echo isset($studentData['admissionNo'])? $studentData['admissionNo']:''; ?></td>
                <td><?php echo isset($studentData['studentName'])? $studentData['studentName']:''; ?></td>
                <td><?php echo isset($studentData['gender'])? $studentData['gender']:''; ?></td>
                <td><?php echo isset($studentData['contactNumber'])? $studentData['contactNumber']:''; ?></td>
                <td><?php echo isset($studentData['className'])? $studentData['className']:''; ?></td>
                            <td data-id="<?php echo $studentData['courseId']; ?>" class="skip-export hide" style="width:100px; text-align:center;">
                            <a class="glyphicon glyphicon-repeat icons view-item" href="<?php echo $domainUrl.'report/get-payment-details?courseId='.$studentData['courseId']?>"></a>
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
