<?php

use yii\widgets\ActiveForm;
use yii\helpers\Html;
use yii\web\View;
use yii\helpers\ArrayHelper;
use app\components\Helper;
use yii\bootstrap\Modal;

$currentDate = date('d-m-Y');
?>

<style>
  .btn {
    margin-top: 5px;
  }
</style>
<div class="customer-form form-vertical">
  <form id="addContactModalTitle">
    
      <div class="row hide" id="error-message"></div>
      <input type="hidden" value="<?php echo $_REQUEST['id']; ?>" name="id">
      <div class="row">
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Date <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input id="basicFlatpickr1" value="<?php echo $currentDate ?>" name="enquiryDate" class="form-control flatpickr flatpickr-input active" type="text" placeholder="Select Date..">
          <span> &nbsp;</span>
          <h5 class="error-msg1 hide text-danger" id="err1" style="font-size: 11px;"> </h5>
        </div>
      </div>
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Student Name <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input type="text" id="student_name" name="studentName" class="form-control" placeholder="Enter Student Name">
          <span> &nbsp;</span>
          <h5 class="error-msg2 hide text-danger" id="err2" style="font-size: 11px;"> </h5>
        </div>
      </div>

      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Admission For <span class="required" style="color:red"> *</span></label>
          <i class="flaticon-user-11"></i>
          <select class="selectpicker show-menu-arrow" id="admission_for" name="admissionFor" data-style="form-control" data-live-search="true">
            <option value="">Please select </option>
            <?php

            foreach ($courseNameList as $key1 => $courseName) {

            ?>
              <option value="<?php echo $key1; ?>"><?php echo $courseName; ?></option>
            <?php } ?>
          </select>
          <span> &nbsp;</span>
          <h5 class="error-msg3 hide text-danger" id="err3" style="font-size: 11px;"> </h5>
        </div>
      </div>
    </div>
    <div class="row ">
      <div class="col-md-3">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Date of Birth <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input id="basicFlatpickr2" name="dob" class="form-control flatpickr flatpickr-input active" type="text" placeholder="Select Date..">
          <span> &nbsp;</span>
          <h5 class="error-msg4 hide text-danger" id="err4" style="font-size: 11px;"> </h5>
        </div>
      </div>
      <div class="col-md-2">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Age <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input type="text" id="age" name="age" class="form-control" placeholder="" readonly="true">
          <span> &nbsp;</span>
          <h5 class="error-msg5 hide text-danger" id="err5" style="font-size: 11px;"> </h5>
        </div>
      </div>
      <div class="col-md-3">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Next Follow Up Date <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input id="basicFlatpickr3" name="followDate" class="form-control flatpickr flatpickr-input active" type="text" placeholder="Select Date..">
          <span> &nbsp;</span>
          <h5 class="error-msg15 hide text-danger" id="err15" style="font-size: 11px;"> </h5>
        </div>
      </div>
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Enquiry Status <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <select class="selectpicker show-menu-arrow" id="status" name="status" data-style="form-control" data-live-search="true">
            <option value="">Please select </option>
            <?php

            foreach ($enquiryStatus as $key2 => $status) {

            ?>
              <option value="<?php echo $key2; ?>"><?php echo $status; ?></option>
            <?php } ?>
          </select>
          <span> &nbsp;</span>
          <h5 class="error-msg16 hide text-danger" id="err16" style="font-size: 11px;"> </h5>
        </div>
      </div>
      </div>
      <div class="row ">
      <div class="col-md-6">
        <div class="contact-email" style="padding-top: 0px;">
          <label>Remarks </label>
          <i class="flaticon-mail-26"></i>
          <textArea id="remarks" rows="3" name="remarks" class="form-control" placeholder="Enter Remarks"></textArea>
          <span> &nbsp;</span>
          <h5 class="error-msg17 hide text-danger" id="err17" style="font-size: 11px;"> </h5>
        </div>
      </div>
    </div>
    <div class="modal-footer" style="border-top: 0 none;">
      <input class="btn materialName-create" type="submit" id="btn-add" style="background-color: #4361ee;color: #fff;font-weight: 600;border: 1px solid #4361ee;padding: 10px 25px;" value="Submit">
      <button class="btn" data-dismiss="modal" style="margin-top:5px;"> <i class="flaticon-delete-1"></i> Discard</button>
    </div>
  </form>
</div>



