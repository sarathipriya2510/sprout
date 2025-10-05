<?php

use kartik\grid\GridView;
use yii\helpers\Html;
use yii\web\View;
use yii\helpers\Url;
use yii\bootstrap\Modal;
use kartik\select2\Select2;
use kartik\date\DatePicker;
use yii\helpers\ArrayHelper;
use yii\widgets\ActiveForm;


$this->title = 'Log';
$this->params['breadcrumbs'][] = $this->title;
date_default_timezone_set('Asia/Calcutta');
?>

<?php
Modal::begin([
    'header' => '<h4>Status</h4>',
    'id' => 'approvenew',
    'size' => 'modal-lg',
    'clientOptions' => ['backdrop' => 'static', 'keyboard' => FALSE]
]);

echo "<div id ='modalapprove'><div class='loader'></div></div>";
Modal::end();
?>
    <div class="card">
        <div class="card-header">Error Log</div>
        <div class="card-body">
            <?php $form = ActiveForm::begin(['action' => 'device-details', 'method' => 'get']); ?>
            <div class="row">
                <div class="col-md-3">
                    <label class="control-label">Date</label>
                    <?= DatePicker::widget([
                        'model' => $searchModel,
                        'attribute' => 'current_date',
                        'type' => DatePicker::TYPE_COMPONENT_APPEND,
                        'options' => [
                            'placeholder' => 'Select date',
                            'value' => isset($searchModel->current_date) ? date('d-m-Y', strtotime($searchModel->current_date)) : date('d-m-Y'),

                        ],
                        'pickerIcon' => '<i class="fa fa-calendar text-primary" style="font-size: 20px"></i>',
                        'removeIcon' => '<i class="fa fa-trash text-danger" style="font-size: 20px"></i>',
                        'pluginOptions' => [
                            'format' => 'dd-mm-yyyy',
                            'autoclose' => true,
                        ],
                        'value' => isset($searchModel->current_date) ? date('d-m-Y', strtotime($searchModel->current_date)) : date('d-m-Y'),

                    ]); ?>
                </div>
                <div class="col-md-3">
                    <label class="control-label">User</label>
                    <?= Select2::widget([
                        'model' => $searchModel,
                        'attribute' => 'user_id',
                        'value' => isset($searchModel['user_id']) ? $searchModel['user_id'] : '',

                        'data' => ArrayHelper::map(\app\models\Employee::find()->all(), 'id', 'username'),
                        'options' => ['placeholder' => 'Select user ...',
                            'value' => isset($searchModel['user_id']) ? $searchModel['user_id'] : '',
                        ],
                        'pluginOptions' => [
                            'allowClear' => true,
                        ],
                    ]); ?>
                </div>
                <div class="col-md-3">
                    <label class="control-label">&nbsp;</label><br>
                    <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
                </div>

            </div>
            <?php ActiveForm::end(); ?>


            <?php
            if ($dataProvider) {
                echo GridView::widget([
                    'dataProvider' => $dataProvider,
                    'tableOptions' => [
                        'id' => 'grid-table',
                    ],
                    'responsive' => true,
                    'responsiveWrap' => false,
                    'columns' => [
                        ['class' => 'kartik\grid\SerialColumn', 'mergeHeader' => false,],

                        [
                            'attribute' => 'log_time',
                            'header' => '<div style="width:100px;">Log Time</div>',
                            'value' => function($model, $key, $index) {
                                return !empty($model['current_date'])?date('d-M-Y H:i a',strtotime($model->current_date)):'-';
                            },
                            'vAlign' => 'middle',
                            'format' => 'raw',
                            // 'width' => '150px',
                            'noWrap' => true
                        ],
                        [
                            'attribute' => 'log_time',
                            'header' => '<div style="width:100px;">User/Role</div>',
                            'value' => function($model, $key, $index) {
                                $user=\app\models\Employee::find()->where(['id'=>$model['user_id']])->one();
                                return !empty($user['username'])?$user['username'].' ['.$user['role'].' ]':'-';
                            },
                            'vAlign' => 'middle',
                            'format' => 'raw',
                            // 'width' => '150px',
                            'noWrap' => true
                        ],
                        [
                            'attribute' => 'prefix',
                            'contentOptions' => ['class' => 'text-wrap', 'style' => 'width: 30%;'],

                            'header' => '<div style="width:150px;">Device Model</div>',
                            'value' => function($model, $key, $index) {
                                return !empty($model->device_model)?$model->device_model:'-';
                            },
                            'vAlign' => 'middle',
                            'format' => 'raw',
                            // 'width' => '150px',
                            'noWrap' => true
                        ],
                        [
                            'attribute' => 'prefix',
                            'contentOptions' => ['class' => 'text-wrap', 'style' => 'width: 30%;'],

                            'header' => '<div style="width:150px;">Device OS</div>',
                            'value' => function($model, $key, $index) {
                                return !empty($model->os)?$model->os:'-';
                            },
                            'vAlign' => 'middle',
                            'format' => 'raw',
                            // 'width' => '150px',
                            'noWrap' => true
                        ],
                        [
                            'attribute' => 'prefix',
                            'contentOptions' => ['class' => 'text-wrap', 'style' => 'width: 30%;'],

                            'header' => '<div style="width:150px;">Device Os Version</div>',
                            'value' => function($model, $key, $index) {
                                return !empty($model->os_version)?$model->os_version:'-';
                            },
                            'vAlign' => 'middle',
                            'format' => 'raw',
                            // 'width' => '150px',
                            'noWrap' => true
                        ],
                        [
                            'attribute' => 'prefix',
                            'contentOptions' => ['class' => 'text-wrap', 'style' => 'width: 30%;'],

                            'header' => '<div style="width:100px;">Battery Level</div>',
                            'value' => function($model, $key, $index) {
                                return !empty($model->battery_level)?number_format((float)$model->battery_level,1):'-';
                            },
                            'vAlign' => 'middle',
                            'format' => 'raw',
                            // 'width' => '150px',
                            'noWrap' => true
                        ],
                        [
                            'attribute' => 'prefix',
                            'contentOptions' => ['class' => 'text-wrap', 'style' => 'width: 30%;'],

                            'header' => '<div style="width:100px;">Platform</div>',
                            'value' => function($model, $key, $index) {
                                return !empty($model->platform)?$model->platform:'-';
                            },
                            'vAlign' => 'middle',
                            'format' => 'raw',
                            // 'width' => '150px',
                            'noWrap' => true
                        ],







                    ],
                    'summary'=>'',
                ]);


            }
            ?>
        </div>
    </div>

    <script src="<?= Url::base() ?>/web/lib/js/jexcel/jquery.min.js"></script>
    <script src="<?= Url::base() ?>/web/lib/js/jexcel-new/jexcel.js"></script>
    <script src="<?= Url::base() ?>/web/lib/js/jexcel-new/jsuites.js"></script>

    <script src="<?= Url::base() ?>/web/lib/js/jexcel/numeral.min.js"></script>
    <script src="<?= Url::base() ?>/web/lib/js/jexcel/jquery.jdropdown.js"></script>
    <link rel="stylesheet" href="<?= Url::base() ?>/web/lib/js/jexcel/jexcel.css" type="text/css" />

<?php
$this->registerJs("$(document).on('click', '.statusupdate', function(e) {
    e.preventDefault();
    $('#approvenew').modal('show').find('#modalapprove')
    .load($(this).attr('href'));
});");
?>