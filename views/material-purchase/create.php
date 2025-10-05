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
      <div class="row hide" id="error-message">
        <div class="col-md-12 warning"></div>
      </div>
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
          <label>Supplier Name <span class="required" style="color:red"> *</span></label>
          <i class="flaticon-user-11"></i>
          <select class="selectpicker show-menu-arrow" id="supplier_id" name="supplierId" data-style="form-control" data-live-search="true">
            <option value="">Please select </option>
            <?php

            foreach ($supplierNameList as $key1 => $supplierName) {

            ?>
              <option value="<?php echo $key1; ?>"><?php echo $supplierName; ?></option>
            <?php } ?>
          </select>
          <span> &nbsp;</span>
          <h5 class="error-msg2 hide text-danger" id="err2" style="font-size: 11px;"> </h5>
        </div>
      </div>
      <div class="col-md-3">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Order Status <span class="required" style="color:red"> *</span></label>
          <i class="flaticon-user-11"></i>
          <select class="selectpicker show-menu-arrow" id="order_status" name="orderStatus" data-style="form-control" data-live-search="true">
            <option value="">Please select </option>
            <?php

            foreach ($orderStatus as $key2 => $status) {

            ?>
              <option value="<?php echo $key2; ?>"><?php echo $status; ?></option>
            <?php } ?>
          </select>
          <span> &nbsp;</span>
          <h5 class="error-msg3 hide text-danger" id="err3" style="font-size: 11px;"> </h5>
        </div>
      </div>
      <div class="col-md-3">
        <label>Description </label>
        <textarea rows="3" class="form-control" id="description" name="description"> </textarea>
      </div>
    </div>

    <div class="row">
      <div class="col-md-3">
        <div class="contact-name" style="padding-top: 0px;">
          <label>GST is There ? <span class="required" style="color:red">*</span></label><br>
          <i class="flaticon-user-11"></i>
          <input type="radio" onchange="calc(this.id);" class="gst_type" id="yes" name="gst_type" value="1">Yes &nbsp;&nbsp;&nbsp;
          <input type="radio" onchange="calc(this.id);" class="gst_type" id="no" name="gst_type" value="2" checked>No
          <span> &nbsp;</span>
          <h5 class="error-msg5 hide text-danger" id="err5" style="font-size: 11px;"> </h5>
        </div>
      </div>
    </div>

    <div>&nbsp</div>
    <div class="col-md-12">
      <legend class="text-info"><small>Items</small></legend>
    </div>
    <div class="row">
      <div class="col-md-3" style="font-weight:bold">Item</div>
      <div class="col-md-2" style="font-weight:bold">Description</div>
      <div class="col-md-1" style="font-weight:bold">Quantity</div>
      <div class="col-md-1" style="font-weight:bold">Price</div>
      <div class="col-md-2" style="font-weight:bold">Total</div>
    </div>
    <div id="product">
      <div class="row copyinvitems details after-add-more">
        <div class="control-group">
          <div class="col-md-3">
            <select class="selectpicker show-menu-arrow item" id="item-0" name="MaterialPurchaseItems[item][]" data-style="form-control" data-live-search="true">
              <option value="">Please select </option>
              <?php
              foreach ($itemList as $key3 => $value3) {

              ?>
                <option value="<?php echo $key3; ?>"><?php echo $value3; ?></option>
              <?php } ?>


            </select>
          </div>
          <div class="col-md-2"><textarea id="invoice-description" class="form-control required descrip" name="MaterialPurchaseItems[description][]"></textarea></div>
          <div class="col-md-1"><input type="text" placeholder="0" id="quantity-0" class="form-control qnty" name="MaterialPurchaseItems[quantity][]" onchange="calc(this.id);"></div>
          <div class="col-md-1"><input type="text" placeholder="0.00" id="price-0" class="form-control" name="MaterialPurchaseItems[price][]" onchange="calc(this.id);"></div>
          <div class="col-md-2"><input type="text" class="form-control totalamount" readOnly="true" placeholder="0.00" id="totalamount-0" name="MaterialPurchaseItems[totalAmount][]" onchange="calc(this.id);"></div>
        </div>
      </div>
    </div>

    <div class="col-md-12" input-group-btn style="margin-top:21px">
      <div class="row">
        <button class="btn btn-success add-more" type="button"><i class="glyphicon glyphicon-plus"></i> ADD</button>
      </div>
    </div>





    <div>&nbsp;</div>
    <div class="col-md-12">
      <legend class="text-info"><small></small></legend>
    </div>

    <div class="invoice-box">
      <div class="col-md-6"></div>
      <div class="col-md-6">
        <div class='col-md-12  padding-0'>
          <div style="font-weight:bold" class='col-md-3 col-xs-12 padding-0'>
            Subtotal
          </div>
          <div class='col-md-7 col-xs-12'>
            <input type="text" class="form-control subtotal" data-row="0" readOnly="true" placeholder="0.00" id="subtotal" name="subtotal" onchange="calc(this.id);">
          </div>
          <div style="font-weight:bold" class='col-md-3 col-xs-12 padding-0 discountAmountlabeldiv'>
            Discount
          </div>
          <div class='col-md-7 col-xs-12 discountAmountdiv'>
            <input type="number" class="form-control discountAmount" data-row="0" placeholder="0.00" id="discountAmount" name="discountAmount" onchange="calc(this.id);">
          </div>
          <div style="font-weight:bold" class='col-md-3 col-xs-12 padding-0 gstAmount'>
            GST (18%)
          </div>
          <div class='col-md-7 col-xs-12 gstAmount'>
            <input type="text" class="form-control gstAmount" data-row="0" placeholder="0.00" id="gstAmount" name="gstAmount" onchange="calc(this.id);">
          </div>

          <div style="font-weight:bold" class='col-md-3 col-xs-12 padding-0'>
            Grand Total
          </div>
          <div class='col-md-7 col-xs-12'>
            <input type="text" class="form-control grandtotal" data-row="0" readOnly="true" placeholder="0.00" id="grandtotal" name="grandtotal" onchange="calc(this.id);">
          </div>
        </div>
      </div>


    </div>
    <div>&nbsp;</div>
    <div class="modal-footer" style="border-top: 0 none;">
      <input class="btn materialName-create" type="submit" id="btn-add" style="background-color: #4361ee;color: #fff;font-weight: 600;border: 1px solid #4361ee;padding: 10px 25px;" value="Submit">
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
        '<div class="col-md-3"><select data-row = "'+counter+'" id="item-' + counter +'" class="selectpicker show-menu-arrow item" name="MaterialPurchaseItems[item][]" data-style="form-control" data-live-search="true">'+optionsValueTextitem+'</select></div>'+
        '<div class="col-md-2"><textarea id="invoice-description" class="form-control" name="MaterialPurchaseItems[description][]"></textarea></div>'+
        '<div class="col-md-1"><input type="text" placeholder="0" id="quantity-' + counter + '" class="form-control" name="MaterialPurchaseItems[quantity][]" onchange="calc(this.id);"></div>'+
        '<div class="col-md-1"><input type="text" placeholder="0.00" id="price-' + counter + '" class="form-control" name="MaterialPurchaseItems[price][]" onchange="calc(this.id);"></div>'+
        '<div class="col-md-2"><input type="text" class="form-control totalamount" placeholder="0.00" id="totalamount-' + counter + '" class="form-control" name="MaterialPurchaseItems[totalAmount][]" readonly="true" onchange="calc(this.id);"></div>'+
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
  $(".gstAmount").hide();
  $(".gstAmount").hide();

  $(".gst_type").click(function() {
    var gsttype = $(this).val();
    if (gsttype == 1) {
      $(".gstAmount").show();
      $(".gstAmount").show();

    } else {
      $(".gstAmount").hide();
      $(".gstAmount").hide();
    }

  });

  function calc(id) {

    var idPosition = id.split('-');
    var quantity = Number($("#quantity-" + idPosition[1]).val());
    var gsttype = $("input[type='radio'][name='gst_type']:checked").val();

    if (quantity == 0) {
      var price = null;
      $("#price-" + idPosition[1]).val(price);
      var total = $("#quantity-" + idPosition[1]).val() * price;
      var tot = Number(total).toFixed(2);
      $("#totalamount-" + idPosition[1]).val(tot)
    } else {
      var price = Number($("#price-" + idPosition[1]).val()).toFixed(2)
      $("#price-" + idPosition[1]).val(price);
      var total = $("#quantity-" + idPosition[1]).val() * price;
      var tot = Number(total).toFixed(2);
      $("#totalamount-" + idPosition[1]).val(tot)
    }

    var subTotal = 0;
    $(".totalamount").each(function() {
      subTotal += parseFloat($(this).val());
    });
    var subTotalFormatted = Number(subTotal).toFixed(2);
    $("#subtotal").val(subTotalFormatted);
    var gstPercentage = 18;
    var subtotal = Number($("#subtotal").val()).toFixed(2);

    var checkSubtotal = isNaN(subtotal) ? '0.00' : subtotal;
    $("#subtotal").val(checkSubtotal);

    var discountAmount = Number($("#discountAmount").val()).toFixed(2);
    if (gsttype == 1) {
      var gstPercentage = 18;
      var gstAmount = Number(gstPercentage) * Number(checkSubtotal) / 100;
      var gstformatted = Number(gstAmount).toFixed(2);
      var checkgstamount = isNaN(gstformatted) ? '0.00' : gstformatted;
      console.log('gstformatted=', checkgstamount);

      $("#gstAmount").val(checkgstamount);
      var finalAmount = parseFloat(checkSubtotal) + parseFloat(checkgstamount) - parseFloat(discountAmount);
      var grandTotal = isNaN(finalAmount) ? '0.00' : Number(finalAmount).toFixed(2);
      $("#grandtotal").val(grandTotal);
    } else {
      $("#gstAmount").val(0);
      var finalAmount = parseFloat(checkSubtotal) - parseFloat(discountAmount);
      var grandTotal = isNaN(finalAmount) ? '0.00' : Number(finalAmount).toFixed(2);
      $("#grandtotal").val(grandTotal);

    }
  }

  $('body').on('click', '.remove', function() {
    $(this).parents('.control-group').parent().remove();
    calc('remove');

  });
