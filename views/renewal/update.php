<?php

use yii\widgets\ActiveForm;
use yii\helpers\Html;
use yii\web\View;
use yii\helpers\ArrayHelper;
use app\components\Helper;
use yii\bootstrap\Modal;

$this->title = 'Update Certificate';

?>

<style>
  .btn {
    margin-top: 5px;
  }
</style>

<div id="modalUpdate">
  <div class="customer-form form-vertical">
    <form id="addContactModalTitle" method="POST">
      <form id="addContactModalTitle" method="post" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo $model['id']; ?>" class="edit-id">

        <div class="row">
          <div class="col-md-6">
            <div class="contact-name" style="padding-top: 20px;">
              <label> Name <span class="required" style="color:red">*</span></label>
              <input type="text" id="edit_document_name" value="<?php echo htmlspecialchars($model['document_name']); ?>" name="document_name" class="form-control">
              <h5 class="error-msg2 hide text-danger" id="err_document_name" style="font-size: 11px;"></h5>
            </div>
          </div>

          <div class="col-md-6">
            <div class="contact-name" style="padding-top: 20px;">
              <label>Document <span class="required" style="color:red">*</span></label>
              <input type="file" id="edit_document" value="<?php echo ($model['document']); ?>" name="document" class="form-control file-upload" accept="image/x-png,image/gif,image/jpeg" />
              <h5 class="error-msg2 hide text-danger" id="err_document" style="font-size: 11px;"></h5>
              <a href="<?php echo isset($renewalDoc) ? $renewalDoc : ''; ?> " style="color:blue;font-size:15px" target="_blank">
    <i class="fa fa-eye"></i> View  Document
</a>

            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-md-6">
            <div class="contact-name" style="padding-top: 20px;">
              <label>Start Date <span class="required" style="color:red">*</span></label>

              <input id="basicFlatpickr1" value="<?php echo date('d-m-Y', strtotime($model['start_date'])); ?>" name="start_date" class="form-control flatpickr flatpickr-input active" type="text" placeholder="Select Start Date.." require>
              <h5 class="error-msg2 hide text-danger" id="err_start_date" style="font-size: 11px;"></h5>
            </div>
          </div>

          <div class="col-md-6">
            <div class="contact-name" style="padding-top: 20px;">
              <label>Expiry Date <span class="required" style="color:red">*</span></label>

              <input type="text" id="basicFlatpickr" value="<?php echo date('d-m-Y', strtotime($model['expiry_date'])); ?>" name="expiry_date" class="form-control flatpickr flatpickr-input active" placeholder="Enter Expiry Date" require>
              <h5 class="error-msg2 hide text-danger" id="err_expiry_date" style="font-size: 11px;"></h5>
            </div>
          </div>
        </div>

        <div class="modal-footer" style="border-top: 0 none;">
          <input class="btn renewal-update" type="submit" id="btn-edit" style="background-color: #009688; color: #fff; font-weight: 600; border: 1px solid #009688; padding: 10px 25px;" value="Update">
          <button class="btn" data-dismiss="modal" style="margin-top:5px;">Discard</button>
        </div>
      </form>
  </div>
</div>

<script src="<?php echo $domainUrl . 'web/lib/js/jquery.min.js' ?>" type="text/javascript"></script>

<script>
  var url = "<?php echo $domainUrl . 'renewal/'; ?>";
  var apiUrl = "<?php echo $domainUrl . 'renewal-api/'; ?>";

  $(document).ready(function() {

    $('#basicFlatpickr1').datepicker({
      format: 'dd-mm-yyyy'
    }); //

    $('#basicFlatpickr').datepicker({
      format: 'dd-mm-yyyy'
    });

    // Hide error messages when modal is shown
    $(document).on('shown.bs.modal', '#update', function() {
      $('.text-danger').hide();
    });

    function validateform() {
      var documentName = $("#edit_document_name").val(); //
      var document = $("#edit_document").val(); //
      var startDate = $("#basicFlatpickr1").val(); //
      var expiryDate = $("#basicFlatpickr").val(); //

      $('.text-danger').show();
      if (documentName == '') {
        $('#err_document_name').removeClass("hide");
        $('#err_document_name').html(" Name cannot be empty.");
        return false;
      } else {
        $('#err_document_name').addClass("hide");
      }
      if (document == '') {
        $('#err_document').removeClass("hide");
        $('#err_document').html("Document  cannot be empty.");
        return false;
      } else {
        $('#err_document').addClass("hide");
      }
      if (startDate == '') {
        $('#err_start_date').removeClass("hide");
        $('#err_start_date').html("Start Date cannot be empty.");
        return false;
      } else {
        $('#err_start_date').addClass("hide");
      }
      if (expiryDate == '') {
        $('#err_expiry_date').removeClass("hide");
        $('#err_expiry_date').html("Expiry Date cannot be empty.");
        return false;
      } else {
        $('#err_expiry_date').addClass("hide");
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
          var data = new FormData();

          //Form data
          var form_data = $(this).serializeArray();
          console.log('form_data', form_data);
          $.each(form_data, function(key, input) {
            data.append(input.name, input.value);
          });
          //File data
          var sfile_data = $('input[name="document"]')[0].files;
          console.log('sfile_data', sfile_data);
          for (var s = 0; s < sfile_data.length; s++) {
            data.append("document", sfile_data[s]);
          }


          data.append('key', 'value');
          console.log('sss', data);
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
                processData: false,
                contentType: false,
                url: apiUrl + 'update-renewal',
                // data: $(this).serialize() + '&photo=' + file_data,
                // data: formValues,
                data: data,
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
                    text: "Certificate Details Created Successfully!",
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

  });





</script>