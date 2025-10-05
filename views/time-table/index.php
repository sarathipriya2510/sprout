<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\bootstrap\Modal;
use yii\web\View;
use app\components\Helper;

/* @var $this yii\web\View */
$this->title = 'Time Table';
$this->params['breadcrumbs'][] = $this->title;
$schoolCode = Helper::getSchoolCode();
$domainUrl = Yii::$app->params['domain_url'];

// Get options from Helper class
$gradeOptions = Helper::getAllGrade();
$sectionOptions = Helper::getAllSection();
$subjectOptions = Helper::getAllsubjectlist();

// Add a "Select" option to each, if needed
$gradeOptions = ['' => 'Select'] + $gradeOptions;  // Prepend 'Select'
$sectionOptions = ['' => 'Select'] + $sectionOptions;
$subjectOptions = ['' => 'Select'] + $subjectOptions;

?>

<style>
    .modal-lg {
        width: 1300px; /* Adjust as needed */
    }

    .action-icons {
        cursor: pointer;
    }
</style>

<link href="<?php echo $domainUrl . 'web/lib/css/apps/contacts.css'; ?>" rel="stylesheet" type="text/css"/>
<link href="<?php echo $domainUrl . 'web/lib/css/main.css'; ?>" rel="stylesheet" type="text/css"/>

<div class="time-table-index">

    <div class="row">
        <div class="col-md-6 text-left add-label" style="font-size: 30px">
            <i class="fa fa-clock-o"></i> Time Table
        </div>

        <div class="col-md-6 text-right add-label" style="padding-top: 12px">
            <?= Html::button('Add New', ['value' => Url::to(['create']), 'class' => 'btn btn-success', 'id' => 'modalButton']) ?>
        </div>
    </div>

    <?php
    Modal::begin([
        'header' => '<h4>Add New Time Table</h4>',
        'id' => 'modal',
        'size' => 'modal-lg',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => FALSE]
    ]);

    echo "<div id ='modalContent'><div class='loader'></div></div>";
    Modal::end();
    ?>

    <?php
    Modal::begin([
        'header' => '<h4>Edit Time Table</h4>',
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
                        <th>Time Table Id</th>
                        <th>Grade</th>
                        <th>Section</th>
                        <th>Session</th>
                        <th>Subject</th>
                        <th>Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php
                    // Ensure $schoolCode is trimmed and valid
                    $schoolCode = trim($schoolCode, '_'); // Remove leading/trailing underscores
                    $tableName = $schoolCode . "_time_table"; // Construct table name

                    // Debugging: Output the table name to verify it's correct
                    echo "<!-- Debug: Table Name = $tableName -->";

                    try {
                        // Fetch data from the dynamically constructed table
                        $getData = Yii::$app->db2->createCommand("
                            SELECT
                                tt.id,
                                tt.session_time,
                                tt.sunday,
                                tt.monday,
                                tt.tuesday,
                                tt.wednesday,
                                tt.thursday,
                                tt.friday,
                                tt.saturday,
                                tt.time_table_id,
                                tt.grade_id,
                                tt.section_id,
                                tt.academic_year
                            FROM `" . $tableName . "` tt
                        ")->queryAll();

                        if (!empty($getData)) {
                            foreach ($getData as $key => $data) {
                                ?>
                                <tr>
                                    <td><?= Html::encode($key + 1); ?></td>
                                    <td><?= Html::encode($data['time_table_id'] ?? '') ?></td>
                                    <td><?= Html::encode($gradeOptions[$data['grade_id']] ?? '') ?></td>
                                    <td><?= Html::encode($sectionOptions[$data['section_id']] ?? '') ?></td>
                                    <td><?= Html::encode($data['session_time'] ?? '') ?></td>
                                    <td>
                                      <?= Html::encode($subjectOptions[$data['sunday']] ?? '') ?>-Sunday<br>
                                       <?= Html::encode($subjectOptions[$data['monday']] ?? '') ?>-Monday<br>
                                       <?= Html::encode($subjectOptions[$data['tuesday']] ?? '') ?>-Tuesday<br>
                                       <?= Html::encode($subjectOptions[$data['wednesday']] ?? '') ?>-Wednesday<br>
                                       <?= Html::encode($subjectOptions[$data['thursday']] ?? '') ?>-Thursday<br>
                                       <?= Html::encode($subjectOptions[$data['friday']] ?? '') ?>-Friday<br>
                                       <?= Html::encode($subjectOptions[$data['saturday']] ?? '') ?>-Saturday
                                    </td>
                                    <td data-id="<?php echo $data['id']; ?>" class="skip-export"
                                        style="width:100px; text-align:center;">

                                        <?= Html::a('<span class="glyphicon glyphicon-edit icons"></span>', ['update', 'id' => $data['id']], [
                                            'class' => 'updateData',
                                            'data-toggle' => 'modal',
                                            'data-target' => '#update',
                                            'title' => 'Update',
                                        ]) ?>

                                        <?= Html::a('<span class="glyphicon glyphicon-trash icons remove-item"></span>', ['delete', 'id' => $data['id']], [
                                            'title' => 'Delete',
                                            'data-confirm' => Yii::t('yii', 'Are you sure you want to delete this item?'),
                                            'data-method' => 'post',
                                        ]) ?>
                                    </td>
                                </tr>
                                <?php
                            }
                        } else {
                            echo '<tr><td colspan="7">No data found.</td></tr>';
                        }
                    } catch (\yii\db\Exception $e) {
                        // Handle database exceptions
                        echo '<tr><td colspan="7">Error fetching data: ' . $e->getMessage() . '</td></tr>';
                    }
                    ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php
$js = <<<JS
    $(function(){
        $('#modalButton').click(function() {
            $('#modal').modal('show')
            .find('#modalContent')
            .load($(this).attr('value'));
        });
    });
JS;
$this->registerJs($js, View::POS_READY);
?>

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
                                text: "Time Table Deleted Successfully!",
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
                                var errorMessage = errorResponse.message || errorResponse.error || "An unknown error occurred."; //try to get error message from the response
                                swal({
                                    text: "Error: " + errorMessage,
                                    type: 'error',
                                    padding: '2em'
                                });
                            } catch (parseError) {
                                // If parsing fails, it's likely HTML or plain text, so display the raw response.
                                swal({
                                    text: "An error occurred: " + jqXHR.responseText,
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