</script>
<script>
  var url = "<?php echo $domainUrl . 'material-purchase/'; ?>";
  var apiUrl = "<?php echo $domainUrl . 'stock-maintanance-api/'; ?>";
  $(document).ready(function() {

    $('#basicFlatpickr1').datepicker({
      format: 'dd-mm-yyyy'
    });

    $("#supplier_id").selectpicker({
      'noneSelectedText': 'Please select'
    });

    $("#order_status").selectpicker({
      'noneSelectedText': 'Please select'
    });

    $(".category").selectpicker({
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
      console.log('else');
      $.ajax({
        dataType: 'json',
        // url: url+'api/getData.php',
        url: apiUrl + 'get-purchase-order-details',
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
        url: apiUrl + 'get-purchase-order-details',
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
        console.log('value.orderStatus', value.orderStatus);
        var keyValue = key + 1;
        rows = rows + '<tr>';
        rows = rows + '<td>' + keyValue + '</td>';
        rows = rows + '<td>' + value.orderDate + '</td>';
        rows = rows + '<td>' + value.orderNumber + '</td>';
        rows = rows + '<td>' + value.supplierName + '</td>';
        rows = rows + '<td><span style=font-family:Arial; font-weight:bold;>&#x20b9;</span> ' + value.totalAmount + '</td>';
        rows = rows + '<td>' + value.orderStatus + '</td>';


        rows = rows + '<td class="skip-export" style="width:100px; text-align:center;"data-id="' + value.id + '">';
        rows = rows + '<a class="glyphicon glyphicon-edit icons updateData" data-toggle="modal" data-target="#update"></a>';
        rows = rows + '<a class="glyphicon glyphicon-list icons view-item" href="<?php echo $domainUrl . "material-purchase/view?id="; ?>' + value.id + '"></a>';
        rows = rows + '<a class="glyphicon glyphicon-trash icons remove-item hide"></a>';
        rows = rows + '</td>';
        rows = rows + '</tr>';
      });



      $("tbody").html(rows);
    }


    /* Create new Item */
    function validateform() {
      $('.text-danger').show();
      var item = document.getElementsByName('MaterialPurchaseItems[item][]');
      var decription = document.getElementsByName('MaterialPurchaseItems[description][]');
      var quantity = document.getElementsByName('MaterialPurchaseItems[quantity][]');
      var price = document.getElementsByName('MaterialPurchaseItems[price][]');
      var purchaseDate = $('#basicFlatpickr1').val();
      var supplierId = $('#supplier_id').val();
      var orderStatus = $('#order_status').val();

      $("#basicFlatpickr1").removeClass("error-highlight");
      $("#supplier_id").removeClass("error-highlight");
      $("#order_status").removeClass("error-highlight");

      if (purchaseDate === '') {
        $('#err1').removeClass("hide");
        $('#err1').html("Date cannot be empty.");
        return false;
      } else {
        $('#err1').addClass("hide");
      }

      if (supplierId === '') {
        $('#err2').removeClass("hide");
        $('#err2').html("Please select supplier name.");
        return false;
      } else {
        $('#err2').addClass("hide");
      }
      if (orderStatus === '') {
        $('#err3').removeClass("hide");
        $('#err3').html("Please select order status.");
        return false;
      } else {
        $('#err3').addClass("hide");
      }





      $("#error-message").removeClass("hide");
      for (k = 0; k < item.length; k++) {
        $(item[k]).removeClass("error-highlight");
        $(decription[k]).removeClass("error-highlight");
        $(quantity[k]).removeClass("error-highlight");
        $(price[k]).removeClass("error-highlight");

      }
      for (i = 0; i < item.length; i++) {
        if ($("#item-" + [i]).val() == '') {
          $("#error-message").html("<p>Please select Item</p>");
          $("#item-" + [i]).addClass("error-highlight");
          return false;
        } else if (decription[i].value == 0) {
          $("#error-message").html("<p>Description cannot be empty</p>");
          $(decription[i]).addClass("error-highlight");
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
          $("#error-message").html("<p>Price can not be 0 value</p>");
          $(price[i]).addClass("error-highlight");
          return false;
        } else if (!price[i].value.match(/^[0-9]*([.,][0-9]+)?$/)) {
          $("#error-message").html("<p>Price must be a number</p>");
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
                url: apiUrl + 'create-material-purchase',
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