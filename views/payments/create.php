<?php

use yii\widgets\ActiveForm;
use yii\helpers\Html;
use yii\web\View;
use yii\helpers\ArrayHelper;
use app\components\Helper;
use yii\bootstrap\Modal;

$currentDate = date('d-m-Y');
?>

<style>
  .btn{
    margin-top:5px;
  }
  #error-message{
  color: #e7515a !important;
  }
  </style>
<div class="customer-form form-vertical">
  <form id="addContactModalTitle">
  <div class="row hide" id="error-message">
                <div class="col-md-12 warning"></div>
              </div>
  <div class="row">
    <input type="hidden" name="academicYear" value="<?php echo $academicYearId;?>">
              <div class="col-md-3">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Date <span class="required" style="color:red">*</span></label>
                    <i class="flaticon-user-11"></i>
                    <input id="basicFlatpickr1" value="<?php echo $currentDate ?>" name="paymentDate" class="form-control flatpickr flatpickr-input active" type="text" placeholder="Select Date..">
                    <span> &nbsp;</span>
                    <h5 class="error-msg1 hide text-danger" id="err1" style="font-size: 11px;"> </h5>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Class <span class="required" style="color:red"> *</span></label>
                    <i class="flaticon-user-11"></i>
                    <select  class="selectpicker show-menu-arrow" id="class"   name="class" data-style="form-control" 
            data-live-search="true" >
                      <option value="">Please select </option>
                      <?php

                      foreach ($gradeList as $key1 => $class) {

                      ?>
                        <option value="<?php echo $key1; ?>"><?php echo $class; ?></option>
                      <?php } ?>
                    </select>
                    <span> &nbsp;</span>
                    <h5 class="error-msg2 hide text-danger" id="err2" style="font-size: 11px;"> </h5>
                  </div>
                </div>
              
                <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Section <span class="required" style="color:red"> *</span></label>
                    <i class="flaticon-user-11"></i>
                    <select  class="selectpicker show-menu-arrow" id="section"   name="section" data-style="form-control" 
            data-live-search="true" >
                      <option value="">Please select </option>
                      <?php

                      foreach ($sectionList as $key2 => $section) {

                      ?>
                        <option value="<?php echo $key2; ?>"><?php echo $section; ?></option>
                      <?php } ?>
                    </select>
                    <span> &nbsp;</span>
                    <h5 class="error-msg3 hide text-danger" id="err3" style="font-size: 11px;"> </h5>
                  </div>
                </div>
        </div>
        <div class="row">
        <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Student Name <span class="required" style="color:red"> *</span></label>
                    <i class="flaticon-user-11"></i>
                    <select  class="selectpicker show-menu-arrow" id="student_name"   name="courseId" data-style="form-control" 
            data-live-search="true" >
                      <option value="">Please select </option>
                      <?php

                      foreach ($studentList as $key3 => $studentName) {

                      ?>
                        <option value="<?php echo $key3; ?>"><?php echo $studentName; ?></option>
                      <?php } ?>
                    </select>
                    <span> &nbsp;</span>
                    <h5 class="error-msg4 hide text-danger" id="err4" style="font-size: 11px;"> </h5>
                  </div>
                </div>
        <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Payment Mode<span class="required" style="color:red"> *</span></label>
                    <i class="flaticon-user-11"></i>
                    <select  class="selectpicker show-menu-arrow" id="payment_mode"   name="paymentMode" data-style="form-control" 
            data-live-search="true">
                      <option value="">Please select </option>
                      <?php

                      foreach ($paymentMode as $key2 => $paymentValue) {

                      ?>
                        <option value="<?php echo $key2; ?>"><?php echo $paymentValue; ?></option>
                      <?php } ?>
                    </select>
                    <span> &nbsp;</span>
                    <h5 class="error-msg5 hide text-danger" id="err5" style="font-size: 11px;"> </h5>
                  </div>
                </div>
                <div class="col-md-3 bankAccount">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Bank Account <span class="required" style="color:red">*</span></label>
                    <i class="flaticon-user-11"></i>
                    <select class="selectpicker show-menu-arrow" id="bank_account" name="bankAccount" data-style="form-control" data-live-search="true">
                      <option value="">Please select </option>
                      <?php

                      foreach ($allBankAccountList as $key3 => $bankAccount) {

                      ?>
                        <option value="<?php echo $key3; ?>"><?php echo $bankAccount; ?></option>
                      <?php } ?>
                    </select>
                    <span> &nbsp;</span>
                    <h5 class="error-msg3 hide text-danger" id="err3" style="font-size: 11px;"> </h5>
                  </div>
                </div>   
              </div>
              <br>
              <div id="outstanding_balance">

              </div>
              <div id="product">

