<?php

use kartik\grid\GridView;
use yii\helpers\Html;
use yii\web\View;
use app\models\StudentCourses;
use yii\helpers\Url;
use yii\bootstrap\Modal;

$this->params['breadcrumbs'][] = 'Student Promotion';
$currentDate = date('d-m-Y');
?>

<style>
  .modal-lg {
    width: 1000px !important;
  }



  .listBlock {
    float: left;
  }

  #sortable1,
  #sortable2 {
    list-style-type: none;
    margin: 0;
    padding: 0;
    margin-right: 10px;
    background: #DEEFF5;
    padding: 5px;
    width: 450px;
    /*     border: 1px solid black; */
    border-radius: 5px;
  }

  #sortable1 li,
  #sortable2 li,
  #sortable3 li {
    color: black;
    cursor: move;
    margin: 7px 17px;
    padding: 5px;
    font-size: 1.2em;
    width: 200px;
    background: none;
    background-color: #F07C65;
    border-radius: 5px;
    color: #DEEFF5
  }

  .selected {
    background: #e74 !important;
  }

  .hidden {
    display: none !important;
  }

  ul {
    list-style-type: none;
  }

  input {
    border-radius: 3px;
    border: 1px solid #fff;
    height: 30px;
  }

  .labelname {
    font-size: 16px;
    color: #00008B;
    font-weight: bold;

  }
</style>




<link href="<?php echo $domainUrl . 'web/lib/css/apps/contacts.css'; ?>" rel="stylesheet" type="text/css" />
<link href="<?php echo $domainUrl . 'web/lib/css/main.css'; ?>" rel="stylesheet" type="text/css" />



<div class="row">
  <div class="col-md-6 text-left add-label" style="font-size: 30px">
    <i class="fa fa-address-book-o aria-hidden=" true"></i> Student Promotion
  </div>

</div>




