<?php

use kartik\grid\GridView;
use yii\helpers\Html;
use yii\web\View;
use yii\helpers\Url;
use yii\bootstrap\Modal;
use kartik\builder\FormGrid;
use kartik\builder\Form;

$this->params['breadcrumbs'][] = 'Student Promotion';

$currentDate = date('d-m-Y');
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
<link href="<?php echo $domainUrl . 'web/lib/css/apps/contacts.css'; ?>" rel="stylesheet" type="text/css" />

<link href="<?php echo $domainUrl . 'web/lib/css/main.css'; ?>" rel="stylesheet" type="text/css" />
<div class="row">
  <div class="col-md-6 text-left add-label" style="font-size: 32px">

    <i class="fa fa-users" aria-hidden="true"></i> Student Promotion
  </div>
  </div>
  <div class="row">
  <div class="widget search-container">
  <div class="col-md-2">
    <?php
            echo FormGrid::widget([
                'formName' => 'promotion',
                'rows' => [
                    [
                        'attributes' => [

                            'academicyear' => [
                                'type' => Form::INPUT_DROPDOWN_LIST,
                                'id' => 'academicyear',
                                'items' => $academicYearList,
                                'options' => ['prompt'=>'Please select','class' => ' from-control type'],
                                'value' => $academicYear,
                                'label' => 'Academic Year',
                                'labelOptions' => ['class' => 'form control-label acade', 'style' => 'color:red;font-size:12px;'],
                            ],

                        ],

                    ],

                ]
            ]);
            ?>
              <h5 class="error-msg1 hide text-danger" id="err1" style="font-size: 11px;"> </h5>
            </div>
  <div class="col-md-2">
    <?php
            echo FormGrid::widget([
                'formName' => 'promotion',
                'rows' => [
                    [
                        'attributes' => [

                            'classname' => [
                                'type' => Form::INPUT_DROPDOWN_LIST,
                                'items' => $gradeList,
                                'options' => ['prompt'=>'Please select','class' => ' from-control type'],
                                'value' => $class,
                                'label' => 'Class',
                                'labelOptions' => ['class' => 'form control-label', 'style' => 'color:red;font-size:12px;'],
                            ],

                        ],

                    ],

                ]
            ]);
            ?>
              <h5 class="error-msg2 hide text-danger" id="err2" style="font-size: 11px;"> </h5>
                </div>
                <div class="col-md-2">
    <?php
            echo FormGrid::widget([
                'formName' => 'promotion',
                'rows' => [
                    [
                        'attributes' => [

                            'section' => [
                                'type' => Form::INPUT_DROPDOWN_LIST,
                                'items' => $sectionsList,
                                'options' => ['prompt'=>'Please select','class' => ' from-control type'],
                                'value' => $section,
                                'label' => 'Section',
                                'labelOptions' => ['class' => 'form control-label', 'style' => 'color:red;font-size:12px;'],
                            ],

                        ],

                    ],

                ]
            ]);
            ?>
              <h5 class="error-msg3 hide text-danger" id="err3" style="font-size: 11px;"> </h5>
                </div>
                <div class="col-md-3">
    <?php
            echo FormGrid::widget([
                'formName' => 'promotion',
                'rows' => [
                    [
                        'attributes' => [

                            'studentname' => [
                                'type' => Form::INPUT_DROPDOWN_LIST,
                                'items' => $studentsNameList,
                                'options' => ['prompt'=>'Please select','class' => ' from-control type'],
                                'value' => $studentName,
                                'label' => 'Student Name',
                                'labelOptions' => ['class' => 'form control-label', 'style' => 'color:red;font-size:12px;'],
                            ],

                        ],

                    ],

                ]
            ]);
            ?>
              <h5 class="error-msg4 hide text-danger" id="err4" style="font-size: 11px;"> </h5>
            </div>
    <div class="col-md-3">
      <?= Html::submitButton('Search', ['class' => 'btn btn-danger btnformat searchbutton', 'id' => 'searchdate']) ?>
    </div>
  </div>
</div>
<div id="studentDetails">
          </div>
