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

$this->params['breadcrumbs'][] = ['label' => 'Student Details', 'url' => ['index']];
// pr($model);
$this->params['breadcrumbs'][] = ucfirst($model['first_name']) . ' ' . ucfirst($model['last_name']);

$currentDate = date('d-m-Y');
$currentYearWithMonth = date("Y-m", strtotime($currentDate));

?>

<?php
Modal::begin([
  'header' => '<h4>[New] Course</h4>',
  'id' => 'update',
  'size' => 'modal-lg',
  'clientOptions' => ['backdrop' => 'static', 'keyboard' => FALSE]
]);

echo "<div id ='modalupdate'><div class='loader'></div></div>";
Modal::end();
?>

<?php
Modal::begin([
  'header' => '<h4>[Edit] Status</h4>',
  'id' => 'changestatus',
  'size' => 'modal-lg',
  'clientOptions' => ['backdrop' => 'static', 'keyboard' => FALSE]
]);

echo "<div id ='modalstatusupdate'><div class='loader'></div></div>";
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

  .bg-gradient-primary {
    background: #D1BFA7;
  }

  .card-header {
    font-weight: bold;
    font-size: 18px;
    padding: 12px;
    height: 53px;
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
    font-weight: 700;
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

  h2 {
    color: #fff !important;
    font-weight: 800;
    font-size: 21px;
  }

  h3 {
    color: #fff !important;
    font-weight: 800;
    font-size: 21px;
  }

  .bg-primary {
    background-color: #1E3A8A !important;
  }

  strong {
    font-size: 15px;
  }

  .table>tbody>tr>td {
    font-size: 15px;
    font-weight: 700;
  }
</style>

<div class="row layout-spacing">

  <!-- Content -->
  <div class="col-xl-6 col-lg-12 col-md-5 col-sm-12 layout-top-spacing">

    <div class="user-profile layout-spacing">
      <div class="card border border-dark shadow-lg rounded-3">
        <div class="card shadow-lg border-0 mb-4">
          <div class="card-header bg-primary text-white text-center p-3">
            <h2 class="mb-0"> STUDENT INFORMATION </h2>
          </div>
        </div>
        <br>
        <div class="card-body p-4">
          <!-- Student Photo & Main Info -->
          <div class="row align-items-center mb-4">
            <div class="col-md-2 text-center">
              <?php 

              if (empty($model['student_photo'])): ?>
                <img src="<?= $domainUrl . 'lib/img/no_image.png'; ?>" class="img-fluid rounded-circle border border-secondary p-1 shadow-sm" style="width: 120px;">
              <?php else: ?>

     <img src="<?php echo $domainUrl . 'uploads/student_photo/' .$model['id'].'/'.$model['student_photo']; ?>" class="img-fluid rounded-circle border border-primary p-1 shadow-sm" style="width: 120px;">
                  <?php endif; ?>
            </div>
            <div class="col-md-4">
              <h3 class="mb-1 font-weight-bold text-primary">
                <?= ucfirst($model['first_name']) . ' ' . ucfirst($model['last_name']); ?>
              </h3><br>
              <p class="text-muted mb-2"> <!-- Added mb-2 for spacing -->
                <i class="fa fa-id-card text-secondary"></i> <strong>Admission No:</strong> <?= $model['admission_no']; ?>
              </p><br>
              <p class="text-muted">
                <i class="fa fa-calendar text-secondary"></i> <strong>Admission Date:</strong> <?= date('d-m-Y', strtotime($model['admission_date'])); ?>
              </p>
            </div>
            <div class="col-md-4">
              <h3 class="mb-1 font-weight-bold text-primary">

              </h3><br><br>
              <p class="text-muted mb-2"> <!-- Added mb-2 for spacing -->
                <i class="fa fa-id-card text-secondary"></i> <strong>Class :</strong> <?= Helper::getGradeInfo($model['studentallcourses']['class']) ?>
              </p><br>
              <p class="text-muted">
                <i class="fa fa-calendar text-secondary"></i> <strong>Section : </strong> <?= Helper::getSectionInfo($model['studentallcourses']['section']) ?>
              </p>
            </div>
            <div class="col-md-1 text-right add-label " style="padding-top: 12px">
              <?=
              Html::a(Yii::t('app', ' {modelClass}', [
                'modelClass' => 'Change Status',
              ]), ['students-information/change-status', 'id' => $model['id']], ['class' => 'btn btn-success', 'id' => 'statusupdate']);
              ?>
            </div>
          </div>
          <br>
          <!-- Personal Details Section -->
          <div class="card border border-primary mb-3">
            <div class="card-header bg-primary text-white">
              <h2 class="mb-0">Personal Details</h2>
            </div>
            <div class="card-body">
              <table class="table table-borderless mb-0">
                <tbody>
                  <tr>
                    <td><i class="fa fa-venus-mars text-primary"></i> <strong>Gender</strong></td>
                    <td><?= $genderList[$model['gender']]; ?></td>
                    <td><i class="fa fa-birthday-cake text-primary"></i> <strong>Date of Birth</strong></td>
                    <td><?= date('d-m-Y', strtotime($model['date_of_birth'])); ?></td>
                  </tr>
                  <tr>
                    <td><i class="fa fa-tint text-danger"></i> <strong>Blood Group</strong></td>
                    <td><?= \app\components\Helper::getBloodGroupInfo($model['blood_group']); ?></td>
                    <td><i class="fa fa-tint text-danger"></i> <strong>Vaccinated Status</strong></td>
                    <td><?= $vaccinatedStatus[$model['vaccinated_status']]; ?></td>
                  </tr>
                  <tr>
                    <td><i class="fa fa-heartbeat text-warning"></i> <strong>Medical Issue</strong></td>
                    <td><?= !empty($model['medical_problem_description']) ? ucfirst($model['medical_problem_description']) : 'No'; ?></td>
                    <td><i class="fa fa-venus-mars text-primary"></i> <strong>Reference Type</strong></td>
                    <td><?= \app\components\Helper::getReferenceTypeInfo($model['reference_type']); ?></td>
                  </tr>

                  <tr>
                    <td><i class="fa fa-venus-mars text-primary"></i> <strong>Speaking Language</strong></td>
                    <td><?php echo (ucfirst($model['speaking_languages'])) ? $model['speaking_languages'] :''; ?></td>
                    <td><i class="fa fa-birthday-cake text-primary"></i> <strong>Food Type</strong></td>
                    <td><?php if ($model['food_type'] == 1) {
                          echo 'Veg';
                        } else {
                          echo 'Non-veg';
                        } ?></td>
                  </tr>
                  <tr>
                    <td><i class="fa fa-tint text-danger"></i> <strong>Street</strong></td>
                    <td><?= !empty($model['street']) ? ucfirst($model['street']) : '-'; ?></td>
                    <td><i class="fa fa-tint text-danger"></i> <strong>City</strong></td>
                    <td><?= !empty($model['city']) ? ucfirst($model['city']) : '-'; ?></td>
                  </tr>
                  <tr>
                    <td><i class="fa fa-heartbeat text-warning"></i> <strong>Pincode</strong></td>
                    <td><?= !empty($model['pincode']) ? ucfirst($model['pincode']) : '-'; ?></td>

                  </tr>
                  <tr>
                    <td><i class="fa fa-heartbeat text-warning"></i> <strong>Aadhar No</strong></td>
                    <td><?= !empty($model['aadhar_number']) ? ucfirst($model['aadhar_number']) : '-'; ?></td>
                    <td><i class="fa fa-heartbeat text-warning"></i> <strong>Birth Certificate No</strong></td>
                    <td><?= !empty($model['birth_certificate_number']) ? ucfirst($model['birth_certificate_number']) : '-'; ?></td>

                  </tr>
                  <tr>
                    <td><i class="fa fa-clock-o text-warning"></i> <strong>Aadhar Document</strong></td>
                    <td>
                  <?php if(!empty($model['aadhar_document'])){
                    // pr($model);?> 

                   
                    <a href="<?= $domainUrl . 'uploads/aadhar_document/' . $model['id'].'/'.$model['aadhar_document']; ?>" download="<?= $model['aadhar_document']; ?>">
<button class="btn btn-primary">
        <i class="fa fa-download"></i>
    </button>
        </a>
                    <?php }?>
                    
                  </td>
                    <td><i class="fa fa-flag text-warning"></i> <strong>Birth Certificate </strong></td>
                    <td>
                    <?php if(!empty($model['birth_document'])){?> 
                    
                    <a href="<?= $domainUrl . 'uploads/birth_document/' . $model['id'].'/'.$model['birth_document']; ?>" download="<?= $model['birth_document']; ?>">
<button class="btn btn-primary">
        <i class="fa fa-download"></i>
    </button>
        </a>

<?php }?>

                    </td>

                  </tr>

                </tbody>
              </table>
            </div>
          </div>

          <!-- Parent & Emergency Contact Section -->
          <div class="card border border-primary mb-3">
            <div class="card-header bg-primary text-white">
              <h2 class="mb-0">Parent & Emergency Contact</h2>
            </div>
            <div class="card-body">
              <table class="table mb-0">
                <tbody>
                  <tr>
                    <td><i class="fa fa-male text-primary"></i> <strong>Father Name</strong></td>
                    <td><?= ucfirst($model['father_name']); ?></td>
                    <td><i class="fa fa-phone text-primary"></i> <strong>Father's Contact</strong></td>
                    <td><?= $model['father_contact_no']; ?></td>

                  </tr>
                  <tr>
                    <td><i class="fa fa-female text-danger"></i> <strong>Mother Name</strong></td>
                    <td><?= ucfirst($model['mother_name']); ?></td>
                    <td><i class="fa fa-phone text-danger"></i> <strong>Mother's Contact</strong></td>
                    <td><?= $model['mother_contact_no']; ?></td>

                  </tr>
                  <tr>
                    <td><i class="fa fa-user text-warning"></i> <strong>Emergency Contact</strong></td>
                    <td><?= ucfirst($model['emergency_contact_name']); ?></td>
                    <td><i class="fa fa-phone text-warning"></i> <strong>Emergency Number</strong></td>
                    <td><?= $model['emergency_contact_no']; ?></td>
                  </tr>
                  <tr>
                    <td><i class="fa fa-briefcase text-secondary"></i> <strong>Father's Occupation</strong></td>
                    <td><?= ucfirst($model['father_occupation']); ?></td>
                    <td><i class="fa fa-briefcase text-secondary"></i> <strong>Mother's Occupation</strong></td>
                    <td><?= ucfirst($model['mother_occupation']); ?></td>
                  </tr>
                  <tr>
                    <td><i class="fa fa-envelope  text-secondary"></i> <strong>Father's Email</strong></td>
                    <td><?php echo !empty($model['father_email_id']) ? $model['father_email_id'] : '-'; ?></td>
                    <td><i class="fa fa-envelope  text-secondary"></i> <strong>Mother's Email</strong></td>
                    <td><?php echo  isset($model['mother_email_id']) ? $model['mother_email_id'] : '-'  ?></td>
                  </tr>
                  <tr>
                    <td><i class="fa fa-envelope  text-secondary"></i> <strong>Have Sibling?</strong></td>
                    <td><?php echo !empty($model['have_sibling']) ? $vaccinatedStatus[$model['have_sibling']] : '-'; ?></td>
                    <td><i class="fa fa-envelope  text-secondary"></i> <strong>Sibling </strong></td>
                    <td><?php echo  isset($model['sibling']) ? Helper::getStudentName($model['sibling']) : '-'  ?></td>
                  </tr>

                  <tr>
                    <td><i class="fa fa-user text-secondary"></i> <strong>Father's Photo</strong></td>
                    <td>
                      <?php if (empty($model['father_photo'])): ?>
                        <img src="<?= $domainUrl . 'lib/img/no_image.png'; ?>" class="img-fluid rounded-circle border border-secondary p-1 shadow-sm" style="width: 120px;">
                      <?php else: ?>

                        
                        <img src="<?= $domainUrl . 'uploads/father_photo/' .$model['id'].'/'.$model['father_photo']; ?>" class="img-fluid rounded-circle border border-primary p-1 shadow-sm" style="width: 120px;">
                      <?php endif; ?>
                    </td>
                    <td><i class="fa fa-user text-secondary"></i> <strong>Mother's Photo</strong></td>
                    <td>
                      <?php if (empty($model['mother_photo'])): ?>
                        <img src="<?= $domainUrl . 'lib/img/no_image.png'; ?>" class="img-fluid rounded-circle border border-secondary p-1 shadow-sm" style="width: 120px;">
                      <?php else: ?>
                        <img src="<?= $domainUrl . 'uploads/mother_photo/' .$model['id'].'/'.$model['mother_photo']; ?>" class="img-fluid rounded-circle border border-primary p-1 shadow-sm" style="width: 120px;">
                      <?php endif; ?>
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
</div>

<div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12 layout-spacing">
  <div class="widget widget-table-two">

    <div class="widget-heading">
      <h4 class="heading"> Educational Details</h4>
    </div>

    <div class="widget-content">
      <div class="table-responsive">
        <table class="table">
          <thead>
            <tr>
              <th style="text-align:center;">S.No</th>
              <th style="text-align:center;">Academic Year</th>
              <th style="text-align:center;">Course Name</th>
              <th style="text-align:center;">Section</th>
              <th style="text-align:center;">status</th>
              <th style="text-align:center;">History</th>
            </tr>
          </thead>
          <tbody>
            <?php
            // pr($model);
            foreach ($model2 as $key => $courseData) {
              // pr($courseData);
              // $paymentStatus = \app\components\Helper::getPaymentStatus($courseData['id']);
              //  pr($paymentStatus);
            ?>
              <tr>
                <td style="text-align:center;"><?php echo $key + 1; ?></td>
                <td class="product-brand text-primary" style="font-weight:bold;text-align:center;"><?php echo \app\components\Helper::getAcademicYearInfo($courseData['academic_year']); ?></td>
                <td class="product-brand text-primary" style="font-weight:bold;text-align:center;"><?php echo \app\components\Helper::getGradeInfo($courseData['class']); ?></td>
                <td class="product-brand text-primary" style="font-weight:bold;text-align:center;"><?php echo \app\components\Helper::getSectionInfo($courseData['section']); ?></td>
                <td class="product-brand text-warning" style="font-weight:bold;text-align:center;"><?php echo $courseStatus[$courseData['course_status']]; ?></td>
                

                <td data-id="<?php echo $model['id']; ?>" class="skip-export" style="width:100px; text-align:center;">

                  <a class="glyphicon glyphicon-list icons history-item" href="<?php echo $domainUrl . 'students-information/transaction-history?studentCourseId=' . $courseData['id'] . '&academicYear=' . $courseData['academic_year'] ?>"></a>

                </td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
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

<?php
$this->registerJs("$(function() {
   $('#statusupdate').click(function(e) {
     e.preventDefault();
     $('#changestatus').modal('show').find('#modalstatusupdate')
     .load($(this).attr('href'));
   });
   

});");
?>

<script src="<?php echo $domainUrl . 'web/lib/js/jquery.min.js' ?>" type="text/javascript"></script>
<script>
  var url = "<?php echo $domainUrl . 'students-information/'; ?>";
  var apiUrl = "<?php echo $domainUrl . 'students-information-api/'; ?>";
</script>