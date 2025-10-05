<?php

use kartik\grid\GridView;
use yii\helpers\Html;
use yii\web\View;
use yii\helpers\Url;
use yii\bootstrap\Modal;

?>
<style>
  .modal-lg {
    width: 1000px !important;
  }

  .btn {
    padding: 4px 20px !important;
    line-height: 25px !important;
    margin-top: 5px;
  }
  .btn-danger{
  margin-top:30px;
  }
  .btn-success{
      background-color: #30e309 !important;
      border-color: #30e309 !important;
      font-weight:bold;
      margin-top:30px;
  }
  .search-container {
    background: #d8d5cd;
    border-radius: 10px;
    color: white;
    margin-top: 10px;

  }

  .period {
    margin-top: 2px;
    font-size: 12px;
    color: red;
    font-weight: 600;
  }
 
  .type {
        color: rgb(241, 6, 6) !important;
        width: 100% !important;
        height: 40px !important;
        border-width: 1px !important;
        border-style: solid !important;
        border-color: rgb(213, 213, 213) !important;
        border-image: initial !important;
        font-weight: bold;
        font-size: 13px;
    }

</style>
<div id="studentDetails">
    <div class="row">
    <table class="table" >
       
       <tbody>
           <tr>

               <td ></td>

           </tr>
           
           <tr>
              
           <td rowspan="4"><img width='70%' src='<?php echo $studentPhoto; ?>'></td>
           <td>Admission Date</td>
               <td><?php echo date('d-m-Y', strtotime($studentInfo['admission_date'])); ?></td>
               <td>Admission Number</td>
               <td><?php echo $studentInfo['admission_no']; ?></td>
       <tr>
           <td>Roll Number</td>
               <td ><?php echo $studentInfo['roll_no']; ?></td>
               <td>Student Name</td>
               <td><?php echo ucfirst($studentInfo['first_name']).' '.ucfirst($studentInfo['last_name']); ?></td>
              
           </tr>
           <tr>
           <td> Class & Section</td>
               <td ><?php echo \app\components\Helper::getGradeInfo($studentInfo['class']); ?> - (<?php echo \app\components\Helper::getSectionInfo($studentInfo['section']);?>)</td>

               <td> Father Name </td>
               <td><?php echo ucfirst($studentInfo['father_name']); ?></td>
              
              
           </tr>
           <tr>
           <td>Mother Name</td>
               <td><?php echo ucfirst($studentInfo['mother_name']); ?></td>
           <td>Mobile Number</td>
               <td><?php echo ucfirst($studentInfo['phone_number']); ?></td>
           </tr>
          

       </tbody>
   </table>
   <div class="row">
  <div class="widget search-container">
  <div class="row">
      <div class="col-md-6 text-left add-label" style="font-size: 32px">

<i class="fa fa-users" aria-hidden="true"></i> Promotion Details
</div>
</div>
<div class="row">
<div class="col-md-3">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Academic Year<span class="required" style="color:red"> *</span></label>
                    <i class="flaticon-user-11"></i>
                    <select class="selectpicker show-menu-arrow" id="promote_academic_year" name="promoteAcademicYear" data-style="form-control" data-live-search="true">
                      <option value="">Please select </option>
                      <?php

                      foreach ($academicYearList as $key1 => $academicYear) {

                      ?>
                        <option value="<?php echo $key1; ?>"><?php echo $academicYear; ?></option>
                      <?php } ?>
                    </select>
                    <span> &nbsp;</span>
                    <h5 class="error-msg1 hide text-danger" id="err1" style="font-size: 11px;"> </h5>
                  </div>
                </div>
