<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\SubjectAllocationmaster $model */

$this->title = 'Create Subject Allocation';
$this->params['breadcrumbs'][] = ['label' => 'Subject Allocations', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="subject-allocationmaster-create">
    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', ['model' => $model]) ?>
</div>
