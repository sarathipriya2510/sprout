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

<?php
// Add CSRF token meta tag if it's not already present
if (!isset($this->params['meta_tags']['csrf-token'])) {
    $this->registerMetaTag([
        'name' => 'csrf-token',
        'content' => Yii::$app->request->csrfToken,
    ], 'csrf-token');
}
?>

<div class="customer-form form-vertical">
    <form id="addContactModalTitle">
        <div class="row">
            <div class="col-md-6">
                <div class="contact-name" style="padding-top: 20px;">
                    <label>Subject Code <span class="required" style="color:red">*</span></label>
                    <i class="flaticon-user-11"></i>
                    <input type="text" id="Subject_code" name="subject_code" class="form-control" placeholder="Enter subject code">
                    <span> </span>
                    <h5 class="error-msg1 hide text-danger" id="err1" style="font-size: 11px;"></h5>
                </div>
            </div>
            <div class="col-md-6">
                <div class="contact-remarks" style="padding-top: 20px;">
                    <label>Subject Name <span class="required" style="color:red">*</span></label>
                    <i class="flaticon-mail-26"></i>
                    <input type="text" id="Subject_name" name="subject_name" class="form-control" placeholder="Enter subject name">
                    <span> </span>
                    <h5 class="error-msg2 hide text-danger" id="err2" style="font-size: 11px;"></h5>
                </div>
            </div>
        </div>

        <div class="modal-footer" style="border-top: 0 none;">
            <input class="btn subject-create" type="submit" id="btn-add"
                   style="background-color: #4361ee;color: #fff;font-weight: 600;border: 1px solid #4361ee;padding: 10px 25px;"
                   value="Submit">
            <button class="btn" data-dismiss="modal" style="margin-top:5px;"> <i class="flaticon-delete-1"></i>
                Discard</button>
        </div>
    </form>
</div>

<script src="<?php echo $domainUrl . 'web/lib/js/jquery.min.js' ?>" type="text/javascript"></script>

<script>
    $.ajaxSetup({  // CSRF token setup
        headers: {
            'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
        }
    });

    var url = "<?php echo $domainUrl . 'subject/'; ?>";
    var apiUrl = "<?php echo $domainUrl . 'subject-api/'; ?>";

    $(document).ready(function () {

        function validateForm() {
            let isValid = true;
            $('.text-danger').hide();

            const subjectCode = $("#Subject_code").val().trim();
            const subjectName = $("#Subject_name").val().trim();

            if (subjectCode === "") {
                $('#err1').text("Subject Code cannot be empty.").removeClass("hide").show();
                isValid = false;
            }

            if (subjectName === "") {
                $('#err2').text("Subject Name cannot be empty.").removeClass("hide").show();
                isValid = false;
            }

            return isValid;
        }

        $("form#addContactModalTitle").on("submit", function (event) {
            event.preventDefault();
            if (!validateForm()) {
                return;
            }

            const formValues = $(this).serialize();

            swal({
                title: 'Are you sure?',
                text: "You want to submit the data!",
                showCancelButton: true,
                confirmButtonText: 'Submit',
                padding: '2em'
            }).then(function (result) {
                if (result.value) {
                    $.ajax({
                        dataType: 'json',
                        type: 'POST',
                        url: apiUrl + 'create-subject',
                        data: formValues,
                        beforeSend: function () {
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
                        success: function (data) {
                            $.unblockUI();
                            $("#modal").modal('hide');

                            swal({
                                text: "Subject Created Successfully!",
                                type: 'success',
                                padding: '2em'
                            }).then(function (result) {
                                if (result.value) {
                                    location.reload(true);
                                }
                            });
                        },
                        error: function (jqXHR, textStatus, errorThrown) {
                            $.unblockUI();
                            console.error("AJAX Error:", textStatus, errorThrown, jqXHR.responseText);  // Log the full response
                            swal({
                                text: "An error occurred during subject creation. Please check the console for details.",
                                type: 'error',
                                padding: '2em'
                            });
                        }
                    });
                }
            });
        });

        $('#Subject_name').on('input', function () {
            const subject = $(this).val();
            const existId = 0;
            $.ajax({
                url: url + 'check-subject',
                data: {
                    'subject': subject,
                    'id': existId
                },
                type: 'POST',
                success: function (response) {
                    if (response == 1) {
                        $('.text-danger').show();
                        $('#err2').text("Subject is already exist").removeClass("hide").show();
                        $(".subject-create").addClass("disabled");
                    } else {
                        $(".subject-create").removeClass("disabled");
                        $('#err2').addClass("hide");
                    }
                },
                error: function (error) {
                    console.log(error);
                }
            });
        });

        $('#Subject_code').on('input', function () {
            const subjectCode = $(this).val();
            const existId = 0;
            $.ajax({
                url: url + 'check-subject-code',
                data: {
                    'subject_code': subjectCode,
                    'id': existId
                },
                type: 'POST',
                success: function (response) {
                    if (response == 1) {
                        $('.text-danger').show();
                        $('#err1').text("Subject Code is already exist").removeClass("hide").show();
                        $(".subject-create").addClass("disabled");
                    } else {
                        $(".subject-create").removeClass("disabled");
                        $('#err1').addClass("hide");
                    }
                },
                error: function (error) {
                    console.log(error);
                }
            });
        });
    });
</script>