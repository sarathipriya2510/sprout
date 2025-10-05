<?php

use yii\widgets\ActiveForm;
use yii\helpers\Html;
use yii\web\View;
use yii\helpers\ArrayHelper;
use app\components\Helper;
use yii\bootstrap\Modal;
use kartik\select2\Select2;

$currentDate = date('d-m-Y');
$nextFollowUpDate = date('d-m-Y', strtotime('+7 days'));
?>

<style>
  .btn {
    margin-top: 5px;
  }
</style>
<div class="customer-form form-vertical">
  <form id="addContactModalTitle">
    <div class="row">
      <legend>Student Information</legend>
      <input type="hidden" name="type" value="1">
      <div class="col-md-3">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Enquiry Date <span class="required" style="color:red">*</span></label>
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
    <div class="row">
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Enquiry Type <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <select class="selectpicker show-menu-arrow" id="enquiry_type" name="enquiryType" data-style="form-control" data-live-search="true">
            <option value="">Please select </option>
            <?php

            foreach ($enquiryType as $key3 => $value) {

            ?>
              <option value="<?php echo $key3; ?>"><?php echo $value; ?></option>
            <?php } ?>
          </select>
          <span> &nbsp;</span>
          <h5 class="error-msg4 hide text-danger" id="err4" style="font-size: 11px;"> </h5>
        </div>
      </div>
      <div class="col-md-3">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Date of Birth <span class="required hide" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input id="basicFlatpickr2" name="dob" class="form-control flatpickr flatpickr-input active" type="text" placeholder="Select Date..">
          <span> &nbsp;</span>
          <h5 class="error-msg4 hide text-danger" id="err4" style="font-size: 11px;"> </h5>
        </div>
      </div>
      <div class="col-md-2">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Age <span class="required hide" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input type="text" id="age" name="age" class="form-control" placeholder="" readonly="true">
          <span> &nbsp;</span>

        </div>
      </div>
      <div class="col-md-3">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Transport Need <span class="required hide" style="color:red">*</span></label><br>
          <i class="flaticon-user-11"></i>
          <input type="radio" id="yes" name="transportNeed" value="1" checked>Yes &nbsp;&nbsp;&nbsp;
          <input type="radio" id="no" name="transportNeed" value="0">No
          <span> &nbsp;</span>

        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Contact Number <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input type="number" id="contact_number" name="contactNumber" class="form-control" placeholder="Enter Contact Number">
          <span> &nbsp;</span>
          <h5 class="error-msg5 hide text-danger" id="err5" style="font-size: 11px;"> </h5>
        </div>
      </div>
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <i class="flaticon-user-11"></i>
          <label>Whatsapp Number Is Same As Contact Number1?</label><br>
          <input type="checkbox" id="check_whatsapp_number" name="checkWhatsappNumber">
          <span> &nbsp;</span>
        </div>
      </div>
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Whatsapp Number <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input type="number" id="whatsapp_number" name="whatsappNumber" class="form-control" placeholder="Enter Whatsapp Number">
          <span> &nbsp;</span>
          <h5 class="error-msg6 hide text-danger" id="err6" style="font-size: 11px;"> </h5>
        </div>
      </div>
    </div>
    <div class="row">
      <legend>Family Information</legend>
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Father's Name </label>
          <i class="flaticon-user-11"></i>
          <input type="text" id="father_name" name="fatherName" class="form-control" placeholder="Enter Father Name">
          <span> &nbsp;</span>
          <h5 class="error-msg8 hide text-danger" id="err8" style="font-size: 11px;"> </h5>
        </div>
      </div>
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Father's Mobile Number <span class="required hide" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input type="number" id="father_number" name="fatherNumber" class="form-control" placeholder="Enter Father Mobile Number">
          <span> &nbsp;</span>
          <h5 class="error-msg9 hide text-danger" id="err9" style="font-size: 11px;"> </h5>
        </div>
      </div>
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Father's Email </label>
          <i class="flaticon-user-11"></i>
          <input type="text" id="father_email" name="fatherEmail" class="form-control" placeholder="Enter Father Email">
          <span> &nbsp;</span>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Father's Occupation </label>
          <i class="flaticon-user-11"></i>
          <input type="text" id="father_occupation" name="fatherOccupation" class="form-control" placeholder="Enter Father Occupation">
          <span> &nbsp;</span>
        </div>
      </div>
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Mother's Name </label>
          <i class="flaticon-user-11"></i>
          <input type="text" id="mother_name" name="motherName" class="form-control" placeholder="Enter Mother Name">
          <span> &nbsp;</span>
          <h5 class="error-msg10 hide text-danger" id="err10" style="font-size: 11px;"> </h5>
        </div>
      </div>
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Mother's Mobile Number </label>
          <i class="flaticon-user-11"></i>
          <input type="number" id="mother_number" name="motherNumber" class="form-control" placeholder="Enter Mother Number">
          <span> &nbsp;</span>
          <h5 class="error-msg11 hide text-danger" id="err11" style="font-size: 11px;"> </h5>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Mother's Email </label>
          <i class="flaticon-user-11"></i>
          <input type="text" id="mother_email" name="motherEmail" class="form-control" placeholder="Enter Mother Email">
          <span> &nbsp;</span>
        </div>
      </div>
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Mother's Occupation </label>
          <i class="flaticon-user-11"></i>
          <input type="text" id="mother_occupation" name="motherOccupation" class="form-control" placeholder="Enter Mother Occupation">
          <span> &nbsp;</span>
        </div>
      </div>
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Source (How did you know?)<span class="required" style="color:red"> *</span></label>
          <i class="flaticon-user-11"></i>
          <select class="selectpicker show-menu-arrow" id="source_id" name="sourceId" data-style="form-control" data-live-search="true">
            <option value="">Please select </option>
            <?php

            foreach ($referenceTypeList as $key1 => $reference) {

            ?>
              <option value="<?php echo $key1; ?>"><?php echo $reference; ?></option>
            <?php } ?>
          </select>
          <span> &nbsp;</span>
          <h5 class="error-msg14 hide text-danger" id="err14" style="font-size: 11px;"> </h5>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-md-5">
        <div class="contact-email" style="padding-top: 0px;">
          <label>Address</label> 
          <i class="flaticon-mail-26"></i>
          <textArea id="address" rows="3" name="address" class="form-control" placeholder="Enter Address"></textArea>
          <span class="validation-text"></span>
          <h5 class="error-msg13 hide text-danger" id="err13" style="font-size: 11px;"> </h5>
        </div>
      </div>
      <div class="col-md-3 hide">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Next Follow Up Date <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input id="basicFlatpickr3" value="<?php echo $nextFollowUpDate; ?>" name="followDate" class="form-control flatpickr flatpickr-input active" type="text" placeholder="Select Date..">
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
    </div><br>
    <div class="row">
    <div class="col-md-4">

                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Attended By <span class="required employeelabel" style="color:red">*</span></label>
                    <i class="flaticon-user-11"></i>
                    <select class="selectpicker show-menu-arrow" id="attendedBy" name="attendedBy" data-style="form-control" data-live-search="true">
                      <option value="">Please select </option>
                      <?php

                      foreach ($employeesList as $key4 => $employeeName) {

                      ?>
                        <option value="<?php echo $key4; ?>"><?php echo $employeeName; ?></option>
                      <?php } ?>
                    </select>
                    <span> &nbsp;</span>
                    <h5 class="error-msge3 hide text-danger" id="err18" style="font-size: 11px;"> </h5>
                  </div>
               

        <!-- <div class="contact-name" style="padding-top: 0px;">
          <label>Attended By <span class="required" style="color:red">*</span> </label>
          <i class="flaticon-user-11"></i>
          <input type="text" id="attended_by" name="attendedBy" class="form-control" placeholder="Enter Attended By">
          <h5 class="error-msg18 hide text-danger" id="err18" style="font-size: 11px;"> </h5>
          <span> &nbsp;</span>
        </div> -->
      </div>

      <div class="col-md-6">
        <div class="contact-email" style="padding-top: 0px;">
          <label>Remarks <span class="required" style="color:red">*</span></label>
          <i class="flaticon-mail-26"></i>
          <textArea id="remarks" rows="3" name="remarks" class="form-control" placeholder="Enter Remarks"></textArea>
          <span> &nbsp;</span>
          <h5 class="error-msg17 hide text-danger" id="err17" style="font-size: 11px;"> </h5>
        </div>
      </div>
    </div>

    <div class="modal-footer" style="border-top: 0 none;">
      <input class="btn enquiry-create" type="submit" id="btn-add" style="background-color: #4361ee;color: #fff;font-weight: 600;border: 1px solid #4361ee;padding: 10px 25px;" value="Submit">
      <button class="btn" data-dismiss="modal" style="margin-top:5px;"> <i class="flaticon-delete-1"></i> Discard</button>
    </div>
  </form>
