<?php

use yii\widgets\ActiveForm;
use yii\helpers\Html;
use yii\web\View;
use yii\helpers\ArrayHelper;
use app\components\Helper;
use yii\bootstrap\Modal;

// pr($model2);
?>

<style>
  .btn {
    margin-top: 5px;
  }
</style>

<div id="modalUpdate">
  <div class="customer-form form-vertical">
    <form id="addContactModalTitle">
      <input type="hidden" name="id" value="<?php echo $model['id']; ?>" class="edit-id">
      <input type="hidden" name="academicYear" value="<?php echo $model['academic_year']; ?>">
      <div class="row">
        <legend>Student Infomation</legend>
        <div class="col-md-3">
          <div class="contact-name" style="padding-top: 0px;">
            <label>Admission Date <span class="required" style="color:red">*</span></label>
            <i class="flaticon-user-11"></i>
            <input id="editbasicFlatpickr1" value="<?php echo date('d-m-Y', strtotime($model['admission_date'])); ?>" name="admissionDate" class="form-control flatpickr flatpickr-input active" type="text" placeholder="Select Date..">
            <span> &nbsp;</span>
            <h5 class="error-msg111 hide text-danger" id="err111" style="font-size: 11px;"> </h5>
          </div>
        </div>
        <div class="col-md-3">
          <div class="contact-name" style="padding-top: 0px;">
            <label>Academic Year<span class="required" style="color:red"> *</span></label>
            <i class="flaticon-user-11"></i>
            <select class="selectpicker show-menu-arrow" id="editacademic_year" name="academicYear" data-style="form-control" data-live-search="true">
              <option value="">Please select </option>
              <?php
              foreach ($academicYearList as $key1 => $academicYear) {
                $selectedAcademicYear = \app\components\Helper::getAcademicYearInfo($model2['academic_year']);
                $selected = '';
                if ($selectedAcademicYear == $academicYear) {
                  $selected = "selected";
                }
              ?>
                <option data-tokens="<?php echo $key1; ?>" value="<?php echo $key1; ?>" <?= $selected ?>><?php echo $academicYear; ?></option>
              <?php } ?>
            </select>
            <span> &nbsp;</span>
            <h5 class="error-msg112 hide text-danger" id="err112" style="font-size: 11px;"> </h5>
          </div>
        </div>
        <div class="col-md-4">
          <div class="contact-name" style="padding-top: 0px;">
            <label>First Name <span class="required" style="color:red">*</span></label>
            <i class="flaticon-user-11"></i>
            <input type="text" id="editfirst_name" value="<?php echo $model['first_name']; ?>" name="firstName" class="form-control" placeholder="Enter First Name">
            <span> &nbsp;</span>
            <h5 class="error-msg113 hide text-danger" id="err113" style="font-size: 11px;"> </h5>
          </div>
        </div>


        <div class="col-md-2">
          <div class="contact-name" style="padding-top: 0px;">
            <label>Last Name <span class="required" style="color:red">*</span></label>
            <i class="flaticon-user-11"></i>
            <input type="text" id="editlast_name" value="<?php echo $model['last_name']; ?>" name="lastName" class="form-control" placeholder="Last Name">
            <span> &nbsp;</span>
            <h5 class="error-msg114 hide text-danger" id="err114" style="font-size: 11px;"> </h5>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-md-3">
          <div class="contact-name" style="padding-top: 0px;">
            <label>Gender <span class="required" style="color:red">*</span></label><br>
            <i class="flaticon-user-11"></i>
            <input type="radio" id="editmale" name="gender" value="1">Male &nbsp;&nbsp;&nbsp;
            <input type="radio" id="editfemale" name="gender" value="2">Female

            <span> &nbsp;</span>
            <h5 class="error-msg115 hide text-danger" id="err115" style="font-size: 11px;"> </h5>
          </div>
        </div>
        <div class="col-md-3">
          <div class="contact-name" style="padding-top: 0px;">
            <label>Date of Birth <span class="required" style="color:red">*</span></label>
            <i class="flaticon-user-11"></i>
            <input id="editbasicFlatpickr2" value="<?php echo date('d-m-Y', strtotime($model['date_of_birth'])); ?>" name="dob" class="form-control flatpickr flatpickr-input active" type="text" placeholder="Select Date..">
            <span> &nbsp;</span>
            <h5 class="error-msg116 hide text-danger" id="err116" style="font-size: 11px;"> </h5>
          </div>
        </div>
        <div class="col-md-3">
          <div class="contact-name" style="padding-top: 0px;">
            <label>Class <span class="required" style="color:red">*</span>&nbsp;&nbsp;&nbsp;&nbsp;</label>
            <i class="flaticon-user-11"></i>
            <select class="selectpicker show-menu-arrow" id="editadmission_for" name="admissionFor" data-style="form-control" data-live-search="true">
              <option value="">Please select </option>
              <?php
              foreach ($gradeList as $key2 => $grade) {
                $selectedGrade = \app\components\Helper::getGradeInfo($model2['class']);
                $selected = '';
                if ($selectedGrade == $grade) {
                  $selected = "selected";
                }
              ?>
                <option data-tokens="<?php echo $key2; ?>" value="<?php echo $key2; ?>" <?= $selected ?>><?php echo $grade; ?></option>
              <?php } ?>
            </select>
            <span> &nbsp;</span>
            <h5 class="error-msg117 hide text-danger" id="err117" style="font-size: 11px;"> </h5>
          </div>
        </div>
        <div class="col-md-3">
          <div class="contact-name" style="padding-top: 0px;">
            <label>Section <span class="required" style="color:red">*</span>&nbsp;&nbsp;&nbsp;&nbsp;</label>
            <i class="flaticon-user-11"></i>
            <select class="selectpicker show-menu-arrow" id="editsection" name="section" data-style="form-control" data-live-search="true">
              <option value="">Please select </option>
              <?php
              foreach ($sectionsList as $key3 => $section) {
                $selectedSection = \app\components\Helper::getSectionInfo($model2['section']);
                $selected = '';
                if ($selectedSection == $section) {
                  $selected = "selected";
                }
              ?>
                <option data-tokens="<?php echo $key3; ?>" value="<?php echo $key3; ?>" <?= $selected ?>><?php echo $section; ?></option>
              <?php } ?>
            </select>
            <span> &nbsp;</span>
            <h5 class="error-msg118 hide text-danger" id="err118" style="font-size: 11px;"> </h5>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-md-3">
          <div class="contact-name" style="padding-top: 0px;">
            <label>Reference Type <span class="required" style="color:red">*</span></label>
            <i class="flaticon-user-11"></i>
            <select class="selectpicker show-menu-arrow" id="editreference_type" name="referenceType" data-style="form-control" data-live-search="true">
              <option value="">Please select </option>
              <?php
              foreach ($referenceTypeList as $key4 => $referenceType) {
                $selectedReferenceType = \app\components\Helper::getReferenceTypeInfo($model['reference_type']);
                $selected = '';
                if ($selectedReferenceType == $referenceType) {
                  $selected = "selected";
                }
              ?>
                <option data-tokens="<?php echo $key4; ?>" value="<?php echo $key4; ?>" <?= $selected ?>><?php echo $referenceType; ?></option>
              <?php } ?>
            </select>
            <span> &nbsp;</span>
            <h5 class="error-msg119 hide text-danger" id="err119" style="font-size: 11px;"> </h5>
          </div>
        </div>
        <div class="col-md-3">
          <div class="contact-name" style="padding-top: 0px;">
            <label>Speaking Language <span class="required" style="color:red">*</span></label>
            <i class="flaticon-user-11"></i>
            <input type="text" id="speaking_language" value="<?php echo $model['speaking_languages']; ?>" name="speakingLanguage" class="form-control" placeholder="Last Name">
            <span> &nbsp;</span>
            <h5 class="error-msg120 hide text-danger" id="err120" style="font-size: 11px;"> </h5>
          </div>
        </div>
        <div class="col-md-4">
          <div class="contact-name" style="padding-top: 0px;">
            <label>Student Photo <span class="required" style="color:red">*</span></label>
            <i class="flaticon-user-11"></i>
            <input type="file" value="<?php echo 'ddddd'; ?>" id="edits_photo" name="StudentMaster[student_photo]" class="form-control">
            <img id="e_sphoto" src="" style="height:80px" />
            <span> &nbsp;</span>
            <h5 class="error-msg121s hide text-danger" id="err121s" style="font-size: 11px;"> </h5>
          </div>
        </div>
        <div class="col-md-2">
          <div class="contact-name" style="padding-top: 0px;">
            <label>Food Type <span class="required" style="color:red">*</span></label><br>
            <i class="flaticon-user-11"></i>
            <input type="radio" id="editveg" name="foodType" value="1" checked>Veg &nbsp;&nbsp;
            <input type="radio" id="editnon_veg" name="foodType" value="0">Non-Veg
            <span> &nbsp;</span>
            <h5 class="error-msg122 hide text-danger" id="err122" style="font-size: 11px;"> </h5>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-md-6">
          <div class="contact-name" style="padding-top: 0px;">
            <label>Street </label>
            <i class="flaticon-mail-26"></i>
            <input type="text" id="editstreet" value="<?php echo $model['street']; ?>" name="street" class="form-control" placeholder="Enter Street">
            <span> &nbsp;</span>
          </div>
        </div>

        <div class="col-md-4">
          <div class="contact-name" style="padding-top: 0px;">
            <label>City </label>
            <i class="flaticon-mail-26"></i>
            <input type="text" id="editcity" value="<?php echo $model['city']; ?>" name="city" class="form-control" placeholder="Enter City">
            <span> &nbsp;</span>
          </div>
        </div>
        <div class="col-md-2">
          <div class="contact-name" style="padding-top: 0px;">
            <label>Pincode </label>
            <i class="flaticon-mail-26"></i>
            <input type="text" id="editpincode" value="<?php echo $model['pincode']; ?>" name="pincode" class="form-control" placeholder="Enter Pincode">
            <span> &nbsp;</span>
          </div>
        </div>
      </div>
      <div clas="row">
        <div class="col-md-4">
          <div class="contact-name" style="padding-top: 0px;">
            <label>Aadhar Document <span class="required" style="color:red">*</span></label>
            <i class="flaticon-user-11"></i>
            <input type="file" value="<?php echo 'ddddd'; ?>" id="edits_aadhar" name="StudentMaster[aadhar_document]" class="form-control">
            <img id="edits_aadhar_photo" src="" style="height:80px" />
            <span> &nbsp;</span>

          </div>
        </div>
        <div class="col-md-4">
          <div class="contact-name" style="padding-top: 0px;">
            <label>Birth Document <span class="required" style="color:red">*</span></label>
            <i class="flaticon-user-11"></i>
            <input type="file" value="<?php echo 'ddddd'; ?>" id="edits_birth" name="StudentMaster[birth_document]" class="form-control">
            <img id="edits_birth_photo" src="" style="height:80px" />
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
            <select class="selectpicker show-menu-arrow" id="editblood_group" name="bloodGroup" data-style="form-control" data-live-search="true">
              <option value="">Please select </option>
              <?php
              foreach ($bloodGroupList as $key5 => $bloodGroup) {
                $selectedBloodGroup = \app\components\Helper::getBloodGroupInfo($model['blood_group']);
                $selected = '';
                if ($selectedBloodGroup == $bloodGroup) {
                  $selected = "selected";
                }
              ?>
                <option data-tokens="<?php echo $key5; ?>" value="<?php echo $key5; ?>" <?= $selected ?>><?php echo $bloodGroup; ?></option>
              <?php } ?>
            </select>
            <span> &nbsp;</span>
            <h5 class="error-msg124 hide text-danger" id="err124" style="font-size: 11px;"> </h5>
          </div>
        </div>
        <div class="col-md-4">
          <div class="contact-name" style="padding-top: 0px;">
            <label>Has the Student Been Vaccinated? <span class="required" style="color:red">*</span></label>
            <i class="flaticon-user-11"></i>
            <select class="selectpicker show-menu-arrow" id="editvaccinated_status" name="vaccinatedStatus" data-style="form-control" data-live-search="true">
              <option value="">Please select </option>
              <?php
              foreach ($vaccinatedStatus as $key6 => $status) {
                $vaccineStatusInfo = Yii::$app->params['vaccineStatus'];
                $selected = '';
                if ($vaccineStatusInfo[$model['vaccinated_status']] == $status) {
                  $selected = "selected";
                }
              ?>
                <option data-tokens="<?php echo $key6; ?>" value="<?php echo $key6; ?>" <?= $selected ?>><?php echo $status; ?></option>
              <?php } ?>
            </select>
            <span> &nbsp;</span>
            <h5 class="error-msg125 hide text-danger" id="err125" style="font-size: 11px;"> </h5>
          </div>
        </div>
        <div class="col-md-4">
          <div class="contact-name" style="padding-top: 0px;">
            <label>Student has any Medical Problem? <span class="required" style="color:red">*</span></label>
            <i class="flaticon-user-11"></i>
            <select class="selectpicker show-menu-arrow" id="editmedical_problem_status" name="medicalProblemStatus" data-style="form-control" data-live-search="true">
              <option value="">Please select </option>
              <?php
              foreach ($medicalProblemStatus as $key7 => $medicalIssue) {
                $medicalIssueInfo = Yii::$app->params['vaccineStatus'];
                $selected = '';
                if ($medicalIssueInfo[$model['medical_problem_status']] == $medicalIssue) {
                  $selected = "selected";
                }
              ?>
                <option data-tokens="<?php echo $key7; ?>" value="<?php echo $key7; ?>" <?= $selected ?>><?php echo $medicalIssue; ?></option>
              <?php } ?>
            </select>
            <span> &nbsp;</span>
            <h5 class="error-msg126 hide text-danger" id="err126" style="font-size: 11px;"> </h5>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-md-6 editmedicalIssueDescription">
          <div class="contact-name" style="padding-top: 0px;">
            <label>Medical Problem <span class="required" style="color:red">*</span></label>
            <i class="flaticon-user-11"></i>
            <textarea rows="3" id="editmedical_problem" name="medicalProblem" class="form-control" placeholder="Enter Medical Problem"><?php echo $model['medical_problem_description']; ?></textarea>
            <span> &nbsp;</span>
            <h5 class="error-msg127 hide text-danger" id="err127" style="font-size: 11px;"> </h5>
          </div>
        </div>
      </div>
      <div class="row">
        <legend>Family Information of Student</legend>

        <div class="col-md-2">
          <label>have Sibling? <span class="required" style="color:red">*</span></label><br>
          <input type="radio" id="havesiblingyes" name="haveSibling" value="1">Yes &nbsp;&nbsp;&nbsp;
          <input type="radio" id="havesiblingno" name="haveSibling" value="2" checked>No

        </div>

        <div class="col-md-3 siblingdiv">
          <div class="contact-name" style="padding-top: 0px;">
            <label>Sibling<span class="required" style="color:red">*</span></label>
            <i class="flaticon-user-11"></i>
            <select class="selectpicker show-menu-arrow" id="editSibling" name="editSibling" data-style="form-control" data-live-search="true">
              <option value="">Please select</option>
              <?php
              // Ensure $model['sibling'] is defined and valid
              $selectedSibling = isset($model['sibling']) && array_key_exists($model['sibling'], $siblingList)
                ? $model['sibling']
                : null;

              foreach ($siblingList as $key7 => $className) {
                // Check if the current key matches the selected sibling
                $selected = ($key7 === $selectedSibling) ? "selected" : "";
              ?>
                <option data-tokens="<?php echo htmlspecialchars($key7); ?>" value="<?php echo htmlspecialchars($key7); ?>" <?= $selected ?>><?php echo htmlspecialchars($className); ?></option>
              <?php } ?>
            </select>
            <span> &nbsp;</span>
            <h5 class="error-msg201 hide text-danger" id="err201" style="font-size: 11px;"> </h5>
          </div>
        </div>


        <div class="col-md-4">
          <div class="contact-name" style="padding-top: 0px;">
            <label>Father Name <span class="required" style="color:red">*</span></label>
            <i class="flaticon-user-11"></i>
            <input type="text" id="editfather_name" value="<?php echo $model['father_name']; ?>" name="fatherName" class="form-control" placeholder="Enter Father Name">
            <span> &nbsp;</span>
            <h5 class="error-msg128 hide text-danger" id="err128" style="font-size: 11px;"> </h5>
          </div>
        </div>
        <div class="col-md-4">
          <div class="contact-name" style="padding-top: 0px;">
            <label>Father Contact Number <span class="required" style="color:red">*</span></label>
            <i class="flaticon-user-11"></i>
            <input type="text" id="editf_contactno" value="<?php echo $model['father_contact_no']; ?>" name="fcontactNo" class="form-control" placeholder="Enter Contact Number">
            <span> &nbsp;</span>
            <h5 class="error-msg129 hide text-danger" id="err129" style="font-size: 11px;"> </h5>
          </div>
        </div>
        <div class="col-md-4">
          <div class="contact-name" style="padding-top: 0px;">
            <label>Father Occupation <span class="required" style="color:red">*</span></label>
            <i class="flaticon-user-11"></i>
            <input type="text" id="editf_occupation" value="<?php echo $model['father_occupation']; ?>" name="foccupation" class="form-control" placeholder="Enter Occupation">
            <span> &nbsp;</span>
            <h5 class="error-msg130 hide text-danger" id="err130" style="font-size: 11px;"> </h5>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-md-4">
          <div class="contact-name" style="padding-top: 0px;">
            <label>Father Email Id</label>
            <i class="flaticon-user-11"></i>
            <input type="text" id="editf_email" value="<?php echo $model['father_email_id']; ?>" name="femail" class="form-control" placeholder="Enter Email Id">
            <span> &nbsp;</span>
          </div>
        </div>
        <div class="col-md-4">
          <div class="contact-name" style="padding-top: 0px;">
            <label>Father Photo </label>
            <i class="flaticon-user-11"></i>
            <input type="file" id="editf_photo" name="StudentMaster[father_photo]" class="form-control">
            <img id="e_fphoto" src="<?php echo $fatherPhoto; ?>" style="height:80px" />
            <span> &nbsp;</span>
            <h5 class="error-msg126f hide text-danger" id="err126f" style="font-size: 11px;"> </h5>
          </div>
        </div>
        <div class="col-md-4">
          <div class="contact-name" style="padding-top: 0px;">
            <label>Mother Name <span class="required" style="color:red">*</span></label>
            <i class="flaticon-user-11"></i>
            <input type="text" id="editmother_name" value="<?php echo $model['mother_name']; ?>" name="motherName" class="form-control" placeholder="Enter Mother Name">
            <span> &nbsp;</span>
            <h5 class="error-msg131 hide text-danger" id="err131" style="font-size: 11px;"> </h5>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-md-4">
          <div class="contact-name" style="padding-top: 0px;">
            <label>Mother Contact Number <span class="required" style="color:red">*</span></label>
            <i class="flaticon-user-11"></i>
            <input type="text" id="editm_contactno" value="<?php echo $model['mother_contact_no']; ?>" name="mcontactNo" class="form-control" placeholder="Enter Contact Number">
            <span> &nbsp;</span>
            <h5 class="error-msg132 hide text-danger" id="err132" style="font-size: 11px;"> </h5>

          </div>
        </div>
        <div class="col-md-4">
          <div class="contact-name" style="padding-top: 0px;">
            <label>Mother occupation <span class="required" style="color:red">*</span></label>
            <i class="flaticon-user-11"></i>
            <input type="text" id="editm_occupation" value="<?php echo $model['mother_occupation']; ?>" name="moccupation" class="form-control" placeholder="Enter Occupation">
            <span> &nbsp;</span>
            <h5 class="error-msg133 hide text-danger" id="err133" style="font-size: 11px;"> </h5>

          </div>
        </div>
        <div class="col-md-4">
          <div class="contact-name" style="padding-top: 0px;">
            <label>Mother Email Id </label>
            <i class="flaticon-user-11"></i>
            <input type="text" id="editm_email" value="<?php echo $model['mother_email_id']; ?>" name="memail" class="form-control" placeholder="Enter Email Id">
            <span> &nbsp;</span>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-md-4">
          <div class="contact-name" style="padding-top: 0px;">
            <label>Mother Photo </label>
            <i class="flaticon-user-11"></i>
            <input type="file" id="editm_photo" name="StudentMaster[mother_photo]" class="form-control">
            <img id="e_mphoto" src="<?php echo $motherPhoto; ?>" style="height:80px" />
            <span> &nbsp;</span>
            <h5 class="error-msg126m hide text-danger" id="err126m" style="font-size: 11px;"> </h5>
          </div>
        </div>
        <div class="col-md-4">
          <div class="contact-name" style="padding-top: 0px;">
            <label>Emergency Contact Name</label>
            <i class="flaticon-user-11"></i>
            <input type="text" id="editguardian_name" value="<?php echo $model['emergency_contact_name']; ?>" value="<?php echo $model['id']; ?>" name="emergencyContactName" class="form-control" placeholder="Enter Guardian Name">
            <span> &nbsp;</span>
          </div>
        </div>
        <div class="col-md-4">
          <div class="contact-name" style="padding-top: 0px;">
            <label>Emergency Contact Number </label>
            <i class="flaticon-user-11"></i>
            <input type="text" id="editg_contactno" value="<?php echo $model['emergency_contact_no']; ?>" name="emergencyContactNo" class="form-control" placeholder="Enter Contact Number">
            <span> &nbsp;</span>
          </div>
        </div>
      </div>

      <div class="modal-footer" style="border-top: 0 none;">
        <input class="btn grade-update" type="submit" id="btn-edit" style="background-color: #009688;color: #fff;font-weight: 600;border: 1px solid #009688;padding: 10px 25px;" value="Update">
        <button class="btn" data-dismiss="modal" style="margin-top:5px;"> <i class="flaticon-delete-1"></i> Discard</button>
      </div>
    </form>
  </div>
