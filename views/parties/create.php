<?php

use yii\widgets\ActiveForm;
use yii\helpers\Html;
use yii\web\View;
use yii\helpers\ArrayHelper;
use app\components\Helper;
use yii\bootstrap\Modal;

?>

<div class="customer-form form-vertical">
  <form id="addContactModalTitle">
    <div class="row">
    <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 20px;">
                    <label>Party Name<span class="required" style="color:red">*</span></label>
                    <i class="flaticon-user-11"></i>
                    <input type="text" id="party_name" name="partyName" class="form-control" placeholder="Enter Party Name">
                    <span> &nbsp;</span>
                    <h5 class="error-msg1 hide text-danger" id="err1" style="font-size: 11px;"> </h5>
                  </div>
                </div>

                <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 20px;">
                    <label>Email </label>
                    <i class="flaticon-user-11"></i>
                    <input type="text" id="email" name="email" class="form-control" placeholder="Enter Email">
                    <span> &nbsp;</span>
                    <h5 class="error-msg2 hide text-danger" id="err2" style="font-size: 11px;"> </h5>
                  </div>
                </div>

                <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 20px;">
                    <label>Phone Number<span class="required" style="color:red">*</span></label>
                    <i class="flaticon-user-11"></i>
                    <input type="text" id="phone_number" name="phoneNumber" class="form-control" placeholder="Enter Phone Number">
                    <span> &nbsp;</span>
                    <h5 class="error-msg3 hide text-danger" id="err3" style="font-size: 11px;"> </h5>
                  </div>
                </div>
    </div>

    <div class="row">
                <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 20px;">
                    <label>GSTIN Number</label>
                    <i class="flaticon-user-11"></i>
                    <input type="text" id="gst_number" name="gstNumber" class="form-control" placeholder="Enter GSTIN Number">
                    <span> &nbsp;</span>
                  </div>
                </div>

                <div class="col-md-5">
                  <div class="contact-remarks" style="padding-top: 20px;">
                    <label>Address </label>
                    <i class="flaticon-mail-26"></i>
                    <textArea id="address" rows="3" name="address" class="form-control" placeholder="Enter Address"></textArea>
                    <span> &nbsp;</span>

                  </div>
                </div>
              </div>

    <div class="modal-footer" style="border-top: 0 none;">
      <input class="btn parties-create" type="submit" id="btn-add" style="background-color: #4361ee;color: #fff;font-weight: 600;border: 1px solid #4361ee;padding: 10px 25px;" value="Submit">
      <button class="btn" data-dismiss="modal" style="margin-top:5px;"> <i class="flaticon-delete-1"></i> Discard</button>
    </div>
  </form>
</div>

<script src="<?php echo $domainUrl . 'web/lib/js/jquery.min.js' ?>" type="text/javascript"></script>

<script>
  var url = "<?php echo $domainUrl . 'parties/'; ?>";
  var apiUrl = "<?php echo $domainUrl . 'datamaster-api/'; ?>";
  $(document).ready(function() {
    $(document).on('shown.bs.modal', '.modal', function() {
      $("#expense_category").val('');
      $("#description").val('');
      $('.text-danger').hide();
    });
    var expenseCategory = $("#expense_category").val();
    var description = $("#description").val();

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
        url: apiUrl + 'get-parties-details',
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
        url: apiUrl + 'get-parties-details',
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
        var keyValue=key+1;
        rows = rows + '<tr>';
        rows = rows + '<td>' + keyValue + '</td>';
        rows = rows + '<td>' + value.partyName + '</td>';
        rows = rows + '<td>' + value.mobileNumber + '</td>';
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
      var partyName = $("#party_name").val();
      var phoneNumber = $("#phone_number").val();
      var gstNumber = $("#gst_number").val();
      var email = $("#email").val();
      var address = $("#address").val();

      var regex = /^[0-9 ]+$/;
      var reg = /^([A-Za-z0-9_\-\.])+\@([A-Za-z0-9_\-\.])+\.([A-Za-z]{2,4})$/;
      var mobileNumberLength = $('#phone_number').val().length;
      var isValidMobileNumber = regex.test(document.getElementById("phone_number").value);
      $('.text-danger').show();
      if (partyName == '') {
        $('#err1').removeClass("hide");
        $('#err1').html("Party name cannot be empty.");
        return false;
      } else {
        $('#err1').addClass("hide");
      }

      if (phoneNumber == '') {
        $('#err3').removeClass("hide");
        $('#err3').html("Phone number cannot be empty.");
        return false;
      } else {
        $('#err3').addClass("hide");
      }

      if (!isValidMobileNumber) {
        $('#err3').removeClass("hide");
        $('#err3').html("Phone number must be use Numbers.");
        return false;
      } else {
        $('#err3').addClass("hide");
      }
      if (mobileNumberLength > 10 || mobileNumberLength < 10) {
        $('#err3').removeClass("hide");
        $('#err3').html("Phone number must be use 10 Numbers.");
        return false;
      } else {
        $('#err3').addClass("hide");
      }

    }

    $('#email').on('input', function() {
      var reg = /^.+@[^\.].*\.[a-z]{2,}$/;
      var value = $(this).val();
      if (reg.test(value) == false) {
        $('.error-msg2').removeClass("hide");
        $('.error-msg2').html("Please enter valid email.");
        $(".parties-create").addClass("disabled");
      } else {
        $('.error-msg2').addClass("hide");
        $(".parties-create").removeClass("disabled");
      }
    });

    $(document).on('keypress', '#phone_number', function(e) {

      if ($(e.target).prop('value').length >= 10) {
        if (e.keyCode != 32) {
          return false
        }
      }
    });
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
                url: apiUrl + 'create-parties',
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
                    text: "Party Details Created Successfully!",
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


    $('#party_name').on('input', function() {

      var partyName = $(this).val();
      var existId = 0;
      $.ajax({
        url: url+'check-parties',
        data: {
          'partyName': partyName,
          'id': existId
        },
        type: 'POST',
        success: function(response) {

          if (response == 1) {
            $('.text-danger').show();
            $('.error-msg1').removeClass("hide");
            $('.error-msg1').html("Party name is already exist");
            $(".parties-create").addClass("disabled");
            return false;
          } else {
            $(".parties-create").removeClass("disabled");
            $('.error-msg1').addClass("hide");
          }

        },
        error: function(error) {
          console.log(error);
        }
      });
    });

    $('#phone_number').on('input', function() {

var phoneNumber = $(this).val();
var existId = 0;
$.ajax({
  url: url+'check-phone-number',
  data: {
    'phoneNumber': phoneNumber,
    'id': existId
  },
  type: 'POST',
  success: function(response) {

    if (response == 1) {
      $('.text-danger').show();
      $('.error-msg3').removeClass("hide");
      $('.error-msg3').html("Phone number is already exist");
      $(".parties-create").addClass("disabled");
      return false;
    } else {
      $(".parties-create").removeClass("disabled");
      $('.error-msg3').addClass("hide");
    }

  },
  error: function(error) {
    console.log(error);
  }
});
});

  });
</script>