</div>
<input type="hidden" id="status" value=" " name="status">    
<input type="hidden" id="notAttentedStatus" value=" " name="notAttentedStatus">    
              <div>&nbsp;</div>
         
    <div class="modal-footer" style="border-top: 0 none;">
    <input type="hidden" name="previewid" id="buttonclickpreid">
      <input class="btn payment-create" type="submit" id="btn-add" style="background-color: #4361ee;color: #fff;font-weight: 600;border: 1px solid #4361ee;padding: 10px 25px;" value="Submit">
      <button class="btn payment-close" data-dismiss="modal" style="margin-top:5px;"> <i class="flaticon-delete-1"></i> Discard</button>
    </div>
  </form>
</div>

<?php
$js = <<< JS
        
    var counter = 1;
    $(".add-more").click(function () {
        var optionsValues = $("#feesType-0 option").map(function() {
         return $(this).val();
              }).get();
        var optionsText = $("#feesType-0 option").map(function() {return $(this).text();}).get();
        
         var optionsValueText = "";
         $.each(optionsText , function(index, val) { 
             
            optionsValueText=optionsValueText+'<option value="'+optionsValues[index]+'">'+val+'</option>';
});

        var newContainer = $(document.createElement('div'));
        newContainer.after().html('<div class="clear">&nbsp</div><div class="control-group col-md-12 padding-0">' +
       '<div class="col-md-4"><select  data-row = "'+counter+'" id="feesType-' + counter +'" class="select from control feesType" name="Invoice[feesType][] " onchange="calc(this.id);">'+optionsValueText+'</select></div>'+
        '<div class="col-md-3"><input type="text" data-row = "'+counter+'"  placeholder="0.00" id="amount-' + counter + '" class="form-control amount" name="Invoice[amount][]" onchange="calc(this.id);"></div>'+
        '<div class="rmbtn" style="margin-top:5px"><button class="btn  new-item-remove remove" type="button"><i class="glyphicon glyphicon-trash" style="font-size:10px; margin-right:0px;"></i></button></div>'+
        '<div class="clear">&nbsp</div>'+
            '</div>');
        newContainer.appendTo("#product");
        $(".feesType").selectpicker({
      'noneSelectedText': 'Please select'
    });
   
    $('#feesType-'+counter).val(null).trigger('change');
        counter++;
    });
                
JS;
$this->registerJs($js);

?>

