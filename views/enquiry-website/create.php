<!DOCTYPE html>
<html lang="en" >
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
  <title><?php //echo $companyInfo['company_name']; 
          ?></title>
  <link rel="icon" type="image/x-icon" href="assets/img/favicon.ico" />
  <link href="<?php echo $domainUrl . 'web/lib/css/loader.css' ?>" rel="stylesheet" type="text/css" />
  <!-- BEGIN GLOBAL MANDATORY STYLES -->
  <link href="https://fonts.googleapis.com/css?family=Quicksand:400,500,600,700&display=swap" rel="stylesheet">



  <link href="<?php echo $domainUrl . 'web/lib/bootstrap/css/bootstrap.min.css' ?>" rel="stylesheet" type="text/css" />
  <link href=" <?php echo $domainUrl . 'web/lib/css/plugins.css' ?>" rel="stylesheet" type="text/css" />
  <link href=" <?php echo $domainUrl . 'web/lib/css/authentication/form-2.css' ?>" rel="stylesheet" type="text/css" />
  <!-- END GLOBAL MANDATORY STYLES -->
  <link rel="stylesheet" type="text/css" href="<?php echo $domainUrl . 'web/lib/css/forms/theme-checkbox-radio.css' ?>">
  <link rel="stylesheet" type="text/css" href="<?php echo $domainUrl . 'web/lib/css/forms/switches.css' ?>">

  <style>
   
    .form-form-wrap {
      max-width: 1100px !important;
    }

    .btn {
      margin-top: 5px;
    }
  </style>
