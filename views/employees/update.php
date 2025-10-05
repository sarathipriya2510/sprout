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
<div id="modalUpdate">
  <div class="customer-form form-vertical">
    <form id="addContactModalTitle">
      <input type="hidden" name="id" value="<?php echo $model['id']; ?>" class="edit-id">
      <div class="row">
    <legend>Employee Details</legend>
    <div class="col-md-2">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Employee Id<span class="required" style="color:red"> *</span></label>
                    <i class="flaticon-user-11"></i>
                    <input type="text" id="editemployeee_id" value="<?php echo $model['employee_id'];?>"  name="employeeId" class="form-control" placeholder="Enter Employee Id">
                    <span> &nbsp;</span>
                    <h5 class="error-msg1e hide text-danger" id="err1e" style="font-size: 11px;"> </h5>
                  </div>
                </div>
    <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Employee Name<span class="required" style="color:red"> *</span></label>
                    <i class="flaticon-user-11"></i>
                    <input type="text" id="editemployeee_name" value="<?php echo $model['employee_name'];?>" name="employeeName" class="form-control" placeholder="Enter Employee Name">
                    <span> &nbsp;</span>
                    <h5 class="error-msg2e hide text-danger" id="err2e" style="font-size: 11px;"> </h5>
                  </div>
                </div>
                <div class="col-md-2">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Gender <span class="required" style="color:red"> *</span></label><br>
                    <i class="flaticon-user-11"></i>
                    <input type="radio" id="editmale" name="gender" value="1">Male &nbsp;&nbsp;&nbsp;
                    <input type="radio" id="editfemale" name="gender" value="2" checked>Female
                    <span> &nbsp;</span>
                    <h5 class="error-msg3e hide text-danger" id="err3e" style="font-size: 11px;"> </h5>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Mobile Number<span class="required" style="color:red"> *</span></label>
                    <i class="flaticon-user-11"></i>
                    <input type="text" id="editmobile_number" value="<?php echo $model['mobile_number'];?>" name="mobileNumber" class="form-control" placeholder="Enter Mobile Number">
                    <span> &nbsp;</span>
                    <h5 class="error-msg4e hide text-danger" id="err4e" style="font-size: 11px;"> </h5>
                  </div>
                </div>
</div>
<div class="row">
                <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Emergency Contact Number<span class="required" style="color:red"> *</span></label>
                    <i class="flaticon-user-11"></i>
                    <input type="text" id="editemergency_number" value="<?php echo $model['emergency_contact_number'];?>" name="emergencyNumber" class="form-control" placeholder="Enter Emergency Number">
                    <span> &nbsp;</span>
                    <h5 class="error-msg5e hide text-danger" id="err5e" style="font-size: 11px;"> </h5>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Email </label>
                    <i class="flaticon-user-11"></i>
                    <input type="text" id="editemail" value="<?php echo $model['email'];?>" name="email" class="form-control" placeholder="Enter Email">
                    <span> &nbsp;</span>
                    <h5 class="error-msg6e hide text-danger" id="err6e" style="font-size: 11px;"> </h5>
                  </div>
                </div> 
                <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Date of Birth <span class="required" style="color:red"> *</span></label>
                    <i class="flaticon-user-11"></i>
                    <input id="editbasicFlatpickr1" value="<?php echo date('d-m-Y', strtotime($model['date_of_birth'])); ?>" name="dob" class="form-control flatpickr flatpickr-input active" type="text" placeholder="Select Date..">
                    <span> &nbsp;</span>
                    <h5 class="error-msg7e hide text-danger" id="err7e" style="font-size: 11px;"> </h5>
                  </div>
                </div>
</div>
<div class="row">
<div class="col-md-4">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Designation <span class="required" style="color:red"> *</span></label>
                    <i class="flaticon-user-11"></i>
                    <select class="selectpicker show-menu-arrow" id="editdesignation" name="designation" data-style="form-control" data-live-search="true">
                      <option value="">Please select </option>
                      <?php
