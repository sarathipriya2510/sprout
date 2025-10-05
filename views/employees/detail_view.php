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

    .table>tbody>tr>td {
        font-size: 15px;
        font-weight: 600;
        padding: 10px 21px 21px 21px;
    }

    .employee-card {
        background: #ffffff;
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid #dee2e6;
        box-shadow: 0px 6px 20px rgba(0, 0, 0, 0.15);
        padding: 30px;
        margin: auto;
        /* max-width: 900px; */
    }

    .card-header {
        background: #1E3A8A;
        color: #ffffff;
        font-size: 22px;
        font-weight: 600;
        padding: 18px;
        text-align: center;
        border-radius: 10px 10px 0 0;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .custom-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    .custom-table th,
    .custom-table td {
        padding: 16px 24px;
        font-size: 16px;
        vertical-align: middle;
        border-bottom: 1px solid #dee2e6;
    }

    .custom-table tbody tr:nth-child(even) {
        background: #f8f9fa;
    }

    .custom-table tbody tr:hover {
        background: #e9ecef;
        transition: 0.3s ease-in-out;
    }

    .icon-label {
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 10px;
        color: #333;
    }

    .icon-label i {
        color: #1d3557;
        font-size: 18px;
    }

    .text-highlight {
        font-weight: 600;
        color: #007bff;
    }

    .text-success {
        color: #28a745;
    }

    .text-danger {
        color: #dc3545;
    }

    .text-warning {
        color: #ffc107;
    }

    .table-row {
        display: flex;
        justify-content: space-between;
        padding: 14px 0;
        border-bottom: 1px solid #dee2e6;
    }

    .shadow-box {
        background: #f4f6f9;
        padding: 16px;
        border-radius: 8px;
        border-left: 5px solid #457b9d;
    }
</style>

<style>
    .card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        padding: 15px 20px;
        width: 237px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .card-title {
        font-size: 16px;
        font-weight: 600;
        color: #333;
    }

    .status-text {
        font-size: 16px;
        font-weight: 700;
        margin-left: 10px;
        color: #4CAF50;
    }

    .toggle-switch {
        position: relative;
        width: 50px;
        height: 25px;
    }

    .toggle-switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #ccc;
        transition: .4s;
        border-radius: 34px;
    }

    .slider:before {
        position: absolute;
        content: "";
        height: 19px;
        width: 19px;
        left: 3px;
        bottom: 3px;
        background-color: white;
        transition: .4s;
        border-radius: 50%;
        top: 4px;
    }

    input:checked+.slider {
        background-color: #4CAF50;
    }

    input:checked+.slider:before {
        transform: translateX(25px);
    }
</style>

