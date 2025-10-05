<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;

$csrfToken = Yii::$app->request->csrfToken;
?>

<div class="class-timing-form">
    <?php $form = ActiveForm::begin([
        'id' => 'class-timing-form',
        'options' => ['class' => 'ajax-form', 'onsubmit' => 'return false;'], // Prevent default submission
        'enableAjaxValidation' => false,
        'enableClientValidation' => false,
    ]); ?>

    <!-- Session Name Input -->
    <?= $form->field($model, 'session_name')->textInput([
        'maxlength' => true,
        'id' => 'session_name',
        'placeholder' => 'Enter Session Name',
        'required' => true
    ])->label('Session Name') ?>
    <h5 class="error-msg text-danger d-none" id="err1" style="color:red"></h5>

    <!-- Start Time Input -->
    <?= $form->field($model, 'start_time')->input('time', ['id' => 'start_time', 'required' => true]) ?>
    <h5 class="error-msg text-danger d-none" id="err2" style="color:red"></h5>

    <!-- End Time Input -->
    <?= $form->field($model, 'end_time')->input('time', ['id' => 'end_time', 'required' => true]) ?>
    <h5 class="error-msg text-danger d-none" id="err3" style="color:red"></h5>

    <!-- Buttons (Submit first, then Discard) -->
    <div class="form-group mt-3 d-flex justify-content-end">
        <?= Html::submitButton('Submit', [
            'class' => 'btn btn-primary px-4 me-2', // Blue Submit button
            'id' => 'submit-btn',
            'disabled' => false // enable submit
        ]) ?>
        <?= Html::button('Discard', [
            'class' => 'btn btn-link text-primary',
            'data-bs-dismiss' => 'modal',
            'id' => 'discard-btn'
        ]) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>

<!-- jQuery and SweetAlert -->
<script src="<?= Yii::$app->request->baseUrl . '/web/lib/js/jquery.min.js' ?>"></script>
<script src="<?= Yii::$app->request->baseUrl . '/web/lib/js/sweetalert2.all.min.js' ?>"></script>

<script>
$(document).ready(function() {
    let form = $('#class-timing-form');
    let submitBtn = $('#submit-btn');
    let sessionNameInput = $('#session_name');
    let sessionNameError = $('#err1');
    let startTimeInput = $('#start_time');
    let startTimeError = $('#err2');
    let endTimeInput = $('#end_time');
    let endTimeError = $('#err3');

    // Prevent default form submission
    form.on('submit', function(e) {
        e.preventDefault();
    });

    // Session Name Existence Validation on Submit
    submitBtn.on('click', function(e) {
        e.preventDefault();

        // Clear all previous errors
        sessionNameError.addClass('d-none').text('');
        startTimeError.addClass('d-none').text('');
        endTimeError.addClass('d-none').text('');

        let sessionName = sessionNameInput.val().trim();
        let startTime = startTimeInput.val();
        let endTime = endTimeInput.val();

        let isValid = true; // Flag to track overall form validity

        if (sessionName === '') {
            sessionNameError.removeClass('d-none').text('Please fill Session Name.');
            isValid = false;
        }

        if (startTime === '') {
            startTimeError.removeClass('d-none').text('Please fill Start Time.');
            isValid = false;
        }

        if (endTime === '') {
            endTimeError.removeClass('d-none').text('Please fill End Time.');
            isValid = false;
        }

        if (!isValid) {
            return; // Stop further processing if any field is invalid
        }

        $.ajax({
            url: '<?= Url::to(["class-timing/check-session-exists"]) ?>', // Create this action in your controller
            type: 'POST',
            data: { session_name: sessionName, _csrf: '<?= $csrfToken ?>' }, // Include CSRF token
            dataType: 'json',
            success: function(response) {
                if (response.exists) {
                    sessionNameError.removeClass('d-none').text('Session Name already exists.');
                } else {
                    // Session name is unique, proceed with form submission
                    // Handle AJAX submission (moved inside the else block above)
                    let formData = new FormData(form[0]);

                    $.ajax({
                        url: '<?= Url::to(["class-timing/create-session"]) ?>',
                        type: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        headers: {'X-CSRF-Token': '<?= $csrfToken ?>'}, // Ensure CSRF token
                        beforeSend: function() {
                            Swal.fire({
                                title: 'Saving...',
                                allowOutsideClick: false,
                                didOpen: () => { Swal.showLoading(); }
                            });
                        },
                        success: function(response) {
                            if (response.success) {
                                Swal.fire("Success", response.message, "success").then(() => location.reload());
                            } else {
                                Swal.fire("Failed", response.message, "error");
                            }
                        },
                        error: function(xhr) {
                            console.error("AJAX Error:", xhr.responseText);
                            Swal.fire("Error", "An error occurred while submitting.", "error");
                        },
                        complete: function() {
                            submitBtn.prop('disabled', false);
                        }
                    });
                }
            },
            error: function(xhr, status, error) {
                console.error("AJAX Error:", xhr.responseText);
                Swal.fire("Error", "An error occurred while checking session name.", "error");
            }
        });
    });

    // Discard Button - Close Modal
    $('#discard-btn').on('click', function() {
        $('#modalCreate').modal('hide');
    });
});
</script>