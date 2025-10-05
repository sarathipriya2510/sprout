<?php
use yii\widgets\ActiveForm;
use yii\helpers\Html;
use yii\web\View;
use yii\helpers\Url;
use app\components\Helper;
use yii\bootstrap\Modal;
?>

<div class="customer-form form-vertical">
    <?php $form = ActiveForm::begin([
        'id' => 'addContactModalTitle',
        'action' => Url::to(['subject-allocation/update-subject-allocation', 'id' => $model->id]),  // Corrected URL generation
        'method' => 'post'
    ]); ?>
        <div class="row">
            <div class="row hide" id="error-message">
                <div class="col-md-12 warning"></div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <label>Grade Name <span class="required" style="color:red">*</span></label>
                    <?= Html::dropDownList(
                        'SubjectAllocationMaster[grade_id]',
                        $model->grade_id,  // Pre-select the existing grade_id
                        $gradeList,
                        ['class' => 'selectpicker show-menu-arrow form-control', 'id' => 'grade_id', 'data-style' => 'form-control', 'data-live-search' => 'true', 'prompt' => 'Please select']
                    ) ?>
                </div>
                 <div class="help-block" style="color:red"></div>
            </div>

            <div class="col-md-4">
                <div class="form-group">
                    <label>Section Name <span class="required" style="color:red">*</span></label>
                    <?= Html::dropDownList(
                        'SubjectAllocationMaster[section_id]',
                        $model->section_id, // Pre-select the existing section_id
                        $sectionsList,
                        ['class' => 'selectpicker show-menu-arrow form-control', 'id' => 'section_id', 'data-style' => 'form-control', 'data-live-search' => 'true', 'prompt' => 'Please select']
                    ) ?>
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
            <!-- Render Existing Subject Allocations -->
            <?php if (is_array($subjectAllocationItems)): ?>
                <?php foreach ($subjectAllocationItems as $key => $item): ?>
                    <div class="row copyinvitems details after-add-more exist">
                        <div class="control-group">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <?= Html::dropDownList("SubjectAllocations[{$item->id}][subject_id]", $item->subject_id, $subjectList, ['class' => 'selectpicker show-menu-arrow form-control item', 'data-style' => 'form-control', 'data-live-search' => 'true', 'id' => "subject-{$item->id}",'prompt'=>'Select Subject']) ?>
                                </div>
                                <div class="help-block" style="color:red"></div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <?= Html::dropDownList("SubjectAllocations[{$item->id}][staff_id]", $item->staff_id, $staffList, ['class' => 'selectpicker show-menu-arrow form-control staff', 'data-style' => 'form-control', 'data-live-search' => 'true', 'id' => "staff-{$item->id}",'prompt'=>'Select Staff']) ?>
                                </div>
                                 <div class="help-block" style="color:red"></div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group">
                                    <input type="number" placeholder="0" id="max_classes-<?= $item->id ?>" class="form-control qnty" name="SubjectAllocations[<?= $item->id ?>][maximum_class_per_week]" value="<?= Html::encode($item->maximum_class_per_week) ?>" onchange="calc(this.id);">
                                </div>
                                 <div class="help-block" style="color:red"></div>
                            </div>
                            <div class="col-md-2 rmbtn">
                                <?= Html::button('<i class="glyphicon glyphicon-trash" style="font-size:10px; margin-right:0px;"></i>', ['class' => 'btn btn-danger new-item-remove remove', 'data-id' => $item->id, 'type' => 'button']) ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>

            <!-- Initial Row -->
            <div class="row copyinvitems details after-add-more new-row">
                <div class="control-group">
                    <div class="col-md-3">
                        <div class="form-group">
                            <?= Html::dropDownList("SubjectAllocations[new][subject_id]", '', $subjectList, ['class' => 'selectpicker show-menu-arrow form-control item', 'data-style' => 'form-control', 'data-live-search' => 'true', 'id' => "subject-new",'prompt'=>'Select Subject']) ?>
                        </div>
                        <div class="help-block" style="color:red"></div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <?= Html::dropDownList("SubjectAllocations[new][staff_id]", '', $staffList, ['class' => 'selectpicker show-menu-arrow form-control staff', 'data-style' => 'form-control', 'data-live-search' => 'true', 'id' => "staff-new",'prompt'=>'Select Staff']) ?>
                        </div>
                         <div class="help-block" style="color:red"></div>
                    </div>

                    <div class="col-md-2">
                        <div class="form-group">
                            <input type="number" placeholder="0" id="max_classes-new" class="form-control qnty" name="SubjectAllocations[new][maximum_class_per_week]" onchange="calc(this.id);">
                        </div>
                         <div class="help-block" style="color:red"></div>
                    </div>
                    <div class="col-md-2 rmbtn">
                         <?= Html::button('<i class="glyphicon glyphicon-trash" style="font-size:10px; margin-right:0px;"></i>', ['class' => 'btn btn-danger new-item-remove remove', 'type' => 'button']) ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-12" input-group-btn style="margin-top:21px">
            <div class="row">
                <?= Html::button('<i class="glyphicon glyphicon-plus"></i> ADD', ['class' => 'btn btn-success add-more', 'type' => 'button']) ?>
            </div>
        </div>

        <div class="modal-footer" style="border-top: 0 none;">
            <?= Html::submitButton('Submit', ['class' => 'btn materialName-create', 'id' => 'btn-add', 'style' => 'background-color: #4361ee;color: #fff;font-weight: 600;border: 1px solid #4361ee;padding: 10px 25px;']) ?>
            <?= Html::button('Discard', ['class' => 'btn', 'data-dismiss' => 'modal', 'style' => 'margin-top:5px;']) ?>
        </div>
    <?php ActiveForm::end(); ?>
