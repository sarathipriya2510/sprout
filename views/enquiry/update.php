<?php

use yii\widgets\ActiveForm;
use yii\helpers\Html;
use yii\web\View;
use yii\helpers\ArrayHelper;
use app\components\Helper;
use yii\bootstrap\Modal;
use kartik\select2\Select2;

$currentDate = date('d-m-Y');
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
    <input type="hidden" name="id" value="<?php echo $model['id']; ?>" class="edit-id">
      <div class="col-md-3">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Enquiry Date <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input id="editbasicFlatpickr1" value="<?php echo date('d-m-Y', strtotime($model['enquiry_date'])); ?>" name="enquiryDate" class="form-control flatpickr flatpickr-input active" type="text" placeholder="Select Date..">
          <span> &nbsp;</span>
          <h5 class="error-msg1u hide text-danger" id="err1u" style="font-size: 11px;"> </h5>
        </div>
      </div>
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Student Name <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input type="text" id="editstudent_name" name="studentName" value="<?php echo ucfirst($model['student_name']);?>" class="form-control" placeholder="Enter Student Name">
          <span> &nbsp;</span>
          <h5 class="error-msg2u hide text-danger" id="err2u" style="font-size: 11px;"> </h5>
        </div>
      </div>
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Admission For <span class="required" style="color:red"> *</span></label>
          <i class="flaticon-user-11"></i>
          <?php
$selectedCourseName = \app\components\Helper::getGradeInfo($model['admission_for']);
?>

<select class="selectpicker show-menu-arrow" id="editadmission_for" name="admissionFor" data-style="form-control" data-live-search="true">
  <option value="">Please select</option>
  <?php foreach ($courseNameList as $key => $courseName): ?>
    <option 
      data-tokens="<?= htmlspecialchars($key) ?>" 
      value="<?= htmlspecialchars($key) ?>" 
      <?= ($selectedCourseName == $courseName) ? 'selected' : '' ?>>
      <?= htmlspecialchars($courseName) ?>
    </option>
  <?php endforeach; ?>
</select>

          <span> &nbsp;</span>
          <h5 class="error-msg3u hide text-danger" id="err3u" style="font-size: 11px;"> </h5>
        </div>
      </div>
</div>
<div class="row">
<div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Enquiry Type <span class="required" style="color:red"> *</span></label>
          <i class="flaticon-user-11"></i>
          <select class="selectpicker show-menu-arrow" id="editenquiry_type" name="enquiryType" data-style="form-control" data-live-search="true">
            <option value="">Please select </option>
            <?php
            foreach ($enquiryType as $key2 => $value2) {
              // $selectedEnquiryType = Yii::$app->params['enquiryStatus'];
              $selected = '';
              if ($key2 == $model['enquiry_type']) {
                $selected = "selected";
              }
            ?>
              <option data-tokens="<?php echo $key2; ?>" value="<?php echo $key2; ?>" <?= $selected ?>><?php echo $value2; ?></option>
            <?php } ?>
          </select>
          <span> &nbsp;</span>
          <h5 class="error-msg4u hide text-danger" id="err4u" style="font-size: 11px;"> </h5>
        </div>
      </div>
<div class="col-md-3">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Date of Birth <span class="required hide" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input id="editbasicFlatpickr2" name="dob" value="<?php echo isset($model['date_of_birth']) ? date('d-m-Y', strtotime($model['date_of_birth'])):''; ?>" class="form-control flatpickr flatpickr-input active" type="text" placeholder="Select Date..">
          <span> &nbsp;</span>
        </div>
      </div>
      <div class="col-md-2">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Age <span class="required hide" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input type="text" id="editage" name="age" value="<?php echo $model['age'];?>" class="form-control" placeholder="" readonly="true">
          <span> &nbsp;</span>
        </div>
      </div>
      <div class="col-md-3">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Transport Need <span class="required hide" style="color:red">*</span></label><br>
                    <i class="flaticon-user-11"></i>
                    <input type="radio" id="edit_yes" name="transportNeed" value="1" >Yes &nbsp;&nbsp;&nbsp;
                    <input type="radio" id="edit_no" name="transportNeed" value="0">No
                    <span> &nbsp;</span>
                  </div>
                </div>      
