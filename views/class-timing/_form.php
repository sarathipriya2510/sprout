<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$domainUrl = Yii::$app->request->baseUrl . '/';
$csrfToken = Yii::$app->request->csrfToken;

// Determine whether it's create or update
$isUpdate = isset($model->id);
$formId = $isUpdate ? 'updateClassTimingForm' : 'createSessionForm';
$actionUrl = $isUpdate 
    ? Yii::$app->urlManager->createUrl(['class-timing/update', 'id' => $model->id]) 
    : Yii::$app->urlManager->createUrl(['class-timing/create-session']);
?>

<div class="class-timing-form">
    <?php $form = ActiveForm::begin([
        'id' => $formId,
        'action' => $actionUrl, // Correct URL
        'method' => 'post',
        'enableAjaxValidation' => false,
        'options' => ['class' => 'ajax-form'],
    ]); ?>

    <?php if ($isUpdate): ?>
        <?= Html::hiddenInput('id', $model->id, ['id' => 'classTimingId']) ?>  <!-- Hidden field for Update -->
    <?php endif; ?>

    <?= $form->field($model, 'session_name')->textInput([
        'maxlength' => true, 
        'id' => 'session_name', 
        'placeholder' => 'Enter Session Name'
    ]) ?>
    <h5 class="error-msg text-danger d-none" id="err1"></h5>

    <?= $form->field($model, 'start_time')->input('time', ['id' => 'start_time']) ?>
    <h5 class="error-msg text-danger d-none" id="err2"></h5>

    <?= $form->field($model, 'end_time')->input('time', ['id' => 'end_time']) ?>
    <h5 class="error-msg text-danger d-none" id="err3"></h5>

    <div class="form-group mt-3">
        <?= Html::submitButton($isUpdate ? 'Update' : 'Save', [
            'class' => $isUpdate ? 'btn btn-primary' : 'btn btn-success', 
            'id' => 'submit-btn'
        ]) ?>
        <button type="button" class="btn btn-secondary" id="discard-btn">Discard</button>
    </div>

    <?php ActiveForm::end(); ?>
</div>

<!-- jQuery and SweetAlert -->
<script src="<?= $domainUrl . 'web/lib/js/jquery.min.js' ?>"></script>
<script src="<?= $domainUrl . 'web/lib/js/sweetalert2.all.min.js' ?>"></script>

<script>
$(document).ready(function() {
    let formId = "<?= $formId ?>";
    let actionUrl = "<?= $actionUrl ?>";

    $('#' + formId).on('submit', function(event) {
        event.preventDefault();

        let sessionName = $('#session_name').val().trim();
        let startTime = $('#start_time').val().trim();
        let endTime = $('#end_time').val().trim();
        let csrfToken = '<?= Html::encode($csrfToken) ?>';

        $('.error-msg').addClass('d-none').text(''); // Reset errors
        $('#submit-btn').prop('disabled', true); // Prevent multiple submissions

        if (!sessionName) {
            $('#err1').removeClass("d-none").text("Session name cannot be empty.");
            $('#submit-btn').prop('disabled', false);
            return false;
        }

        if (!startTime) {
            $('#err2').removeClass("d-none").text("Start time is required.");
            $('#submit-btn').prop('disabled', false);
            return false;
        }

        if (!endTime) {
            $('#err3').removeClass("d-none").text("End time is required.");
            $('#submit-btn').prop('disabled', false);
            return false;
        }

        if (startTime >= endTime) {
            $('#err3').removeClass("d-none").text("End time must be later than start time.");
            $('#submit-btn').prop('disabled', false);
            return false;
        }

        let formData = new FormData(this);
        formData.append('_csrf', csrfToken);

        Swal.fire({
            title: 'Confirm Submission',
            text: "Do you want to proceed?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, Submit',
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: actionUrl,
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    beforeSend: function() {
                        Swal.fire({
                            title: 'Saving...',
                            allowOutsideClick: false,
                            didOpen: () => {
                                Swal.showLoading();
                            }
                        });
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire("Success", response.message, "success").then(() => location.reload());
                        } else {
                            Swal.fire("Failed", response.message, "error");
                        }
                    },
                    error: function(xhr, status, error) {
                        console.log("AJAX Error:", xhr.responseText);
                        Swal.fire("Error", "An error occurred while submitting.", "error");
                    },
                    complete: function() {
                        $('#submit-btn').prop('disabled', false);
                    }
                });
            } else {
                $('#submit-btn').prop('disabled', false); // Re-enable button if canceled
            }
        });
    });

    // Discard button functionality
    $('#discard-btn').on('click', function () {
        window.location.href = "<?= Yii::$app->urlManager->createUrl('class-timing/index') ?>";
    });
});
</script>
