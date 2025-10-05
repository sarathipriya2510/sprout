<?php

use kartik\grid\GridView;
use yii\helpers\Html;
use yii\web\View;
use yii\helpers\Url;
use yii\bootstrap\Modal;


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
    


    <div class="card-body">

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
                'attribute' => 'prefix',
                'contentOptions' => ['class' => 'text-wrap', 'style' => 'width: 30%;'],

                'header' => '<div style="width:100px;">Status</div>',
                'value' => function($model, $key, $index) {
                    if($model['status']==0){
                        if(Yii::$app->user->can('auth/log/status')){
                        return '<a href="status?id='.$model['id'].'" class="statusupdate "><u class="text-danger">Not Resolved</u></a>';
                    }else{
                        return '<span class="text-danger">Not Resolved</span>';

                    }

                    }else{
                        return '<span class="text-success">Resolved</span>';

                    }
                },
                'vAlign' => 'middle',
                'format' => 'raw',
                // 'width' => '150px',
                'noWrap' => true
            ],

            [
                'attribute' => 'log_time',
                'header' => '<div style="width:100px;">Log Time</div>',
                'value' => function($model, $key, $index) {
                    return !empty($model['error_time'])?date('d-M-Y H:i a',strtotime($model->error_time)):'-';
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
                'attribute' => 'log_time',
                'header' => '<div style="width:100px;">Company Code</div>',
                'value' => function($model, $key, $index) {
                    $user=\app\models\Employee::find()->where(['id'=>$model['user_id']])->one();
                    return !empty($model['company_code'])?$model['company_code']:'-';
                },
                'vAlign' => 'middle',
                'format' => 'raw',
                // 'width' => '150px',
                'noWrap' => true
            ],
             [
                'attribute' => 'prefix',
                 'contentOptions' => ['class' => 'text-wrap', 'style' => 'width: 30%;'],

                 'header' => '<div style="width:150px;">Error Type</div>',
                'value' => function($model, $key, $index) {
                    return !empty($model->error_title)?$model->error_title:'-';
                },
                'vAlign' => 'middle',
                'format' => 'raw',
                // 'width' => '150px',
                'noWrap' => true
            ],
            [
                'attribute' => 'prefix',
                'contentOptions' => ['class' => 'text-wrap', 'style' => 'width: 10%;'],

                'header' => '<div style="width:50px;">Error URL</div>',
                'value' => function($model, $key, $index) {
                    return !empty($model->url)?$model->url:'-';
                },
                'vAlign' => 'middle',
                'format' => 'raw',
                // 'width' => '150px',
                'noWrap' => true
            ],
            [
                'attribute' => 'prefix',
                'contentOptions' => ['class' => 'text-wrap', 'style' => 'width:5%;'],

                'header' => '<div style="width:50px;">Error Line</div>',
                'value' => function($model, $key, $index) {
                    return !empty($model->error_line)?$model->error_line:'-';
                },
                'vAlign' => 'middle',
                'format' => 'raw',
                // 'width' => '150px',
                'noWrap' => true
            ],
            [
                'attribute' => 'prefix',
                'contentOptions' => ['class' => 'text-wrap', 'style' => 'width: 30%;'],

                'header' => '<div style="width:100px;">Error Message</div>',
                'value' => function($model, $key, $index) {
                    return !empty($model->error_type)?$model->error_type:'-';
                },
                'vAlign' => 'middle',
                'format' => 'raw',
                // 'width' => '150px',
                'noWrap' => true
            ],
            [
                'attribute' => 'prefix',
                'contentOptions' => ['class' => 'text-wrap', 'style' => 'width:15%;'],

                'header' => '<div style="width:150px;">File</div>',
                'value' => function($model, $key, $index) {
                    return !empty($model->error_file)?$model->error_file:'-';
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



<?php
$this->registerJs("$(document).on('click', '.statusupdate', function(e) {
    e.preventDefault();
    $('#approvenew').modal('show').find('#modalapprove')
    .load($(this).attr('href'));
});");
?>