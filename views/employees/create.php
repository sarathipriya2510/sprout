<?php

use yii\widgets\ActiveForm;
use yii\helpers\Html;
use yii\web\View;
use yii\helpers\ArrayHelper;
use app\components\Helper;
use yii\bootstrap\Modal;

?>

<style>
  .btn{
    margin-top:5px;
  }
  </style>
<div class="customer-form form-vertical">
  <form id="addContactModalTitle">
    <div class="row">
    <legend>Employee Details</legend>
    <div class="col-md-2">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Employee Id<span class="required" style="color:red"> *</span></label>
                    <i class="flaticon-user-11"></i>
                    <input type="text" id="employeee_id" name="employeeId" class="form-control" placeholder="Enter Employee Id">
                    <span> &nbsp;</span>
                    <h5 class="error-msg1 hide text-danger" id="err1" style="font-size: 11px;"> </h5>
                  </div>
                </div>
    <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Employee Name<span class="required" style="color:red"> *</span></label>
                    <i class="flaticon-user-11"></i>
                    <input type="text" id="employeee_name" name="employeeName" class="form-control" placeholder="Enter Employee Name">
                    <span> &nbsp;</span>
                    <h5 class="error-msg2 hide text-danger" id="err2" style="font-size: 11px;"> </h5>
                  </div>
                </div>
                <div class="col-md-2">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Gender <span class="required" style="color:red"> *</span></label><br>
                    <i class="flaticon-user-11"></i>
                    <input type="radio" id="gender" name="gender" value="1">Male &nbsp;&nbsp;&nbsp;
                    <input type="radio" id="gender" name="gender" value="2" checked>Female
                    <span> &nbsp;</span>
                    <h5 class="error-msg3 hide text-danger" id="err3" style="font-size: 11px;"> </h5>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Mobile Number<span class="required" style="color:red"> *</span></label>
                    <i class="flaticon-user-11"></i>
                    <input type="text" id="mobile_number" name="mobileNumber" class="form-control" placeholder="Enter Mobile Number">
                    <span> &nbsp;</span>
                    <h5 class="error-msg4 hide text-danger" id="err4" style="font-size: 11px;"> </h5>
                  </div>
                </div>
</div>
<div class="row">
                <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Emergency Contact Number<span class="required" style="color:red"> *</span></label>
                    <i class="flaticon-user-11"></i>
                    <input type="text" id="emergency_number" name="emergencyNumber" class="form-control" placeholder="Enter Emergency Number">
                    <span> &nbsp;</span>
                    <h5 class="error-msg5 hide text-danger" id="err5" style="font-size: 11px;"> </h5>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Email </label>
                    <i class="flaticon-user-11"></i>
                    <input type="text" id="email" name="email" class="form-control" placeholder="Enter Email">
                    <span> &nbsp;</span>
                    <h5 class="error-msg6 hide text-danger" id="err6" style="font-size: 11px;"> </h5>
                  </div>
                </div> 
                <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Date of Birth <span class="required" style="color:red"> *</span></label>
                    <i class="flaticon-user-11"></i>
                    <input id="basicFlatpickr1" name="dob" class="form-control flatpickr flatpickr-input active" type="text" placeholder="Select Date..">
                    <span> &nbsp;</span>
                    <h5 class="error-msg7 hide text-danger" id="err7" style="font-size: 11px;"> </h5>
                  </div>
                </div>
