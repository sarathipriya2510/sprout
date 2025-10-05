<?php

use yii\widgets\ActiveForm;
use yii\helpers\Html;
use yii\web\View;
use yii\helpers\ArrayHelper;
use app\components\Helper;
use yii\bootstrap\Modal;

// pr($model);

?>

<style>
  .btn {
    margin-top: 5px;
  }
</style>

<div id="modalUpdate">
  <div class="customer-form form-vertical">
    <form id="addContactModalTitle">
      <input type="hidden" name="id" value="<?php echo $model['id']; ?>" class="edit-id">
      <div class="row">
        <div class="col-md-6">
          <div class="contact-name" style="padding-top: 20px;">
            <label> Name <span class="required" style="color:red">*</span></label>
            <i class="flaticon-user-11"></i>
            <input type="text" id="editname" value="<?php echo $model['first_name'];?>" name="name" class="form-control" placeholder="Name">
            <span> &nbsp;</span>
            <h5 class="error-msg11 hide text-danger" id="err11" style="font-size: 11px;"> </h5>
          </div>
        </div>
        <div class="col-md-6">
          <div class="contact-name" style="padding-top: 20px;">
            <label>Mobile Number <span class="required" style="color:red">*</span></label>
            <i class="flaticon-user-11"></i>
            <input type="text" id="editmobileNumber" value="<?php echo $model['phone_number'];?>" name="mobileNumber" class="form-control" placeholder="Mobile Number">
            <span> &nbsp;</span>
            <h5 class="error-msg31 hide text-danger" id="err31" style="font-size: 11px;"> </h5>
          </div>
        </div>
      </div>
      <div class="row">
       
        <div class="col-md-6">
          <div class="contact-name" style="padding-top: 20px;">
            <label>Role <span class="required" style="color:red">*</span></label>
            <i class="flaticon-user-11"></i>
            <select class="selectpicker show-menu-arrow" id="editrole_id" name="roleId" data-style="form-control" data-live-search="true">
              <option value="">Please select </option>
              <?php
              // pr1($usersList);
              // pr($model['role']);
foreach ($usersList as $key1 => $role) {
  $selectedRole = $model['role'];
  $selected = '';
  if($selectedRole == $role){
      $selected = "selected";
  }
  // pr1($selectedRole);
  // pr($role);
  ?>
    <option  data-tokens="<?php echo $key1;?>" value="<?php echo $key1;?>"<?= $selected?>><?php echo $role; ?></option>
<?php } ?> 
            </select>
            <span> &nbsp;</span>
            <h5 class="error-msg61 hide text-danger" id="err61" style="font-size: 11px;"> </h5>
          </div>
        </div>
         <div class="col-md-6">
          <div class="contact-email" style="padding-top: 20px;">
            <label>User Id <span class="required" style="color:red">*</span></label>
            <i class="flaticon-mail-26"></i>
            <input id="edituserId" value="<?php echo $model['username'];?>" name="userId" class="form-control" placeholder="UserId">
            <span> &nbsp;</span>
            <h5 class="error-msg41 hide text-danger" id="err41" style="font-size: 11px;"> </h5>
          </div>
        </div>
      </div>
      <div class="row">
       

        <div class="col-md-6">
          <div class="contact-name" style="padding-top: 20px;">
            <label>Password <span class="required" style="color:red">*</span></label>
            <i class="flaticon-user-11"></i>
            <input type="password" id="editpassword" value="<?php echo $model['password_hash'];?>" name="password" class="form-control" placeholder="Password">
            <span> &nbsp;</span>
            <h5 class="error-msg51 hide text-danger" id="err51" style="font-size: 11px;"> </h5>
          </div>
        </div>
      </div>

      <div class="modal-footer" style="border-top: 0 none;">
        <input class="btn bloodGroup-update" type="submit" id="btn-edit" style="background-color: #009688;color: #fff;font-weight: 600;border: 1px solid #009688;padding: 10px 25px;" value="Update">
        <button class="btn" data-dismiss="modal" style="margin-top:5px;"> <i class="flaticon-delete-1"></i> Discard</button>
      </div>
    </form>
  </div>
</div>

<script src="<?php echo $domainUrl . 'web/lib/js/jquery.min.js' ?>" type="text/javascript"></script>

<script>
   var url = "<?php echo $domainUrl.'users/';?>";
  var apiUrl = "<?php echo $domainUrl.'users-api/';?>";
  $(document).ready(function() {
    $("#editrole_id").selectpicker({
      'noneSelectedText': 'Please select'
    });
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
      var name = $("#editname").val();
    
      var mobileNumber = $("#editmobileNumber").val();
      var role = $("#editrole_id").val();
      var userId = $("#edituserId").val();
      var password = $("#editpassword").val();
      var reg = /^.+@[^\.].*\.[a-z]{2,}$/;
    var regex = /^[0-9 ]+$/;
    var mobileNumberLength=$('#editmobileNumber').val().length;
    var isValidMobileNumber = regex.test(document.getElementById("editmobileNumber").value);
   
      $('.text-danger').show();
      if(name==''){
            $('#err11').removeClass("hide");
            $('#err11').html("Name must be filled out.");
            return false;
            }else{
            $('#err11').addClass("hide");
        }
        
        if(mobileNumber==''){
            $('#err31').removeClass("hide");
            $('#err31').html("Mobile No must be filled out.");
            return false;
            }else{
            $('#err31').addClass("hide");
        }
        if (!isValidMobileNumber) {
            $('#err31').removeClass("hide");
            $('#err31').html("Mobile No must be use Numbers.");
            return false;
            }else{
            $('#err31').addClass("hide");
    }
    if (mobileNumberLength >10 || mobileNumberLength < 10) {
        $('#err31').removeClass("hide");
            $('#err31').html("Mobile No must be use 10 Numbers.");
            return false;
            }else{
            $('#err31').addClass("hide");
        }
        if(role==''){
            $('#err61').removeClass("hide");
            $('#err61').html("Please select role.");
            return false;
            }else{
            $('#err61').addClass("hide");
        }
        if(userId==''){
            $('#err41').removeClass("hide");
            $('#err41').html("User Id must be filled out.");
            return false;
            }else{
            $('#err41').addClass("hide");
        }
        if(password==''){
            $('#err51').removeClass("hide");
            $('#err51').html("Password must be filled out.");
            return false;
            }else{
            $('#err51').addClass("hide");
        }
    }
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
                url: apiUrl + 'update-users',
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
                    text: "User Details Updated Successfully!",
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


    $('#editname').on('input',function(){
  var username= $(this).val();
  var existId= $(".edit-id").val();
  $.ajax({
          url: url+'checkusername',
          //data: $('form').serialize(),
          data: {'username':username,'id':existId},
          type: 'POST',
          success: function (response) {
           
if(response ==1){
  $('.text-danger').show();
$('.error-msg6').removeClass("hide");
$('.error-msg6').html("Username is already exist");
$(".unit-update").prop("disabled", true);
return false;
}else{
$(".unit-update").prop("disabled", false);
$('.error-msg6').addClass("hide");
}

                },
          error: function (error) {
              console.log(error);
          }
      });

});

  });
</script>