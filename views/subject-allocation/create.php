<?php

use yii\widgets\ActiveForm;
use yii\helpers\Html;
use yii\web\View;
use yii\helpers\Url;
use app\components\Helper;
use yii\bootstrap\Modal;

// Define your data arrays


?>

<div class="customer-form form-vertical">
    <?php $form = ActiveForm::begin(['id' => 'addContactModalTitle', 'action' => Url::to(['subject-allocation/create']), 'options' => ['enctype' => 'multipart/form-data']]); ?>
        <div class="row">
            <div class="row hide" id="error-message">
                <div class="col-md-12 warning"></div>
            </div>

            <div class="col-md-4">
                <div class="form-group">
                    <label>Grade Name <span class="required" style="color:red">*</span></label>
                    <?= Html::dropDownList('SubjectAllocationMaster[grade_id]', null, $gradeList, ['class' => 'selectpicker show-menu-arrow form-control', 'id' => 'grade_id', 'data-style' => 'form-control', 'data-live-search' => 'true', 'prompt' => 'Please select']) ?>

                </div>
                 <div class="help-block" style="color:red"></div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label>Section Name <span class="required" style="color:red">*</span></label>
                  <?= Html::dropDownList('SubjectAllocationMaster[section_id]', null, $sectionsList, ['class' => 'selectpicker show-menu-arrow form-control', 'id' => 'section_id', 'data-style' => 'form-control', 'data-live-search' => 'true', 'prompt' => 'Please select']) ?>

                </div>
                <div class="help-block" style="color:red"></div>
            </div>
        </div>

        <div class="col-md-12">
            <legend class="text-info"><small>Subject Allocation Details</small></legend>
        </div>

        <div class="row">
            <div class="col-md-3" style="font-weight:bold">Subject</div>
            <div class="col-md-3" style="font-weight:bold">Staff</div>
            <div class="col-md-2" style="font-weight:bold">Max Classes</div>
            <div class="col-md-2"></div> <!-- Empty column for the remove button -->
        </div>

        <div id="product">
            <div class="row copyinvitems details after-add-more">
                <div class="control-group">
                    <div class="col-md-3">
                        <div class="form-group">
                            <?= Html::dropDownList('SubjectAllocationItems[0][subject_id]', null, $subjectList, ['class' => 'selectpicker show-menu-arrow form-control item', 'id' => 'subject-0', 'data-style' => 'form-control', 'data-live-search' => 'true', 'prompt' => 'Select Subject']) ?>
                        </div>
                        <div class="help-block" style="color:red"></div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <?= Html::dropDownList('SubjectAllocationItems[0][staff_id]', null, $staffList, ['class' => 'selectpicker show-menu-arrow form-control staff', 'id' => 'staff-0', 'data-style' => 'form-control', 'data-live-search' => 'true', 'prompt' => 'Select Staff']) ?>
                        </div>
                        <div class="help-block" style="color:red"></div>
                    </div>

                    <div class="col-md-2">
                        <div class="form-group">
                            <input type="number" placeholder="0" id="max_classes-0" class="form-control qnty" name="SubjectAllocationItems[0][maximum_class_per_week]">
                        </div>
                        <div class="help-block" style="color:red"></div>
                    </div>
                     <div class="col-md-2">
                       <!--Initially hide the remove button -->
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-12" input-group-btn style="margin-top:21px">
            <div class="row">
                <button class="btn btn-success add-more" type="button"><i class="glyphicon glyphicon-plus"></i> ADD</button>
            </div>
        </div>

        <div class="modal-footer" style="border-top: 0 none;">
            <button class="btn materialName-create" type="submit" id="btn-add" style="background-color: #4361ee;color: #fff;font-weight: 600;border: 1px solid #4361ee;padding: 10px 25px;">Submit</button>
            <button class="btn" data-dismiss="modal" style="margin-top:5px;"> <i class="flaticon-delete-1"></i> Discard</button>
        </div>
    <?php ActiveForm::end(); ?>
</div>