foreach ($designationList as $key => $designation) {
$selectedDesignation = \app\components\Helper::getDesignation($model['designation']);
$selected = '';
if($selectedDesignation == $designation ){
    $selected = "selected";
}
?>
  <option  data-tokens="<?php echo $key;?>" value="<?php echo $key;?>"<?= $selected?>><?php echo $designation; ?></option>
<?php } ?> 
                    </select>
                    <span> &nbsp;</span>
                    <h5 class="error-msg8e hide text-danger" id="err8e" style="font-size: 11px;"> </h5>
                  </div>
                </div>   
  <div class="col-md-4">
  <div class="contact-name" style="padding-top: 0px;">
                    <label>Joining Date <span class="required" style="color:red"> *</span></label>
                    <i class="flaticon-user-11"></i>
                    <input id="editbasicFlatpickr2" value="<?php echo date('d-m-Y', strtotime($model['joining_date'])); ?>" name="joiningDate" class="form-control flatpickr flatpickr-input active" type="text" placeholder="Select Date..">
                    <span> &nbsp;</span>
                    <h5 class="error-msg9e hide text-danger" id="err9e" style="font-size: 11px;"> </h5>
                  </div>
  </div>
  <div class="col-md-4">
  <div class="contact-name" style="padding-top: 0px;">
                    <label>Probation Period Date<span class="required" style="color:red"> *</span></label>
                    <i class="flaticon-user-11"></i>
                    <input id="editbasicFlatpickr3" value="<?php echo date('d-m-Y', strtotime($model['probation_period_date'])); ?>" name="probationDate" class="form-control flatpickr flatpickr-input active" type="text" placeholder="Select Date..">
                    <span> &nbsp;</span>
                    <h5 class="error-msg10e hide text-danger" id="err10e" style="font-size: 11px;"> </h5>
                  </div>
  </div>

                      </div>
                      <div class="row">
                      <div class="col-md-4">
  <div class="contact-name" style="padding-top: 0px;">
                    <label>Relieving Date</label>
                    <i class="flaticon-user-11"></i>
                    <input id="editbasicFlatpickr4" value="<?php echo isset($model['relieving_date']) ? date('d-m-Y', strtotime($model['relieving_date'])):''; ?>" name="relievingDate" class="form-control flatpickr flatpickr-input active" type="text" placeholder="Select Date..">
                    <span> &nbsp;</span>
                    <h5 class="error-msg10r hide text-danger" id="err10r" style="font-size: 11px;"> </h5>
                  </div>
  </div>
                <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Salary </label>
                    <i class="flaticon-user-11"></i>
                    <input type="text" id="editsalary" value="<?php echo $model['basic_salary'];?>" name="salary" class="form-control" placeholder="Enter Salary">
                    <span> &nbsp;</span>
                    <h5 class="error-msg11e hide text-danger" id="err11e" style="font-size: 11px;"> </h5>
                  </div>
                </div> 
                <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Status <span class="required" style="color:red"> *</span></label>
                    <i class="flaticon-user-11"></i>
                    <select class="selectpicker show-menu-arrow" id="editstatus" name="status" data-style="form-control" data-live-search="true">
                      <option value="">Please select </option>
                      <?php
foreach ($employeeStatusList as $key1 => $status) {
  $employeeStatus = Yii::$app->params['employeeStatus'];
$selected = '';
if($model['status'] !=''){
if($employeeStatus[$model['status']] == $status ){
    $selected = "selected";
}}
?>
  <option  data-tokens="<?php echo $key1;?>" value="<?php echo $key1;?>"<?= $selected?>><?php echo $status; ?></option>
<?php } ?> 
                    </select>
                    <span> &nbsp;</span>
                    <h5 class="error-msg12e hide text-danger" id="err12e" style="font-size: 11px;"> </h5>
                  </div>
                </div> 
    </div>
    <div class="row">
    <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Class Taken <span class="required" style="color:red"> *</span></label>
                    <i class="flaticon-user-11"></i>
                    <select class="selectpicker show-menu-arrow" id="editclass_taken" name="classTaken" data-style="form-control" data-live-search="true">
                      <option value="">Please select </option>
                      <?php
                      // pr($classNameList);

