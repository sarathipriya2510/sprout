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
                  <div class="contact-name" style="padding-top: 20px;">
                    <label>Exam <span class="required" style="color:red">*</span></label>
                    <i class="flaticon-user-11"></i>
                    <input type="text" id="edit_exam_name" value="<?php echo $model['exam']; ?>" name="exam" class="form-control" placeholder="Enter Exam">
                    <span> &nbsp;</span>
                    <h5 class="error-msg2 hide text-danger" id="err2" style="font-size: 11px;"> </h5>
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
        <input class="btn exam-update" type="submit" id="btn-edit" style="background-color: #009688;color: #fff;font-weight: 600;border: 1px solid #009688;padding: 10px 25px;" value="Update">
        <button class="btn" data-dismiss="modal" style="margin-top:5px;"> <i class="flaticon-delete-1"></i> Discard</button>
      </div>
    </form>
  </div>
</div>

<script src="<?php echo $domainUrl . 'web/lib/js/jquery.min.js' ?>" type="text/javascript"></script>

<script>
  var url = "<?php echo $domainUrl . 'exam/'; ?>";
  var apiUrl = "<?php echo $domainUrl . 'datamaster-api/'; ?>";
  $(document).ready(function() {
    $(document).on('shown.bs.modal', '#update', function() {
      $('.text-danger').hide();
    });
    
    function validateform() {
      var exam = $("#edit_exam_name").val();
      $('.text-danger').show();
      if (exam == '') {
        $('#err2').removeClass("hide");
        $('#err2').html("Exam  cannot be empty.");
        return false;
      } else {
        $('#err2').addClass("hide");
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
                url: apiUrl + 'update-exam',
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

                  $("#update").modal('hide');
                  swal({
                    text: "Exam Updated Successfully!",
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

    /* Remove Item */


    $('#edit_exam_name').on('input', function() {

      var exam = $(this).val();
      var existId = $('.edit-id').val();
      $.ajax({
        url: url + 'check-exam',
        data: {
          'exam': exam,
          'id': existId
        },
        type: 'POST',
        success: function(response) {

          if (response == 1) {
            $('.text-danger').show();
            $('.error-msg2').removeClass("hide");
            $('.error-msg2').html("Exam is already exist");
            $(".exam-update").addClass("disabled");
            return false;
          } else {
            $(".exam-update").removeClass("disabled");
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