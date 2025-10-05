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
                'attribute' => 'url',
                'contentOptions' => ['class' => 'text-wrap', 'style' => 'width: 30%;'],

                'header' => '<div style="width:100px;">Url</div>',
                'value' => function($model, $key, $index) {
                return !empty($model['url'])?$model['url']:'-';


                },
                'vAlign' => 'middle',
                'format' => 'raw',
                // 'width' => '150px',
                'noWrap' => true
            ],

           
            [
                'attribute' => 'user_id',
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
                'attribute' => 'company_code',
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
                'attribute' => 'post_data',
                 'contentOptions' => ['class' => 'text-wrap', 'style' => 'width: 30%;'],

                 'header' => '<div style="width:150px;">Post Data</div>',
                'value' => function($model, $key, $index) {
                    return !empty($model->post_data)?$model->post_data:'-';
                },
                'vAlign' => 'middle',
                'format' => 'raw',
                // 'width' => '150px',
                'noWrap' => true
            ],
            [
                'attribute' => 'module',
                'contentOptions' => ['class' => 'text-wrap', 'style' => 'width: 10%;'],

                'header' => '<div style="width:50px;">Module</div>',
                'value' => function($model, $key, $index) {
                    return !empty($model->module)?$model->module:'-';
                },
                'vAlign' => 'middle',
                'format' => 'raw',
                // 'width' => '150px',
                'noWrap' => true
            ],
            [
                'attribute' => 'controller',
                'contentOptions' => ['class' => 'text-wrap', 'style' => 'width:5%;'],

                'header' => '<div style="width:50px;">Controller</div>',
                'value' => function($model, $key, $index) {
                    return !empty($model->controller)?$model->controller:'-';
                },
                'vAlign' => 'middle',
                'format' => 'raw',
                // 'width' => '150px',
                'noWrap' => true
            ],
            [
                'attribute' => 'action',
                'contentOptions' => ['class' => 'text-wrap', 'style' => 'width: 30%;'],

                'header' => '<div style="width:100px;">Action</div>',
                'value' => function($model, $key, $index) {
                    return !empty($model->action)?$model->action:'-';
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