</div>

<script src="<?php echo $domainUrl . 'web/lib/js/jquery.min.js' ?>" type="text/javascript"></script>

<script>
  var url = "<?php echo $domainUrl . 'students-information/'; ?>";
  var apiUrl = "<?php echo $domainUrl . 'students-information-api/'; ?>";
  $(document).ready(function() {

    var haveSibling = <?= $model->have_sibling ?>;
    if (haveSibling == 1) {
      $("#havesiblingyes").attr("checked", "checked");
      $(".siblingdiv").show();
    } else {
      $("#havesiblingno").attr("checked", "checked");
      $(".siblingdiv").hide();
    }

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



    var gender = <?= $model->gender ?>;
    if (gender == 1) {
      $("#editmale").attr("checked", "checked");
    } else {
      $("#editfemale").attr("checked", "checked");
    }
    var foodType = <?= $model->food_type ?>;
    if (foodType == 1) {
      $("#editveg").attr("checked", "checked");
    } else {
      $("#editnon_veg").attr("checked", "checked");
    }

    $("#editSibling").selectpicker({
      'noneSelectedText': 'Please select'
    });

    $(".medicalIssueDescription").hide();
    $('#editbasicFlatpickr1').datepicker({
      format: 'dd-mm-yyyy'
    });

    $('#editbasicFlatpickr2').datepicker({
      format: 'dd-mm-yyyy'
    });

    $("#editacademic_year").selectpicker({
      'noneSelectedText': 'Please select'
    });
    $("#editadmission_for").selectpicker({
      'noneSelectedText': 'Please select'
    });
    $("#editreference_type").selectpicker({
      'noneSelectedText': 'Please select'
    });
    $("#editblood_group").selectpicker({
      'noneSelectedText': 'Please select'
    });
    $("#editvaccinated_status").selectpicker({
      'noneSelectedText': 'Please select'
    });
    $("#editmedical_problem_status").selectpicker({
      'noneSelectedText': 'Please select'
    });
    $("#editsection").selectpicker({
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
        rows = rows + '<td>' + value.fatherName + '</td>';
        rows = rows + '<td>' + value.contactNumber + '</td>';
        if (value.status == 1) {
          rows = rows + '<td><span class="text-success" style="font-weight:bold;">' + Active + '</span></td>';
        } else {
          rows = rows + '<td><span class="text-success" style="font-weight:bold;">' + Inactive + '</span></td>';
        }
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
      var academicYear = $("#editacademic_year").val();
      var firstName = $("#editfirst_name").val();
      var lastName = $("#editlast_name").val();
      var dob = $("#editbasicFlatpickr2").val();
      var grade = $("#editadmission_for").val();
      var section = $("#editsection").val();
      var referenceType = $("#editreference_type").val();
      var speakingLanguage = $("#editspeaking_language").val();
      var address = $("#editaddress").val();
      var bloodGroup = $("#editblood_group").val();
      var vaccinatedStatus = $("#editvaccinated_status").val();
      var medicalProblemStatus = $("#editmedical_problem_status").val();
      var medicalProblem = $("#editmedical_problem").val();
      var fatherName = $("#editfather_name").val();
      var fcontactNo = $("#editf_contactno").val();
      var foccupation = $("#editf_occupation").val();
      var motherName = $("#editmother_name").val();
      var mcontactNo = $("#editm_contactno").val();
      var moccupation = $("#editm_occupation").val();

      $('.text-danger').show();
      if (date == '') {
        $('#err111').removeClass("hide");
        $('#err111').html("Admission date cannot be blank.");
        return false;
      } else {
        $('#err111').addClass("hide");
      }

      if (academicYear == '') {
        $('#err112').removeClass("hide");
        $('#err112').html("Please select academic year.");
        return false;
      } else {
        $('#err112').addClass("hide");
      }

      if (firstName == '') {
        $('#err113').removeClass("hide");
        $('#err113').html("First name cannot be empty.");
        return false;
      } else {
        $('#err113').addClass("hide");
      }

      if (lastName == '') {
        $('#err114').removeClass("hide");
        $('#err114').html("Last name cannot be empty.");
        return false;
      } else {
        $('#err114').addClass("hide");
      }

      // if (gender == '') {
      //   $('#err5').removeClass("hide");
      //   $('#err5').html("Last name cannot be empty.");
      //   return false;
      // } else {
      //   $('#err5').addClass("hide");
      // }

      if (dob == '') {
        $('#err116').removeClass("hide");
        $('#err116').html("Date of birth cannot be blank.");
        return false;
      } else {
        $('#err116').addClass("hide");
      }

      if (grade == '') {
        $('#err117').removeClass("hide");
        $('#err117').html("Please select grade.");
        return false;
      } else {
        $('#err117').addClass("hide");
      }

      if (section == '') {
        $('#err118').removeClass("hide");
        $('#err118').html("Please select section.");
        return false;
      } else {
        $('#err118').addClass("hide");
      }

      if (referenceType == '') {
        $('#err119').removeClass("hide");
        $('#err119').html("Please select reference type.");
        return false;
      } else {
        $('#err119').addClass("hide");
      }

      if (speakingLanguage == '') {
        $('#err120').removeClass("hide");
        $('#err120').html("Language cannot be empty.");
        return false;
      } else {
        $('#err120').addClass("hide");
      }

      // if (foodType == '') {
      //   $('#err11').removeClass("hide");
      //   $('#err11').html("Please select religion.");
      //   return false;
      // } else {
      //   $('#err11').addClass("hide");
      // }


      if (address == '') {
        $('#err123').removeClass("hide");
        $('#err123').html("Address cannot be empty.");
        return false;
      } else {
        $('#err123').addClass("hide");
      }

      if (bloodGroup == '') {
        $('#err124').removeClass("hide");
        $('#err124').html("Blood group cannot be empty.");
        return false;
      } else {
        $('#err124').addClass("hide");
      }

      if (vaccinatedStatus == '') {
        $('#err125').removeClass("hide");
        $('#err125').html("Please select.");
        return false;
      } else {
        $('#err125').addClass("hide");
      }

      if (medicalProblemStatus == '') {
        $('#err126').removeClass("hide");
        $('#err126').html("Please select.");
        return false;
      } else {
        $('#err126').addClass("hide");
      }

      if (medicalProblemStatus == 1) {
        if (medicalProblem == '') {
          $('#err127').removeClass("hide");
          $('#err127').html("Medical problem cannot be empty.");
          return false;
        } else {
          $('#err127').addClass("hide");
        }
      }
      if (fatherName == '') {
        $('#err128').removeClass("hide");
        $('#err128').html("Father name cannot be empty.");
        return false;
      } else {
        $('#err128').addClass("hide");
      }

      if (fcontactNo == '') {
        $('#err129').removeClass("hide");
        $('#err129').html("Contact number cannot be empty.");
        return false;
      } else {
        $('#err129').addClass("hide");
      }

      if (foccupation == '') {
        $('#err130').removeClass("hide");
        $('#err130').html("Occupation cannot be empty.");
        return false;
      } else {
        $('#err130').addClass("hide");
      }

      if (motherName == '') {
        $('#err132').removeClass("hide");
        $('#err132').html("Mother name cannot be empty.");
        return false;
      } else {
        $('#err132').addClass("hide");
      }

      if (mcontactNo == '') {
        $('#err133').removeClass("hide");
        $('#err133').html("Contact number cannot be empty.");
        return false;
      } else {
        $('#err133').addClass("hide");
      }

      if (moccupation == '') {
        $('#err134').removeClass("hide");
        $('#err134').html("occupation cannot be empty.");
        return false;
      } else {
        $('#err134').addClass("hide");
      }
    }
    //   $("#edits_photo").on("change", function (e) {
    //         $('.text-danger').show();
    //     var studentPhoto = document.getElementById("edits_photo");
    //   if(studentPhoto.files[0].size > 18084)
    //   {
    //     $('#err121s').removeClass("hide");
    //       $('#err121s').html("File size is too large.");
    //       studentPhoto.value = "";
    //       return false;
    //     } else {
    //       $('#err121s').addClass("hide");
    //     }
    // });

    // $("#editf_photo").on("change", function (e) {
    //         $('.text-danger').show();
    //     var fatherPhoto = document.getElementById("editf_photo");
    //   if(fatherPhoto.files[0].size > 18084)
    //   {
    //     $('#err126f').removeClass("hide");
    //       $('#err126f').html("File size is too large.");
    //       fatherPhoto.value = "";
    //       return false;
    //     } else {
    //       $('#err126f').addClass("hide");
    //     }
    // });

    // $("#editm_photo").on("change", function (e) {
    //         $('.text-danger').show();
    //     var motherPhoto = document.getElementById("editm_photo");
    //   if(motherPhoto.files[0].size > 18084)
    //   {
    //     $('#err126m').removeClass("hide");
    //       $('#err126m').html("File size is too large.");
    //       motherPhoto.value = "";
    //       return false;
    //     } else {
    //       $('#err126m').addClass("hide");
    //     }
    // });

    // $("#editg_photo").on("change", function (e) {
    //         $('.text-danger').show();
    //     var guardianPhoto = document.getElementById("editg_photo");
    //   if(guardianPhoto.files[0].size > 18084)
    //   {
    //     $('#err126g').removeClass("hide");
    //       $('#err126g').html("File size is too large.");
    //       guardianPhoto.value = "";
    //       return false;
    //     } else {
    //       $('#err126g').addClass("hide");
    //     }
    // });
    $(document).ready(function() {
      $("form#addContactModalTitle").on("submit", function(event) {
        //   alert('fff');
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
          var sfile_data = $('#edits_photo')[0].files;
          console.log('sfile_data', sfile_data);
          for (var s = 0; s < sfile_data.length; s++) {
            data.append("StudentMaster[student_photo]", sfile_data[s]);
          }

          var ffile_data = $('#editf_photo')[0].files;
          for (var f = 0; f < ffile_data.length; f++) {
            data.append("StudentMaster[father_photo]", ffile_data[f]);
          }

          var mfile_data = $('#editm_photo')[0].files;
          for (var m = 0; m < mfile_data.length; m++) {
            data.append("StudentMaster[mother_photo]", mfile_data[m]);
          }
          var aadharfile_data = $('#edits_aadhar')[0].files;
          for (var aadhar = 0; aadhar < aadharfile_data.length; aadhar++) {
            data.append("StudentMaster[aadhar_document]", aadharfile_data[aadhar]);
          }
          var birthfile_data = $('#edits_birth')[0].files;
          for (var birth = 0; birth < birthfile_data.length; birth++) {
            data.append("StudentMaster[birth_document]", birthfile_data[birth]);
          }

          //Custom data
          data.append('key', 'value');
          console.log('sss', data);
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
                processData: false,
                contentType: false,
                url: apiUrl + 'update-admission',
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

                  getPageData();
                  $("#update").modal('hide');
                  swal({
                    text: "Student Admission Admission Details Updated Successfully!",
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

    $("#editmedical_problem_status").change(function() {
      var value = $(this).val();
      if (value == 1) {
        $(".editmedicalIssueDescription").show();
      } else {
        $(".editmedicalIssueDescription").hide();
      }
    });
  });
</script>