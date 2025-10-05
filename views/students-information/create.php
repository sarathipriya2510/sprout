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
  .modal-lg {
    width: 1000px !important;
  }

  .btn {
    margin-top: 5px;
  }


  .autocomplete {
    position: relative;
    display: inline-block;
  }

  input {
    border: 1px solid transparent;
    background-color: #f1f1f1;
    padding: 10px;
    font-size: 16px;
  }

  input[type=text] {
    background-color: #f1f1f1;
    width: 100%;
  }

  input[type=submit] {
    background-color: DodgerBlue;
    color: #fff;
  }

  .autocomplete-items {
    position: absolute;
    border: 1px solid #d4d4d4;
    z-index: 99;
    top: 100%;
    left: 0;
    right: 0;
  }

  .autocomplete-items div {
    padding: 10px;
    cursor: pointer;
    background-color: #fff;
    border-bottom: 1px solid #d4d4d4;
  }

  .autocomplete-items div:hover {
    background-color: #e9e9e9;
  }

  .autocomplete-active {
    background-color: DodgerBlue !important;
    color: #ffffff;
  }
</style>
<div class="customer-form form-vertical">
  <div class="row hide" id="error-message">
  </div>

  <form id="addContactModalTitle">
    <div class="row">
      <legend>Student Infomation</legend>
      <input type="hidden" name="academicYear" value="<?php echo $academicYearId; ?>">
      <div class="col-md-3">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Father Contact Number <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input type="text" id="f_contactno" name="fcontactNo" class="form-control" placeholder="Enter Contact Number">
          <span> &nbsp;</span>
          <h5 class="error-msg19 hide text-danger" id="err19" style="font-size: 11px;"> </h5>
        </div>
      </div>

      <div class="col-md-3">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Admission Date <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input id="basicFlatpickr1" value="<?php echo $currentDate ?>" name="admissionDate" class="form-control flatpickr flatpickr-input active" type="text" placeholder="Select Date..">
          <span> &nbsp;</span>
          <h5 class="error-msg1 hide text-danger" id="err1" style="font-size: 11px;"> </h5>
        </div>
      </div>


      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>First Name <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input type="text" id="first_name" name="firstName" class="form-control" placeholder="Enter First Name">
          <span> &nbsp;</span>
          <h5 class="error-msg3 hide text-danger" id="err3" style="font-size: 11px;"> </h5>
        </div>
      </div>
      <div class="col-md-2">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Last Name <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input type="text" id="last_name" name="lastName" class="form-control" placeholder="Last Name">
          <span> &nbsp;</span>
          <h5 class="error-msg4 hide text-danger" id="err4" style="font-size: 11px;"> </h5>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-md-3">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Gender <span class="required" style="color:red">*</span></label><br>
          <i class="flaticon-user-11"></i>
          <input type="radio" id="male" name="gender" value="1" checked>Male &nbsp;&nbsp;&nbsp;
          <input type="radio" id="female" name="gender" value="2">Female
          <span> &nbsp;</span>
          <h5 class="error-msg5 hide text-danger" id="err5" style="font-size: 11px;"> </h5>
        </div>
      </div>
      <div class="col-md-3">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Date of Birth <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input id="basicFlatpickr2" name="dob" class="form-control flatpickr flatpickr-input active" type="text" placeholder="Select Date..">
          <span> &nbsp;</span>
          <h5 class="error-msg6 hide text-danger" id="err6" style="font-size: 11px;"> </h5>
        </div>
      </div>

      <div class="col-md-3">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Class <span class="required" style="color:red">*</span>&nbsp;&nbsp;&nbsp;&nbsp;</label>
          <i class="flaticon-user-11"></i>
          <select class="selectpicker show-menu-arrow" id="admission_for" name="admissionFor" data-style="form-control" data-live-search="true">
            <option value="">Please select </option>
            <?php

            foreach ($gradeList as $key2 => $grade) {

            ?>
              <option value="<?php echo $key2; ?>"><?php echo $grade; ?></option>
            <?php } ?>
          </select>
          <span> &nbsp;</span>
          <h5 class="error-msg7 hide text-danger" id="err7" style="font-size: 11px;"> </h5>
        </div>
      </div>
      <div class="col-md-3">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Section <span class="required" style="color:red">*</span>&nbsp;&nbsp;&nbsp;&nbsp;</label>
          <i class="flaticon-user-11"></i>
          <select class="selectpicker show-menu-arrow" id="section" name="section" data-style="form-control" data-live-search="true">
            <option value="">Please select </option>
            <?php

            foreach ($sectionsList as $key3 => $section) {

            ?>
              <option value="<?php echo $key3; ?>"><?php echo $section; ?></option>
            <?php } ?>
          </select>
          <span> &nbsp;</span>
          <h5 class="error-msg8 hide text-danger" id="err8" style="font-size: 11px;"> </h5>
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col-md-3">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Reference Type <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <select class="selectpicker show-menu-arrow" id="reference_type" name="referenceType" data-style="form-control" data-live-search="true">
            <option value="">Please select </option>
            <?php

            foreach ($referenceTypeList as $key4 => $referenceType) {

            ?>
              <option value="<?php echo $key4; ?>"><?php echo $referenceType; ?></option>
            <?php } ?>
          </select>
          <span> &nbsp;</span>
          <h5 class="error-msg9 hide text-danger" id="err9" style="font-size: 11px;"> </h5>
        </div>
      </div>
      <div class="col-md-3">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Speaking Language <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input type="text" id="speaking_language" name="speakingLanguage" class="form-control" placeholder="Speaking Language">
          <span> &nbsp;</span>
          <h5 class="error-msg10 hide text-danger" id="err10" style="font-size: 11px;"> </h5>
        </div>
      </div>
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Student Photo </label>
          <i class="flaticon-user-11"></i>
          <input type="file" id="s_photo" name="StudentMaster[student_photo]" class="form-control file-upload" multiple="" accept="image/x-png,image/gif,image/jpeg" />
          <span> &nbsp;</span>
          <h5 class="error-msg12s hide text-danger" id="err12s" style="font-size: 11px;"> </h5>
        </div>
      </div>
      <div class="col-md-2">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Food Type <span class="required" style="color:red">*</span></label><br>
          <i class="flaticon-user-11"></i>
          <input type="radio" id="veg" name="foodType" value="1" checked>Veg &nbsp;&nbsp;
          <input type="radio" id="non_veg" name="foodType" value="0">Non-Veg
          <span> &nbsp;</span>
          <h5 class="error-msg11 hide text-danger" id="err11" style="font-size: 11px;"> </h5>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-md-6">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Street </label>
          <i class="flaticon-mail-26"></i>
          <input type="text" id="street" name="street" class="form-control" placeholder="Enter Street">
          <span> &nbsp;</span>
        </div>
      </div>
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>City </label>
          <i class="flaticon-mail-26"></i>
          <input type="text" id="city" name="city" class="form-control" placeholder="Enter City">
          <span> &nbsp;</span>
        </div>
      </div>
      <div class="col-md-2">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Pincode </label>
          <i class="flaticon-mail-26"></i>
          <input type="text" id="pincode" name="pincode" class="form-control" placeholder="Enter Pincode">
          <span> &nbsp;</span>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Aadhar Photo </label>
          <i class="flaticon-user-11"></i>
          <input type="file" id="aadhar_document" name="StudentMaster[aadhar_document]" class="form-control" multiple="" accept="image/*,application/pdf" />
          <span> &nbsp;</span>
          <h5 class="error-msg12s hide text-danger" id="err12s" style="font-size: 11px;"> </h5>
        </div>
      </div>
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Birth Photo </label>
          <i class="flaticon-user-11"></i>
          <input type="file" id="birth_document" name="StudentMaster[birth_document]" class="form-control " multiple="" accept="image/*,application/pdf" />
          <span> &nbsp;</span>
          <h5 class="error-msg12s hide text-danger" id="err12s" style="font-size: 11px;"> </h5>
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Aadhar No <span class="required" style="color:red">*</span> </label>
          <i class="flaticon-mail-26"></i>
          <input type="text" id="aadhar_no" name="aadhar_no" class="form-control" placeholder="Enter Aadhar No">
          <span> &nbsp;</span>
          <h5 class="error-msg123 hide text-danger" id="err123" style="font-size: 11px;"> </h5>
        </div>
      </div>
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Birth Certificate No <span class="required" style="color:red">*</span> </label>
          <i class="flaticon-mail-26"></i>
          <input type="text" id="birth_certificate_no" name="birth_certificate_no" class="form-control" placeholder="Enter Birth Certificate No ">
          <span> &nbsp;</span>
        </div>
      </div>

    </div>

    <div class="row">
      <legend>Medical Information of Student</legend>
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Blood Group <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <select class="selectpicker show-menu-arrow" id="blood_group" name="bloodGroup" data-style="form-control" data-live-search="true">
            <option value="">Please select </option>
            <?php

            foreach ($bloodGroupList as $key5 => $bloodGroup) {

            ?>
              <option value="<?php echo $key5; ?>"><?php echo $bloodGroup; ?></option>
            <?php } ?>
          </select>
          <span> &nbsp;</span>
          <h5 class="error-msg14 hide text-danger" id="err14" style="font-size: 11px;"> </h5>
        </div>
      </div>
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Has the Student Been Vaccinated? <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <select class="selectpicker show-menu-arrow" id="vaccinated_status" name="vaccinatedStatus" data-style="form-control" data-live-search="true">
            <option value="">Please select </option>
            <?php

            foreach ($vaccinatedStatus as $key6 => $vaccinated) {

            ?>
              <option value="<?php echo $key6; ?>"><?php echo $vaccinated; ?></option>
            <?php } ?>
          </select>
          <span> &nbsp;</span>
          <h5 class="error-msg15 hide text-danger" id="err15" style="font-size: 11px;"> </h5>
        </div>
      </div>
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Student has any Medical Problem? <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <select class="selectpicker show-menu-arrow" id="medical_problem_status" name="medicalProblemStatus" data-style="form-control" data-live-search="true">
            <option value="">Please select </option>
            <?php

            foreach ($medicalProblemStatus as $key7 => $medicalProblem) {

            ?>
              <option value="<?php echo $key7; ?>"><?php echo $medicalProblem; ?></option>
            <?php } ?>
          </select>
          <span> &nbsp;</span>
          <h5 class="error-msg16 hide text-danger" id="err16" style="font-size: 11px;"> </h5>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-md-6 medicalIssueDescription">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Medical Problem <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <textarea rows="3" id="medical_problem" name="medicalProblem" class="form-control" placeholder="Enter Medical Problem"></textarea>
          <span> &nbsp;</span>
          <h5 class="error-msg17 hide text-danger" id="err17" style="font-size: 11px;"> </h5>
        </div>
      </div>
    </div>
    <div class="row">
      <legend>Family Information of Student</legend>
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Father Name <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input type="text" id="father_name" name="fatherName" class="form-control" placeholder="Enter Father Name">
          <span> &nbsp;</span>
          <h5 class="error-msg18 hide text-danger" id="err18" style="font-size: 11px;"> </h5>
        </div>
      </div>
      <!-- <div class="col-md-4 hide">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Father Contact Number <span class="required" style="color:red">*</span></label>
                    <i class="flaticon-user-11"></i>
                    <input type="text" id="f_contactno" name="fcontactNo" class="form-control" placeholder="Enter Contact Number">
                    <span> &nbsp;</span>
                    <h5 class="error-msg19 hide text-danger" id="err19" style="font-size: 11px;"> </h5>
                  </div>
                </div> -->

      <div class="col-md-3">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Father Occupation <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input type="text" id="f_occupation" name="foccupation" class="form-control" placeholder="Enter Occupation">
          <span> &nbsp;</span>
          <h5 class="error-msg20 hide text-danger" id="err20" style="font-size: 11px;"> </h5>
        </div>
      </div>
      <div class="col-md-2">
        <label>have Sibling? <span class="required" style="color:red">*</span></label><br>
        <input type="radio" id="havesiblingyes" name="haveSibling" value="1">Yes &nbsp;&nbsp;&nbsp;
        <input type="radio" id="havesiblingno" name="haveSibling" value="2" checked>No

      </div>

      <div class="col-md-3 siblingdiv">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Sibling<span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <select class="selectpicker show-menu-arrow" id="sibling" name="sibling" data-style="form-control" data-live-search="true">
            <option value="">Please select </option>
            <?php

            foreach ($siblingList as $key6 => $sibling) {

            ?>
              <option value="<?php echo $key6; ?>"><?php echo $sibling; ?></option>
            <?php } ?>
          </select>
          <span> &nbsp;</span>
          <h5 class="error-msg201 hide text-danger" id="err201" style="font-size: 11px;"> </h5>
        </div>
      </div>


    </div>
    <div class="row">
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Father Email Id</label>
          <i class="flaticon-user-11"></i>
          <input type="email" id="f_email" name="femail" class="form-control" placeholder="Enter Email Id">
          <span> &nbsp;</span>
        </div>
      </div>
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Father Photo </label>
          <i class="flaticon-user-11"></i>
          <input type="file" id="f_photo" name="StudentMaster[father_photo]" class="form-control file-upload" multiple="" accept="image/x-png,image/gif,image/jpeg" />
          <span> &nbsp;</span>
          <h5 class="error-msg21f hide text-danger" id="err21f" style="font-size: 11px;"> </h5>
        </div>
      </div>
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Mother Name <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input type="text" id="mother_name" name="motherName" class="form-control" placeholder="Enter Mother Name">
          <span> &nbsp;</span>
          <h5 class="error-msg22 hide text-danger" id="err22" style="font-size: 11px;"> </h5>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Mother Contact Number <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input type="text" id="m_contactno" name="mcontactNo" class="form-control" placeholder="Enter Contact Number">
          <span> &nbsp;</span>
          <h5 class="error-msg23 hide text-danger" id="err23" style="font-size: 11px;"> </h5>

        </div>
      </div>
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Mother occupation <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input type="text" id="m_occupation" name="moccupation" class="form-control" placeholder="Enter Occupation">
          <span> &nbsp;</span>
          <h5 class="error-msg24 hide text-danger" id="err24" style="font-size: 11px;"> </h5>

        </div>
      </div>
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Mother Email Id </label>
          <i class="flaticon-user-11"></i>
          <input type="email" id="m_email" name="memail" class="form-control" placeholder="Enter Email Id">
          <span> &nbsp;</span>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Mother Photo </label>
          <i class="flaticon-user-11"></i>
          <input type="file" id="m_photo" name="StudentMaster[mother_photo]" class="form-control file-upload" multiple="" accept="image/x-png,image/gif,image/jpeg" />
          <span> &nbsp;</span>
          <h5 class="error-msg25m hide text-danger" id="err25m" style="font-size: 11px;"> </h5>
        </div>
      </div>
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Emergency Contact Name</label>
          <i class="flaticon-user-11"></i>
          <input type="text" id="e_contactName" name="emergencyContactName" class="form-control" placeholder="Enter Guardian Name">
          <span> &nbsp;</span>
        </div>
      </div>
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Emergency Contact Number </label>
          <i class="flaticon-user-11"></i>
          <input type="text" id="e_contactno" name="emergencyContactNo" class="form-control" placeholder="Enter Contact Number">
          <span> &nbsp;</span>
          <h5 class="error-msg25 hide text-danger" id="err25" style="font-size: 11px;"> </h5>
        </div>
      </div>
    </div>

    <div class="modal-footer" style="border-top: 0 none;">
      <input class="btn admission-create" type="submit" id="btn-add" style="background-color: #4361ee;color: #fff;font-weight: 600;border: 1px solid #4361ee;padding: 10px 25px;" value="Submit">
      <button class="btn" data-dismiss="modal" style="margin-top:5px;"> <i class="flaticon-delete-1"></i> Discard</button>
    </div>
  </form>