<div class="row layout-top-spacing" id="cancel-row">
  <div class="col-xl-12 col-lg-12 col-sm-12  layout-spacing">
    <div class="widget-content widget-content-area br-6">
      <div class="widget search-container">
        <div class="col-md-12">
          <form id="addContactModalTitle">
            <div><label class="labelname">From Academic Year</label><br>

              <div class="row">

              
                <div class="col-md-3">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Academic Year <span class="required" style="color:red">*</span></label>
                    <i class="flaticon-user-11"></i>
                    <select class="selectpicker show-menu-arrow" id="academic_year" name="academicYear" data-live-search="true">
                      <option value="">Please select </option>
                      <?php

                      foreach ($academicYearList as $key1 => $academicYear) {
                        $selected = '';
                        $selectedAcademicYear = \app\components\Helper::getAcademicYearInfo($getPrevID);
                        if ($selectedAcademicYear == $academicYear) {
                          $selected = "selected";
                        }
                      ?>
                        <option data-tokens="<?php echo $key1; ?>" value="<?php echo $key1; ?>" <?= $selected ?>><?php echo $academicYear; ?></option>
                      <?php } ?>

                    </select>
                    <span> &nbsp;</span>
                    <h5 class="error-msg7 hide text-danger" id="err7" style="font-size: 11px;"> </h5>
                  </div>
                </div>
                <div class="col-md-3">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Class <span class="required" style="color:red">*</span>&nbsp;&nbsp;&nbsp;&nbsp;</label>
                    <i class="flaticon-user-11"></i>
                    <select class="selectpicker show-menu-arrow" id="class" name="class" data-style="form-control" data-live-search="true">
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
            </div>
        </div>
        <div class="col-md-12"><br><br>
          <div><label class="labelname">To Academic Year</label></div><br>
          <div class="row">
            <div class="col-md-3">
              <div class="contact-name" style="padding-top: 0px;">
                <label>Academic Year <span class="required" style="color:red">*</span>&nbsp;&nbsp;&nbsp;&nbsp;</label>
                <i class="flaticon-user-11"></i>
                <select class="selectpicker show-menu-arrow" id="newacademicyear" name="newacademicYear" data-style="form-control" data-live-search="true">

                  <option value="">Please select </option>
                  <?php

                  foreach ($academicYearList as $key1 => $academicYear) {
                    $selected = '';
                    $selectedAcademicYear = \app\components\Helper::getAcademicYearInfo($getcurrentAcademicYear);
                    if ($selectedAcademicYear == $academicYear) {
                      $selected = "selected";
                    }
                  ?>
                    <option data-tokens="<?php echo $key1; ?>" value="<?php echo $key1; ?>" <?= $selected ?>><?php echo $academicYear; ?></option>
                  <?php } ?>

                </select>
                <span> &nbsp;</span>
                <h5 class="error-msg7 hide text-danger" id="err7" style="font-size: 11px;"> </h5>
              </div>
            </div>
            <div class="col-md-3">
              <div class="contact-name" style="padding-top: 0px;">
                <label> Promoted Class <span class="required" style="color:red">*</span>&nbsp;&nbsp;&nbsp;&nbsp;</label>
                <i class="flaticon-user-11"></i>
                <select class="selectpicker show-menu-arrow" id="newclass" name="newclass" data-style="form-control" data-live-search="true">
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
                <label> Promoted Section <span class="required" style="color:red">*</span>&nbsp;&nbsp;&nbsp;&nbsp;</label>
                <i class="flaticon-user-11"></i>
                <select class="selectpicker show-menu-arrow" id="newsection" name="newsection" data-style="form-control" data-live-search="true">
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
        </div>
      </div>

      <br>








    </div>
    <div class="row hide" id="error-message" style="color: #e7515a !important;font-size: 20px;font-weight: 600;">
      <div class="col-md-12 warning"></div>
    </div>

  </div>
  <br>
  <div class="row">
    <div class="col-md-10 dragdiv" id="dragdiv">

      <div class="listBlock">
        <h2 style="font-weight:bold">Selected Students List</h2>

        <ul id="sortable1" class='droptrue'>
          <li id="norecords">No Records Found</li>
          <!-- <li id="car" >car</li>
                        <li id="bus" >bus</li>
                        <li id="taxi" >texi</li>
                        <li id="truck" >truck</li>
                        <li id="train" >train</li>
                        <li id="bicycle" >bicycle</li> -->
        </ul>
      </div>
      <div class="listBlock">
        <h2 style="font-weight:bold">Promoted Students</h2>

        <ul id="sortable2" class='droptrue' style="min-height: 200px !important;">
          <li id="norecordsfound">No Records Found</li>
        </ul>
      </div>

      <br>




    </div>
    <br>

  </div>


</div>




</div>
</div>
</div>



