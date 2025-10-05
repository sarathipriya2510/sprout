<?php

use yii\widgets\ActiveForm;
use yii\helpers\Html;
use yii\web\View;
use yii\helpers\ArrayHelper;
use app\components\Helper;
use yii\bootstrap\Modal;

?>

<style>
  .btn {
    margin-top: 5px;
  }
</style>
<div class="customer-form form-vertical">
  <form id="addContactModalTitle">
    <div class="row">
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Supplier Name <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input type="text" id="supplier_name" name="supplierName" class="form-control" placeholder="Enter Supplier Name">
          <span> &nbsp;</span>
          <h5 class="error-msg1 hide text-danger" id="err1" style="font-size: 11px;"> </h5>
        </div>
      </div>
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Contact Number <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input type="text" id="contact_number" minlength="10" maxlength="10" name="contactNumber" class="form-control" placeholder="Enter Contact Number">
          <span> &nbsp;</span>
          <h5 class="error-msg2 hide text-danger" id="err2" style="font-size: 11px;"> </h5>
        </div>
      </div>
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Email <span class="required" style="color:red">*</span> </label>
          <i class="flaticon-user-11"></i>
          <input type="text" id="email" name="email" class="form-control" placeholder="Enter Email Id">
          <span> &nbsp;</span>
          <h5 class="error-msg3 hide text-danger" id="err3" style="font-size: 11px;"> </h5>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Contact Person Name <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input type="text" id="contact_person_name" name="contactPersonName" class="form-control" placeholder="Enter Contact Person Name">
          <span> &nbsp;</span>
          <h5 class="error-msg4 hide text-danger" id="err4" style="font-size: 11px;"> </h5>
        </div>
      </div>
      <div class="col-md-3">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Contact Person Number <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input type="text" id="contact_person_number" minlength="10" maxlength="10" name="contactPersonNumber" class="form-control" placeholder="Enter Contact Person  Number">
          <span> &nbsp;</span>
          <h5 class="error-msg5 hide text-danger" id="err5" style="font-size: 11px;"> </h5>
        </div>
      </div>
      <div class="col-md-5">
        <div class="contact-remarks" style="padding-top: 0px;">
          <label>Address <span class="required" style="color:red">*</span> </label>
          <i class="flaticon-mail-26"></i>
          <textArea id="address" rows="3" name="address" class="form-control" placeholder="Enter Address"></textArea>
          <span> &nbsp;</span>
          <h5 class="error-msg6 hide text-danger" id="err6" style="font-size: 11px;"> </h5>
        </div>
      </div>
    </div>
<div class="row">
      
      <div class="col-md-6">
        <div class="contact-remarks" style="padding-top: 0px;">
          <label>Description </label>
          <i class="flaticon-mail-26"></i>
          <textArea id="description" rows="3" name="description" class="form-control" placeholder="Enter Description"></textArea>
          <span> &nbsp;</span>
        </div>
      </div>
</div>
    <div class="modal-footer" style="border-top: 0 none;">
      <input class="btn supplierName-create" type="submit" id="btn-add" style="background-color: #4361ee;color: #fff;font-weight: 600;border: 1px solid #4361ee;padding: 10px 25px;" value="Submit">
      <button class="btn" data-dismiss="modal" style="margin-top:5px;"> <i class="flaticon-delete-1"></i> Discard</button>
    </div>
  </form>
</div>

<script src="<?php echo $domainUrl . 'web/lib/js/jquery.min.js' ?>" type="text/javascript"></script>

