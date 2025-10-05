<?php

use yii\widgets\ActiveForm;
use yii\helpers\Html;
use yii\web\View;
use yii\helpers\ArrayHelper;
use app\components\Helper;
use yii\bootstrap\Modal;

?>

<style>
  .btn {
    margin-top: 5px;
  }
</style>
<div class="customer-form form-vertical">
  <form id="addContactModalTitle">
    <div class="row">
      <div class="col-md-6">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Special Program Name <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input type="text" id="program_name" name="programName" class="form-control" placeholder="Enter Program Name">
          <span> &nbsp;</span>
          <h5 class="error-msg1 hide text-danger" id="err1" style="font-size: 11px;"> </h5>
        </div>
      </div>
      <div class="col-md-6">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Amount <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input type="text" id="amount" name="amount" class="form-control" placeholder="Enter Amount">
          <span> &nbsp;</span>
          <h5 class="error-msg3 hide text-danger" id="err3" style="font-size: 11px;"> </h5>
        </div>
      </div>
      </div>
      <div class="row">
      <div class="col-md-6">
        <div class="contact-remarks" style="padding-top: 0px;">
          <label>Description </label>
          <i class="flaticon-mail-26"></i>
          <textArea id="description" name="description" class="form-control" placeholder="Enter Description"></textArea>
          <span> &nbsp;</span>

        </div>
      </div>
    </div>

    <div class="modal-footer" style="border-top: 0 none;">
      <input class="btn program-create" type="submit" id="btn-add" style="background-color: #4361ee;color: #fff;font-weight: 600;border: 1px solid #4361ee;padding: 10px 25px;" value="Submit">
      <button class="btn" data-dismiss="modal" style="margin-top:5px;"> <i class="flaticon-delete-1"></i> Discard</button>
    </div>
  </form>
</div>

<script src="<?php echo $domainUrl . 'web/lib/js/jquery.min.js' ?>" type="text/javascript"></script>

<script>
  var url = "<?php echo $domainUrl . 'special-program-names/'; ?>";
  var apiUrl = "<?php echo $domainUrl . 'feesmaster-api/'; ?>";
  $(document).ready(function() {
    $("#category").selectpicker({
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
        url: apiUrl + 'get-program-details',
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
        url: apiUrl + 'get-program-details',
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
        rows = rows + '<td>' + value.programName + '</td>';
       
        rows = rows + '<td>' + value.amount + '</td>';
        rows = rows + '<td>' + value.description + '</td>';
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
      var programName = $("#program_name").val();
      var category = $("#category").val();
      var amount = $("#amount").val();

      $('.text-danger').show();
      if (programName == '') {
        $('#err1').removeClass("hide");
        $('#err1').html("Special program name cannot be empty.");
        return false;
      } else {
        $('#err1').addClass("hide");
      }
      if (amount == '') {
        $('#err3').removeClass("hide");
        $('#err3').html("Amount cannot be empty.");
        return false;
      } else {
        $('#err3').addClass("hide");
      }
      if (amount == 0 || !amount.match(/^[0-9]*([.,][0-9]+)?$/)) {
        $('#err3').removeClass("hide");
        $('#err3').html("Amount must be a number or float number.");
        return false;
      } else {
        $('#err3').addClass("hide");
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
                url: apiUrl + 'create-program',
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
                    text: "Special Program Name Created Successfully!",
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

    $('#program_name').on('input', function() {

      var programName = $(this).val();
      var existId = 0;
      $.ajax({
        url: url + 'check-program-name',
        data: {
          'programName': programName,
          'id': existId
        },
        type: 'POST',
        success: function(response) {

          if (response == 1) {
            $('.text-danger').show();
            $('.error-msg1').removeClass("hide");
            $('.error-msg1').html("Special program name is already exist");
            $(".program-create").addClass("disabled");
            return false;
          } else {
            $(".program-create").removeClass("disabled");
            $('.error-msg1').addClass("hide");
          }

        },
        error: function(error) {
          console.log(error);
        }
      });

    });
  });
</script>