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
            <?php if(!empty($paymentContainer)){ ?>
<div id="invoice-details">
    <?php
    foreach ($paymentContainer as $key => $programPaymentData) {    
      
    ?>
    <div class="row copyinvitems details after-add-more">
        <div class="control-group">
        <input type="hidden" data-row="<?php echo $key; ?>" id="paymentMonth-<?php echo $key; ?>" value="<?php echo $programPaymentData['paymentMonth']; ?>" name="Invoice[paymentMonth][]">
        <div class="col-md-4"><input type="text" data-row="<?php echo $key;?>" placeholder="Enter Month Name" id="month-<?php echo $key;?>" value="<?php echo $programPaymentData['paymentMonthName']; ?>" readonly="true" class="form-control month" name="Invoice[month][]" onchange="calc(this.id);"></div>
          <div class="col-md-2"><input type="text" data-row="<?php echo $key;?>" placeholder="0.00" id="feesAmount-<?php echo $key;?>"  class="form-control feesAmount" name="Invoice[feesAmount][]" onchange="calc(this.id);"></div>
          <div class="col-md-2"><input type="text" data-row="<?php echo $key;?>" class="form-control totalAmount" readOnly="true" placeholder="0.00" id="totalAmount-<?php echo $key;?>"  name="Invoice[totalAmount][]" onchange="calc(this.id);"></div>
          <div class="col-md-2"><input type="checkbox" data-row="<?php echo $key; ?>" class="notAttentedStatus" id="notAttentedStatus-<?php echo $key; ?>" name="Invoice[notAttentedStatus][]" style="margin-top:20px" onchange="calc(this.id);"></div>
          <div class="col-md-1"><input type="checkbox" data-row="<?php echo $key; ?>" class="status" id="status-<?php echo $key; ?>" name="Invoice[status][]" style="margin-top:20px" checked="true" onchange="calc(this.id);"></div>
          </div>
    </div>
          <?php }?>
          </div>
  
           <?php }else{ ?>
            <div class="row copyinvitems details after-add-more">
        <div class="control-group">
        <div class="col-md-4"><input type="text" data-row="0" placeholder="Enter Month Name" id="paymentMonth-0" class="form-control" name="Invoice[paymentMonth][]" onchange="calc(this.id);"></div>
          <div class="col-md-2"><input type="text" data-row="0" placeholder="0.00" id="feesAmount-0" class="form-control" name="Invoice[feesAmount][]" onchange="calc(this.id);"></div>
          <div class="col-md-2"><input type="text" data-row="0" class="form-control totalAmount" readOnly="true" placeholder="0.00" id="totalAmount-0" name="Invoice[totalAmount][]" onchange="calc(this.id);"></div>
          <div class="col-md-2"><input type="checkbox" data-row="0" class="notAttentedStatus" id="notAttentedStatus-0" name="Invoice[notAttentedStatus][]" style="margin-top:20px" onchange="calc(this.id);"></div>
          <div class="col-md-1"><input type="checkbox" data-row="0" class="status" id="status-0" name="Invoice[status][]" style="margin-top:20px" checked="true" onchange="calc(this.id);"></div>
        </div>
        </div>
        <?php } ?>

                  