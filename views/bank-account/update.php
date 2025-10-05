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

<div id="modalUpdate">
  <div class="customer-form form-vertical">
    <form id="addContactModalTitle">
      <input type="hidden" name="id" value="<?php echo $model['id']; ?>" class="edit-id">
      <div class="row">
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Account Holder Name <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input type="text" id="editaccount_holder_name" value="<?php echo $model['account_holder_name']; ?>" name="accountHolderName" class="form-control" placeholder="Enter Account Holder Name">
          <span> &nbsp;</span>
          <h5 class="error-msg11 hide text-danger" id="err11" style="font-size: 11px;"> </h5>
        </div>
      </div>
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Account Number <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input type="text" id="editaccount_number" value="<?php echo $model['account_number']; ?>" name="accountNumber" class="form-control" placeholder="Enter Account Number">
          <span> &nbsp;</span>
          <h5 class="error-msg21 hide text-danger" id="err21" style="font-size: 11px;"> </h5>
        </div>
      </div>
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Bank Name <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input type="text" id="editbank_name" value="<?php echo $model['bank_name']; ?>" name="bankName" class="form-control" placeholder="Enter Bank Name">
          <span> &nbsp;</span>
          <h5 class="error-msg31 hide text-danger" id="err31" style="font-size: 11px;"> </h5>
        </div>
      </div>
                      </div>
                      <div class="row">
      <div class="col-md-3">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Date <span class="required" style="color:red">*</span></label>
                    <i class="flaticon-user-11"></i>
                    <input id="basicFlatpickr2" value="<?php echo isset($model['opening_balance_date'])?date('d-m-Y', strtotime($model['opening_balance_date'])):''; ?>" name="openingBalanceDate" class="form-control flatpickr flatpickr-input active" type="text" placeholder="Select Date..">
                    <span> &nbsp;</span>
                    <h5 class="error-msg41 hide text-danger" id="err41" style="font-size: 11px;"> </h5>
                  </div>
                </div>
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Opening Balance Amount <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input type="text" id="editopening_balance" value="<?php echo $model['opening_balance_amount']; ?>" name="openingBalance" class="form-control" placeholder="Enter Amount">
          <span> &nbsp;</span>
          <h5 class="error-msg51 hide text-danger" id="err51" style="font-size: 11px;"> </h5>
        </div>
      </div>
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Branch Name <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input type="text" id="editbranch_name" value="<?php echo $model['branch_name']; ?>" name="branchName" class="form-control" placeholder="Enter Branch Name">
          <span> &nbsp;</span>
          <h5 class="error-msg61 hide text-danger" id="err61" style="font-size: 11px;"> </h5>
        </div>
      </div>
</div>
<div class="row">
<div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>IFS Code <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input type="text" id="editifs_code" value="<?php echo $model['ifs_code']; ?>" name="ifsCode" class="form-control" placeholder="Enter IFS Code">
          <span> &nbsp;</span>
          <h5 class="error-msg71 hide text-danger" id="err71" style="font-size: 11px;"> </h5>
        </div>
      </div>
      <div class="col-md-4">
        <div class="contact-remarks" style="padding-top: 0px;">
          <label>Description </label>
          <i class="flaticon-mail-26"></i>
          <textArea id="editdescription" name="description" class="form-control" placeholder="Enter Description"><?php echo $model['remarks'];?></textArea>
          <span> &nbsp;</span>

        </div>
      </div>
      </div>

      <div class="modal-footer" style="border-top: 0 none;">
        <input class="btn bankAccount-update" type="submit" id="btn-edit" style="background-color: #009688;color: #fff;font-weight: 600;border: 1px solid #009688;padding: 10px 25px;" value="Update">
        <button class="btn" data-dismiss="modal" style="margin-top:5px;"> <i class="flaticon-delete-1"></i> Discard</button>
      </div>
    </form>
  </div>
</div>

<script src="<?php echo $domainUrl . 'web/lib/js/jquery.min.js' ?>" type="text/javascript"></script>

