<?php


use yii\helpers\Html;
use yii\data\ActiveDataProvider;
use yii\helpers\ArrayHelper;
use yii\bootstrap\Modal;
use app\models\CourseStatusHistory;
use app\models\StudentCourses;
use app\components\Helper;
use app\components\MenuHelper;
use yii\helpers\Url;
use yii\web\View;
use app\models\CoursePayment;

$this->params['breadcrumbs'][] = ['label' => 'Employee Details', 'url' => ['index']];
// pr($model);
$this->params['breadcrumbs'][] = ucfirst($model['employee_name']);

$currentDate = date('d-m-Y');
$currentYearWithMonth = date("Y-m", strtotime($currentDate));
// pr($model);
?>

<?php
Modal::begin([
  'header' => '<h4>[New] Salary Update</h4>',
  'id' => 'update',
  'size' => 'modal-lg',
  'clientOptions' => ['backdrop' => 'static', 'keyboard' => FALSE]
]);

echo "<div id ='modalupdate'><div class='loader'></div></div>";
Modal::end();

?>

<style>
  .feesHead {
    font-size: 23px;
    font-weight: bold;
    color: #8f8d8d !important;
    text-decoration: underline;
  }

  .courseTitle {
    font-size: 17px;
    font-weight: bold;
    color: #0e3ff1;
  }

  .table>thead>tr>th {
    text-transform: initial;
    font-weight: 600;
    background: rgba(234, 241, 255, 0.74);
    padding-top: 0;
    padding-bottom: 0;
    padding-left: 0;
    -webkit-transition: all 0.1s ease;
    transition: all 0.1s ease;
    padding: 10px 21px 10px 21px;
    color: #515365;
    font-weight: 600;
    font-size: 14px;
    letter-spacing: 0px;
    white-space: nowrap;

  }

  table {
    border-collapse: unset;
  }

  .status {
    display: inline;
    padding: 0.2em 0.6em 0.3em;
    font-size: 12px;
    font-weight: bold;
    line-height: 1;
    color: #fff;
    text-align: center;
    white-space: nowrap;
    vertical-align: baseline;
    border-radius: 0.25em;
    cursor: pointer;
  }

  .btn {
    border-radius: 6px;
  }

  .activeMonth {
    font-size: 17px;
    font-family: times new roman;
    font-weight: bold;
    color: #e91e63;
    text-align: center;
  }

  .headingData {
    padding: 5px;
    border: 5px solid #b0a4a4;
  }

  .contentData {
    padding: 5px;
    border: 5px solid #b0a4a4;
    color: black;
  }

  .heading {
    position: relative;
    font-size: 21px;
    font-weight: 600;
    color: #3b3f5c;
    margin: 6px 0px 0 0;
  }

  .studentName {
    font-size: 30px;
    font-weight: bold;
    color: #eb0b83 !important;
  }

  .btn-danger {
    background-color: #c3202a !important;
    border-color: #c3202a !important;
  }
</style>

