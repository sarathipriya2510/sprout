<?php


use yii\widgets\ActiveForm;
use yii\helpers\Html;
use app\models\CompanyInfo;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;

// pr($feesDataContainer);
?>
<style>
  .mainborder {
    border-left: 1px solid #4361ee !important;
    border-top: 1px solid #4361ee !important;
    border-bottom: 1px solid #4361ee !important;
  }

  .sideborder {
    border-left: 1px solid #4361ee !important;
    border-bottom: 1px solid #4361ee !important;
  }
</style>
<div id="outstanding_balance">
  <?php if (!empty($feesDataContainer)) { ?>
    <div class="row">
      <div class="col-md-4">
        <div class="contact-name" style="padding-top: 0px;">
          <label>Payment Details:</label>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-md-1"></div>
      <div class="col-md-1 mainborder" style="font-weight:bold;">S.No</div>
      <div class="col-md-3 mainborder" style="font-weight:bold;">Fees Type</div>
      <div class="col-md-3 mainborder" style="font-weight:bold;">Payment Mode</div>
      <div class="col-md-3 mainborder" style="border-right:1px solid #4361ee !important;font-weight:bold;">Amount</div>
   
    </div>
    <?php

    foreach ($feesDataContainer as $key => $feesData) {
    ?>
      <div class="row">
        <div class="col-md-1"></div>
        <div class="col-md-1 sideborder" style="font-weight:bold;color:#3b3f5c;"><?php echo $key + 1; ?></div>
        <div class="col-md-3 sideborder" style="font-weight:bold;color:#3b3f5c"><?php echo $feesData['feesType']; ?></div>

        <div class="col-md-3 sideborder" style="font-weight:bold;color:#3b3f5c"><?php echo $feesData['paymentMode']; ?></div>

        <div class="col-md-3 sideborder" style="border-right:1px solid #4361ee !important;font-weight:bold;color:#3b3f5c"><?php echo $feesData['paidAmount']; ?></div>
        <div class="col-md-1"></div>
      </div>
    <?php } ?>

    <div class="row">
      <div class="col-md-1"></div>
    
    </div>
  <?php }else{ ?>
    <div class="col-md-4">
      <!-- <span style="font-size:18px;color:blue">Payment details will be displayed here once a payment is made.</span>  -->
    </div>
<?php }?>
</div>