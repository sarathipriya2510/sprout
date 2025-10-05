<?php

use yii\widgets\ActiveForm;
use yii\helpers\Html;
use yii\web\View;
use yii\helpers\Url;
use app\components\Helper;
use yii\bootstrap\Modal;

?>

<style>
    .btn {
        margin-top: 5px;
    }

    .error-message {
        color: red;
    }
</style>

<div id="modalUpdate">
    <div class="customer-form form-vertical">
        <form id="addContactModalTitle">
            <input type="hidden" name="id" value="<?php echo $model['id']; ?>" class="edit-id">
            <div class="row">
                <div class="col-md-6">
                    <div class="contact-name" style="padding-top: 20px;">
                        <label>Subject Code <span class="required" style="color:red">*</span></label>
                        <i class="flaticon-user-11"></i>
                        <input type="text" id="editsubject_code" value="<?php echo Html::encode($model['subject_code']); ?>" name="subject_code" class="form-control" placeholder="Enter Subject Code">
                        <span id="subject_code_error" class="error-message"></span>

                    </div>
                </div>
                <div class="col-md-6">
                    <div class="contact-remarks" style="padding-top: 20px;">
                        <label>Subject Name <span class="required" style="color:red">*</span></label>
                        <i class="flaticon-mail-26"></i>
                        <input type="text" id="editsubject_name" value="<?php echo Html::encode($model['subject_name']); ?>" name="subject_name" class="form-control" placeholder="Enter Subject Name">
                        <span id="subject_name_error" class="error-message"></span>
                    </div>
                </div>
            </div>

            <div class="modal-footer" style="border-top: 0 none;">
                <input class="btn subject-update" type="submit" id="btn-edit" style="background-color: #009688;color: #fff;font-weight: 600;border: 1px solid #009688;padding: 10px 25px;" value="Update">
                <button class="btn" data-dismiss="modal" style="margin-top:5px;"> <i class="flaticon-delete-1"></i> Discard</button>
            </div>
        </form>
    </div>
</div>

<script src="<?php echo $domainUrl . 'web/lib/js/jquery.min.js' ?>" type="text/javascript"></script>

<script>
    var url = "<?php echo $domainUrl . 'subject/'; ?>";
    var apiUrl = "<?php echo $domainUrl . 'datamaster-api/'; ?>";

    $(document).ready(function() {
        $(document).on('shown.bs.modal', '#update', function() {
           // $('.text-danger').hide(); //No need this line anymore

        });

        function validateform() {
            var subject = $("#editsubject_name").val().trim();
            var subjectCode = $("#editsubject_code").val().trim();
           // $('.text-danger').show(); // No need this line anymore
            let isValid = true;

            if (subjectCode === '') {
                $("#subject_code_error").text("Please enter subject code.").show();
                isValid = false;
            } else {
                 $("#subject_code_error").hide();  // Clear the error if it's valid
            }

             if (subject === '') {
                $("#subject_name_error").text("Please enter subject name.").show();
                 isValid = false;
            } else {
                 $("#subject_name_error").hide();  // Clear the error if it's valid
            }


            return isValid;
        }

        $("form#addContactModalTitle").on("submit", function(event) {
            event.preventDefault();
            var validated = validateform();
            if (!validated) {
                return false;
            }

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
                        url: apiUrl + 'update-subject',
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
                            $.unblockUI();

                            $("#update").modal('hide');
                            swal({
                                text: data.msg,
                                type: data.response === 'ok' ? 'success' : 'error',
                                padding: '2em'
                            }).then(function(result) {
                                if (result.value) {
                                    location.reload(true);
                                }
                            });
                        },
                         error: function (xhr, status, error) {
                            $.unblockUI();

                            let message = "Something went wrong. Please contact the administrator."; // Default error message
                            let type = 'error';

                            if (xhr && xhr.responseJSON && xhr.responseJSON.message) {
                                message = xhr.responseJSON.message; // Use the message from the JSON response if available
                            } else if (xhr && xhr.responseText) {
                                // If JSON is not returned, check for a plain text error message
                                message = xhr.responseText;
                            } else {
                                console.error("AJAX error:", status, error); // Log the error
                            }

                            swal({
                                text: message,
                                type: type,
                                padding: '2em'
                            });
                        }
                    });
                }
            });
        });

        $('#editsubject_name').on('input', function() {
            var subject = $(this).val();
            var existId = $('.edit-id').val();
            $.ajax({
                url: url + 'check-subject',
                data: {
                    'subject': subject,
                    'id': existId
                },
                type: 'POST',
                success: function(response) {
                    if (response == 1) {
                       // $('.text-danger').show(); //No need this line anymore
                        $("#subject_name_error").text("Subject already exists").show();
                        $(".subject-update").addClass("disabled");
                    } else {
                        $(".subject-update").removeClass("disabled");
                         $("#subject_name_error").hide(); // Hide the error message if valid
                    }
                },
                error: function(error) {
                    console.log(error);
                }
            });
        });
    });
</script>