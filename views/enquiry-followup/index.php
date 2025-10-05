<?php

use kartik\grid\GridView;
use yii\helpers\Html;
use yii\web\View;
use yii\helpers\Url;
use yii\bootstrap\Modal;
use app\models\EnquiryFollowupHistory;

$this->params['breadcrumbs'][] = 'Enquiry Followup ';

$currentDate = date('Y-m-d');
?>
<style>
  .widget-infos {
        background-color: #042d4d;
        font-weight: bold;
        text-align: center;
    }
    
</style>
<link href="<?php echo $domainUrl . 'web/lib/css/apps/contacts.css'; ?>" rel="stylesheet" type="text/css" />
<link href="<?php echo $domainUrl . 'web/lib/css/main.css'; ?>" rel="stylesheet" type="text/css" />
<div class="row">
  <div class="col-md-6 text-left add-label" style="font-size: 30px">
    <i class="fa fa-address-card aria-hidden="true"></i>  Followup 
  </div>
  
</div>
<div class="row">
<div class="widget search-container">

<div class="col-md-2"><label class="form control" style="color:red">Student Name</label>
                <input type="text" id="student_name" name="studentName" value="<?php echo $studentName; ?> " class="form-control" placeholder="Student Name">
            </div>
            <div class="col-md-1" style="padding-top:35px">

                <?= Html::submitButton('Search', ['class' => 'btn btn-danger btnformat searchbutton', 'id' => 'searchdate']) ?>

            </div>
            <div class="col-md-2 hide">
                <div class="widget widget-infos widget-padding-sm"> Total Followup Count
                    <div>
                        <?php //echo $totalFollowupCount; ?>
                    </div>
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
            <th>Student Name</th>
            <th>Admission For</th>                         
            <th>Enquiry Status</th>                              
            <th>Next Follow Up</th>                                                
            <th class="no-content">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php
          usort($enquiryFollowupInfo, function ($a, $b) {
            // Convert the nextFollowUpDate to a timestamp for comparison
            $dateA = DateTime::createFromFormat('d-m-Y', preg_replace('/\sOverdue.*$/', '', $a['nextFollowUpDate']));
            $dateB = DateTime::createFromFormat('d-m-Y', preg_replace('/\sOverdue.*$/', '', $b['nextFollowUpDate']));
            
            // Compare the dates (future dates first)
            return $dateB <=> $dateA;
        });
          $finalEnquiryFollowup = $enquiryFollowupInfo;

          // pr($finalEnquiryFollowup);
          foreach ($finalEnquiryFollowup as $key => $enquiryData) {  
            // pr($enquiryData);
            // if($enquiryData['enquiryStatusId']!=4 && $enquiryData['enquiryStatusId']!=5){
              $contactNumber=isset($enquiryData['contactNumber']) ? $enquiryData['contactNumber'] :'';
              $whatsappNumber=isset($enquiryData['whatsappNumber']) ? $enquiryData['whatsappNumber'] :'';
     ?>
     <tr>
  <td><?php echo isset($enquiryData['studentName']) ? $enquiryData['studentName'] : '';?><br>
  <?php echo '<i class="fa fa-phone" aria-hidden="true"></i> '.$contactNumber.'<br><span style="color:#0400f5">'.'<i class="fa fa-whatsapp" aria-hidden="true"></i> '.$whatsappNumber.'</span>'?></td>
  <td><?php echo isset($enquiryData['admissionFor']) ? $enquiryData['admissionFor'] : '';?></td>
                <td><?php echo isset($enquiryData['enquiryStatus']) ? $enquiryData['enquiryStatus'] : '';?></td>
                <td>
    <?php
    
    // Ensure `nextFollowUpDate` is set and not empty
    if (isset($enquiryData['nextFollowUpDate']) && $enquiryData['nextFollowUpDate'] !== '') {
      // Parse the date from `nextFollowUpDate`
      $nextFollowUpDate = strtotime(date('Y-m-d', strtotime($enquiryData['nextFollowUpDate'])));
      
      // Get today's date, tomorrow's date, and the day after tomorrow
      $currentDate = strtotime(date('Y-m-d')); // Start of today
      $tomorrowDate = strtotime('+1 day', $currentDate); // Start of tomorrow
      $dayAfterTomorrow = strtotime('+2 days', $currentDate); // Start of the day after tomorrow
  
      // Compare dates and apply red highlight if applicable
      if ($nextFollowUpDate === $currentDate) {
          echo "<span style='color: red; font-weight: bold;'>Today is the follow-up date<br> " . date('d-m-Y', $nextFollowUpDate) . "</span>";
      } elseif ($nextFollowUpDate === $tomorrowDate) {
          echo "<span style='color: red; font-weight: bold;'>Tomorrow is the follow-up date<br> " . date('d-m-Y', $nextFollowUpDate) . "</span>";
      } elseif ($nextFollowUpDate === $dayAfterTomorrow) {
          echo "<span style='color: red; font-weight: bold;'>Day After Tomorrow is the follow-up date<br> " . date('d-m-Y', $nextFollowUpDate) . "</span>";
      } else {
          // Normal display for other dates
          echo  $enquiryData['nextFollowUpDate'];
      }
  } else {
      // Handle case where `nextFollowUpDate` is not set or empty
      echo '<span style="color: gray;">Not Set</span>';
  }
  
    ?>
</td>

                <?php if(!empty($enquiryData['id'])){?>
                <td data-id="<?php echo $enquiryData['id']; ?>" class="skip-export" style="width:100px; text-align:center;">
                  <a class="fa fa-history icons view-item" style="font-weight:bold;" href="<?php echo $domainUrl.'enquiry-followup/history?id='.$enquiryData['id']?>"></a>
                </td>
                <?php }else{ ?>
                <td data-id="<?php echo $enquiryData['siblingId']; ?>" class="skip-export" style="width:100px; text-align:center;">
                  <a class="fa fa-history icons view-item" style="font-weight:bold;" href="<?php echo $domainUrl.'enquiry-followup/history?sid='.$enquiryData['siblingId']?>"></a>
                </td>
                <?php } ?>
          </tr>
     <?php 
   
     } ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script src="<?php echo $domainUrl . 'web/lib/js/jquery.min.js' ?>" type="text/javascript"></script>