</div>
<div class="row">
<div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Contact Number <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input type="text" id="editcontact_number" name="contactNumber" value="<?php echo $model['contact_number'];?>" class="form-control" placeholder="Enter Whatsapp Number">
          <span> &nbsp;</span>
          <h5 class="error-msg5u hide text-danger" id="err5u" style="font-size: 11px;"> </h5>
        </div>
      </div>
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <i class="flaticon-user-11"></i>
          <label>Whatsapp Number Is Same As Contact Number?</label><br>
          <input type="checkbox" id="check_whatsapp_number" name="checkWhatsappNumber">
          <span> &nbsp;</span>
        </div>
      </div>
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Whatsapp Number <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input type="text" id="editwhatsapp_number" name="whatsappNumber" value="<?php echo $model['whatsapp_number'];?>" class="form-control" placeholder="Enter Whatsapp Number">
          <span> &nbsp;</span>
          <h5 class="error-msg6u hide text-danger" id="err6u" style="font-size: 11px;"> </h5>
        </div>
      </div>
</div>
<div class="row">
<legend>Family Information</legend>
<div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Father's Name <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input type="text" id="editfather_name" name="fatherName" value="<?php echo $model['father_name'];?>" class="form-control" placeholder="Enter Father Name">
          <span> &nbsp;</span>
          <h5 class="error-msg8u hide text-danger" id="err8u" style="font-size: 11px;"> </h5>
        </div>
      </div>
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Father's Mobile Number <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input type="text" id="editfather_number" name="fatherNumber" value="<?php echo $model['father_contact_number'];?>" class="form-control" placeholder="Enter Father Mobile Number">
          <span> &nbsp;</span>
          <h5 class="error-msg9u hide text-danger" id="err9u" style="font-size: 11px;"> </h5>
        </div>
      </div>
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Father's Email </label>
          <i class="flaticon-user-11"></i>
          <input type="text" id="editfather_email" name="fatherEmail" value="<?php echo $model['father_email'];?>" class="form-control" placeholder="Enter Father Email">
          <span> &nbsp;</span>
        </div>
      </div>
            </div>
            <div class="row">
            <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Father's Occupation </label>
          <i class="flaticon-user-11"></i>
          <input type="text" id="editfather_occupation" name="fatherOccupation" value="<?php echo $model['father_occupation'];?>" class="form-control" placeholder="Enter Father Occupation">
          <span> &nbsp;</span>
        </div>
      </div>
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Mother's Name <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input type="text" id="editmother_name" name="motherName" value="<?php echo $model['mother_name'];?>" class="form-control" placeholder="Enter Mother Name">
          <span> &nbsp;</span>
          <h5 class="error-msg10u hide text-danger" id="err10u" style="font-size: 11px;"> </h5>
        </div>
      </div>
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Mother's Mobile Number <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input type="text" id="editmother_number" name="motherNumber" value="<?php echo $model['mother_contact_number'];?>" class="form-control" placeholder="Enter Mother Number">
          <span> &nbsp;</span>
          <h5 class="error-msg11u hide text-danger" id="err11u" style="font-size: 11px;"> </h5>
        </div>
      </div>
    </div>
    <div class="row">
    <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Mother's Email </label>
          <i class="flaticon-user-11"></i>
          <input type="text" id="editmother_email" name="motherEmail" value="<?php echo $model['mother_email'];?>" class="form-control" placeholder="Enter Mother Email">
          <span> &nbsp;</span>
        </div>
      </div>
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Mother's Occupation </label>
          <i class="flaticon-user-11"></i>
          <input type="text" id="editmother_occupation" name="motherOccupation" value="<?php echo $model['mother_occupation'];?>" class="form-control" placeholder="Enter Mother Occupation">
          <span> &nbsp;</span>
        </div>
      </div>
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Source (How did you know?)<span class="required" style="color:red"> *</span></label>
          <i class="flaticon-user-11"></i>
          <select class="selectpicker show-menu-arrow" id="editsource_id" name="sourceId" data-style="form-control" data-live-search="true">
            <option value="">Please select </option>
            <?php
            foreach ($referenceTypeList as $key1 => $referenceType) {
              $selectedReferenceType = \app\components\Helper::getReferenceTypeInfo($model['reference_type']);
              $selected = '';
              if ($selectedReferenceType == $referenceType) {
                $selected = "selected";
              }
            ?>
              <option data-tokens="<?php echo $key1; ?>" value="<?php echo $key1; ?>" <?= $selected ?>><?php echo $referenceType; ?></option>
            <?php } ?>
          </select>
          <span> &nbsp;</span>
          <h5 class="error-msg14u hide text-danger" id="err14u" style="font-size: 11px;"> </h5>
        </div>
      </div>
    </div>
    <div class="row">
    <div class="col-md-4">
        <div class="contact-email" style="padding-top: 0px;">
          <label>Address <span class="required" style="color:red">*</span></label>
          <i class="flaticon-mail-26"></i>
          <textArea id="editaddress" rows="3" name="address" class="form-control" placeholder="Enter Address"><?php echo $model['address'];?></textArea>
          <span class="validation-text"></span>
          <h5 class="error-msg13u hide text-danger" id="err13u" style="font-size: 11px;"> </h5>
        </div>
      </div>
     
      <div class="col-md-4 fulltimediv">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Attended By <span class="required" style="color:red"> *</span></label>
          <i class="flaticon-user-11"></i>
          <select class="selectpicker show-menu-arrow" id="editattendedBy" name="attendedBy" data-style="form-control" data-live-search="true">
                      <option value="">Please select </option>
            
   <?php  if(!empty($model->attended_by)){
                    
                        foreach ($employeeslist as $key1 => $fulltimemployee) {
                        
                          $selectedFullTime = \app\components\Helper::getEmployeeName($model['attended_by']);
                          $selected = '';
                          if ($selectedFullTime == $fulltimemployee) {
                            $selected = "selected";
                          }
                     ?>
                <option data-tokens="<?php echo $key1; ?>" value="<?php echo $key1; ?>" <?= $selected ?>><?php echo $fulltimemployee; ?></option>
              <?php }}?>
                

                    </select>
          <span> &nbsp;</span>
          <h5 class="error-msg16a hide text-danger" id="err18" style="font-size: 11px;"> </h5>
        </div>
      </div> 
      <div class="col-md-4">
        <div class="contact-email" style="padding-top: 0px;">
          <label>Remarks <span class="required" style="color:red">*</span></label>
          <i class="flaticon-mail-26"></i>
          <textArea id="editremarks" rows="3" name="remarks" class="form-control" placeholder="Enter Remarks"><?php echo $model['remarks'];?></textArea>
          <span> &nbsp;</span>
          <h5 class="error-msg17u hide text-danger" id="err17u" style="font-size: 11px;"> </h5>
        </div>
      </div>
    </div>
    <div class="row">
   
   
   
    </div>
    <div class="modal-footer" style="border-top: 0 none;">
        <input class="btn enquiry-update" type="submit" id="btn-edit" style="background-color: #009688;color: #fff;font-weight: 600;border: 1px solid #009688;padding: 10px 25px;" value="Update">
        <button class="btn" data-dismiss="modal" style="margin-top:5px;"> <i class="flaticon-delete-1"></i> Discard</button>
      </div>
    </form>
  </div>
