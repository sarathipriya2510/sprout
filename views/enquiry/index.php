<?php

use kartik\grid\GridView;
use yii\helpers\Html;
use yii\web\View;
use yii\helpers\Url;
use yii\bootstrap\Modal;
use kartik\builder\FormGrid;
use kartik\builder\Form;

$this->params['breadcrumbs'][] = 'Enquiry Details';
// $currentDate = date('Y-m-d');
// $selectedMonth = date('m/Y', strtotime($startingDate));
$currentDate = date('d-m-Y');
$startDate = date('m/d/Y', strtotime($startDate));
$endDate = date('m/d/Y', strtotime($endDate));

?>
<style>
  select{
  font-weight: bold;
    border: 1px solid #515365 !important;
    color: #ff2500 !important;
    width: 83% !important;
    height: 20px !important;
  }

  .widget-infos {
    background-color: #042d4d;
    font-weight: bold;
    text-align: center;
  }

  .iconpick {
    color: red;
  }

  .date {
    text-align: right;
    font-family: cambria;
    font-size: 14px !important;
  }

  .datepick {
    height: 42px;
    padding: 6px;
    width: 100% !important;
    border-radius: 4px;
    border: 2px solid #D5D5D5;
    text-indent: 40px;
    color: red;
  }

  .reportdrop {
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

  .btn-danger {
    margin-top: 30px;
  }

  .btn {
    font-weight: bold !important;
    padding: 4px 20px !important;
    line-height: 25px !important;
    margin-top: 7px;
  }

  .search-container {
    background: #d8d5cd;
    border-radius: 10px;
    color: red;
    margin-top: 10px;

  }

  .period {
    margin-top: 2px;
    font-size: 12px;
    color: red;
    font-weight: 600;
  }

  
  .datepick {
    height: 42px;
    padding: 6px;
    width: 100% !important;
    border-radius: 4px;
    border: 2px solid #D5D5D5;
    text-indent: 40px;
    color: red;
  }
  .iconpick {
    color: red;
  }

  .date {
    text-align: right;
    font-family: cambria;
    font-size: 14px !important;
  }
 
  .datepick {
    height: 42px;
    padding: 6px;
    width: 100% !important;
    border-radius: 4px;
    border: 2px solid #D5D5D5;
    text-indent: 40px;
    color: red;
  }

  .ranges {
    display: none;
  }


    </style>
<link href=" <?php echo $domainUrl . 'web/lib/css/daterangepicker.css' ?>" rel="stylesheet" type="text/css">


<div class="row">
  <div class="col-md-6 text-left add-label" style="font-size: 30px">
    <i class="fa fa-users aria-hidden="true"></i> Enquiry
  </div>
  <div class="col-md-6 text-right add-label" style="padding-top: 12px">
    <?= Html::button('New Enquiry', ['value' => Url::to('create'), 'class' => 'btn btn-success', $visibleList['create'], 'id' => 'modalButton']) ?>
  </div>
</div>

<?php

Modal::begin([
  'header' => '<h4>[New] Student Enquiry</h4>',
  'id' => 'modal',
  'size' => 'modal-lg',
  'clientOptions' => ['backdrop' => 'static', 'keyboard' => FALSE]
]);

echo "<div id ='modalContent'><div class='loader'></div></div>";
Modal::end();
?>

<?php

Modal::begin([
  'header' => '<h4>[Edit] Student Enquiry</h4>',
  'id' => 'update',
  'size' => 'modal-lg',
  'clientOptions' => ['backdrop' => 'static', 'keyboard' => FALSE]
]);

echo "<div id ='modalUpdate'><div class='loader'></div></div>";
Modal::end();
?>
<div class="row">

<div class="widget search-container">
  
  <div class="col-md-3">
    <div class="period">Enquiry Period
        <i class="glyphicon glyphicon-calendar fa fa-calendar iconpick" style="top: 37px;right: 72px;"></i>&nbsp;
        <input type="text" class="datepick" name="daterange" data-url="<?php echo Url::toRoute("index"); ?>" value="<?php echo $startDate . " - " . $endDate; ?>" style="margin-top:7px" />

      </div>
  </div>
  <div class="col-md-2">
    <?php
    echo FormGrid::widget([
      'formName' => 'enquiry',
      'rows' => [
        [
          'attributes' => [

            'type' => [
              'type' => Form::INPUT_DROPDOWN_LIST,
              'items' => \Yii::$app->params['enquiryType'],
              'options' => ['prompt' => 'All', 'class' => ' from-control reportdrop'],
              'value' => $typeId,
              'label' => 'Type',
              'labelOptions' => ['class' => 'form control-label', 'style' => 'color:red;font-size:12px;'],
            ],

          ],

        ],

      ]
    ]);
    ?>
  </div>

  
  <div class="col-md-1" style="padding-top:16px">
    <?= Html::submitButton('Search', ['class' => 'btn btn-danger btnformat searchbutton', 'id' => 'searchdate']) ?>

  </div>

  <div class="col-md-2 " style="padding-top:10px">
    <div class="widget widget-infos widget-padding-sm">  Enquiry <br>

      <?php echo $totalEnquiryCount; ?>

    </div>

  </div>
  <div class="col-md-2 " style="padding-top:10px">
    <div class="widget widget-infos widget-padding-sm"> Joined  <br>

      <?php echo $getTotalJoinedCount; ?>

    </div>

  </div>

</div>
</div>
<div class="row layout-top-spacing" id="cancel-row">
  <div class="col-xl-12 col-lg-12 col-sm-12  layout-spacing">
    <div class="widget-content widget-content-area br-6">
      <table id="zero-config" class="table table-striped" style="width:100%">
        <thead>
          <tr>
            <th>S.No</th>
            <th>Enquiry Date</th>
                                    <th>Student Name</th>
                                    <th>Contact Number</th>
                                    <th>Admission For</th>  
                                    <th>Enquiry Status</th>   
            <th class="no-content">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php
          if (!empty($getData)) {
            $enquiryStatus = Yii::$app->params['enquiryStatus'];
            foreach ($getData as $key => $enquiryData) { 
              // pr($getData);
              ?>
              <tr>
                <td><?php echo $key+1;?></td>
                <td><?php echo isset($enquiryData['enquiry_date']) ? date('d-m-Y', strtotime($enquiryData['enquiry_date'])):'';?></td>
                                    <td>
                                      

  <?php 
  echo isset($enquiryData['student_name']) ? ucfirst($enquiryData['student_name']) : '';

    // Collect joined sibling names
    $joinedSiblings = [];

    if (!empty($enquiryData['siblings'])) {
      foreach ($enquiryData['siblings'] as $sibling) {
        $status = $sibling['enquiry_status'] ?? null;
        $followupStatus = $sibling['enquiryfollowup']['enquiry_status'] ?? null;

        if ($status == 4 || $followupStatus == 4) {
          $joinedSiblings[] = ucfirst($sibling['student_name']);
        }
      }
    }

    if (!empty($joinedSiblings)) {
      echo '<br><span style="color:green; font-weight:bold;">('.implode(', ', $joinedSiblings).' Joined)</span>';
    }
  ?>



                                  </td>
                                    <td><i class="fa fa-phone" aria-hidden="true"></i>
<?php echo $enquiryData['contact_number'];?>
<?php if($enquiryData['contact_number']!='' && $enquiryData['father_contact_number']!=''){
  echo ', '.$enquiryData['father_contact_number'];
}else{
  echo $enquiryData['father_contact_number'];
}
if(($enquiryData['contact_number']!='' || $enquiryData['father_contact_number']!='') && $enquiryData['mother_contact_number']!=''){
  echo ', '.$enquiryData['mother_contact_number'];
}else{
  echo $enquiryData['mother_contact_number'];
}?>
                                   <br><span style="color:#0400f5"><i class="fa fa-whatsapp" aria-hidden="true"></i> 
                                    <?php echo $enquiryData['whatsapp_number'];?>
                                    </span></td>
                                    <td><?php echo isset($enquiryData['admission_for'])? \app\components\Helper::getGradeInfo($enquiryData['admission_for']):'';?></td>
                                    <td><span  style="font-weight:bold;">
                                    <?php if(!empty($enquiryData['enquiryfollowup'])){ 
                                      echo isset($enquiryData['enquiryfollowup']['enquiry_status'])? $enquiryStatus[$enquiryData['enquiryfollowup']['enquiry_status']]:'';
                                      }else{
                                     echo isset($enquiryData['status'])? $enquiryStatus[$enquiryData['status']]:'';
                                     } ?></span>
        </td>
                <td data-id="<?php echo $enquiryData['id']; ?>" class="skip-export" style="width:100px; text-align:center;">

                  <a class="glyphicon glyphicon-edit icons updateData" data-toggle="modal" data-target="#update"></a>
                  <a class="glyphicon glyphicon-list icons history-item" href="<?php echo $domainUrl.'enquiry/view?id='.$enquiryData['id']?>"></a>
                  <?php if($currentRole =='admin'){?>
                  <a class="glyphicon glyphicon-trash icons remove-item"></a>
                  <?php }?>
                </td>
              </tr>
          <?php }
          } ?>
        </tbody>
      </table>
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
  var apiUrl = "<?php echo $domainUrl . 'enquiry-api/'; ?>";
  $(document).ready(function() {

    $("body").on("click", ".remove-item", function() {
      var id = $(this).parent("td").data('id');
      var c_obj = $(this).parents("tr");
      console.log('deleteid', id);
      swal({
        title: 'Are you sure?',
        text: "You want to delete the data!",
        showCancelButton: true,
        confirmButtonText: 'Delete',
        padding: '2em'
      }).then(function(result) {
        if (result.value) {
          $.ajax({
            dataType: 'json',
            type: 'POST',
            url: url + 'delete',
            data: {
              id: id
            },
            beforeSend: function() {
              $.blockUI({
                message: 'Please Wait',
                fadeIn: 800,
                overlayCSS: {
                  backgroundColor: '#1b2024',
                  opacity: 0.8,
                  zIndex: 1200,
                  cursor: 'wait'
                },
                css: {
                  border: 0,
                  color: '#fff',
                  zIndex: 1201,
                  padding: 0,
                  backgroundColor: 'transparent'
                },
              });
            },
            success: function(data) {
              $.blockUI({
                timeout: 1, //unblock after 2 seconds
              });
              c_obj.remove();
              
              // getPageData();
              swal({
                text: "Student Enquiry Details Deleted Successfully!",
                type: 'success',
                padding: '2em'
              }).then(function(result) {
            if (result.value) {
              location.reload(true);
            }
          })
            },
            complete: function() {},

          });

        }
      })

    });
  });
</script>
<script>
    $(document).ready(function () {
  $("body").on("click", ".updateData", function() {
    var id = $(this).parent("td").data('id');
    $.ajax({
      url: url + 'update',
      data: {
        'id': id
      },
      type: 'POST',
      success: function(data) {
        $('#update').modal('show');
        $('#modalUpdate').empty().append(data);
      }
    });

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
      "lengthMenu": [25, 50, 75, 100],
      "pageLength": 25
    });

    

      // $("#searchdate").click(function() {
      //   var url = $('.datepick').attr('data-url');
      //   var typeId = $('#enquiry-type').val();
      
      //   var getSelectedMonth = $('.datepick').val();
      //   var splittedvalue = getSelectedMonth.split('-');
      //   var startDate = splittedvalue[0];
      //   var splittedDate = startDate.split('-');
      //   var newDate = startDate.split('/').reverse().join('-');
      //   var start = newDate.split(/\s+/).join('');
      //   var splittedvalue1 = start.split('-');
      //   var syear = splittedvalue1[0];
      //   var smonth = splittedvalue1[1];
      //   var selectedMonth = syear + '-' + smonth;
      //   location.href = url + '?typeId=' + typeId + '&selectedMonth=' + selectedMonth;

      // });

  });
</script>


<script>
  $(document).ready(function() {
    $('input[name="daterange"]').daterangepicker({
      opens: 'left'
    }, function(start, end, label) {
      console.log("A new date selection was made: " + start.format('YYYY-MM-DD') + ' to ' + end.format('YYYY-MM-DD'));
      var start = start.format('YYYY-MM-DD');
      var end = end.format('YYYY-MM-DD');
    });
    $("#searchdate").click(function() {
      var url = $('.datepick').attr('data-url');
      var typeId = $('#enquiry-type').val();
      var getstartDate = $('.datepick').val();
      var splittedvalue = getstartDate.split('-');
      var startDate = splittedvalue[0];
      var splittedDate = startDate.split('-');
      var newsDate = startDate.split('/').reverse().join('-');
      var start = newsDate.split(/\s+/).join('');
      var splittedvalue1 = start.split('-');
      var syear = splittedvalue1[0];
      var sdate = splittedvalue1[1];
      var smonth = splittedvalue1[2];
      var startDateNew = syear + '-' + smonth + '-' + sdate;
      var endDate = splittedvalue[1];
      var neweDate = endDate.split('/').reverse().join('-');
      var end = neweDate.split(/\s+/).join('');
      var splittedvalue2 = end.split('-');
      var eyear = splittedvalue2[0];
      var edate = splittedvalue2[1];
      var emonth = splittedvalue2[2];
      var endDateNew = eyear + '-' + emonth + '-' + edate;
      location.href = url + '?typeId=' + typeId + '&startDate=' + startDateNew + '&endDate=' + endDateNew;

    });

  });
</script>
