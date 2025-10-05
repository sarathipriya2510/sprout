<?php

use yii\helpers\Html;
use app\models\Transaction;
use app\models\StudentCourses;
use app\models\FeesMaster;
use app\models\CourseName;
use yii\helpers\ArrayHelper;
use app\components\Helper;

// pr($_REQUEST['date']);
?>

 <html>  
  <body>
<div style="height:120">&nbsp;</div>
<table style='width:100%'>
    <tbody>
    <tr >
                           <td width="20%" style="text-align:left;"><span style='font-family:Arial;'>Name </span></td>
                           <td width="30%" style="text-align:left;">: <?php echo ucfirst($getInvoiceMasterInfo['specialprogramstudents']['student_name']);?></td>
                           <td width="20%" style="text-align:left;"><span style='font-family:Arial;'>Date </span></td>
                           <td width="30%" style="text-align:left;">: <?php $rDate = explode(" ",$getInvoiceMasterInfo['invoice_date']);  $date = new DateTime($rDate[0]);
                                    echo $date->format('d-m-Y');?></td>
                        </tr>
                        <tr >
                           <td style="text-align:left;"><span style='font-family:Arial;'>Special Program Name </span></td>
                           <td style="text-align:left;">: <?php echo \app\components\Helper::getSpecialProgramName($getInvoiceMasterInfo['specialprogramstudents']['program_id']);?></td>
                           <td style="text-align:left;"><span style='font-family:Arial;'>Bill No </span></td>
                           <td style="text-align:left;">: <?php echo $getInvoiceMasterInfo['invoice_number'];?></td>
                        </tr>
                     
                        <tr >
                           <td style="text-align:left;"><span style='font-family:Arial;'>Phone No </span></td>
                           <td style="text-align:left;">: <?php echo ucfirst($getInvoiceMasterInfo['specialprogramstudents']['contact_no']);?></td>
                           <td style="text-align:left;"><span style='font-family:Arial;'>Payment Type </span></td>
                           <td style="text-align:left;">: <?php echo $paymentMode[$getInvoiceMasterInfo['payment_mode']];?></td>
                          
                        </tr>
                        <tr>
                        <td style="text-align:left;"><span style='font-family:Arial;'>Father Name </span></td>
                           <td style="text-align:left;">: <?php echo ucfirst($getInvoiceMasterInfo['specialprogramstudents']['father_name']);?></td>
                           <td style="text-align:left;"><span style='font-family:Arial;'>Mother Name </span></td>
                           <td style="text-align:left;">: <?php echo ucfirst($getInvoiceMasterInfo['specialprogramstudents']['mother_name']);?></td>
                          
                        </tr>
    </tbody>
  </table>
  <table width='100%'>
    <thead>
     <tr>
        <th width="5%" style="font-weight:bold;">NO</th>
        <th width="75%" style='text-align:center;font-weight:bold;'>PARTICULARS</th>
        <th width="20%" style='text-align:right;font-weight:bold;'>AMOUNT</th>
      </tr> 
      </thead>
      <tbody>
      <?php 
      $qnt=0;
      $totAmount=0;
      foreach($invoiceItemsInfo as $key => $product){ 
          ?>
            <?php if($product['special_program_fees_category']==''){ ?>
   <tr>
          <td width="5%"> <?php echo $key+1;?></td>
          <?php if($specialProgramCategory==1){ ?>
   <td style='text-align:left;'><?php echo \app\components\Helper::getSpecialProgramName($product['specialprogramstudents']['program_id']) . ' - '; ?><?php echo 'Monthly Fees'. ' (' . date('F', strtotime($product['payment_month'])) . ')'; ?></td>
<?php }else{ ?>
  <td style='text-align:left;'><?php echo \app\components\Helper::getSpecialProgramName($product['specialprogramstudents']['program_id']) . ' - '; ?><?php echo 'Package Fees'; ?></td>
  <?php } ?>
          <td width="20%" style='text-align:right;'>  <?php echo number_format($product['paid_amount'], 2, '.', ',');?></td>
    
     </tr>
     <?php }else{?>
     <tr>
       <td width="5%"> <?php echo $key+1;?></td>
     <td width="75%" style='text-align:left;' > <?php echo \app\components\Helper::getSpecialProgramFeesCategory($product['special_program_fees_category']);?></td>
          <td width="20%" style='text-align:right;'>  <?php echo number_format($product['paid_amount'], 2, '.', ',');?></td>
     </tr>
     <?php }
     } ?>
     <tr>
     <td colspan="3">&nbsp;</td>
     </tr>
         <?php     
    $invItemCount=count($invoiceItemsInfo);
    $heightVal = Helper::getInvoiceItemsContainerBottomHeight($invItemCount,'invoice',$getInvoiceMasterInfo['discount'],$getInvoiceMasterInfo['fine_amount']);    
//    pr($heightVal);
   ?>
    <tr><td colspan="3" style="height:<?=$heightVal.'px';?>;background-color: #ffffff;">&nbsp;</td></tr>
     <tr>
                  
                  <td colspan="2" class="border" style="font-weight:bold; text-align:right;">Subtotal</td>
                  <td colspan="1" class="border" style="font-weight:bold;text-align:right;"><span style='font-family:Arial; font-weignt:bold;'>&#x20b9;</span> <?php echo number_format($getInvoiceMasterInfo['sub_total'], 2, '.', ','); ?></td>
              </tr>
              <?php if($getInvoiceMasterInfo['discount']>0){ ?>
<tr>
            <td class="text-right" style="font-weight:bold;"></td>  
            <td class="text-right" style="text-align:right;font-weight:bold;">Discount</td>
            <td class="text-right" style="font-weight:bold;text-align:right;"><span style='font-family:Arial; font-weignt:bold'> : &#x20b9;</span>  <?php echo number_format(($getInvoiceMasterInfo['discount']), 2, '.', ','); ?></td>
        </tr> 
                
<?php } ?>
<?php if($getInvoiceMasterInfo['fine_amount']>0){ ?>
        <tr>
            <td class="text-right" style="font-weight:bold;"></td>  
            <td class="text-right" style="text-align:right;font-weight:bold;">Fine Amount</td>
            <td class="text-right" style="font-weight:bold;text-align:right;"><span style='font-family:Arial; font-weignt:bold'> : &#x20b9;</span>  <?php echo number_format(($getInvoiceMasterInfo['fine_amount']), 2, '.', ','); ?></td>
        </tr> 
        <?php } ?>
        <tr>
            <td class="text-left" style="font-weight:bold;"></td>  
            <td class="text-right" style="text-align:right;font-weight:bold;">Total Amount</td>
            <td class="text-right" style="font-weight:bold;text-align:right;"><span style='font-family:Arial; font-weignt:bold'> : &#x20b9;</span>  <?php echo number_format($getInvoiceMasterInfo['total_amount'], 2, '.', ','); ?></td>
        </tr>    
        <tr>
        <td colspan="3" style="font-weight:bold;">&#x20b9; <?php echo ucwords($words);?></td>

        </tr>   
    <tr>
</tbody>
</table>
</body>
</html>