<?php
$js = <<< JS

    var counter = 1;
    $(".add-more").click(function () {
        var optionsValuesforitem = $("#subject-0 option").map(function() {
            return $(this).val();
        }).get();
        var optionsTextitem = $("#subject-0 option").map(function() {
            return $(this).text();
        }).get();

        var optionsValuesforstaff = $("#staff-0 option").map(function() {
            return $(this).val();
        }).get();
        var optionsTextstaff = $("#staff-0 option").map(function() {
            return $(this).text();
        }).get();

        var optionsValueTextitem = "";
        $.each(optionsTextitem , function(index, val) {
            optionsValueTextitem=optionsValueTextitem+'<option value="'+optionsValuesforitem[index]+'">'+val+'</option>';
        });
        var optionsValueTextstaff = "";
        $.each(optionsTextstaff , function(index, val) {
            optionsValueTextstaff=optionsValueTextstaff+'<option value="'+optionsValuesforstaff[index]+'">'+val+'</option>';
        });

        var newContainer = $(document.createElement('div'));
        newContainer.after().html('<div class="row copyinvitems details after-add-more"><div class="control-group">' +
            '<div class="col-md-3"><div class="form-group"><select data-row = "'+counter+'" id="subject-' + counter +'" class="selectpicker show-menu-arrow form-control item" name="SubjectAllocationItems['+ counter +'][subject_id]" data-style="form-control" data-live-search="true"><option value="">Select Subject</option>'+optionsValueTextitem+'</select></div><div class="help-block" style="color:red"></div></div>'+
            '<div class="col-md-3"><div class="form-group"><select data-row = "'+counter+'" id="staff-' + counter +'" class="selectpicker show-menu-arrow form-control staff" name="SubjectAllocationItems['+ counter +'][staff_id]" data-style="form-control" data-live-search="true"><option value="">Select Staff</option>'+optionsValueTextstaff+'</select></div><div class="help-block" style="color:red"></div></div>'+
            '<div class="col-md-2"><div class="form-group"><input type="number" placeholder="0" id="max_classes-' + counter + '" class="form-control qnty" name="SubjectAllocationItems['+ counter +'][maximum_class_per_week]"></div><div class="help-block" style="color:red"></div></div>'+
             '<div class="col-md-2"><div class="rmbtn"><button class="btn btn-danger new-item-remove remove" type="button"><i class="glyphicon glyphicon-trash" style="font-size:10px; margin-right:0px;"></i></button></div></div>'+
            '</div></div>');
        newContainer.appendTo("#product");
        counter++;
        $(".item").selectpicker({
            'noneSelectedText': 'Please select'
        });
        $(".staff").selectpicker({
            'noneSelectedText': 'Please select'
        });

    });

    $('body').on('click', '.remove', function() {
        $(this).parents('.copyinvitems').remove();
        //calc('remove');  //If you still need this, uncomment.
    });
JS;
$this->registerJs($js);

?>