<script src="<?php echo $domainUrl . 'web/lib/js/jquery.min.js' ?>" type="text/javascript"></script>
<script>
  var url = "<?php echo $domainUrl . 'student-promotion/'; ?>";


  $('#dragdiv').hide();
  $(document).ready(function() {

    

    $("#academic_year").attr("disabled", "disabled");

    $("#newacademicyear").attr("disabled", "disabled");

    $('#admission_date').datepicker({
      format: 'dd-mm-yyyy'
    });

    $("#academic_year").selectpicker({
      'noneSelectedText': 'Please select'
    });
    $("#class").selectpicker({
      'noneSelectedText': 'Please select'
    });
    $("#section").selectpicker({
      'noneSelectedText': 'Please select'
    });
    $("#newacademicyear").selectpicker({
      'noneSelectedText': 'Please select'
    });
    $("#newclass").selectpicker({
      'noneSelectedText': 'Please select'
    });
    $("#newsection").selectpicker({
      'noneSelectedText': 'Please select'
    });

    $("#newclass").on("change", function() {


      var newSection = $("#newsection").val();
      var newClass = $("#newclass").val();
      var newacademicYear = $("#newacademicyear").val();

      var oldClass = $("#class").val();
      var oldSection = $("#section").val();
      var oldacademicYear = $("#academic_year").val();

      console.log('section--', newClass, newSection);
      if (newClass != '' && newSection != '') {
        $('#dragdiv').show();
      } else {
        $('#dragdiv').hide();
      }
      $("ul#sortable1").empty()
      $.ajax({
        url: url + 'get-student-details',
        data: {
          'oldacademicYear': oldacademicYear,
          'oldClass': oldClass,
          'oldSection': oldSection,
          'academicYear': newacademicYear,
          'className': newClass,
          'section': newSection,
        },
        type: 'POST',
        success: function(response) {
          var data = JSON.parse(response);
          $.each(data.studentsList, function(key, value) {

            $("#norecords").hide();
            $("#norecordsfound").hide();

            var item = $("<li id=" + value + " data-id=" + key + " >" + value + "</li>");
            //  console.log('item===',item);
            //  console.log('value===',value);
            $("ul#sortable1").append(item);

          });

        },
        error: function(error) {
          console.log(error);
        }
      });

    });

    $("#newsection").on("change", function() {
      var section = $(this).val();
      var className = $("#class").val();

      var academicYear = $("#academic_year").val();
      if (className == '') {
        $('#error-message').removeClass("hide");
        $('#error-message').html("Please Select Class");
        return false;
      } else {
        $('#error-message').addClass("hide");
      }
      var newSection = $("#newsection").val();
      var newClass = $("#newclass").val();
      var newacademicYear = $("#newacademicyear").val();

      var oldClass = $("#class").val();
      var oldSection = $("#section").val();
      var oldacademicYear = $("#academic_year").val();
      if (newClass != '' && newSection != '') {
        $('#dragdiv').show();
      } else {
        $('#dragdiv').hide();
      }
      $("ul#sortable1").empty()
      $.ajax({
        url: url + 'get-student-details',
        data: {
          'oldacademicYear': oldacademicYear,
          'oldclassName': oldClass,
          'oldSection': oldSection,
          'academicYear': newacademicYear,
          'className': newClass,
          'section': newSection,
        },
        type: 'POST',
        success: function(response) {
          var data = JSON.parse(response);
          $.each(data.studentsList, function(key, value) {

            $("#norecords").hide();
            $("#norecordsfound").hide();

            var item = $("<li id=" + value + " data-id=" + key + " >" + value + "</li>");
            //  console.log('item===++',item);
            $("ul#sortable1").append(item);

          });
        },
        error: function(error) {
          console.log(error);
        }
      });

    });

    $("#newclass").on("change", function() {
      var newClass = $(this).val();
      var className = $("#class").val();
      var section = $("#section").val();
      var newSection = $("#newsection").val();
      if (className == '') {
        $('#error-message').removeClass("hide");
        $('#error-message').html("Please Select Class");
        return false;
      } else {
        $('#error-message').addClass("hide");
      }

      if (section == '') {
        $('#error-message').removeClass("hide");
        $('#error-message').html("Please Select Class");
        return false;
      } else {
        $('#error-message').addClass("hide");
      }

      console.log('newsection--', newClass, newSection);
      if (newClass != '' && newSection != '') {
        $('#dragdiv').show();
      } else {
        $('#dragdiv').hide();
      }



    });

    $("#newsection").on("change", function() {
      var newSection = $(this).val();
      var className = $("#class").val();
      var newclass = $("#newclass").val();


      if (className == '') {
        $('#error-message').removeClass("hide");
        $('#error-message').html("Please Select Class");
        return false;
      } else {
        $('#error-message').addClass("hide");
      }

      if (section == '') {
        $('#error-message').removeClass("hide");
        $('#error-message').html("Please Select Class");
        return false;
      } else {
        $('#error-message').addClass("hide");
      }
      if (newclass == '') {
        $('#error-message').removeClass("hide");
        $('#error-message').html("Please Select Promoted Class");
        return false;
      } else {
        $('#error-message').addClass("hide");
      }

      console.log('newsection--', newclass, newSection);
      if (newclass != '' && newSection != '') {
        $('#dragdiv').show();
      } else {
        $('#dragdiv').hide();
      }


    });



  });
