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
$this->params['breadcrumbs'][] = ucfirst($model['student_name']);

?>
<?php

Modal::begin([
  'header' => '<h4>[Add] Sibling</h4>',
  'id' => 'modal',
  'size' => 'modal-lg',
  'clientOptions' => ['backdrop' => 'static', 'keyboard' => FALSE]
]);

echo "<div id ='modalContent'><div class='loader'></div></div>";
Modal::end();
?>

<?php
Modal::begin([
  'header' => '<h4>[Edit] Sibling</h4>',
  'id' => 'changestatus',
  'size' => 'modal-lg',
  'clientOptions' => ['backdrop' => 'static', 'keyboard' => FALSE]
]);

echo "<div id ='modalstatusupdate'><div class='loader'></div></div>";
Modal::end();
?>


<style>
  .heading {
    position: relative;
    font-size: 25px;
    font-weight: 600;
    color: #3b3f5c;
    margin: 6px 0px 0 0;
  }

  .studentName {
    font-size: 22px;
    font-weight: bold;
    color: #eb0b83 !important;
    background-color: #e3e3e4 !important;
    text-align: center;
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
</style>
<div class="row layout-spacing">

  <!-- Content -->
  <div class="col-xl-6 col-lg-12 col-md-5 col-sm-12 layout-top-spacing">

    <div class="user-profile layout-spacing">
      <div class="widget-content widget-content-area" style="padding:18px;">

        <div class="user-info-list">

          <div class="">

            <div class="col-md-12 studentName">
              <h4 class="heading">Enquiry Information</h4>
              Student Name : <?php echo ucfirst($model['student_name']); ?>
            </div>

            <table class="table">

              <tbody>
                <tr>

                  <td style="color: #2531a7;font-size: 20px;font-weight:bold;">Student Information</td>

                </tr>

                <tr>

                  <td>
                    <p><i class="fa fa-calendar" aria-hidden="true"></i> Enquiry Date</p>
                  </td>
                  <td>
                    <p><?php echo date('d-m-Y', strtotime($model['enquiry_date'])); ?></p>
                  </td>
                  <td>
                    <p><i class="fa fa-address-book-o" aria-hidden="true"></i> Admission For</p>
                  </td>
                  <td>
                    <p><?php echo \app\components\Helper::getGradeInfo($model['admission_for']); ?></p>
                  </td>

                </tr>
                <tr>
                  <td>
                    <p><i class="fa fa-calendar-o" aria-hidden="true"></i> Date of Birth</p>
                  </td>
                  <td>
                    <p><?php echo isset($model['date_of_birth']) ? date('d-m-Y', strtotime($model['date_of_birth'])) : ''; ?></p>
                  </td>
                  <td>
                    <p><i class="fa fa-bandcamp" aria-hidden="true"></i> Age</p>
                  </td>
                  <td>
                    <p><?php echo $model['age']; ?></p>
                  </td>
                </tr>
                <tr>

                  <td>
                    <p><i class="fa fa-university" aria-hidden="true"></i> Transport Need</p>
                  </td>
                  <td>
                    <p><?php if ($model['transport_need'] == 1) {
                          echo "Yes";
                        } else {
                          echo "No";
                        } ?></p>
                  </td>
                  <td>
                    <p><i class="fa fa-university" aria-hidden="true"></i> Enquiry Type</p>
                  </td>
                  <td>
                    <p><?php 
                   
                    echo isset($model['enquiry_type'])? Yii::$app->params['enquiryType'][$model['enquiry_type']]:'-';?> </p>
                  </td>
                </tr>
                <tr>
                  <td style="color: #2531a7;font-size: 20px;font-weight:bold;">Family Information</td>
                </tr>
                <tr>

                  <td>
                    <p><i class="fa fa-male" aria-hidden="true"></i> Father Name</p>
                  </td>
                  <td>
                    <p><?php echo ucfirst($model['father_name']); ?></p>
                  </td>
                  <td>
                    <p><i class="fa fa-phone" aria-hidden="true"></i> Father Contact Number</p>
                  </td>
                  <td>
                    <p><?php echo $model['father_contact_number']; ?></p>
                  </td>

                </tr>
                <tr>

                  <td>
                    <p><i class="fa fa-envelope" aria-hidden="true"></i> Father Email</p>
                  </td>
                  <td>
                    <p><?php echo $model['father_email']; ?></p>
                  </td>
                  <td>
                    <p><i class="fa fa-street-view" aria-hidden="true"></i> Father Occupation</p>
                  </td>
                  <td>
                    <p><?php echo ucfirst($model['father_occupation']); ?></p>
                  </td>

                </tr>
                <tr>

                  <td>
                    <p><i class="fa fa-female" aria-hidden="true"></i> Mother Name</p>
                  </td>
                  <td>
                    <p><?php echo ucfirst($model['mother_name']); ?></p>
                  </td>
                  <td>
                    <p><i class="fa fa-phone" aria-hidden="true"></i> Mother Contact Number</p>
                  </td>
                  <td>
                    <p><?php echo $model['mother_contact_number']; ?></p>
                  </td>

                </tr>
                <tr>

                  <td>
                    <p><i class="fa fa-envelope" aria-hidden="true"></i> Mother Email</p>
                  </td>
                  <td>
                    <p><?php echo $model['mother_email']; ?></p>
                  </td>
                  <td>
                    <p><i class="fa fa-street-view" aria-hidden="true"></i> Mother Occupation</p>
                  </td>
                  <td>
                    <p><?php echo ucfirst($model['mother_occupation']); ?></p>
                  </td>

                </tr>
                <tr>

                  <td>
                    <p><i class="fa fa-whatsapp" aria-hidden="true"></i> Whatsapp Number</p>
                  </td>
                  <td>
                    <p><?php echo $model['whatsapp_number']; ?></p>
                  </td>
                  <td>
                    <p><i class="fa fa-address-card" aria-hidden="true"></i> Address</p>
                  </td>
                  <td>
                    <p><?php echo ucfirst($model['address']); ?></p>
                  </td>

                </tr>
                <tr>

                  <td>
                    <p><i class="fa fa-meetup" aria-hidden="true"></i> Reference Type</p>
                  </td>
                  <td>
                    <p><?php echo $referenceType; ?></p>
                  </td>
                  <td>
  <p><i class="fa fa-meetup" aria-hidden="true"></i> Enquiry Status</p>
</td>
<td>
                    <p><?php 
                 if (!empty($model['enquiryfollowup']) && isset($model['enquiryfollowup']['enquiry_status'])) {
  
                  echo isset($model['enquiryfollowup']['enquiry_status'])? $enquiryStatus[$model['enquiryfollowup']['enquiry_status']]:'-';
} else {

    echo $enquiryStatus[$model['status']];
}

                 ?></p>
                  </td>
                </tr>
          
              </tbody>
            </table>

            <div class="row">
              <div class="col-md-6 text-left add-label" style="font-size: 30px">
                <i class="fa fa-address-card-o aria-hidden=" true"></i> Sibling Details
              </div>
              <div class="col-md-6 text-right add-label" style="padding-top: 12px">
                <?= Html::button('Add Sibling', ['value' => Url::to('create-sibling?id=' . $model['id']), 'class' => 'btn btn-success', 'id' => 'modalButton']) ?>
              </div>
            </div>

            <div class="widget-content">
              <div class="table-responsive">
                <table class="table">
                  <thead>
                    <tr>
                      <th style="text-align:center;">S.No</th>
                      <th style="text-align:center;">Date</th>
                      <th style="text-align:center;">Student Name</th>
                      <th style="text-align:center;">Admission For</th>
                      <th style="text-align:center;">Status</th>
                      <th style="text-align:center;">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                  

                    foreach ($getSiblingEnquiry as $key => $courseData) {
                      $checkStatus=isset($courseData['enquiryfollowup']['enquiry_status'])?$courseData['enquiryfollowup']['enquiry_status']:$courseData['enquiry_status'];
                      
                    ?>
                      <tr>
                        <td style="text-align:center;"><?php echo $key + 1; ?></td>
                        <td class="product-brand text-primary" style="font-weight:bold;text-align:center;"><?php echo date('d-m-Y', strtotime($courseData['enquiry_date'])); ?></td>
                        <td class="product-brand text-primary" style="font-weight:bold;text-align:center;"><?php echo $courseData['student_name']; ?></td>
                        <td class="product-brand text-warning" style="font-weight:bold;text-align:center;"><?php echo $classNameList[$courseData['admission_for']]; ?></td>
                        <td class="product-brand text-warning" style="font-weight:bold;text-align:center;"><?php echo $enquiryStatus[$checkStatus]; ?></td>
                        <td data-id="<?php echo $courseData['id']; ?>" class="skip-export" style="width:100px; text-align:center;">

                          <a class="glyphicon glyphicon-edit icons updateData" data-toggle="modal" data-target="#update"></a>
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
      </div>
    </div>
  </div>
</div>

<?= $this->registerJs("
    $(function(){
$('#modalButton').click(function() {
    $('#modal').modal('show')
    .find('#modalContent')
    .load($(this).attr('value'));
   
});
});

 ", View::POS_READY); ?>

<script src="<?php echo $domainUrl . 'web/lib/js/jquery.min.js' ?>" type="text/javascript"></script>
<script>
  var url = "<?php echo $domainUrl . 'enquiry/'; ?>";

  $(document).ready(function() {
    $("body").on("click", ".updateData", function() {
      var id = $(this).parent("td").data('id');
      $.ajax({
        url: url + 'update-sibling',
        data: {
          'id': id
        },
        type: 'POST',
        success: function(data) {
          $('#changestatus').modal('show');
          $('#modalstatusupdate').empty().append(data);
        }
      });

    });

  });
</script>