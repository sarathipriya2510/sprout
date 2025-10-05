<?php

use yii\widgets\ActiveForm;
use yii\helpers\Html;
use yii\web\View;
use yii\helpers\ArrayHelper;
use app\components\Helper;
use yii\bootstrap\Modal;

?>
<div id="modalUpdate">
  <div class="customer-form form-vertical">
    <form id="addContactModalTitle">
      <input type="hidden" name="id" value="<?php echo $model['id']; ?>" class="edit-id">
      <div class="row">
      <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 20px;">
                    <label>Party Name<span class="required" style="color:red">*</span></label>
                    <i class="flaticon-user-11"></i>
                    <input type="text" id="editparty_name" value="<?php echo $model['party_name'];?>" name="partyName" class="form-control" placeholder="Enter Party Name">
                    <span> &nbsp;</span>
                    <h5 class="error-msg11 hide text-danger" id="err11" style="font-size: 11px;"> </h5>
                  </div>
                </div>

                <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 20px;">
                    <label>Email </label>
                    <i class="flaticon-user-11"></i>
                    <input type="text" id="editemail" value="<?php echo $model['email'];?>" name="email" class="form-control" placeholder="Enter Email">
                    <span> &nbsp;</span>
                    <h5 class="error-msg21 hide text-danger" id="err21" style="font-size: 11px;"> </h5>
                  </div>
                </div>

                <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 20px;">
                    <label>Phone Number<span class="required" style="color:red">*</span></label>
                    <i class="flaticon-user-11"></i>
                    <input type="text" id="editphone_number" value="<?php echo $model['phone_number'];?>" name="phoneNumber" class="form-control" placeholder="Enter Phone Number">
                    <span> &nbsp;</span>
                    <h5 class="error-msg31 hide text-danger" id="err31" style="font-size: 11px;"> </h5>
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 20px;">
                    <label>GSTIN Number</label>
                    <i class="flaticon-user-11"></i>
                    <input type="text" id="editgst_number" value="<?php echo $model['gst_no'];?>" name="gstNumber" class="form-control" placeholder="Enter Phone Number">
                    <span> &nbsp;</span>
                  </div>
                </div>

                <div class="col-md-5">
                  <div class="contact-remarks" style="padding-top: 20px;">
                    <label>Address </label>
                    <i class="flaticon-mail-26"></i>
                    <textArea id="editaddress" rows="3" name="address" class="form-control" placeholder="Enter Address"><?php echo $model['address'];?></textArea>
                    <span> &nbsp;</span>

                  </div>
                </div>
              </div>

      <div class="modal-footer" style="border-top: 0 none;">
        <input class="btn parties-update" type="submit" id="btn-edit" style="background-color: #009688;color: #fff;font-weight: 600;border: 1px solid #009688;padding: 10px 25px;" value="Update">
        <button class="btn" data-dismiss="modal" style="margin-top:5px;"> <i class="flaticon-delete-1"></i> Discard</button>
      </div>
    </form>
  </div>
</div>

<script src="<?php echo $domainUrl . 'web/lib/js/jquery.min.js' ?>" type="text/javascript"></script>

<script>
  var url = "<?php echo $domainUrl . 'parties/'; ?>";
  var apiUrl = "<?php echo $domainUrl . 'datamaster-api/'; ?>";
  $(document).ready(function() {
    $(document).on('shown.bs.modal', '#update', function() {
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
      var partyName = $("#editparty_name").val();
      var phoneNumber = $("#editphone_number").val();
      var email = $("#editemail").val();
      var gstNumber = $("#editgst_number").val();
      var address = $("#editaddress").val();
      var regex = /^[0-9 ]+$/;
      var reg = /^([A-Za-z0-9_\-\.])+\@([A-Za-z0-9_\-\.])+\.([A-Za-z]{2,4})$/;
      var mobileNumberLength = $('#editphone_number').val().length;
      var isValidMobileNumber = regex.test(document.getElementById("editphone_number").value);

      $('.text-danger').show();
      if (partyName == '') {
        $('#err11').removeClass("hide");
        $('#err11').html("Party name cannot be empty.");
        return false;
      } else {
        $('#err11').addClass("hide");
      }

      if (phoneNumber == '') {
        $('#err31').removeClass("hide");
        $('#err31').html("Phone number cannot be empty.");
        return false;
      } else {
        $('#err31').addClass("hide");
      }

      if (!isValidMobileNumber) {
        $('#err31').removeClass("hide");
        $('#err31').html("Phone number must be use Numbers.");
        return false;
      } else {
        $('#err31').addClass("hide");
      }
      if (mobileNumberLength > 10 || mobileNumberLength < 10) {
        $('#err31').removeClass("hide");
        $('#err31').html("Phone number must be use 10 Numbers.");
        return false;
      } else {
        $('#err31').addClass("hide");
      }

    }

    $('#editemail').on('input', function() {
      var reg = /^.+@[^\.].*\.[a-z]{2,}$/;
      var value = $(this).val();
      if (reg.test(value) == false) {
        $('.error-msg21').removeClass("hide");
        $('.error-msg21').html("Please enter valid email.");
        $(".parties-update").addClass("disabled");
      } else {
        $('.error-msg21').addClass("hide");
        $(".parties-update").removeClass("disabled");
      }
    });

    $(document).on('keypress', '#editphone_number', function(e) {

      if ($(e.target).prop('value').length >= 10) {
        if (e.keyCode != 32) {
          return false
        }
      }
    });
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
                url: apiUrl + 'update-parties',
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
                    text: "Parties Details Updated Successfully!",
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


    $('#editparty_name').on('input', function() {

      var partyName = $(this).val();
      var existId = $('.edit-id').val();
      $.ajax({
        url: url + 'check-parties',
        data: {
          'partyName': partyName,
          'id': existId
        },
        type: 'POST',
        success: function(response) {

          if (response == 1) {
            $('.text-danger').show();
            $('.error-msg11').removeClass("hide");
            $('.error-msg11').html("Party name is already exist");
            $(".parties-update").addClass("disabled");
            return false;
          } else {
            $(".parties-update").removeClass("disabled");
            $('.error-msg11').addClass("hide");
          }

        },
        error: function(error) {
          console.log(error);
        }
      });
    });

    $('#editphone_number').on('input', function() {

var phoneNumber = $(this).val();
var existId = $('.edit-id').val();
$.ajax({
  url: url + 'check-phone-number',
  data: {
    'phoneNumber': phoneNumber,
    'id': existId
  },
  type: 'POST',
  success: function(response) {

    if (response == 1) {
      $('.text-danger').show();
      $('.error-msg11').removeClass("hide");
      $('.error-msg11').html("Phone number is already exist");
      $(".parties-update").addClass("disabled");
      return false;
    } else {
      $(".parties-update").removeClass("disabled");
      $('.error-msg11').addClass("hide");
    }

  },
  error: function(error) {
    console.log(error);
  }
});
});

  });
</script>