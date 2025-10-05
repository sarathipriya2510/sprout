<?php

use yii\widgets\ActiveForm;
use yii\helpers\Html;
use yii\web\View;
use yii\helpers\ArrayHelper;
use app\components\Helper;
use yii\bootstrap\Modal;

$this->title = 'Create Certificate';
?>

<style>
  /* Star animation */
  @keyframes star {
    0% {
      transform: scale(1);
      opacity: 1;
    }

    50% {
      transform: scale(1.5);
      opacity: 0.5;
    }

    100% {
      transform: scale(1);
      opacity: 1;
    }
  }

  /* Apply star animation on hover */
  .star-animation:hover::before {
    content: ' ★ ';
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    font-size: 20px;
    color: rgb(22, 2, 54);
    animation: star 0.5s ease-in-out;
  }

  /* Additional hover effects for buttons */
  .btn:hover {
    background-color: #4cc9f0;
    transform: translateY(-2px);
  }

  /* Specific styles for the Discard button */
  .btn[data-dismiss="modal"]:hover {
    background-color: #ff2770;
    border-color: #ff2770;
  }
</style>


<div class="customer-form form-vertical">
  <form id="addContactModalTitle" method="post" enctype="multipart/form-data">

    <div class="row">
      <div class="col-md-6">
        <div class="contact-name" style="padding-top: 0px;">
          <label> Name <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input type="text" id="document_name" name="document_name" class="form-control" placeholder="Enter Document Name" required>
          <span> &nbsp;</span>
          <h5 class="error-msg6 hide text-danger" id="err6" style="font-size: 11px;"> </h5>
        </div>
      </div>

      <div class="col-md-6">
        <div class="contact-name" style="padding-top: 0px;">
          <label for="document">Document <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input type="file" id="document" name="document" class="form-control file-upload" required accept="image/x-png,image/gif,image/jpeg" />
          <span> &nbsp;</span>
          <h5 class="error-msg1 hide text-danger" id="err1" style="font-size: 11px;"> </h5>
        </div>
      </div>

    </div>

    <div class="row">
      <div class="col-md-6">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Start Date <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input id="basicFlatpickr1" name="start_date" class="form-control flatpickr flatpickr-input active" type="text" placeholder="Select Start Date.." require>
          <span> &nbsp;</span>
          <h5 class="error-msg4 hide text-danger" id="err4" style="font-size: 11px;"> </h5>
        </div>
      </div>

      <div class="col-md-6">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Expiry Date <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input type="text" id="basicFlatpickr" name="expiry_date" class="form-control flatpickr flatpickr-input active" placeholder="Enter Expiry Date" require>
          <span> &nbsp;</span>
          <h5 class="error-msg5 hide text-danger" id="err5" style="font-size: 11px;"> </h5>
        </div>
      </div>

    </div>

    <!-- button -->
    <div class="modal-footer" style="border-top: 0 none;">
      <input class="btn renewal-create" type="submit" id="btn-add" style="background-color: #4361ee;color: #fff;font-weight: 600;border: 1px solid #4361ee;padding: 10px 25px;" value="Submit">
      <button class="btn " id="star-animation" data-dismiss="modal" style="margin-top:5px;">
        <i class="flaticon-delete-1"></i> Discard</button>
    </div>
  </form>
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
    }); //

    $(document).on('shown.bs.modal', '.modal', function() {
      $('.text-danger').hide();
    });

   
    function validateform() {
      var documentName = $("#document_name").val(); //
      var document = $("#document").val(); //
      var startDate = $("#basicFlatpickr1").val(); //
      var expiryDate = $("#basicFlatpickr").val(); //

      $('.text-danger').show();
      if (documentName == '') {
        $('#err6').removeClass("hide");
        $('#err6').html("document Name cannot be empty.");
        return false;
      } else {
        $('#err6').addClass("hide");
      }
      if (document == '') {
        $('#err1').removeClass("hide");
        $('#err1').html("Document  cannot be empty.");
        return false;
      } else {
        $('#err1').addClass("hide");
      }
      if (startDate == '') {
        $('#err4').removeClass("hide");
        $('#err4').html("Start Date cannot be empty.");
        return false;
      } else {
        $('#err4').addClass("hide");
      }
      if (expiryDate == '') {
        $('#err5').removeClass("hide");
        $('#err5').html("Expiry Date cannot be empty.");
        return false;
      } else {
        $('#err5').addClass("hide");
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
                url: apiUrl + 'create-renewal',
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
                    text: "Renewal Details Created Successfully!",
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