<script>
  var url = "<?php echo $domainUrl . 'enquiry-followup/'; ?>";
  var apiUrl = "<?php echo $domainUrl . 'enquiry-followup-api/'; ?>";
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
  $(document).ready(function() {


    $("#searchdate").click(function() {
      var studentName = $('#student_name').val().trim();
      location.href = url + 'index?studentName=' + studentName;

    });
    // var table = $('#zero-config').DataTable({
    //   "dom": "<'dt--top-section'<'row'<'col-12 col-sm-6 d-flex justify-content-sm-start justify-content-center'l><'col-12 col-sm-6 d-flex justify-content-sm-end justify-content-center mt-sm-0 mt-3'f>>>" +
    //     "<'table-responsive'tr>" +
    //     "<'dt--bottom-section d-sm-flex justify-content-sm-between text-center'<'dt--pages-count  mb-sm-0 mb-3'i><'dt--pagination'p>>",
    //   "oLanguage": {
    //     // "oPaginate": { "sPrevious": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-left"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>', "sNext": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-right"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>' },
    //     "sInfo": "Showing page _PAGE_ of _PAGES_",
    //     "sSearch": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>',
    //     "sSearchPlaceholder": "Search...",
    //     "sLengthMenu": "Results :  _MENU_",
    //   },
    //   "stripeClasses": [],
    //   "lengthMenu": [25, 50, 75, 100],
    //   "pageLength": 25
    // });
  });
</script>