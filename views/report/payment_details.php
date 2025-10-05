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

$this->params['breadcrumbs'][] = 'Payment Details';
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

    #detailviewButton {
        height: 30px;
        width: 100px;
        border-radius: 10px;
        background-color: #ff208b !important;
        font-size: 13px;
        font-weight: bold;
        color: white;
        border-color: #ff208b !important;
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

    .feestype {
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
        margin-top: 7px;
    }

    .search-container {
        background: #d8d5cd;
        border-radius: 10px;
        color: red;
        margin-top: 10px;

    }

    .period {
        margin-top: 2px;
        font-size: 12px;
        color: red;
        font-weight: 600;
    }

    .downloadstyle {
        font-size: 12px;
        font-weight: bold;
    }

    .searchbutton {
        margin-top: 30px;
    }

    .widget-title1 {
        font-size: 15px;
        font-weight: bold;
    }

    .widget.widget-info {
        background-color: #979112 !important;
    }

    .widget-infos {
        background-color: #7a7e07;
        font-weight: bold;
        text-align: center;
    }

    .widget-infos1 {
        background-color: #1e0545;
        font-weight: bold;
        text-align: center;
    }

    .widget-infos2 {
        background-color: #8d2b1b;
        font-weight: bold;
        text-align: center;
    }
    .divbox{
     width:150px;
    }
</style>
<link href="<?php echo $domainUrl . 'web/lib/css/main.css'; ?>" rel="stylesheet" type="text/css" />
<link href=" <?php echo $domainUrl . 'web/lib/css/daterangepicker.css' ?>" rel="stylesheet" type="text/css">
<div class="row">
    <div class="col-md-6 text-left add-label" style="font-size: 25px">

        <i class="fa fa-users" aria-hidden="true"></i> Payment Details
    </div>

</div>

