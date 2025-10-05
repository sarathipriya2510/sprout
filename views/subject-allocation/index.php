<?php

use kartik\grid\GridView;
use yii\helpers\Html;
use yii\web\View;
use yii\helpers\Url;
use yii\bootstrap\Modal;

$this->params['breadcrumbs'][] = 'Subject Allocation';


// Ensure domainUrl is defined, or set it to the base URL
$domainUrl = Yii::$app->params['domain_url'];
?>

<style>
    .modal-lg {
        width: 1300px;
    }

    .action-icons {
        cursor: pointer;
    }
</style>

<link href="<?php echo $domainUrl . 'web/lib/css/apps/contacts.css'; ?>" rel="stylesheet" type="text/css" />
<link href="<?php echo $domainUrl . 'web/lib/css/main.css'; ?>" rel="stylesheet" type="text/css" />
<div class="row">
    <div class="col-md-6 text-left add-label" style="font-size: 30px">
        <i class="fa fa-book"></i> Subject Allocation
    </div>

    <div class="col-md-6 text-right add-label" style="padding-top: 12px">
        <?= Html::button('Add New', ['value' => Url::to(['create']), 'class' => 'btn btn-success', 'id' => 'modalButton']) ?>
    </div>
</div>

<?php
Modal::begin([
    'header' => '<h4>Add New Subject Allocation</h4>',
    'id' => 'modal',
    'size' => 'modal-lg',
    'clientOptions' => ['backdrop' => 'static', 'keyboard' => FALSE]
]);

echo "<div id ='modalContent'><div class='loader'></div></div>";
Modal::end();
?>

<?php
Modal::begin([
    'header' => '<h4>Edit Subject Allocation</h4>',
    'id' => 'update',
    'size' => 'modal-lg',
    'clientOptions' => ['backdrop' => 'static', 'keyboard' => FALSE]
]);

echo "<div id ='modalUpdate'><div class='loader'></div></div>";
Modal::end();
?>

<div class="row layout-top-spacing">
    <div class="col-xl-12 col-lg-12 col-sm-12 layout-spacing">
        <div class="widget-content widget-content-area br-6">
            <table id="zero-config" class="table table-striped" style="width:100%">
                <thead>
                <tr>
                    <th width="1%">S.No</th>
                    <th>Grade</th>
                    <th>Section</th>
                    <th>Subject</th>
                    <th>Staff</th>
                    <th class="no-content">Actions</th>
                </tr>
                </thead>
                <tbody>
                <?php
                if (!empty($groupedAllocations)) {
                    $i = 1;
                    foreach ($groupedAllocations as $key => $data) {
                        $subjectNames = [];
                        foreach ($data['subject_ids'] as $subjectId) {
                            $subjectNames[] = Html::encode($subjectList[$subjectId] ?? 'Unknown');
                        }

                        $staffNames = [];
                        foreach ($data['staff_ids'] as $staffId) {
                            $staffNames[] = Html::encode($staffList[$staffId] ?? 'Unknown');
                        }
                        ?>
                        <tr>
                            <td><?= $i++; ?></td>
                            <td><?= Html::encode($gradeList[$data['grade_id']] ?? '') ?></td>
                            <td><?= Html::encode($sectionsList[$data['section_id']] ?? '') ?></td>
                            <td><?= implode(', ', $subjectNames) ?></td>
                            <td><?= implode(', ', $staffNames) ?></td>
                            <td data-id="<?php echo $data['subject_allocation_master_id']; ?>" class="skip-export"
                                style="width:100px; text-align:center;">
                                <?= Html::a('<span class="glyphicon glyphicon-edit icons"></span>', ['update', 'id' => $data['subject_allocation_master_id']], [
                                    'class' => 'updateData',
                                    'data-toggle' => 'modal',
                                    'data-target' => '#update',
                                    'title' => 'Update',
                                ]) ?>

                                <?= Html::a('<span class="glyphicon glyphicon-trash icons remove-item"></span>', ['delete', 'id' => $data['subject_allocation_master_id']], [
                                    'title' => 'Delete',
                                    'data-confirm' => Yii::t('yii', 'Are you sure you want to delete this item?'),
                                    'data-method' => 'post',
                                ]) ?>
                            </td>
                        </tr>
                    <?php }
                } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
