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

$this->params['breadcrumbs'][] = ['label' => 'Enquiry Details', 'url' => ['index']];
// pr($model);
$this->params['breadcrumbs'][] = ucfirst($model['student_name']);

$currentDate = date('d-m-Y');
    $currentYearWithMonth = date("Y-m", strtotime($currentDate));
?>

<?php
 Modal::begin([
    'header' => '<h4>[Update] Status</h4>',
    'id' => 'update',
    'size' => 'modal-lg',
    'clientOptions' => ['backdrop' => 'static', 'keyboard' => FALSE]
]);

echo "<div id ='modalupdate'><div class='loader'></div></div>";
Modal::end();

//  pr1($enquiryId);
//                  pr($siblingId);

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
  .btn-primary{
    background-color:#1e7815 !important;
    border-color:#1e7815 !important;
  }
</style>
<link href="<?php echo $domainUrl . 'web/lib/css/main.css'; ?>" rel="stylesheet" type="text/css" />
<link href="<?php echo $domainUrl . 'web/lib/css/modules-widgets.css'; ?>" rel="stylesheet" type="text/css" />
<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <i class="fa fa-tasks" aria-hidden="true"></i> Enquiry Follow Up Activity |  <small><?php echo ucfirst($model['student_name']);?><span style="color:#e41a45;"> - (<?php echo \app\components\Helper::getGradeInfo($model['admission_for']);?>)</span></small> </h1>
</section>
</div>
<div class="col-md-8"></div>
                                <div class="col-md-3 text-right add-label" style="padding-top: 12px">
                
              <?php
          if (!empty($enquiryId)) {
      echo   Html::a(Yii::t('app', ' {modelClass}', [
                          'modelClass' => 'Update Follow Up Status',
                      ]), ['enquiry-followup/update-status', 'id' => $enquiryId], ['class' => 'btn btn-success','id'=>'clientupdate']);
    } else {
       echo Html::a(Yii::t('app', ' {modelClass}', [
                          'modelClass' => 'Update Follow Up Status',
                      ]), ['enquiry-followup/update-status-sibling', 'sid' => $siblingId], ['class' => 'btn btn-success','id'=>'clientupdate']);
    }

   
?>

    
  </div> 
   <div class="col-md-12">         
<div class="col-xl-12 col-lg-12 col-md-6 col-sm-12 col-12 layout-spacing">
<div class="widget widget-activity-five">
<div class="widget-content">
<div class="timeline-line">
<?php
$enquiryStatus = Yii::$app->params['enquiryStatus'];
if(!empty($enquiryDataContainer)){
foreach($enquiryDataContainer as $key => $enquiryStatusInfo){
?>  
<?php if($key==0){
 ?>
  <div class="item-timeline timeline-new">
  <div class="t-dot">
  <div class="t-success"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check"><polyline points="20 6 9 17 4 12"></polyline></svg></div>
  
  </div>
  <div class="t-content">
  <div class="t-uppercontent">
  <h5><?php 
  if($enquiryStatusInfo['remarks']!=''){ ?>
    <?php echo ucfirst($enquiryStatusInfo['remarks']).' - <span style="color:red">'.$enquiryStatusInfo['status'].'</span>';?>
    <?php }else{ ?>
   <?php echo '<span style="color:red">'.$enquiryStatusInfo['status'].'</span>';?>
    <?php }?></h5>
  <p class="summary-average" style="color:#ff0081"><?php echo $enquiryStatusInfo['userName'];?></p>
  </div>
  <p><?php echo  "Enquiry Date : ".date('d M, Y', strtotime($enquiryStatusInfo['followUpdate']));?></p>
  <?php if($enquiryStatusInfo['nextFollowUpdate']!=''){?>
  <p style="text-align:right;"><span style="font-weight:bold;color:#e7515a;">[Next Follow Up Date - <?php echo date('d M, Y', strtotime($enquiryStatusInfo['nextFollowUpdate']))?>]</span></p>
<?php } ?>  
</div>
  </div>
  <?php }else{
  if($key%2!=0){ ?>
<div class="item-timeline timeline-new">
<div class="t-dot">
<div class="t-primary"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check"><polyline points="20 6 9 17 4 12"></polyline></svg></div>

</div>
<div class="t-content">
<div class="t-uppercontent">
<h5><?php 
if($enquiryStatusInfo['remarks']!=''){ ?>
  <?php echo ucfirst($enquiryStatusInfo['remarks']).' - <span style="color:red">'.$enquiryStatusInfo['status'].'</span>';?> 
  <?php }else{ ?>
 <?php echo '<span style="color:red">'.$enquiryStatusInfo['status'].'</span>';?>
  <?php }?></h5>
<p class="summary-average" style="color:#ff0081"><?php echo $enquiryStatusInfo['userName'];?></p>
</div>
<p><?php echo  "Followed Date : ".date('d M, Y', strtotime($enquiryStatusInfo['followUpdate']));?></p>
<?php if($enquiryStatusInfo['nextFollowUpdate']!=''){?>
<p style="text-align:right;"><span style="font-weight:bold;color:#e7515a;">[Next Follow Up Date - <?php echo date('d M, Y', strtotime($enquiryStatusInfo['nextFollowUpdate']))?>]</span></p>
<?php } ?>
</div>
</div>
<?php }else{?>
  <div class="item-timeline timeline-new">
<div class="t-dot">
<div class="t-danger"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check"><polyline points="20 6 9 17 4 12"></polyline></svg></div>

</div>
<div class="t-content">
<div class="t-uppercontent">
<h5><?php 
if($enquiryStatusInfo['remarks']!=''){ ?>
  <?php echo ucfirst($enquiryStatusInfo['remarks']).' - <span style="color:red">'.$enquiryStatusInfo['status'].'</span>';?>
  <?php }else{ ?>
 <?php echo '<span style="color:red">'.$enquiryStatusInfo['status'].'</span>';?>
  <?php }?></h5>
<p class="summary-average" style="color:#ff0081"><?php echo $enquiryStatusInfo['userName'];?></p>
</div>
<p><?php echo "Followed Date : ".date('d M, Y', strtotime($enquiryStatusInfo['followUpdate']));?></p>
<?php if($enquiryStatusInfo['nextFollowUpdate']!=''){?>
<p style="text-align:right;"><span style="font-weight:bold;color:#e7515a;">[Next Follow Up Date - <?php echo date('d M, Y', strtotime($enquiryStatusInfo['nextFollowUpdate']))?>]</span></p>
<?php } ?>
</div>
</div>
<?php }
  }
}
}?>
</div>                                    
<!-- </div> -->

<div class="w-shadow-bottom"></div>
</div>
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
  var url = "<?php echo $domainUrl . 'enquiry-followup/'; ?>";
  var apiUrl = "<?php echo $domainUrl . 'enquiry-followup-api/'; ?>";
  $(document).ready(function() {
  
    });
    </script>
   