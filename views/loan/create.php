<?php

use yii\widgets\ActiveForm;
use yii\helpers\Html;
use yii\web\View;
use yii\helpers\ArrayHelper;
use app\components\Helper;
use yii\bootstrap\Modal;

$currentDate = date('d-m-Y');
?>

<style>
  .btn {
    margin-top: 5px;
  }
</style>
<div class="customer-form form-vertical">
  <form id="addContactModalTitle">
     <input type="hidden" id="bankBalance">
  <input type="hidden" id="cashBalance">

    <div class="row">
    <div class="col-md-3">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Date <span class="required" style="color:red">*</span></label>
                    <i class="flaticon-user-11"></i>
                    <input id="basicFlatpickr1" value="<?php echo $currentDate ?>" name="date" class="form-control flatpickr flatpickr-input active" type="text" placeholder="Select Date..">
                    <span> &nbsp;</span>
                    <h5 class="error-msg1 hide text-danger" id="err1" style="font-size: 11px;"> </h5>
                  </div>
                </div>
                <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Party Name <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input type="hidden" name="partyId" value="<?php echo $model['party_id'];?>">
          <input type="text" value="<?php echo \app\components\Helper::getPartyName($model['party_id']);?>" readonly="true" id="party_name" name="partyName" class="form-control" placeholder="0.00">
          <span> &nbsp;</span>
         
        </div>
      </div>
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Loan Number </label>
          <i class="flaticon-user-11"></i>
          <input type="hidden" name="loanId" value="<?php echo $model['id'];?>">
          <input type="hidden" name="loanType" value="<?php echo $model['loan_type'];?>">
          <input type="text" value="<?php echo $model['loan_number'];?>" readonly="true" id="loan_number" name="loanNumber" class="form-control" placeholder="0.00">
          <span> &nbsp;</span>
         
        </div>
      </div>
      <div class="row">
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Loan Amount <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input type="text" value="<?php echo $model['total_amount'];?>" readonly="true" id="loan_amount" name="loanAmount" class="form-control" placeholder="0.00">
          <span> &nbsp;</span>
          
        </div>
      </div>
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Paid Amount <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input type="text" value="<?php echo $paidAmount;?>" readonly="true" id="paid_amount" name="paidAmount" class="form-control" placeholder="0.00">
          <span> &nbsp;</span>
         
        </div>
      </div>
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Balance Amount <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input type="text" value="<?php echo $balanceAmount;?>" readonly="true" id="balance_amount" name="balanceAmount" class="form-control" placeholder="0.00">
          <span> &nbsp;</span>
          
        </div>
      </div>
</div>
<div class="row">
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label> Payment Mode <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <select class="selectpicker show-menu-arrow" id="payment_mode" name="paymentMode" data-style="form-control" data-live-search="true">
            <option value="">Please select </option>
            <?php

            foreach ($paymentModes as $key2 => $paymentMode) {

            ?>
              <option value="<?php echo $key2; ?>"><?php echo $paymentMode; ?></option>
            <?php } ?>
          </select>
          <span> &nbsp;</span>
          <h5 class="error-msg3 hide text-danger" id="err3" style="font-size: 11px;"> </h5>
        </div>
      </div>
      <div class="col-md-4 bankAccount">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Bank Account <span class="required" style="color:red">*</span></label>
                    <i class="flaticon-user-11"></i>
                    <select class="selectpicker show-menu-arrow" id="bank_account" name="bankAccount" data-style="form-control" data-live-search="true">
                      <option value="">Please select </option>
                      <?php

                      foreach ($allBankAccountList as $key4 => $bankAccount) {

                      ?>
                        <option value="<?php echo $key4; ?>"><?php echo $bankAccount; ?></option>
                      <?php } ?>
                    </select>
                    <span> &nbsp;</span>
                    <h5 class="error-msg4 hide text-danger" id="err4" style="font-size: 11px;"> </h5>
                  </div>
                </div>
                <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Total Amount <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input type="text" id="total_amount" name="totalAmount" class="form-control" placeholder="0.00">
          <span> &nbsp;</span>
          <h5 class="error-msg5 hide text-danger" id="err5" style="font-size: 11px;"> </h5>
        </div>
      </div>
      <div class="row rpaymentRef"></div>
            <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Payment Reference Number</label>
                    <i class="flaticon-user-11"></i>
                    <input type="text" id="payment_reference_number" name="referenceNumber" class="form-control" placeholder="Enter Reference Number">
                    <span> &nbsp;</span>
                  </div>
                </div>
                <div class="row rbankName"></div>
                <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Bank Name </label>
                    <i class="flaticon-user-11"></i>
                    <input type="text" id="bank_name" name="bankName" class="form-control" placeholder="Enter Bank Name">
                    <span> &nbsp;</span>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="contact-remarks" style="padding-top: 0px;">
                    <label>Description <span class="required" style="color:red">*</span></label>
                    <i class="flaticon-mail-26"></i>
                    <textArea id="description" name="description" class="form-control" placeholder="Enter Description"></textArea>
                    <span> &nbsp;</span>
                    <h5 class="error-msg6 hide text-danger" id="err6" style="font-size: 11px;"> </h5>
                  </div>
                </div>
    </div>

    <div class="modal-footer" style="border-top: 0 none;">
      <input class="btn payment-create" type="submit" id="btn-add" style="background-color: #4361ee;color: #fff;font-weight: 600;border: 1px solid #4361ee;padding: 10px 25px;" value="Submit">
      <button class="btn" data-dismiss="modal" style="margin-top:5px;"> <i class="flaticon-delete-1"></i> Discard</button>
    </div>
  </form>