<script>
  var url = "<?php echo $domainUrl . 'enquiry/'; ?>";
  var apiUrl = "<?php echo $domainUrl . 'enquiry-api/'; ?>";
  $(document).ready(function() {


    $('#basicFlatpickr1').datepicker({
      format: 'dd-mm-yyyy'
    });
    $('#basicFlatpickr3').datepicker({
      format: 'dd-mm-yyyy'
    });
    $('#basicFlatpickr2').datepicker({
      format: 'dd-mm-yyyy'
    });
    $("#admission_for").selectpicker({
      'noneSelectedText': 'Please select'
    });
    $("#status").selectpicker({
      'noneSelectedText': 'Please select'
    });

    $(document).on('shown.bs.modal', '.modal', function() {
      $('.text-danger').hide();
    });

    var page = 1;
    var current_page = 1;
    var total_page = 0;
    var is_ajax_fire = 0;



    /* manage data list */
    function manageData() {
      console.log('else');
      $.ajax({
        dataType: 'json',
        // url: url+'api/getData.php',
        url: apiUrl + 'get-sibling-data',
        data: {
          page: page
        }
      }).done(function(data) {
        console.log('data', data);
        total_page = Math.ceil(data.total / 10);
        current_page = page;
        manageRow(data.data);
        is_ajax_fire = 1;


      });


    }


    /* Get Page Data*/
    function getPageData() {
      console.log('if');
      $.ajax({
        dataType: 'json',
        url: apiUrl + 'get-sibling-data',
        data: {
          page: page
        }
      }).done(function(data) {
        manageRow(data.data);
      });
    }


    /* Add new Item table row */
    function manageRow(data) {
      var rows = '';
      var count = '';
      $.each(data, function(key, value) {
        var keyValue = key + 1;
        rows = rows + '<tr>';
        rows = rows + '<td>' + keyValue + '</td>';
        rows = rows + '<td>' + value.enquiryDate + '</td>';
        rows = rows + '<td>' + value.studentName + '</td>';
        rows = rows + '<td>' + value.admissionFor + '</td>';
        rows = rows + '<td>' + value.dob + '</td>';
        rows = rows + '<td>' + value.age + '</td>';
        rows = rows + '<td>' + value.nextFollowupDate + '</td>';
        rows = rows + '<td>' + value.enquiryStatus + '</td>';
        rows = rows + '<td>' + value.description + '</td>';
        rows = rows + '</td>';
        rows = rows + '</tr>';
      });



      $("tbody").html(rows);
    }


    /* Create new Item */
    function validateform() {
      var enquiryDate = $("#basicFlatpickr1").val();
      var dob = $("#basicFlatpickr2").val();
      var nextFollowupDate = $("#basicFlatpickr3").val();
      var studentName = $("#student_name").val();
      var admission_for = $("#admission_for").val();
      var status = $("#status").val();
      $('.text-danger').show();
      if (enquiryDate == '') {
        $('#err1').removeClass("hide");
        $('#err1').html("Date cannot be empty.");
        return false;
      } else {
        $('#err1').addClass("hide");
      }

      if (studentName == '') {
        $('#err2').removeClass("hide");
        $('#err2').html("Student Name Cannot be Empty");
        return false;
      } else {
        $('#err2').addClass("hide");
      }

      if (admission_for == '') {
          $('#err3').removeClass("hide");
          $('#err3').html("Please select Admission For.");
          return false;
        
      } else {
          $('#err3').addClass("hide");
        }

      if (dob == '') {
        $('#err4').removeClass("hide");
        $('#err4').html("Date of Birth cannot be empty.");
        return false;
      } else {
        $('#err4').addClass("hide");
      }
      if (nextFollowupDate == '') {
        $('#err15').removeClass("hide");
        $('#err15').html("Next Followup Date cannot be empty.");
        return false;
      } else {
        $('#err15').addClass("hide");
      }
      if (status == '') {
        $('#err16').removeClass("hide");
        $('#err16').html("Status cannot be empty.");
        return false;
      } else {
        $('#err16').addClass("hide");
      }

    }
    $(document).ready(function() {
      $("form#addContactModalTitle").on("submit", function(event) {
        // alert('gg');
        event.preventDefault();
        var validated = validateform();
        if (validated == false) {
          event.preventDefault();
          return false;
        } else {
          var formValues = $(this).serialize();
          swal({
            title: 'Are you sure?',
            text: "You want to submit the data!",
            showCancelButton: true,
            confirmButtonText: 'Submit',
            padding: '2em'
          }).then(function(result) {
            if (result.value) {
              $.ajax({
                dataType: 'json',
                type: 'POST',
                url: apiUrl + 'create-sibling',
                data: formValues,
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

                  // getPageData();
                  window.location.reload(true);
                  $("#modal").modal('hide');
                  swal({
                    text: "Material Purchase Order Payment Created Successfully!",
                    type: 'success',
                    padding: '2em'
                  })
                },
                complete: function() {},
              });

            }
          })

        }
      });
    });

    $('#basicFlatpickr2').on('change', function() {

var dob = $(this).val();
var splittedvalue = dob.split('-');
  console.log('splittedvalue', splittedvalue);
  var newsDate = [splittedvalue[1],splittedvalue[0],splittedvalue[2]].join('/');
  console.log('newsDate', newsDate);
var birth = new Date(newsDate);
console.log('birth',birth);
var check = new Date();

var milliDay = 1000 * 60 * 60 * 24; // a day in milliseconds;

var ageInDays = (check - birth) / milliDay;

var ageInYears =  Math.floor(ageInDays / 365 );
$('#age').val(ageInYears);
});

  });
</script>