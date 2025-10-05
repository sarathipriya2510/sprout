<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\bootstrap\Modal;
use yii\web\View;
use yii\widgets\ActiveForm;
use app\components\Helper;

/* @var $this yii\web\View */
/* @var $searchModel app\models\TimeTableSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $timeTableData array */

$this->title = 'Time Table';
$this->params['breadcrumbs'][] = $this->title;

$domainUrl = Yii::$app->params['domain_url'];

$gradeOptions = Helper::getAllGrade();
$sectionOptions = Helper::getAllSection();
$subjectOptions = Helper::getAllsubjectlist();

$gradeOptions = ['' => 'All'] + $gradeOptions;
$sectionOptions = ['' => 'All'] + $sectionOptions;


?>

<style>
    .modal-lg {
        width: 1300px; /* Adjust as needed */
    }

    .action-icons {
        cursor: pointer;
    }

    .search-buttons {
        text-align: left; /* Align buttons to the left */
    }
</style>

<link href="<?php echo $domainUrl . 'web/lib/css/apps/contacts.css'; ?>" rel="stylesheet" type="text/css"/>
<link href="<?php echo $domainUrl . 'web/lib/css/main.css'; ?>" rel="stylesheet" type="text/css"/>

<div class="time-table-index">

    <div class="row">
        <div class="col-md-12 text-left add-label" style="font-size: 30px">
            <i class="fa fa-clock-o"></i> Time Table
        </div>
    </div>

    <div class="time-table-search">
        <?php $form = ActiveForm::begin([
            'action' => ['index'], // Make sure this is ['time-table/index'] if needed
            'method' => 'get',
            'options' => ['class' => 'form-horizontal'], // Add form-horizontal class
        ]); ?>

        <div class="row">
            <div class="col-md-3">
                <div class="form-group">
                    <?= Html::label('Grade', 'grade_id', ['class' => 'col-sm-3 control-label']) ?>
                    <div class="col-sm-9">
                        <?= Html::dropDownList('TimeTableSearch[grade_id]', $searchModel->grade_id, $gradeOptions, ['class' => 'selectpicker show-menu-arrow form-control', 'id' => 'grade_id', 'data-style' => 'form-control', 'data-live-search' => 'true', 'prompt' => 'Select Grade']) ?>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="form-group">
                    <?= Html::label('Section', 'section_id', ['class' => 'col-sm-3 control-label']) ?>
                    <div class="col-sm-9">
                        <?= Html::dropDownList('TimeTableSearch[section_id]', $searchModel->section_id, $sectionOptions, ['class' => 'selectpicker show-menu-arrow form-control', 'id' => 'section_id', 'data-style' => 'form-control', 'data-live-search' => 'true', 'prompt' => 'Select Section']) ?>
                    </div>
                </div>
            </div>

            <div class="col-md-6 search-buttons" style="display: flex; align-items: center;">
                <?= Html::submitButton('Search', ['class' => 'btn btn-primary', 'style' => 'margin-right: 5px;']) ?>
                <?= Html::a('Reset', ['index'], ['class' => 'btn btn-default']) ?>
            </div>
        </div>


        <?php ActiveForm::end(); ?>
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
    ?><br>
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
                        <th>S.No</th>
                        <th>Grade</th>
                        <th>Section</th>
                        <th>Session</th>
                        <th>Monday</th>
                        <th>Tuesday</th>
                        <th>Wednesday</th>
                        <th>Thursday</th>
                        <th>Friday</th>
                        <th>Saturday</th>
                        <th>Sunday</th>
                    </tr>
                    </thead>

                </table>
            </div>
        </div>
    </div>
</div>

<?php
// Register the javascript
$js = <<< JS
    $(document).ready(function() {
        $("#grade_id").selectpicker({
            'noneSelectedText': 'Select Grade'
        });

        $("#section_id").selectpicker({
            'noneSelectedText': 'Select Section'
        });
         $('#modalButton').click(function() {
            $('#modal').modal('show')
            .find('#modalContent')
            .load($(this).attr('value'));
        });
    });
JS;
$this->registerJs($js);
?>

<?php

$data = [];
if (!empty($timeTableData)) {
    $sn = 1;
    foreach ($timeTableData as $item) {  // Changed $data to $item
        $data[] = [
            'sn' => $sn++,
            'grade' => Html::encode($gradeOptions[$item->grade_id] ?? ''),  // Changed $data to $item
            'section' => Html::encode($sectionOptions[$item->section_id] ?? ''),  // Changed $data to $item
            'session_time' => Html::encode($item->session_time ?? ''),  // Changed $data to $item
            'monday' => Html::encode($subjectOptions[$item->monday] ?? ''),  // Changed $data to $item
            'tuesday' => Html::encode($subjectOptions[$item->tuesday] ?? ''),  // Changed $data to $item
            'wednesday' => Html::encode($subjectOptions[$item->wednesday] ?? ''),  // Changed $data to $item
            'thursday' => Html::encode($subjectOptions[$item->thursday] ?? ''),  // Changed $data to $item
            'friday' => Html::encode($subjectOptions[$item->friday] ?? ''),  // Changed $data to $item
            'saturday' => Html::encode($subjectOptions[$item->saturday] ?? ''),  // Changed $data to $item
            'sunday' => Html::encode($subjectOptions[$item->sunday] ?? ''),  // Changed $data to $item
        ];
    }
}

$this->registerJs(
    "$(document).ready(function() {
        $('#zero-config').DataTable({
            data: " . json_encode($data) . ",
            columns: [
                { data: 'sn', title: 'S.No' },
                { data: 'grade', title: 'Grade' },
                { data: 'section', title: 'Section' },
                { data: 'session_time', title: 'Session' },
                { data: 'monday', title: 'Monday' },
                { data: 'tuesday', title: 'Tuesday' },
                { data: 'wednesday', title: 'Wednesday' },
                { data: 'thursday', title: 'Thursday' },
                { data: 'friday', title: 'Friday' },
                { data: 'saturday', title: 'Saturday' },
                { data: 'sunday', title: 'Sunday' },
            ],
            'dom': '<\'dt--top-section\'<\'row\'<\'col-12 col-sm-6 d-flex justify-content-sm-start justify-content-center\'l><\'col-12 col-sm-6 d-flex justify-content-sm-end justify-content-center mt-sm-0 mt-3\'f>>>' +
                '<\'table-responsive\'tr>' +
                '<\'dt--bottom-section d-sm-flex justify-content-sm-between text-center\'<\'dt--pages-count  mb-sm-0 mb-3\'i><\'dt--pagination\'p>>',
            'oLanguage': {
                'sInfo': 'Showing page _PAGE_ of _PAGES_',
                'sSearch': '<svg xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\" class=\"feather feather-search\"><circle cx=\"11\" cy=\"11\" r=\"8\"></circle><line x1=\"21\" y1=\"21\" x2=\"16.65\" y2=\"16.65\"></line></svg>',
                'sSearchPlaceholder': 'Search...',
                'sLengthMenu': 'Results :  _MENU_',
            },
            'stripeClasses': [],
            'lengthMenu': [25, 50, 75, 100],
            'pageLength': 25
        });
    });"
);
?>