</div>

<script src="<?php echo $domainUrl . 'web/lib/js/jquery.min.js' ?>" type="text/javascript"></script>

<script>
  var url = "<?php echo $domainUrl . 'enquiry/'; ?>";
  var apiUrl = "<?php echo $domainUrl . 'enquiry-api/'; ?>";
  $(document).ready(function() {
    $('#basicFlatpickr1').datepicker({
      format: 'dd-mm-yyyy'
    });
    $('#basicFlatpickr2').datepicker({
      format: 'dd-mm-yyyy'
    });
    $('#basicFlatpickr3').datepicker({
      format: 'dd-mm-yyyy'
    });
    $("#admission_for").selectpicker({
      'noneSelectedText': 'Please select'
    });
    $("#enquiry_type").selectpicker({
      'noneSelectedText': 'Please select'
    });
    $("#source_id").selectpicker({
      'noneSelectedText': 'Please select'
    });
    $("#standard").selectpicker({
      'noneSelectedText': 'Please select'
    });
    $("#status").selectpicker({
      'noneSelectedText': 'Please select'
    });
    $("#attendedBy").selectpicker({
      'noneSelectedText': 'Please select'
    });
    $(document).on('shown.bs.modal', '.modal', function() {
      $('.text-danger').hide();
    });



    $("#check_whatsapp_number").on("click", function() {
      var checkbox = document.getElementById('check_whatsapp_number');
      console.log('checkbox', checkbox.checked);
      if (checkbox.checked == true) {
        var contactNumber = $("#contact_number").val();
        if (contactNumber != '') {
          $("#whatsapp_number").val(contactNumber);
        } else {
          if (contactNumber == '') {
            $('#err7').removeClass("hide");
            $('#err7').html("Mobile number cannot be empty.");
            return false;
          } else {
            $('#err7').addClass("hide");
          }
        }
      } else {
        $("#whatsapp_number").val('');
      }

    });


    var page = 1;
    var current_page = 1;
    var total_page = 0;
    var is_ajax_fire = 0;


    // manageData();


    /* manage data list */
    function manageData() {
      console.log('else');
      $.ajax({
        dataType: 'json',
        // url: url+'api/getData.php',
        url: apiUrl + 'get-enquiry-details',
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
        url: apiUrl + 'get-enquiry-details',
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
        rows = rows + '<td><i class="fa fa-phone" aria-hidden="true"></i>' + value.fatherContactNumber + ', ' + value.motherContactNumber + '<br><span style="color:#0400f5">' +
          '<i class="fa fa-whatsapp" aria-hidden="true"></i>' + value.whatsappNumber + '</td>';
        rows = rows + '<td>' + value.courseName + '</td>';
        rows = rows + '<td><span class="text-danger" style="font-weight:bold;">' + value.status + '</span></td>';
        rows = rows + '<td class="skip-export" style="width:100px; text-align:center;"data-id="' + value.id + '">';
        rows = rows + '<a class="glyphicon glyphicon-edit icons updateData" data-toggle="modal" data-target="#update"></a>';
        rows = rows + '<a class="glyphicon glyphicon-list icons history-item" href="<?php echo $domainUrl . "enquiry/view?id="; ?>' + value.id + '"></a>';
        rows = rows + '<a class="glyphicon glyphicon-trash icons remove-item"></a>';
        rows = rows + '</td>';
        rows = rows + '</tr>';
      });



      $("tbody").html(rows);
    }


    /* Create new Item */
    function validateform() {
      var date = $("#basicFlatpickr1").val();
      var studentName = $("#student_name").val();
      var admissionFor = $("#admission_for").val();
      var enquiryType = $("#enquiry_type").val();
      var dob = $("#basicFlatpickr2").val();
      var age = $("#age").val();
      var remarks = $("#remarks").val();
      var transportNeed = $("input[type='radio'][name='transportNeed']:checked").val();
      var fatherName = $("#father_name").val();
      var contactNumber = $("#contact_number").val();
      var fatherNumber = $("#father_number").val();
      var motherName = $("#mother_name").val();
      var motherNumber = $("#mother_number").val();
      var whatsappNumber = $("#whatsapp_number").val();
      var address = $("#address").val();
      var reference = $("#source_id").val();
      var nextFollowDate = $("#basicFlatpickr3").val();
      var status = $("#status").val();
      var regex = /^[0-9 ]+$/;
      var fatherNumberLength = $('#father_number').val().length;
      var contactNumberLength = $('#contact_number').val().length;
      var motherNumberLength = $('#mother_number').val().length;
      var whatsappNumberLength = $('#whatsapp_number').val().length;
      var isValidContactNumber = regex.test(document.getElementById("contact_number").value);
      var isValidFatherContactNumber = regex.test(document.getElementById("father_number").value);
      var isValidMotherContactNumber = regex.test(document.getElementById("mother_number").value);
      var isValidWhatsappContactNumber = regex.test(document.getElementById("whatsapp_number").value);
      var attendedBy = $("#attendedBy").val();

      $('.text-danger').show();
      if (date == '') {
        $('#err1').removeClass("hide");
        $('#err1').html("Enquiry date cannot be blank.");
        return false;
      } else {
        $('#err1').addClass("hide");
      }

      if (studentName == '') {
        $('#err2').removeClass("hide");
        $('#err2').html("Student name cannot be empty.");
        return false;
      } else {
        $('#err2').addClass("hide");
      }

      if (admissionFor == '') {
        $('#err3').removeClass("hide");
        $('#err3').html("Please select admission For.");
        return false;
      } else {
        $('#err3').addClass("hide");
      }

      if (enquiryType == '') {
        $('#err4').removeClass("hide");
        $('#err4').html("Plaese select enquiry type.");
        return false;
      } else {
        $('#err4').addClass("hide");
      }

      

      if (contactNumber == '') {
        $('#err5').removeClass("hide");
        $('#err5').html("Contact number cannot be empty.");
        return false;
      } else {
        $('#err5').addClass("hide");
      }

      if (!isValidContactNumber) {
        $('#err5').removeClass("hide");
        $('#err5').html("Contact number must be use numbers.");
        return false;
      } else {
        $('#err5').addClass("hide");

      }

      if (contactNumberLength > 10 || contactNumberLength < 10) {
        $('#err5').removeClass("hide");
        $('#err5').html("Contact number must be use 10 numbers.");
        return false;
      } else {
        $('#err5').addClass("hide");
      }

      if (whatsappNumber == '') {
        $('#err6').removeClass("hide");
        $('#err6').html("Whatsapp mobile number cannot be empty.");
        return false;
      } else {
        $('#err6').addClass("hide");
      }

      if (!isValidWhatsappContactNumber) {
        $('#err6').removeClass("hide");
        $('#err6').html("Whatsapp mobile number must be use numbers.");
        return false;
      } else {
        $('#err6').addClass("hide");

      }

      if (whatsappNumberLength > 10 || whatsappNumberLength < 10) {
        $('#err6').removeClass("hide");
        $('#err6').html("Whatsapp mobile number must be use 10 numbers.");
        return false;
      } else {
        $('#err6').addClass("hide");
      }

      //   if (address == '') {
      //   $('#err13').removeClass("hide");
      //   $('#err13').html("Address cannot be empty.");
      //   return false;
      // } else {
      //   $('#err13').addClass("hide");
      // }

      if (reference == '') {
        $('#err14').removeClass("hide");
        $('#err14').html("Please select reference type.");
        return false;
      } else {
        $('#err14').addClass("hide");
      }


      if (nextFollowDate == '') {
        $('#err15').removeClass("hide");
        $('#err15').html("Next followup date cannot be blank.");
        return false;
      } else {
        $('#err15').addClass("hide");
      }

      if (status == '') {
        $('#err16').removeClass("hide");
        $('#err16').html("Please select enquiry status.");
        return false;
      } else {
        $('#err16').addClass("hide");
      }
      if (attendedBy == '') {
        $('#err18').removeClass("hide");
        $('#err18').html("Attended By cannot be empty.");
        return false;
      } else {
        $('#err18').addClass("hide");
      }

      if (remarks == '') {
        $('#err17').removeClass("hide");
        $('#err17').html("Remarks cannot be empty.");
        return false;
      } else {
        $('#err17').addClass("hide");
      }

    }

    $('#basicFlatpickr2').on('change', function() {

      var dob = $(this).val();
      var splittedvalue = dob.split('-');
      console.log('splittedvalue', splittedvalue);
      var newsDate = [splittedvalue[1], splittedvalue[0], splittedvalue[2]].join('/');
      console.log('newsDate', newsDate);
      var birth = new Date(newsDate);
      console.log('birth', birth);
      var check = new Date();

      var milliDay = 1000 * 60 * 60 * 24; // a day in milliseconds;

      var ageInDays = (check - birth) / milliDay;

      var ageInYears = Math.floor(ageInDays / 365);
      $('#age').val(ageInYears);
    });


    $(document).ready(function() {
      $("form#addContactModalTitle").on("submit", function(event) {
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
                url: apiUrl + 'create-enquiry',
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
                  $("#modal").modal('hide');
                  swal({
                    text: "Student Enquiry Details Created Successfully!",
                    type: 'success',
                    padding: '2em'
                  })
                          .then(function(result) {
                    if (result.value) {
                      location.reload(true);
                    }
                  })
                },
                complete: function() {},
              });

            }
          })

        }
      });
    });

    /* Remove Item */


    //     $('#contact_number').on('input', function() {

    //       var mobileNumber = $(this).val();
    //       var existId = 0;
    //       $.ajax({
    //         url: url + 'check-mobile-number',
    //         //data: $('form').serialize(),
    //         data: {
    //           'mobileNumber': mobileNumber,
    //           'id': existId
    //         },
    //         type: 'POST',
    //         success: function(response) {

    //           if (response == 1) {
    //             $('.text-danger').show();
    //             $('.error-msg3').removeClass("hide");
    //             $('.error-msg3').html("Mobile number is already exist");
    //             $(".enquiry-create").prop("disabled", true);
    //             return false;
    //           } else {
    //             $(".enquiry-create").prop("disabled", false);
    //             $('.error-msg3').addClass("hide");
    //           }

    //         },
    //         error: function(error) {
    //           console.log(error);
    //         }
    //       });

    //     });
    //     $('#contact_number2').on('input', function() {

    // var mobileNumber = $(this).val();
    // var existId = 0;
    // $.ajax({
    //   url: url + 'check-mobile-number',
    //   //data: $('form').serialize(),
    //   data: {
    //     'mobileNumber': mobileNumber,
    //     'id': existId
    //   },
    //   type: 'POST',
    //   success: function(response) {

    //     if (response == 1) {
    //       $('.text-danger').show();
    //       $('.error-msg3').removeClass("hide");
    //       $('.error-msg3').html("Mobile number is already exist");
    //       $(".enquiry-create").prop("disabled", true);
    //       return false;
    //     } else {
    //       $(".enquiry-create").prop("disabled", false);
    //       $('.error-msg3').addClass("hide");
    //     }

    //   },
    //   error: function(error) {
    //     console.log(error);
    //   }
    // });

    // });
  });
</script>