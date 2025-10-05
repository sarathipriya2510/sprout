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
    <div class="row">
    <div class="row hide" id="error-message"><div class="col-md-12 warning"></div></div>
    <input type="hidden" value="<?php echo $id; ?>" name="id">
    <div class="col-md-3">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Date <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input id="salarydate" value="<?php echo $currentDate ?>" name="salaryUpdatedDate" class="form-control flatpickr flatpickr-input active" type="text" placeholder="Select Date..">
          <span> &nbsp;</span>
          <h5 class="error-msg1 hide text-danger" id="err1" style="font-size: 11px;"> </h5>
        </div>
      </div>
      <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Payment Mode <span class="required" style="color:red">*</span></label>
                    <i class="flaticon-user-11"></i>
                    <select class="selectpicker show-menu-arrow" id="payment_mode" name="paymentMode" data-style="form-control" data-live-search="true">
                      <option value="">Please select </option>
                      <?php
                  foreach ($paymentModeList as $key3 => $paymentMode) {

                      ?>
                        <option value="<?php echo $key3; ?>"><?php echo $paymentMode; ?></option>
                      <?php } ?>
                    </select>
                    <span> &nbsp;</span>
                    <h5 class="error-msg2 hide text-danger" id="err2" style="font-size: 11px;"> </h5>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="contact-remarks" style="padding-top: 0px;">
                    <label>Description </label>
                    <i class="flaticon-mail-26"></i>
                    <textArea id="description_in" name="remarks" class="form-control" placeholder="Enter Description"></textArea>
                    <span> &nbsp;</span>
                  </div>
                </div>

                
               
                
                </div>
                <div class="row ">
                <div class="col-md-4 bankAccount">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Bank Account <span class="required" style="color:red">*</span></label>
                    <i class="flaticon-user-11"></i>
                    <select class="selectpicker show-menu-arrow allbankAccount"  id="all_bank_account" name="bankAccount" data-style="form-control" data-live-search="true">
                      <option value="">Please select </option>
                      <?php

                      foreach ($allBankAccountList as $key4 => $bankAccount) {

                      ?>
                        <option value="<?php echo $key4; ?>"><?php echo $bankAccount; ?></option>
                      <?php } ?>
                    </select>
                    <span> &nbsp;</span>
                    <h5 class="error-msg3 hide text-danger" id="err3" style="font-size: 11px;"> </h5>
                  </div>
                </div>
               
                <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Payment Reference Number</label>
                    <i class="flaticon-user-11"></i>
                    <input type="text" id="payment_reference_number_in" name="referenceNumber" class="form-control" placeholder="Enter Reference Number">
                    <span> &nbsp;</span>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Total Amount <span class="required" style="color:red">*</span></label>
                    <i class="flaticon-user-11"></i>
                    <input type="text" id="currentSalary" value="<?php echo $model['basic_salary'];?>" name="currentSalary" class="form-control" placeholder="0.00">
                    <span> &nbsp;</span>
                    <h5 class="error-msg4 hide text-danger" id="err4" style="font-size: 11px;"> </h5>
                  </div>
                </div>
                <input type="hidden" id="bankBalance">
                <input type="hidden" id="cashBalance">
                
</div>
    <div class="modal-footer" style="border-top: 0 none;">
      <input class="btn materialName-create" type="submit" id="btn-add" style="background-color: #4361ee;color: #fff;font-weight: 600;border: 1px solid #4361ee;padding: 10px 25px;" value="Submit">
      <button class="btn" data-dismiss="modal" style="margin-top:5px;"> <i class="flaticon-delete-1"></i> Discard</button>
    </div>
  </form>
</div>



