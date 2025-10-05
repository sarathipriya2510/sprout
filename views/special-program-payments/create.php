<?php

use yii\widgets\ActiveForm;
use yii\helpers\Html;
use yii\web\View;
use yii\helpers\ArrayHelper;
use app\components\Helper;
use yii\bootstrap\Modal;
use yii\helpers\Url;

$currentDate = date('d-m-Y');
?>

<style>
  .btn {
    margin-top: 5px;
  }

  #error-message {
    color: #e7515a !important;
  }

  .iconpick {
    color: blue;
    top: 35px;
    left: 20px;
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
    color: #3b3f5c;
  }

  .period {
    margin-top: -16px;
    font-size: 12px;
    color: red;
    font-weight: 600;

  }

  .bootstrap-select:not([class*="span"]):not([class*="col-"]):not([class*="form-control"]):not(.input-group-btn) {
    width: 262px;
  }
</style>
<div class="customer-form form-vertical">
  <form id="addContactModalTitle">
    <div class="row hide" id="error-message">
      <div class="col-md-12 warning"></div>
    </div>
    <div class="row">
      <input type="hidden" name="academicYear" value="<?php echo $academicYearId; ?>">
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
          <label>Student Name <span class="required" style="color:red"> *</span></label>
          <i class="flaticon-user-11"></i>
          <select class="selectpicker show-menu-arrow" id="student_name" name="studentId" data-style="form-control" data-live-search="true" onchange="calc(this.id);">
            <option value="">Please select </option>
            <?php

            foreach ($studentsList as $key3 => $studentName) {

            ?>
              <option value="<?php echo $key3; ?>"><?php echo $studentName; ?></option>
            <?php } ?>
          </select>
          <span> &nbsp;</span>
          <h5 class="error-msg2 hide text-danger" id="err2" style="font-size: 11px;"> </h5>
        </div>
      </div>
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Program Name <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input type="text" id="program_name" readonly="true" name="programName" class="form-control" placeholder="Enter Program Name">
          <span> &nbsp;</span>
          <h5 class="error-msg3 hide text-danger" id="err3" style="font-size: 11px;"> </h5>
        </div>
      </div>
      <input type="hidden" value=" " id="program_id" name="programId">
      <input type="hidden" value=" " id="category" name="category">
    </div>
    <div class="row">
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Payment Mode<span class="required" style="color:red"> *</span></label>
          <i class="flaticon-user-11"></i>
          <select class="selectpicker show-menu-arrow" id="payment_mode" name="paymentMode" data-style="form-control" data-live-search="true">
            <option value="">Please select </option>
            <?php

            foreach ($paymentMode as $key2 => $paymentValue) {

            ?>
              <option value="<?php echo $key2; ?>"><?php echo $paymentValue; ?></option>
            <?php } ?>
          </select>
          <span> &nbsp;</span>
          <h5 class="error-msg4 hide text-danger" id="err4" style="font-size: 11px;"> </h5>
        </div>
      </div>
      <div class="col-md-3 bankAccount">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Bank Account <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <select class="selectpicker show-menu-arrow" id="bank_account" name="bankAccount" data-style="form-control" data-live-search="true">
            <option value="">Please select </option>
            <?php

            foreach ($allBankAccountList as $key3 => $bankAccount) {

            ?>
              <option value="<?php echo $key3; ?>"><?php echo $bankAccount; ?></option>
            <?php } ?>
          </select>
          <span> &nbsp;</span>
          <h5 class="error-msg5 hide text-danger" id="err5" style="font-size: 11px;"> </h5>
        </div>
      </div>
    </div>
    <div>&nbsp</div>
    <div class="col-md-12">
      <legend class="text-info"><small>Items</small></legend>
    </div>
    <div style="padding-left:15px">
      <input type="checkbox" id="availableAdmissionFees" name="availableAdmissionFees" value="0">
      <label for="vehicle1"> Available Admission Fees</label>
    </div>
    <br>

    <div class="row">
      <div class="col-md-3" id="monthname" style="font-weight:bold">Payment Month</div>
      <div class="col-md-2" style="font-weight:bold">Fees Amount</div>
      <div class="col-md-2" style="font-weight:bold">Total Amount</div>

    </div>
    <div id="products">
      <div id="invoice-details">
        <div class="row copyinvitems details after-add-more">
          <div class="control-group">


            <div class="col-md-3">
              <div class="period">
                <i class="glyphicon glyphicon-calendar fa fa-calendar iconpick"></i>&nbsp;
                <input type="text" name= "Invoice[paymentMonth][]" class="form-control form-control-1 input-sm datepick" data-url="<?php echo Url::toRoute("index"); ?>" value="<?php echo $selectedMonth; ?>">
              </div>
            </div>

            <div class="col-md-2"><input type="text" data-row="0" placeholder="0.00" id="feesAmount-0" class="form-control" name="Invoice[feesAmount][]" onchange="calc(this.id);"></div>
            <div class="col-md-2"><input type="text" data-row="0" class="form-control totalAmount" readOnly="true" placeholder="0.00" id="totalAmount-0" name="Invoice[totalAmount][]" onchange="calc(this.id);"></div>

          </div>
        </div>
      </div>
    </div>



    <div>&nbsp;</div>
    <div class="col-md-12">
      <legend class="text-info"><small></small></legend>
    </div>
    <div class="invoice-box">
      <div class="col-md-6"></div>
      <div class="col-md-6">
        <div class='col-md-12  padding-0'>
          <div style="font-weight:bold" class='col-md-3 col-xs-12 padding-0'>
            Subtotal
          </div>
          <div class='col-md-7 col-xs-12'>
            <input type="text" class="form-control subtotal" data-row="0" readOnly="true" placeholder="0.00" id="subtotal" name="subtotal" onchange="calc(this.id);">
          </div>
          <div style="font-weight:bold" class='col-md-3 col-xs-12 padding-0 discount'>
            Discount
          </div>
          <div class='col-md-7 col-xs-12 discount'>
            <input type="text" class="form-control discount" data-row="0" placeholder="0.00" id="discount" name="discount" onchange="calc(this.id);">
            <h5 class="error-msg3d hide text-danger" id="err3d" style="font-size: 11px;"> </h5>
          </div>

          <div style="font-weight:bold" class='col-md-3 col-xs-12 padding-0'>
            Grand Total
          </div>
          <div class='col-md-7 col-xs-12'>
            <input type="text" class="form-control grandtotal" data-row="0" readOnly="true" placeholder="0.00" id="grandtotal" name="grandtotal" onchange="calc(this.id);">
          </div>
        </div>
      </div>


    </div>
    <div>&nbsp;</div>
    <div class="modal-footer" style="border-top: 0 none;">
      <input type="hidden" name="previewid" id="buttonclickpreid">
      <input class="btn payment-create" type="submit" id="btn-add" style="background-color: #4361ee;color: #fff;font-weight: 600;border: 1px solid #4361ee;padding: 10px 25px;" value="Submit">
      <button class="btn payment-close" data-dismiss="modal" style="margin-top:5px;"> <i class="flaticon-delete-1"></i> Discard</button>
    </div>
  </form>