</div>
<div class="row">
<div class="col-md-4">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Designation <span class="required" style="color:red"> *</span></label>
                    <i class="flaticon-user-11"></i>
                    <select class="selectpicker show-menu-arrow" id="designation" name="designation" data-style="form-control" data-live-search="true">
                      <option value="">Please select </option>
                      <?php

                      foreach ($designationList as $key => $designation) {

                      ?>
                        <option value="<?php echo $key; ?>"><?php echo $designation; ?></option>
                      <?php } ?>
                    </select>
                    <span> &nbsp;</span>
                    <h5 class="error-msg8 hide text-danger" id="err8" style="font-size: 11px;"> </h5>
                  </div>
                </div>   
  <div class="col-md-4">
  <div class="contact-name" style="padding-top: 0px;">
                    <label>Joining Date <span class="required" style="color:red"> *</span></label>
                    <i class="flaticon-user-11"></i>
                    <input id="basicFlatpickr2" name="joiningDate" class="form-control flatpickr flatpickr-input active" type="text" placeholder="Select Date..">
                    <span> &nbsp;</span>
                    <h5 class="error-msg9 hide text-danger" id="err9" style="font-size: 11px;"> </h5>
                  </div>
  </div>
  <div class="col-md-4">
  <div class="contact-name" style="padding-top: 0px;">
                    <label>Probation Period Date<span class="required" style="color:red"> *</span></label>
                    <i class="flaticon-user-11"></i>
                    <input id="basicFlatpickr3" name="probationDate" class="form-control flatpickr flatpickr-input active" type="text" placeholder="Select Date..">
                    <span> &nbsp;</span>
                    <h5 class="error-msg10 hide text-danger" id="err10" style="font-size: 11px;"> </h5>
                  </div>
  </div>
                      </div>
                      <div class="row">
                <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Salary <span class="required" style="color:red"> *</span></label>
                    <i class="flaticon-user-11"></i>
                    <input type="text" id="salary" name="salary" class="form-control" placeholder="Enter Salary">
                    <span> &nbsp;</span>
                    <h5 class="error-msg11 hide text-danger" id="err11" style="font-size: 11px;"> </h5>
                  </div>
                </div> 
                <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Status <span class="required" style="color:red"> *</span></label>
                    <i class="flaticon-user-11"></i>
                    <select class="selectpicker show-menu-arrow" id="status" name="status" data-style="form-control" data-live-search="true">
                      <option value="">Please select </option>
                      <?php

                      foreach ($employeeStatusList as $key => $status) {

                      ?>
                        <option value="<?php echo $key; ?>"><?php echo $status; ?></option>
                      <?php } ?>
                    </select>
                    <span> &nbsp;</span>
                    <h5 class="error-msg12 hide text-danger" id="err12" style="font-size: 11px;"> </h5>
                  </div>
                </div> 
                <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Class Taken <span class="required" style="color:red"> *</span></label>
                    <i class="flaticon-user-11"></i>
                    <select class="selectpicker show-menu-arrow" id="class_taken" name="classTaken" data-style="form-control" data-live-search="true">
                      <option value="">Please select </option>
                      <?php

                      foreach ($classNameList as $key => $className) {

                      ?>
                        <option value="<?php echo $key; ?>"><?php echo $className; ?></option>
                      <?php } ?>
                    </select>
                    <span> &nbsp;</span>
                    <h5 class="error-msg13 hide text-danger" id="err13" style="font-size: 11px;"> </h5>
                  </div>
                </div>
    </div>
    <div class="row">
    <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 20px;">
                    <label>Street<span class="required" style="color:red"> *</span></label>
                    <i class="flaticon-user-11"></i>
                    <input type="text" id="street" name="street" class="form-control" placeholder="Enter Street">
                    <span> &nbsp;</span>
                    <h5 class="error-msg14 hide text-danger" id="err14" style="font-size: 11px;"> </h5>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 20px;">
                    <label>City<span class="required" style="color:red"> *</span></label>
                    <i class="flaticon-user-11"></i>
                    <input type="text" id="city" name="city" class="form-control" placeholder="Enter City">
                    <span> &nbsp;</span>
                    <h5 class="error-msg15 hide text-danger" id="err15" style="font-size: 11px;"> </h5>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 20px;">
                    <label>Pincode<span class="required" style="color:red"> *</span></label>
                    <i class="flaticon-user-11"></i>
                    <input type="text" id="pincode" name="pincode" class="form-control" placeholder="Enter Pincode">
                    <span> &nbsp;</span>
                    <h5 class="error-msg16 hide text-danger" id="err16" style="font-size: 11px;"> </h5>
                  </div>
                </div>
                </div>
                   
    <legend>Bank Account Details</legend>
    <div class="row">
                <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 20px;">
                    <label>Aadhar Number<span class="required" style="color:red"> *</span></label>
                    <i class="flaticon-user-11"></i>
                    <input type="number" id="aadhar_number" name="aadharNumber" class="form-control" placeholder="Enter Aadhar Number">
                    <span> &nbsp;</span>
                    <h5 class="error-msg17 hide text-danger" id="err17" style="font-size: 11px;"> </h5>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 20px;">
                    <label>Account Number<span class="required" style="color:red"> *</span></label>
                    <i class="flaticon-user-11"></i>
                    <input type="number" id="account_number" name="accountNumber" class="form-control" placeholder="Enter Account Number">
                    <span> &nbsp;</span>
                    <h5 class="error-msg18 hide text-danger" id="err18" style="font-size: 11px;"> </h5>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 20px;">
                    <label>IFS Code<span class="required" style="color:red"> *</span></label>
                    <i class="flaticon-user-11"></i>
                    <input type="text" id="ifs_code" name="ifscode" class="form-control" placeholder="Enter IFS Code">
                    <span> &nbsp;</span>
                    <h5 class="error-msg19 hide text-danger" id="err19" style="font-size: 11px;"> </h5>
                  </div>
                </div>
                      </div>
                      <div class="row"> 
                        <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 20px;">
                    <label>Bank Name<span class="required" style="color:red"> *</span></label>
                    <i class="flaticon-user-11"></i>
                    <input type="text" id="bank_name" name="bankName" class="form-control" placeholder="Enter Bank Name">
                    <span> &nbsp;</span>
                    <h5 class="error-msg20 hide text-danger" id="err20" style="font-size: 11px;"> </h5>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 20px;">
                    <label>Branch Name<span class="required" style="color:red">  *</span></label>
                    <i class="flaticon-user-11"></i>
                    <input type="text" id="branch_name" name="branchName" class="form-control" placeholder="Enter Branch Name">
                    <span> &nbsp;</span>
                    <h5 class="error-msg21 hide text-danger" id="err21" style="font-size: 11px;"> </h5>
                  </div>
                </div>
                <div class="col-md-5">
                  <div class="contact-remarks" style="padding-top: 20px;">
                    <label>Remarks </label>
                    <i class="flaticon-mail-26"></i>
                    <textArea id="remarks" rows="3" name="remarks" class="form-control" placeholder="Enter Remarks"></textArea>
                    <span> &nbsp;</span>
                  </div>
                </div>
              </div>

    <div class="modal-footer" style="border-top: 0 none;">
      <input class="btn employee-create" type="submit" id="btn-add" style="background-color: #4361ee;color: #fff;font-weight: 600;border: 1px solid #4361ee;padding: 10px 25px;" value="Submit">
      <button class="btn" data-dismiss="modal" style="margin-top:5px;"> <i class="flaticon-delete-1"></i> Discard</button>
    </div>
  </form>
