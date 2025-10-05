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
  .btn{
    margin-top:5px;
  }
  .labelname{
    color: blue;
    font-size: 15px;
    font-weight: bold;
    border: 1px solid blue;
    padding-left:10px;
  }
  #error-message{
  color: #e7515a !important;
  }
</style>
<div class="customer-form form-vertical">
  <form id="addContactModalTitle">
  <div class="row hide" id="error-message">
                <div class="col-md-12 warning"></div>
              </div>
              <div class="row">
              <input type="hidden" name="studentId" value="<?php echo $id;?>">
              <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Student Name <span class="required" style="color:red">*</span></label>
                    <i class="flaticon-user-11"></i>
                    <input type="text" id="student_id" readonly="true" value="<?php echo ucfirst($model['first_name']).' '.ucfirst($model['last_name']);?>" name="studentName" class="form-control" placeholder="Enter Student Name">
                    <span> &nbsp;</span>
                    <h5 class="error-msg1 hide text-danger" id="err1" style="font-size: 11px;"> </h5>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Academic Year <span class="required" style="color:red">*</span></label>
                    <i class="flaticon-user-11"></i>
                    <input type="text" id="academic_year" readonly="true" value="<?php echo \app\components\Helper::getAcademicYearInfo($model2['academic_year']);?>" name="academicYear" class="form-control" placeholder="Enter Academic Year">
                    <span> &nbsp;</span>
                    <h5 class="error-msg2 hide text-danger" id="err2" style="font-size: 11px;"> </h5>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Class Name <span class="required" style="color:red">*</span></label>
                    <i class="flaticon-user-11"></i>
                    <input type="text" id="class_id" readonly="true" value="<?php echo \app\components\Helper::getGradeInfo($model2['class']);?>" name="classId" class="form-control" placeholder="Enter Class Name">
                    <span> &nbsp;</span>
                    <h5 class="error-msg3 hide text-danger" id="err3" style="font-size: 11px;"> </h5>
                  </div>
                </div>
                </div>
                <div class="row">
                <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Status <span class="required" style="color:red">*</span></label><br>
                    <i class="flaticon-user-11"></i>
                    <select class="selectpicker show-menu-arrow" id="status" name="status" data-style="form-control" data-live-search="true">
                      <option value="">Please select </option>
                      <?php

foreach ($statusList as $key => $value) {
  $selected = '';
  $statusList = Yii::$app->params['status'];
  if ($statusList[$model['status']] == $value) {
    $selected = "selected";
  }
?>
  <option data-tokens="<?php echo $key; ?>" value="<?php echo $key; ?>" <?= $selected ?>><?php echo $value; ?></option>
<?php } ?>
                    </select>
                    <span> &nbsp;</span>
                    <h5 class="error-msg4 hide text-danger" id="err4" style="font-size: 11px;"> </h5>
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

    $("#status").selectpicker({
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
        rows = rows + '<td>' + key+1 + '</td>';
        rows = rows + '<td class="product-brand text-primary" style="font-weight:bold;">' + value.courseName + '</td>';
        rows = rows + '<td class="product-brand text-warning" style="font-weight:bold;">' + value.duration + '</td>';
        if(value.status==1){
        rows = rows + '<td>' + '<span class="badge badge-success">'+'Active'+'</span>' + '</td>';
        }else{
            rows = rows + '<td>' + '<span class="badge badge-danger">'+'InActive'+'</span>' + '</td>';
        }
        rows = rows + '<td class="skip-export" style="width:100px; text-align:center;"data-id="' + value.id + '">';
        rows = rows + '</td>';
        rows = rows + '</tr>';
      });



      $("tbody").html(rows);
    }


    /* Create new Item */
    function validateform() {
      var studentName = $("#student_id").val();
      var academicYear = $("#academic_year").val();
      var className = $("#class_id").val();
      var status = $("#status").val();
      console.log('')
      $('.text-danger').show();
      if (studentName == '') {
        $('#err1').removeClass("hide");
        $('#err1').html("Student name cannot be empty.");
        return false;
      } else {
        $('#err1').addClass("hide");
      }
      if (academicYear == '') {
        $('#err2').removeClass("hide");
        $('#err2').html("Academic year cannot be empty.");
        return false;
      } else {
        $('#err2').addClass("hide");
      }
      if (className == '') {
        $('#err3').removeClass("hide");
        $('#err3').html("Class name cannot be empty.");
        return false;
      } else {
        $('#err3').addClass("hide");
      }
      if (status == '') {
        $('#err4').removeClass("hide");
        $('#err4').html("Please select status.");
        return false;
      } else {
        $('#err4').addClass("hide");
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
          console.log('formValues',formValues);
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
                url: apiUrl + 'change-status',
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
                    text: "Student Status Changed Successfully!",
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

  });
</script>
