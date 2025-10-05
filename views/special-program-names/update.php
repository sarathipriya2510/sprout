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
      <div class="col-md-6">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Special Program Name <span class="required" style="color:red">*</span></label>
                    <i class="flaticon-user-11"></i>
                    <input type="text" id="editprogram_name" value="<?php echo $model['special_program_name'];?>" name="programName" class="form-control" placeholder="Enter Program Name">
                    <span> &nbsp;</span>
                    <h5 class="error-msg1u hide text-danger" id="err1u" style="font-size: 11px;"> </h5>
                  </div>
                </div>
               
<div class="col-md-6">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Amount <span class="required" style="color:red">*</span></label>
                    <i class="flaticon-user-11"></i>
                    <input type="text" id="editamount" value="<?php echo $model['amount'];?>" name="amount" class="form-control" placeholder="Enter Amount">
                    <span> &nbsp;</span>
                    <h5 class="error-msg3u hide text-danger" id="err3u" style="font-size: 11px;"> </h5>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="contact-remarks" style="padding-top: 20px;">
                    <label>Description </label>
                    <i class="flaticon-mail-26"></i>
                    <textArea id="editdescription" name="description" class="form-control" placeholder="Enter Description"><?php echo $model['description'];?></textArea>
                    <span> &nbsp;</span>

                  </div>
                </div>
      </div>

      <div class="modal-footer" style="border-top: 0 none;">
        <input class="btn program-update" type="submit" id="btn-edit" style="background-color: #009688;color: #fff;font-weight: 600;border: 1px solid #009688;padding: 10px 25px;" value="Update">
        <button class="btn" data-dismiss="modal" style="margin-top:5px;"> <i class="flaticon-delete-1"></i> Discard</button>
      </div>
    </form>
  </div>
</div>

<script src="<?php echo $domainUrl . 'web/lib/js/jquery.min.js' ?>" type="text/javascript"></script>

<script>
  var url = "<?php echo $domainUrl . 'special-program-names/'; ?>";
  var apiUrl = "<?php echo $domainUrl . 'feesmaster-api/'; ?>";
  $(document).ready(function() {
    $("#editcategory").selectpicker({
      'noneSelectedText': 'Please select'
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
        var keyValue=key+1;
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
      var programName = $("#editprogram_name").val();
      var category = $("#editcategory").val();
      var amount = $("#editamount").val();
      $('.text-danger').show();
      if (programName == '') {
        $('#err1u').removeClass("hide");
        $('#err1u').html("Special program name cannot be empty.");
        return false;
      } else {
        $('#err1u').addClass("hide");
      }
      // if (programName == '') {
      //   $('#err2u').removeClass("hide");
      //   $('#err2u').html("Special program name cannot be empty.");
      //   return false;
      // } else {
      //   $('#err2u').addClass("hide");
      // }
      if (amount == '') {
        $('#err3u').removeClass("hide");
        $('#err3u').html("Amount cannot be empty.");
        return false;
      } else {
        $('#err3u').addClass("hide");
      }
      if (amount == 0 || !amount.match(/^[0-9]*([.,][0-9]+)?$/)) {
        $('#err3u').removeClass("hide");
        $('#err3u').html("Amount must be a number or float number.");
        return false;
      } else {
        $('#err3u').addClass("hide");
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
                url: apiUrl + 'update-program',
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
                    text: "Special Program Name Updated Successfully!",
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


    $('#editprogram_name').on('input', function() {

      var programName = $(this).val();
      var existId = $('.edit-id').val();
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
            $('.error-msg2').removeClass("hide");
            $('.error-msg2').html("Special program name is already exist");
            $(".program-update").addClass("disabled");
            return false;
          } else {
            $(".program-update").removeClass("disabled");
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