foreach ($classNameList as $key2 => $className) {
  $selectedClassName = \app\components\Helper::getGradeInfo($model['class_taken']);
  $selected = '';
  if($selectedClassName == $className ){
    $selected = "selected";
}
?>
  <option  data-tokens="<?php echo $key2;?>" value="<?php echo $key2;?>"<?= $selected?>><?php echo $className; ?></option>
<?php } ?> 
                    </select>
                    <span> &nbsp;</span>
                    <h5 class="error-msg13e hide text-danger" id="err13e" style="font-size: 11px;"> </h5>
                  </div>
                </div>
    <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Street<span class="required" style="color:red"> *</span></label>
                    <i class="flaticon-user-11"></i>
                    <input type="text" id="editstreet" value="<?php echo $model['street'];?>" name="street" class="form-control" placeholder="Enter Street">
                    <span> &nbsp;</span>
                    <h5 class="error-msg14e hide text-danger" id="err14e" style="font-size: 11px;"> </h5>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>City<span class="required" style="color:red"> *</span></label>
                    <i class="flaticon-user-11"></i>
                    <input type="text" id="editcity" value="<?php echo $model['city'];?>" name="city" class="form-control" placeholder="Enter City">
                    <span> &nbsp;</span>
                    <h5 class="error-msg15e hide text-danger" id="err15e" style="font-size: 11px;"> </h5>
                  </div>
                </div>
                </div>
                 <div class="row">
                 <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 20px;">
                    <label>Pincode<span class="required" style="color:red"> *</span></label>
                    <i class="flaticon-user-11"></i>
                    <input type="text" id="editpincode" value="<?php echo $model['pincode'];?>" name="pincode" class="form-control" placeholder="Enter Pincode">
                    <span> &nbsp;</span>
                    <h5 class="error-msg16e hide text-danger" id="err16e" style="font-size: 11px;"> </h5>
                  </div>
                </div>
                 </div>  
    <legend>Bank Account Details</legend>
    <div class="row">
                <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 20px;">
                    <label>Aadhar Number<span class="required" style="color:red"> *</span></label>
                    <i class="flaticon-user-11"></i>
                    <input type="number" id="editaadhar_number" value="<?php echo $model['aadhar_number'];?>" name="aadharNumber" class="form-control" placeholder="Enter Aadhar Number">
                    <span> &nbsp;</span>
                    <h5 class="error-msg17e hide text-danger" id="err17e" style="font-size: 11px;"> </h5>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 20px;">
                    <label>Account Number<span class="required" style="color:red"> *</span></label>
                    <i class="flaticon-user-11"></i>
                    <input type="number" id="editaccount_number" value="<?php echo $model['account_number'];?>" name="accountNumber" class="form-control" placeholder="Enter Account Number">
                    <span> &nbsp;</span>
                    <h5 class="error-msg18e hide text-danger" id="err18e" style="font-size: 11px;"> </h5>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 20px;">
                    <label>IFS Code<span class="required" style="color:red"> *</span></label>
                    <i class="flaticon-user-11"></i>
                    <input type="text" id="editifs_code" value="<?php echo $model['ifs_code'];?>" name="ifscode" class="form-control" placeholder="Enter IFS Code">
                    <span> &nbsp;</span>
                    <h5 class="error-msg19e hide text-danger" id="err19e" style="font-size: 11px;"> </h5>
                  </div>
                </div>
                      </div>
                      <div class="row"> 
                        <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 20px;">
                    <label>Bank Name<span class="required" style="color:red"> *</span></label>
                    <i class="flaticon-user-11"></i>
                    <input type="text" id="editbank_name" value="<?php echo $model['bank_name'];?>" name="bankName" class="form-control" placeholder="Enter Bank Name">
                    <span> &nbsp;</span>
                    <h5 class="error-msg20e hide text-danger" id="err20e" style="font-size: 11px;"> </h5>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 20px;">
                    <label>Branch Name<span class="required" style="color:red">  *</span></label>
                    <i class="flaticon-user-11"></i>
                    <input type="text" id="editbranch_name" value="<?php echo $model['branch_name'];?>" name="branchName" class="form-control" placeholder="Enter Branch Name">
                    <span> &nbsp;</span>
                    <h5 class="error-msg21e hide text-danger" id="err21e" style="font-size: 11px;"> </h5>
                  </div>
                </div>
                <div class="col-md-5">
                  <div class="contact-remarks" style="padding-top: 20px;">
                    <label>Remarks </label>
                    <i class="flaticon-mail-26"></i>
                    <textArea id="editremarks"  rows="3" name="remarks" class="form-control" placeholder="Enter Remarks"><?php echo $model['remarks'];?></textArea>
                    <span> &nbsp;</span>
                  </div>
                </div>
              </div>

      <div class="modal-footer" style="border-top: 0 none;">
        <input class="btn employee-update" type="submit" id="btn-edit" style="background-color: #009688;color: #fff;font-weight: 600;border: 1px solid #009688;padding: 10px 25px;" value="Update">
        <button class="btn" data-dismiss="modal" style="margin-top:5px;"> <i class="flaticon-delete-1"></i> Discard</button>
      </div>
    </form>
  </div>