<script>
  var url = "<?php echo $domainUrl . 'employees/'; ?>";
  var apiUrl = "<?php echo $domainUrl . 'employees-api/'; ?>";
  $(document).ready(function() {
   var  getCurrentCashBalance="<?php echo $getCurrentCashBalance; ?>";
   $('#cashBalance').val(getCurrentCashBalance);
    $('#salarydate').datepicker({
      format: 'dd-mm-yyyy'
    });
    $("#payment_mode").selectpicker({
      'noneSelectedText': 'Please select'
    });
    $("#all_bank_account").selectpicker({
      'noneSelectedText': 'Please select'
    });

    $(document).on('shown.bs.modal', '.modal', function() {
      $('.text-danger').hide();
    });
 
    var page = 1;
    var current_page = 1;
    var total_page = 0;
    var is_ajax_fire = 0;


    // manageData();


    /* manage data list */
    function manageData() {
      console.log('else');
      $.ajax({
        dataType: 'json',
        // url: url+'api/getData.php',
        url: apiUrl + 'get-salary-history',
        data: {
          page: page
        }
      }).done(function(data) {
        console.log('data', data);
        total_page = Math.ceil(data.total / 10);
        current_page = page;
        manageRow(data.data);
        is_ajax_fire = 1;


      });


    }


    /* Get Page Data*/
    function getPageData() {
      console.log('if');
      var id=<?php echo $id?>;
      $.ajax({
        dataType: 'json',
        url: apiUrl + 'get-salary-history?id='+ id,
        data: {
          page: page
        }
      }).done(function(data) {
        manageRow(data.data);
      });
    }


    /* Add new Item table row */
    function manageRow(data) {
      var rows = '';
      var count = '';
      $.each(data, function(key, value) {
        var keyValue = key + 1;
        rows = rows + '<tr>';
        rows = rows + '<td>' + keyValue + '</td>';
        rows = rows + '<td>' + value.paymentDate + '</td>';
        rows = rows + '<td>' + value.paymentMode + '</td>';
        rows = rows + '<td><span  class="moneysymbol">&#x20b9;</span>' + value.salary + '</td>';
        rows = rows + '<td>' + value.remarks + '</td>';
        rows = rows + '</td>';
        rows = rows + '</tr>';
      });



      $(".paymentitem").html(rows);
    }
    $("#currentSalary").on("input", function() {
      var amount = $(this).val();
      var bankAccount = $("#all_bank_account").val();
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

    /* Create new Item */
    function validateform() {
      var date = $("#basicFlatpickr1").val();
      var paymentMode = $("#payment_mode").val();
      var bankAccount = $("#all_bank_account").val();
      var totalAmount = $("#currentSalary").val();
      var bankBalance =  $("#bankBalance").val();
      console.log('bankBalance===',bankBalance);
      var cashBalance =  $("#cashBalance").val();
      
      $('.text-danger').show();
      if(date=='') {
    $('#err1').removeClass("hide");
        $('#err1').html("Date cannot be empty.");
   return false;
   }else{
    $('#err1').addClass("hide");
   }

   if(paymentMode=='') {
    $('#err2').removeClass("hide");
        $('#err2').html("Please select payment mode.");
   return false;
   }else{
    $('#err2').addClass("hide");
   }
   
   if(paymentMode==4 || paymentMode==3 ){
if(bankAccount=='') {
  $('#err3').removeClass("hide");
        $('#err3').html("Please select bank account.");
   return false;
   }else{
    $('#err3').addClass("hide");
   }
  }

  if(totalAmount=='' ) {
  $('#err4').removeClass("hide");
        $('#err4').html("Total amount cannot be empty.");
   return false;
   }else{
    $('#err4').addClass("hide");
   }
   
   if(!totalAmount.match(/^[0-9]*([.,][0-9]+)?$/)) {
  $('#err4').removeClass("hide");
        $('#err4').html("Total amount must be an numbers.");
   return false;
   }else{
    $('#err4').addClass("hide");
   }
   
   if (paymentMode == 3 || paymentMode == 4) {

if (Number(totalAmount) > Number(bankBalance)) {
  $('#err4').removeClass("hide");
  $('#err4').html("Bank balance is low.");
  return false;
} else {
  $('#err4').addClass("hide");
}
}
if (paymentMode == 1) {
if (Number(totalAmount) > Number(cashBalance)) {
  $('#err4').removeClass("hide");
  $('#err4').html("Cash balance is low.");
  return false;
} else {
  $('#err4').addClass("hide");
}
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
                url: apiUrl + 'salary-pay',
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

                  getPageData();
                  $("#update").modal('hide');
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

    $("#payment_mode").on("change", function() {
     
      var paymentMode = $(this).val();
      $('#all_bank_account').val(null).trigger('change');
     
     if(paymentMode==1 ){
        $(".bankAccount").hide();
       
      }else {
        
        $(".bankAccount").show();
       
      

      }



    });
    $("#all_bank_account").on("change", function() {
      var bankAccount = $(this).val();
      
      $.ajax({
        url: apiUrl + 'get-bank-balance',
        data: {
          'bankAccount': bankAccount
        },
        type: 'POST',
        success: function(response) {
          var data = JSON.parse(response);
          var bankBalance = data[0];
          $("#bankBalance").val(bankBalance);

        },
        error: function(error) {
          console.log(error);
        }

    });
     
    });

    


  });
</script>