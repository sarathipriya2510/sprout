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

$this->params['breadcrumbs'][] = ['label' => 'Special Program Students Details', 'url' => ['index']];
// pr($model);
$this->params['breadcrumbs'][] = ucfirst($model['student_name']);

$currentDate = date('d-m-Y');
    $currentYearWithMonth = date("Y-m", strtotime($currentDate));
?>

<style>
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
 
</style>
<div class="row layout-spacing">

<!-- Content -->
<div class="col-xl-6 col-lg-12 col-md-5 col-sm-12 layout-top-spacing">

    <div class="user-profile layout-spacing">
                            <div class="widget-content widget-content-area" style="padding:18px;">
                               <h4 class="heading">Special Program Student Information</h4>
                               
                                <div class="user-info-list">

                                    <div class="">
                                  
<div class="col-md-8 studentName">
                        Student Name : <?php echo ucfirst($model['student_name']); ?>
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
           
           <td><p><i class="fa fa-podcast" aria-hidden="true"></i> Class Name</p></td>
               <td><p><?php echo \app\components\Helper::getGradeInfo($model['class_id']); ?></p></td>
               <td><p><i class="fa fa-graduation-cap" aria-hidden="true"></i> Program Name</p></td>
               <td><p><?php echo \app\components\Helper::getSpecialProgramName($model['program_id']); ?></p></td>
      
</tr>
<tr>
           
           <td><p><i class="fa fa-phone" aria-hidden="true"></i> Contact Number</p></td>
               <td><p><?php echo $model['contact_no']; ?></p></td>
               <td><p><i class="fa fa-whatsapp" aria-hidden="true"></i> Whatsapp Number</p></td>
               <td><p><?php echo $model['whatsapp_no']; ?></p></td>
             
</tr>
<tr>
<td><p><i class="fa fa-calendar-o" aria-hidden="true"></i> Date of Birth</p></td>
               <td><p><?php echo isset($model['date_of_birth'])? date('d-m-Y', strtotime($model['date_of_birth'])):''; ?></p></td>
               <td><p><i class="fa fa-bandcamp" aria-hidden="true"></i> Age</p></td>
               <td><p><?php echo $model['age']; ?></p></td>
</tr>
<tr>
           
           <td><p><i class="fa fa-male" aria-hidden="true"></i> Father Name</p></td>
               <td><p><?php echo ucfirst($model['father_name']); ?></p></td>
               <td><p><i class="fa fa-female" aria-hidden="true"></i> Mother Name</p></td>
               <td><p><?php echo ucfirst($model['mother_name']); ?></p></td>
      
</tr>

</tbody>
</table>
</div>                                    
                                </div>
                            </div>
                        </div>
</div>
</div>
                                  
