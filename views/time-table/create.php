<?php

use yii\widgets\ActiveForm;
use yii\helpers\Html;
use yii\web\View;
use yii\helpers\Url;
use app\components\Helper; // If you are using helper class
use yii\bootstrap\Modal;
use yii\helpers\ArrayHelper;

// Fetch options from Helper class
$gradeOptions = Helper::getAllGrade();
$sectionOptions = Helper::getAllSection();
$sessionOptions = Helper::getAllTimingList();
$subjectOptions = Helper::getAllsubjectlist();

// Add a "Select" option to each, if needed
?>

<style>
    .error-message {
        color: red;
        display: none; /* Hide by default */
    }
</style>

<div class="time-table-form form-vertical">
    <?php $form = ActiveForm::begin(['id' => 'addTimeTableForm', 'action' => Url::to(['time-table/create']), 'options' => ['enctype' => 'multipart/form-data']]); ?>

    <div class="row">
        <div class="row hide" id="error-message">
            <div class="col-md-12 warning"></div>
        </div>

        <div class="col-md-4">
            <div class="form-group">
                <label>Time Table ID <span class="required" style="color:red">*</span></label>
                <?= Html::textInput('TimeTable[time_table_id]', null, ['class' => 'form-control', 'id' => 'time_table_id']) ?>
                <span id="time_table_id_error" class="error-message">Please fill out this field.</span>
            </div>
        </div>

        <div class="col-md-4">
            <div class="form-group">
                <label>Grade <span class="required" style="color:red">*</span></label>
                <?= Html::dropDownList('TimeTable[grade_id]', null, $gradeOptions, ['class' => 'selectpicker show-menu-arrow form-control', 'id' => 'grade_id', 'data-style' => 'form-control', 'data-live-search' => 'true',  'prompt' => 'Please Select']) ?>
                <span id="grade_id_error" class="error-message">Please select a grade.</span>
            </div>
        </div>

        <div class="col-md-4">
            <div class="form-group">
                <label>Section <span class="required" style="color:red">*</span></label>
                <?= Html::dropDownList('TimeTable[section_id]', null, $sectionOptions, ['class' => 'selectpicker show-menu-arrow form-control', 'id' => 'section_id', 'data-style' => 'form-control', 'data-live-search' => 'true',  'prompt' => 'Please Select']) ?>
                <span id="section_id_error" class="error-message">Please select a section.</span>
            </div>
        </div>
    </div>

    <div class="col-md-12">
        <legend class="text-info"><small>Time Table Details</small></legend>
    </div>

    <div class="row">
        <div class="col-md-3">
            <div class="form-group">
                <label>Session Time <span class="required" style="color:red">*</span></label>
                <?= Html::dropDownList('TimeTable[session_time]', null, $sessionOptions, ['class' => 'selectpicker show-menu-arrow form-control', 'id' => 'session_time', 'data-style' => 'form-control', 'data-live-search' => 'true',  'prompt' => 'Please Select']) ?>
                <span id="session_time_error" class="error-message">Please select a session time.</span>
            </div>
        </div>

        <div class="col-md-3">
            <div class="form-group">
                <label>Sunday <span class="required" style="color:red">*</span></label>
                <?= Html::dropDownList('TimeTable[sunday]', null, $subjectOptions, ['class' => 'selectpicker show-menu-arrow form-control', 'id' => 'sunday', 'data-style' => 'form-control', 'data-live-search' => 'true',  'prompt' => 'Please Select']) ?>
                <span id="sunday_error" class="error-message">Please select a subject for Sunday.</span>
            </div>
        </div>

        <div class="col-md-3">
            <div class="form-group">
                <label>Monday <span class="required" style="color:red">*</span></label>
                <?= Html::dropDownList('TimeTable[monday]', null, $subjectOptions, ['class' => 'selectpicker show-menu-arrow form-control', 'id' => 'monday', 'data-style' => 'form-control', 'data-live-search' => 'true',  'prompt' => 'Please Select']) ?>
                <span id="monday_error" class="error-message">Please select a subject for Monday.</span>
            </div>
        </div>

        <div class="col-md-3">
            <div class="form-group">
                <label>Tuesday <span class="required" style="color:red">*</span></label>
                <?= Html::dropDownList('TimeTable[tuesday]', null, $subjectOptions, ['class' => 'selectpicker show-menu-arrow form-control', 'id' => 'tuesday', 'data-style' => 'form-control', 'data-live-search' => 'true',  'prompt' => 'Please Select']) ?>
                <span id="tuesday_error" class="error-message">Please select a subject for Tuesday.</span>
            </div>
        </div>
    </div>

    <div class="row"> <!-- New Row for Wednesday, Thursday, Friday, Saturday -->
        <div class="col-md-3">
            <div class="form-group">
                <label>Wednesday <span class="required" style="color:red">*</span></label>
                <?= Html::dropDownList('TimeTable[wednesday]', null, $subjectOptions, ['class' => 'selectpicker show-menu-arrow form-control', 'id' => 'wednesday', 'data-style' => 'form-control', 'data-live-search' => 'true',  'prompt' => 'Please Select']) ?>
                <span id="wednesday_error" class="error-message">Please select a subject for Wednesday.</span>
            </div>
        </div>

        <div class="col-md-3">
            <div class="form-group">
                <label>Thursday <span class="required" style="color:red">*</span></label>
                <?= Html::dropDownList('TimeTable[thursday]', null, $subjectOptions, ['class' => 'selectpicker show-menu-arrow form-control', 'id' => 'thursday', 'data-style' => 'form-control', 'data-live-search' => 'true',  'prompt' => 'Please Select']) ?>
                <span id="thursday_error" class="error-message">Please select a subject for Thursday.</span>
            </div>
        </div>

        <div class="col-md-3">
            <div class="form-group">
                <label>Friday <span class="required" style="color:red">*</span></label>
                <?= Html::dropDownList('TimeTable[friday]', null, $subjectOptions, ['class' => 'selectpicker show-menu-arrow form-control', 'id' => 'friday', 'data-style' => 'form-control', 'data-live-search' => 'true',  'prompt' => 'Please Select']) ?>
                <span id="friday_error" class="error-message">Please select a subject for Friday.</span>
            </div>
        </div>

        <div class="col-md-3">
            <div class="form-group">
                <label>Saturday <span class="required" style="color:red">*</span></label>
                <?= Html::dropDownList('TimeTable[saturday]', null, $subjectOptions, ['class' => 'selectpicker show-menu-arrow form-control', 'id' => 'saturday', 'data-style' => 'form-control', 'data-live-search' => 'true',  'prompt' => 'Please Select']) ?>
                <span id="saturday_error" class="error-message">Please select a subject for Saturday.</span>
            </div>
        </div>
    </div>

    <div class="modal-footer" style="border-top: 0 none;">
        <button class="btn materialName-create" type="button" id="btn-add" style="background-color: #4361ee;color: #fff;font-weight: 600;border: 1px solid #4361ee;padding: 10px 25px;">Submit</button>
        <button class="btn" data-dismiss="modal" style="margin-top:5px;"> <i class="flaticon-delete-1"></i> Discard</button>
    </div>

    <?php ActiveForm::end(); ?>
