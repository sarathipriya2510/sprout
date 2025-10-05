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
  .btn{
    margin-top:5px;
  }
  .btn-danger {
        margin-top: 30px;
    }
  </style>
<div class="customer-form form-vertical">
  <form id="addContactModalTitle">
  <div class="row">
              <div class="col-md-6">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Academic Year<span class="required" style="color:red"> *</span></label>
                    <i class="flaticon-user-11"></i>
                    <select  class="selectpicker show-menu-arrow" id="academic_year"   name="academicYear" data-style="form-control" 
            data-live-search="true">
                      <option value="">Please select </option>
                      <?php

                      foreach ($academicYearList as $key3 => $academicYear) {

                      ?>
                        <option value="<?php echo $key3; ?>"><?php echo $academicYear; ?></option>
                      <?php } ?>
                    </select>
                    <span> &nbsp;</span>
                    <h5 class="error-msg6 hide text-danger" id="err6" style="font-size: 11px;"> </h5>
                  </div>
                </div>
              <div class="col-md-6">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Grade Name<span class="required" style="color:red"> *</span></label>
                    <i class="flaticon-user-11"></i>
                    <select  class="selectpicker show-menu-arrow" id="grade_id"   name="gradeId" data-style="form-control" 
            data-live-search="true">
                      <option value="">Please select </option>
                      <?php

                      foreach ($gradeList as $key1 => $gradeName) {

                      ?>
                        <option value="<?php echo $key1; ?>"><?php echo $gradeName; ?></option>
                      <?php } ?>
                    </select>
                    <span> &nbsp;</span>
                    <h5 class="error-msg1 hide text-danger" id="err1" style="font-size: 11px;"> </h5>
                  </div>
                </div>
            
                      </div>
                      <div class="row">
                      <div class="col-md-6">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Fees Type<span class="required" style="color:red"> *</span></label>
                    <i class="flaticon-user-11"></i>
                    <select  class="selectpicker show-menu-arrow" id="fees_type"   name="feesType" data-style="form-control" 
            data-live-search="true">
                      <option value="">Please select </option>
                      <?php

                      foreach ($feesTypeList as $key2 => $feesType) {

                      ?>
                        <option value="<?php echo $key2; ?>"><?php echo $feesType; ?></option>
                      <?php } ?>
                    </select>
                    <span> &nbsp;</span>
                    <h5 class="error-msg2 hide text-danger" id="err2" style="font-size: 11px;"> </h5>
                  </div>
                </div>
                      <div class="col-md-6">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Due Date </label>
                    <i class="flaticon-user-11"></i>
                    <input id="basicFlatpickr1"  name="dueDate" class="form-control flatpickr flatpickr-input active" type="text" placeholder="Select Date..">
                    <span> &nbsp;</span>
                    <h5 class="error-msg3 hide text-danger" id="err3" style="font-size: 11px;"> </h5>
                  </div>
                </div>
               
                      </div>
                      <div class="row">
                      <div class="col-md-6">
                                                                        <div class="contact-name" style="padding-top: 0px;">
                                                                        <label>Amount <span class="required" style="color:red">*</span></label>    
                                                                            <i class="flaticon-user-11"></i>
                                                                            <input type="text" id="amount"  name="amount" class="form-control" placeholder="0.00">
                                                                            <span> &nbsp;</span>
                    <h5 class="error-msg4 hide text-danger" id="err4" style="font-size: 11px;"> </h5>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="contact-name" style="padding-top: 0px;">
                                                                        <label>Fine Amount </label>    
                                                                            <i class="flaticon-user-11"></i>
                                                                            <input type="text" id="fine_amount"  name="fineAmount" class="form-control" placeholder="0.00">
                                                                            <span> &nbsp;</span>
                    <h5 class="error-msg5 hide text-danger" id="err5" style="font-size: 11px;"> </h5>
                                                                        </div>
                                                                    </div>
                  
              </div>

    <div class="modal-footer" style="border-top: 0 none;">
      <input class="btn fees-create" type="submit" id="btn-add" style="background-color: #4361ee;color: #fff;font-weight: 600;border: 1px solid #4361ee;padding: 10px 25px;" value="Submit">
      <button class="btn" data-dismiss="modal" style="margin-top:5px;"> <i class="flaticon-delete-1"></i> Discard</button>
    </div>
  </form>
