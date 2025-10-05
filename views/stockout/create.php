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
  .btn {
    margin-top: 5px;
  }
  .bootstrap-select:not([class*="span"]):not([class*="col-"]):not([class*="form-control"]):not(.input-group-btn) {
    width: 225px;
}
</style>
<div class="customer-form form-vertical">
  <form id="addContactModalTitle">
    <div class="row">
    <div class="row hide" id="error-message" style="
    color: #E04B4A ;font-size:14px;font-weight:bold;
"><div class="col-md-12 warning"></div></div>
    <div class="col-md-3">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Date <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input id="basicFlatpickr1" value="<?php echo $currentDate ?>" name="date" class="form-control flatpickr flatpickr-input active" type="text" placeholder="Select Date..">
          <span> &nbsp;</span>
          <h5 class="error-msg1 hide text-danger" id="err1" style="font-size: 11px;"> </h5>
        </div>
      </div>
      <div class="col-md-3">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Class <span class="required" style="color:red"> *</span></label>
          <i class="flaticon-user-11"></i>
          <select class="selectpicker show-menu-arrow" id="class" name="classId" data-style="form-control" data-live-search="true">
            <option value="">Please select </option>
            <?php
          foreach ($gradeList as $key1 => $gradeName) {
             ?>
              <option value="<?php echo $key1; ?>"><?php echo $gradeName; ?></option>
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
          <select class="selectpicker show-menu-arrow" id="section" name="sectionId" data-style="form-control" data-live-search="true">
            <option value="">Please select </option>
            <?php

            foreach ($sectionList as $key2 => $status) {

            ?>
              <option value="<?php echo $key2; ?>"><?php echo $status; ?></option>
            <?php } ?>
          </select>
          <span> &nbsp;</span>
          <h5 class="error-msg3 hide text-danger" id="err3" style="font-size: 11px;"> </h5>
        </div>
      </div>
      <div class="col-md-3">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Student <span class="required" style="color:red"> *</span></label>
          <i class="flaticon-user-11"></i>
          <select class="selectpicker show-menu-arrow" id="student" name="studentId" data-style="form-control" data-live-search="true">
            <option value="">Please select </option>
            <?php

            foreach ($studentList as $key2 => $status) {

            ?>
              <option value="<?php echo $key2; ?>"><?php echo $status; ?></option>
            <?php } ?>
          </select>
          <span> &nbsp;</span>
          <h5 class="error-msg4 hide text-danger" id="err4" style="font-size: 11px;"> </h5>
        </div>
      </div>
    </div>
    <div class ="row">
    <div class="col-md-5">
      <label>Description</label>
<textarea name="description" class="form-control" id="description" ></textarea>
    </div>
    </div>
    <div>&nbsp</div>  
<div class="col-md-12"><legend class="text-info"><small>Items</small></legend></div>
<div class ="row">
    <div class="col-md-4" style="font-weight:bold">Item</div>
    <div class="col-md-2" style="font-weight:bold">Available Quantity</div>
    <div class="col-md-2" style="font-weight:bold">Requested Quantity</div>
   
</div>
<div id="product">
<div class="row copyinvitems details after-add-more">
    <div class="control-group">
    <div class="col-md-4">
    <select class="selectpicker show-menu-arrow item" id="item-0" name="StockoutItems[item][]" data-style="form-control" data-live-search="true">
    <option value="">Please select </option>
    <?php
foreach ($itemList as $key3 => $value3) {

    ?>
    <option value="<?php echo $key3;?>"><?php echo $value3; ?></option>
<?php } ?>

        
        </select>
    </div>
  <div class="col-md-2"><input type="text" placeholder="0" id="quantity-0" class="form-control qnty" name="StockoutItems[quantity][]" onchange="calc(this.id);" ></div>
  <div class="col-md-2"><input type="text" placeholder="0" id="reqquantity-0" class="form-control reqqnty" name="StockoutItems[reqquantity][]" onchange="calc(this.id);"></div>
   
  </div>
</div>
</div>

    <div class="col-md-12" input-group-btn style="margin-top:21px">
       <div class="row">
        <button class="btn btn-success add-more" type="button"><i class="glyphicon glyphicon-plus"></i> ADD</button>      
       </div> 
    </div>


<div>&nbsp;</div>
    <div class="modal-footer" style="border-top: 0 none;">
      <input class="btn stockout-create" type="submit" id="btn-add" style="background-color: #4361ee;color: #fff;font-weight: 600;border: 1px solid #4361ee;padding: 10px 25px;" value="Submit">
      <button class="btn" data-dismiss="modal" style="margin-top:5px;"> <i class="flaticon-delete-1"></i> Discard</button>
    </div>
  </form>
</div>


<?php 
$js = <<< JS
        
    var counter = 1;
    $(".add-more").click(function () {
         var optionsValuesforitem = $("#item-0 option").map(function() {
         return $(this).val();
              }).get();
        var optionsTextitem = $("#item-0 option").map(function() {return $(this).text();}).get();
        
         var optionsValueTextitem = "";
         $.each(optionsTextitem , function(index, val) { 
             
          optionsValueTextitem=optionsValueTextitem+'<option value="'+optionsValuesforitem[index]+'">'+val+'</option>';
         });
        var newContainer = $(document.createElement('div'));
        newContainer.after().html('<div class="clear">&nbsp</div><div class="control-group col-md-12 padding-0">' +
        '<div class="col-md-4"><select data-row = "'+counter+'" id="item-' + counter +'" class="selectpicker show-menu-arrow item" name="StockoutItems[item][]" data-style="form-control" data-live-search="true">'+optionsValueTextitem+'</select></div>'+
        '<div class="col-md-2"><input type="text" placeholder="0" id="quantity-' + counter + '" class="form-control qnty" name="StockoutItems[quantity][]" onchange="calc(this.id);"></div>'+
        '<div class="col-md-2"><input type="text" placeholder="0" id="reqquantity-' + counter + '" class="form-control reqqnty" name="StockoutItems[reqquantity][]" onchange="calc(this.id);"></div>'+
        '<div class="rmbtn" style="margin-top:5px"><button class="btn  new-item-remove remove" type="button"><i class="glyphicon glyphicon-trash" style="font-size:10px; margin-right:0px;"></i></button></div>'+
        '<div class="clear">&nbsp</div>'+
            '</div>');
        newContainer.appendTo("#product");
        counter++;
    $(".item").selectpicker({
      'noneSelectedText': 'Please select'
    });

    });           
JS;
$this->registerJs($js);

?>

<script src="<?php echo $domainUrl . 'web/lib/js/jquery.min.js' ?>" type="text/javascript"></script>

<script>

 $('body').on('input','.reqqnty',function (){ 
  var requestedQuantity=$(this).val();
  console.log('requestedQuantity',requestedQuantity);
  var getId=$(this).attr('id');
  var idPosition = getId.split('-');
  var availableQuantity=$("#quantity-"+idPosition[1]).val();
console.log('availableQuantity',availableQuantity);

var checkCondition= Number(requestedQuantity) > Number(availableQuantity);
if(Number(requestedQuantity) > Number(availableQuantity) ){

        $('#error-message').removeClass("hide");
        $('#error-message').html("Requested Quantity is Greater than Available Quantity");
        $(".stockout-create").addClass("disabled");
        $(".add-more").addClass("disabled");
        
}else {

  $('#error-message').addClass("hide");
       $(".stockout-create").removeClass("disabled");
       $(".add-more").removeClass("disabled");
      
}
 });

 $('.item').on('change', function () {
  var itemId=$(this).val();
  var getId=$(this).attr('id');

  var idPosition = getId.split('-');
       if(itemId !==''){
        $.ajax({
        dataType: 'json',
        url: apiUrl + 'get-available-quantity',
        data: {
          itemId: itemId
        }
      }).done(function(data) {
        
     if(data=='No Stock Available'){
        $('#error-message').removeClass("hide");
        $('#error-message').html("No Stock Available.");
        $(".stockout-create").addClass("disabled");
     }else{
      $('#error-message').addClass("hide");
       
       $(".stockout-create").removeClass("disabled");

        $("#quantity-"+idPosition[1]).val(data);
     }
       

        });
       }
      



 });

    function calc(id) {
       
       var idPosition = id.split('-');
    var quantity = Number($("#quantity-"+idPosition[1]).val());
    if(quantity==0)
    {
        var price=null;
        $("#price-"+idPosition[1]).val(price);
        var total = $("#quantity-"+idPosition[1]).val()*price;
       var tot = Number(total).toFixed(2); 
       $("#totalamount-"+idPosition[1]).val(tot)
    }
    else{
       var price = Number($("#price-"+idPosition[1]).val()).toFixed(2)
       $("#price-"+idPosition[1]).val(price);
       var total = $("#quantity-"+idPosition[1]).val()*price;
       var tot = Number(total).toFixed(2); 
       $("#totalamount-"+idPosition[1]).val(tot)
    }

       var subTotal = 0;
       $(".totalamount").each(function () {
           subTotal += parseFloat($(this).val());
       });
       var subTotalFormatted = Number(subTotal).toFixed(2); 
       $("#subtotal").val(subTotalFormatted);
       var gstPercentage = 18;
       var subtotal = Number($("#subtotal").val()).toFixed(2)
       $("#subtotal").val(subtotal);
      //  console.log('subtotal',subtotal);
      
       
        var gstAmount = Number(gstPercentage) * Number(subtotal)/100;
    //  console.log('gstAmount',gstAmount);
     var gstformatted = Number(gstAmount).toFixed(2);
    //  console.log('gstformatted',gstformatted);
     $("#gstAmount").val(gstformatted);
    
      

       var finalAmount = parseFloat(subtotal)+parseFloat(gstformatted);
       var grandTotal = isNaN(finalAmount) ? '0.00' : Number(finalAmount).toFixed(2);
      $("#grandtotal").val(grandTotal);  
   }
   
 $('body').on('click','.remove',function (){ 
   $(this).parents('.control-group').parent().remove();
   calc('remove');
   
 });
 </script>
<script>
  var url = "<?php echo $domainUrl . 'stockout/'; ?>";
  var apiUrl = "<?php echo $domainUrl . 'stock-maintanance-api/'; ?>";
  $(document).ready(function() {
    
    $('#basicFlatpickr1').datepicker({
      format: 'dd-mm-yyyy'
    });

    $("#class").selectpicker({
      'noneSelectedText': 'Please select'
    });

    $("#section").selectpicker({
      'noneSelectedText': 'Please select'
    });
  $("#student").selectpicker({
      'noneSelectedText': 'Please select'
    });

    $(".item").selectpicker({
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
      // console.log('else');
      $.ajax({
        dataType: 'json',
        // url: url+'api/getData.php',
        url: apiUrl + 'get-stockout-details',
        data: {
          page: page
        }
      }).done(function(data) {
        // console.log('data', data);
        total_page = Math.ceil(data.total / 10);
        current_page = page;
        manageRow(data.data);
        is_ajax_fire = 1;


      });


    }


    /* Get Page Data*/
    function getPageData() {
      // console.log('if');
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


    /* Create new Item */
    function validateform() {
      $('.text-danger').show();
      var item = document.getElementsByName('StockoutItems[item][]');
       var decription = document.getElementsByName('StockoutItems[description][]');
       var quantity = document.getElementsByName('StockoutItems[quantity][]');
       var price = document.getElementsByName('StockoutItems[reqquantity][]');
       
       $("#basicFlatpickr1").removeClass("error-highlight");
       $("#class").removeClass("error-highlight");
       $("#section").removeClass("error-highlight");
       $("#student").removeClass("error-highlight");
       
       if($('#basicFlatpickr1').val()==='') {
        $('#err1').removeClass("hide");
        $('#err1').html("Date cannot be empty.");
return false;
}else{
  $('#err1').addClass("hide");
}

   if($('#class').val()==='') {
    $('#err2').removeClass("hide");
        $('#err2').html("Please select Class.");
   return false;
   }else{
    $('#err2').addClass("hide");
   }
   
if($('#section').val()==='') {
  $('#err3').removeClass("hide");
        $('#err3').html("Please select Section.");
   return false;
   }else{
    $('#err3').addClass("hide");
   }
   if($('#student').val()==='') {
  $('#err4').removeClass("hide");
        $('#err4').html("Please select Student.");
   return false;
   }else{
    $('#err4').addClass("hide");
   }
    
    
       
          $("#error-message").removeClass("hide");     
                for (k=0; k<item.length; k++) {
                    $(item[k]).removeClass("error-highlight");
                    $(decription[k]).removeClass("error-highlight");
                    $(quantity[k]).removeClass("error-highlight");
                    $(price[k]).removeClass("error-highlight");
                    
                }
                    for (i=0; i<item.length; i++) {
                        if ($("#item-"+[i]).val()=='') {
                            $("#error-message").html("<p>Please select Item</p>");
                            $("#item-"+[i]).addClass("error-highlight");
                            return false;
                        }else if (quantity[i].value == 0)  {
                            $("#error-message").html("<p>Quantity can not be 0 value</p>");
                            $(quantity[i]).addClass("error-highlight");
                            return false;
                        }else if (!quantity[i].value.match(/^[0-9]*([.,][0-9]+)?$/))  {
                            $("#error-message").html("<p>Quantity must be a number</p>");
                            $(quantity[i]).addClass("error-highlight");
                            return false;
                        }
                        else if (price[i].value==0) {
                            $("#error-message").html("<p>Requested Quantity can not be 0 value</p>");
                            $(price[i]).addClass("error-highlight");
                            return false;
                        }
                        else if (!price[i].value.match(/^[0-9]*([.,][0-9]+)?$/)) {
                            $("#error-message").html("<p>Requested Quantity must be a number</p>");
                            $(price[i]).addClass("error-highlight");
                            return false;
                        }

                      }
                      $("#error-message").addClass("hide");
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
                url: apiUrl + 'create-stockout',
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
                    text: "Stockout  Created Successfully!",
                    type: 'success',
                    padding: '2em'
                  }).then(function(result) {
                    if (result.value) {
                      location.reload(true);
                    }
                  })
                },
                complete: function() {},
              });

            }
          })

        }
      });
    });


    $("#class").on("change", function() {
      var className = $(this).val();
      console.log('className', className);
      var section = $("#section").val();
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
        
          $("#student").html('<option value="">Please Select</option>');
          $.each(data.studentsList, function (key, value) {
  $("#student").append(
                `<option value="${key}">${value}</option>`
            );
});
$("#student").selectpicker("refresh");
        },
        error: function(error) {
          console.log(error);
        }
      });
     
    });

    $("#section").on("change", function() {
      var section = $(this).val();
      console.log('section', section);
      var className = $("#class").val();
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
        
          $("#student").html('<option value="">Please Select</option>');
          $.each(data.studentsList, function (key, value) {
  $("#student").append(
                `<option value="${key}">${value}</option>`
            );
});
$("#student").selectpicker("refresh");
        },
        error: function(error) {
          console.log(error);
        }
      });
     
    });



  });
</script>