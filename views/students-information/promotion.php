<?php

use yii\widgets\ActiveForm;
use yii\helpers\Html;
use yii\web\View;
use yii\helpers\ArrayHelper;
use app\components\Helper;
use yii\bootstrap\Modal;
use kartik\select2\Select2;

$currentDate = date('d-m-Y');
// pr($domainUrl);
?>

<style>
  .modal-lg {
    width: 1000px !important;
  }

  .btn {
    margin-top: 5px;
  }

  .labelname {
    color: blue;
    font-size: 15px;
    font-weight: bold;
    border: 1px solid blue;
    padding-left: 10px;
  }

  #error-message {
    color: #e7515a !important;
  }
</style>
<div class="customer-form form-vertical">
  <form id="addContactModalTitle">
    <div class="row hide" id="error-message">
      <div class="col-md-12 warning"></div>
    </div>
    <div class="row">
      <input type="hidden" name="studentId" value="<?php echo $id; ?>">
      <div class="col-md-3">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Date <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input id="admission_date" value="<?php echo $currentDate ?>" name="joiningDate" class="form-control flatpickr flatpickr-input active" type="text" placeholder="Select Date..">
          <span> &nbsp;</span>
          <h5 class="error-msg1 hide text-danger" id="err1" style="font-size: 11px;"> </h5>
        </div>
      </div>
    </div>
    <div class="col-md-12">
      <div class="labelname">From
        <div class="row">
          <div class="col-md-3">
            <div class="contact-name" style="padding-top: 0px;">
              <label>Academic Year<span class="required" style="color:red"> *</span></label>
              <i class="flaticon-user-11"></i>
              <select class="selectpicker show-menu-arrow" id="academic_year" name="academicYear" data-style="form-control" data-live-search="true">
                <option value="">Please select </option>
                <?php

                foreach ($academicYearList as $key1 => $academicYear) {
                  $selected = '';
                  $selectedAcademicYear = \app\components\Helper::getAcademicYearInfo($model2['academic_year']);
                  if ($selectedAcademicYear == $academicYear) {
                    $selected = "selected";
                  }
                ?>
                  <option data-tokens="<?php echo $key1; ?>" value="<?php echo $key1; ?>" <?= $selected ?>><?php echo $academicYear; ?></option>
                <?php } ?>
              </select>
              <span> &nbsp;</span>
              <h5 class="error-msg2 hide text-danger" id="err2" style="font-size: 11px;"> </h5>
            </div>
          </div>
          <div class="col-md-3">
            <div class="contact-name" style="padding-top: 0px;">
              <label>Class <span class="required" style="color:red">*</span>&nbsp;&nbsp;&nbsp;&nbsp;</label>
              <i class="flaticon-user-11"></i>
              <select class="selectpicker show-menu-arrow" id="class_name" name="class" data-style="form-control" data-live-search="true">
                <option value="">Please select </option>
                <?php

                foreach ($gradeList as $key2 => $grade) {
                  $selected = '';
                  $selectedGrade = \app\components\Helper::getGradeInfo($model2['class']);
                  if ($selectedGrade == $grade) {
                    $selected = "selected";
                  }
                ?>
                  <option data-tokens="<?php echo $key2; ?>" value="<?php echo $key2; ?>" <?= $selected ?>><?php echo $grade; ?></option>
                <?php } ?>
              </select>
              <span> &nbsp;</span>
              <h5 class="error-msg3 hide text-danger" id="err3" style="font-size: 11px;"> </h5>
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
                  $selected = '';
                  $selectedSection = \app\components\Helper::getSectionInfo($model2['section']);
                  if ($selectedSection == $section) {
                    $selected = "selected";
                  }
                ?>
                  <option data-tokens="<?php echo $key3; ?>" value="<?php echo $key3; ?>" <?= $selected ?>><?php echo $section; ?></option>
                <?php } ?>
              </select>
              <span> &nbsp;</span>
              <h5 class="error-msg4 hide text-danger" id="err4" style="font-size: 11px;"> </h5>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-12" style="margin-top:10px;">
      <div class="labelname">To
        <div class="row">
          <div class="col-md-3">
            <div class="contact-name" style="padding-top: 0px;">
              <label>Academic Year<span class="required" style="color:red"> *</span></label>
              <i class="flaticon-user-11"></i>
              <select class="selectpicker show-menu-arrow" id="toacademic_year" name="academicYear" data-style="form-control" data-live-search="true">
                <option value="">Please select </option>
                <?php

                foreach ($academicYearList as $key1 => $academicYear) {
                  $selected = '';
                  if ($currentAcademicYearInfo['academic_year'] == $academicYear) {
                    $selected = "selected";
                  }
                ?>
                  <option data-tokens="<?php echo $key1; ?>" value="<?php echo $key1; ?>" <?= $selected ?>><?php echo $academicYear; ?></option>
                <?php } ?>
              </select>
              <span> &nbsp;</span>
              <h5 class="error-msg22 hide text-danger" id="err22" style="font-size: 11px;"> </h5>
            </div>
          </div>
          <div class="col-md-3">
            <div class="contact-name" style="padding-top: 0px;">
              <label>Class <span class="required" style="color:red">*</span>&nbsp;&nbsp;&nbsp;&nbsp;</label>
              <i class="flaticon-user-11"></i>
              <select class="selectpicker show-menu-arrow" id="toclass_name" name="class" data-style="form-control" data-live-search="true">
                <option value="">Please select </option>
                <?php

                foreach ($gradeList as $key2 => $grade) {

                ?>
                  <option value="<?php echo $key2; ?>"><?php echo $grade; ?></option>
                <?php } ?>
              </select>
              <span> &nbsp;</span>
              <h5 class="error-msg33 hide text-danger" id="err33" style="font-size: 11px;"> </h5>
            </div>
          </div>
          <div class="col-md-3">
            <div class="contact-name" style="padding-top: 0px;">
              <label>Section <span class="required" style="color:red">*</span>&nbsp;&nbsp;&nbsp;&nbsp;</label>
              <i class="flaticon-user-11"></i>
              <select class="selectpicker show-menu-arrow" id="tosection" name="section" data-style="form-control" data-live-search="true">
                <option value="">Please select </option>
                <?php

                foreach ($sectionsList as $key3 => $section) {

                ?>
                  <option value="<?php echo $key3; ?>"><?php echo $section; ?></option>
                <?php } ?>
              </select>
              <span> &nbsp;</span>
              <h5 class="error-msg44 hide text-danger" id="err44" style="font-size: 11px;"> </h5>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="modal-footer" style="border-top: 0 none;">
      <input class="btn promotion-create" type="submit" id="btn-add" style="background-color: #4361ee;color: #fff;font-weight: 600;border: 1px solid #4361ee;padding: 10px 25px;" value="Submit">
      <button class="btn " data-dismiss="modal" style="margin-top:5px;"> <i class="flaticon-delete-1"></i> Discard</button>
    </div>
  </form>
