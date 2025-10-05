<?php

use kartik\grid\GridView;
use yii\helpers\Html;
use yii\web\View;
use yii\helpers\Url;
use yii\bootstrap\Modal;


$this->params['breadcrumbs'][] = 'Fees Structure';
$currentDate = date('d-m-Y');
?>
<link href="<?php echo $domainUrl . 'web/lib/css/apps/contacts.css'; ?>" rel="stylesheet" type="text/css" />

<link href="<?php echo $domainUrl . 'web/lib/css/main.css'; ?>" rel="stylesheet" type="text/css" />
<div class="row">
  <div class="col-md-6 text-left add-label" style="font-size: 32px">

    <i class="fa fa-sign-in" aria-hidden="true"></i> Fees Structure
  </div>

  <div class="col-md-6 text-right add-label" style="padding-top: 12px">
    <button type="button" class="btn btn-success" data-toggle="modal" data-target="#create-fees">
      New
    </button>
  </div>
</div>

<div class="row layout-top-spacing" id="cancel-row">

  <div class="col-xl-12 col-lg-12 col-sm-12  layout-spacing">
    <div class="widget-content widget-content-area br-6">
      <table id="zero-config" class="table table-striped" style="width:100%">
        <thead>
          <tr>
            <th width="1%"></th>
            <th>Grade</th>
            <th>Fees Type</th>
            <th>Amount</th>
            <th>Fine Amount</th>
            <th class="no-content">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php
          if (!empty($getData)) {
            foreach ($getData as $key => $feesData) { ?>
              <tr>
                <td></td>
                <td><?php echo \app\components\Helper::getGradeInfo($feesData['grade_id']) ?></td>
                <td><?php echo \app\components\Helper::getFeesTypeInfo($feesData['fees_type']);?></td>
                <td><?php echo $feesData['amount'];?></td>
                <td><?php echo $feesData['fine_amount'];?></td>
                <td data-id="<?php echo $feesData['id']; ?>" class="skip-export" style="width:100px; text-align:center;">

                  <a data-toggle="modal" data-target="#edit-fees" class="glyphicon glyphicon-edit icons edit-fees"></a>
                  <a class="glyphicon glyphicon-trash icons remove-item"></a>
                </td>
              </tr>
          <?php }
          } ?>
        </tbody>

      </table>
    </div>
  </div>

</div>


<div class="modal fade" style="top:150px" id="create-fees" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-body">
        <i class="flaticon-cancel-12 close" data-dismiss="modal"></i>
        <div class="add-contact-box">
          <div class="add-contact-content">
            <form id="addContactModalTitle">
              <input type="hidden" name="id" class="edit-id">
              <div class="row">
              <div class="col-md-6">
                  <div class="contact-name" style="padding-top: 20px;">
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
                  <div class="contact-name" style="padding-top: 20px;">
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
                  <div class="contact-name" style="padding-top: 20px;">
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
                  <div class="contact-name" style="padding-top: 20px;">
                    <label>Due Date <span class="required" style="color:red">*</span></label>
                    <i class="flaticon-user-11"></i>
                    <input id="basicFlatpickr1" value="<?php echo $currentDate ?>" name="dueDate" class="form-control flatpickr flatpickr-input active" type="text" placeholder="Select Date..">
                    <span> &nbsp;</span>
                    <h5 class="error-msg3 hide text-danger" id="err3" style="font-size: 11px;"> </h5>
                  </div>
                </div>
               
                      </div>
                      <div class="row">
                      <div class="col-md-6">
                                                                        <div class="contact-name" style="padding-top: 20px;">
                                                                        <label>Amount <span class="required" style="color:red">*</span></label>    
                                                                            <i class="flaticon-user-11"></i>
                                                                            <input type="text" id="amount"  name="amount" class="form-control" placeholder="0.00">
                                                                            <span> &nbsp;</span>
                    <h5 class="error-msg4 hide text-danger" id="err4" style="font-size: 11px;"> </h5>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="contact-name" style="padding-top: 20px;">
                                                                        <label>Fine Amount <span class="required" style="color:red">*</span></label>    
                                                                            <i class="flaticon-user-11"></i>
                                                                            <input type="text" id="fine_amount"  name="fineAmount" class="form-control" placeholder="0.00">
                                                                            <span> &nbsp;</span>
                    <h5 class="error-msg5 hide text-danger" id="err5" style="font-size: 11px;"> </h5>
                                                                        </div>
                                                                    </div>
                  
              </div>
          </div>
        </div>
      </div>
      <div class="modal-footer" style="border-top: 0 none;">
        <input class="btn fees-create" type="submit" id="btn-add" style="background-color: #4361ee;color: #fff;font-weight: 600;border: 1px solid #4361ee;padding: 10px 25px;" value="Submit">
        <button class="btn" data-dismiss="modal" style="margin-top:5px;"> <i class="flaticon-delete-1"></i> Discard</button>
        </form>
      </div>
    </div>
  </div>