<script>
  var url = "<?php echo $domainUrl . 'suppliers/'; ?>";
  var apiUrl = "<?php echo $domainUrl . 'datamaster-api/'; ?>";
  $(document).ready(function() {
    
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
        url: apiUrl + 'get-suppliers-details',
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
        url: apiUrl + 'get-suppliers-details',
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
       
       rows = rows + '<td>' + value.supplierName + '<br><i class="fa fa-phone text-primary"></i> '+value.contactNumber+'</td>';
       rows = rows + '<td>' + value.email + '</td>';
       rows = rows + '<td>' + value.contactPersonName + '</td>';
       rows = rows + '<td>' + value.contactPersonNumber + '</td>';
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
      var supplierName = $("#supplier_name").val();
      var contactNumber = $("#contact_number").val();
      var regex = /^[0-9 ]+$/;
      var reg = /^([A-Za-z0-9_\-\.])+\@([A-Za-z0-9_\-\.])+\.([A-Za-z]{2,4})$/;
      var isValidContactNumber = regex.test(document.getElementById("contact_number").value);
      var isValidCPNumber = regex.test(document.getElementById("contact_person_number").value);
      var contactPersonName = $("#contact_person_name").val();
      var email = $("#email").val();
      var cpNumber = $("#contact_person_number").val();
      var address = $("#address").val();

      $('.text-danger').show();
      if (supplierName == '') {
        $('#err1').removeClass("hide");
        $('#err1').html("Supplier name cannot be empty.");
        return false;
      } else {
        $('#err1').addClass("hide");
      }
      if (contactNumber == '') {
        $('#err2').removeClass("hide");
        $('#err2').html("Contact number cannot be empty.");
        return false;
      } else {
        $('#err2').addClass("hide");
      }
     
      if (!isValidContactNumber) {
        $('#err2').removeClass("hide");
        $('#err2').html("Contact number must be use Numbers.");
        return false;
      } else {
        $('#err2').addClass("hide");
      }
      if (email == '') {
        $('#err3').removeClass("hide");
        $('#err3').html("Email cannot be empty.");
        return false;
      } else {
        $('#err3').addClass("hide");
      }
      if (contactPersonName == '') {
        $('#err4').removeClass("hide");
        $('#err4').html("Contact Person Name cannot be empty.");
        return false;
      } else {
        $('#err4').addClass("hide");
      }
      if (cpNumber == '') {
        $('#err5').removeClass("hide");
        $('#err5').html("Contact Person Number cannot be empty.");
        return false;
      } else {
        $('#err5').addClass("hide");
      }
     
      if (!isValidCPNumber) {
        $('#err5').removeClass("hide");
        $('#err5').html("Contact Person Number must be use Numbers.");
        return false;
      } else {
        $('#err5').addClass("hide");
      }
      if (address == '') {
        $('#err6').removeClass("hide");
        $('#err6').html("Address cannot be empty.");
        return false;
      } else {
        $('#err6').addClass("hide");
      }
    }
    // $('#email').on('input', function() {
    //   var reg = /^.+@[^\.].*\.[a-z]{2,}$/;
    //   var value = $(this).val();
    //   console.log('value',reg.test(value));
    //   if (value !='' && reg.test(value) == false) {
    //     // $('#err3').removeClass("hide");
    //     $('#err3').html("Please enter valid email.");
    //     $(".supplierName-create").addClass("disabled");
    //   } else {
    //     $('#err3').addClass("hide");
    //     $(".supplierName-create").removeClass("disabled");
    //   }
    // });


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
                url: apiUrl + 'create-supplier',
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
                  $("#modal").modal('hide');
                  swal({
                    text: "Supplier Details Created Successfully!",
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


    $('#supplier_name').on('input', function() {

      var supplierName = $(this).val();
      var existId = 0;
      $.ajax({
        url: url + 'check-supplier-name',
        data: {
          'supplierName': supplierName,
          'id': existId
        },
        type: 'POST',
        success: function(response) {

          if (response == 1) {
            $('.text-danger').show();
            $('.error-msg1').removeClass("hide");
            $('.error-msg1').html("Supplier name is already exist");
            $(".supplierName-create").addClass("disabled");
            return false;
          } else {
            $(".supplierName-create").removeClass("disabled");
            $('.error-msg1').addClass("hide");
          }

        },
        error: function(error) {
          console.log(error);
        }
      });
    });

    $('#contact_number').on('input', function() {

var contactNumber = $(this).val();
var existId = 0;
$.ajax({
  url: url + 'check-contact-number',
  data: {
    'contactNumber': contactNumber,
    'id': existId
  },
  type: 'POST',
  success: function(response) {

    if (response == 1) {
      $('.text-danger').show();
      $('.error-msg2').removeClass("hide");
      $('.error-msg2').html("Contact number is already exist");
      $(".supplierName-create").addClass("disabled");
      return false;
    } else {
      $(".supplierName-create").removeClass("disabled");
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