</div>

<script src="<?php echo $domainUrl . 'web/lib/js/jquery.min.js' ?>" type="text/javascript"></script>

<script>
  var url = "<?php echo $domainUrl . 'students-information/'; ?>";
  var apiUrl = "<?php echo $domainUrl . 'students-information-api/'; ?>";
  $(document).ready(function() {

    $("#academic_year").attr("disabled", "disabled");
    $("#class_name").attr("disabled", "disabled");
    $("#section").attr("disabled", "disabled");

    $('#admission_date').datepicker({
      format: 'dd-mm-yyyy'
    });

    $("#academic_year").selectpicker({
      'noneSelectedText': 'Please select'
    });
    $("#class_name").selectpicker({
      'noneSelectedText': 'Please select'
    });
    $("#section").selectpicker({
      'noneSelectedText': 'Please select'
    });
    $("#toacademic_year").selectpicker({
      'noneSelectedText': 'Please select'
    });
    $("#toclass_name").selectpicker({
      'noneSelectedText': 'Please select'
    });
    $("#tosection").selectpicker({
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
        url: apiUrl + 'get-course-details',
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
        url: apiUrl + 'get-course-details',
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

        rows = rows + '<tr>';
        rows = rows + '<td>' + key + 1 + '</td>';
        rows = rows + '<td class="product-brand text-primary" style="font-weight:bold;">' + value.courseName + '</td>';
        rows = rows + '<td class="product-brand text-warning" style="font-weight:bold;">' + value.duration + '</td>';
        if (value.status == 1) {
          rows = rows + '<td>' + '<span class="badge badge-success">' + 'Active' + '</span>' + '</td>';
        } else {
          rows = rows + '<td>' + '<span class="badge badge-danger">' + 'InActive' + '</span>' + '</td>';
        }
        rows = rows + '<td class="skip-export" style="width:100px; text-align:center;"data-id="' + value.id + '">';
        rows = rows + '</td>';
        rows = rows + '</tr>';
      });



      $("tbody").html(rows);
    }


    /* Create new Item */
    function validateform() {
      var date = $("#joining_date").val();
      var academicYear = $("#toacademic_year").val();
      var className = $("#toclass_name").val();
      var section = $("#tosection").val();
      $('.text-danger').show();
      if (date == '') {
        $('#err1').removeClass("hide");
        $('#err1').html("Date cannot be empty.");
        return false;
      } else {
        $('#err1').addClass("hide");
      }
      if (academicYear == '') {
        $('#err22').removeClass("hide");
        $('#err22').html("Please select academic year.");
        return false;
      } else {
        $('#err22').addClass("hide");
      }
      if (className == '') {
        $('#err33').removeClass("hide");
        $('#err33').html("Please select class.");
        return false;
      } else {
        $('#err33').addClass("hide");
      }
      if (section == '') {
        $('#err44').removeClass("hide");
        $('#err44').html("Please select section.");
        return false;
      } else {
        $('#err44').addClass("hide");
      }

    }

    $(document).ready(function() {
      $("form#addContactModalTitle").on("submit", function(event) {
        event.preventDefault();
        var validated = validateform();
        if (validated == false) {
          event.preventDefault();
          return false;
        } else {

          var formValues = $(this).serialize();
          console.log('formValues', formValues);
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
                url: apiUrl + 'create-promotion',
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

                  //   getPageData();
                  $("#update").modal('hide');
                  swal({
                    text: "Promotion Created Successfully!",
                    type: 'success',
                    padding: '2em'
                  }).then(function(result) {
                    if (result.value) {
                      location.reload(true);
                    }
                  });
                },
                complete: function() {},
              });

            }
          })
        }
      });
    });

    $('#toacademic_year').on('change', function() {
      var studentId = <?= $id ?>;
      var academicYear = $(this).val();
      var className = $("#toclass_name").val();
      $.ajax({
        url: url + 'check-education-details',
        //data: $('form').serialize(),
        data: {
          'academicYear': academicYear,
          'className': className,
          'studentId': studentId
        },
        type: 'POST',
        success: function(response) {

          if (response == 1) {
            $('.text-danger').show();
            $('#error-message').removeClass("hide");
            $('#error-message').html("This student was already studied in this selected category.");
            $(".promotion-create").prop("disabled", true);
            return false;
          } else {
            $(".promotion-create").prop("disabled", false);
            $('#error-message').addClass("hide");
          }

        },
        error: function(error) {
          console.log(error);
        }
      });

    });

    $('#toclass_name').on('change', function() {
      var studentId = <?= $id ?>;
      var className = $(this).val();
      var academicYear = $("#toacademic_year").val();
      $.ajax({
        url: url + 'check-education-details',
        //data: $('form').serialize(),
        data: {
          'academicYear': academicYear,
          'className': className,
          'studentId': studentId
        },
        type: 'POST',
        success: function(response) {

          if (response == 1) {
            $('.text-danger').show();
            $('#error-message').removeClass("hide");
            $('#error-message').html("This student was already studied in this selected category.");
            $(".promotion-create").prop("disabled", true);
            return false;
          } else {
            $(".promotion-create").prop("disabled", false);
            $('#error-message').addClass("hide");
          }

        },
        error: function(error) {
          console.log(error);
        }
      });

    });

    $('#tosection').on('change', function() {
      var studentId = <?= $id ?>;
      var academicYear = $("#toacademic_year").val();
      var className = $("#toclass_name").val();
      $.ajax({
        url: url + 'check-education-details',
        //data: $('form').serialize(),
        data: {
          'academicYear': academicYear,
          'className': className,
          'studentId': studentId
        },
        type: 'POST',
        success: function(response) {

          if (response == 1) {
            $('.text-danger').show();
            $('#error-message').removeClass("hide");
            $('#error-message').html("This student was already studied in this selected category.");
            $(".promotion-create").prop("disabled", true);
            return false;
          } else {
            $(".promotion-create").prop("disabled", false);
            $('#error-message').addClass("hide");
          }

        },
        error: function(error) {
          console.log(error);
        }
      });

    });

  });
</script>