</div>



<script src="<?php echo $domainUrl . 'web/lib/js/jquery.min.js' ?>" type="text/javascript"></script>

<script>
  var url = "<?php echo $domainUrl . 'special-program-payments/'; ?>";
  var apiUrl = "<?php echo $domainUrl . 'special-program-payments-api/'; ?>";
  $(document).ready(function() {

    $('.datepick').datepicker({
      autoclose: true,
      minViewMode: 1,
      format: 'mm/yyyy'
    }).on('changeDate', function(selected) {
      startDate = new Date(selected.date.valueOf());
      startDate.setDate(startDate.getDate(new Date(selected.date.valueOf())));
      $('.to').datepicker('setStartDate', startDate);
    });

    $("#availableAdmissionFees").on("click", function() {
      var checkbox = document.getElementById('availableAdmissionFees');
      console.log('checkbox', checkbox.checked);
      if (checkbox.checked == true) {
        $("#availableAdmissionFees").val(1);
        $("#paymentMonth-0").val('Admission Fees');
        $("#monthname").html('Fees Type');

      } else {
        $("#availableAdmissionFees").val(0);
        $("#paymentMonth-0").val("");
        $("#monthname").html('Month Name');
      }

    });


    $(".bankAccount").hide();
    $('#basicFlatpickr1').datepicker({
      format: 'dd-mm-yyyy'
    });


    $("#student_name").selectpicker({
      'noneSelectedText': 'Please select'
    });

    $("#payment_mode").selectpicker({
      'noneSelectedText': 'Please select'
    });

    $("#bank_account").selectpicker({
      'noneSelectedText': 'Please select'
    });
    $(document).on('shown.bs.modal', '.modal', function() {
      // $('#printbtn').prop('disabled', true);
      $('.text-danger').hide();
    });


    function validateform() {
      var date = $("#basicFlatpickr").val();
      var studentName = $("#student_name").val();
      var programName = $("#program_name").val();
      var paymentMode = $("#payment_mode").val();
      var bankAccount = $("#bank_account").val();
      $('.text-danger').show();
      if (date == '') {
        $('#err1').removeClass("hide");
        $('#err1').html("Date cannot be empty.");
        return false;
      } else {
        $('#err1').addClass("hide");
      }
      if (studentName == '') {
        $('#err2').removeClass("hide");
        $('#err2').html("Please select student name.");
        return false;
      } else {
        $('#err2').addClass("hide");
      }

      if (programName == '') {
        $('#err3').removeClass("hide");
        $('#err3').html("Program name cannot be empty.");
        return false;
      } else {
        $('#err3').addClass("hide");
      }

      if (paymentMode == '') {
        $('#err4').removeClass("hide");
        $('#err4').html("Please select payment mode.");
        return false;
      } else {
        $('#err4').addClass("hide");
      }
      if (paymentMode == 2 || paymentMode == 3)
        if (bankAccount == '') {
          $('#err5').removeClass("hide");
          $('#err5').html("Please select bank account.");
          return false;
        } else {
          $('#err5').addClass("hide");
        }
    }
    var month = document.getElementsByName('Invoice[month][]');
    var feesAmount = document.getElementsByName('Invoice[feesAmount][]');
    var totalAmount = document.getElementsByName('Invoice[totalAmount][]');

    $("#error-message").removeClass("hide");
    for (k = 0; k < month.length; k++) {
      $(month[k]).removeClass("error-highlight");
      $(feesAmount[k]).removeClass("error-highlight");
      $(totalAmount[k]).removeClass("error-highlight");

    }
    for (i = 0; i < month.length; i++) {
      if ($("#month-" + [i]).val() == '') {
        $("#error-message").html("<p>Month cannot be empty</p>");
        $("#month-" + [i]).addClass("error-highlight");
        return false;
      } else if (feesAmount[i].value == 0) {
        $("#error-message").html("<p>Fees amount can not be 0 value</p>");
        $(feesAmount[i]).addClass("error-highlight");
        return false;
      } else if (!feesAmount[i].value.match(/^[0-9]*([.,][0-9]+)?$/)) {
        $("#error-message").html("<p>Fees amount must be a number or float number</p>");
        $(feesAmount[i]).addClass("error-highlight");
        return false;
      } else if (totalAmount[i].value == 0) {
        $("#error-message").html("<p>Total Amount cannot be 0 value</p>");
        $(totalAmount[i]).addClass("error-highlight");
        return false;
      } else if (!totalAmount[i].value.match(/^[0-9]*([.,][0-9]+)?$/)) {
        $("#error-message").html("<p>Total amount must be a number or float number</p>");
        $(totalAmount[i]).addClass("error-highlight");
        return false;
      }

      $("#error-message").addClass("hide");
    }
    $(document).ready(function() {
      $("form#addContactModalTitle").on("submit", function(event) {
        // alert('dd');
        event.preventDefault();
        var validated = validateform();
        if (validated == false) {
          event.preventDefault();
          return false;
        } else {
          var status = [];
          var checkboxes = document.getElementsByClassName('status');
          var i;
          for (i = 0; i < checkboxes.length; i++) {
            if (checkboxes[i].checked == true) {
              status[i] = checkboxes[i].value;
            } else {
              status[i] = 0;
            }
          }

          var notAttentedStatus = [];
          var notAttented = document.getElementsByClassName('notAttentedStatus');
          var j;
          for (j = 0; j < notAttented.length; j++) {
            if (notAttented[j].checked == true) {
              notAttentedStatus[j] = 0;
            } else {
              notAttentedStatus[j] = notAttented[j].value;
            }
          }
          var courseStatusArray = status;
          $('#status').val(courseStatusArray);
          var notAttentedStatusArray = notAttentedStatus;
          $('#notAttentedStatus').val(notAttentedStatusArray);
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

                  $("#modal").modal('hide');
                  swal({
                    text: "Payment Created Successfully!",
                    type: 'success',
                    padding: '2em'
                  }).then(function(result) {
                    if (result.value) {
                      location.reload(true);
                    }
                  })
                },
                complete: function() {},
              });

            }
          })

        }
      });
    });

    $(".payment-close").click(function(e) {
      location.reload(true);
    });


    $("#student_name").on("change", function() {
      var studentId = $(this).val();
      $.ajax({
        url: apiUrl + 'get-special-program-category',
        data: {
          'studentId': studentId
        },
        type: 'POST',
        success: function(response) {
          var data = JSON.parse(response);
          var specialProgramName = data[0];
          var specialProgramId = data[1];
          var specialProgramCategory = data[2];
          $('#program_name').val(specialProgramName);
          $('#program_id').val(specialProgramId);
          $('#category').val(specialProgramCategory);
        },
        error: function(error) {
          console.log(error);
        }
      });




    });
  });
