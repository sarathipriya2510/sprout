<?php

use yii\widgets\ActiveForm;
use yii\helpers\Html;
use yii\web\View;
use yii\helpers\ArrayHelper;
use app\components\Helper;
use yii\bootstrap\Modal;

?>

<style>
  .btn{
    margin-top:5px;
  }
  </style>
<div class="customer-form form-vertical">
  <form id="addContactModalTitle">
    <div class="row">
    <input type="hidden" name="academicYear" value="<?php echo $academicYearId;?>">
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Account Holder Name <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input type="text" id="account_holder_name" name="accountHolderName" class="form-control" placeholder="Enter Account Holder Name">
          <span> &nbsp;</span>
          <h5 class="error-msg1 hide text-danger" id="err1" style="font-size: 11px;"> </h5>
        </div>
      </div>
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Account Number <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input type="text" id="account_number" name="accountNumber" class="form-control" placeholder="Enter Account Number">
          <span> &nbsp;</span>
          <h5 class="error-msg2 hide text-danger" id="err2" style="font-size: 11px;"> </h5>
        </div>
      </div>
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Bank Name <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input type="text" id="bank_name" name="bankName" class="form-control" placeholder="Enter Bank Name">
          <span> &nbsp;</span>
          <h5 class="error-msg3 hide text-danger" id="err3" style="font-size: 11px;"> </h5>
        </div>
      </div>
                      </div>
                      <div class="row">
      <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Date <span class="required" style="color:red">*</span></label>
                    <i class="flaticon-user-11"></i>
                    <input id="basicFlatpickr1" name="openingBalanceDate" class="form-control flatpickr flatpickr-input active" type="text" placeholder="Select Date..">
                    <span> &nbsp;</span>
                    <h5 class="error-msg4 hide text-danger" id="err4" style="font-size: 11px;"> </h5>
                  </div>
                </div>
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Opening Balance Amount <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input type="text" id="opening_balance" name="openingBalance" class="form-control" placeholder="Enter Amount">
          <span> &nbsp;</span>
          <h5 class="error-msg5 hide text-danger" id="err5" style="font-size: 11px;"> </h5>
        </div>
      </div>
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Branch Name <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input type="text" id="branch_name" name="branchName" class="form-control" placeholder="Enter Branch Name">
          <span> &nbsp;</span>
          <h5 class="error-msg6 hide text-danger" id="err6" style="font-size: 11px;"> </h5>
        </div>
      </div>
    </div>
<div class="row">
<div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>IFS Code <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input type="text" id="ifs_code" name="ifsCode" class="form-control" placeholder="Enter IFS Code">
          <span> &nbsp;</span>
          <h5 class="error-msg7 hide text-danger" id="err7" style="font-size: 11px;"> </h5>
        </div>
      </div>
<div class="col-md-4">
        <div class="contact-remarks" style="padding-top: 0px;">
          <label>Description </label>
          <i class="flaticon-mail-26"></i>
          <textArea id="description" name="description" class="form-control" placeholder="Enter Description"></textArea>
          <span> &nbsp;</span>

        </div>
      </div>
</div>
    <div class="modal-footer" style="border-top: 0 none;">
      <input class="btn bankAccount-create" type="submit" id="btn-add" style="background-color: #4361ee;color: #fff;font-weight: 600;border: 1px solid #4361ee;padding: 10px 25px;" value="Submit">
      <button class="btn" data-dismiss="modal" style="margin-top:5px;"> <i class="flaticon-delete-1"></i> Discard</button>
    </div>
  </form>
</div>

<script src="<?php echo $domainUrl . 'web/lib/js/jquery.min.js' ?>" type="text/javascript"></script>

