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
  .btn{
    margin-top:5px;
  }
</style>
<div class="customer-form form-vertical">
  <form id="addContactModalTitle">
  <div class="row hide" id="error-message">
                <div class="col-md-12 warning"></div>
              </div>
    <div class="row">
    <input type="hidden" name="academicYear" value="<?php echo $academicYearId;?>">
    <div class="col-md-3">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Date <span class="required" style="color:red">*</span></label>
                    <i class="flaticon-user-11"></i>
                    <input id="admission_date" value="<?php echo $currentDate ?>" name="admissionDate" class="form-control flatpickr flatpickr-input active" type="text" placeholder="Select Date..">
                    <span> &nbsp;</span>
                    <h5 class="error-msg1 hide text-danger" id="err1" style="font-size: 11px;"> </h5>
                  </div>
                </div>
      <div class="col-md-5">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Student Name <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input type="text" id="student_name" name="studentName" class="form-control" placeholder="Enter Student Name">
          <span> &nbsp;</span>
          <h5 class="error-msg2 hide text-danger" id="err2" style="font-size: 11px;"> </h5>
        </div>
      </div>
      <div class="col-md-2">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Gender <span class="required" style="color:red">*</span></label> <br>
                    <i class="flaticon-user-11"></i>
                    <input type="radio" name="gender" id="male" value="1" checked> Male &nbsp;&nbsp;<input type="radio" name="gender" id="female" value="2"> Female
                    <span> &nbsp;</span>
                    <h5 class="error-msg3 hide text-danger" id="err3" style="font-size: 11px;"> </h5>
                  </div>
                </div>
</div>
<div class="row">
<div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Class Name <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <select class="selectpicker show-menu-arrow" id="class_name" name="className" data-style="form-control" data-live-search="true">
            <option value="">Please select </option>
            <?php

            foreach ($classNameList as $key1 => $value1) {

            ?>
              <option value="<?php echo $key1; ?>"><?php echo $value1; ?></option>
            <?php } ?>
          </select>
          <span> &nbsp;</span>
          <h5 class="error-msg4 hide text-danger" id="err4" style="font-size: 11px;"> </h5>
        </div>
      </div>
