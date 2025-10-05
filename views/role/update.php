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
            <label>Role <span class="required" style="color:red">*</span></label>
            <i class="flaticon-user-11"></i>
            <input type="text" id="editrole" value="<?php echo $model['name'];?>" name="role" class="form-control" placeholder="Enter Role">
            <span> &nbsp;</span>
            <h5 class="error-msg11 hide text-danger" id="err11" style="font-size: 11px;"> </h5>
          </div>
        </div>
        <div class="col-md-6">
          <div class="contact-email" style="padding-top: 20px;">
            <label>Description </label>
            <i class="flaticon-mail-26"></i>
            <input id="editdescription" value="<?php echo $model['description'];?>" name="description" class="form-control" placeholder="Enter Description">
            <span> &nbsp;</span>
           
          </div>
        </div>
      </div>
     
      <div class="modal-footer" style="border-top: 0 none;">
        <input class="btn role-update" type="submit" id="btn-edit" style="background-color: #009688;color: #fff;font-weight: 600;border: 1px solid #009688;padding: 10px 25px;" value="Update">
        <button class="btn" data-dismiss="modal" style="margin-top:5px;"> <i class="flaticon-delete-1"></i> Discard</button>
      </div>
    </form>
  </div>
</div>

<script src="<?php echo $domainUrl . 'web/lib/js/jquery.min.js' ?>" type="text/javascript"></script>

<script>
   var url = "<?php echo $domainUrl.'role/';?>";
   var domainurl = "<?php echo $domainUrl;?>";
  var apiUrl = "<?php echo $domainUrl.'role-api/';?>";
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
        url: apiUrl+'get-role',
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
        url: apiUrl+'get-role',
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
        rows = rows + '<td>'+value.description+'</td>';
        rows = rows + '<td class="skip-export" style="width:100px; text-align:center;">';
        rows = rows + '<a class="glyphicon glyphicon-user icons" href="'+domainurl+'permission/index?role='+value.name+'"></a>';
        rows = rows + '</td>';
        rows = rows + '</tr>';
      });
      $("tbody").html(rows);
    }


    /* Create new Item */
    function validateform() {
      var role = $("#editrole").val();
      var description = $("#editdescription").val();
   
      $('.text-danger').show();
      if(role==''){
            $('#err11').removeClass("hide");
            $('#err11').html("Role cannot be empty.");
            return false;
            }else{
            $('#err11').addClass("hide");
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
                url: apiUrl + 'update-role',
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
                    text: "User Role Updated Successfully!",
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