</div>

<script src="<?php echo $domainUrl . 'web/lib/js/jquery.min.js' ?>" type="text/javascript"></script>

<script>
  var url = "<?php echo $domainUrl . 'employees/'; ?>";
  var apiUrl = "<?php echo $domainUrl . 'employees-api/'; ?>";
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

    $("#designation").selectpicker({
      'noneSelectedText': 'Please select'
    });
    $("#status").selectpicker({
      'noneSelectedText': 'Please select'
    });
    $("#class_taken").selectpicker({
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
        url: apiUrl + 'get-employee-details',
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
        url: apiUrl + 'get-employee-details',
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
        rows = rows + '<td>' + value.employeeName + '</td>';
        rows = rows + '<td>' + value.designation + '</td>';
        rows = rows + '<td>' + value.mobileNumber + '</td>';
        rows = rows + '<td class="skip-export" style="width:100px; text-align:center;"data-id="' + value.id + '">';
        rows = rows + '<a class="glyphicon glyphicon-edit icons updateData" data-toggle="modal" data-target="#update"></a>';
        rows = rows + '<a class="glyphicon glyphicon-list icons view-item" href="<?php echo $domainUrl."employees/view?id=";?>'+value.id+'"></a>';
        rows = rows + '<a class="glyphicon glyphicon-trash icons remove-item"></a>';
        rows = rows + '</td>';
        rows = rows + '</tr>';
      });



      $("tbody").html(rows);
    }


    /* Create new Item */
    function validateform() {
      var employeeId = $("#employeee_id").val();
      var employeeName = $("#employeee_name").val();
      var gender = $("#gender").val();
      var mobileNumber = $("#mobile_number").val();
      var emergencyNumber = $("#emergency_number").val();
      var email = $("#email").val();
      var dob = $("#basicFlatpickr1").val();
      var designation = $("#designation").val();
      var joiningDate = $("#basicFlatpickr2").val();
      var probationDate = $("#basicFlatpickr3").val();
      var salary = $("#salary").val();
      var status = $("#status").val();
      var classTaken = $("#class_taken").val();
      var street = $("#street").val();
      var city = $("#city").val();
      var pincode = $("#pincode").val();
      var aadharNumber = $("#aadhar_number").val();
      var accountNumber = $("#account_number").val();
      var ifsCode = $("#ifs_code").val();
      var bankName = $("#bank_name").val();
      var branchName = $("#branch_name").val();
      var regex = /^[0-9 ]+$/;
      var reg = /^([A-Za-z0-9_\-\.])+\@([A-Za-z0-9_\-\.])+\.([A-Za-z]{2,4})$/;
      var mobileNumberLength = $('#mobile_number').val().length;
      var isValidMobileNumber = regex.test(document.getElementById("mobile_number").value);
      var emergencyNumberLength = $('#emergency_number').val().length;
      var isValidEmergencyNumber = regex.test(document.getElementById("emergency_number").value);
      $('.text-danger').show();
      if (employeeId == '') {
        $('#err1').removeClass("hide");
        $('#err1').html("Employee id cannot be empty.");
        return false;
      } else {
        $('#err1').addClass("hide");
      }

      if (employeeName == '') {
        $('#err2').removeClass("hide");
        $('#err2').html("Employee name cannot be empty.");
        return false;
      } else {
        $('#err2').addClass("hide");
      }

      if (gender == '') {
        $('#err3').removeClass("hide");
        $('#err3').html("Please choose gender.");
        return false;
      } else {
        $('#err3').addClass("hide");
      }

      if (mobileNumber == '') {
        $('#err4').removeClass("hide");
        $('#err4').html("Mobile number cannot be empty.");
        return false;
      } else {
        $('#err4').addClass("hide");
      }

      if (!isValidMobileNumber) {
        $('#err4').removeClass("hide");
        $('#err4').html("Mobile number must be use Numbers.");
        return false;
      } else {
        $('#err4').addClass("hide");
      }
      if (mobileNumberLength > 10 || mobileNumberLength < 10) {
        $('#err4').removeClass("hide");
        $('#err4').html("Mobile number must be use 10 Numbers.");
        return false;
      } else {
        $('#err4').addClass("hide");
      }

      if (emergencyNumber == '') {
        $('#err5').removeClass("hide");
        $('#err5').html("Emergency number cannot be empty.");
        return false;
      } else {
        $('#err5').addClass("hide");
      }

      if (!isValidEmergencyNumber) {
        $('#err5').removeClass("hide");
        $('#err5').html("Emergency number must be use Numbers.");
        return false;
      } else {
        $('#err5').addClass("hide");
      }
      if (emergencyNumberLength > 10 || emergencyNumberLength < 10) {
        $('#err5').removeClass("hide");
        $('#err5').html("Emergency number must be use 10 Numbers.");
        return false;
      } else {
        $('#err5').addClass("hide");
      }

      if (dob == '') {
        $('#err7').removeClass("hide");
        $('#err7').html("Date of birth cannot be empty.");
        return false;
      } else {
        $('#err7').addClass("hide");
      }

      if (designation == '') {
        $('#err8').removeClass("hide");
        $('#err8').html("Designation cannot be empty.");
        return false;
      } else {
        $('#err8').addClass("hide");
      }

      if (joiningDate == '') {
        $('#err9').removeClass("hide");
        $('#err9').html("Joining date cannot be empty.");
        return false;
      } else {
        $('#err9').addClass("hide");
      }

      if (probationDate == '') {
        $('#err10').removeClass("hide");
        $('#err10').html("Probation period date cannot be empty.");
        return false;
      } else {
        $('#err10').addClass("hide");
      }

      if (salary == '') {
        $('#err11').removeClass("hide");
        $('#err11').html("Salary cannot be empty.");
        return false;
      } else {
        $('#err11').addClass("hide");
      }

      if (status == '') {
        $('#err12').removeClass("hide");
        $('#err12').html("Please select status.");
        return false;
      } else {
        $('#err12').addClass("hide");
      }

      if (classTaken == '') {
        $('#err13').removeClass("hide");
        $('#err13').html("Please select class.");
        return false;
      } else {
        $('#err13').addClass("hide");
      }

      if (street == '') {
        $('#err14').removeClass("hide");
        $('#err14').html("Street cannot be empty.");
        return false;
      } else {
        $('#err14').addClass("hide");
      }

      if (city == '') {
        $('#err15').removeClass("hide");
        $('#err15').html("City cannot be empty.");
        return false;
      } else {
        $('#err15').addClass("hide");
      }

      if (pincode == '') {
        $('#err16').removeClass("hide");
        $('#err16').html("Pincode cannot be empty.");
        return false;
      } else {
        $('#err16').addClass("hide");
      }

      if (aadharNumber == '') {
        $('#err17').removeClass("hide");
        $('#err17').html("Aadhar number cannot be empty.");
        return false;
      } else {
        $('#err17').addClass("hide");
      }

      if (accountNumber == '') {
        $('#err18').removeClass("hide");
        $('#err18').html("Account number cannot be empty.");
        return false;
      } else {
        $('#err18').addClass("hide");
      }

      if (ifsCode == '') {
        $('#err19').removeClass("hide");
        $('#err19').html("IFS Code cannot be empty.");
        return false;
      } else {
        $('#err19').addClass("hide");
      }

      if (bankName == '') {
        $('#err20').removeClass("hide");
        $('#err20').html("Bank name cannot be empty.");
        return false;
      } else {
        $('#err20').addClass("hide");
      }

      
      if (branchName == '') {
        $('#err21').removeClass("hide");
        $('#err21').html("Branch name cannot be empty.");
        return false;
      } else {
        $('#err21').addClass("hide");
      }
  
    }

    $('#email').on('input', function() {
      var reg = /^.+@[^\.].*\.[a-z]{2,}$/;
      var value = $(this).val();
      if (reg.test(value) == false) {
        $('.error-msg6').removeClass("hide");
        $('.error-msg6').html("Please enter valid email.");
        $(".parties-create").addClass("disabled");
      } else {
        $('.error-msg6').addClass("hide");
        $(".parties-create").removeClass("disabled");
      }
    });

    $(document).on('keypress', '#phone_number', function(e) {

      if ($(e.target).prop('value').length >= 10) {
        if (e.keyCode != 32) {
          return false
        }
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
                url: apiUrl + 'create-employee',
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
                    text: "Party Details Created Successfully!",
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

    $('#mobile_number').on('input', function() {

var mobileNumber = $(this).val();
var existId = 0;
$.ajax({
  url: url+'check-mobile-number',
  data: {
    'mobileNumber': mobileNumber,
    'id': existId
  },
  type: 'POST',
  success: function(response) {

    if (response == 1) {
      $('.text-danger').show();
      $('.error-msg4').removeClass("hide");
      $('.error-msg4').html("Mobile number is already exist");
      $(".employee-create").addClass("disabled");
      return false;
    } else {
      $(".employee-create").removeClass("disabled");
      $('.error-msg4').addClass("hide");
    }

  },
  error: function(error) {
    console.log(error);
  }
});
});
  });
</script>