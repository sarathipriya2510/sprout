<?php

use yii\widgets\ActiveForm;
use yii\helpers\Html;
use yii\web\View;
use yii\helpers\ArrayHelper;
use app\components\Helper;
use app\models\StockMaintanance;
use yii\bootstrap\Modal;


$currentDate = date('d-m-Y');

?>

<style>
  .btn {
    margin-top: 5px;
  }

  .bootstrap-select:not([class*="span"]):not([class*="col-"]):not([class*="form-control"]):not(.input-group-btn) {
    width: 225px;
  }
</style>

<div class="customer-form form-vertical">
  <form id="updateContactModalTitle">
    <input type="hidden" name="id" value="<?php echo $stockoutMaster['id']; ?>" class="edit-id">
    <div class="row hide" id="error-message" style="
    color: #E04B4A ;font-size:14px;font-weight:bold;
"></div>
    <div class="row">
      <div class="col-md-3">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Date <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input id="basicFlatpickr2" value="<?php echo date('d-m-Y', strtotime($stockoutMaster['stockout_date'])); ?>" name="date" class="form-control flatpickr flatpickr-input active" type="text" placeholder="Select Date..">
          <span> &nbsp;</span>
          <h5 class="error-msg1 hide text-danger" id="err1" style="font-size: 11px;"> </h5>
        </div>
      </div>
      <div class="col-md-3">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Class <span class="required" style="color:red"> *</span></label>
          <i class="flaticon-user-11"></i>
          <select class="selectpicker show-menu-arrow" id="editclass_id" name="classId" data-style="form-control" data-live-search="true">
            <option value="">Please select </option>
            <?php
            foreach ($gradeList as $key1 => $className) {
              $selectedclassName = \app\components\Helper::getGradeInfo($stockoutMaster['class_id']);
              $selected = '';
              if ($selectedclassName == $className) {
                $selected = "selected";
              }
            ?>
              <option data-tokens="<?php echo $key1; ?>" value="<?php echo $key1; ?>" <?= $selected ?>><?php echo $className; ?></option>
            <?php } ?>
          </select>
          <span> &nbsp;</span>
          <h5 class="error-msg2 hide text-danger" id="err2" style="font-size: 11px;"> </h5>
        </div>
      </div>
      <div class="col-md-3">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Section <span class="required" style="color:red"> *</span></label>
          <i class="flaticon-user-11"></i>
          <select class="selectpicker show-menu-arrow" id="editsection_id" name="sectionId" data-style="form-control" data-live-search="true">
            <option value="">Please select </option>
            <?php
            foreach ($sectionList as $key1 => $sectionName) {
              $selectedSectionName = \app\components\Helper::getSectionInfo($stockoutMaster['section_id']);
              $selected = '';
              if ($selectedSectionName == $sectionName) {
                $selected = "selected";
              }
            ?>
              <option data-tokens="<?php echo $key1; ?>" value="<?php echo $key1; ?>" <?= $selected ?>><?php echo $sectionName; ?></option>
            <?php } ?>
          </select>
          <span> &nbsp;</span>
          <h5 class="error-msg3 hide text-danger" id="err3" style="font-size: 11px;"> </h5>
        </div>
      </div>
      <div class="col-md-3">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Student<span class="required" style="color:red"> *</span></label>
          <i class="flaticon-user-11"></i>
          <select class="selectpicker show-menu-arrow" id="editstudent_id" name="studentId" data-style="form-control" data-live-search="true">
            <option value="">Please select </option>
            <?php

            foreach ($studentList as $key3 => $studentData) {
              $selectedStudentName = $studentList[$stockoutMaster['student_id']];

              $selectedStudent = '';
              if ($selectedStudentName == $studentData) {
                $selectedStudent = "selected";
              }
            ?>
              <option data-tokens="<?php echo $key3; ?>" value="<?php echo $key3; ?>" <?= $selectedStudent ?>><?php echo $studentData; ?></option>
            <?php } ?>
          </select>
          <span> &nbsp;</span>
          <h5 class="error-msg3 hide text-danger" id="err3" style="font-size: 11px;"> </h5>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-md-5">
        <label>Description</label>
        <textarea name="description" class="form-control" id="description"><?php echo $stockoutMaster['description']; ?></textarea>
      </div>
    </div>

    <div>&nbsp</div>
    <div class="col-md-12">
      <legend class="text-info"><small>Items</small></legend>
    </div>
    <div class="row">
      <div class="col-md-4" style="font-weight:bold">Item</div>
      <div class="col-md-2" style="font-weight:bold">Available Quantity</div>
      <div class="col-md-2" style="font-weight:bold">Requested Quantity</div>

    </div>
    <div id="product">
      <?php
      $itemID = "edititem";
      foreach ($stockoutMaster->stockoutitems as $key => $purchaseItems) {
        $getAvailableQuantity = StockMaintanance::find()->where(['category_id' => $purchaseItems->category_id])
          ->andwhere(['item_id' => $purchaseItems->item_id])
          ->andwhere(['academic_year_id' => $_SESSION['academicYearId']])
          ->asArray()->one();

        $availableQuantity = $getAvailableQuantity['item_count'];
      ?>
        <div class="row copyinvitems details after-add-more">
          <div class="control-group">
            <div class="col-md-4">
              <?php
              if ($key != 0) {
                $itemID = "item-" . $key . $purchaseItems->id;
              }
              ?>
              <select class="selectpicker show-menu-arrow edititem" id="<?php echo $itemID; ?>" name="StockoutItems[item][]" data-style="form-control" data-live-search="true">
                <option value="">Please select </option>
                <?php foreach ($itemList as $key3 => $value3) {
                  $selected = '';
                  if ($purchaseItems->item_id == $key3) {
                    $selected = "selected";
                  }
                ?>
                  <option value="<?php echo $key3; ?>" <?= $selected ?>><?php echo $value3; ?></option>
                <?php } ?>
              </select>
            </div>

            <div class="col-md-2"><input type="text" placeholder="0" value="<?php echo $availableQuantity; ?>" id="editquantity-0<?php echo $purchaseItems->id; ?>" class="form-control editqnty" name="StockoutItems[quantity][]"></div>
            <div class="col-md-2"><input type="text" placeholder="0" value="<?php echo $purchaseItems->quantity; ?>" id="editreqquantity-0<?php echo $purchaseItems->id; ?>" class="form-control editreqqnty" name="StockoutItems[reqquantity][]"></div>
            <?php if ($key != 0) { ?>
              <div class="col-md-1"> <button class="btn  new-item-remove remove" type="button"><i class="glyphicon glyphicon-trash" style="font-size:10px;"></i></button></div>
            <?php } ?>
            <input type="hidden" value="<?php echo $purchaseItems->id; ?>" name="StockoutItems[id][]">
            <input type="hidden" value="<?php echo $purchaseItems->quantity; ?>" id="oldquantity" data-row="0" name="StockoutItems[oldquantity][]">
          </div>
        </div>
        <?php } ?>
        <div class="row">&nbsp;</div>

    </div>
  