</head>
<div class="form-container outer" style="background-size:cover;background-image:url(<?php echo $domainUrl . 'web/lib/img/bgimage1.jpg' ?>)"  >
  <div class="form-form" >
    <div class="form-form-wrap" >
      <div class="form-container">
        <div class="form-content">
          <img alt="logo" src="<?php echo $domainUrl . 'web/lib/img/schoollogo1.jpg' ?>">
          <h1 style="font-weight:600;color:blue" class="">Enquiry </h1>
          <h3 style="font-weight:600;color:#FF1493" align="left">STUDENT INFORMATION </h3>
          <div class="customer-form form-vertical">
            <form id="addContactModalTitle">
              <div class="row">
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

                      foreach ($gradeList as $key1 => $courseName) {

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
                    <label>Transport Need <span class="required" style="color:red">*</span></label><br>
                    <i class="flaticon-user-11"></i>
                    <input type="radio" id="yes" name="transportNeed" value="1" checked>Yes &nbsp;&nbsp;&nbsp;
                    <input type="radio" id="no" name="transportNeed" value="0">No
                    <span> &nbsp;</span>
                    <h5 class="error-msg6 hide text-danger" id="err6" style="font-size: 11px;"> </h5>
                  </div>
                </div>
              </div>

              <h3 style="font-weight:600;color:#FF1493" align="left">FAMILY INFORMATION </h3>
              <div class="row">
                <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Father's Name <span class="required" style="color:red">*</span></label>
                    <i class="flaticon-user-11"></i>
                    <input type="text" id="father_name" name="fatherName" class="form-control" placeholder="Enter Father Name">
                    <span> &nbsp;</span>
                    <h5 class="error-msg8 hide text-danger" id="err8" style="font-size: 11px;"> </h5>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Father's Mobile Number <span class="required" style="color:red">*</span></label>
                    <i class="flaticon-user-11"></i>
                    <input type="text" id="father_number" name="fatherNumber" class="form-control" placeholder="Enter Father Mobile Number">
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
                    <label>Mother's Name <span class="required" style="color:red">*</span></label>
                    <i class="flaticon-user-11"></i>
                    <input type="text" id="mother_name" name="motherName" class="form-control" placeholder="Enter Mother Name">
                    <span> &nbsp;</span>
                    <h5 class="error-msg10 hide text-danger" id="err10" style="font-size: 11px;"> </h5>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Mother's Mobile Number <span class="required" style="color:red">*</span></label>
                    <i class="flaticon-user-11"></i>
                    <input type="text" id="mother_number" name="motherNumber" class="form-control" placeholder="Enter Mother Number">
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
                    <label>Whatsapp Number <span class="required" style="color:red">*</span></label>
                    <i class="flaticon-user-11"></i>
                    <input type="text" id="whatsapp_number" name="whatsappNumber" class="form-control" placeholder="Enter Whatsapp Number">
                    <span> &nbsp;</span>
                    <h5 class="error-msg12 hide text-danger" id="err12" style="font-size: 11px;"> </h5>
                  </div>
                </div>
              </div>
              <div class="row">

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
                <div class="col-md-5">
                  <div class="contact-email" style="padding-top: 0px;">
                    <label>Address <span class="required" style="color:red">*</span></label>
                    <i class="flaticon-mail-26"></i>
                    <textArea id="address" rows="3" name="address" class="form-control" placeholder="Enter Address"></textArea>
                    <span class="validation-text"></span>
                    <h5 class="error-msg13 hide text-danger" id="err13" style="font-size: 11px;"> </h5>
                  </div>
                </div>
              </div>


              <div class="modal-footer" style="border-top: 0 none;">
                <input class="btn enquiry-create" type="submit" id="btn-add" style="background-color: #4361ee;color: #fff;font-weight: 600;border: 1px solid #4361ee;padding: 10px 25px;" value="Submit">
                <button class="btn" data-dismiss="modal" style="margin-top:5px;background-color: black;color: #fff;font-weight: 600;border: 1px solid #4361ee;padding: 10px 25px;"> <i class="flaticon-delete-1"></i> Discard</button>
              </div>
            </form>
          </div>
          <div class="col-md-12 text-right" style="color:#000000;"> Version v1.0.5</div>
          <p>Copyrights © <?php echo date("Y"); ?> Jeyamsys Software Solutions.</p>

        </div>
      </div>
    </div>
  </div>
</div>
</div>

</html>
<script src="<?php echo $domainUrl . 'web/lib/js/jquery.min.js' ?>" type="text/javascript"></script>

<script>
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
    $("#source_id").selectpicker({
      'noneSelectedText': 'Please select'
    });
    $("#standard").selectpicker({
      'noneSelectedText': 'Please select'
    });
    $("#status").selectpicker({
      'noneSelectedText': 'Please select'
    });
    $(document).on('shown.bs.modal', '.modal', function() {
      $('.text-danger').hide();
    });

    


    function validateform() {
      var date = $("#basicFlatpickr1").val();
      var studentName = $("#student_name").val();
      var admissionFor = $("#admission_for").val();
      var dob = $("#basicFlatpickr2").val();
      var age = $("#age").val();
      var transportNeed = $("input[type='radio'][name='transportNeed']:checked").val();
      var fatherName = $("#father_name").val();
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
      var motherNumberLength = $('#mother_number').val().length;
      var whatsappNumberLength = $('#whatsapp_number').val().length;
      var isValidFatherContactNumber = regex.test(document.getElementById("father_number").value);
      var isValidMotherContactNumber = regex.test(document.getElementById("mother_number").value);
      var isValidWhatsappContactNumber = regex.test(document.getElementById("whatsapp_number").value);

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
        $('#err3').html("Please select course.");
        return false;
      } else {
        $('#err3').addClass("hide");
      }

      if (dob == '') {
        $('#err4').removeClass("hide");
        $('#err4').html("Plaese select date of birth.");
        return false;
      } else {
        $('#err4').addClass("hide");
      }

      if (dob == '') {
        $('#err5').removeClass("hide");
        $('#err5').html("Plaese select date of birth.");
        return false;
      } else {
        $('#err5').addClass("hide");
      }

      if (transportNeed == '') {
        $('#err6').removeClass("hide");
        $('#err6').html("Please select transport need.");
        return false;
      } else {
        $('#err6').addClass("hide");
      }

      if (fatherName == '') {
        $('#err8').removeClass("hide");
        $('#err8').html("Father name cannot be empty.");
        return false;
      } else {
        $('#err8').addClass("hide");
      }

      if (fatherNumber == '') {
        $('#err9').removeClass("hide");
        $('#err9').html("Father mobile number cannot be empty.");
        return false;
      } else {
        $('#err9').addClass("hide");
      }

      if (!isValidFatherContactNumber) {
        $('#err9').removeClass("hide");
        $('#err9').html("Father mobile number must be use numbers.");
        return false;
      } else {
        $('#err9').addClass("hide");

      }

      if (fatherNumberLength > 10 || fatherNumberLength < 10) {
        $('#err9').removeClass("hide");
        $('#err9').html("Father mobile number must be use 10 numbers.");
        return false;
      } else {
        $('#err9').addClass("hide");
      }

      if (motherName == '') {
        $('#err10').removeClass("hide");
        $('#err10').html("Mother name cannot be empty.");
        return false;
      } else {
        $('#err10').addClass("hide");
      }
      if (motherNumber == '') {
        $('#err11').removeClass("hide");
        $('#err11').html("Mother mobile number cannot be empty.");
        return false;
      } else {
        $('#err11').addClass("hide");
      }

      if (!isValidMotherContactNumber) {
        $('#err11').removeClass("hide");
        $('#err11').html("Mother mobile number must be use numbers.");
        return false;
      } else {
        $('#err11').addClass("hide");

      }

      if (motherNumberLength > 10 || motherNumberLength < 10) {
        $('#err11').removeClass("hide");
        $('#err11').html("Mother mobile number must be use 10 numbers.");
        return false;
      } else {
        $('#err11').addClass("hide");
      }

      if (whatsappNumber == '') {
        $('#err12').removeClass("hide");
        $('#err12').html("Whatsapp mobile number cannot be empty.");
        return false;
      } else {
        $('#err12').addClass("hide");
      }

      if (!isValidWhatsappContactNumber) {
        $('#err12').removeClass("hide");
        $('#err12').html("Whatsapp mobile number must be use numbers.");
        return false;
      } else {
        $('#err12').addClass("hide");

      }

      if (whatsappNumberLength > 10 || whatsappNumberLength < 10) {
        $('#err12').removeClass("hide");
        $('#err12').html("Whatsapp mobile number must be use 10 numbers.");
        return false;
      } else {
        $('#err12').addClass("hide");
      }
      if (reference == '') {
        $('#err14').removeClass("hide");
        $('#err14').html("Please select reference type.");
        return false;
      } else {
        $('#err14').addClass("hide");
      }

      if (address == '') {
        $('#err13').removeClass("hide");
        $('#err13').html("Address cannot be empty.");
        return false;
      } else {
        $('#err13').addClass("hide");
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
                url: apiUrl + 'create-enquiry-web',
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
                  }).then(function(result) {
                    if (result.value) {
                      // location.reload(true);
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

    
  });
</script>