<div class="row layout-spacing">

  <!-- Content -->
  <div class="col-xl-6 col-lg-12 col-md-5 col-sm-12 layout-top-spacing">

    <div class="user-profile layout-spacing">
      <div class="widget-content widget-content-area" style="padding:18px;">
        <h4 class="heading">Employee Information</h4>

        <div class="user-info-list">

          <div class="">

            <div class="col-md-10 studentName">
              Employee Name : <?php echo ucfirst($model['employee_name']); ?>
            </div>

            
            <div class="col-md-2 text-right add-label" style="padding-top: 12px">
              <?=
              Html::a(Yii::t('app', ' {modelClass}', [
                'modelClass' => 'Update Salary',
              ]), ['employees/update-salary', 'id' => $model['id']], ['class' => 'btn btn-success', 'id' => 'clientupdate']);
              ?>

            </div>

            <table class="table">

              <tbody>
                <tr>

                  <td></td>

                </tr>

                <tr>
                  <td>
                    <p><i class="fa fa-calendar" aria-hidden="true"></i> Joining Date</p>
                  </td>
                  <td>
                    <p><?php echo date('d-m-Y', strtotime($model['joining_date'])); ?></p>
                  </td>
                  <td>
                    <p><i class="fa fa-address-book-o" aria-hidden="true"></i> Employee Id</p>
                  </td>
                  <td>
                    <p><?php echo $model['employee_id']; ?></p>
                  </td>

                </tr>
                <tr>

                  <td>
                    <p><i class="fa fa-genderless" aria-hidden="true"></i> Gender</p>
                  </td>
                  <td>
                    <p><?php echo $genderList[$model['gender']]; ?></p>
                  </td>
                  <td>
                    <p><i class="fa fa-calendar-o" aria-hidden="true"></i> Date of Birth</p>
                  </td>
                  <td>
                    <p><?php echo date('d-m-Y', strtotime($model['date_of_birth'])); ?></p>
                  </td>

                </tr>
                <tr>
                  <td>
                    <p><i class="fa fa-phone" aria-hidden="true"></i> Contact Number</p>
                  </td>
                  <td>
                    <p><?php echo $model['mobile_number']; ?></p>
                  </td>
                  <td>
                    <p><i class="fa fa-phone" aria-hidden="true"></i> Emergency Contact Number</p>
                  </td>
                  <td>
                    <p><?php echo $model['emergency_contact_number']; ?></p>
                  </td>

                </tr>

                <tr>
                  <td>
                    <p><i class="fa fa-envelope" aria-hidden="true"></i> Email Id</p>
                  </td>
                  <td>
                    <p><?php echo $model['email'] ? $model['email'] : ''; ?></p>
                  </td>
                  <td>
                    <p><i class="fa fa-bandcamp" aria-hidden="true"></i> Designation</p>
                  </td>
                  <td>
                    <p><?php echo \app\components\Helper::getDesignation($model['designation']); ?></p>
                  </td>
                </tr>
                <tr>
                  <td>
                    <p><i class="fa fa-calendar-o" aria-hidden="true"></i> Joining Date</p>
                  </td>
                  <td>
                    <p><?php echo date('d-m-Y', strtotime($model['joining_date'])); ?></p>
                  </td>
                  <td>
                    <p><i class="fa fa-calendar-o" aria-hidden="true"></i> Probation Date</p>
                  </td>
                  <td>
                    <p><?php echo date('d-m-Y', strtotime($model['probation_period_date'])); ?></p>
                  </td>
                </tr>
                <tr>
                  <td>
                    <p><i class="fa fa-money" aria-hidden="true"></i> Salary</p>
                  </td>
                  <td>
                    <p><?php echo $model['basic_salary'] ? $model['basic_salary'] : ''; ?></p>
                  </td>
                  <td>
                    <p><i class="fa fa-id-card" aria-hidden="true"></i> Class Taken</p>
                  </td>
                  <td>
                    <p><?php echo \app\components\Helper::getGradeInfo($model['class_taken']); ?></p>
                  </td>
                </tr>
                <tr>
                  <td>
                    <p><i class="fa fa-telegram" aria-hidden="true"></i> Employee Status</p>
                  </td>
                  <td>
                    <p><?php echo isset($model['status'])? ($employeeStatusList[$model['status']]) :''; ?></p>
                  </td>
                  <td>
                    <p><i class="fa fa-phone" aria-hidden="true"></i> Relieving Date</p>
                  </td>
                  <td>
                    <p><?php echo isset($model['relieving_date']) ? date('d-m-Y', strtotime($model['relieving_date'])) : ''; ?></p>
                  </td>

                </tr>
                <tr>
                  <td>
                    <p><i class="fa fa-map" aria-hidden="true"></i> Address</p>
                  </td>
                  <td>
                    <p><?php echo ucfirst($model['street']) . ', ' . ucfirst($model['city']) . ' - ' . $model['pincode']; ?></p>
                  </td>
                  <td>
                    <p><i class="fa fa-address-card-o" aria-hidden="true"></i> Bank Account Number</p>
                  </td>
                  <td>
                    <p><?php echo $model['account_number']; ?></p>
                  </td>

                </tr>
                <tr>
                  <td>
                    <p><i class="fa fa-address-card-o" aria-hidden="true"></i> Bank Name & Branch</p>
                  </td>
                  <td>
                    <p><?php echo ucfirst($model['bank_name']) . '(' . ucfirst($model['branch_name']) . ')'; ?></p>
                  </td>
                  <td>
                    <p><i class="fa fa-tags" aria-hidden="true"></i> IFS Code </p>
                  </td>
                  <td>
                    <p><?php echo $model['ifs_code']; ?></p>
                  </td>

                </tr>

              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php
$this->registerJs("$(function() {
   $('#clientupdate').click(function(e) {
     e.preventDefault();
     $('#update').modal('show').find('#modalupdate')
     .load($(this).attr('href'));
   });
   

});");
?>

<script src="<?php echo $domainUrl . 'web/lib/js/jquery.min.js' ?>" type="text/javascript"></script>
<script>
  var url = "<?php echo $domainUrl . 'students-information/'; ?>";
  var apiUrl = "<?php echo $domainUrl . 'students-information-api/'; ?>";
</script>