<div class="row">
    <div id="tabsAlignments" class="col-lg-12 col-12 layout-spacing">
        <div class="statbox widget box box-shadow">


            <ul class="nav nav-tabs mb-3 mt-3 nav-fill" role="tablist">
                <li class="active nav-item" id="summarytab">
                    <a class="nav-link active" id="justify-home-tab" data-toggle="tab" href="#summary" role="tab" aria-controls="justify-home" aria-selected="true"><span style="text-align:center">Overview</span></a>

                <li id="quotationtab" class="nav-item">
                    <a class="nav-link" id="justify-profile-tab" data-toggle="tab" href="#quotation" role="tab" aria-controls="justify-profile" aria-selected="false"><span style="text-align:center">Salary Revision</span></a>
            </ul>
            <div class="tab-content">
                <div class="tab-pane summary active" id="summary">



                    <div class="employee-card">
                        <div class="card-header">
                            <i class="fa fa-user"></i> Staff Name : <?php echo ucfirst($model['employee_name']); ?>
                        </div>

                        <table class="table custom-table">
                            <tbody>
                                <tr>
                                    <td class="icon-label"><i class="fa fa-calendar"></i> Joining Date</td>
                                    <td><?= date('d-m-Y', strtotime($model['joining_date'])); ?></td>
                                    <td class="icon-label"><i class="fa fa-address-book-o"></i> Employee ID</td>
                                    <td><?= $model['employee_id']; ?></td>
                                </tr>
                                <tr>
                                    <td class="icon-label"><i class="fa fa-genderless"></i> Gender</td>
                                    <td><?= $genderList[$model['gender']]; ?></td>
                                    <td class="icon-label"><i class="fa fa-calendar-o"></i> Date of Birth</td>
                                    <td><?= date('d-m-Y', strtotime($model['date_of_birth'])); ?></td>
                                </tr>
                                <tr>
                                    <td class="icon-label"><i class="fa fa-phone"></i> Contact Number</td>
                                    <td><?= $model['mobile_number']; ?></td>
                                    <td class="icon-label"><i class="fa fa-phone"></i> Emergency Contact</td>
                                    <td><?= $model['emergency_contact_number']; ?></td>
                                </tr>
                                <tr>
                                    <td class="icon-label"><i class="fa fa-envelope"></i> Email</td>
                                    <td><?= $model['email'] ?: '-'; ?></td>
                                    <td class="icon-label"><i class="fa fa-bandcamp"></i> Designation</td>
                                    <td><?= \app\components\Helper::getDesignation($model['designation']); ?></td>
                                </tr>
                                <tr>
                                    <td class="icon-label"><i class="fa fa-calendar-o"></i> Probation Date</td>
                                    <td><?= date('d-m-Y', strtotime($model['probation_period_date'])); ?></td>
                                    <td class="icon-label"><i class="fa fa-money"></i> Salary</td>
                                    <td>&#8377; <?= number_format($model['basic_salary'], 2); ?></td>
                                </tr>
                                <tr>
                                    <td class="icon-label"><i class="fa fa-id-card"></i> Class Taken</td>
                                    <td><?= \app\components\Helper::getGradeInfo($model['class_taken']); ?></td>
                                    <td class="icon-label"><i class="fa fa-telegram"></i> Employee Status</td>
                                    <td><?= isset($model['status']) ? $employeeStatusList[$model['status']] : '-'; ?></td>
                                </tr>
                                <tr>
                                    <td class="icon-label"><i class="fa fa-phone"></i> Relieving Date</td>
                                    <td><?= isset($model['relieving_date']) ? date('d-m-Y', strtotime($model['relieving_date'])) : '-'; ?></td>
                                    <td class="icon-label"><i class="fa fa-map"></i> Address</td>
                                    <td><?= ucfirst($model['street']) . ', <br>' . ucfirst($model['city']) . ' - ' . $model['pincode']; ?></td>
                                </tr>
                                <tr>
                                    <td class="icon-label"><i class="fa fa-address-card-o"></i> Bank Account</td>
                                    <td><?= $model['account_number']; ?></td>
                                    <td class="icon-label"><i class="fa fa-bank"></i> Bank Name & Branch</td>
                                    <td><?= ucfirst($model['bank_name']) . ' (' . ucfirst($model['branch_name']) . ')'; ?></td>
                                </tr>
                                <tr>
                                    <td class="icon-label"><i class="fa fa-tags"></i> IFSC Code</td>
                                    <td><?= $model['ifs_code']; ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div><br>
                    <div class="row">
                        <div class="col-md-6"></div>

                        <div class="col-md-4" style="padding-top:0px">
                            <div class="card">
                                <div class="card-title"> App User</div>
                                <div style="display:flex; align-items:center;">
                                    <label class="toggle-switch">
                                        <input type="checkbox" id="cardToggle" onchange="updateStatusText(this)">
                                        <!-- <input type="checkbox" id="cardToggle"  > -->
                                        <span class="slider"></span>
                                    </label>
                                    <span class="status-text" id="statusText">Disable</span>
                                </div>
                            </div>

                        </div>
                        <div class="col-md-2" style="padding-top:13px">
                            <?=
                            Html::a(Yii::t('app', ' {modelClass}', [
                                'modelClass' => 'Release Salary',
                            ]), ['employees/salary-payment', 'id' => $model['id']], ['class' => 'btn btn-success', 'id' => 'salaryPayment']);
                            ?>

                        </div>
                    </div>
                    <h1 class="justify-tab" style="font-weight:bold"> Salary History</h1>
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
                                    'modelClass' => 'Revised Salary',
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
                                                <td><?php echo isset($historyData['remarks']) ? ucfirst($historyData['remarks']) : '-'; ?></td>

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

            <script src="<?php echo $domainUrl . 'web/lib/js/jquery.min.js' ?>" type="text/javascript"></script>

            <script>
                var apiUrl = "<?php echo $domainUrl . 'employees-api/'; ?>";
                const checkStatus = <?php echo $checkEnableStatus; ?>;
                const statusText = document.getElementById("statusText");
                statusText.textContent = checkStatus === 1 ? "Active" : "Disable";
                document.getElementById("cardToggle").checked = checkStatus === 1;
                console.log('checkStatus--', checkStatus);
                if (checkStatus == 0) {
                    statusText.style.color = '#f44336';

                } else {

                    statusText.style.color = '#4CAF50';
                }


                function updateStatusText(toggle) {
                    const text = document.getElementById('statusText');
                    if (toggle.checked) {
                        text.textContent = 'Active';
                        text.style.color = '#4CAF50';
                    } else {
                        text.textContent = 'Disable';
                        text.style.color = '#f44336';
                    }
                }


                document.getElementById("cardToggle").addEventListener("change", function() {
                    const isChecked = this.checked;
                    const statusText = document.getElementById("statusText");
                    statusText.textContent = isChecked ? "Active" : "Disable";

                    // AJAX call
                    fetch(apiUrl + 'enable-appuser', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest' // if you're using Yii2
                            },
                            body: JSON.stringify({
                                status: isChecked ? 1 : 0,
                                id: <?php echo $model['id'] ?>
                            })
                        })
                        .then(response => response.json())
                        .then(data => {
                            console.log('Response:', data);
                            // Optionally show toast or success message
                        })
                        .catch(error => {
                            console.error('Error:', error);
                        });
                });
            </script>