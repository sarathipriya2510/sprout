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
$this->params['breadcrumbs'][] = ucfirst($model['first_name']).' '.ucfirst($model['last_name']);

$currentDate = date('d-m-Y');
    $currentYearWithMonth = date("Y-m", strtotime($currentDate));
    // pr($model);
    
    $academicYearId = isset($_SESSION['academicYearId']) ? $_SESSION['academicYearId']:'';
?>



<style>
    .feesHead{
        font-size: 23px;
        font-weight:  bold;
        color: #8f8d8d !important;
        text-decoration: underline;
        }
        .courseTitle{
            font-size: 17px;
    font-weight: bold;
    color: #0e3ff1;
        }
        .table > thead > tr > th {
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
  table{
    border-collapse: unset;
  }
  .status{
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
    cursor:pointer;
  }
  .btn {
    border-radius: 6px;
  }
  .activeMonth{
    font-size: 17px;
    font-family: times new roman;
    font-weight: bold;
    color: #e91e63;
    text-align:center;
  }
  .headingData{
    padding:5px;
    border: 5px solid #b0a4a4;
  }
  .contentData{
    padding:5px;
    border: 5px solid #b0a4a4;
    color:black;
  }
  .heading{
    position: relative;
    font-size: 21px;
    font-weight: 600;
    color: #3b3f5c;
    margin: 6px 0px 0 0;
  }
  .studentName{
    font-size: 30px;
    font-weight: bold;
    color: #eb0b83 !important;
  }
  .btn-danger{
    background-color:#c3202a !important;
    border-color:#c3202a !important;
  }
</style>

<div class="row layout-spacing">

<!-- Content -->
<div class="col-xl-6 col-lg-12 col-md-5 col-sm-12 layout-top-spacing">

    <div class="user-profile layout-spacing">
                            <div class="widget-content widget-content-area" style="padding:18px;">
                               <h4 class="heading">Student Information</h4>
                               
                                <div class="user-info-list">

                                    <div class="">
                                  
<div class="col-md-9 studentName">
                        Student Name : <?php echo ucfirst($model['first_name']).' '.ucfirst($model['last_name']); ?>
                                </div>
       

                                <table class="table" >
       
       <tbody>
           <tr>

               <td ></td>

           </tr>
           
           <tr>
           <td><p><i class="fa fa-calendar" aria-hidden="true"></i> Admission Date</p></td>
               <td><p><?php echo date('d-m-Y', strtotime($model['admission_date'])); ?></p></td>
               <td><p><i class="fa fa-address-book-o" aria-hidden="true"></i> Admission Number</p></td>
               <td><p><?php echo $model['admission_no']; ?></p></td>
      
</tr>
<tr>
           
           <td><p><i class="fa fa-genderless" aria-hidden="true"></i> Gender</p></td>
               <td><p><?php echo $genderList[$model['gender']]; ?></p></td>
               <td><p><i class="fa fa-calendar-o" aria-hidden="true"></i> Date of Birth</p></td>
               <td><p><?php echo date('d-m-Y', strtotime($model['date_of_birth'])); ?></p></td>
      
</tr>
<tr>
  <td><p><i class="fa fa-tint" aria-hidden="true"></i> Blood Group</p></td>
               <td><p><?php echo \app\components\Helper::getBloodGroupInfo($model['blood_group']);?></p></td>
               <td><p><i class="fa fa-eyedropper" aria-hidden="true"></i> Vaccinated Status</p></td>
               <td><p><?php echo $vaccinatedStatus[$model['vaccinated_status']]; ?></p></td>
      
</tr>
<tr>
  <td><p><i class="fa fa-thermometer-empty" aria-hidden="true"></i> Medical Problem</p></td>
               <td><p><?php echo isset($model['medical_problem_description']) ? ucfirst($model['medical_problem_description']):'No'; ?></p></td>
               <td><p><i class="fa fa-database" aria-hidden="true"></i> Reference Type</p></td>
               <td><p><?php echo \app\components\Helper::getReferenceTypeInfo($model['reference_type']); ?></p></td>
      
</tr>
<tr>
           
           <td><p><i class="fa fa-male" aria-hidden="true"></i> Father Name</p></td>
               <td><p><?php echo ucfirst($model['father_name']); ?></p></td>
               <td><p><i class="fa fa-phone" aria-hidden="true"></i> Father Contact Number</p></td>
               <td><p><?php echo $model['father_contact_no']; ?></p></td>
  </tr>
  <tr>
  <td><p><i class="fa fa-female" aria-hidden="true"></i> Mother Name</p></td>
               <td><p><?php echo ucfirst($model['mother_name']); ?></p></td>
               <td><p><i class="fa fa-phone" aria-hidden="true"></i> Mother Contact Number</p></td>
               <td><p><?php echo $model['mother_contact_no']; ?></p></td>
      
</tr>
<tr>
  <td><p><i class="fa fa-female" aria-hidden="true"></i> Emergency Contact Name</p></td>
               <td><p><?php echo ucfirst($model['emergency_contact_name']); ?></p></td>
               <td><p><i class="fa fa-phone" aria-hidden="true"></i> Emergency Contact Number</p></td>
               <td><p><?php echo $model['emergency_contact_no']; ?></p></td>
      
</tr>
<tr>
  <td><p><i class="fa fa-tags" aria-hidden="true"></i> Father Occupation</p></td>
               <td><p><?php echo ucfirst($model['father_occupation']); ?></p></td>
               <td><p><i class="fa fa-tags" aria-hidden="true"></i> Mother Occupation</p></td>
               <td><p><?php echo ucfirst($model['mother_occupation']); ?></p></td>
      
</tr>

</tbody>
</table>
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
                                                <th style="text-align:center;">Status</th>
                                                <th style="text-align:center;">History</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <?php 
                                             foreach ($model2 as $key => $courseData) {
                                              $paymentStatus = \app\components\Helper::getPaymentStatus($courseData['id']);
                                            //  pr($courseData);
                                             ?>
                                            <tr>
                                                <td style="text-align:center;"><?php echo $key+1;?></td>
                                                <td class="product-brand text-primary" style="font-weight:bold;text-align:center;"><?php echo \app\components\Helper::getAcademicYearInfo($courseData['academic_year']);?></td>
                                              <td class="product-brand text-primary" style="font-weight:bold;text-align:center;"><?php echo \app\components\Helper::getGradeInfo($courseData['class']);?></td>
                                              <td class="product-brand text-warning" style="font-weight:bold;text-align:center;"><?php echo \app\components\Helper::getSectionInfo($courseData['section']);?></td>
                                              <td class="product-brand text-primary" style="font-weight:bold;text-align:center;"><?php echo \Yii::$app->params['status'][$courseData['course_status']];?></td>
                                              <td data-id="<?php echo $model['id']; ?>" class="skip-export" style="width:100px; text-align:center;">
                                           
                                                <a class="glyphicon glyphicon-list icons history-item" href="<?php echo $domainUrl.'students-information/transaction-history?studentCourseId='.$courseData['id'].'&academicYear='.$courseData['academic_year']?>"></a>
                  <a class="glyphicon glyphicon-trash icons remove-item hide"></a>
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