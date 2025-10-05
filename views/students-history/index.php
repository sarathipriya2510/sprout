<?php

use kartik\grid\GridView;
use yii\helpers\Html;
use yii\web\View;
use yii\helpers\Url;
use yii\bootstrap\Modal;
use app\models\StudentAdmissionMaster;
use kartik\builder\FormGrid;
use kartik\builder\Form;

$this->params['breadcrumbs'][] = 'Students History';

$currentDate = date('d-m-Y');
// pr($status);
?>
<style>
  .modal-lg {
    width: 1000px !important;
  }

  .btn {
    padding: 4px 20px !important;
    line-height: 25px !important;
    margin-top: 30px;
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
 
  .academicyear {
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

</style>
<link href="<?php echo $domainUrl . 'web/lib/css/apps/contacts.css'; ?>" rel="stylesheet" type="text/css" />

<link href="<?php echo $domainUrl . 'web/lib/css/main.css'; ?>" rel="stylesheet" type="text/css" />
<div class="row">
  <div class="col-md-6 text-left add-label" style="font-size: 32px">

    <i class="fa fa-users" aria-hidden="true"></i> Students History
  </div>

<div class="row">
  <div class="widget search-container">
  <div class="col-md-3">
    <?php
            echo FormGrid::widget([
                'formName' => 'transaction',
                'rows' => [
                    [
                        'attributes' => [

                            'type' => [
                                'type' => Form::INPUT_DROPDOWN_LIST,
                                'items' => $academicYearList,
                                'options' => ['prompt'=>'All','class' => ' from-control academicyear'],
                                'value' => $academicYear,
                                'label' => 'Type',
                                'labelOptions' => ['class' => 'form control-label', 'style' => 'color:red;font-size:12px;'],
                            ],

                        ],

                    ],

                ]
            ]);
            ?>
                </div>
    <div class="col-md-3">
      <?= Html::submitButton('Search', ['class' => 'btn btn-danger btnformat searchbutton', 'id' => 'searchdate']) ?>
    </div>
  </div>
</div>
<div class="row layout-top-spacing" id="cancel-row">

  <div class="col-xl-12 col-lg-12 col-sm-12  layout-spacing">
    <div class="widget-content widget-content-area br-6">
      <table id="zero-config" class="table table-striped" style="width:100%">
        <thead>
          <tr>
            <th width="1%"></th>
            <th>Academic Year</th>
            <th class="hide">Admission No</th>
            <th>Student Name</th>
            <th>Class</th>
            <th>Section</th>
            <th>Father Name</th>
            <th>Contact Number</th>
            <th>Status</th>
            <th class="no-content">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php
          if (!empty($getData)) {
            foreach ($getData as $key => $admissionData) { 
              $currentAcademicYearStudentsInfo = StudentAdmissionMaster::find()->where(['id'=>$admissionData['id']])->asArray()->one();
              ?>
              <tr>
                <td></td>
               
                
                <td><?php echo ucfirst($admissionData['first_name']) . ' ' . ucfirst($admissionData['last_name']) ?></td>
        
                <td><?php echo ucfirst($admissionData['father_name']) ?></td>
                <td><?php echo $admissionData['phone_number'] ?></td>
              
                <?php if(!empty($currentAcademicYearStudentsInfo)){ ?>
                <td><?php echo $status[2]; ?></td>
                <?php }else{ ?>
                  <td><?php echo $status[0]; ?></td>
                  <?php } ?>
                <td data-id="<?php echo $admissionData['id']; ?>" class="skip-export" style="width:100px; text-align:center;">
                  <a class="glyphicon glyphicon-repeat icons history-item" href="<?php echo $domainUrl.'students-history/get-student-details?id='.$admissionData['id']?>"></a>
                </td>
              </tr>
          <?php }
          } ?>
        </tbody>

      </table>
    </div>
  </div>

</div>

<script src="<?php echo $domainUrl . 'web/lib/js/jquery.min.js' ?>" type="text/javascript"></script>

<script>
  var url = "<?php echo $domainUrl . 'students-history/'; ?>";

  $(document).ready(function() {
    var table = $('#zero-config').DataTable({
      "dom": "<'dt--top-section'<'row'<'col-12 col-sm-6 d-flex justify-content-sm-start justify-content-center'l><'col-12 col-sm-6 d-flex justify-content-sm-end justify-content-center mt-sm-0 mt-3'f>>>" +
        "<'table-responsive'tr>" +
        "<'dt--bottom-section d-sm-flex justify-content-sm-between text-center'<'dt--pages-count  mb-sm-0 mb-3'i><'dt--pagination'p>>",
      "oLanguage": {
        // "oPaginate": { "sPrevious": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-left"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>', "sNext": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-right"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>' },
        "sInfo": "Showing page _PAGE_ of _PAGES_",
        "sSearch": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>',
        "sSearchPlaceholder": "Search...",
        "sLengthMenu": "Results :  _MENU_",
      },
      "stripeClasses": [],
      "lengthMenu": [7, 10, 20, 50],
      "pageLength": 7
    });
  });
</script>
<script>
    $(document).ready(function() {
        // $(function() {
        $("#searchdate").click(function(){
    var academicYear= $('.academicyear').val();
location.href = url + '?academicYear=' + academicYear;
    
 });
});
</script>