</div>

<script src="<?php echo $domainUrl . 'web/lib/js/jquery.min.js' ?>" type="text/javascript"></script>

<script>
  var url = "<?php echo $domainUrl . 'students-information/'; ?>";
  var apiUrl = "<?php echo $domainUrl . 'students-information-api/'; ?>";
  $(document).ready(function() {


    document.querySelectorAll('.file-upload').forEach(input => {
      input.addEventListener('change', function(event) {
        let allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];
        let files = event.target.files;

        for (let file of files) {
          let fileExtension = file.name.split('.').pop().toLowerCase();
          if (!allowedExtensions.includes(fileExtension)) {
            alert('Invalid file type! Only JPG, JPEG, PNG, and GIF are allowed.');
            event.target.value = ''; // Clear the input
            return;
          }
        }
      });
    });


    $(".medicalIssueDescription").hide();
    $('#basicFlatpickr1').datepicker({
      format: 'dd-mm-yyyy'
    });

    $('#basicFlatpickr2').datepicker({
      format: 'dd-mm-yyyy'
    });
    $("#sibling").selectpicker({
      'noneSelectedText': 'Please select'
    });
    $("#academic_year").selectpicker({
      'noneSelectedText': 'Please select'
    });
    $("#admission_for").selectpicker({
      'noneSelectedText': 'Please select'
    });
    $("#reference_type").selectpicker({
      'noneSelectedText': 'Please select'
    });
    $("#blood_group").selectpicker({
      'noneSelectedText': 'Please select'
    });
    $("#vaccinated_status").selectpicker({
      'noneSelectedText': 'Please select'
    });
    $("#medical_problem_status").selectpicker({
      'noneSelectedText': 'Please select'
    });
    $("#section").selectpicker({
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
        url: apiUrl + 'get-admission-details',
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
        url: apiUrl + 'get-admission-details',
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
        rows = rows + '<td>' + value.admissionNo + '</td>';
        rows = rows + '<td>' + value.studentName + '</td>';
        rows = rows + '<td>' + value.contactNumber + '</td>';
        if (value.status == 1) {
          rows = rows + '<td>' + value.className + ' - ' + '<span class="text-success" style="font-weight:bold;">' + 'Active' + '</span>' + '</td>';
        } else {
          rows = rows + '<td>' + value.className + ' - ' + '<span class="text-danger" style="font-weight:bold;">' + 'Inactive' + '</span>' + '</td>';
        }
        if (value.paymentStatus == null) {
          rows = rows + '<td>' + '<span class="text-success" style="font-weight:bold;">' + 'Paid' + '</span>' + '</td>';
        } else {
          rows = rows + '<td>' + '<span class="text-danger" style="font-weight:bold;">' + 'Unpaid' + '</span>' + '</td>';
        }
        rows = rows + '<td class="skip-export" style="width:100px; text-align:center;"data-id="' + value.id + '">';
        rows = rows + '<a class="glyphicon glyphicon-edit icons updateData" data-toggle="modal" data-target="#update"></a>';
        rows = rows + '<a class="glyphicon glyphicon-trash icons remove-item"></a>';
        rows = rows + '</td>';
        rows = rows + '</tr>';
      });



      $("tbody").html(rows);
    }

    $(".siblingdiv").hide();
    const siblings = document.getElementsByName('haveSibling');

    siblings.forEach(radio => {
      radio.onclick = function() {
        if (this.value == 1) {
          $(".siblingdiv").show();
        } else {
          $(".siblingdiv").hide();
        }
      };
    });



    /* Create new Item */
    function validateform() {
      var date = $("#basicFlatpickr1").val();
      var academicYear = $("#academic_year").val();
      var firstName = $("#first_name").val();
      var lastName = $("#last_name").val();
      var dob = $("#basicFlatpickr2").val();
      var grade = $("#admission_for").val();
      var section = $("#section").val();
      var referenceType = $("#reference_type").val();
      var speakingLanguage = $("#speaking_language").val();
      var address = $("#address").val();
      var bloodGroup = $("#blood_group").val();
      var vaccinatedStatus = $("#vaccinated_status").val();
      var medicalProblemStatus = $("#medical_problem_status").val();
      var medicalProblem = $("#medical_problem").val();
      var fatherName = $("#father_name").val();
      var fcontactNo = $("#f_contactno").val();
      var regex = /^[0-9 ]+$/;
      var isValidFatherNumber = regex.test(document.getElementById("f_contactno").value);
      var foccupation = $("#f_occupation").val();
      var motherName = $("#mother_name").val();
      var mcontactNo = $("#m_contactno").val();
      var isValidMotherNumber = regex.test(document.getElementById("m_contactno").value);
      var moccupation = $("#m_occupation").val();
      var isValidEmergencyNumber = regex.test(document.getElementById("m_contactno").value);
      const haveSibling = document.querySelector('input[name="haveSibling"]:checked').value;
      var sibling = $("#sibling").val();
      var aadharNo = $("#aadhar_no").val();

      $('.text-danger').show();
      if (date == '') {
        $('#err1').removeClass("hide");
        $('#err1').html("Admission date cannot be blank.");
        return false;
      } else {
        $('#err1').addClass("hide");
      }

      if (academicYear == '') {
        $('#err2').removeClass("hide");
        $('#err2').html("Please select academic year.");
        return false;
      } else {
        $('#err2').addClass("hide");
      }

      if (firstName == '') {
        $('#err3').removeClass("hide");
        $('#err3').html("First name cannot be empty.");
        return false;
      } else {
        $('#err3').addClass("hide");
      }



      // if (gender == '') {
      //   $('#err5').removeClass("hide");
      //   $('#err5').html("Last name cannot be empty.");
      //   return false;
      // } else {
      //   $('#err5').addClass("hide");
      // }

      if (dob == '') {
        $('#err6').removeClass("hide");
        $('#err6').html("Date of birth cannot be blank.");
        return false;
      } else {
        $('#err6').addClass("hide");
      }

      if (grade == '') {
        $('#err7').removeClass("hide");
        $('#err7').html("Please select grade.");
        return false;
      } else {
        $('#err7').addClass("hide");
      }

      if (section == '') {
        $('#err8').removeClass("hide");
        $('#err8').html("Please select section.");
        return false;
      } else {
        $('#err8').addClass("hide");
      }

      if (referenceType == '') {
        $('#err9').removeClass("hide");
        $('#err9').html("Please select reference type.");
        return false;
      } else {
        $('#err9').addClass("hide");
      }

      if (speakingLanguage == '') {
        $('#err10').removeClass("hide");
        $('#err10').html("Language cannot be empty.");
        return false;
      } else {
        $('#err10').addClass("hide");
      }

      if (aadharNo == '') {
        $('#err123').removeClass("hide");
        $('#err123').html("Aadhar No cannot be empty.");
        return false;
      } else {
        $('#err123').addClass("hide");
      }

      // if (foodType == '') {
      //   $('#err11').removeClass("hide");
      //   $('#err11').html("Please select religion.");
      //   return false;
      // } else {
      //   $('#err11').addClass("hide");
      // }


      if (address == '') {
        $('#err13').removeClass("hide");
        $('#err13').html("Address cannot be empty.");
        return false;
      } else {
        $('#err13').addClass("hide");
      }

      if (bloodGroup == '') {
        $('#err14').removeClass("hide");
        $('#err14').html("Blood group cannot be empty.");
        return false;
      } else {
        $('#err14').addClass("hide");
      }

      if (vaccinatedStatus == '') {
        $('#err15').removeClass("hide");
        $('#err15').html("Please select.");
        return false;
      } else {
        $('#err15').addClass("hide");
      }

      if (medicalProblemStatus == '') {
        $('#err16').removeClass("hide");
        $('#err16').html("Please select.");
        return false;
      } else {
        $('#err16').addClass("hide");
      }

      if (medicalProblemStatus == 1) {
        if (medicalProblem == '') {
          $('#err17').removeClass("hide");
          $('#err17').html("Medical problem cannot be empty.");
          return false;
        } else {
          $('#err17').addClass("hide");
        }
      }
      if (fatherName == '') {
        $('#err18').removeClass("hide");
        $('#err18').html("Father name cannot be empty.");
        return false;
      } else {
        $('#err18').addClass("hide");
      }

      if (fcontactNo == '') {
        $('#err19').removeClass("hide");
        $('#err19').html("Contact number cannot be empty.");
        return false;
      } else {
        $('#err19').addClass("hide");
      }

      if (!isValidFatherNumber) {
        $('#err19').removeClass("hide");
        $('#err19').html("Contact number must be use numbers.");
        return false;
      } else {
        $('#err19').addClass("hide");
      }

      if (foccupation == '') {
        $('#err20').removeClass("hide");
        $('#err20').html("Occupation cannot be empty.");
        return false;
      } else {
        $('#err20').addClass("hide");
      }
      if (haveSibling == '1') {
        if (sibling == '') {
          $('#err201').removeClass("hide");
          $('#err201').html("Sibling cannot be empty.");
          return false;
        } else {
          $('#err201').addClass("hide");
        }
      }
      if (motherName == '') {
        $('#err22').removeClass("hide");
        $('#err22').html("Mother name cannot be empty.");
        return false;
      } else {
        $('#err22').addClass("hide");
      }

      if (mcontactNo == '') {
        $('#err23').removeClass("hide");
        $('#err23').html("Contact number cannot be empty.");
        return false;
      } else {
        $('#err23').addClass("hide");
      }

      if (!isValidMotherNumber) {
        $('#err23').removeClass("hide");
        $('#err23').html("Contact number must be use numbers.");
        return false;
      } else {
        $('#err23').addClass("hide");
      }

      if (moccupation == '') {
        $('#err24').removeClass("hide");
        $('#err24').html("occupation cannot be empty.");
        return false;
      } else {
        $('#err24').addClass("hide");
      }

      if (!isValidEmergencyNumber) {
        $('#err25').removeClass("hide");
        $('#err25').html("Contact number must be use numbers.");
        return false;
      } else {
        $('#err25').addClass("hide");
      }

    }

    //       $("#s_photo").on("change", function (e) {
    //         $('.text-danger').show();
    //     var studentPhoto = document.getElementById("s_photo");
    //   if(studentPhoto.files[0].size > 18084)
    //   {
    //     $('#err12s').removeClass("hide");
    //       $('#err12s').html("File size is too large.");
    //       studentPhoto.value = "";
    //       return false;
    //     } else {
    //       $('#err12s').addClass("hide");
    //     }
    // });

    // $("#f_photo").on("change", function (e) {
    //         $('.text-danger').show();
    //     var fatherPhoto = document.getElementById("f_photo");
    //   if(fatherPhoto.files[0].size > 18084)
    //   {
    //     $('#err21f').removeClass("hide");
    //       $('#err21f').html("File size is too large.");
    //       fatherPhoto.value = "";
    //       return false;
    //     } else {
    //       $('#err21f').addClass("hide");
    //     }
    // });

    // $("#m_photo").on("change", function (e) {
    //         $('.text-danger').show();
    //     var motherPhoto = document.getElementById("m_photo");
    //   if(motherPhoto.files[0].size > 18084)
    //   {
    //     $('#err25m').removeClass("hide");
    //       $('#err25m').html("File size is too large.");
    //       motherPhoto.value = "";
    //       return false;
    //     } else {
    //       $('#err25m').addClass("hide");
    //     }
    // });

    $(document).on('keypress', '#f_contactno', function(e) {

      if ($(e.target).prop('value').length >= 10) {
        if (e.keyCode != 32) {
          return false
        }
      }
    });

    $(document).on('keypress', '#m_contactno', function(e) {

      if ($(e.target).prop('value').length >= 10) {
        if (e.keyCode != 32) {
          return false
        }
      }
    });

    $(document).on('keypress', '#e_contactno', function(e) {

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
          var data = new FormData();

          //Form data
          var form_data = $(this).serializeArray();
          console.log('form_data', form_data);
          $.each(form_data, function(key, input) {
            data.append(input.name, input.value);
          });
          //File data
          var sfile_data = $('input[name="StudentMaster[student_photo]"]')[0].files;
          console.log('sfile_data', sfile_data);
          for (var s = 0; s < sfile_data.length; s++) {
            data.append("StudentMaster[student_photo]", sfile_data[s]);
          }

          var ffile_data = $('input[name="StudentMaster[father_photo]"]')[0].files;
          for (var f = 0; f < ffile_data.length; f++) {
            data.append("StudentMaster[father_photo]", ffile_data[f]);
          }

          var mfile_data = $('input[name="StudentMaster[mother_photo]"]')[0].files;
          for (var m = 0; m < mfile_data.length; m++) {
            data.append("StudentMaster[mother_photo]", mfile_data[m]);
          }

          var aadharfile_data = $('input[name="StudentMaster[aadhar_document]"]')[0].files;
          for (var aadhar = 0; aadhar < aadharfile_data.length; aadhar++) {
            data.append("StudentMaster[aadhar_document]", aadharfile_data[aadhar]);
          }

          var birth_document_data = $('input[name="StudentMaster[birth_document]"]')[0].files;
          for (var bm = 0; bm < birth_document_data.length; bm++) {
            data.append("StudentMaster[birth_document]", birth_document_data[bm]);
          }

          //Custom data
          data.append('key', 'value');
          console.log('sss', data);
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
                processData: false,
                contentType: false,
                url: apiUrl + 'create-admission',
                // data: $(this).serialize() + '&photo=' + file_data,
                // data: formValues,
                data: data,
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
                    text: "Students Admission Details Created Successfully!",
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

    $('#course_name').on('input', function() {

      var gradeName = $(this).val();
      var existId = 0;
      $.ajax({
        url: url + 'check-grade',
        data: {
          'gradeName': gradeName,
          'id': existId
        },
        type: 'POST',
        success: function(response) {

          if (response == 1) {
            $('.text-danger').show();
            $('.error-msg1').removeClass("hide");
            $('.error-msg1').html("Grade name is already exist");
            $(".expenseCategory-create").addClass("disabled");
            return false;
          } else {
            $(".expenseCategory-create").removeClass("disabled");
            $('.error-msg1').addClass("hide");
          }

        },
        error: function(error) {
          console.log(error);
        }
      });

    });

    $("#medical_problem_status").change(function() {
      var value = $(this).val();
      if (value == 1) {
        $(".medicalIssueDescription").show();
      } else {
        $(".medicalIssueDescription").hide();
      }
    });
  });
