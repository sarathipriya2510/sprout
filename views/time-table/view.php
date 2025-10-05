<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\models\TimeTable */  // Replace app\models\TimeTable with the actual model class

$this->title = 'Time Table Details';
$this->params['breadcrumbs'][] = ['label' => 'Time Tables', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
$subjectOptions = [
    '' => 'Select',
    1 => 'Tamil',
    2 => 'English',
    3 => 'Science',
    4 => 'Social',
    5 => 'Computer',
    6 => 'EVS',
];

?>

<style>
    .heading {
        font-size: 24px;
        font-weight: bold;
        color: #333;
        margin-bottom: 20px;
    }

    .detail-view th {
        width: 20%;
        font-weight: bold;
    }

    .detail-view td {
        width: 80%;
    }

    .table-responsive {
        overflow-x: auto;
    }

    .table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
    }

    .table th, .table td {
        border: 1px solid #ddd;
        padding: 8px;
        text-align: left;
    }

    .table th {
        background-color: #f2f2f2;
    }

    .subject {
        font-weight: bold;
    }
</style>

<div class="time-table-view">

    <div class="row">
        <div class="col-md-12">
            <h1 class="heading">Time Table Details</h1>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                    <tr>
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
                    <tbody>
                    <tr>
                        <td>10:00-11:00</td>
                        <td><span class="subject"><?= Html::encode($subjectOptions[$model['monday']]) ?></span></td>
                        <td><span class="subject"><?= Html::encode($subjectOptions[$model['tuesday']]) ?></span></td>
                        <td><span class="subject"><?= Html::encode($subjectOptions[$model['wednesday']]) ?></span></td>
                        <td><span class="subject"><?= Html::encode($subjectOptions[$model['thursday']]) ?></span></td>
                        <td><span class="subject"><?= Html::encode($subjectOptions[$model['friday']]) ?></span></td>
                        <td><span class="subject"><?= Html::encode($subjectOptions[$model['saturday']]) ?></span></td>
                        <td><span class="subject"><?= Html::encode($subjectOptions[$model['sunday']]) ?></span></td>
                    </tr>
                    <tr>
                        <td>11:00-12:00</td>
                        <td>Computer</td>
                        <td>Maths</td>
                        <td>Tamil</td>
                        <td>Evs</td>
                        <td>Computer</td>
                        <td>Tamil</td>
                        <td>Evs</td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>