<script src="<?php echo $domainUrl . 'web/lib/js/jquery.min.js' ?>" type="text/javascript"></script>
<script>
  function calc(id) {
    // alert('cal')
    var idPosition = id.split('-');
    console.log('value', idPosition);
    var studentId = $("#student_name-"+idPosition[1]).val();
    var originalAmount = $("#newamount-"+idPosition[1]).val();
    var subTotal = 0;
    var status = document.getElementById('status-'+idPosition[1]);
console.log('status',status);
if(status==null){
   $(".payableAmount").each(function () {
  subTotal += parseFloat($(this).val());
      });
  }else{
  if(status.checked==true){
    var finalAmount = originalAmount;
   }else{
    var finalAmount = 0;
   }

   $("#payableAmount-"+idPosition[1]).val(finalAmount);
   console.log('finalAmount', $("#payableAmount-"+idPosition[1]).val());
    $(".payableAmount").each(function () {
  subTotal += parseFloat($(this).val());
      });
  }
      var subTotalFormatted = Number(subTotal).toFixed(2); 
    var subTotalAmount = isNaN(subTotalFormatted) ? '0.00' : subTotalFormatted;
var subTotalAmount = isNaN(subTotalFormatted) ? '0.00' : subTotalFormatted;
      $("#subtotal").val(subTotalAmount);
      var discount = Number($("#discount").val()).toFixed(2);
      if(discount==0)
         {
             var discount=null;
    $("#discount").val(discount);
         }else{
          var discount = Number($("#discount").val()).toFixed(2);
          $("#discount").val(discount);
         }
         
         console.log('discount', discount);
             if(discount==null){
         var discountAmount = '0.00';
       }else{
        var discountAmount = $("#discount").val();
       }
         console.log('discountAmount', discountAmount);
        
    var totamntbeforeDiscount = parseFloat(subTotalAmount)-parseFloat(discountAmount);
    console.log('totamntbeforeGst2', totamntbeforeDiscount);
      var finalTotalAmount = Number(totamntbeforeDiscount).toFixed(2);
      var grandTotal = isNaN(finalTotalAmount) ? '0.00' : finalTotalAmount;
      $("#grandtotal").val(grandTotal);

  }

  function calc1(id) {
    // alert('dd');
    var idPosition = id.split('-');
    console.log('value', idPosition);
    var subTotal = 0;
    var studentId = $("#student_name-"+idPosition[1]).val();
    var originalAmount = $("#newamount-"+idPosition[1]).val();
    var notAttentedStatus = document.getElementById('notAttented-'+idPosition[1]);
    if(notAttentedStatus==null){
   $(".payableAmount").each(function () {
  subTotal += parseFloat($(this).val());
      });
      var subTotalFormatted = Number(subTotal).toFixed(2); 
    var subTotalAmount = isNaN(subTotalFormatted) ? '0.00' : subTotalFormatted;
  }else{
  if(notAttentedStatus.checked==true){
    var finalAmount = 0;
   }else{
    var finalAmount = originalAmount;
   }

   $("#payableAmount-"+idPosition[1]).val(finalAmount);
   console.log('finalAmount', $("#payableAmount-"+idPosition[1]).val());
    $(".payableAmount").each(function () {
  subTotal += parseFloat($(this).val());
      });
      var subTotalFormatted = Number(subTotal).toFixed(2); 
      console.log('subTotalFormatted1', subTotalFormatted);
    var subTotalAmount = isNaN(subTotalFormatted) ? '0.00' : subTotalFormatted;
  }
  $("#subtotal").val(subTotalAmount);
  var discount = Number($("#discount").val()).toFixed(2);
      if(discount==0)
         {
             var discount=null;
    $("#discount").val(discount);
         }else{
          var discount = Number($("#discount").val()).toFixed(2);
          $("#discount").val(discount);
         }
         
         console.log('discount', discount);
             if(discount==null){
         var discountAmount = '0.00';
       }else{
        var discountAmount = $("#discount").val();
       }
         console.log('discountAmount', discountAmount);
        
    var totamntbeforeDiscount = parseFloat(subTotalAmount)-parseFloat(discountAmount);
    console.log('totamntbeforeGst2', totamntbeforeDiscount);
      var finalTotalAmount = Number(totamntbeforeDiscount).toFixed(2);
      var grandTotal = isNaN(finalTotalAmount) ? '0.00' : finalTotalAmount;
      $("#grandtotal").val(grandTotal);
  }

  function calc2(id) {
    // alert('cal')
    var idPosition = id.split('-');
    console.log('value', idPosition);
    var studentId = $("#student_name-"+idPosition[1]).val();
    var originalAmount = $("#amount-"+idPosition[1]).val();
    var payableAmount = $("#payableAmount-"+idPosition[1]).val();
    var status = document.getElementById('status-'+idPosition[1]);
    console.log('status',status);
    if(status.checked==true){
    $("#payableAmount-"+idPosition[1]).val(payableAmount);
    }else{
      $("#payableAmount-"+idPosition[1]).val(0);
    }
    var subTotal = 0;
   $(".payableAmount").each(function () {
  subTotal += parseFloat($(this).val());
      });
      var subTotalFormatted = Number(subTotal).toFixed(2); 
    var subTotalAmount = isNaN(subTotalFormatted) ? '0.00' : subTotalFormatted;
var subTotalAmount = isNaN(subTotalFormatted) ? '0.00' : subTotalFormatted;
      $("#subtotal").val(subTotalAmount);
      var discount = Number($("#discount").val()).toFixed(2);
      if(discount==0)
         {
             var discount=null;
    $("#discount").val(discount);
         }else{
          var discount = Number($("#discount").val()).toFixed(2);
          $("#discount").val(discount);
         }
         
         console.log('discount', discount);
             if(discount==null){
         var discountAmount = '0.00';
       }else{
        var discountAmount = $("#discount").val();
       }
         console.log('discountAmount', discountAmount);
        
    var totamntbeforeDiscount = parseFloat(subTotalAmount)-parseFloat(discountAmount);
    console.log('totamntbeforeGst2', totamntbeforeDiscount);
      var finalTotalAmount = Number(totamntbeforeDiscount).toFixed(2);
      var grandTotal = isNaN(finalTotalAmount) ? '0.00' : finalTotalAmount;
      $("#grandtotal").val(grandTotal);

  }

  $('body').on('click', '.remove', function() {
    $(this).parents('.control-group').parent().remove();
    calc('remove');

  });