<div class="col-md-3">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Class<span class="required" style="color:red"> *</span>&nbsp;&nbsp;&nbsp;&nbsp;</label>
                    <i class="flaticon-user-11"></i>
                    <select class="selectpicker show-menu-arrow" id="promote_class_name" name="promoteClass" data-style="form-control" data-live-search="true">
                      <option value="">Please select </option>
                      <?php

                      foreach ($gradeList as $key2 => $className) {

                      ?>
                        <option value="<?php echo $key2; ?>"><?php echo $className; ?></option>
                      <?php } ?>
                    </select>
                    <span> &nbsp;</span>
                    <h5 class="error-msg2 hide text-danger" id="err2" style="font-size: 11px;"> </h5>
                  </div>
                </div>
                <div class="col-md-3">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Section<span class="required" style="color:red"> *</span>&nbsp;&nbsp;&nbsp;&nbsp;</label>
                    <i class="flaticon-user-11"></i>
                    <select class="selectpicker show-menu-arrow" id="promote_section" name="promoteSection" data-style="form-control" data-live-search="true">
                    <option value="">Please select </option>
                      <?php

                      foreach ($sectionList as $key3 => $section) {

                      ?>
                        <option value="<?php echo $key3; ?>"><?php echo $section; ?></option>
                      <?php } ?>
                    </select>
                    <span> &nbsp;</span>
                    <h5 class="error-msg3 hide text-danger" id="err3" style="font-size: 11px;"> </h5>
                  </div>
                </div>
                <div class="col-md-3">
      <?= Html::submitButton('Promotion', ['class' => 'btn btn-success btnformat promotebutton', 'id' => 'promote']) ?>
    </div>
</div>
    </div>
    </div>
    <script src="<?php echo $domainUrl . 'web/lib/js/jquery.min.js' ?>" type="text/javascript"></script>
<script>
  var url = "<?php echo $domainUrl . 'promotion/'; ?>";
  var apiUrl = "<?php echo $domainUrl . 'promotion-api/'; ?>";
  $(document).ready(function() {

    $("#promote_academic_year").selectpicker({
      'noneSelectedText': 'Please select'
    });

    $("#promote_class_name").selectpicker({
      'noneSelectedText': 'Please select'
    });

    $("#promote_section").selectpicker({
      'noneSelectedText': 'Please select'
    });
});
</script>
<script>
    function validateform() {
var academicYear = $("#promote_academic_year").val();
var className = $("#promote_class_name").val();
var section = $("#promote_section").val();
var studentId = $("#promotion-studentname").val();

$('.text-danger').show();

if (academicYear == '') {
  $('#err1').removeClass("hide");
  $('#err1').html("Please select academic year.");
  return false;
} else {
  $('#err1').addClass("hide");
}

if (className == '') {
  $('#err2').removeClass("hide");
  $('#err2').html("Please select class.");
  return false;
} else {
  $('#err2').addClass("hide");
}

if (section == '') {
  $('#err3').removeClass("hide");
  $('#err3').html("Please select section.");
  return false;
} else {
  $('#err3').addClass("hide");
}

$("#error-message").addClass("hide");

}

$(document).ready(function() {

    $(".promotebutton").on("click", function() {
  event.preventDefault();
  var validated = validateform();
  console.log('if', validated);
  if (validated == false) {
    // alert("hai");
    console.log('if');
    event.preventDefault();
    return false;
  } else {
    var prevAcademicYear = $("#promotion-academicyear").val();
    var prevClass = $("#promotion-classname").val();
    var prevSection = $("#promotion-section").val();
    var academicYear = $("#promote_academic_year").val();
var className = $("#promote_class_name").val();
var section = $("#promote_section").val();
var studentId = $("#promotion-studentname").val();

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
          data: {
            prevAcademicYear: prevAcademicYear,
            prevClass: prevClass,
            prevSection: prevSection,
            academicYear: academicYear,
            className: className,
            section: section,
            studentId: studentId
          },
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
              console.log('data',data);
            $("#promotion-academicyear").val('');
            $("#promotion-classname").val('');
            $("#promotion-section").val('');
            $("#promotion-studentname").val('');
            $("#studentDetails").empty();
            $("#payment_mode").val(null).trigger('change');
            $("#payment_mode").val(null).trigger('change');
            $("#payment_mode").val(null).trigger('change');
            
            $.blockUI({
              timeout: 1, //unblock after 2 seconds
            });
            if(data.response!="Promotion Failed"){
            swal({
              text: "Student Promotion Created Successfully!",
              type: 'success',
              padding: '2em'
            })
        }else{
            swal({
              text: "Promotion is already created for this student!",
              type: 'success',
              padding: '2em'
            })
        }
          },
          complete: function() {},
        });

      }
    })

  }
});
});
</script>