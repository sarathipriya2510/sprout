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
      <div class="col-md-6">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Name <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input type="text" id="name" name="name" class="form-control" placeholder="Name">
          <span> &nbsp;</span>
          <h5 class="error-msg1 hide text-danger" id="err1" style="font-size: 11px;"> </h5>
        </div>
      </div>
        <div class="col-md-6">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Mobile Number <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input type="text" id="mobileNumber" name="mobileNumber" class="form-control" placeholder="Mobile Number">
          <span> &nbsp;</span>
          <h5 class="error-msg3 hide text-danger" id="err3" style="font-size: 11px;"> </h5>
        </div>
      </div>
     
    </div>
    <div class="row">
    
      <div class="col-md-6">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Role <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <select class="selectpicker show-menu-arrow" id="role_id" name="roleId" data-style="form-control" data-live-search="true">
            <option value="">Please select </option>
            <?php

            foreach ($usersList as $key1 => $roleName) {

            ?>
              <option value="<?php echo $key1; ?>"><?php echo $roleName; ?></option>
            <?php } ?>
          </select>
          <span> &nbsp;</span>
          <h5 class="error-msg6 hide text-danger" id="err6" style="font-size: 11px;"> </h5>
        </div>
      </div>
        <div class="col-md-6">
        <div class="contact-email" style="padding-top: 0px;">
          <label>User Id <span class="required" style="color:red">*</span></label>
          <i class="flaticon-mail-26"></i>
          <input id="userId" name="userId" class="form-control" placeholder="UserId">
          <span> &nbsp;</span>
          <h5 class="error-msg4 hide text-danger" id="err4" style="font-size: 11px;"> </h5>
        </div>
      </div>
    </div>
    <div class="row">
    

      <div class="col-md-6">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Password <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input type="password" id="password" name="password" class="form-control" placeholder="Password">
          <span> &nbsp;</span>
          <h5 class="error-msg5 hide text-danger" id="err5" style="font-size: 11px;"> </h5>
        </div>
      </div>
    </div>

    <div class="modal-footer" style="border-top: 0 none;">
      <input class="btn bloodGroup-create" type="submit" id="btn-add" style="background-color: #4361ee;color: #fff;font-weight: 600;border: 1px solid #4361ee;padding: 10px 25px;" value="Submit">
      <button class="btn" data-dismiss="modal" style="margin-top:5px;"> <i class="flaticon-delete-1"></i> Discard</button>
    </div>
  </form>
</div>

<script src="<?php echo $domainUrl . 'web/lib/js/jquery.min.js' ?>" type="text/javascript"></script>

<script>
   var url = "<?php echo $domainUrl.'users/';?>";
  var apiUrl = "<?php echo $domainUrl.'users-api/';?>";
  $(document).ready(function() {

    $("#role_id").selectpicker({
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
        url: apiUrl+'get-users',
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
        url: apiUrl+'get-users',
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
        rows = rows + '<td>'+value.name+'</td>';
        rows = rows + '<td>'+value.mobileNumber+'</td>';
        rows = rows + '<td>'+value.role+'</td>';
        rows = rows + '<td style="display:none">'+value.userId+'</td>';
        rows = rows + '<td style="display:none">'+value.password+'</td>';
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
      var name = $("#name").val();
    
      var mobileNumber = $("#mobileNumber").val();
      var role = $("#role_id").val();
      var userId = $("#userId").val();
      var password = $("#password").val();
      var reg = /^.+@[^\.].*\.[a-z]{2,}$/;
    var regex = /^[0-9 ]+$/;
    var mobileNumberLength=$('#mobileNumber').val().length;
    var isValidMobileNumber = regex.test(document.getElementById("mobileNumber").value);
  

      $('.text-danger').show();
      if(name==''){
            $('#err1').removeClass("hide");
            $('#err1').html("Name must be filled out.");
            return false;
            }else{
            $('#err1').addClass("hide");
        }
       
    
        if(mobileNumber==''){
            $('#err3').removeClass("hide");
            $('#err3').html("Mobile No must be filled out.");
            return false;
            }else{
            $('#err3').addClass("hide");
        }
        if (!isValidMobileNumber) {
            $('#err3').removeClass("hide");
            $('#err3').html("Mobile No must be use Numbers.");
            return false;
            }else{
            $('#err3').addClass("hide");
    }
    if (mobileNumberLength >10 || mobileNumberLength < 10) {
        $('#err3').removeClass("hide");
            $('#err3').html("Mobile No must be use 10 Numbers.");
            return false;
            }else{
            $('#err3').addClass("hide");
        }
        if(role==''){
            $('#err6').removeClass("hide");
            $('#err6').html("Please select role.");
            return false;
            }else{
            $('#err6').addClass("hide");
        }
        if(userId==''){
            $('#err4').removeClass("hide");
            $('#err4').html("User Id must be filled out.");
            return false;
            }else{
            $('#err4').addClass("hide");
        }
        if(password==''){
            $('#err5').removeClass("hide");
            $('#err5').html("Password must be filled out.");
            return false;
            }else{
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
                url: apiUrl + 'create-users',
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
                    text: "User Details Created Successfully!",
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


    $('#name').on('input',function(){
  
  var username= $(this).val();
  var existId= 0;
  $.ajax({
          url: url+'checkusername',
          
          data: {'username':username,'id':existId},
          type: 'POST',
          success: function (response) {
           
if(response ==1){
  $('.text-danger').show();
$('.error-msg1').removeClass("hide");
$('.error-msg1').html("Username is already exist");
$(".unit-submit").prop("disabled", true);
return false;
}else{
$(".unit-submit").prop("disabled", false);
$('.error-msg1').addClass("hide");
}

                },
          error: function (error) {
              console.log(error);
          }
      });

});
  });
</script>