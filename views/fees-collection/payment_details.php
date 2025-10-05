<?php


use yii\helpers\Html;
use app\models\Transaction;
use yii\data\ActiveDataProvider;
use yii\helpers\ArrayHelper;
use yii\bootstrap\Modal;

$this->params['breadcrumbs'][] = ['label' => 'Student Fees Details', 'url' => ['index']];
// pr($model);
$this->params['breadcrumbs'][] = ucfirst($studentInfo['first_name']) . ' ' . ucfirst($studentInfo['last_name']);
$currentDate = date('d-m-Y');
?>

<link href="<?php echo $domainUrl . 'web/lib/css/main.css'; ?>" rel="stylesheet" type="text/css" />
<style>
  .feesHead {
    font-size: 23px;
    font-weight: bold;
    color: #8f8d8d !important;
    text-decoration: underline;
  }

  .table>thead>tr>th {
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

  .status {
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

  <table class="table">

    <tbody>
      <tr>

        <td></td>

      </tr>

      <tr>

        <td rowspan="3"><img width='70%' src='<?php echo $studentPhoto; ?>'></td>
        <td>Student Name</td>
        <td><?php echo ucfirst($studentInfo['first_name']) . ' ' . ucfirst($studentInfo['last_name']); ?></td>
        <td> Class & Section</td>
        <td><?php echo \app\components\Helper::getGradeInfo($studentInfo['class']); ?> - (<?php echo ucfirst($studentInfo['section']); ?>)</td>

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
        <td><?php echo $studentInfo['roll_no']; ?></td>
      </tr>

    </tbody>
  </table>
</div>
<div class="row">

  <div class="col-md-12 feesHead">
    Fees Payment Details
  </div>

</div>
<br>
<div class="row">
  <table class="table table-striped" style="width:100%">
    <thead>
      <tr>
        <th>Fees Type</th>
        <th>Due Date</th>
        <th>Status</th>
        <th>Amount</th>
        <th>Fine</th>
        <th>Discount</th>
        <th>Paid</th>
        <th>Balance</th>
        <th class="no-content">Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php
      if (!empty($paymentList)) {
        foreach ($paymentList as $key => $paymentData) {
      ?>
          <tr>
            <td><?php echo $paymentData['feesGroup']; ?></td>
            <td><?php echo $paymentData['dueDate']; ?></td>
            <td>
              <?php if ($paymentData['balanceAmount'] == 0) { ?>
                <span class="status" style='background-color:#66aa18 !important; font-weight:bold'>Paid</span>
            </td>
          <?php } else if ($paymentData['balanceAmount'] < $paymentData['amount']) { ?>
            <span class="status" style='background-color:#ff9801 !important; font-weight:bold'>Partial</span></td>
          <?php } else { ?>
            <span class="status" style='background-color:#e91e63 !important; font-weight:bold'>Unpaid</span></td>
          <?php } ?>
          <td><span style='font-family:Arial; font-weight:bold;'>&#x20b9;</span> <?php echo number_format((float) $paymentData['amount'], 2, '.', ''); ?></td>
          <td><span style='font-family:Arial; font-weight:bold;'>&#x20b9;</span> <?php echo number_format((float) $paymentData['fineAmount'], 2, '.', ''); ?></td>
          <td><span style='font-family:Arial; font-weight:bold;'>&#x20b9;</span> <?php echo number_format((float) $paymentData['discount'], 2, '.', ''); ?></td>
          <td><span style='font-family:Arial; font-weight:bold;'>&#x20b9;</span> <?php echo number_format((float) $paymentData['paidAmount'], 2, '.', ''); ?></td>
          <td><span style='font-family:Arial; font-weight:bold;'>&#x20b9;</span> <?php echo number_format((float) $paymentData['balanceAmount'], 2, '.', ''); ?></td>
          <td data-id="<?php echo $paymentData['feesType']; ?>" class="skip-export" style="width:100px; text-align:center;">
            <a data-toggle="modal" data-target="#create-payment" class="glyphicon glyphicon-plus icons createPayment" value="<?php echo $paymentData['feesType']; ?>"></a>
            <a class="glyphicon glyphicon-print icons print-item" href="<?php echo $domainUrl . 'fees-collection/print?id=' . $paymentData['feesType'] ?>"></a>
          </td>
          </tr>
      <?php }
      } ?>
    </tbody>

  </table>
</div>
<div class="modal fade" style="top:150px" id="create-payment" tabindex="-1" role="dialog" aria-labelledby="editContactModalTitle" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Add Payment</h4>
      </div>
      <div class="modal-body">
        <i class="flaticon-cancel-12 close" data-dismiss="modal"></i>
        <div class="add-contact-box">
          <div class="add-contact-content">
            <form id="editContactModalTitle">
              <input type="hidden" name="feesType" id="fees_type">
              <input type="hidden" name="studentId" id="student_id">
              <input type="hidden" name="gradeId" id="grade_id">
              <div class="row">
                <div class="col-md-3">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Date <span class="required" style="color:red">*</span></label>
                    <i class="flaticon-user-11"></i>
                    <input id="basicFlatpickr1" value="<?php echo $currentDate ?>" name="paymentDate" class="form-control flatpickr flatpickr-input active" type="text" placeholder="Select Date..">
                    <span> &nbsp;</span>
                    <h5 class="error-msg1 hide text-danger" id="err1" style="font-size: 11px;"> </h5>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Amount <span class="required" style="color:red">*</span></label>
                    <i class="flaticon-user-11"></i>
                    <input type="text" id="amount" name="amount" class="form-control" placeholder="0.00">
                    <span> &nbsp;</span>
                    <h5 class="error-msg2 hide text-danger" id="err2" style="font-size: 11px;"> </h5>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Discount </label>
                    <i class="flaticon-user-11"></i>
                    <input type="text" id="discount" name="discount" class="form-control" placeholder="0.00">
                    <span> &nbsp;</span>
                  </div>
                </div>

              </div>
              <div class="row">
                <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Fine </label>
                    <i class="flaticon-user-11"></i>
                    <input type="text" id="fine_amount" name="fineAmount" class="form-control" placeholder="0.00">
                    <span> &nbsp;</span>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Payment Mode<span class="required" style="color:red"> *</span></label>
                    <i class="flaticon-user-11"></i>
                    <select class="selectpicker show-menu-arrow" id="payment_mode" name="paymentMode" data-style="form-control" data-live-search="true">
                      <option value="">Please select </option>
                      <?php

                      foreach ($paymentMode as $key3 => $paymentModeValue) {

                      ?>
                        <option value="<?php echo $key3; ?>"><?php echo $paymentModeValue; ?></option>
                      <?php } ?>
                    </select>
                    <span> &nbsp;</span>
                    <h5 class="error-msg3 hide text-danger" id="err3" style="font-size: 11px;"> </h5>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Bank Name </label>
                    <i class="flaticon-user-11"></i>
                    <input type="text" id="bank_name" name="bankName" class="form-control" placeholder="Enter Bank Name">
                    <span> &nbsp;</span>
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Payment Reference Number </label>
                    <i class="flaticon-user-11"></i>
                    <input type="text" id="reference_number" name="referenceNumber" class="form-control" placeholder="Enter Reference Number">
                    <span> &nbsp;</span>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="contact-email" style="padding-top: 0px;">
                    <label>Description </label>
                    <i class="flaticon-mail-26"></i>
                    <textArea id="description" name="description" class="form-control" placeholder="Enter Description"></textArea>
                    <span class="validation-text"></span>
                  </div>
                </div>
              </div>
          </div>
        </div>
      </div>
      <div class="modal-footer" style="border-top: 0 none;">
        <input class="btn payment-create" type="submit" id="btn-add" style="background-color: #4361ee;color: #fff;font-weight: 600;border: 1px solid #4361ee;padding: 10px 25px;" value="Submit">
        <button class="btn" data-dismiss="modal" style="margin-top:5px;"> <i class="flaticon-delete-1"></i> Discard</button>
        </form>
      </div>
    </div>
  </div>
</div>
</div>
<script src="<?php echo $domainUrl . 'web/lib/js/jquery.min.js' ?>" type="text/javascript"></script>



<script>
  var url = "<?php echo $domainUrl . 'fees-collection/'; ?>";
  var apiUrl = "<?php echo $domainUrl . 'fees-collection-api/'; ?>";
  $(document).ready(function() {

    $("#payment_mode").selectpicker({
      'noneSelectedText': 'Please select'
    });
    $(document).on('shown.bs.modal', '.modal', function() {
      $("#create-payment").find("input[name='amount']").val('');
      $("#create-payment").find("input[name='discount']").val('');
      $("#create-payment").find("input[name='fineAmount']").val('');
      $("#create-payment").find("textarea[name='description']").val('');
      $("#payment_mode").val(null).trigger('change');
      $('.text-danger').hide();
    });
    var form_action = $("#create-payment").find("form").attr("action");
    var amount = $("#create-payment").find("input[name='amount']").val();
    var discount = $("#create-payment").find("input[name='discount']").val();
    var fineAmount = $("#create-payment").find("input[name='fineAmount']").val();
    var description = $("#create-payment").find("textarea[name='description']").val();

    /* Create new Item */

    /* Remove Item */
    $("body").on("click", ".remove-item", function() {
      var id = $(this).parent("td").data('id');
      var c_obj = $(this).parents("tr");
      swal({
        title: 'Are you sure?',
        text: "You want to delete the data!",
        showCancelButton: true,
        confirmButtonText: 'Delete',
        padding: '2em'
      }).then(function(result) {
        if (result.value) {
          $.ajax({
            dataType: 'json',
            type: 'POST',
            url: apiUrl + 'delete-grade',
            data: {
              id: id
            },
            beforeSend: function() {
              $.blockUI({
                message: 'Please Wait',
                fadeIn: 800,
                overlayCSS: {
                  backgroundColor: '#1b2024',
                  opacity: 0.8,
                  zIndex: 1200,
                  cursor: 'wait'
                },
                css: {
                  border: 0,
                  color: '#fff',
                  zIndex: 1201,
                  padding: 0,
                  backgroundColor: 'transparent'
                },
              });
            },
            success: function(data) {
              $.blockUI({
                timeout: 1, //unblock after 2 seconds
              });
              c_obj.remove();
              location.reload(true);
              // getPageData();
              swal({
                text: "Grade Deleted Successfully!",
                type: 'success',
                padding: '2em'
              })
            },
            complete: function() {},

          });

        }
      })

    });


    /* Edit Item */
    $("body").on("click", ".createPayment", function() {
      // alert('ss');
      var feesType = $(this).parent("td").data('id');
      var studentId = <?= $_GET['id']; ?>;
      $("#create-payment").find("#fees_type").val(feesType);
      $("#create-payment").find("#student_id").val(studentId);


    });


    /* Updated new Item */
    function editvalidateform() {
      var date = $("#basicFlatpickr1").val();
      var amount = $("#create-payment").find("input[name='amount']").val();
      var paymentMode = $("#payment_mode").val();

      $('.text-danger').show();
      if (date == '') {
        $('#err1').removeClass("hide");
        $('#err1').html("Date cannot be blank.");
        return false;
      } else {
        $('#err1').addClass("hide");
      }

      if (amount == '') {
        $('#err2').removeClass("hide");
        $('#err2').html("Amount cannot be empty.");
        return false;
      } else {
        $('#err2').addClass("hide");
      }
      if (amount == 0 || !amount.match(/^[0-9]*([.,][0-9]+)?$/)) {
        $('#err2').removeClass("hide");
        $('#err2').html("Amount must be a number or float number.");
        return false;
      } else {
        $('#err2').addClass("hide");
      }

      if (paymentMode == '') {
        $('#err3').removeClass("hide");
        $('#err3').html("Please select payment mode.");
        return false;
      } else {
        $('#err3').addClass("hide");
      }
    }
    $(document).ready(function() {
      $("form#editContactModalTitle").on("submit", function(event) {
        // alert('ss');
        event.preventDefault();
        var validated = editvalidateform();
        if (validated == false) {
          event.preventDefault();
          return false;
        } else {
          var formValues = $(this).serialize();
          swal({
            title: 'Are you sure?',
            text: "You want to submit the data!",
            showCancelButton: true,
            confirmButtonText: 'Submit',
            padding: '2em'
          }).then(function(result) {
            if (result.value) {
              $.ajax({
                dataType: 'json',
                type: 'POST',
                url: apiUrl + 'create-payment',
                data: formValues,
                beforeSend: function() {
                  $.blockUI({
                    message: 'Please Wait',
                    fadeIn: 800,
                    overlayCSS: {
                      backgroundColor: '#1b2024',
                      opacity: 0.8,
                      zIndex: 1200,
                      cursor: 'wait'
                    },
                    css: {
                      border: 0,
                      color: '#fff',
                      zIndex: 1201,
                      padding: 0,
                      backgroundColor: 'transparent'
                    },
                  });
                },
                success: function(data) {
                  $.blockUI({
                    timeout: 1, //unblock after 2 seconds
                  });

                  //   getPageData();
                  $("#create-payment").modal('hide');
                  location.reload(true);
                  swal({
                    text: "Payment Created Successfully!",
                    type: 'success',
                    padding: '2em'
                  })
                },
                complete: function() {},
              });

            }
          })

        }
      });
    });

  });
</script>