<div class="row">

    <div class="widget search-container">
        <div class="row">
            <div class="col-md-2 hide">
                <div class="period">Payment Month
                    <i class="glyphicon glyphicon-calendar fa fa-calendar iconpick" style="top: 35px;right: 80px;"></i>&nbsp;
                    <input type="text" class="form-control form-control-1 input-sm datepick" data-url="<?php echo Url::toRoute("payment-details"); ?>">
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
                                    'items' => $classNameList,
                                    'options' => ['prompt' => 'All', 'class' => ' from-control type'],
                                    'value' => $classId,
                                    'label' => 'Class Name',
                                    'labelOptions' => ['class' => 'form control-label', 'style' => 'color:red;font-size:12px;'],
                                ],

                            ],

                        ],

                    ]
                ]);
                ?>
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
                                    'items' => $feesTypeList,
                                    'options' => ['prompt' => 'All', 'class' => ' from-control feestype'],
                                    'value' => $feesType,
                                    'label' => 'Fees Type',
                                    'labelOptions' => ['class' => 'form control-label', 'style' => 'color:red;font-size:12px;'],
                                ],

                            ],

                        ],

                    ]
                ]);
                ?>
            </div>
            <div class="col-md-3">
                <?php
                echo FormGrid::widget([
                    'formName' => 'report',
                    'rows' => [
                        [
                            'attributes' => [

                                'paymentStatusId' => [
                                    'type' => Form::INPUT_DROPDOWN_LIST,
                                    'items' => $paymentStatusList,
                                    'options' => ['prompt' => 'All', 'class' => ' from-control feestype'],
                                    'value' => $paymentStatusId,
                                    'label' => 'Payment Status',
                                    'labelOptions' => ['class' => 'form control-label', 'style' => 'color:red;font-size:12px;'],
                                ],

                            ],

                        ],

                    ]
                ]);
                ?>
            </div>
            <div class="col-md-1">

                <?= Html::submitButton('Search', ['class' => 'btn btn-danger btnformat searchbutton', 'id' => 'searchdate']) ?>
            </div>
        </div><br>
        <div class="row">
            <div class="col-md-1 divbox">
                <div class="widget widget-infos widget-padding-sm">Total Amount
                    <div>
                        <?php echo $totalInvoiceAmount; ?>
                    </div>
                </div>
            </div>
            <div class="col-md-1 divbox">
                <div class="widget widget-infos widget-padding-sm">Paid Amount
                    <div>
                        <?php echo $totalPaidAmount; ?>
                    </div>
                </div>
            </div>
            <div class="col-md-1 divbox">
                <div class="widget widget-infos widget-padding-sm">NA Term Fees
                    <div>
                        <?php echo $totalNaFeesCategoryAmount; ?>
                    </div>
                </div>
            </div>

            <div class="col-md-1 divbox">
                <div class="widget widget-infos widget-padding-sm">Balance Amount
                    <div>
                        <?php if ($totalBalanceAmount > 0) {
                            echo $totalBalanceAmount;
                        } else {
                            echo " ";
                        } ?>
                    </div>
                </div>
            </div>

            <div class="col-md-1 divbox">
                <div class="widget widget-infos1 widget-padding-sm">Total Students
                    <div>
                        <?php echo $totalStudents; ?>
                    </div>
                </div>
            </div>
            <div class="col-md-1 divbox">
                <div class="widget widget-infos1 widget-padding-sm">Paid Students
                    <div>
                        <?php echo $paidStudents; ?>
                    </div>
                </div>
            </div>
            <div class="col-md-1 divbox">
                <div class="widget widget-infos1 widget-padding-sm">Unpaid Students
                    <div>
                        <?php echo $unpaidStudents; ?>
                    </div>
                </div>
            </div><div class="col-md-1 divbox">
                <div class="widget widget-infos1 widget-padding-sm">Partialy Paid Students
                    <div>
                        <?php echo $partiallyPaidStudents; ?>
                    </div>
                </div>
            </div>
            <div class="col-md-1 divbox">
                <div class="widget widget-infos2 widget-padding-sm">Discount
                    <div>
                        <?php echo $discountAmount; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-10"></div>
        <div class="col-md-2 text-right" style="padding-bottom:10px;">
            <a class="downloadstyle" href="<?php echo 'export-payment-details?academicYearId=' . $academicYearId . '&classId=' . $classId . '&feesType=' . $feesType; ?>"><i id="color" class="fa fa-file-excel-o"></i> Download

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
                            <th class="hide">Admission No</th>
                            <th>Student Name</th>
                            <th>Total Amount</th>
                            <th>Paid Amount</th>
                            <th>Balance Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (!empty($studentsArray)) {
                            // pr($studentsArray);
                            foreach ($studentsArray as $key => $studentData) {
                        ?>
                                <tr>
                                    <td><?php echo $key + 1; ?></td>
                                    <td class="hide"><?php echo isset($studentData['admissionNo']) ? $studentData['admissionNo'] : ''; ?></td>
                                    <td><?php echo isset($studentData['studentName']) ? $studentData['studentName'] : ''; ?> - (<span style="color:red;font-weight:bold;"><?php echo isset($studentData['className']) ? $studentData['className'] : ''; ?></span>)<br>
                                        <i class="fa fa-phone" aria-hidden="true"></i> <span style="color:blue;font-weight:bold;"><?php echo isset($studentData['contactNumber']) ? $studentData['contactNumber'] : ''; ?></span>
                                    </td>
                                    <td><?php echo isset($studentData['totalAmount']) ? $studentData['totalAmount'] : ''; ?></td>
                                    <td><span style="color:#083087;font-weight:bold;">Paid Amount : </span><?php echo isset($studentData['paidAmount']) ? $studentData['paidAmount'] : ''; ?><br>
                                        <span style="color:#e90b5b;font-weight:bold;">NA Term Fees : </span><?php echo isset($studentData['notAttentedFeesCategoryAmount']) ? $studentData['notAttentedFeesCategoryAmount'] : ''; ?><br>
                                          <span style="color:#e90b5b;font-weight:bold;">Discount : </span><?php echo isset($studentData['discount']) ? $studentData['discount'] : ''; ?>
                                    </td>
                                    <td>
                                        <?php if ($studentData['balanceAmount'] > 0) {
                                            echo isset($studentData['balanceAmount']) ? $studentData['balanceAmount'] : '';
                                        } else {
                                            echo ' ';
                                        } ?>
                                    </td>
                                    <td><?php if (isset($studentData['status']) &&$studentData['status'] == 'Paid') { ?>
                                            <span style="color:green;font-weight:bold;"><?php echo isset($studentData['status']) ? $studentData['status'] : ''; ?></span>
                                        <?php } else if (isset($studentData['status']) && $studentData['status'] == "Unpaid") { ?>
                                            <span style="color:red;font-weight:bold;"><?php echo isset($studentData['status']) ? $studentData['status'] : ''; ?></span>
                                        <?php } else { ?>
                                            <span style="color:orange;font-weight:bold;"><?php echo isset($studentData['status']) ? $studentData['status'] : ''; ?></span>
                                        <?php } ?>
                                    </td>
                                    <td data-id="<?php echo $studentData['courseId']; ?>" class="skip-export hide" style="width:100px; text-align:center;">
                                        <a class="glyphicon glyphicon-repeat icons view-item" href="<?php echo $domainUrl . 'report/get-payment-details?courseId=' . $studentData['courseId'] ?>"></a>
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
            }).on('changeDate', function(selected) {
                startDate = new Date(selected.date.valueOf());
                startDate.setDate(startDate.getDate(new Date(selected.date.valueOf())));
                $('.to').datepicker('setStartDate', startDate);
            });

            $('.to').datepicker({
                autoclose: true,
                minViewMode: 1,
                format: 'mm/yyyy'
            }).on('changeDate', function(selected) {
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
            $("#searchdate").click(function() {
                var url = $('.datepick').attr('data-url');
                var classId = $('.type').val();
                var feesType = $('.feestype').val();
                var paymentStatus = $('#report-paymentstatusid').val();
                location.href = url + '?classId=' + classId + '&feesType=' + feesType + '&paymentStatus=' +paymentStatus;



            });

        });
    </script>