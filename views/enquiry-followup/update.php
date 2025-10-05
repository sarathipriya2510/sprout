<?php

use yii\widgets\ActiveForm;
use yii\helpers\Html;
use yii\web\View;
use yii\helpers\ArrayHelper;
use app\components\Helper;
use yii\bootstrap\Modal;
use kartik\select2\Select2;

$currentDate = date('d-m-Y');
// pr($domainUrl);
?>

<style>
  .btn {
    margin-top: 5px;
  }
</style>
<div class="customer-form form-vertical">
  <form id="addContactModalTitle">
    <div class="row hide" id="error-message">
      <div class="col-md-12 warning"></div>
    </div>
    <div class="row">
      <input type="hidden" name="id" value="<?php echo $model['id']; ?>" class="edit-id">

      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Enquiry Status <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <select class="selectpicker show-menu-arrow" id="editstatus" name="status" data-style="form-control" data-live-search="true">
            <option value="">Please select </option>
            <?php
            $checkStatus=isset($model['enquiryfollowup']['enquiry_status'])?$model['enquiryfollowup']['enquiry_status']:$model['status'];
            $enquiryStatusInfo = Yii::$app->params['enquiryStatus'];
            foreach ($enquiryStatus as $key2 => $status) {
              $selected = '';
              if ($enquiryStatusInfo[$checkStatus] == $status) {
                $selected = "selected";
              }
            ?>
              <option data-tokens="<?php echo $key2; ?>" value="<?php echo $key2; ?>" <?= $selected ?>><?php echo $status; ?></option>
            <?php } ?>
          </select>
          <span> &nbsp;</span>
          <h5 class="error-msg71 hide text-danger" id="err71" style="font-size: 11px;"> </h5>
        </div>
      </div>
      <div class="col-md-3">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Next Follow Up Date <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input id="editbasicFlatpickr3" value="<?php echo isset($model['next_followup_date']) ? date('d-m-Y', strtotime($nextFollowupdate)) : ''; ?>" name="nextFollowupDate" class="form-control flatpickr flatpickr-input active" type="text" placeholder="Select Date..">
          <span> &nbsp;</span>
          <h5 class="error-msg51 hide text-danger" id="err51" style="font-size: 11px;"> </h5>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-md-8">
        <div class="contact-email" style="padding-top: 0px;">
          <label>Remarks <span class="required" style="color:red">*</span></label>
          <i class="flaticon-mail-26"></i>
          <textArea id="editremarks" rows="3" name="remarks" class="form-control" placeholder="Enter Remarks"></textArea>
          <span> &nbsp;</span>
          <h5 class="error-msg52 hide text-danger" id="err52" style="font-size: 11px;"> </h5>
        </div>
      </div>
    </div>
    <div class="modal-footer" style="border-top: 0 none;">
      <input class="btn admission-create" type="submit" id="btn-add" style="background-color: #4361ee;color: #fff;font-weight: 600;border: 1px solid #4361ee;padding: 10px 25px;" value="Submit">
      <button class="btn" data-dismiss="modal" style="margin-top:5px;"> <i class="flaticon-delete-1"></i> Discard</button>
    </div>
  </form>
</div>

<script src="<?php echo $domainUrl . 'web/lib/js/jquery.min.js' ?>" type="text/javascript"></script>

<script>
  var url = "<?php echo $domainUrl . 'enquiry-followup/'; ?>";
  var apiUrl = "<?php echo $domainUrl . 'enquiry-followup-api/'; ?>";
  $(document).ready(function() {

    // $('#editbasicFlatpickr1').datepicker({
    //   // format: 'dd-mm-yyyy'
    // });

    $('#editbasicFlatpickr3').datepicker({
      format: 'dd-mm-yyyy'
    });

    $("#editstatus").selectpicker({
      'noneSelectedText': 'Please select'
    });

    $(document).on('shown.bs.modal', '.modal', function() {
      $('.text-danger').hide();
    });

    /* Create new Item */
    function validateform() {
      var date = $("#editbasicFlatpickr1").val();

      var nextFollowDate = $("#editbasicFlatpickr3").val();

      var status = $("#editstatus").val();
      var remarks = $("#editremarks").val();

      $('.text-danger').show();
      if (date == '') {
        $('#err11').removeClass("hide");
        $('#err11').html("Enquiry date cannot be blank.");
        return false;
      } else {
        $('#err11').addClass("hide");
      }


      if (status == '') {
        $('#err71').removeClass("hide");
        $('#err71').html("Please select enquiry status.");
        return false;
      } else {
        $('#err71').addClass("hide");
      }

      if (nextFollowDate == '') {
        $('#err51').removeClass("hide");
        $('#err51').html("Next followup date cannot be blank.");
        return false;
      } else {
        $('#err51').addClass("hide");
      }

      if (remarks == '') {
        $('#err52').removeClass("hide");
        $('#err52').html("Remarks cannot be empty.");
        return false;
      } else {
        $('#err52').addClass("hide");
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
                url: apiUrl + 'change-status',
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
                  $("#update").modal('hide');
                  swal({
                    text: "Enquiry Follwup Status Updated Successfully!",
                    type: 'success',
                    padding: '2em'
                  }).then(function(result) {
                    if (result.value) {
                      location.reload(true);
                    }
                  });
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