<script>
  var url = "<?php echo $domainUrl . 'bank-account/'; ?>";
  var apiUrl = "<?php echo $domainUrl . 'datamaster-api/'; ?>";
  $(document).ready(function() {
    $('#basicFlatpickr2').datepicker({
      format: 'dd-mm-yyyy'
    });
    $(document).on('shown.bs.modal', '#update', function() {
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
        rows = rows + '<a class="glyphicon glyphicon-edit icons updateData" data-toggle="modal" data-target="#update"></a>';
        rows = rows + '<a class="glyphicon glyphicon-trash icons remove-item"></a>';
        rows = rows + '</td>';
        rows = rows + '</tr>';
      });
      $("tbody").html(rows);
    }


    /* Create new Item */
    function validateform() {
      var accountHolderName = $("#editaccount_holder_name").val();
      var accountNumber = $("#editaccount_number").val();
      var bankName = $("#editbank_name").val();
      var date = $("#basicFlatpickr2").val();
      var openingBalance = $("#editopening_balance").val();
      var branch = $("#editbranch_name").val();
      var ifsCode = $("#editifs_code").val();

      $('.text-danger').show();
      if (accountHolderName == '') {
        $('#err11').removeClass("hide");
        $('#err11').html("Account holder name cannot be empty.");
        return false;
      } else {
        $('#err11').addClass("hide");
      }
      if (accountNumber == '') {
        $('#err21').removeClass("hide");
        $('#err21').html("Account number cannot be empty.");
        return false;
      } else {
        $('#err21').addClass("hide");
      }
      if (bankName == '') {
        $('#err31').removeClass("hide");
        $('#err31').html("Bank name cannot be empty.");
        return false;
      } else {
        $('#err31').addClass("hide");
      }
      if (date == '') {
        $('#err41').removeClass("hide");
        $('#err41').html("Date cannot be empty.");
        return false;
      } else {
        $('#err41').addClass("hide");
      }
      if (openingBalance == '') {
        $('#err51').removeClass("hide");
        $('#err51').html("Opening Balance Amount cannot be empty.");
        return false;
      } else {
        $('#err51').addClass("hide");
      }
      if(openingBalance==0 || !openingBalance.match(/^[0-9]*([.,][0-9]+)?$/) ) {
        $('#err51').removeClass("hide");
        $('#err51').html("Total amount must be a number or float number.");
        return false;
    }else{
      $('#err51').addClass("hide");
        }
      if (branch == '') {
        $('#err61').removeClass("hide");
        $('#err61').html("IFS Code cannot be empty.");
        return false;
      } else {
        $('#err61').addClass("hide");
      }
      if (ifsCode == '') {
        $('#err71').removeClass("hide");
        $('#err71').html("IFS Code cannot be empty.");
        return false;
      } else {
        $('#err71').addClass("hide");
      }
    }
    $(document).ready(function() {
      $("form#addContactModalTitle").on("submit", function(event) {
        //   alert('fff');
        event.preventDefault();
        var validated = validateform();
        if (validated == false) {
          event.preventDefault();
          return false;
        } else {
          var formValues = $(this).serialize();
          swal({
            title: 'Are you sure?',
            text: "You want to update the data!",
            showCancelButton: true,
            confirmButtonText: 'Update',
            padding: '2em'
          }).then(function(result) {
            if (result.value) {
              $.ajax({
                dataType: 'json',
                type: 'POST',
                url: apiUrl + 'update-bank-account',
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
                    text: "Bank Account Details Updated Successfully!",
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


    $('#editaccount_number').on('input', function() {

      var accountNumber = $(this).val();
      var existId = $('.edit-id').val();
      $.ajax({
        url: url + 'check-bank-account',
        data: {
          'accountNumber': accountNumber,
          'id': existId
        },
        type: 'POST',
        success: function(response) {

          if (response == 1) {
            $('.text-danger').show();
            $('.error-msg21').removeClass("hide");
            $('.error-msg21').html("Account number is already exist");
            $(".bankAccount-update").addClass("disabled");
            return false;
          } else {
            $(".bankAccount-update").removeClass("disabled");
            $('.error-msg21').addClass("hide");
          }

        },
        error: function(error) {
          console.log(error);
        }
      });
    });
  });
</script>