</script>
<script>
  $(function() {




    $('.droptrue').on('click', 'li', function() {
      console.log("ffff");
      $(this).toggleClass('selected');
    });




    $("ul.droptrue").sortable({
      connectWith: 'ul.droptrue',
      opacity: 0.6,
      revert: true,
      helper: function(e, item) {
        // console.log('parent-helper');
        // console.log(item);
        console.log('item==', item);
        var outerhtml = item[0].dataset;
        console.log('outerhtml==', outerhtml);
        var studentId = outerhtml.id;
        var academicYear = $('#academic_year').val();
        var newacademicYear = $('#newacademicyear').val();
        var className = $('#class').val();
        var section = $('#section').val();
        var newclassName = $('#newclass').val();
        var newsection = $('#newsection').val();
        var joiningdate = $('#admission_date').val();
        $.ajax({
          url: url + 'update-student-promotion',
          data: {
            'academicYear': academicYear,
            'newacademicYear': newacademicYear,
            'joiningDate': joiningdate,
            'newacademicYear': newacademicYear,
            'studentId': studentId,
            'oldclassName': className,
            'oldsection': section,
            'newclassName': newclassName,
            'newsection': newsection
          },
          type: 'POST',
          success: function(response) {
            var data = JSON.parse(response);
            console.log('data==', data);

          },
          error: function(error) {
            console.log(error);
          }
        });

        if (!item.hasClass('selected'))
          item.addClass('selected');
        var elements = $('.selected').not('.ui-sortable-placeholder').clone();
        var helper = $('<ul/>');
        item.siblings('.selected').addClass('hidden');
        return helper.append(elements);
        // }else{
        //   // $('#err4').removeClass("hide");
        //   //   $('#err4').html("Last name cannot be empty.");
        // }

      },
      start: function(e, ui) {

        var elements = ui.item.siblings('.selected.hidden').not('.ui-sortable-placeholder');
        console.log('outsideee', elements);
        ui.item.data('items', elements);
      },
      receive: function(e, ui) {
        // console.log('jjinside');
        ui.item.before(ui.item.data('items'));
      },
      stop: function(e, ui) {
        ui.item.siblings('.selected').removeClass('hidden');
        $('.selected').removeClass('selected');
      },
      update: function() {
        // updatePostOrder();
        // updateAdd();
      }
    });


    $("#sortable1, #sortable2, #sortable3").disableSelection();
    // $("#sortable1, #sortable2, #sortable3").css('minHeight', $("#sortable1, #sortable2").height() + "px");
  });



  function updatePostOrder() {
    //  console.log('dffdfdf');
    // var arr = [];

    // $("#sortable2 li").each(function () {
    //     arr.push($(this).attr('data-id'));

    // });
    // console.log('data==', name);
    // $('#postOrder').val(arr.join(','));


  }
  // var studentId= arr.join(',');
  //     var academicYear= $('#academic_year').val();
  //     var newacademicYear= $('#newacademicyear').val();
  //     var className= $('#class').val();
  //     var section= $('#section').val();
  //     var newclassName= $('#newclass').val();
  //     var newsection= $('#newsection').val();
  //     $.ajax({
  //         url: url + 'update-student-promotion',
  //         data: {
  //           'academicYear':academicYear,
  //           'newacademicYear':newacademicYear,
  //           'studentId': studentId,
  //           'class': className,
  //           'section': section,
  //           'newclassName':newclassName,
  //           'newsection':newsection
  //         },
  //         type: 'POST',
  //         success: function(response) {
  //           var data = JSON.parse(response);
  //           console.log('data==', data);

  //         },
  //         error: function(error) {
  //           console.log(error);
  //         }
  //       });

  // function updateAdd() {
  //     var arr = [];
  //     $("#sortable3 li").each(function () {
  //         arr.push($(this).attr('id'));
  //     });
  //     $('#add').val(arr.join(','));
  // }
</script>