</div>

<script src="<?php echo $domainUrl . 'web/lib/js/jquery.min.js' ?>" type="text/javascript"></script>

<script>
  var url = "<?php echo $domainUrl . 'employees/'; ?>";
  var apiUrl = "<?php echo $domainUrl . 'employees-api/'; ?>";
  $(document).ready(function() {


    var gender = <?= $model->gender ?>;

if (gender == 1) {
  $("#editmale").attr("checked", "checked");
} else {
  $("#editfemale").attr("checked", "checked");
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

    $('#editbasicFlatpickr4').datepicker({
      format: 'dd-mm-yyyy'
    });

    $("#editdesignation").selectpicker({
      'noneSelectedText': 'Please select'
    });
    $("#editstatus").selectpicker({
      'noneSelectedText': 'Please select'
    });
    $("#editclass_taken").selectpicker({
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
      var employeeId = $("#editemployeee_id").val();
      var employeeName = $("#editemployeee_name").val();
    
      var mobileNumber = $("#editmobile_number").val();
      var emergencyNumber = $("#editemergency_number").val();
      var email = $("#editemail").val();
      var dob = $("#editbasicFlatpickr1").val();
      var designation = $("#editdesignation").val();
      var joiningDate = $("#editbasicFlatpickr2").val();
      var probationDate = $("#editbasicFlatpickr3").val();
      var relievingDate = $("#editbasicFlatpickr4").val();
      var salary = $("#editsalary").val();
      var status = $("#editstatus").val();
      var classTaken = $("#editclass_taken").val();
      var street = $("#editstreet").val();
      var city = $("#editcity").val();
      var pincode = $("#editpincode").val();
      var aadharNumber = $("#editaadhar_number").val();
      var accountNumber = $("#editaccount_number").val();
      var ifsCode = $("#editifs_code").val();
      var bankName = $("#editbank_name").val();
      var branchName = $("#editbranch_name").val();
      var regex = /^[0-9 ]+$/;
      var reg = /^([A-Za-z0-9_\-\.])+\@([A-Za-z0-9_\-\.])+\.([A-Za-z]{2,4})$/;
      var mobileNumberLength = $('#editmobile_number').val().length;
      var isValidMobileNumber = regex.test(document.getElementById("editmobile_number").value);
      var emergencyNumberLength = $('#editemergency_number').val().length;
      var isValidEmergencyNumber = regex.test(document.getElementById("editemergency_number").value);
      $('.text-danger').show();
      if (employeeId == '') {
        $('#err1e').removeClass("hide");
        $('#err1e').html("Employee id cannot be empty.");
        return false;
      } else {
        $('#err1e').addClass("hide");
      }

      if (employeeName == '') {
        $('#err2e').removeClass("hide");
        $('#err2e').html("Employee name cannot be empty.");
        return false;
      } else {
        $('#err2e').addClass("hide");
      }

     

      if (mobileNumber == '') {
        $('#err4e').removeClass("hide");
        $('#err4e').html("Mobile number cannot be empty.");
        return false;
      } else {
        $('#err4e').addClass("hide");
      }

      if (!isValidMobileNumber) {
        $('#err4e').removeClass("hide");
        $('#err4e').html("Mobile number must be use Numbers.");
        return false;
      } else {
        $('#err4e').addClass("hide");
      }
      if (mobileNumberLength > 10 || mobileNumberLength < 10) {
        $('#err4e').removeClass("hide");
        $('#err4e').html("Mobile number must be use 10 Numbers.");
        return false;
      } else {
        $('#err4e').addClass("hide");
      }

      if (emergencyNumber == '') {
        $('#err5e').removeClass("hide");
        $('#err5e').html("Emergency number cannot be empty.");
        return false;
      } else {
        $('#err5e').addClass("hide");
      }

      if (!isValidEmergencyNumber) {
        $('#err5e').removeClass("hide");
        $('#err5e').html("Emergency number must be use Numbers.");
        return false;
      } else {
        $('#err5e').addClass("hide");
      }
      if (emergencyNumberLength > 10 || emergencyNumberLength < 10) {
        $('#err5e').removeClass("hide");
        $('#err5e').html("Emergency number must be use 10 Numbers.");
        return false;
      } else {
        $('#err5e').addClass("hide");
      }

      if (dob == '') {
        $('#err7e').removeClass("hide");
        $('#err7e').html("Date of birth cannot be empty.");
        return false;
      } else {
        $('#err7e').addClass("hide");
      }

      if (designation == '') {
        $('#err8e').removeClass("hide");
        $('#err8e').html("Designation cannot be empty.");
        return false;
      } else {
        $('#err8e').addClass("hide");
      }

      if (joiningDate == '') {
        $('#err9e').removeClass("hide");
        $('#err9e').html("Joining date cannot be empty.");
        return false;
      } else {
        $('#err9e').addClass("hide");
      }

      if (probationDate == '') {
        $('#err10e').removeClass("hide");
        $('#err10e').html("Probation period date cannot be empty.");
        return false;
      } else {
        $('#err10e').addClass("hide");
      }

     


      if (salary == '') {
        $('#err11e').removeClass("hide");
        $('#err11e').html("Basic salary cannot be empty.");
        return false;
      } else {
        $('#err11e').addClass("hide");
      }

      if (status == '') {
        $('#err12e').removeClass("hide");
        $('#err12e').html("Please select status.");
        return false;
      } else {
        $('#err12e').addClass("hide");
      }

      if (classTaken == '') {
        $('#err13e').removeClass("hide");
        $('#err13e').html("Please select class.");
        return false;
      } else {
        $('#err13e').addClass("hide");
      }

      if (street == '') {
        $('#err14e').removeClass("hide");
        $('#err14e').html("Street cannot be empty.");
        return false;
      } else {
        $('#err14e').addClass("hide");
      }

      if (city == '') {
        $('#err15e').removeClass("hide");
        $('#err15e').html("City cannot be empty.");
        return false;
      } else {
        $('#err15e').addClass("hide");
      }

      if (pincode == '') {
        $('#err16e').removeClass("hide");
        $('#err16e').html("Pincode cannot be empty.");
        return false;
      } else {
        $('#err16e').addClass("hide");
      }

      if (aadharNumber == '') {
        $('#err17e').removeClass("hide");
        $('#err17e').html("Aadhar number cannot be empty.");
        return false;
      } else {
        $('#err17e').addClass("hide");
      }

      if (accountNumber == '') {
        $('#err18e').removeClass("hide");
        $('#err18e').html("Account number cannot be empty.");
        return false;
      } else {
        $('#err18e').addClass("hide");
      }

      if (ifsCode == '') {
        $('#err19e').removeClass("hide");
        $('#err19e').html("IFS Code cannot be empty.");
        return false;
      } else {
        $('#err19e').addClass("hide");
      }

      if (bankName == '') {
        $('#err20e').removeClass("hide");
        $('#err20e').html("Bank name cannot be empty.");
        return false;
      } else {
        $('#err20e').addClass("hide");
      }

      
      if (branchName == '') {
        $('#err21e').removeClass("hide");
        $('#err21e').html("Branch name cannot be empty.");
        return false;
      } else {
        $('#err21e').addClass("hide");
      }
    }

    $('#editemail').on('input', function() {
      var reg = /^.+@[^\.].*\.[a-z]{2,}$/;
      var value = $(this).val();
      if (reg.test(value) == false) {
        $('.error-msg6e').removeClass("hide");
        $('.error-msg6e').html("Please enter valid email.");
        $(".parties-create").addClass("disabled");
      } else {
        $('.error-msg6e').addClass("hide");
        $(".parties-create").removeClass("disabled");
      }
    });


    $(document).on('keypress', '#editphone_number', function(e) {

      if ($(e.target).prop('value').length >= 10) {
        if (e.keyCode != 32) {
          return false
        }
      }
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
                url: apiUrl + 'update-employee',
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
                  $("#update").modal('hide');
                  swal({
                    text: "Employee details Updated Successfully!",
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

    $('#editmobile_number').on('input', function() {

var mobileNumber = $(this).val();
var existId = $('.edit-id').val();
$.ajax({
  url: url + 'check-mobile-number',
  data: {
    'mobileNumber': mobileNumber,
    'id': existId
  },
  type: 'POST',
  success: function(response) {

    if (response == 1) {
      $('.text-danger').show();
      $('.error-msg31').removeClass("hide");
      $('.error-msg31').html("Mobile number is already exist");
      $(".employee-update").addClass("disabled");
      return false;
    } else {
      $(".employee-update").removeClass("disabled");
      $('.error-msg31').addClass("hide");
    }

  },
  error: function(error) {
    console.log(error);
  }
});
});

  });
</script>