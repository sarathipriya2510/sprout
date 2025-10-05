<?php

use kartik\grid\GridView;
use yii\helpers\Html;
use yii\web\View;
use yii\helpers\Url;
use yii\bootstrap\Modal;


$this->params['breadcrumbs'][] =['label'=>'Student History','url'=>['index']] ;
// pr($model);
$this->params['breadcrumbs'][] = ucfirst($studentsCurrentInfo['first_name']).' '.ucfirst($studentsCurrentInfo['last_name']);
?>
<style>
  .modal-lg {
    width: 1000px !important;
  }

  .btn {
    padding: 4px 20px !important;
    line-height: 25px !important;
    margin-top: 5px;
  }
  .btn-danger{
  margin-top:30px;
  }
  .btn-success{
      background-color: #30e309 !important;
      border-color: #30e309 !important;
      font-weight:bold;
      margin-top:30px;
  }
  .search-container {
    background: #d8d5cd;
    border-radius: 10px;
    color: white;
    margin-top: 10px;

  }

  .period {
    margin-top: 2px;
    font-size: 12px;
    color: red;
    font-weight: 600;
  }
 
  .type {
        color: rgb(241, 6, 6) !important;
        width: 100% !important;
        height: 40px !important;
        border-width: 1px !important;
        border-style: solid !important;
        border-color: rgb(213, 213, 213) !important;
        border-image: initial !important;
        font-weight: bold;
        font-size: 13px;
    }
.head{
    
    color: #342e2e;
    font-weight: bold; 
}
.student{
    font-size: 30px;
    color: #33d33d;
    font-weight: bold;
    text-decoration: underline;
}
td{
    font-size: 14px;
    font-weight: bold;
    color: #fcb721;
}
</style>
<link href="<?php echo $domainUrl .'web/lib/css/customreport.css' ?>" rel="stylesheet">
<div class="row">
    <div class="student">
<?php echo ucfirst($studentsCurrentInfo['first_name']).' '.ucfirst($studentsCurrentInfo['last_name']). ' - Educational Details';?>
</div>
</div>
<?php foreach($studentsPrevInfo as $studentDetails){ ?>
<div class="row">
      <div class="col-md-6 text-left add-label head" style="font-size: 25px">
 Academic Year (<?php echo \app\components\Helper::getAcademicYearInfo($studentDetails['educational_academic_year']);?>) :
</div>
</div>
<div style="overflow-x:auto;">
  <table width="100%" style="white-space: nowrap;">
       
       <tbody>
           
           <tr>
              
           <td rowspan="4"><img width='70%' src='<?php echo $studentPhoto; ?>'></td>
           <td>Admission Date</td>
               <td><?php echo date('d-m-Y', strtotime($studentDetails['admission_date'])); ?></td>
               <td>Admission Number</td>
               <td><?php echo $studentDetails['admission_no']; ?></td>
       <tr>
           <td>Roll Number</td>
               <td ><?php echo $studentDetails['roll_no']; ?></td>
               <td>Student Name</td>
               <td><?php echo ucfirst($studentDetails['first_name']).' '.ucfirst($studentDetails['last_name']); ?></td>
              
           </tr>
           <tr>
           <td> Class & Section</td>
               <td ><?php echo \app\components\Helper::getGradeInfo($studentDetails['class']); ?> - (<?php echo \app\components\Helper::getSectionInfo($studentDetails['section']);?>)</td>

               <td> Father Name </td>
               <td><?php echo ucfirst($studentDetails['father_name']); ?></td>
              
              
           </tr>
           <tr>
           <td>Mother Name</td>
               <td><?php echo ucfirst($studentDetails['mother_name']); ?></td>
           <td>Mobile Number</td>
               <td><?php echo ucfirst($studentDetails['phone_number']); ?></td>
           </tr>
          

       </tbody>
   </table>
</div>
<?php } ?>
