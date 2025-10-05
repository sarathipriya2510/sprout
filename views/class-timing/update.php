<?php

use yii\helpers\Html;
use yii\web\View;
use yii\helpers\Url;
use yii\bootstrap\Modal;
use yii\widgets\ActiveForm;

$this->params['breadcrumbs'][] = 'Class Timings';
?>

<link href="<?= Yii::$app->request->baseUrl . '/web/lib/css/apps/contacts.css'; ?>" rel="stylesheet" type="text/css" />
<link href="<?= Yii::$app->request->baseUrl . '/web/lib/css/main.css'; ?>" rel="stylesheet" type="text/css" />

<div class="row">
    <div class="col-md-6 text-left add-label" style="font-size: 30px">
        <i class="fa fa-clock" aria-hidden="true"></i> Class Timings
    </div>
</div>

<?php
// Modal for Editing Class Timing
Modal::begin([
    'header' => '<h4>[Edit] Class Timing</h4>',
    'id' => 'modalUpdate',
    'size' => 'modal-lg',
    'clientOptions' => ['backdrop' => 'static', 'keyboard' => false]
]);
echo "<div id='modalUpdateContent'><div class='loader'></div></div>";
Modal::end();
?>

<div class="class-timing-update-form">
    <?php $form = ActiveForm::begin([
        'id' => 'update-form',
        // 'enableAjaxValidation' => true, // Enable AJAX validation -  REMOVED as using client-side validation
        'action' => ['class-timing/update', 'id' => $model->id], // Correct action
        'method' => 'post',
        'options' => [  // added options array
            'onsubmit' => 'return validateForm()' // Added the onsubmit event to trigger the javascript validation
        ],
    ]); ?>

    <?= $form->field($model, 'session_name')->textInput(['maxlength' => true]) ?>
    <?= $form->field($model, 'start_time')->textInput(['type' => 'time']) ?>
    <?= $form->field($model, 'end_time')->textInput(['type' => 'time']) ?>

    <div class="form-group">
        <?= Html::submitButton('Update', ['class' => 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>

<!-- jQuery -->
<script src="<?= Yii::$app->request->baseUrl . '/web/lib/js/jquery.min.js' ?>" type="text/javascript"></script>

<!-- AJAX Script for Form Submission -->
<script>
function validateForm() {
    var sessionName = document.getElementById('classtiming-session_name').value;  // Use the correct ID
    var startTime = document.getElementById('classtiming-start_time').value; // Use the correct ID
    var endTime = document.getElementById('classtiming-end_time').value; // Use the correct ID

    if (sessionName == "" || startTime == "" || endTime == "") {
        alert("Please fill in all fields.");
        return false; // Prevent form submission
    }
    return true; // Allow form submission if all fields are filled
}


$(document).ready(function() {
    $('#update-form').on('beforeSubmit', function(e) {
        e.preventDefault(); // Prevent normal form submission
        var form = $(this);
        var formData = form.serialize();

        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            data: formData,
            success: function(response) {
                if (response.success) {
                    alert(response.message);
                    $('#modalUpdate').modal('hide'); // Close modal after success
                    location.reload(); // Reload page to update data
                } else {
                    alert(response.message);
                }
            },
            error: function() {
                alert('Error updating class timing. Please try again.');
            }
        });

        return false; // Prevent default form submission
    });
});
</script>