</script>
<script>
  function calc(id) {
    var idPosition = id.split('-');
    console.log('idPosition', idPosition);
    var subTotal = 0;
    var subTotal1 = 0;
    var category = $("#category").val();
    var feesAmount = Number($("#feesAmount-" + idPosition[1]).val()).toFixed(2);
    $("#feesAmount-" + idPosition[1]).val(feesAmount);
    $("#totalAmount-" + idPosition[1]).val(feesAmount);
    var status = document.getElementById('status-' + idPosition[1]);
    var notAttentedStatus = document.getElementById('notAttentedStatus-' + idPosition[1]);
    console.log('status', status);
    console.log('notAttentedStatus', notAttentedStatus);
    $("#status-" + idPosition[1]).val(feesAmount);
    $("#notAttentedStatus-" + idPosition[1]).val(feesAmount);
    if (status == null || notAttentedStatus == null) {
      $(".totalAmount").each(function() {
        if ($(this).val() != 0) {
          subTotal += parseFloat($(this).val());
        }
      });
      var subTotalFormatted = Number(subTotal).toFixed(2);
      var subTotalAmount = isNaN(subTotalFormatted) ? '0.00' : subTotalFormatted;
    } else {
      if (status.checked == true) {
        var finalFeesAmount = $("#feesAmount-" + idPosition[1]).val();
      } else {
        var finalFeesAmount = 0;
      }
      if (notAttentedStatus.checked == true) {
        $('#status-' + idPosition[1]).attr('disabled', true);
        document.getElementById('status-' + idPosition[1]).checked = false;
        var finalFeesAmount = 0;
      } else {
        $('#status-' + idPosition[1]).attr('disabled', false);
        document.getElementById('status-' + idPosition[1]).checked = true;
        var finalFeesAmount = $("#feesAmount-" + idPosition[1]).val();
      }

      var finalFeesAmount = Number(finalFeesAmount).toFixed(2);
      $("#feesAmount-" + idPosition[1]).val(finalFeesAmount);
      $("#totalAmount-" + idPosition[1]).val(finalFeesAmount);
      $(".totalAmount").each(function() {
        if ($(this).val() != 0) {
          subTotal += parseFloat($(this).val());
        }
      });
      var subTotalFormatted = Number(subTotal).toFixed(2);
      var subTotalAmount = isNaN(subTotalFormatted) ? '0.00' : subTotalFormatted;
    }
    $("#subtotal").val(subTotalAmount);
    var discount = Number($("#discount").val()).toFixed(2);
    if (discount == 0 || discount > subTotal) {
      var discount = null;
      $("#discount").val(discount);
    } else {
      var discount = Number($("#discount").val()).toFixed(2);
      $("#discount").val(discount);
    }

    if (discount == null) {
      var discountAmount = '0.00';
    } else {
      var discountAmount = $("#discount").val();
    }

    var totamntbeforeDiscount = parseFloat(subTotalAmount) - parseFloat(discountAmount);
    var finalTotalAmount = Number(totamntbeforeDiscount).toFixed(2);
    var grandTotal = isNaN(finalTotalAmount) ? '0.00' : finalTotalAmount;
    $("#grandtotal").val(grandTotal);
  }


  $('body').on('click', '.remove', function() {
    $(this).parents('.control-group').parent().remove();
    calc('remove');

  });
</script>
<script>
  $("#payment_mode").on("change", function() {
    var paymentMode = $(this).val();
    if (paymentMode == 2 || paymentMode == 3 || paymentMode == 4) {
      $(".bankAccount").show();
    } else {
      $(".bankAccount").hide();
    }
  });
</script>