<script>
  var url = "<?php echo $domainUrl . 'bank-account/'; ?>";
  var apiUrl = "<?php echo $domainUrl . 'datamaster-api/'; ?>";
  $(document).ready(function() {
    $('#basicFlatpickr1').datepicker({
      format: 'dd-mm-yyyy'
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
        url: apiUrl + 'get-bank-account-details',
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
      $.ajax({
        dataType: 'json',
        url: apiUrl + 'get-bank-account-details',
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
        var keyValue=key+1;
        rows = rows + '<tr>';
        rows = rows + '<td>' + keyValue + '</td>';
        rows = rows + '<td>' + value.accountHolderName + '</td>';
        rows = rows + '<td>' + value.accountNumber + '</td>';
         rows = rows + '<td>' + value.bankName + '</td>';
        rows = rows + '<td>' + value.openingBalance + '</td>';
        rows = rows + '<td class="skip-export" style="width:100px; text-align:center;"data-id="' + value.id + '">';
        rows = rows + '<a class="glyphicon glyphicon-edit icons updateData hide" data-toggle="modal" data-target="#update"></a>';
        rows = rows + '<a class="glyphicon glyphicon-trash icons remove-item"></a>';
        rows = rows + '</td>';
        rows = rows + '</tr>';
      });



      $("tbody").html(rows);
    }


    /* Create new Item */
    function validateform() {
      var accountHolderName = $("#account_holder_name").val();
      var accountNumber = $("#account_number").val();
      var bankName = $("#bank_name").val();
      var date = $("#basicFlatpickr1").val();
      var openingBalance = $("#opening_balance").val();
      var branch = $("#branch_name").val();
      var ifsCode = $("#ifs_code").val();

      $('.text-danger').show();
      if (accountHolderName == '') {
        $('#err1').removeClass("hide");
        $('#err1').html("Account holder name cannot be empty.");
        return false;
      } else {
        $('#err1').addClass("hide");
      }
      if (accountNumber == '') {
        $('#err2').removeClass("hide");
        $('#err2').html("Account number cannot be empty.");
        return false;
      } else {
        $('#err2').addClass("hide");
      }
      if (bankName == '') {
        $('#err3').removeClass("hide");
        $('#err3').html("Bank name cannot be empty.");
        return false;
      } else {
        $('#err3').addClass("hide");
      }
      if (date == '') {
        $('#err4').removeClass("hide");
        $('#err4').html("Date cannot be empty.");
        return false;
      } else {
        $('#err4').addClass("hide");
      }
      if (openingBalance == '') {
        $('#err5').removeClass("hide");
        $('#err5').html("Opening Balance Amount cannot be empty.");
        return false;
      } else {
        $('#err5').addClass("hide");
      }
      if(openingBalance==0 || !openingBalance.match(/^[0-9]*([.,][0-9]+)?$/) ) {
        $('#err5').removeClass("hide");
        $('#err5').html("Total amount must be a number or float number.");
        return false;
    }else{
      $('#err5').addClass("hide");
        }
        if (branch == '') {
        $('#err6').removeClass("hide");
        $('#err6').html("Branch name cannot be empty.");
        return false;
      } else {
        $('#err6').addClass("hide");
      }
      if (ifsCode == '') {
        $('#err7').removeClass("hide");
        $('#err7').html("IFS Code cannot be empty.");
        return false;
      } else {
        $('#err7').addClass("hide");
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
                url: apiUrl + 'create-bank-account',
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
                  $("#modal").modal('hide');
                  swal({
                    text: "Bank Account Details Created Successfully!",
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

    /* Remove Item */


    $('#account_number').on('input', function() {

      var accountNumber = $(this).val();
      var existId = 0;
      $.ajax({
        url: url+'check-account-number',
        data: {
          'accountNumber': accountNumber,
          'id': existId
        },
        type: 'POST',
        success: function(response) {

          if (response == 1) {
            $('.text-danger').show();
            $('.error-msg2').removeClass("hide");
            $('.error-msg2').html("Account number is already exist");
            $(".bankAccount-create").addClass("disabled");
            return false;
          } else {
            $(".bankAccount-create").removeClass("disabled");
            $('.error-msg2').addClass("hide");
          }

        },
        error: function(error) {
          console.log(error);
        }
      });
    });
  });
</script>