$js = <<< JS
    $(function(){
        $('#modalButton').click(function() {
            $('#modal').modal('show')
            .find('#modalContent')
            .load($(this).attr('value'));
        });
    });
JS;
$this->registerJs($js, View::POS_READY); ?>

<?php
$this->registerJs(
    <<<JS
    var url = "<?php echo Url::to(['delete']); ?>";

    $(document).ready(function() {
        $("body").on("click", ".remove-item", function(e) {
            e.preventDefault(); // Prevent default link behavior

            var link = $(this);
            var url = link.attr('href');

            swal({
                title: 'Are you sure?',
                text: "You want to delete the data!",
                showCancelButton: true,
                confirmButtonText: 'Delete',
                padding: '2em'
            }).then(function(result) {
                if (result.value) {
                    $.ajax({
                        dataType: 'json',
                        type: 'POST',
                        url: url, // Use the URL from the link
                        data: {
                            id: link.closest('td').data('id') // Fetch id from data attribute
                        },
                        beforeSend: function() {},
                        success: function(data) {
                             link.closest("tr").remove(); // Remove the row on success

                            swal({
                                text: "Subject Allocation Deleted Successfully!",
                                type: 'success',
                                padding: '2em'
                            })
                        },
                         error: function(jqXHR, textStatus, errorThrown) {
                            console.error("AJAX Error:", textStatus, errorThrown);
                            console.error("Response Text:", jqXHR.responseText);

                            // Attempt to parse the response text as JSON
                            try {
                                var errorResponse = JSON.parse(jqXHR.responseText);
                                var errorMessage = errorResponse.message || "An unknown error occurred.";
                                swal({
                                    text: "Error: " + errorMessage,
                                    type: 'error',
                                    padding: '2em'
                                });
                            } catch (parseError) {
                                // If parsing fails, it's likely HTML, so display a generic error
                                swal({
                                    text: "An error occurred during deletion.  Check the console for details.",
                                    type: 'error',
                                    padding: '2em'
                                });
                            }
                        },
                        complete: function() {},
                    });
                }
            });
        });
    });
JS
);
?>

<?php
$this->registerJs(
    <<<JS
    $(document).ready(function() {
        $("body").on("click", ".updateData", function(e) {
            e.preventDefault(); // Prevent default link behavior

            var link = $(this);
            var url = link.attr('href'); // Get URL from the link

            $.ajax({
                url: url,
                type: 'GET',
                success: function(data) {
                    $('#update').modal('show');
                    $('#modalUpdate').empty().append(data);
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    console.error("AJAX Error:", textStatus, errorThrown);
                    console.error("Response Text:", jqXHR.responseText);
                    alert("An error occurred while loading the update form. Please check the console for details.");
                }
            });
        });
    });
JS
);
?>
<?php
$this->registerJs(
    <<<JS
    $(document).ready(function() {
        var table = $('#zero-config').DataTable({
            "dom": "<'dt--top-section'<'row'<'col-12 col-sm-6 d-flex justify-content-sm-start justify-content-center'l><'col-12 col-sm-6 d-flex justify-content-sm-end justify-content-center mt-sm-0 mt-3'f>>>" +
                "<'table-responsive'tr>" +
                "<'dt--bottom-section d-sm-flex justify-content-sm-between text-center'<'dt--pages-count  mb-sm-0 mb-3'i><'dt--pagination'p>>",
            "oLanguage": {
                // "oPaginate": { "sPrevious": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-left"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>', "sNext": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-right"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>' },
                "sInfo": "Showing page _PAGE_ of _PAGES_",
                "sSearch": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>',
                "sSearchPlaceholder": "Search...",
                "sLengthMenu": "Results :  _MENU_",
            },
            "stripeClasses": [],
            "lengthMenu": [25, 50, 75, 100],
            "pageLength": 25
        });
    });
JS
);
?>