<?php

use kartik\grid\GridView;
use yii\helpers\Html;
use yii\web\View;
use yii\helpers\Url;
use yii\bootstrap\Modal;

$this->params['breadcrumbs'][] = 'Fees Collection';

$currentDate = date('d-m-Y');
?>

<link href="<?php echo $domainUrl . 'web/lib/css/apps/contacts.css'; ?>" rel="stylesheet" type="text/css" />

<link href="<?php echo $domainUrl . 'web/lib/css/main.css'; ?>" rel="stylesheet" type="text/css" />
<style>
  .modal-lg {
    width: 1000px !important;
  }

  .btn {
    margin-top: 30px;
  }
  .btn-info {
  color: #fff !important;
  background-color: #494a4c;
  border-color: #494a4c;
  box-shadow: 0 0px 0px 0px;
  margin-top:2px;
  font-size: 12px; 
  }
</style>
<div class="row">

  <div class="col-md-6 text-left add-label" style="font-size: 32px">

    <i class="fa fa-share" aria-hidden="true"></i> Fees Collection
  </div>

</div>
<div class="row">
<div class="col-md-3">
                    <label>Class <span class="required" style="color:red">*</span></label>
                    <select id="class" name="class" class="datepick" data-url="<?php echo Url::toRoute("index"); ?>">
                      <option value="">Please select </option>
                      <?php

                      foreach ($gradeList as $key3 => $grade) {
                        $selected = '';
                        if ($className == $grade) {
                          $selected = "selected";
                        }
                      ?>
                        <option data-tokens="<?php echo $key3; ?>" value="<?php echo $key3; ?>" <?= $selected ?>><?php echo $grade; ?></option>
                      <?php } ?>
                    </select>
                </div>
             
                <div class="col-md-6 col-xs-12">
    <?= Html::submitButton('Search', ['class' => 'btn btn-danger btnformat searchbutton', 'id' => 'searchdate']) ?>

  </div>
</div>
<br>
<div class="row layout-top-spacing" id="cancel-row">

  <div class="col-xl-12 col-lg-12 col-sm-12  layout-spacing">
    <div class="widget-content widget-content-area br-6">
      <table id="zero-config" class="table table-striped" style="width:100%">
        <thead>
          <tr>
            <th width="1%"></th>
            <th>Class</th>
            <th>Section</th>
            <th>Admission No</th>
            <th>Student Name</th>
            <th>Father Name</th>
            <th>Contact Number</th>
            <th class="no-content">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php
          if (!empty($getData)) {
            foreach ($getData as $key => $admissionData) { ?>
              <tr>
                <td></td>
                <td><?php echo \app\components\Helper::getGradeInfo($admissionData['class']); ?></td>
                <td><?php echo \app\components\Helper::getSectionInfo($admissionData['section']) ?></td>
                <td><?php echo $admissionData['admission_no'] ?></td>
                <td><?php echo ucfirst($admissionData['first_name']) . ' ' . ucfirst($admissionData['last_name']) ?></td>
                <td><?php echo ucfirst($admissionData['father_name']) ?></td>
                <td><?php echo $admissionData['phone_number'] ?></td>
                <td data-id="<?php echo $admissionData['id']; ?>" class="skip-export" style="width:100px; text-align:center;">
                <a class="btn btn-info" href="<?php echo $domainUrl.'fees-collection/payment-details?id='.$admissionData['id']?>">Collect Fees</a>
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
  var url = "<?php echo $domainUrl . 'admissions/'; ?>";
  var apiUrl = "<?php echo $domainUrl . 'admissions-api/'; ?>";
  $(document).ready(function() {
    $("#searchdate").click(function(){
      var url = $('.datepick').attr('data-url');
      console.log('url',url);
    var className= $('#class').val();
location.href = url + '?class=' + className;
    
 });

  });
</script>


<script>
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