<div class="col-md-12" input-group-btn style="margin-top:21px">
  <div class="row">
    <div class="col-md-2">
      <button class="btn btn-success add-more" type="button"><i class="glyphicon glyphicon-plus"></i> ADD</button>
    </div>

  </div>
</div>



<div>&nbsp;</div>
<div class="modal-footer" style="border-top: 0 none;">
  <input class="btn stockout-update" type="submit" id="btn-edit" style="background-color: #009688;color: #fff;font-weight: 600;border: 1px solid #009688;padding: 10px 25px;" value="Update">
  <button class="btn" data-dismiss="modal" style="margin-top:5px;"> <i class="flaticon-delete-1"></i> Discard</button>
</div>
</form>
</div>

<script src="<?php echo $domainUrl . 'web/lib/js/jquery.min.js' ?>" type="text/javascript"></script>



<script>
  $('body').on('change', '.edititem', function() {
    var itemId = $(this).val();
    var getId = $(this).attr('id');
    var idPosition = getId.split('-');
    if (itemId !== '') {
      $.ajax({
        dataType: 'json',
        url: apiUrl + 'get-available-quantity',
        data: {
          itemId: itemId
        }
      }).done(function(data) {
        console.log('data', data);
        if (data == 'No Stock Available') {
          $('#error-message').removeClass("hide");
          $('#error-message').html("No Stock Available.");
          $(".stockout-update").addClass("disabled");
        } else {
          $('#error-message').addClass("hide");
          $("#editquantity-" + idPosition[1]).val(data);

          $(".stockout-update").removeClass("disabled");
        }
      });
    }



  });


  $('body').on('click', '.remove', function() {
    $(this).parents('.control-group').parent().remove();


  });