<div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Program Name <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <select class="selectpicker show-menu-arrow" id="program_name" name="programName" data-style="form-control" data-live-search="true">
            <option value="">Please select </option>
            <?php

            foreach ($programNameList as $key2 => $value2) {

            ?>
              <option value="<?php echo $key2; ?>"><?php echo $value2; ?></option>
            <?php } ?>
          </select>
          <span> &nbsp;</span>
          <h5 class="error-msg5 hide text-danger" id="err5" style="font-size: 11px;"> </h5>
        </div>
      </div>
                <div class="col-md-3">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Date of Birth <span class="required" style="color:red">*</span></label>
                    <i class="flaticon-user-11"></i>
                    <input id="dob" name="dateOfBirth" class="form-control flatpickr flatpickr-input active" type="text" placeholder="Select Date..">
                    <span> &nbsp;</span>
                    <h5 class="error-msg6 hide text-danger" id="err6" style="font-size: 11px;"> </h5>
                  </div>
                </div>
                <div class="col-md-1">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Age <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input type="text" id="age" name="age" class="form-control" readonly="true" placeholder="0">
          <span> &nbsp;</span>
          <h5 class="error-msg7 hide text-danger" id="err7" style="font-size: 11px;"> </h5>
        </div>
      </div>
            </div>
            <div class="row">
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Contact Number <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input type="text" id="contact_number" name="contactNumber" class="form-control" placeholder="Enter Contact Number">
          <span> &nbsp;</span>
          <h5 class="error-msg8 hide text-danger" id="err8" style="font-size: 11px;"> </h5>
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
          <input type="text" id="whatsapp_number" name="whatsappNumber" class="form-control" placeholder="Enter Whatsapp Number">
          <span> &nbsp;</span>
          <h5 class="error-msg9 hide text-danger" id="err9" style="font-size: 11px;"> </h5>
        </div>
      </div>
            </div>
            <div class="row">
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Father's Name <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input type="text" id="father_name" name="fatherName" class="form-control" placeholder="Enter Father Name">
          <span> &nbsp;</span>
          <h5 class="error-msg10 hide text-danger" id="err10" style="font-size: 11px;"> </h5>
        </div>
      </div>
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Mother's Name <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input type="text" id="mother_name" name="motherName" class="form-control" placeholder="Enter Mother Name">
          <span> &nbsp;</span>
          <h5 class="error-msg11 hide text-danger" id="err11" style="font-size: 11px;"> </h5>
        </div>
                      </div>
                      <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Source (How did you know?) <span class="required" style="color:red">*</span></label>
                    <i class="flaticon-user-11"></i>
                    <select class="selectpicker show-menu-arrow" id="reference_type" name="referenceType" data-style="form-control" data-live-search="true">
                      <option value="">Please select </option>
                      <?php

                      foreach ($referenceTypeList as $key2 => $referenceType) {

                      ?>
                        <option value="<?php echo $key2; ?>"><?php echo $referenceType; ?></option>
                      <?php } ?>
                    </select>
                    <span> &nbsp;</span>
                    <h5 class="error-msg12 hide text-danger" id="err12" style="font-size: 11px;"> </h5>
                  </div>
                </div>
            </div>
            <div class="row">
            <div class="col-md-6">
                  <div class="contact-remarks" style="padding-top: 0px;">
                    <label>Address <span class="required" style="color:red">*</span></label>
                    <i class="flaticon-mail-26"></i>
                    <textArea id="address" name="address" class="form-control" placeholder="Enter Address"></textArea>
                    <span> &nbsp;</span>
                    <h5 class="error-msg13 hide text-danger" id="err13" style="font-size: 11px;"> </h5>
                  </div>
                </div>
                      <div class="col-md-6">
                  <div class="contact-remarks" style="padding-top: 0px;">
                    <label>Remarks <span class="required" style="color:red">*</span></label>
                    <i class="flaticon-mail-26"></i>
                    <textArea id="remarks" name="remarks" class="form-control" placeholder="Enter Remarks"></textArea>
                    <span> &nbsp;</span>
                    <h5 class="error-msg14 hide text-danger" id="err14" style="font-size: 11px;"> </h5>
                  </div>
                </div>
</div>
    <div class="modal-footer" style="border-top: 0 none;">
      <input class="btn admission-create" type="submit" id="btn-add" style="background-color: #4361ee;color: #fff;font-weight: 600;border: 1px solid #4361ee;padding: 10px 25px;" value="Submit">
      <button class="btn canceladmission" data-dismiss="modal" style="margin-top:5px;"> <i class="flaticon-delete-1"></i> Discard</button>
    </div>
  </form>
</div>

<script src="<?php echo $domainUrl . 'web/lib/js/jquery.min.js' ?>" type="text/javascript"></script>