<script src="<?php echo $domainUrl . 'web/lib/js/jquery.min.js' ?>" type="text/javascript"></script>
<script>
  var url = "<?php echo $domainUrl . 'promotion/'; ?>";
  </script>
<script>
     $(document).ready(function() {
      function validateform() {
var className = $("#promotion-classname").val();
var academicYear = $("#promotion-academicyear").val();
      var section = $("#promotion-section").val();
      var studentName = $("#promotion-studentname").val();
if (academicYear == '') {
            $('.error-msg1').removeClass("hide");
        $('.error-msg1').html("Please select academic year.");
        return false;
          }else{
            $('.error-msg1').addClass("hide");
          }

          if (className == '') {
            $('.error-msg2').removeClass("hide");
        $('.error-msg2').html("Please select class.");
        return false;
          }else{
            $('.error-msg2').addClass("hide");
          }

          if (section == '') {
            $('.error-msg3').removeClass("hide");
        $('.error-msg3').html("Please select section.");
        return false;
          }else{
            $('.error-msg3').addClass("hide");
          }
          if (studentName == '') {
            $('.error-msg4').removeClass("hide");
        $('.error-msg4').html("Please select stydent name.");
        return false;
          }else{
            $('.error-msg4').addClass("hide");
          }
        }
     
   $(".searchbutton").on("click", function() {
    event.preventDefault();
        var validated = validateform();
        if (validated == false) {
          event.preventDefault();
          return false;
        } else {
      var studentName = $("#promotion-studentname").val();
      $.ajax({
        url: url + 'get-student-details',
        data: {
          'studentName' : studentName
        },
        type: 'POST',
        success: function(data) {
          $('#studentDetails').empty().append(data);
        },
        error: function(error) {
          console.log(error);
        }
      });
    }
  });
});
</script>
<script>
  $("#promotion-academicyear").on("change", function() {
      var academicYear = $(this).val();
      var className = $("#promotion-classname").val();
      var section = $("#promotion-section").val();
      $.ajax({
        url: url + 'get-student-name',
        data: {
          'academicYear' : academicYear,
          'className' : className,
          'section' : section
        },
        type: 'POST',
        success: function(response) {
          var data = JSON.parse(response);
          $("#promotion-studentname").html('<option value="">Please select</option>');
                    $.each(data.studentsNameList, function (key, value) {
                    
                    $("#promotion-studentname").append(
                     
                                  `<option value="${key}" selected>${value }</option>`
                              );
                  });

        },
        error: function(error) {
          console.log(error);
        }
      });
    });
    $("#promotion-classname").on("change", function() {
      var className = $(this).val();
      var academicYear = $("#promotion-academicyear").val();
      var section = $("#promotion-section").val();
      $.ajax({
        url: url + 'get-student-name',
        data: {
          'academicYear' : academicYear,
          'className' : className,
          'section' : section
        },
        type: 'POST',
        success: function(response) {
          var data = JSON.parse(response);
          $("#promotion-studentname").html('<option value="">Please select</option>');
                    $.each(data.studentsNameList, function (key, value) {
                    
                    $("#promotion-studentname").append(
                     
                                  `<option value="${key}" selected>${value }</option>`
                              );
                  });

        },
        error: function(error) {
          console.log(error);
        }
      });
    });
    $("#promotion-section").on("change", function() {
      var section = $(this).val();
      var academicYear = $("#promotion-academicyear").val();
      var className = $("#promotion-classname").val();
      $.ajax({
        url: url + 'get-student-name',
        data: {
          'academicYear' : academicYear,
          'className' : className,
          'section' : section
        },
        type: 'POST',
        success: function(response) {
          var data = JSON.parse(response);
          $("#promotion-studentname").html('<option value="">Please select</option>');
                    $.each(data.studentsNameList, function (key, value) {
                    
                    $("#promotion-studentname").append(
                     
                                  `<option value="${key}" selected>${value }</option>`
                              );
                  });

        },
        error: function(error) {
          console.log(error);
        }
      });
    });
    </script>
