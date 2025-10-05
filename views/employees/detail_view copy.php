<?php

use yii\helpers\Html;
use yii\bootstrap\Modal;

$this->params['breadcrumbs'][] = ['label' => 'Employee Details', 'url' => ['index']];
// pr($model);
$this->params['breadcrumbs'][] = ucfirst($model['employee_name']);

Modal::begin([
  'header' => '<h4>Payment for ' . ' [ ' . ucfirst($model['employee_name']) . ' ]</h4>',
  'id' => 'update',
  'size' => 'modal-lg',
  'clientOptions' => ['backdrop' => 'static', 'keyboard' => FALSE]
]);

echo "<div id ='modalupdate'><div class='loader'></div></div>";
Modal::end();

Modal::begin([
  'header' => '<h4>[New] Salary Payment</h4>',
  'id' => 'salaryrevisedPayment',
  'size' => 'modal-lg',
  'clientOptions' => ['backdrop' => 'static', 'keyboard' => FALSE]
]);

echo "<div id ='modalupdatesalaryrevisedPayment'><div class='loader'></div></div>";
Modal::end();
// pr1($employeeStatusList);
// pr($model['status']);
?>

<!-- <link href="http://localhost/schoolerp/web/lib/css/components/tabs-accordian/custom-tabs.css" rel="stylesheet" type="text/css" /> -->



