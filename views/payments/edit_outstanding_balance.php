<?php


use yii\widgets\ActiveForm;
use yii\helpers\Html;
use app\models\CompanyInfo;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;

?>
<style>
    .mainborder{
        border-left:1px solid #4361ee !important;
        border-top:1px solid #4361ee !important;
        border-bottom:1px solid #4361ee !important;
    }
    .sideborder{
        border-left:1px solid #4361ee !important;
        border-bottom:1px solid #4361ee !important;
    }
    </style>
<div id="outstanding_balance">
    <?php if(!empty($feesStructureInfo)) {?>
<div class="row">
              <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Outstanding Balance:</label>
                      </div>
                      </div>
    </div>
                      <div class="row">
                          <div class="col-md-1"></div>
                <div class="col-md-1 mainborder" style="font-weight:bold;">S.No</div>
                <div class="col-md-3 mainborder" style="font-weight:bold;">Fees Type</div>
                <div class="col-md-3 mainborder" style="font-weight:bold;">Due Date</div>
                <div class="col-md-3 mainborder" style="border-right:1px solid #4361ee !important;font-weight:bold;">Amount</div>
                <div class="col-md-1"></div>
              </div>
            <?php
            foreach($feesDataContainer as $key =>$feesData){
                ?>
                <div class="row">
                          <div class="col-md-1"></div>
                          <div class="col-md-1 sideborder" style="font-weight:bold;color:#3b3f5c;"><?php  echo $key+1;?></div>
                <div class="col-md-3 sideborder" style="font-weight:bold;color:#3b3f5c"><?php  echo $feesData['feesType'];?></div>
                <div class="col-md-3 sideborder" style="font-weight:bold;color:#3b3f5c"><?php  echo $feesData['dueDate'];?></div>
                <div class="col-md-3 sideborder" style="border-right:1px solid #4361ee !important;font-weight:bold;color:#3b3f5c"><?php  echo $feesData['amount'];?></div>
                <div class="col-md-1"></div>
              </div>
   <?php } ?>

   <div class="row">
   <div class="col-md-1"></div>
   <div class="col-md-1" style="border-bottom:1px solid #4361ee !important;border-left:1px solid #4361ee !important;">&nbsp;</div>
   <div class="col-md-3" style="border-bottom:1px solid #4361ee !important;">&nbsp;</div>
   <div class="col-md-3" style="border-bottom:1px solid #4361ee !important;font-weight:bold;">Total Amount</div>
   <div class="col-md-3 sideborder"  style="border-right:1px solid #4361ee !important;font-weight:bold;color:#3b3f5c"><?php echo $feesData['totalAmount'];?></div>
   <div class="col-md-1"></div>
   </div>
   <?php } ?>
 </div>