</div>

<script src="<?php echo $domainUrl . 'web/lib/js/jquery.min.js' ?>" type="text/javascript"></script>

<script>
  var url = "<?php echo $domainUrl . 'fees-structure/'; ?>";
  var apiUrl = "<?php echo $domainUrl . 'fees-structure-api/'; ?>";
  $(document).ready(function() {
    $('#basicFlatpickr1').datepicker({
       format: 'dd-mm-yyyy'
    });
    $("#academic_year").selectpicker({
                'noneSelectedText': 'Please select'
            });
    $("#grade_id").selectpicker({
                'noneSelectedText': 'Please select'
            });
            $("#fees_type").selectpicker({
                'noneSelectedText': 'Please select'
            });
    $(document).on('shown.bs.modal', '.modal', function() {
      $('.text-danger').hide();
    });
   
    

    /* Create new Item */
    function validateform() {
      var academicYear=$("#academic_year").val();
      var grade = $("#grade_id").val();
      var feesType = $("#fees_type").val();
      var dueDate = $("#basicFlatpickr1").val();
      var amount = $("#amount").val();
      var fineAmount = $("#fine_amount").val();
     
      $('.text-danger').show();
      if (academicYear == '') {
        $('#err6').removeClass("hide");
        $('#err6').html("Please select academic year.");
        return false;
      } else {
        $('#err6').addClass("hide");
      }
      if (grade == '') {
        $('#err1').removeClass("hide");
        $('#err1').html("Please select grade.");
        return false;
      } else {
        $('#err1').addClass("hide");
      }

      if (feesType == '') {
        $('#err2').removeClass("hide");
        $('#err2').html("Please select fees type.");
        return false;
      } else {
        $('#err2').addClass("hide");
      }

    
      if (amount == '') {
        $('#err4').removeClass("hide");
        $('#err4').html("Amount cannot be empty.");
        return false;
      } else {
        $('#err4').addClass("hide");
      }

      if(amount==0||!amount.match(/^[0-9]*([.,][0-9]+)?$/) ) {
         $('#err4').removeClass("hide");
            $('#err4').html("Amount must be a number or float number.");
            return false;
        } else {
        $('#err4').addClass("hide");
      }

     
      if(!fineAmount.match(/^[0-9]*([.,][0-9]+)?$/) ) {
         $('#err5').removeClass("hide");
            $('#err5').html("Fine amount must be a number or float number.");
            return false;
        } else {
        $('#err5').addClass("hide");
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
                url: apiUrl + 'create-fees-structure',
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

                  $("#modal").modal('hide');
                  swal({
                    text: "Fees Details Created Successfully!",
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

    $('#amount').on('input', function() {
      var academicYear = $("#academic_year").val();
      var grade = $("#grade_id").val();
      var feesType = $("#fees_type").val();
      var existId = 0;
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
            $('.error-msg4').removeClass("hide");
            $('.error-msg4').html("Fees amount is already exist for above selected class & fees category.");
            $(".fees-create").addClass("disabled");
            return false;
          } else {
            $(".fees-create").removeClass("disabled");
            $('.error-msg4').addClass("hide");
          }

        },
        error: function(error) {
          console.log(error);
        }
      });

    });


    $('#grade_id').on('change', function() {
      var academicYear = $("#academic_year").val();
      var grade = $("#grade_id").val();
      var feesType = $("#fees_type").val();
      var existId = 0;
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
            $('.error-msg4').removeClass("hide");
            $('.error-msg4').html("Fees amount is already exist for above selected class & fees category.");
            $(".fees-create").addClass("disabled");
            return false;
          } else {
            $(".fees-create").removeClass("disabled");
            $('.error-msg4').addClass("hide");
          }

        },
        error: function(error) {
          console.log(error);
        }
      });

    });

    $('#fees_type').on('change', function() {
      var academicYear = $("#academic_year").val();
      var grade = $("#grade_id").val();
      var feesType = $("#fees_type").val();
      var existId = 0;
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
            $('.error-msg4').removeClass("hide");
            $('.error-msg4').html("Fees amount is already exist for above selected class & fees category.");
            $(".fees-create").addClass("disabled");
            return false;
          } else {
            $(".fees-create").removeClass("disabled");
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