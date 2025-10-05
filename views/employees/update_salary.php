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
  .modal-lg {
    width: 1000px !important;
  }

  .btn {
    margin-top: 5px;
  }

  .labelname {
    color: blue;
    font-size: 15px;
    font-weight: bold;
    border: 1px solid blue;
    padding-left: 10px;
  }

  #error-message {
    color: #e7515a !important;
  }
</style>
<div class="customer-form form-vertical">
  <form id="addContactModalTitle">
    <div class="row hide" id="error-message">
      <div class="col-md-12 warning"></div>
    </div>
    <div class="row">
      <input type="hidden" name="id" value="<?php echo $id; ?>">
      <div class="col-md-3">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Date <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input id="date" value="<?php echo $currentDate ?>" name="salaryUpdatedDate" class="form-control flatpickr flatpickr-input active" type="text" placeholder="Select Date..">
          <span> &nbsp;</span>

        </div>
      </div>
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Employee Name </label>
          <i class="flaticon-user-11"></i>
          <input id="admission_date" value="<?php echo ucfirst($model['employee_name']); ?>" name="employeeName" class="form-control " readonly="true" type="text">
          <span> &nbsp;</span>

        </div>
      </div>
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Last Updated Salary </label>
          <i class="flaticon-user-11"></i>
          <input id="lastUpdatedSalary" name="lastUpdatedSalary" value=" <?php  echo $model['basic_salary']?>" class="form-control " type="text">
          <span> &nbsp;</span>

        </div>
      </div>
    </div>
    <div class="row">
    <div class="col-md-3">
      <div class="contact-name" style="padding-top: 0px;">
        <label>Current Salary <span class="required" style="color:red">*</span></label>
        <i class="flaticon-user-11"></i>
        <input id="currentSalary" name="currentSalary" class="form-control " type="text">
        <span> &nbsp;</span>
        <h5 class="error-msg1 hide text-danger" id="err1" style="font-size: 11px;"> </h5>
      </div>
    </div>
    <div class="col-md-4">
      <div class="contact-name" style="padding-top: 0px;">
        <label>Remarks </label>
        <i class="flaticon-user-11"></i>
        <textarea id="remarks" name="remarks" class="form-control "></textarea>
        <span> &nbsp;</span>

      </div>
    </div>

</div>

<div class="modal-footer" style="border-top: 0 none;">
  <input class="btn promotion-create" type="submit" id="btn-add" style="background-color: #4361ee;color: #fff;font-weight: 600;border: 1px solid #4361ee;padding: 10px 25px;" value="Submit">
  <button class="btn " data-dismiss="modal" style="margin-top:5px;"> <i class="flaticon-delete-1"></i> Discard</button>
</div>
</form>
</div>

<script src="<?php echo $domainUrl . 'web/lib/js/jquery.min.js' ?>" type="text/javascript"></script>

<script>
    var url = "<?php echo $domainUrl . 'employees/'; ?>";
  var apiUrl = "<?php echo $domainUrl . 'employees-api/'; ?>";
  $(document).ready(function() {

    /* Create new Item */
    function validateform() {
      var currentSalary = $("#currentSalary").val();
      $('.text-danger').show();
      if (currentSalary == '' || !currentSalary.match(/^[0-9]*([.,][0-9]+)?$/) ){
        $('#err1').removeClass("hide");
        $('#err1').html("Current Salary cannot be empty.");
        return false;
      } else {
        $('#err1').addClass("hide");
      }
   }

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
                url: apiUrl + 'update-salary',
                data: formValues,
                beforeSend: function() {
                  // $.blockUI({
                  //   message: 'Please Wait',
                  //   fadeIn: 800,
                  //   overlayCSS: {
                  //     backgroundColor: '#1b2024',
                  //     opacity: 0.8,
                  //     zIndex: 1200,
                  //     cursor: 'wait'
                  //   },
                  //   css: {
                  //     border: 0,
                  //     color: '#fff',
                  //     zIndex: 1201,
                  //     padding: 0,
                  //     backgroundColor: 'transparent'
                  //   },
                  // });
                },
                success: function(data) {
                  // $.blockUI({
                  //   timeout: 1, //unblock after 2 seconds
                  // });

                  // getPageData();
                  jQuery.noConflict();
                  $("#update").modal('hide');
                 
                  swal({
                    text: "Salary Updated Created Successfully!",
                    type: 'success',
                    padding: '2em'
                  })
                },
                complete: function() {
                  // alert();
                  window.location.reload(true);
                },
              });

            }
          })

        }
      });
    });

  </script>