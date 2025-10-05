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
    <input type="hidden" name="id" value="<?php echo $purchaseMaster['id']; ?>" class="edit-id">
    <div class="row">
      <div class="row hide" id="error-message">
        <div class="col-md-12 warning"></div>
      </div>
      <div class="col-md-3">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Date <span class="required" style="color:red">*</span></label>
          <i class="flaticon-user-11"></i>
          <input id="basicFlatpickr2" value="<?php echo date('d-m-Y', strtotime($purchaseMaster['purchase_date'])); ?>" name="purchase_date" class="form-control flatpickr flatpickr-input active" type="text" placeholder="Select Date..">
          <span> &nbsp;</span>
          <h5 class="error-msg1 hide text-danger" id="err1" style="font-size: 11px;"> </h5>
        </div>
      </div>
      <div class="col-md-3">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Supplier Name <span class="required" style="color:red"> *</span></label>
          <i class="flaticon-user-11"></i>
          <select class="selectpicker show-menu-arrow" id="editsupplier_id" name="supplierId" data-style="form-control" data-live-search="true">
            <option value="">Please select </option>
            <?php
            foreach ($supplierNameList as $key1 => $supplierName) {
              $selectedSupplierName = \app\components\Helper::getSupplierName($purchaseMaster['supplier_id']);
              $selected = '';
              if ($selectedSupplierName == $supplierName) {
                $selected = "selected";
              }
            ?>
              <option data-tokens="<?php echo $key1; ?>" value="<?php echo $key1; ?>" <?= $selected ?>><?php echo $supplierName; ?></option>
            <?php } ?>
          </select>
          <span> &nbsp;</span>
          <h5 class="error-msg2 hide text-danger" id="err2" style="font-size: 11px;"> </h5>
        </div>
      </div>
      <div class="col-md-3">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Purchase Status <span class="required" style="color:red"> *</span></label>
          <i class="flaticon-user-11"></i>
          <select class="selectpicker show-menu-arrow" id="editorder_status" name="orderStatus" data-style="form-control" data-live-search="true">
            <option value="">Please select </option>
            <?php
            foreach ($orderStatus as $key2 => $status) {
              $orderStatusInfo = Yii::$app->params['orderStatus'];
              $selected = '';
              if ($orderStatusInfo[$purchaseMaster['order_status']] == $status) {
                $selected = "selected";
              }
            ?>
              <option data-tokens="<?php echo $key2; ?>" value="<?php echo $key2; ?>" <?= $selected ?>><?php echo $status; ?></option>
            <?php } ?>
          </select>
          <span> &nbsp;</span>
          <h5 class="error-msg3 hide text-danger" id="err3" style="font-size: 11px;"> </h5>
        </div>
      </div>

      <div class="col-md-3">
        <label>Description </label>
        <textarea rows="3" class="form-control" id="description" name="description"><?php echo $purchaseMaster['remarks'];?> </textarea>
      </div>
    </div>
    <div class="row">
                      <div class="col-md-3">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>GST is There ? <span class="required" style="color:red">*</span></label><br>
                    <i class="flaticon-user-11"></i>
                    <input type="radio" onchange="calc(this.id);"  class="editgst_type" id="yes" name="editgst_type" value="1" >Yes &nbsp;&nbsp;&nbsp;
                    <input type="radio"  onchange="calc(this.id);" class="editgst_type" id="no" name="editgst_type" value="2" checked>No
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
      <div class="col-md-2" style="font-weight:bold">Quantity</div>
      <div class="col-md-2" style="font-weight:bold">Price</div>
      <div class="col-md-2" style="font-weight:bold">Total</div>
    </div>
    <div id="product">
      <?php
      $itemID = "edititem";
      foreach ($purchaseMaster->purchaseitems as $key => $purchaseItems) {
      ?>
        <div class="row copyinvitems details after-add-more">
          <div class="control-group">
            <div class="col-md-3">
              <?php
              if ($key != 0) {
                $itemID = "item-" . $key . $purchaseItems->id;
              }
              ?>
              <select class="selectpicker show-menu-arrow edititem" id="<?php echo $itemID; ?>" name="MaterialPurchaseItems[item][]" data-style="form-control" data-live-search="true">
                <option value="">Please select </option>
                <?php foreach ($itemList as $key3 => $value3) {
                  $selected = '';
                  if ($purchaseItems->item_id == $key3) {
                    $selected = "selected";
                  }
                ?>
                  <option value="<?php echo $key3; ?>" <?= $selected ?>><?php echo $value3; ?></option>
                <?php } ?>
              </select>
            </div>
            <div class="col-md-2"><textarea id="editdescription-0<?php echo $purchaseItems->id; ?>" class="form-control required editdescrip" name="MaterialPurchaseItems[description][]"><?php echo $purchaseItems->description; ?></textarea></div>
            <div class="col-md-2"><input type="text" placeholder="0" value="<?php echo $purchaseItems->quantity; ?>" id="editquantity-0<?php echo $purchaseItems->id; ?>" class="form-control editqnty" name="MaterialPurchaseItems[quantity][]" onchange="calc(this.id);"></div>
            <div class="col-md-2"><input type="text" placeholder="0.00" value="<?php echo number_format($purchaseItems->price, 2, '.', ''); ?>" id="editprice-0<?php echo $purchaseItems->id; ?>" class="form-control editprice" name="MaterialPurchaseItems[price][]" onchange="calc(this.id);"></div>
            <div class="col-md-2"><input type="text" class="form-control edittotalamount" readOnly="true" placeholder="0.00" value="<?php echo number_format($purchaseItems->total_amount, 2, '.', ''); ?>" id="edittotalamount-0<?php echo $purchaseItems->id; ?>" name="MaterialPurchaseItems[totalAmount][]" onchange="calc(this.id);">
              <?php if ($key != 0) { ?>
                <button class="btn  new-item-remove remove" type="button"><i class="glyphicon glyphicon-trash" style="font-size:10px; margin-left:197px;"></i></button>
              <?php } ?>
            </div>
            <input type="hidden" value="<?php echo $purchaseItems->id; ?>" name="MaterialPurchaseItems[id][]">
          </div>
        </div>
        <div class="row">&nbsp;</div>
      <?php } ?>
    </div>

    <div class="col-md-12" input-group-btn style="margin-top:21px">
      <div class="row">
        <div class="col-md-2">
          <button class="btn btn-success add-more" type="button"><i class="glyphicon glyphicon-plus"></i> ADD</button>
        </div>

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
            <input type="text" class="form-control editsubtotal" data-row="0" value="<?php echo $purchaseMaster['sub_total']; ?>" readOnly="true" placeholder="0.00" id="editsubtotal" name="subtotal" onchange="calc(this.id);">
          </div>

          <div style="font-weight:bold" class='col-md-3 col-xs-12 padding-0 editdiscountAmountlabeldiv'>
       Discount
      </div>
      <div class='col-md-7 col-xs-12 editdiscountAmountdiv'>
        <input type="number" class="form-control discountAmount" data-row="0" placeholder="0.00" id="editdiscountAmount" name="editdiscountAmount" value ="<?php echo $purchaseMaster['discount']?>" onchange="calc(this.id);">
      </div>

          <div style="font-weight:bold" class='col-md-3 col-xs-12 padding-0 gstAmount'>
            GST (18%)
          </div>
          <div class='col-md-7 col-xs-12 gstAmount'>
            <input type="text" class="form-control editgstAmount" data-row="0" value="<?php if ($purchaseMaster['gst_amount'] != 0) {
                                                                                        echo $purchaseMaster['gst_amount'];
                                                                                      } ?>" placeholder="0.00" id="editgstAmount" name="gstAmount" onchange="calc(this.id);">
          </div>

          <div style="font-weight:bold" class='col-md-3 col-xs-12 padding-0'>
            Grand Total
          </div>
          <div class='col-md-7 col-xs-12'>
            <input type="text" class="form-control editgrandtotal" data-row="0" value="<?php echo $purchaseMaster['grand_total']; ?>" readOnly="true" placeholder="0.00" id="editgrandtotal" name="grandtotal" onchange="calc(this.id);">
          </div>
        </div>
      </div>


    </div>
    <div>&nbsp;</div>
    <div class="modal-footer" style="border-top: 0 none;">
      <input class="btn purchase-update" type="submit" id="btn-edit" style="background-color: #009688;color: #fff;font-weight: 600;border: 1px solid #009688;padding: 10px 25px;" value="Update">
      <button class="btn" data-dismiss="modal" style="margin-top:5px;"> <i class="flaticon-delete-1"></i> Discard</button>
    </div>
  </form>
