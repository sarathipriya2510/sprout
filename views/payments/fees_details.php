<?php


use yii\widgets\ActiveForm;
use yii\helpers\Html;
use app\models\CompanyInfo;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;

// pr($feesDataContainer);
?>
<style>

    </style>
<div id="payment_details">
    <?php if(!empty($feesDataContainer)) {?>
      <div class="col-md-12">
                <legend class="text-info"><small>Items</small></legend>
              </div>
              <div class="row">
                <div class="col-md-4" style="font-weight:bold">Fees Type</div>
                <div class="col-md-2" style="font-weight:bold">Amount</div>
                <div class="col-md-2" style="font-weight:bold">Payment</div>
                <div class="col-md-2" style="font-weight:bold">Not Attented ?</div>
                <div class="col-md-1" style="font-weight:bold">Paid ?</div>
              </div>
            <?php
         
            foreach($feesDataContainer as $key =>$coursePaymentData){
                ?>
                <div class="row">
                <div class="control-group">
                <div class="col-md-4">
                <input type="hidden" data-row ="<?php echo $key; ?>" id="feesCategoryId-<?php echo $key; ?>" value="<?php echo $coursePaymentData['feesCategoryId'];?>" name="Invoice[feesCategory][]">   
                <input type="text" data-row ="<?php echo $key; ?>" readonly="true" class="form-control feesCategory" id="feesCategory-<?php echo $key;?>" value="<?php echo $coursePaymentData['feesCategory'];?>"></div>
                <div class="col-md-2"><input type="text" data-row ="<?php echo $key; ?>" readonly="true" class="form-control amount" name="Invoice[amount][]" id="amount-<?php echo $key;?>" value="<?php echo $coursePaymentData['amount'];?>"><?php if($coursePaymentData['paidAmount']!=0){?><span style="font-size:10px;color:#2cdc06;font-weight:bold;">Paid Amount : <?php echo $coursePaymentData['paidAmount'];?></span><?php }?></div>
                <div class="col-md-2"><input type="text" data-row ="<?php echo $key; ?>" class="form-control payableAmount" name="Invoice[payableAmount][]" id="payableAmount-<?php echo $key;?>" value="<?php echo $coursePaymentData['payableAmount'];?>" onchange="calc2(this.id);" >
                <input type="hidden" data-row ="<?php echo $key; ?>" readonly="true" class="form-control newamount" name="Invoice[newamount][]" id="newamount-<?php echo $key;?>" value="<?php echo $coursePaymentData['payableAmount'];?>"></div>
                <div class="col-md-2"><br><input type="checkbox" data-row ="<?php echo $key; ?>" class="notAttented" id="notAttented-<?php echo $key;?>" value="<?php echo $coursePaymentData['payableAmount'];?>" name="Invoice[notAttentedStatus][]" onchange="calc1(this.id);"></div>
                <div class="col-md-1"><br>
                  <input type="checkbox" data-row ="<?php echo $key; ?>" class="status" id="status-<?php echo $key;?>" value="<?php echo $coursePaymentData['payableAmount'];?>" name="Invoice[status][]" checked="true" onchange="calc(this.id);"></div>
    <button class="btn  new-item-remove remove hide" type="button"><i class="glyphicon glyphicon-trash" style="font-size:15px; margin-left:-21px;"></i></button>
  </div>
            </div>
              </div>
   <?php } ?>

  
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
                    <div style="font-weight:bold" class='col-md-3 col-xs-12 padding-0 discount'>
                     Discount
                    </div>
                    <div class='col-md-7 col-xs-12 discount'>
                      <input type="text" class="form-control discount" data-row="0"  placeholder="0.00" id="discount" name="discount" onchange="calc(this.id);">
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
              <?php } ?>
 </div>