</div>


<!-- edit model -->


<div class="modal fade" style="top:150px" id="edit-fees" tabindex="-1" role="dialog" aria-labelledby="editContactModalTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-body">
        <i class="flaticon-cancel-12 close" data-dismiss="modal"></i>
        <div class="add-contact-box">
          <div class="add-contact-content">
            <form id="editContactModalTitle">
              <input type="hidden" name="id" class="edit-id">
              <div class="row">
              <div class="col-md-6">
                  <div class="contact-name" style="padding-top: 20px;">
                    <label>Academic Year<span class="required" style="color:red"> *</span></label>
                    <i class="flaticon-user-11"></i>
                    <select  class="selectpicker show-menu-arrow" id="editacademic_year"   name="editacademicYear" data-style="form-control" 
            data-live-search="true">
                      <option value="">Please select </option>
                      <?php

                      foreach ($academicYearList as $key3 => $academicYear) {

                      ?>
                        <option value="<?php echo $key3; ?>"><?php echo $academicYear; ?></option>
                      <?php } ?>
                    </select>
                    <span> &nbsp;</span>
                    <h5 class="error-msg61 hide text-danger" id="err61" style="font-size: 11px;"> </h5>
                  </div>
                </div>
              <div class="col-md-6">
                  <div class="contact-name" style="padding-top: 20px;">
                    <label>Grade Name<span class="required" style="color:red"> *</span></label>
                    <i class="flaticon-user-11"></i>
                    <select  class="selectpicker show-menu-arrow" id="editgrade_id"   name="editgradeId" data-style="form-control" 
            data-live-search="true">
                      <option value="">Please select </option>
                      <?php

                      foreach ($gradeList as $key1 => $value1) {

                      ?>
                        <option value="<?php echo $key1; ?>"><?php echo $value1; ?></option>
                      <?php } ?>
                    </select>
                    <span> &nbsp;</span>
                    <h5 class="error-msg11 hide text-danger" id="err11" style="font-size: 11px;"> </h5>
                  </div>
                </div>
              
                      </div>
                      <div class="row">
                      <div class="col-md-6">
                  <div class="contact-name" style="padding-top: 20px;">
                    <label>Fees Type<span class="required" style="color:red"> *</span></label>
                    <i class="flaticon-user-11"></i>
                    <select  class="selectpicker show-menu-arrow" id="editfees_type"   name="editfeesType" data-style="form-control" 
            data-live-search="true">
                      <option value="">Please select </option>
                      <?php

                      foreach ($feesTypeList as $key2 => $value2) {

                      ?>
                        <option value="<?php echo $key2; ?>"><?php echo $value2; ?></option>
                      <?php } ?>
                    </select>
                    <span> &nbsp;</span>
                    <h5 class="error-msg21 hide text-danger" id="err21" style="font-size: 11px;"> </h5>
                  </div>
                </div>
                      <div class="col-md-6">
                  <div class="contact-name" style="padding-top: 20px;">
                    <label>Due Date <span class="required" style="color:red">*</span></label>
                    <i class="flaticon-user-11"></i>
                    <input id="basicFlatpickr2" value="<?php echo $currentDate ?>" name="dueDate" class="form-control flatpickr flatpickr-input active" type="text" placeholder="Select Date..">
                    <span> &nbsp;</span>
                    <h5 class="error-msg31 hide text-danger" id="err31" style="font-size: 11px;"> </h5>
                  </div>
                </div>
               
                      </div>
                      <div class="row">
                      <div class="col-md-6">
                                                                        <div class="contact-name" style="padding-top: 20px;">
                                                                        <label>Amount <span class="required" style="color:red">*</span></label>    
                                                                            <i class="flaticon-user-11"></i>
                                                                            <input type="text" id="editamount"  name="editamount" class="form-control" placeholder="0.00">
                                                                            <span> &nbsp;</span>
                    <h5 class="error-msg41 hide text-danger" id="err41" style="font-size: 11px;"> </h5>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="contact-name" style="padding-top: 20px;">
                                                                        <label>Fine Amount <span class="required" style="color:red">*</span></label>    
                                                                            <i class="flaticon-user-11"></i>
                                                                            <input type="text" id="editfine_amount"  name="editfineAmount" class="form-control" placeholder="0.00">
                                                                            <span> &nbsp;</span>
                    <h5 class="error-msg51 hide text-danger" id="err51" style="font-size: 11px;"> </h5>
                                                                        </div>
                                                                    </div>
              </div>

          </div>
        </div>
      </div>
      <div class="modal-footer" style="border-top: 0 none;">
        <input class="btn fees-update" type="submit" id="btn-edit" style="background-color: #009688;color: #fff;font-weight: 600;border: 1px solid #009688;padding: 10px 25px;" value="Update">
        <button class="btn" data-dismiss="modal" style="margin-top:5px;"> <i class="flaticon-delete-1"></i> Discard</button>
        </form>
      </div>
    </div>
  </div>