</div>

<?php
$js = <<< JS
    $(document).ready(function() {
        // Initialize all selectpickers after the modal is shown
        $(document).on('shown.bs.modal', '#modal', function() {
            $('select.selectpicker').selectpicker('refresh');
        });

       // $(document).on('shown.bs.modal', '.modal', function() { //This code line not needed
       //     $('.text-danger').hide();
       // });

       $('#btn-add').on('click', function(e) {
            e.preventDefault();

            // Reset error messages
            $('.error-message').hide();

            var isValid = true;

            // Validate Time Table ID
            if ($('#time_table_id').val() == '') {
                $('#time_table_id_error').show();
                isValid = false;
            }

            // Validate Grade
            if ($('#grade_id').val() == '') {
                $('#grade_id_error').show();
                isValid = false;
            }

            // Validate Section
            if ($('#section_id').val() == '') {
                $('#section_id_error').show();
                isValid = false;
            }

             // Validate Session Time
            if ($('#session_time').val() == '') {
                $('#session_time_error').show();
                isValid = false;
            }

            // Validate Sunday
            if ($('#sunday').val() == '') {
                $('#sunday_error').show();
                isValid = false;
            }

            // Validate Monday
            if ($('#monday').val() == '') {
                $('#monday_error').show();
                isValid = false;
            }

            // Validate Tuesday
            if ($('#tuesday').val() == '') {
                $('#tuesday_error').show();
                isValid = false;
            }

            // Validate Wednesday
            if ($('#wednesday').val() == '') {
                $('#wednesday_error').show();
                isValid = false;
            }

            // Validate Thursday
            if ($('#thursday').val() == '') {
                $('#thursday_error').show();
                isValid = false;
            }

            // Validate Friday
            if ($('#friday').val() == '') {
                $('#friday_error').show();
                isValid = false;
            }

            // Validate Saturday
            if ($('#saturday').val() == '') {
                $('#saturday_error').show();
                isValid = false;
            }

            if (!isValid) {
                return false; // Stop further execution
            }

            swal({
                title: 'Are you sure?',
                text: "You want to submit the data!",
                showCancelButton: true,
                confirmButtonText: 'Submit',
                padding: '2em'
            }).then(function (result) {
                if (result.value) {
                    var form = $('#addTimeTableForm');
                    var formData = new FormData(form[0]);

                    $.ajax({
                        url: form.attr("action"),
                        type: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(data) {
                            console.log("Success response:", data);
                            if (data.success) {
                                $("#modal").modal('hide');
                                swal({
                                    text: "TimeTable Created Successfully!",
                                    type: 'success',
                                    padding: '2em'
                                }).then(function (result) {
                                    if (result.value) {
                                        location.reload();
                                    }
                                });
                            } else {
                                // Handle errors
                                console.error("Error during form submission:", data.errors);
                                var errorText = "";
                                $.each(data.errors, function(key, value) {
                                    errorText += value + "<br>";
                                });
                                swal({
                                    title: "Error!",
                                    text: errorText,
                                    type: "error",
                                    html: true,
                                    padding: '2em'
                                });
                            }
                        },
                        error: function(jqXHR, textStatus, errorThrown) {
                            console.error("AJAX Error:", textStatus, errorThrown);
                            console.error("Response Text:", jqXHR.responseText);
                            alert("An error occurred while submitting the form. Please check the console for details.");
                        }
                    });
                }
            });
        });
    });
JS;
$this->registerJs($js);
?>