</div>

<script src="<?php echo $domainUrl . 'web/lib/js/jquery.min.js' ?>" type="text/javascript"></script>

<script>
  var url = "<?php echo $domainUrl . 'loan/'; ?>";
  var apiUrl = "<?php echo $domainUrl . 'accounts-api/'; ?>";

    var bankBalance = $("#bankBalance").val();
  var  getCurrentCashBalance="<?php echo $cashBalance; ?>";
  $('#cashBalance').val(getCurrentCashBalance);

  $(document).ready(function() {

    $('#basicFlatpickr1').datepicker({
      format: 'dd-mm-yyyy'
    });
 
    $("#payment_mode").selectpicker({
      'noneSelectedText': 'Please select'
    });
    $("#bank_account").selectpicker({
      'noneSelectedText': 'Please select'
    });

    $(".bankAccount").hide();
    $(".rpaymentRef").hide();

    var page = 1;
    var current_page = 1;
    var total_page = 0;
    var is_ajax_fire = 0;


    // manageData();


    /* manage data list */
    // function manageData() {
    //   $.ajax({
    //     dataType: 'json',
    //     // url: url+'api/getData.php',
    //     url: apiUrl + 'get-loan-details',
    //     data: {
    //       page: page
    //     }
    //   }).done(function(data) {
    //     console.log('data', data);
    //     total_page = Math.ceil(data.total / 10);
    //     current_page = page;
    //     manageRow(data.data);
    //     is_ajax_fire = 1;


    //   });


    // }


    // /* Get Page Data*/
    // function getPageData() {
    //   $.ajax({
    //     dataType: 'json',
    //     url: apiUrl + 'get-loan-details',
    //     data: {
    //       page: page
    //     }
    //   }).done(function(data) {
    //     manageRow(data.data);
    //   });
    // }


    // /* Add new Item table row */
    // function manageRow(data) {
    //   var rows = '';
    //   var count = '';
    //   $.each(data, function(key, value) {
    //     var keyValue = key + 1;
    //     rows = rows + '<tr>';
    //     rows = rows + '<td>' + keyValue + '</td>';
    //     rows = rows + '<td>' + value.loanNumber + '</td>';
    //     rows = rows + '<td>' + value.partyName + '</td>';
    //     rows = rows + '<td>' + value.loanAmount + '</td>';
    //     rows = rows + '<td>' + value.paidAmount + '</td>';
    //     rows = rows + '<td>' + value.balanceAmount + '</td>';
    //     rows = rows + '<td class="skip-export" style="width:100px; text-align:center;"data-id="' + value.id + '">';
    //     rows = rows + '<span class="fa fa-money paymentData" data-toggle="modal" data-target="#modal"></span>';
    //     rows = rows + '</td>';
    //     rows = rows + '<td class="skip-export" style="width:100px; text-align:center;"data-id="' + value.id + '">';
    //     rows = rows + '<a class="glyphicon glyphicon-repeat icons view-item" href="<?php echo $domainUrl."loan/get-transaction-details?id=";?>'+value.id+'"></a>';
    //     rows = rows + '</td>';
    //     rows = rows + '</tr>';
    //   });



    //   $("tbody").html(rows);
    // }


    /* Create new Item */
    function validateform() {
      var date = $("#basicFlatpickr1").val();
      var partyName = $("#party_id").val();
      var paymentMode = $("#payment_mode").val();
      var bankAccount = $("#bank_account").val();
      var totalAmount = $("#total_amount").val();
      var description = $("#description").val();
        var cashBalance =  $("#cashBalance").val();
      var bankBalance =  $("#bankBalance").val();
var loanAmount=$("#loan_amount").val();
var balanceAmount=$("#balance_amount").val();

      $('.text-danger').show();
      if (date == '') {
        $('#err1').removeClass("hide");
        $('#err1').html("Date cannot be empty.");
        return false;
      } else {
        $('#err1').addClass("hide");
      }
      if (partyName == '') {
        $('#err2').removeClass("hide");
        $('#err2').html("Please select party name.");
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
      if(paymentMode==2 || paymentMode==3 || paymentMode==4){
      if (bankAccount == '') {
        $('#err4').removeClass("hide");
        $('#err4').html("Please select bank account.");
        return false;
      } else {
        $('#err4').addClass("hide");
      }
    }
      if (totalAmount == '') {
        $('#err5').removeClass("hide");
        $('#err5').html("Amount cannot be empty.");
        return false;
      } else {
        $('#err5').addClass("hide");
      }
      if (totalAmount == 0 || !totalAmount.match(/^[0-9]*([.,][0-9]+)?$/)) {
        $('#err5').removeClass("hide");
        $('#err5').html("Amount must be a number or float number.");
        return false;
      } else {
        $('#err5').addClass("hide");
      }

         if (paymentMode == 1) {
if (Number(totalAmount) > Number(cashBalance)) {
  $('#err5').removeClass("hide");
  $('#err5').html("Cash balance is low.");
  return false;
} else {
  $('#err5').addClass("hide");
}
}
if (paymentMode == 2 || paymentMode == 3 || paymentMode == 4) {

if (Number(totalAmount) > Number(bankBalance)) {
  $('#err5').removeClass("hide");
  $('#err5').html("Bank balance is low.");
  return false;
} else {
  $('#err5').addClass("hide");
}
}
if (Number(totalAmount) > Number(loanAmount)) {
  $('#err5').removeClass("hide");
  $('#err5').html("Total Amount is greater than Loan Amount.");
  return false;
} else {
  $('#err5').addClass("hide");
}
if (Number(totalAmount) > Number(balanceAmount)) {
  $('#err5').removeClass("hide");
  $('#err5').html("Total Amount is greater than Balance Amount.");
  return false;
} else {
  $('#err5').addClass("hide");
}

      if (description == '') {
        $('#err6').removeClass("hide");
        $('#err6').html("Description cannot be empty.");
        return false;
      } else {
        $('#err6').addClass("hide");
      }
    }
    $(document).ready(function() {
      $("form#addContactModalTitle").on("submit", function(event) {
        event.preventDefault();
        var validated = validateform();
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
                url: apiUrl + 'loan-repayment',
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

                  // getPageData();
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

    $("#payment_mode").on("change", function() {
      var paymentMode = $(this).val();
      $('#bank_account').val(null).trigger('change');
        if (paymentMode == 2 || paymentMode == 3 || paymentMode == 4) {
          $(".bankAccount").show();
          $(".rpaymentRef").show();
          $(".rbankName").hide();
        } else {
          $(".bankAccount").hide();
          $(".rpaymentRef").hide();
          $(".rbankName").show();
        }
    });

        $("#total_amount").on("input", function() {
      var amount = $(this).val();
      var bankAccount = $("#bank_account").val();
      var paymentMode = $("#payment_mode").val();
      $.ajax({
        url: apiUrl + 'get-bank-balance',
        data: {
          'bankAccount': bankAccount
        },
        type: 'POST',
        success: function(response) {
          var data = JSON.parse(response);
          var bankBalance = data[0];
          console.log('bankBalance', bankBalance);
          $("#bankBalance").val(bankBalance);

        },
        error: function(error) {
          console.log(error);
        }
      });
    });


  });
</script>