</div>

<script src="<?php echo $domainUrl . 'web/lib/js/jquery.min.js' ?>" type="text/javascript"></script>
<script>

$(".gstAmount").hide();
$(".gstAmount").hide();
var gst_type = <?=$purchaseMaster->gst_type?>;
if(gst_type==1){
    $("#yes").attr("checked","checked");
    $(".gstAmount").show();

}else{
  $(".gstAmount").hide();
  $("#no").attr("checked","checked");
}
console.log('gsttype==',gst_type);
$(".editgst_type").click(function () {
  var gsttype=$(this).val();
  if(gsttype ==1){
    $(".gstAmount").show();
    $(".gstAmount").show();
    
  }else{
    $(".gstAmount").hide();
    $(".gstAmount").hide();
  }

});

  function calc(id) {
    var gsttype=$("input[type='radio'][name='editgst_type']:checked").val();
   
    var idPosition = id.split('-');
    var quantity = Number($("#editquantity-" + idPosition[1]).val());
    if (quantity == 0) {
      var price = null;
      $("#editprice-" + idPosition[1]).val(price);
      var total = $("#editquantity-" + idPosition[1]).val() * price;
      var tot = Number(total).toFixed(2);
      $("#edittotalamount-" + idPosition[1]).val(tot)
    } else {
      var price = Number($("#editprice-" + idPosition[1]).val()).toFixed(2)
      $("#editprice-" + idPosition[1]).val(price);
      var total = $("#editquantity-" + idPosition[1]).val() * price;
      var tot = Number(total).toFixed(2);
      $("#edittotalamount-" + idPosition[1]).val(tot)
    }

    var subTotal = 0;
    $(".edittotalamount").each(function() {
      subTotal += parseFloat($(this).val());
    });
    var subTotalFormatted = Number(subTotal).toFixed(2);
    $("#editsubtotal").val(subTotalFormatted);

    var subtotal = Number($("#editsubtotal").val()).toFixed(2)
    $("#editsubtotal").val(subtotal);

    // var gstPercentage = 18;
    // var gstAmount = Number(gstPercentage) * Number(subtotal) / 100;

    // var gstformatted = Number(gstAmount).toFixed(2);

    // $("#editgstAmount").val(gstformatted);

    // var finalAmount = parseFloat(subtotal) + parseFloat(gstformatted);
    // var grandTotal = isNaN(finalAmount) ? '0.00' : Number(finalAmount).toFixed(2);
    // $("#editgrandtotal").val(grandTotal);

    var discountAmount = Number($("#editdiscountAmount").val()).toFixed(2);
        if(gsttype ==1){
      var gstPercentage = 18;
      var gstAmount = Number(gstPercentage) * Number(subtotal)/100;
      var gstformatted = Number(gstAmount).toFixed(2);
      $("#editgstAmount").val(gstformatted);
       var finalAmount = parseFloat(subtotal)+parseFloat(gstformatted)-parseFloat(discountAmount);
       var grandTotal = isNaN(finalAmount) ? '0.00' : Number(finalAmount).toFixed(2);
      $("#editgrandtotal").val(grandTotal);
      }else{
      $("#editgstAmount").val(0);
      var finalAmount = parseFloat(subtotal)-parseFloat(discountAmount);
      var grandTotal = isNaN(finalAmount) ? '0.00' : Number(finalAmount).toFixed(2);
      $("#editgrandtotal").val(grandTotal);  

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

    var orderStatus = $("#editorder_status").val();
    var paymentStatus = $("#payment_status").val();
    if (orderStatus == 1) {
      $('#editorder_status').attr("disabled", true);
      $('.purchase-update').prop('disabled', true);
      $('.add-more').prop('disabled', true);
    } else {
      $('#editorder_status').attr("disabled", false);
      $('.purchase-update').prop('disabled', false);
      $('.add-more').prop('disabled', false);
    }
    if (paymentStatus == 1 && orderStatus == 0) {
      $('.editproducttype').attr("readonly", true);
      $('.editdescrip').attr("readonly", true);
      $('.editqnty').attr("readonly", true);
      $('.editprice').attr("readonly", true);
      $('.purchase-update').prop('disabled', false);
      $('.add-more').prop('disabled', true);
    }

    $('#basicFlatpickr2').datepicker({
      format: 'dd-mm-yyyy'
    });
    $("#editsupplier_id").selectpicker({
      'noneSelectedText': 'Please select'
    });

    $("#editorder_status").selectpicker({
      'noneSelectedText': 'Please select'
    });

    $(".editcategory").selectpicker({
      'noneSelectedText': 'Please select'
    });
    $(".edititem").selectpicker({
      'noneSelectedText': 'Please select'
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

      $("#basicFlatpickr2").removeClass("error-highlight");
      $("#editsupplier_id").removeClass("error-highlight");
      $("#editorder_status").removeClass("error-highlight");

      if ($('#basicFlatpickr2').val() === '') {
        $('#err1').removeClass("hide");
        $('#err1').html("Date cannot be empty.");
        return false;
      } else {
        $('#err1').addClass("hide");
      }

      if ($('#editsupplier_id').val() === '') {
        $('#err2').removeClass("hide");
        $('#err2').html("Please select Supplier.");
        return false;
      } else {
        $('#err2').addClass("hide");
      }

      if ($('#editorder_status').val() === '') {
        $('#err3').removeClass("hide");
        $('#err3').html("Please select Purchase status.");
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
        if ($("#edititem-" + [i]).val() == '') {
          $("#error-message").html("<p>Please select Item</p>");
          $("#edititem-" + [i]).addClass("error-highlight");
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
                url: apiUrl + 'update-material-purchase',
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
                    text: "Material Purchase Details Updated Successfully!",
                    type: 'success',
                    padding: '2em'
                  })
                          .then(function(result) {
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
  });
</script>
<script>
  var counter = 1;
  $(".add-more").click(function() {
    var optionsValuesitem = $('#edititem option').map(function() {

      return $(this).val();
    }).get();
    var optionsTextitem = $('#edititem option').map(function() {
      return $(this).text();
    }).get();
    console.log('optionsTextitem', optionsTextitem);
    var optionsValueTextItem = "";
    $.each(optionsTextitem, function(index, val) {

      optionsValueTextItem = optionsValueTextItem + '<option value="' + optionsValuesitem[index] + '">' + val + '</option>';
    });
    console.log('optionsValueTextItem', optionsValueTextItem);

    var newContainer = $(document.createElement('div'));
    newContainer.after().html('<div class="clear">&nbsp</div><div class="control-group col-md-12 padding-0">' +
      '<div class="col-md-3"><select data-row = "' + counter + '" id="edititem-' + counter + '" class="selectpicker show-menu-arrow edititem" name="MaterialPurchaseItems[item][]" data-style="form-control" data-live-search="true">' + optionsValueTextItem + '</select></div>' +
      '<div class="col-md-2"><textarea id="editdescription" class="form-control" name="MaterialPurchaseItems[description][]"></textarea></div>' +
      '<div class="col-md-2"><input type="text" value="0" id="editquantity-' + counter + '" class="form-control" name="MaterialPurchaseItems[quantity][]" onchange="calc(this.id);"></div>' +
      '<div class="col-md-2"><input type="text" value="0.00" id="editprice-' + counter + '" class="form-control" name="MaterialPurchaseItems[price][]" onchange="calc(this.id);"></div>' +
      '<div class="col-md-2"><input type="text" class="form-control edittotalamount" value="0.00" id="edittotalamount-' + counter + '" class="form-control" name="MaterialPurchaseItems[totalAmount][]" readonly="true" onchange="calc(this.id);"></div>' +
      '<div class="rmbtn" style="margin-top:5px"><button class="btn  new-item-remove remove" type="button"><i class="glyphicon glyphicon-trash" style="font-size:10px; margin-right:0px;"></i></button></div>' +
      '<div class="clear">&nbsp</div>' +
      '</div>');
    newContainer.appendTo("#product");
    counter++;
    $(".edititem").selectpicker({
      'noneSelectedText': 'Please select'
    });

  });
</script>