</div>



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
    $(document).on('shown.bs.modal', '.modal', function() {
      $('#grade_id').val(null).trigger('change');
      $('#fees_type').val(null).trigger('change');
      $("#create-fees").find("input[name='amount']").val('');
      $("#create-fees").find("input[name='fineAmount']").val('');
      $('.text-danger').hide();
    });
    var form_action = $("#create-fees").find("form").attr("action");
    var academicYear=$("#academic_year").val();
    var grade=$("#grade_id").val();
    var feesType=$("#fees_type").val();
    var amount = $("#create-fees").find("input[name='amount']").val();
    var fineAmount = $("#create-fees").find("textarea[name='fineAmount']").val();

    var page = 1;
    var current_page = 1;
    var total_page = 0;
    var is_ajax_fire = 0;


    manageData();


    /* manage data list */
    function manageData() {
      console.log('else');
      $.ajax({
        dataType: 'json',
        url: apiUrl + 'get-fees-structure-details',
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
        url: apiUrl + 'get-fees-structure-details',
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
        rows = rows + '<td>' + count + '</td>';
        rows = rows + '<td>' + value.gradeName + '</td>';
        rows = rows + '<td>' + value.feesType + '</td>';
        rows = rows + '<td>' + value.amount + '</td>';
        rows = rows + '<td>' + value.fineAmount + '</td>';
        rows = rows + '<td class="skip-export" style="width:100px; text-align:center;"data-id="' + value.id + '">';

        rows = rows + '<a data-toggle="modal" data-target="#edit-fees" class="glyphicon glyphicon-edit icons edit-fees"></a>';
        rows = rows + '<a class="glyphicon glyphicon-trash icons remove-item"></a>';
        rows = rows + '</td>';
        rows = rows + '</tr>';
      });



      $("tbody").html(rows);
    }


    /* Create new Item */
    function validateform() {
      
      var academicYear=$("#academic_year").val();
      var grade = $("#grade_id").val();
      var feesType = $("#fees_type").val();
      var dueDate = $("#basicFlatpickr1").val();
      var amount = $("#create-fees").find("input[name='amount']").val();
      var fineAmount = $("#create-fees").find("input[name='fineAmount']").val();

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

      if (dueDate == '') {
        $('#err3').removeClass("hide");
        $('#err3').html("Date cannot be blank.");
        return false;
      } else {
        $('#err3').addClass("hide");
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

      if (fineAmount == '') {
        $('#err5').removeClass("hide");
        $('#err5').html("Fine amount cannot be empty.");
        return false;
      } else {
        $('#err5').addClass("hide");
      }

      if(fineAmount==0||!fineAmount.match(/^[0-9]*([.,][0-9]+)?$/) ) {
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

                  getPageData();
                  $("#create-fees").modal('hide');
                  swal({
                    text: "Grade Created Successfully!",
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

    /* Remove Item */
    $("body").on("click", ".remove-item", function() {
      var id = $(this).parent("td").data('id');
      var c_obj = $(this).parents("tr");
      swal({
        title: 'Are you sure?',
        text: "You want to delete the data!",
        showCancelButton: true,
        confirmButtonText: 'Delete',
        padding: '2em'
      }).then(function(result) {
        if (result.value) {
          $.ajax({
            dataType: 'json',
            type: 'POST',
            url: apiUrl + 'delete-fees-structure',
            data: {
              id: id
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
              $.blockUI({
                timeout: 1, //unblock after 2 seconds
              });
              c_obj.remove();
              getPageData();
              swal({
                text: "Fees Structure Details Deleted Successfully!",
                type: 'success',
                padding: '2em'
              })
            },
            complete: function() {},

          });

        }
      })

    });


    /* Edit Item */
    $("body").on("click", ".edit-fees", function() {
      var id = $(this).parent("td").data('id');
      $("#editacademic_year").html('');
      $("#editgrade_id").html('');
      $("#editfees_type").html('');
      $.ajax({
        url: url + 'get-fees-structure',
        data: {
          'id': id
        },
        type: 'POST',
        success: function(response) {
          var data = JSON.parse(response);
          console.log('data', data);
          var grade = data[0];
          var feesType = data[1];
          var date = data[2];
          var amount = data[3];
          var fineAmount = data[4];
          var academicYear = data[5];

          $("#editacademic_year").html('<option value="">Please Select</option>');
          $.each(data.academicYearList, function (key, value) {
if(value==academicYear) {
  $("#editacademic_year").append(
                `<option value="${key}" selected>${value}</option>`
            );
} else {
  $("#editacademic_year").append(
                `<option value="${key}">${value}</option>`
            );
}

});
$("#editacademic_year").selectpicker("refresh");

          $("#editgrade_id").html('<option value="">Please Select</option>');
          $.each(data.gradeList, function (key, value) {
if(value==grade) {
  $("#editgrade_id").append(
                `<option value="${key}" selected>${value}</option>`
            );
} else {
  $("#editgrade_id").append(
                `<option value="${key}">${value}</option>`
            );
}

});
$("#editgrade_id").selectpicker("refresh");

$("#editfees_type").html('<option value="">Please Select</option>');
          $.each(data.feesTypeList, function (key, value) {
if(value==feesType) {
  $("#editfees_type").append(
                `<option value="${key}" selected>${value}</option>`
            );
} else {
  $("#editfees_type").append(
                `<option value="${key}">${value}</option>`
            );
}

});
$("#editfees_type").selectpicker("refresh");
          $('#basicFlatpickr2').val(date);
          $('#editamount').val(amount);
          $('#editfine_amount').val(fineAmount);

        },
        error: function(error) {
          console.log(error);
        }
      });
      $("#edit-fees").find(".edit-id").val(id);


    });


    /* Updated new Item */
    function editvalidateform() {
      var academicYear=$("#editacademic_year").val();
      var grade = $("#editgrade_id").val();
      var feesType = $("#editfees_type").val();
      var dueDate = $("#basicFlatpickr2").val();
      var amount = $("#edit-fees").find("input[name='editamount']").val();
      var fineAmount = $("#edit-fees").find("input[name='editfineAmount']").val();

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

      if (dueDate == '') {
        $('#err31').removeClass("hide");
        $('#err31').html("Date cannot be blank.");
        return false;
      } else {
        $('#err31').addClass("hide");
      }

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

      if (fineAmount == '') {
        $('#err51').removeClass("hide");
        $('#err51').html("Fine amount cannot be empty.");
        return false;
      } else {
        $('#err51').addClass("hide");
      }

      if(fineAmount==0||!fineAmount.match(/^[0-9]*([.,][0-9]+)?$/) ) {
         $('#err51').removeClass("hide");
            $('#err51').html("Fine amount must be a number or float number.");
            return false;
        } else {
        $('#err51').addClass("hide");
      }
    }
    $(document).ready(function() {
      $("form#editContactModalTitle").on("submit", function(event) {
        // alert('ss');
        event.preventDefault();
        var validated = editvalidateform();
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

                  getPageData();
                  $("#edit-fees").modal('hide');
                  swal({
                    text: "Grade Updated Successfully!",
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
            $(".fees-create").addClass("disabled");
            return false;
          } else {
            $(".fees-create").removeClass("disabled");
            $('.error-msg1').addClass("hide");
          }

        },
        error: function(error) {
          console.log(error);
        }
      });

    });

    $('#editcourse_name').on('input', function() {
      var gradeName = $(this).val();
      var existId = $("#edit-fees").find(".edit-id").val();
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
            $('.error-msg2').removeClass("hide");
            $('.error-msg2').html("Grade name is already exist");
            $(".fees-update").addClass("disabled");
            return false;
          } else {
            $(".fees-update").removeClass("disabled");
            $('.error-msg2').addClass("hide");
          }

        },
        error: function(error) {
          console.log(error);
        }
      });

    });

  });
</script>
<script>
  $(document).ready(function() {
    var table = $('#zero-config').DataTable({
      "dom": "<'dt--top-section'<'row'<'col-12 col-sm-6 d-flex justify-content-sm-start justify-content-center'l><'col-12 col-sm-6 d-flex justify-content-sm-end justify-content-center mt-sm-0 mt-3'f>>>" +
        "<'table-responsive'tr>" +
        "<'dt--bottom-section d-sm-flex justify-content-sm-between text-center'<'dt--pages-count  mb-sm-0 mb-3'i><'dt--pagination'p>>",
      "oLanguage": {
        // "oPaginate": { "sPrevious": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-left"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>', "sNext": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-right"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>' },
        "sInfo": "Showing page _PAGE_ of _PAGES_",
        "sSearch": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>',
        "sSearchPlaceholder": "Search...",
        "sLengthMenu": "Results :  _MENU_",
      },
      "stripeClasses": [],
      "lengthMenu": [7, 10, 20, 50],
      "pageLength": 7
    });
  });
</script>