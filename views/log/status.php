<?php

use kartik\widgets\ActiveForm;
use yii\helpers\Url;
use yii\helpers\Html;

?>

<?php $form = ActiveForm::begin(['id'=>'active-form','options' => ['enctype' => 'multipart/form-data']]); ?>

<div class="invoice-create">
    <div class="ibox float-e-margins">
        <div class="ibox-content">
            <div class="approve-form">
                <div class="row">

                    <div class="col-md-6">
                        <?php
                        $status=['0'=>'Not Resolved','1'=>'Resolved'];
                        ?>
                        <?= $form->field($model, 'status')->radioList( $status,['inline'=>true,'class'=>'form-control status','value'=>1])->label('Status');?>

                    </div>
                    <div class="col-md-6">

                        <?=
                        $form->field($model, 'remarks', [
                            'template' => "{label}\n
                            <div class='col-md-12 col-xs-12'>
                            {input}\n
                            </div>",

                        ])->textarea([
                            'rows' => 4,
                            'cols' => 150,
                        ])->label('Remarks');
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="form-group pull-right">
    <label class="control-label" for=""></label>
    <?=Html::submitButton('Submit', ['class' => 'btn btn-primary btn-sm', 'id' => 'savebtn'])?>
    <?=Html::a('Cancel', ['index'], ['class' => 'btn  btn-primary  btn-sm ']) ?>
</div>
<?php
ActiveForm::end();
?>

<script src="<?= \yii\helpers\Url::base() ?>/web/lib/js/jexcel/jquery.min.js"></script>
<script src="<?= \yii\helpers\Url::base() ?>/web/autocomplete/jquery-ui.js"></script>
<link rel="stylesheet" href="<?= \yii\helpers\Url::base() ?>/web/autocomplete/jquery-ui.css" type="text/css" />