</script>
<script>
  var url = "<?php echo $domainUrl . 'payments/'; ?>";
  var apiUrl = "<?php echo $domainUrl . 'payments-api/'; ?>";
  $(document).ready(function() {
    $(".bankAccount").hide();
    $('#basicFlatpickr1').datepicker({
      format: 'dd-mm-yyyy'
    });

    $(".feesType").selectpicker({
                'noneSelectedText': 'Please select'
            });

    $("#class").selectpicker({
                'noneSelectedText': 'Please select'
            });
    
            $("#section").selectpicker({
                'noneSelectedText': 'Please select'
            });

            $("#student_name").selectpicker({
                'noneSelectedText': 'Please select'
            });

            $("#payment_mode").selectpicker({
                'noneSelectedText': 'Please select'
            });

            $("#bank_account").selectpicker({
      'noneSelectedText': 'Please select'
    });
    $(document).on('shown.bs.modal', '.modal', function() {
      // $('#printbtn').prop('disabled', true);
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
        url: apiUrl + 'get-fees-type-details',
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
        url: apiUrl + 'get-fees-type-details',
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
        rows = rows + '<td>' + value.feesType + '</td>';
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
      var date = $("#basicFlatpickr").val();
var studentName = $("#student_name").val();
var paymentMode = $("#payment_mode").val();
var className = $("#class").val();
var section = $("#section").val();
     
      $('.text-danger').show();
      if (date == '') {
  $('#err1').removeClass("hide");
  $('#err1').html("Date cannot be empty.");
  return false;
} else {
  $('#err1').addClass("hide");
}
if (className == '') {
  $('#err2').removeClass("hide");
  $('#err2').html("Please select class.");
  return false;
} else {
  $('#err2').addClass("hide");
}

if (section == '') {
  $('#err3').removeClass("hide");
  $('#err3').html("Please select section.");
  return false;
} else {
  $('#err3').addClass("hide");
}

if (studentName == '') {
  $('#err4').removeClass("hide");
  $('#err4').html("Please select student name.");
  return false;
} else {
  $('#err4').addClass("hide");
}
if (paymentMode == '') {
  $('#err5').removeClass("hide");
  $('#err5').html("Please select payment mode.");
  return false;
} else {
  $('#err5').addClass("hide");
}
    }
    $(document).ready(function() {
      $("form#addContactModalTitle").on("submit", function(event) {
        // alert('dd');
        event.preventDefault();
        var validated = validateform();
        if (validated == false) {
          event.preventDefault();
          return false;
        } else {
          var status = [];
          var checkboxes = document.getElementsByClassName('status');
          var i;
          for (i = 0; i < checkboxes.length; i++) {
  if(checkboxes[i].checked==true){
    status[i]= checkboxes[i].value;
  }else{
    status[i]= 0;
  }
}
var notAttentedStatus = [];
var notAttented = document.getElementsByClassName('notAttented');
          var i;
          for (i = 0; i < notAttented.length; i++) {
  if(notAttented[i].checked==true){
    notAttentedStatus[i]= notAttented[i].value;
  }else{
    notAttentedStatus[i]= 0;
  }
}
var statusArray = status;
$('#status').val(statusArray);
var notAttentedStatusArray = notAttentedStatus;
$('#notAttentedStatus').val(notAttentedStatusArray);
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
                url: apiUrl + 'create-payment',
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

                  // getPageData();
                  $("#modal").modal('hide');
                  swal({
                    text: "Payment Created Successfully!",
                    type: 'success',
                    padding: '2em'
                  }).then(function(result) {
            if (result.value) {
              location.reload(true);
            }
          })
            //       console.log('result', data);
            //       var masterId = data.data.id;
            // $("#buttonclickpreid").val(masterId);
            // // $('#btn-add').prop('disabled', true);
            // // $('#printbtn').prop('disabled', false);
            //       $.blockUI({
            //         timeout: 1, //unblock after 2 seconds
            //       });
            //       swal({
            //         text: "Payment Created Successfully!",
            //         type: 'success',
            //         padding: '2em'
            //       })
                },
                complete: function() {},
              });

            }
          })

        }
      });
    });

    $(".payment-close").click(function(e) {
  location.reload(true);
    });

    $('body').on('change','.notAttented',function (){
         var counterVal=$(this).attr('data-row');
    const notAttentedStatus = document.getElementById('notAttented-' + counterVal);
          var notAttentedStatusValue = (notAttentedStatus.checked);
          console.log('notAttentedStatusValue',notAttentedStatusValue);
if(notAttentedStatusValue==true){
  $('#status-' + counterVal).attr('disabled', true);
  document.getElementById('status-' + counterVal).checked = false;
}else{
  $('#status-' + counterVal).attr('disabled', false);
  document.getElementById('status-' + counterVal).checked = true;
}
calc($('#status-' + counterVal).val());
    });

   

    $("#class").on("change", function() {
      var className = $(this).val();
      console.log('className', className);
      var section = $("#section").val();
      console.log('section', section);
      $('#outstanding_balance').empty()
      $.ajax({
        url: apiUrl+'get-student-details',
        data: {
          'className': className,
          'section':section,
        },
        type: 'POST',
        success: function(response) {
          var data = JSON.parse(response);
        
          $("#student_name").html('<option value="">Please Select</option>');
          $.each(data.studentsList, function (key, value) {
  $("#student_name").append(
                `<option value="${key}">${value}</option>`
            );
});
$("#student_name").selectpicker("refresh");
        },
        error: function(error) {
          console.log(error);
        }
      });
      $('.feesType').val(null).trigger('change');
      $('.amount').val('');
    });

    $("#section").on("change", function() {
      var section = $(this).val();
      console.log('section', section);
      var className = $("#class").val();
      console.log('className', className);
      $('#outstanding_balance').empty()
      $.ajax({
        url: apiUrl+'get-student-details',
        data: {
          'className': className,
          'section':section
        },
        type: 'POST',
        success: function(response) {
          var data = JSON.parse(response);
        
          $("#student_name").html('<option value="">Please Select</option>');
          $.each(data.studentsList, function (key, value) {
  $("#student_name").append(
                `<option value="${key}">${value}</option>`
            );
});
$("#student_name").selectpicker("refresh");
        },
        error: function(error) {
          console.log(error);
        }
      });
      $('.feesType').val(null).trigger('change');
      $('.amount').val('');
    });

    $("#student_name").on("change", function() {
      var courseId = $(this).val();
      var classId =   $("#class").val();
      var paymentDate = $("#basicFlatpickr1").val();
      $.ajax({
        url: url+'get-fees-details',
        data: {
          'courseId': courseId,
          'paymentDate': paymentDate
        },
        type: 'POST',
        success: function(data) {
          $('#outstanding_balance').empty().append(data);
          calc(courseId);
        },
        error: function(error) {
          console.log(error);
        }
      });
  
      $.ajax({
        url: url+'get-fees-type',
        data: {
          'courseId': courseId,
          'paymentDate': paymentDate
        },
        type: 'POST',
        success: function(data) {
          $('#product').empty().append(data);
          calc(courseId);
        },
        error: function(error) {
          console.log(error);
        }
      });
      $.ajax({
        url: apiUrl+'get-status',
        data: {
          'courseId': courseId
        },
        type: 'POST',
        success: function(response) {
          var data= JSON.parse(response);
// var feesDetails = data[0];
// if (feesDetails == '') {
//   $('#error-message').removeClass("hide");
//                     $('#error-message').html("This student was paid all payments.");
//   $('.payment-create').prop('disabled', true);
//   // $('#printbtn').prop('disabled', true);
//         return false;
//       } else {
//         $('#error-message').addClass("hide");
//         $('.payment-create').prop('disabled', false);
//       }
        },
        error: function(error) {
          console.log(error);
        }
      });

      $.ajax({
        url: apiUrl+'check-payment-status',
        data: {
          'studentId': courseId,
          'classId':classId
        },
        type: 'POST',
        success: function(response) {
            if(response==0){
            $('#error-message').removeClass("hide");
                    $('#error-message').html("This student was paid all payments.");
  $('.payment-create').prop('disabled', true);
          }else{
            $('#error-message').addClass("hide");
            $('.payment-create').prop('disabled', false);
          }

        },
        error: function(error) {
          console.log(error);
        }
      });

      $('.feesType').val(null).trigger('change');
      $("#create-payment").find("input[name='amount']").val('');
    });
  });
</script>
<script>
  $("#payment_mode").on("change", function(){
            var paymentMode =   $(this).val();
            if(paymentMode==2 || paymentMode==3 || paymentMode==4){
              $(".bankAccount").show();
              $(".first").show();
            }else{
              $(".bankAccount").hide();
$(".first").hide();
            }
          });
</script>