</script>
<script>
  var url = "<?php echo $domainUrl . 'stockout/'; ?>";
  var apiUrl = "<?php echo $domainUrl . 'stock-maintanance-api/'; ?>";
  $(document).ready(function() {

    $('#basicFlatpickr2').datepicker({
      format: 'dd-mm-yyyy'
    });

    $("#editclass_id").selectpicker({
      'noneSelectedText': 'Please select'
    });

    $("#editsection_id").selectpicker({
      'noneSelectedText': 'Please select'
    });
    $("#editstudent_id").selectpicker({
      'noneSelectedText': 'Please select'
    });

    $(".editcategory").selectpicker({
      'noneSelectedText': 'Please select'
    });
    $(".edititem").selectpicker({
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
        url: apiUrl + 'get-stockout-details',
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
        url: apiUrl + 'get-stockout-details',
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
        rows = rows + '<td>' + value.stockoutDate + '</td>';
        rows = rows + '<td>' + value.className + '</td>';
        rows = rows + '<td>' + value.sectionName + '</td>';
        rows = rows + '<td>' + value.studentName + '</td>';
        rows = rows + '<td class="skip-export" style="width:100px; text-align:center;"data-id="' + value.id + '">';
        rows = rows + '<a class="glyphicon glyphicon-edit icons updateData" data-toggle="modal" data-target="#update"></a>';

        rows = rows + '</td>';
        rows = rows + '</tr>';
      });



      $("tbody").html(rows);
    }
    $('body').on('input','.editreqqnty',function (){ 
  var requestedQuantity=$(this).val();
  
  var getId=$(this).attr('id');
  var idPosition = getId.split('-');
  var availableQuantity=$("#editquantity-"+idPosition[1]).val();

if(Number(requestedQuantity) > Number(availableQuantity) ){

        $('#error-message').removeClass("hide");
        $('#error-message').html("Requested Quantity is Greater than Available Quantity");
        $(".stockout-update").addClass("disabled");
        $(".add-more").addClass("disabled");
        
}else {

  $('#error-message').addClass("hide");
       $(".stockout-update").removeClass("disabled");
       $(".add-more").removeClass("disabled");
      
}
 });

    /* Create new Item */
    function validateform() {
      $('.text-danger').show();
      var item = document.getElementsByName('StockoutItems[item][]');
      var quantity = document.getElementsByName('StockoutItems[quantity][]');
      var price = document.getElementsByName('StockoutItems[reqquantity][]');

      $("#basicFlatpickr2").removeClass("error-highlight");
      $("#editclass_id").removeClass("error-highlight");
      $("#section").removeClass("error-highlight");
      $("#student").removeClass("error-highlight");

      if ($('#basicFlatpickr2').val() === '') {
        $('#err1').removeClass("hide");
        $('#err1').html("Date cannot be empty.");
        return false;
      } else {
        $('#err1').addClass("hide");
      }

      if ($('#editclass_id').val() === '') {
        $('#err2').removeClass("hide");
        $('#err2').html("Please select Class.");
        return false;
      } else {
        $('#err2').addClass("hide");
      }

      if ($('#editsection_id').val() === '') {
        $('#err3').removeClass("hide");
        $('#err3').html("Please select Section");
        return false;
      } else {
        $('#err3').addClass("hide");
      }
      if ($('#editstudent_id').val() === '') {
        $('#err4').removeClass("hide");
        $('#err4').html("Please select Student.");
        return false;
      } else {
        $('#err4').addClass("hide");
      }



      $("#error-message").removeClass("hide");
      for (k = 0; k < item.length; k++) {
        $(item[k]).removeClass("error-highlight");
        $(quantity[k]).removeClass("error-highlight");
        $(price[k]).removeClass("error-highlight");

      }
      for (i = 0; i < item.length; i++) {
          if ($("#edititem-" + [i]).val() == '') {
          $("#error-message").html("<p>Please select Item</p>");
          $("#edititem-" + [i]).addClass("error-highlight");
          return false;
        } else if (quantity[i].value == 0) {
          $("#error-message").html("<p>Quantity can not be 0 value</p>");
          $(quantity[i]).addClass("error-highlight");
          return false;
        } else if (!quantity[i].value.match(/^[0-9]*([.,][0-9]+)?$/)) {
          $("#error-message").html("<p>Quantity must be a number</p>");
          $(quantity[i]).addClass("error-highlight");
          return false;
        } else if (price[i].value == 0) {
          $("#error-message").html("<p>Requested Quantity can not be 0 value</p>");
          $(price[i]).addClass("error-highlight");
          return false;
        } else if (!price[i].value.match(/^[0-9]*([.,][0-9]+)?$/)) {
          $("#error-message").html("<p>Requested Quantity must be a number</p>");
          $(price[i]).addClass("error-highlight");
          return false;
        }

      }
      $("#error-message").addClass("hide");
    }
    $(document).ready(function() {
      $("form#updateContactModalTitle").on("submit", function(event) {
        alert();
        event.preventDefault();
        var validated = validateform();
        console.log('validated==', validated);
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
                url: apiUrl + 'update-stockout',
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
                    text: "Material Purchase Details Created Successfully!",
                    type: 'success',
                    padding: '2em'
                  })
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
<script>
  var counter = 1;
  $(".add-more").click(function() {
    var optionsValuesitem = $('#edititem option').map(function() {

      return $(this).val();
    }).get();
    var optionsTextitem = $('#edititem option').map(function() {
      return $(this).text();
    }).get();
    console.log('optionsTextitem', optionsTextitem);
    var optionsValueTextItem = "";
    $.each(optionsTextitem, function(index, val) {

      optionsValueTextItem = optionsValueTextItem + '<option value="' + optionsValuesitem[index] + '">' + val + '</option>';
    });
    console.log('optionsValueTextItem', optionsValueTextItem);

    var newContainer = $(document.createElement('div'));
    newContainer.after().html('<div class="clear">&nbsp</div><div class="control-group col-md-12 padding-0">' +
      '<div class="col-md-4"><select data-row = "' + counter + '" id="edititem-' + counter + '" class="selectpicker show-menu-arrow edititem" name="StockoutItems[item][]" data-style="form-control" data-live-search="true">' + optionsValueTextItem + '</select></div>' +
      '<div class="col-md-2"><input type="text" value="0" id="editquantity-' + counter + '" class="form-control editqnty" name="StockoutItems[quantity][]" ></div>' +
      '<div class="col-md-2"><input type="text" value="0" id="editreqquantity-' + counter + '" class="form-control editreqqnty" name="StockoutItems[reqquantity][]" ></div>' +
      '<div class=" col-md-1 rmbtn" style="margin-top:5px"><button class="btn  new-item-remove remove" type="button"><i class="glyphicon glyphicon-trash" style="font-size:10px; margin-right:0px;"></i></button></div>' +
      '<div class="clear">&nbsp</div>' +
      '</div>');
    newContainer.appendTo("#product");
    counter++;
    $(".edititem").selectpicker({
      'noneSelectedText': 'Please select'
    });

  });

  $("#editclass_id").on("change", function() {
      var className = $(this).val();
      console.log('className', className);
      var section = $("#editsection_id").val();
      console.log('section', section);
   
      $.ajax({
        url: url+'get-student-details',
        data: {
          'className': className,
          'section':section,
        },
        type: 'POST',
        success: function(response) {
          var data = JSON.parse(response);
        
          $("#editstudent_id").html('<option value="">Please Select</option>');
          $.each(data.studentsList, function (key, value) {
  $("#editstudent_id").append(
                `<option value="${key}">${value}</option>`
            );
});
$("#editstudent_id").selectpicker("refresh");
        },
        error: function(error) {
          console.log(error);
        }
      });
     
    });

    $("#editsection_id").on("change", function() {
      var section = $(this).val();
      console.log('section', section);
      var className = $("#editclass_id").val();
      console.log('className', className);
  
      $.ajax({
        url: url+'get-student-details',
        data: {
          'className': className,
          'section':section
        },
        type: 'POST',
        success: function(response) {
          var data = JSON.parse(response);
        
          $("#editstudent_id").html('<option value="">Please Select</option>');
          $.each(data.studentsList, function (key, value) {
  $("#editstudent_id").append(
                `<option value="${key}">${value}</option>`
            );
});
$("#editstudent_id").selectpicker("refresh");
        },
        error: function(error) {
          console.log(error);
        }
      });
     
    });

</script>