</script>

<script>
  //Autocomplete textbox coding using Ajax Call
  const getContactNumber = document.getElementById('f_contactno');
  const result = document.getElementById('result');

  function checkLength(eventType) {

    const value = getContactNumber.value;
    const selectionStart = getContactNumber.selectionStart;
    const selectionEnd = getContactNumber.selectionEnd;
    const selectionLength = selectionEnd - selectionStart;
    const isSelection = selectionLength > 0;

    const length = isSelection ? selectionLength : value.length;
    console.log('length===', length);
    if (length == 10) {
      $.ajax({
        url: apiUrl + 'enquiry-data',
        data: {
          'contactNumber': value

        },
        type: 'POST',
        success: function(response) {
          var response1 = JSON.parse(response);
          console.log('response1', response1);
          const allEmpty = Object.values(response1).every(value => value === "");
          if (allEmpty) {
            console.log("All values are empty.");
         


          } else {


            $('#first_name').val(response1.studentName);
            $('#father_name').val(response1.fatherName);

            $('#mother_name').val(response1.motherName);
            $('#m_contactno').val(response1.motherNumber);
            $('#f_email').val(response1.f_email);
            $('#m_email').val(response1.mother_email);
            $('#admission_for').val(response1.admissionFor).trigger('change');
            $('#reference_type').val(response1.referenceType).trigger('change');
            $('#basicFlatpickr2').val(response1.dob);
            $('#mother_email').val(response1.mother_email);
            $('#f_occupation').val(response1.f_occupation);
            $('#m_occupation').val(response1.m_occupation);

          }


          console.log('response1===ssempty', response1);


          // $('#f_contactno').val(response1.fatherNumber);


        },
        error: function(error) {
          console.log(error);
        }
      });
    }
  }
  const textInputss = document.getElementById('f_contactno');
  // Trigger on input changes
  textInputss.addEventListener('input', () => checkLength('input'));

  // Trigger on text selection changes
  textInputss.addEventListener('selectionchange', () => {

    if (document.activeElement === textInputss) {
      // checkLength('selectionchange');
      console.log("iffff ");
    } else {
      checkLength(textInputss)
      console.log("else ");
    }
  });

  $.ajax({
    url: apiUrl + 'contacts-search',

    type: 'POST',
    success: function(response) {

      var response1 = JSON.parse(response);
      locationList = response1;
      autocomplete(document.getElementById("f_contactno"), locationList);
    },
    error: function(error) {
      console.log(error);
    }
  });


  function autocomplete(inp, arr) {
    /*the autocomplete function takes two arguments,
    the text field element and an array of possible autocompleted values:*/
    var currentFocus;
    /*execute a function when someone writes in the text field:*/
    inp.addEventListener("input", function(e) {
      var a, b, i, val = this.value;
      /*close any already open lists of autocompleted values*/
      closeAllLists();
      if (!val) {
        return false;
      }
      currentFocus = -1;
      /*create a DIV element that will contain the items (values):*/
      a = document.createElement("DIV");
      a.setAttribute("id", this.id + "autocomplete-list");
      a.setAttribute("class", "autocomplete-items");
      /*append the DIV element as a child of the autocomplete container:*/
      this.parentNode.appendChild(a);
      /*for each item in the array...*/
      for (i = 0; i < arr.length; i++) {
        /*check if the item starts with the same letters as the text field value:*/
        if (arr[i].substr(0, val.length).toUpperCase() == val.toUpperCase()) {
          /*create a DIV element for each matching element:*/
          b = document.createElement("DIV");
          /*make the matching letters bold:*/
          b.innerHTML = "<strong>" + arr[i].substr(0, val.length) + "</strong>";
          b.innerHTML += arr[i].substr(val.length);
          /*insert a input field that will hold the current array item's value:*/
          b.innerHTML += "<input type='hidden' value='" + arr[i] + "'>";
          /*execute a function when someone clicks on the item value (DIV element):*/
          b.addEventListener("click", function(e) {
            /*insert the value for the autocomplete text field:*/
            inp.value = this.getElementsByTagName("input")[0].value;
            /*close the list of autocompleted values,
            (or any other open lists of autocompleted values:*/
            closeAllLists();
          });
          a.appendChild(b);
        }
      }
    });
    /*execute a function presses a key on the keyboard:*/
    inp.addEventListener("keydown", function(e) {
      var x = document.getElementById(this.id + "autocomplete-list");
      if (x) x = x.getElementsByTagName("div");
      if (e.keyCode == 40) {
        /*If the arrow DOWN key is pressed,
        increase the currentFocus variable:*/
        currentFocus++;
        /*and and make the current item more visible:*/
        addActive(x);
      } else if (e.keyCode == 38) { //up
        /*If the arrow UP key is pressed,
        decrease the currentFocus variable:*/
        currentFocus--;
        /*and and make the current item more visible:*/
        addActive(x);
      } else if (e.keyCode == 13) {
        /*If the ENTER key is pressed, prevent the form from being submitted,*/
        e.preventDefault();
        if (currentFocus > -1) {
          /*and simulate a click on the "active" item:*/
          if (x) x[currentFocus].click();
        }
      }
    });

    function addActive(x) {
      /*a function to classify an item as "active":*/
      if (!x) return false;
      /*start by removing the "active" class on all items:*/
      removeActive(x);
      if (currentFocus >= x.length) currentFocus = 0;
      if (currentFocus < 0) currentFocus = (x.length - 1);
      /*add class "autocomplete-active":*/
      x[currentFocus].classList.add("autocomplete-active");
    }

    function removeActive(x) {
      /*a function to remove the "active" class from all autocomplete items:*/
      for (var i = 0; i < x.length; i++) {
        x[i].classList.remove("autocomplete-active");
      }
    }

    function closeAllLists(elmnt) {
      /*close all autocomplete lists in the document,
      except the one passed as an argument:*/
      var x = document.getElementsByClassName("autocomplete-items");
      for (var i = 0; i < x.length; i++) {
        if (elmnt != x[i] && elmnt != inp) {
          x[i].parentNode.removeChild(x[i]);
        }
      }
    }
    /*execute a function when someone clicks in the document:*/
    document.addEventListener("click", function(e) {
      closeAllLists(e.target);
    });
  }
</script>