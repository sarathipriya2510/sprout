<?php

use yii\widgets\ActiveForm;
use yii\helpers\Html;
use yii\web\View;
use yii\helpers\ArrayHelper;
use app\components\Helper;
use yii\bootstrap\Modal;

// pr($courseType);
?>
<style>
  .btn{
    margin-top:5px;
  }
  .btn-danger {
        margin-top: 30px;
    }
  </style>
<div id="modalUpdate">
  <div class="customer-form form-vertical">
    <form id="addContactModalTitle">
      <input type="hidden" name="id" value="<?php echo $model['id']; ?>" class="edit-id">
      <div class="row">
                <div class="col-md-6">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Academic Year<span class="required" style="color:red"> *</span></label>
                    <i class="flaticon-user-11"></i>
                    <select class="selectpicker show-menu-arrow" id="editacademic_year" name="editacademicYear" data-style="form-control" data-live-search="true">
                      <option value="">Please select </option>
                      <?php
foreach ($academicYearList as $key1 => $academicYear) {
  $selectedAcademicYear = \app\components\Helper::getAcademicYearInfo($model['academic_year']);
  $selected = '';
  if($selectedAcademicYear == $academicYear){
      $selected = "selected";
  }
  ?>
    <option  data-tokens="<?php echo $key1;?>" value="<?php echo $key1;?>"<?= $selected?>><?php echo $academicYear; ?></option>
<?php } ?> 
                    </select>
                    <span> &nbsp;</span>
                    <h5 class="error-msg61 hide text-danger" id="err61" style="font-size: 11px;"> </h5>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Grade Name<span class="required" style="color:red"> *</span></label>
                    <i class="flaticon-user-11"></i>
                  <?php
$selectedGradeId = $model['grade_id']; // ID, not name
?>
<select class="selectpicker show-menu-arrow" id="editgrade_id" name="editgradeId" data-style="form-control" data-live-search="true">
    <option value="">Please select</option>
    <?php foreach ($gradeList as $key2 => $gradeName): ?>
        <option value="<?= $key2 ?>" <?= ($key2 == $selectedGradeId) ? 'selected' : '' ?> data-tokens="<?= $key2 ?>">
            <?= $gradeName ?>
        </option>
    <?php endforeach; ?>
</select>

                    <span> &nbsp;</span>
                    <h5 class="error-msg11 hide text-danger" id="err11" style="font-size: 11px;"> </h5>
                  </div>
                </div>

              </div>
              <div class="row">
                <div class="col-md-6">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Fees Type<span class="required" style="color:red"> *</span></label>
                    <i class="flaticon-user-11"></i>
                    <select class="selectpicker show-menu-arrow" id="editfees_type" name="editfeesType" data-style="form-control" data-live-search="true">
                      <option value="">Please select </option>
                      <?php
                 
foreach ($feesTypeList as $key3 => $feesType) {
  $selectedFeesType = \app\components\Helper::getFeesTypeInfo($model['fees_type']);
 
  $selected = '';
  if($selectedFeesType == $feesType){
      $selected = "selected";
  }
  ?>
    <option  data-tokens="<?php echo $key3;?>" value="<?php echo $key3;?>"<?= $selected?>><?php echo $feesType; ?></option>
<?php } ?> 
                    </select>
                    <span> &nbsp;</span>
                    <h5 class="error-msg21 hide text-danger" id="err21" style="font-size: 11px;"> </h5>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Due Date </label>
                    <i class="flaticon-user-11"></i>
                    <input id="basicFlatpickr2" value="<?php if(!empty($model['due_date'])){echo date('d-m-Y', strtotime($model['due_date'])); }?>" name="dueDate" class="form-control flatpickr flatpickr-input active" type="text" placeholder="Select Date..">
                    <span> &nbsp;</span>
                    <h5 class="error-msg31 hide text-danger" id="err31" style="font-size: 11px;"> </h5>
                  </div>
                </div>

              </div>
              <div class="row">
                <div class="col-md-6">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Amount <span class="required" style="color:red">*</span></label>
                    <i class="flaticon-user-11"></i>
                    <input type="text" id="editamount" value="<?php echo $model['amount']; ?>" name="editamount" class="form-control" placeholder="0.00">
                    <span> &nbsp;</span>
                    <h5 class="error-msg41 hide text-danger" id="err41" style="font-size: 11px;"> </h5>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Fine Amount <span class="required" style="color:red">*</span></label>
                    <i class="flaticon-user-11"></i>
                    <input type="text" id="editfine_amount" value="<?php echo $model['fine_amount']; ?>" name="editfineAmount" class="form-control" placeholder="0.00">
                    <span> &nbsp;</span>
                    <h5 class="error-msg51 hide text-danger" id="err51" style="font-size: 11px;"> </h5>
                  </div>
                </div>
              </div>

      <div class="modal-footer" style="border-top: 0 none;">
        <input class="btn fees-update" type="submit" id="btn-edit" style="background-color: #009688;color: #fff;font-weight: 600;border: 1px solid #009688;padding: 10px 25px;" value="Update">
        <button class="btn" data-dismiss="modal" style="margin-top:5px;"> <i class="flaticon-delete-1"></i> Discard</button>
      </div>
    </form>
  </div>
</div>

<script src="<?php echo $domainUrl . 'web/lib/js/jquery.min.js' ?>" type="text/javascript"></script>