</div>

<script src="<?php echo $domainUrl . 'web/lib/js/jquery.min.js' ?>" type="text/javascript"></script>

<script>
  var url = "<?php echo $domainUrl . 'enquiry/'; ?>";
  var apiUrl = "<?php echo $domainUrl . 'enquiry-api/'; ?>";
  $(document).ready(function() {

    var transportNeed = <?=$model->transport_need?>;
    console.log('tramsportneed',transportNeed);
if(transportNeed==1){
    $("#edit_yes").attr("checked","checked");
}else{
  $("#edit_no").attr("checked","checked");
}
    $('#editbasicFlatpickr1').datepicker({
      format: 'dd-mm-yyyy'
    });
    $('#editbasicFlatpickr2').datepicker({
      format: 'dd-mm-yyyy'
    });
    $('#editbasicFlatpickr3').datepicker({
      format: 'dd-mm-yyyy'
    });
    $("#editsource_id").selectpicker({
      'noneSelectedText': 'Please select'
    });
    $("#editenquiry_type").selectpicker({
      'noneSelectedText': 'Please select'
    });
    $("#editadmission_for").selectpicker({
      'noneSelectedText': 'Please select'
    });
    $("#editstatus").selectpicker({
      'noneSelectedText': 'Please select'
    });

    $("#editattendedBy").selectpicker({
      'noneSelectedText': 'Please select'
    });
    $(document).on('shown.bs.modal', '#update', function() {
      $('.text-danger').hide();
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
    $("#check_whatsapp_number").on("click", function() {
      var checkbox = document.getElementById('check_whatsapp_number');
      console.log('checkbox', checkbox.checked);
      if (checkbox.checked == true) {
        var contactNumber = $("#contact_number").val();
        if (contactNumber != '') {
          $("#whatsapp_number").val(contactNumber);
        } else {
          if (contactNumber == '') {
            $('#err5u').removeClass("hide");
            $('#err5u').html("Mobile number cannot be empty.");
            return false;
          } else {
            $('#err5u').addClass("hide");
          }
        }
      } else {
        $("#whatsapp_number").val('');
      }

    });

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
        var keyValue=key+1;
        rows = rows + '<tr>';
        rows = rows + '<td>' + keyValue + '</td>';
        rows = rows + '<td>' + value.studentName + '</td>';
        rows = rows + '<td>' + value.contactNumber + '</td>';
        rows = rows + '<td>' + value.secondContactNumber + '</td>';
        rows = rows + '<td>' + value.courseName + '</td>';
        rows = rows + '<td>' + value.nextFollowupDate + '</td>';
        rows = rows + '<td>' + value.status + '</td>';
        rows = rows + '<td class="skip-export" style="width:100px; text-align:center;"data-id="' + value.id + '">';
        rows = rows + '<a class="glyphicon glyphicon-edit icons updateData" data-toggle="modal" data-target="#update"></a>';
        rows = rows + '<a class="glyphicon glyphicon-trash icons remove-item"></a>';
        rows = rows + '</td>';
        rows = rows + '</tr>';
      });
      $("tbody").html(rows);
    }


    /* Create new Item */
    function validateform() {
      var date = $("#editbasicFlatpickr1").val();
      var studentName = $("#editstudent_name").val();
      var admissionFor = $("#editadmission_for").val();
      var enquiryType = $("#editenquiry_type").val();
      var dob = $("#editbasicFlatpickr2").val();
      var age = $("#editage").val();
      var remarks = $("#editremarks").val();
      var transportNeed = $("#editTransportNeed").val();
      var fatherName = $("#editfather_name").val();
      var fatherNumber = $("#editfather_number").val();
      var motherName = $("#editmother_name").val();
      var motherNumber = $("#editmother_number").val();
      var contactNumber = $("#editcontact_number").val();
      var whatsappNumber = $("#editwhatsapp_number").val();
      var address = $("#editaddress").val();
      var reference = $("#editsource_id").val();
      var nextFollowDate = $("#editbasicFlatpickr3").val();
      var status = $("#editstatus").val();
      var regex = /^[0-9 ]+$/;
      var contactNumberLength=$('#editcontact_number').val().length;
      var fatherNumberLength=$('#editfather_number').val().length;
      var motherNumberLength=$('#editmother_number').val().length;
      var whatsappNumberLength=$('#editwhatsapp_number').val().length;
      var isValidContactNumber = regex.test(document.getElementById("editcontact_number").value);
      var isValidFatherContactNumber = regex.test(document.getElementById("editfather_number").value);
      var isValidMotherContactNumber = regex.test(document.getElementById("editmother_number").value);
      var isValidWhatsappContactNumber = regex.test(document.getElementById("editwhatsapp_number").value);
      var attendedBy = $("#editattendedBy").val();
      $('.text-danger').show();
      if (date == '') {
        $('#err1u').removeClass("hide");
        $('#err1u').html("Enquiry date cannot be blank.");
        return false;
      } else {
        $('#err1u').addClass("hide");
      }

      if (studentName == '') {
        $('#err2u').removeClass("hide");
        $('#err2u').html("Student name cannot be empty.");
        return false;
      } else {
        $('#err2u').addClass("hide");
      }

    if (admissionFor == '') {
        $('#err3u').removeClass("hide");
        $('#err3u').html("Please select course.");
        return false;
      } else {
        $('#err3u').addClass("hide");
      }

          if (enquiryType == '') {
        $('#err4u').removeClass("hide");
        $('#err4u').html("Plaese select enquiry type.");
        return false;
      } else {
        $('#err4u').addClass("hide");
      }

      // if (dob == '') {
      //   $('#err4u').removeClass("hide");
      //   $('#err4u').html("Plaese select date of birth.");
      //   return false;
      // } else {
      //   $('#err4u').addClass("hide");
      // }

    //   // if (age == '') {
    //   //   $('#err5u').removeClass("hide");
    //   //   $('#err5u').html("Age cannot be empty.");
    //   //   return false;
    //   // } else {
    //   //   $('#err5u').addClass("hide");
    //   // } 

    //   // if (transportNeed == '') {
    //   //   $('#err6u').removeClass("hide");
    //   //   $('#err6u').html("School name cannot be empty.");
    //   //   return false;
    //   // } else {
    //   //   $('#err6u').addClass("hide");
    //   // }

    //   if (fatherName == '') {
    //     $('#err8u').removeClass("hide");
    //     $('#err8u').html("Father name cannot be empty.");
    //     return false;
    //   } else {
    //     $('#err8u').addClass("hide");
    //   }

    //   if (fatherNumber == '') {
    //     $('#err9u').removeClass("hide");
    //     $('#err9u').html("Father mobile number cannot be empty.");
    //     return false;
    //   } else {
    //     $('#err9u').addClass("hide");
    //   }

    //   if (!isValidFatherContactNumber) {
    //     $('#err9u').removeClass("hide");
    //     $('#err9u').html("Father mobile number must be use numbers.");
    //     return false;
    //   } else {
    //     $('#err9u').addClass("hide");

    // }
    
    // if (fatherNumberLength >10 || fatherNumberLength < 10) {
    //   $('#err9u').removeClass("hide");
    //     $('#err9u').html("Father mobile number must be use 10 numbers.");
    //     return false;
    //   } else {
    //     $('#err9u').addClass("hide");
    //     }

    //     if (motherName == '') {
    //     $('#err10u').removeClass("hide");
    //     $('#err10u').html("Mother name cannot be empty.");
    //     return false;
    //   } else {
    //     $('#err10u').addClass("hide");
    //   } 
    // //     if (motherNumber == '') {
    // //     $('#err11u').removeClass("hide");
    // //     $('#err11u').html("Mother mobile number cannot be empty.");
    // //     return false;
    // //   } else {
    // //     $('#err11u').addClass("hide");
    // //   }

    // //   if (!isValidMotherContactNumber) {
    // //     $('#err11u').removeClass("hide");
    // //     $('#err11u').html("Mother mobile number must be use numbers.");
    // //     return false;
    // //   } else {
    // //     $('#err11u').addClass("hide");

    // // }
    
    // // if (motherNumberLength >10 || motherNumberLength < 10) {
    // //   $('#err11u').removeClass("hide");
    // //     $('#err11u').html("Mother mobile number must be use 10 numbers.");
    // //     return false;
    // //   } else {
    // //     $('#err11u').addClass("hide");
    // //     }

        if (contactNumber == '') {
        $('#err5u').removeClass("hide");
        $('#err5u').html("Contact number cannot be empty.");
        return false;
      } else {
        $('#err5u').addClass("hide");
      }

      if (!isValidContactNumber) {
        $('#err5u').removeClass("hide");
        $('#err5u').html("Contact number must be use numbers.");
        return false;
      } else {
        $('#err5u').addClass("hide");

    }
    
    if (contactNumberLength >10 || contactNumberLength < 10) {
      $('#err5u').removeClass("hide");
        $('#err5u').html("Contact number must be use 10 numbers.");
        return false;
      } else {
        $('#err5u').addClass("hide");
        }

        if (whatsappNumber == '') {
        $('#err6u').removeClass("hide");
        $('#err6u').html("Whatsapp mobile number cannot be empty.");
        return false;
      } else {
        $('#err6u').addClass("hide");
      }

      if (!isValidWhatsappContactNumber) {
        $('#err6u').removeClass("hide");
        $('#err6u').html("Whatsapp mobile number must be use numbers.");
        return false;
      } else {
        $('#err6u').addClass("hide");

    }
    
    if (whatsappNumberLength >10 || whatsappNumberLength < 10) {
      $('#err6u').removeClass("hide");
        $('#err6u').html("Whatsapp mobile number must be use 10 numbers.");
        return false;
      } else {
        $('#err6u').addClass("hide");
        }

        if (reference == '') {
        $('#err14u').removeClass("hide");
        $('#err14u').html("Please select reference type.");
        return false;
      } else {
        $('#err14u').addClass("hide");
      }


    //   //   if (address == '') {
    //   //   $('#err13u').removeClass("hide");
    //   //   $('#err13u').html("Address cannot be empty.");
    //   //   return false;
    //   // } else {
    //   //   $('#err13u').addClass("hide");
    //   // }

      if (nextFollowDate == '') {
        $('#err15u').removeClass("hide");
        $('#err15u').html("Next followup date cannot be blank.");
        return false;
      } else {
        $('#err15u').addClass("hide");
      }

      if (status == '') {
        $('#err16u').removeClass("hide");
        $('#err16u').html("Please select enquiry status.");
        return false;
      } else {
        $('#err16u').addClass("hide");
      }
      if (attendedBy == '') {
        $('#err18').removeClass("hide");
        $('#err18').html("Attended By cannot be empty.");
        return false;
      } else {
        $('#err18').addClass("hide");
      }
      // if (remarks == '') {
      //   $('#err17u').removeClass("hide");
      //   $('#err17u').html("Remarks cannot be empty.");
      //   return false;
      // } else {
      //   $('#err17u').addClass("hide");
      // }

    }

    $('#editbasicFlatpickr2').on('change', function() {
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
$('#editage').val(ageInYears);
});


    $(document).ready(function() {
      $("form#addContactModalTitle").on("submit", function(event) {
        //   alert('fff');
        event.preventDefault();
        var validated = validateform();
        if (validated == false) {
          event.preventDefault();
          return false;
        } else {
          var formValues = $(this).serialize();
          swal({
            title: 'Are you sure?',
            text: "You want to update the data!",
            showCancelButton: true,
            confirmButtonText: 'Update',
            padding: '2em'
          }).then(function(result) {
            if (result.value) {
              $.ajax({
                dataType: 'json',
                type: 'POST',
                url: apiUrl + 'update-enquiry',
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
                  $("#update").modal('hide');
                  swal({
                    text: "Student Enquiry Details Updated Successfully!",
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

        }
      });
    });

    /* Remove Item */

    // $('#editcontact_number').on('input', function() {
    //   var mobileNumber = $(this).val();
    //   var existId = $(".edit-id").val();
    //   $.ajax({
    //     url: url + 'check-mobile-number',
    //     //data: $('form').serialize(),
    //     data: {
    //       'mobileNumber': mobileNumber,
    //       'id': existId
    //     },
    //     type: 'POST',
    //     success: function(response) {

    //       if (response == 1) {
    //         $('.text-danger').show();
    //         $('.error-msg3').removeClass("hide");
    //         $('.error-msg3').html("Mobile number already exist");
    //         $(".enquiry-update").prop("disabled", true);
    //         return false;
    //       } else {
    //         $(".enquiry-update").prop("disabled", false);
    //         $('.error-msg3').addClass("hide");
    //       }

    //     },
    //     error: function(error) {
    //       console.log(error);
    //     }
    //   });

    // });

    // $('#editcontact_number2').on('input', function() {
    //   var mobileNumber = $(this).val();
    //   var existId = $(".edit-id").val();
    //   $.ajax({
    //     url: url + 'check-mobile-number',
    //     //data: $('form').serialize(),
    //     data: {
    //       'mobileNumber': mobileNumber,
    //       'id': existId
    //     },
    //     type: 'POST',
    //     success: function(response) {

    //       if (response == 1) {
    //         $('.text-danger').show();
    //         $('.error-msg3').removeClass("hide");
    //         $('.error-msg3').html("Mobile number already exist");
    //         $(".enquiry-update").prop("disabled", true);
    //         return false;
    //       } else {
    //         $(".enquiry-update").prop("disabled", false);
    //         $('.error-msg3').addClass("hide");
    //       }

    //     },
    //     error: function(error) {
    //       console.log(error);
    //     }
    //   });

    // });

  });
</script>