<?php
$this->registerJs(
    <<<JS
    $(document).ready(function() {
        $("#grade_id").selectpicker({
            'noneSelectedText': 'Please select'
        });

        $("#section_id").selectpicker({
            'noneSelectedText': 'Please select'
        });

        $(".item").selectpicker({
            'noneSelectedText': 'Please select'
        });
        $(".staff").selectpicker({
            'noneSelectedText': 'Please select'
        });

        $(document).on('shown.bs.modal', '.modal', function() {
            $('.text-danger').hide();
        });

        $('#addContactModalTitle').on('beforeSubmit', function(e) {
            e.preventDefault();
            var form = $(this);
            var isValid = true;

            // Validate Grade and Section (Master form fields)
            if ($('#grade_id').val() === '') {
                $('#grade_id').closest('.form-group').next('.help-block').text('Please select a Grade.');
                isValid = false;
            } else {
                $('#grade_id').closest('.form-group').next('.help-block').text(''); // Clear error
            }

            if ($('#section_id').val() === '') {
                $('#section_id').closest('.form-group').next('.help-block').text('Please select a Section.');
                isValid = false;
            } else {
                $('#section_id').closest('.form-group').next('.help-block').text(''); // Clear error
            }

            // Validate each row of SubjectAllocationItems
            $('.copyinvitems').each(function(index) {
                var subjectId = $(this).find('.item').val();
                var staffId = $(this).find('.staff').val();
                var maxClasses = $(this).find('.qnty').val(); // Get value of max_classes

                if (subjectId === '') {
                    $(this).find('.item').closest('.form-group').next('.help-block').text('Please select a Subject.');
                    isValid = false;
                } else {
                    $(this).find('.item').closest('.form-group').next('.help-block').text(''); // Clear error
                }

                if (staffId === '') {
                    $(this).find('.staff').closest('.form-group').next('.help-block').text('Please select a Staff.');
                    isValid = false;
                } else {
                    $(this).find('.staff').closest('.form-group').next('.help-block').text(''); // Clear error
                }

                if (maxClasses === '') {
                    $(this).find('.qnty').closest('.form-group').next('.help-block').text('Please fill this field.');
                    isValid = false;
                } else {
                    $(this).find('.qnty').closest('.form-group').next('.help-block').text(''); // Clear error
                }

                if (isNaN(maxClasses)) {
                    $(this).find('.qnty').closest('.form-group').next('.help-block').text('Please enter the number only.');
                    isValid = false;
                } else {
                    $(this).find('.qnty').closest('.form-group').next('.help-block').text(''); // Clear error
                }
            });

            if (!isValid) {
               // alert('Please fill in all required fields.'); // Optional general alert
                return false; // Stop submission if client-side validation fails
            }


           swal({
                title: 'Are you sure?',
                text: "You want to submit the data!",
                showCancelButton: true,
                confirmButtonText: 'Submit',
                padding: '2em'
            }).then(function (result) {
                if (result.value) {
                    // Serialize form data, including dynamic SubjectAllocationItems
                    var formData = new FormData(form[0]);

                    // Submit via AJAX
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
                                    text: "Subject Allocation Created Successfully!",
                                    type: 'success',
                                    padding: '2em'
                                }).then(function (result) {
                                    if (result.value) {
                                        location.reload(true);
                                    }
                                });

                            } else {
                                // Handle errors
                                console.error("Error during form submission:", data.errors);
                                // Display errors in the form
                                 if (data.errors) {
                                    // Clear existing errors
                                    $('.help-block').text('');

                                    // Loop through errors and display them
                                    for (var attribute in data.errors) {
                                        if (data.errors.hasOwnProperty(attribute)) {
                                            var errorMessages = data.errors[attribute];
                                            // Handle nested errors for SubjectAllocationItems
                                            if (attribute.startsWith('SubjectAllocationItems')) {
                                                var parts = attribute.match(/SubjectAllocationItems\[(\d+)\]\[(.*)\]/);
                                                if (parts && parts.length === 3) {
                                                    var index = parts[1];
                                                    var field = parts[2];
                                                    var inputField = $('[name="SubjectAllocationItems[' + index + '][' + field + ']"]');
                                                    inputField.closest('.form-group').find('.help-block').text(errorMessages.join(', '));
                                                } else {
                                                     var parts = attribute.match(/SubjectAllocationItems\[new(\d+)\]\[(.*)\]/);
                                                        if (parts && parts.length === 3) {
                                                            var index = parts[1];
                                                            var field = parts[2];
                                                             var inputField = $('[name="SubjectAllocationItems[new' + index + '][' + field + ']"]');
                                                            inputField.closest('.form-group').find('.help-block').text(errorMessages.join(', '));
                                                        }
                                                }
                                            } else {
                                                var inputField = $('[name="' + attribute + '"]');
                                                inputField.closest('.form-group').find('.help-block').text(errorMessages.join(', '));
                                            }
                                        }
                                    }
                                } else {
                                    // Generic error message if no specific errors are returned
                                    swal({
                                        title: "Error!",
                                        text: "An unexpected error occurred.",
                                        type: "error",
                                        html: true,
                                        padding: '2em'
                                    });
                                }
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
            return false;


        });
    });
JS
);
?>