<script>
  var url = "<?php echo $domainUrl . 'fees-structure/'; ?>";
  var apiUrl = "<?php echo $domainUrl . 'fees-structure-api/'; ?>";
  $(document).ready(function() {
    $('#basicFlatpickr2').datepicker({
       format: 'dd-mm-yyyy'
    });
    $("#editacademic_year").selectpicker({
                'noneSelectedText': 'Please select'
            });
    $("#editgrade_id").selectpicker({
                'noneSelectedText': 'Please select'
            });
            $("#editfees_type").selectpicker({
                'noneSelectedText': 'Please select'
            });
    $(document).on('shown.bs.modal', '#update', function() {
      $('.text-danger').hide();
    });
   
   

    /* Create new Item */
    function validateform() {
      var academicYear=$("#editacademic_year").val();
      var grade = $("#editgrade_id").val();
      var feesType = $("#editfees_type").val();
      var dueDate = $("#basicFlatpickr2").val();
      var amount = $("#editamount").val();
      var fineAmount = $("#editfine_amount").val();

      $('.text-danger').show();
      if (academicYear == '') {
        $('#err61').removeClass("hide");
        $('#err61').html("Please select academic year.");
        return false;
      } else {
        $('#err61').addClass("hide");
      }
      if (grade == '') {
        $('#err11').removeClass("hide");
        $('#err11').html("Please select grade.");
        return false;
      } else {
        $('#err11').addClass("hide");
      }

      if (feesType == '') {
        $('#err21').removeClass("hide");
        $('#err21').html("Please select fees type.");
        return false;
      } else {
        $('#err21').addClass("hide");
      }

      // if (dueDate == '') {
      //   $('#err3').removeClass("hide");
      //   $('#err3').html("Date cannot be blank.");
      //   return false;
      // } else {
      //   $('#err3').addClass("hide");
      // }

      if (amount == '') {
        $('#err41').removeClass("hide");
        $('#err41').html("Amount cannot be empty.");
        return false;
      } else {
        $('#err41').addClass("hide");
      }

      if(amount==0||!amount.match(/^[0-9]*([.,][0-9]+)?$/) ) {
         $('#err41').removeClass("hide");
            $('#err41').html("Amount must be a number or float number.");
            return false;
        } else {
        $('#err41').addClass("hide");
      }

      // if (fineAmount == '') {
      //   $('#err5').removeClass("hide");
      //   $('#err5').html("Fine amount cannot be empty.");
      //   return false;
      // } else {
      //   $('#err5').addClass("hide");
      // }

      if(!fineAmount.match(/^[0-9]*([.,][0-9]+)?$/) ) {
         $('#err51').removeClass("hide");
            $('#err51').html("Fine amount must be a number or float number.");
            return false;
        } else {
        $('#err51').addClass("hide");
      }
    }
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
                url: apiUrl + 'update-fees-structure',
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

                  $("#update").modal('hide');
                  swal({
                    text: "Fees Amount Details Updated Successfully!",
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

    $('#editamount').on('input', function() {
      var academicYear = $("#editacademic_year").val();
      var grade = $("#editgrade_id").val();
      var feesType = $("#editfees_type").val();
      var existId =  $(".edit-id").val();
      $.ajax({
        url: url + 'check-amount',
        data: {
          'academicYear': academicYear,
          'grade': grade,
          'feesType': feesType,
          'id': existId
        },
        type: 'POST',
        success: function(response) {

          if (response == 1) {
            $('.text-danger').show();
            $('.error-msg41').removeClass("hide");
            $('.error-msg41').html("Fees amount is already exist for above selected class & fees category.");
            $(".fees-update").addClass("disabled");
            return false;
          } else {
            $(".fees-update").removeClass("disabled");
            $('.error-msg41').addClass("hide");
          }

        },
        error: function(error) {
          console.log(error);
        }
      });

    });


    $('#editgrade_id').on('change', function() {
      var academicYear = $("#editacademic_year").val();
      var grade = $("#editgrade_id").val();
      var feesType = $("#editfees_type").val();
      var existId =  $(".edit-id").val();
      $.ajax({
        url: url + 'check-amount',
        data: {
          'academicYear': academicYear,
          'grade': grade,
          'feesType': feesType,
          'id': existId
        },
        type: 'POST',
        success: function(response) {

          if (response == 1) {
            $('.text-danger').show();
            $('.error-msg41').removeClass("hide");
            $('.error-msg41').html("Fees amount is already exist for above selected class & fees category.");
            $(".fees-update").addClass("disabled");
            return false;
          } else {
            $(".fees-update").removeClass("disabled");
            $('.error-msg41').addClass("hide");
          }

        },
        error: function(error) {
          console.log(error);
        }
      });

    });

    $('#editfees_type').on('change', function() {
      var academicYear = $("#editacademic_year").val();
      var grade = $("#editgrade_id").val();
      var feesType = $("#editfees_type").val();
      var existId =  $(".edit-id").val();
      $.ajax({
        url: url + 'check-amount',
        data: {
          'academicYear': academicYear,
          'grade': grade,
          'feesType': feesType,
          'id': existId
        },
        type: 'POST',
        success: function(response) {

          if (response == 1) {
            $('.text-danger').show();
            $('.error-msg41').removeClass("hide");
            $('.error-msg41').html("Fees amount is already exist for above selected class & fees category.");
            $(".fees-update").addClass("disabled");
            return false;
          } else {
            $(".fees-update").removeClass("disabled");
            $('.error-msg41').addClass("hide");
          }

        },
        error: function(error) {
          console.log(error);
        }
      });

    });

  });
</script>