<style>
  .feesHead {
    font-size: 23px;
    font-weight: bold;
    color: #8f8d8d !important;
    text-decoration: underline;
  }

  .courseTitle {
    font-size: 17px;
    font-weight: bold;
    color: #0e3ff1;
  }

  .table>thead>tr>th {
    text-transform: initial;
    font-weight: 600;
    background: rgba(234, 241, 255, 0.74);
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

  table {
    border-collapse: unset;
  }

  .status {
    display: inline;
    padding: 0.2em 0.6em 0.3em;
    font-size: 12px;
    font-weight: bold;
    line-height: 1;
    color: #fff;
    text-align: center;
    white-space: nowrap;
    vertical-align: baseline;
    border-radius: 0.25em;
    cursor: pointer;
  }

  .btn {
    border-radius: 6px;
  }

  .activeMonth {
    font-size: 17px;
    font-family: times new roman;
    font-weight: bold;
    color: #e91e63;
    text-align: center;
  }

  .headingData {
    padding: 5px;
    border: 5px solid #b0a4a4;
  }

  .contentData {
    padding: 5px;
    border: 5px solid #b0a4a4;
    color: black;
  }

  .heading {
    position: relative;
    font-size: 21px;
    font-weight: 600;
    color: #3b3f5c;
    margin: 6px 0px 0 0;
  }

  .studentName {
    font-size: 30px;
    font-weight: bold;
    color: #eb0b83 !important;
  }

  .btn-danger {
    background-color: #c3202a !important;
    border-color: #c3202a !important;
  }

  .nav-tabs>li>a {
    width: 400px !important;

  }

  .card-header {
    font-weight: bold;
    font-size: 18px;
    padding: 12px;
    height: 53px;
  }

  .bg-primary {
    background-color: #1E3A8A !important;
  }

  h2 {
    color: #fff !important;
    font-weight: 800;
    font-size: 21px;
  }
</style>

<div class="row">
  <div id="tabsAlignments" class="col-lg-12 col-12 layout-spacing">
    <div class="statbox widget box box-shadow">
      <div class="widget-header">
        <div class="row">

          <div class="col-xl-12 col-md-12 col-sm-12 col-12 studentName">
            <h2 class="studentName">Staff Name : <?php echo ucfirst($model['employee_name']); ?></h2>
          </div>

        </div>
      </div>

      <ul class="nav nav-tabs mb-3 mt-3 nav-fill" role="tablist">
        <li class="active nav-item" id="summarytab">
          <a class="nav-link active" id="justify-home-tab" data-toggle="tab" href="#summary" role="tab" aria-controls="justify-home" aria-selected="true"><span style="text-align:center">Overview</span></a>

        <li id="quotationtab" class="nav-item">
          <a class="nav-link" id="justify-profile-tab" data-toggle="tab" href="#quotation" role="tab" aria-controls="justify-profile" aria-selected="false"><span style="text-align:center">Salary History</span></a>
      </ul>
      <div class="tab-content">
        <div class="tab-pane summary active" id="summary">

          <table class="table">

            <tbody>
              <br>
              <div class="card-header bg-primary text-white">
                <h2 class="mb-0">Personal Details</h2>
              </div>
              <tr>

                <td></td>

              </tr>

              <tr>
                <td>
                  <p><i class="fa fa-calendar" aria-hidden="true"></i> Joining Date</p>
                </td>
                <td>
                  <p><?php echo date('d-m-Y', strtotime($model['joining_date'])); ?></p>
                </td>
                <td>
                  <p><i class="fa fa-address-book-o" aria-hidden="true"></i> Employee Id</p>
                </td>
                <td>
                  <p><?php echo $model['employee_id']; ?></p>
                </td>

              </tr>
              <tr>

                <td>
                  <p><i class="fa fa-genderless" aria-hidden="true"></i> Gender</p>
                </td>
                <td>
                  <p><?php echo $genderList[$model['gender']]; ?></p>
                </td>
                <td>
                  <p><i class="fa fa-calendar-o" aria-hidden="true"></i> Date of Birth</p>
                </td>
                <td>
                  <p><?php echo date('d-m-Y', strtotime($model['date_of_birth'])); ?></p>
                </td>

              </tr>
              <tr>
                <td>
                  <p><i class="fa fa-phone" aria-hidden="true"></i> Contact Number</p>
                </td>
                <td>
                  <p><?php echo $model['mobile_number']; ?></p>
                </td>
                <td>
                  <p><i class="fa fa-phone" aria-hidden="true"></i> Emergency Contact Number</p>
                </td>
                <td>
                  <p><?php echo $model['emergency_contact_number']; ?></p>
                </td>

              </tr>

              <tr>
                <td>
                  <p><i class="fa fa-envelope" aria-hidden="true"></i> Email Id</p>
                </td>
                <td>
                  <p><?php echo $model['email'] ? $model['email'] : ''; ?></p>
                </td>
                <td>
                  <p><i class="fa fa-bandcamp" aria-hidden="true"></i> Designation</p>
                </td>
                <td>
                  <p><?php echo \app\components\Helper::getDesignation($model['designation']); ?></p>
                </td>
              </tr>
              <tr>
                <td>
                  <p><i class="fa fa-calendar-o" aria-hidden="true"></i> Joining Date</p>
                </td>
                <td>
                  <p><?php echo date('d-m-Y', strtotime($model['joining_date'])); ?></p>
                </td>
                <td>
                  <p><i class="fa fa-calendar-o" aria-hidden="true"></i> Probation Date</p>
                </td>
                <td>
                  <p><?php echo date('d-m-Y', strtotime($model['probation_period_date'])); ?></p>
                </td>
              </tr>
              <tr>
                <td>
                  <p><i class="fa fa-money" aria-hidden="true"></i> Salary</p>
                </td>
                <td>
                  <p><?php echo $model['basic_salary'] ? $model['basic_salary'] : ''; ?></p>
                </td>
                <td>
                  <p><i class="fa fa-id-card" aria-hidden="true"></i> Class Taken</p>
                </td>
                <td>
                  <p><?php echo \app\components\Helper::getGradeInfo($model['class_taken']); ?></p>
                </td>
              </tr>
              <tr>
                <td>
                  <p><i class="fa fa-telegram" aria-hidden="true"></i> Employee Status</p>
                </td>
                <td>
                  <p><?php echo isset($model['status']) ? ($employeeStatusList[$model['status']]) : ''; ?></p>
                </td>
                <td>
                  <p><i class="fa fa-phone" aria-hidden="true"></i> Relieving Date</p>
                </td>
                <td>
                  <p><?php echo isset($model['relieving_date']) ? date('d-m-Y', strtotime($model['relieving_date'])) : ''; ?></p>
                </td>

              </tr>
              <tr>
                <td>
                  <p><i class="fa fa-map" aria-hidden="true"></i> Address</p>
                </td>
                <td>
                  <p><?php echo ucfirst($model['street']) . ', ' . ucfirst($model['city']) . ' - ' . $model['pincode']; ?></p>
                </td>
                <td>
                  <p><i class="fa fa-address-card-o" aria-hidden="true"></i> Bank Account Number</p>
                </td>
                <td>
                  <p><?php echo $model['account_number']; ?></p>
                </td>

              </tr>
              <tr>
                <td>
                  <p><i class="fa fa-address-card-o" aria-hidden="true"></i> Bank Name & Branch</p>
                </td>
                <td>
                  <p><?php echo ucfirst($model['bank_name']) . '(' . ucfirst($model['branch_name']) . ')'; ?></p>
                </td>
                <td>
                  <p><i class="fa fa-tags" aria-hidden="true"></i> IFS Code </p>
                </td>
                <td>
                  <p><?php echo $model['ifs_code']; ?></p>
                </td>

              </tr>

            </tbody>
          </table>

          <div class="col-md-12 text-right add-label" style="padding-top: 12px">
            <?=
            Html::a(Yii::t('app', ' {modelClass}', [
              'modelClass' => 'Salary Payment',
            ]), ['employees/salary-payment', 'id' => $model['id']], ['class' => 'btn btn-success', 'id' => 'salaryPayment']);
            ?>

          </div>
          <h1 class="justify-tab" style="font-weight:bold">Overall Salary History</h1>
          <table class="table table-striped" style="width:100%">
            <thead>
              <tr>
                <th>S.No</th>
                <th>Date</th>
                <th>Payment Mode</th>
                <th>Salary</th>
                <th>Remarks</th>
              </tr>
            </thead>
            <tbody class="paymentitem">
              <?php
              if (!empty($employeeSalaryData)) {
                // pr($employeeSalaryData);
                foreach ($employeeSalaryData as $key => $historyData) {
              ?>
                  <tr>
                    <td><?php echo $key + 1; ?></td>
                    <td><?php echo date('d-m-Y', strtotime($historyData['transaction_date'])); ?></td>
                    <td> <?php echo $paymentModeList[$historyData['payment_mode']]; ?></td>
                    <td><span style='font-family:Arial; font-weight:bold;'>&#x20b9;</span> <?php echo number_format((float) $historyData['total_amount'], 2, '.', ''); ?></td>
                    <td><?php echo ucfirst($historyData['remarks']); ?></td>

                  </tr>
              <?php }
              } ?>
            </tbody>

          </table>

        </div>
        <div class="tab-pane  quotes" id="quotation">
          <div class="box-body table-responsive">
            <div class="panel-body ">
              <div class="col-md-10 "></div>
              <div class="col-md-2 text-right add-label" style="padding-top: 12px">
                <?=
                Html::a(Yii::t('app', ' {modelClass}', [
                  'modelClass' => 'Update Salary',
                ]), ['employees/update-salary', 'id' => $model['id']], ['class' => 'btn btn-success', 'id' => 'salaryrevised']);
                ?>

              </div>
              <table class="table table-striped" style="width:100%">
                <thead>
                  <tr>
                    <th>S.No</th>
                    <th>Date</th>
                    <th>Last Updated Salary</th>
                    <th>Current Salary</th>
                    <th>Remarks</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  if (!empty($salaryInfo)) {
                    foreach ($salaryInfo as $key => $historyData) {
                  ?>
                      <tr>
                        <td><?php echo $key + 1; ?></td>
                        <td><?php echo $historyData['salary_updated_date']; ?></td>
                        <td><span style='font-family:Arial; font-weight:bold;'>&#x20b9;</span> <?php echo number_format((float) $historyData['last_updated_salary'], 2, '.', ''); ?></td>
                        <td><span style='font-family:Arial; font-weight:bold;'>&#x20b9;</span> <?php echo number_format((float) $historyData['current_salary'], 2, '.', ''); ?></td>
                        <td><?php echo ucfirst($historyData['remarks']); ?></td>

                      </tr>
                  <?php }
                  } ?>
                </tbody>

              </table>
            </div>



          </div>
        </div>
      </div>
      <?php
      $this->registerJs("$(function() {
   $('#salaryPayment').click(function(e) {
     e.preventDefault();
     $('#update').modal('show').find('#modalupdate')
     .load($(this).attr('href'));
   });
   

});");
      ?>

      <?php
      $this->registerJs("$(function() {
   $('#salaryrevised').click(function(e) {
     e.preventDefault();
     $('#salaryrevisedPayment').modal('show').find('#modalupdatesalaryrevisedPayment')
     .load($(this).attr('href'));
   });
   

});");
      ?>

      <?php
      $js = <<< JS
$(document).ready(function(){
    
   var url_parts = location.href.split('#');
        
        
    var last_segment = url_parts[url_parts.length-1];
    if(url_parts.length==2) {
        try {
            $('.nav-tabs #summarytab').removeClass('active');
            $('.tab-content #summary').removeClass('active');
            $('.tab-content #'+last_segment).addClass('active');
            $('.nav-tabs #'+last_segment+'tab').addClass('active');
         } catch (e) {
            $('.nav-tabs #summarytab').addClass('active');
         }   
    }
            
});
JS;
      $this->registerJs($js);
      ?>