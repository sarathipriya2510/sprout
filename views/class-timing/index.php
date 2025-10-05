<?php

use kartik\grid\GridView;
use yii\helpers\Html;
use yii\web\View;
use yii\helpers\Url;
use yii\bootstrap\Modal;

$this->title = 'Class Timings';
$this->params['breadcrumbs'][] = $this->title;

$domainUrl = Yii::$app->request->baseUrl . '/';

$headerStyle = [
    'background-color' => '#ADD8E6',
    'color' => '#00008B',
    'text-align' => 'center',
    'font-weight' => 'bold',
    'text-transform' => 'uppercase',
];
?>

<link href="<?= $domainUrl . 'web/lib/css/apps/contacts.css'; ?>" rel="stylesheet" type="text/css" />
<link href="<?= $domainUrl . 'web/lib/css/main.css'; ?>" rel="stylesheet" type="text/css" />

<div class="row">
    <div class="col-md-6 text-left add-label" style="font-size: 30px">
        <i class="fa fa-clock" aria-hidden="true"></i> <?= Html::encode($this->title) ?>
    </div>
    <div class="col-md-6 text-right add-label" style="padding-top: 12px">
        <?= Html::button('New Timing', ['id' => 'createNewSession', 'class' => 'btn btn-success']) ?>
    </div>
</div>

<!-- Create Modal -->
<?php
Modal::begin([
    'header' => '<h4>[New] Class Timing</h4>',
    'id' => 'modalCreate',
    'size' => 'modal-lg',
    'clientOptions' => ['backdrop' => 'static', 'keyboard' => false]
]);
echo "<div id='modalCreateContent'><div class='loader'></div></div>";
Modal::end();
?>

<!-- Update Modal -->
<?php
Modal::begin([
    'header' => '<h4>[Edit] Class Timing</h4>',
    'id' => 'update',
    'size' => 'modal-lg',
    'clientOptions' => ['backdrop' => 'static', 'keyboard' => false]
]);
echo "<div id ='modalUpdate'><div class='loader'></div></div>";
Modal::end();
?>

<div class="row layout-top-spacing" id="cancel-row">
    <div class="col-xl-12 col-lg-12 col-sm-12 layout-spacing">
        <div class="widget-content widget-content-area br-6">
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'columns' => [
                    [
                        'class' => 'yii\grid\SerialColumn',
                        'header' => 'S.NO',
                        'headerOptions' => ['style' => Html::cssStyleFromArray($headerStyle)],
                        'contentOptions' => ['style' => 'text-align:center'],
                    ],
                    [
                        'attribute' => 'session_name',
                        'label' => 'Session Name',
                        'headerOptions' => ['style' => Html::cssStyleFromArray($headerStyle)],
                        'contentOptions' => ['style' => 'text-align:center'],
                    ],
                    [
                        'attribute' => 'start_time',
                        'label' => 'Start Time',
                        'headerOptions' => ['style' => Html::cssStyleFromArray($headerStyle)],
                        'contentOptions' => ['style' => 'text-align:center'],
                    ],
                    [
                        'attribute' => 'end_time',
                        'label' => 'End Time',
                        'headerOptions' => ['style' => Html::cssStyleFromArray($headerStyle)],
                        'contentOptions' => ['style' => 'text-align:center'],
                    ],
                    [
                        'class' => 'yii\grid\ActionColumn',
                        'header' => 'ACTIONS',
                        'headerOptions' => ['style' => Html::cssStyleFromArray($headerStyle)],
                        'contentOptions' => ['style' => 'text-align:center'],
                        'template' => '{update} {delete}',
                        'buttons' => [
                            'update' => function ($url, $model) {
                                return Html::a('<span class="glyphicon glyphicon-edit"></span>', 'javascript:void(0)', [
                                    'class' => 'updateData',
                                    'data-id' => $model->id,
                                    'title' => 'Edit'
                                ]);
                            },
                            'delete' => function ($url, $model) {
                                return Html::a('<span class="glyphicon glyphicon-trash"></span>', 'javascript:void(0)', [
                                    'class' => 'remove-item',
                                    'data-id' => $model->id,
                                    'title' => 'Delete'
                                ]);
                            },
                        ],
                    ],
                ],
            ]); ?>
        </div>
    </div>
</div>

<?= $this->registerJs("

$(document).on('click', '#createNewSession', function() {
    $.ajax({
        url: '" . Url::to(['class-timing/create']) . "',
        type: 'GET',
        beforeSend: function() {
            $('#modalCreateContent').html('<p>Loading...</p>');
        },
        success: function(response) {
            $('#modalCreateContent').html(response);
            $('#modalCreate').modal('show');
        },
        error: function(xhr) {
            console.error('Error loading create form:', xhr.responseText);
            alert('Error: Unable to load the create form.');
        }
    });
});

$(document).on('click', '.updateData', function() {
    var id = $(this).data('id');
    $.ajax({
        url: '" . Url::to(['class-timing/update']) . "',
        type: 'GET',
        data: { id: id },
        beforeSend: function() {
            $('#modalUpdate').html('<p>Loading...</p>');
        },
        success: function(response) {
            $('#modalUpdate').html(response);
            $('#update').modal('show');
        },
        error: function(xhr) {
            console.error('Error loading edit form:', xhr.responseText);
            alert('Error: Unable to load the edit form.');
        }
    });
});

$(document).on('click', '.remove-item', function() {
    var id = $(this).data('id');
    if (!id) {
        alert('Error: Missing ID.');
        return;
    }
    
    if (confirm('Are you sure you want to delete this session?')) {
        $.ajax({
            url: '" . Url::to(['class-timing/delete']) . "',
            type: 'POST',
            data: { id: id, _csrf: '" . Yii::$app->request->csrfToken . "' },
            success: function(response) {
                if (response.success) {
                    swal('Success', response.message, 'success').then(function() {
                        window.location.reload();
                    });
                } else {
                    swal('Failed', response.message, 'error');
                }
            },
            error: function(xhr) {
                console.error('Delete request failed:', xhr.responseText);
                swal('Error', 'An error occurred while deleting the session.', 'error');
            }
        });
    }
});

", View::POS_READY); ?>

<script src="<?= $domainUrl . 'web/lib/js/jquery.min.js' ?>" type="text/javascript"></script>

<script>
  $(document).ready(function() {
    $('#zero-config').DataTable({
      "dom": "<'dt--top-section'<'row'<'col-12 col-sm-6 d-flex justify-content-sm-start justify-content-center'l><'col-12 col-sm-6 d-flex justify-content-sm-end justify-content-center mt-sm-0 mt-3'f>>>" +
        "<'table-responsive'tr>" +
        "<'dt--bottom-section d-sm-flex justify-content-sm-between text-center'<'dt--pages-count  mb-sm-0 mb-3'i><'dt--pagination'p>>",
      "stripeClasses": [],
      "lengthMenu": [25, 50, 75, 100],
      "pageLength": 25
    });
  });
</script>