</div>

<?php
$js = <<< JS

    var counter = 1;
    $(".add-more").click(function () {
        var optionsValuesforitem = $("#subject-new option").map(function() {
            return $(this).val();
        }).get();
        var optionsTextitem = $("#subject-new option").map(function() {
            return $(this).text();
        }).get();

        var optionsValuesforstaff = $("#staff-new option").map(function() {
            return $(this).val();
        }).get();
        var optionsTextstaff = $("#staff-new option").map(function() {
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

         var newRow = $('<div class="row copyinvitems details after-add-more new-row">' +
            '<div class="control-group">' +
            '<div class="col-md-3"><div class="form-group"><select data-row="' + counter + '" id="subject-' + counter + '" class="selectpicker show-menu-arrow form-control item" name="SubjectAllocations[new][' + counter + '][subject_id]" data-style="form-control" data-live-search="true">' + optionsValueTextitem + '</select></div><div class="help-block" style="color:red"></div></div>' +
            '<div class="col-md-3"><div class="form-group"><select data-row="' + counter + '" id="staff-' + counter + '" class="selectpicker show-menu-arrow form-control staff" name="SubjectAllocations[new][' + counter + '][staff_id]" data-style="form-control" data-live-search="true">' + optionsValueTextstaff + '</select></div><div class="help-block" style="color:red"></div></div>' +
            '<div class="col-md-2"><div class="form-group"><input type="number" placeholder="0" id="max_classes-' + counter + '" class="form-control qnty" name="SubjectAllocations[new][' + counter + '][maximum_class_per_week]" onchange="calc(this.id);"></div><div class="help-block" style="color:red"></div></div>' +
            '<div class="col-md-2 rmbtn"><button class="btn btn-danger new-item-remove remove" type="button"><i class="glyphicon glyphicon-trash" style="font-size:10px; margin-right:0px;"></i></button></div>' +
            '</div>' +
            '</div>');

        newRow.appendTo("#product");

        // Refresh selectpicker on the newly added row
        newRow.find('.selectpicker').selectpicker();
        counter++;

    });

    $('body').off('click', '.remove').on('click', '.remove', function() {
        $(this).closest('.row').remove();
        calc('remove');

    });
JS;
$this->registerJs($js);

?>

<?php
$this->registerJs(
    <<<JS
    function calc(id) {

        var idPosition = id.split('-');
        var max_classes = Number($("#max_classes-" + idPosition[1]).val());


        if (max_classes == 0) {
            var price = null;

        }
    }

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

         // Initialize selectpicker for existing rows after the modal is shown
        $('#update').on('shown.bs.modal', function (e) {
            $('.selectpicker').selectpicker('refresh');
        });

        $(document).on('shown.bs.modal', '.modal', function() {
            $('.text-danger').hide();
        });

        $('#addContactModalTitle').on('beforeSubmit', function(e) {
            e.preventDefault(); // Prevent the form from submitting via the browser.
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

            // Validate each row of SubjectAllocationItems (existing and new)
            $('#product .copyinvitems').each(function(index) {
                var subjectId = $(this).find('.item').val();
                var staffId = $(this).find('.staff').val();
                var maxClasses = $(this).find('.qnty').val();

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
                return false; // Stop submission if client-side validation fails
            }

            var formData = form.serialize();

            // Submit via AJAX
            $.ajax({
                url: form.attr("action"), // Get the correct URL
                type: form.attr("method"),
                data: formData,
                success: function(data) {
                    if (data.success) {
                        $("#update").modal('hide');
                        swal({
                            text: data.message, // Use the message from the response
                            type: 'success',
                            padding: '2em'
                        });
                        setTimeout(function() {
                            location.reload();
                        }, 1500);

                    } else {
                      // Show error message
                       $("#error-message .warning").text(data.message);
                       $("#error-message").removeClass('hide');
                    }

                },
                error: function(jqXHR, textStatus, errorThrown) {
                    console.error("AJAX Error:", textStatus, errorThrown);
                    console.error("Response Text:", jqXHR.responseText);
                    alert("An error occurred while submitting the form. Please check the console for details.");
                }
            });
            return false;
        });

         // Handle remove button click (for existing items)
        $('#product').on('click', '.remove', function(e) {
            e.preventDefault();
            var button = $(this);
            var id = button.data('id');

            if (id) {
                // Confirm deletion (optional)
                swal({
                        title: "Are you sure?",
                        text: "Are you sure you want to delete this?",
                        type: "warning",
                        showCancelButton: true,
                        closeOnConfirm: false,
                        showLoaderOnConfirm: true
                    }, function () {
                         $.ajax({
                            url: "<?= Url::to(['subject-allocation/delete-allocation']) ?>", // Replace with your actual delete URL
                            type: "POST",
                            data: { id: id },
                            success: function(data) {
                                if (data.success) {
                                      swal(data.message, "success");
                                       button.closest('.row').remove();

                                } else {
                                     swal("Error", data.message, "error");
                                }
                            },
                            error: function(xhr, status, error) {
                                 swal("Error", "Something went wrong!", "error");
                            }
                        });
               });

                // AJAX request to delete

            } else {
                // Remove the row if it's a newly added row
                $(this).closest('.row').remove();
            }
        });
    });
JS
);
?>