<script>
  var url = "<?php echo $domainUrl . 'special-program-students-information/'; ?>";
  var apiUrl = "<?php echo $domainUrl . 'special-program-students-information-api/'; ?>";
  $(document).ready(function() {

    $('#admission_date').datepicker({
      format: 'dd-mm-yyyy'
    });
    $('#dob').datepicker({
      format: 'dd-mm-yyyy'
    });
    $("#reference_type").selectpicker({
      'noneSelectedText': 'Please select'
    });
    $("#class_name").selectpicker({
      'noneSelectedText': 'Please select'
    });
    $("#program_name").selectpicker({
      'noneSelectedText': 'Please select'
    });
    $(document).on('shown.bs.modal', '.modal', function() {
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
        url: apiUrl + 'get-student-details',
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
        url: apiUrl + 'get-student-details',
        data: {
          page: page
        }
      }).done(function(data) {
        manageRow(data.data);
      });
    }


    /* Add new Item table row */
    function manageRow(data) {
      console.log('data',data);
      var rows = '';
      var count = '';
      $.each(data, function(key, value) {
        var keyValue=key+1;
        rows = rows + '<tr>';
        rows = rows + '<td>' + keyValue + '</td>';
        rows = rows + '<td>' + value.studentName + '</td>';
        rows = rows + '<td>' + value.contactNumber + '</td>';
        rows = rows + '<td>' + value.className + '</td>';
        rows = rows + '<td>' + value.programName + '</td>';
        rows = rows + '<td class="skip-export" style="width:100px; text-align:center;"data-id="' + value.id + '">';
        rows = rows + '<a class="glyphicon glyphicon-edit icons updateData" data-toggle="modal" data-target="#update"></a>';
        rows = rows + '<a class="glyphicon glyphicon-list icons view-item" href="<?php echo $domainUrl."special-program-students-information/view?id=";?>'+value.id+'"></a>';
        rows = rows + '<a class="glyphicon glyphicon-trash icons remove-item"></a>';
        rows = rows + '</td>';
        rows = rows + '</tr>';
      });



      $("tbody").html(rows);
    }


    /* Create new Item */
    function validateform() {
      var date = $("#admission_date").val();
      var studentName = $("#student_name").val();
      var gender = $("input[type='radio'][name='gender']:checked").val();
      var dob = $("#dob").val();
      var age = $("#age").val();
      var className = $("#class_name").val();
      var programName = $("#program_name").val();
      var contactNumber = $("#contact_number").val();
      var whatsappNumber = $("#whatsapp_number").val();
      var fatherName = $("#father_name").val();
      var motherName = $("#mother_name").val();
      var referenceType = $("#reference_type").val();
      var address = $("#address").val();
      var remarks = $("#remarks").val();
      var regex = /^[0-9 ]+$/;
      var contactNumberLength=$('#contact_number').val().length;
      var isValidContactNumber = regex.test(document.getElementById("contact_number").value);
      var whatsappNumberLength=$('#whatsapp_number').val().length;
      var isValidWhatsappNumber = regex.test(document.getElementById("whatsapp_number").value);
      $('.text-danger').show();
      if (date == '') {
        $('#err1').removeClass("hide");
        $('#err1').html("Date cannot be empty.");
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
      if (gender == '') {
        $('#err3').removeClass("hide");
        $('#err3').html("Please select gender.");
        return false;
      } else {
        $('#err3').addClass("hide");
      }
      if (className == '') {
        $('#err4').removeClass("hide");
        $('#err4').html("Please select class name.");
        return false;
      } else {
        $('#err4').addClass("hide");
      }
      if (programName == '') {
        $('#err5').removeClass("hide");
        $('#err5').html("Please select program name.");
        return false;
      } else {
        $('#err5').addClass("hide");
      }
      if (dob == '') {
        $('#err6').removeClass("hide");
        $('#err6').html("Please select date of birth.");
        return false;
      } else {
        $('#err6').addClass("hide");
      }
      if (age == '') {
        $('#err7').removeClass("hide");
        $('#err6').html("Age cannot be empty.");
        return false;
      } else {
        $('#err7').addClass("hide");
      }
   
      if (contactNumber == '') {
        $('#err8').removeClass("hide");
        $('#err8').html("Contact number cannot be empty.");
        return false;
      } else {
        $('#err8').addClass("hide");
      }
      if (!isValidContactNumber) {
        $('#err8').removeClass("hide");
        $('#err8').html("Contact number must be use numbers.");
        return false;
      } else {
        $('#err8').addClass("hide");

    }
    
    if (contactNumberLength >10 || contactNumberLength < 10) {
      $('#err8').removeClass("hide");
        $('#err8').html("Contact number must be use 10 numbers.");
        return false;
      } else {
        $('#err8').addClass("hide");
        }
  
        if (whatsappNumber == '') {
        $('#err9').removeClass("hide");
        $('#err9').html("Whatsapp number cannot be empty.");
        return false;
      } else {
        $('#err9').addClass("hide");
      }
      if (!isValidWhatsappNumber) {
        $('#err9').removeClass("hide");
        $('#err9').html("Whatsapp number must be use numbers.");
        return false;
      } else {
        $('#err9').addClass("hide");

    }
    
    if (whatsappNumberLength >10 || whatsappNumberLength < 10) {
      $('#err9').removeClass("hide");
        $('#err9').html("Whatsapp number must be use 10 numbers.");
        return false;
      } else {
        $('#err9').addClass("hide");
        }

      if (fatherName == '') {
        $('#err10').removeClass("hide");
        $('#err10').html("Father name cannot be empty.");
        return false;
      } else {
        $('#err10').addClass("hide");
      }
      if (motherName == '') {
        $('#err11').removeClass("hide");
        $('#err11').html("Mother name cannot be empty.");
        return false;
      } else {
        $('#err11').addClass("hide");
      }
    
      if (referenceType == '') {
        $('#err12').removeClass("hide");
        $('#err12').html("Please select reference type.");
        return false;
      } else {
        $('#err12').addClass("hide");
      }

      if (address == '') {
        $('#err13').removeClass("hide");
        $('#err13').html("Address cannot be empty.");
        return false;
      } else {
        $('#err13').addClass("hide");
      }

      
      if (remarks == '') {
        $('#err14').removeClass("hide");
        $('#err14').html("Remarks cannot be empty.");
        return false;
      } else {
        $('#err14').addClass("hide");
      }

  }

  $('.canceladmission').on("click", function(){
    location.reload(true);
  });
    $(document).on('keypress','#contact_number',function(e){

if($(e.target).prop('value').length>=10){
if(e.keyCode!=32)
{return false} 
}});
$(document).on('keypress','#whatsapp_number',function(e){

if($(e.target).prop('value').length>=10){
if(e.keyCode!=32)
{return false} 
}});
$("#check_whatsapp_number").on("click", function(){
  var checkbox = document.getElementById('check_whatsapp_number');
  console.log('checkbox',checkbox.checked);
  if(checkbox.checked==true){
    var contactNumber = $("#contact_number").val();
    if(contactNumber!=''){
    $("#whatsapp_number").val(contactNumber);
    }else{
      if (contactNumber == '') {
        $('#err8').removeClass("hide");
        $('#err8').html("Mobile number cannot be empty.");
        return false;
      } else {
        $('#err8').addClass("hide");
      }
    }
  }else{
    $("#whatsapp_number").val('');
  }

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
                url: apiUrl + 'create-admission',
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

                  getPageData();
                 
                  $("#modal").modal('hide');
                  swal({
                    text: "Students Admission Details Created Successfully!",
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


    $('#contact_number').on('input', function() {

      var contactNumber = $(this).val();
      var existId = 0;
      $.ajax({
        url: url+'check-mobile-number',
        data: {
          'contactNumber': contactNumber,
          'id': existId
        },
        type: 'POST',
        success: function(response) {

          if (response == 1) {
            $('.text-danger').show();
            $('.error-msg8').removeClass("hide");
            $('.error-msg8').html("Mobile Number is already exist");
            $(".admission-create").addClass("disabled");
            return false;
          } else {
            $(".admission-create").removeClass("disabled");
            $('.error-msg8').addClass("hide");
          }

        },
        error: function(error) {
          console.log(error);
        }
      });
    });

    $('#whatsapp_number').on('input', function() {

var whatsappNumber = $(this).val();
var existId = 0;
$.ajax({
  url: url+'check-whatsapp-number',
  data: {
    'whatsappNumber': whatsappNumber,
    'id': existId
  },
  type: 'POST',
  success: function(response) {

    if (response == 1) {
      $('.text-danger').show();
      $('.error-msg9').removeClass("hide");
      $('.error-msg9').html("Whatsapp Number is already exist");
      $(".admission-create").addClass("disabled");
      return false;
    } else {
      $(".admission-create").removeClass("disabled");
      $('.error-msg9').addClass("hide");
    }

  },
  error: function(error) {
    console.log(error);
  }
});
});

$('#contact_number').on('input', function() {

var contactNumber = $(this).val();
var checkbox = document.getElementById('check_whatsapp_number');
  console.log('checkbox',checkbox.checked);
  if(checkbox.checked==true){
    $('#whatsapp_number').val(contactNumber);
  }else{
    $('#whatsapp_number').val("");
  }
});

    $('#dob').on('change', function() {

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
