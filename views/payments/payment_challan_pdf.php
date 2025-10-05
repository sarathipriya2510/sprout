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
<div style="height:140">&nbsp;</div>
<table style='width:100%'>
    <tbody>
    <tr >
                           <td width="20%" style="text-align:left;"><span style='font-family:Arial;'>Name </span></td>
                           <td width="30%" style="text-align:left;">: <?php echo ucfirst($getInvoiceMasterInfo['studentmaster']['first_name']).' '.ucfirst($getInvoiceMasterInfo['studentmaster']['last_name']);?></td>
                           <td width="20%" style="text-align:left;"><span style='font-family:Arial;'>Date </span></td>
                           <td width="30%" style="text-align:left;">: <?php $rDate = explode(" ",$getInvoiceMasterInfo['invoice_date']);  $date = new DateTime($rDate[0]);
                                    echo $date->format('d-m-Y');?></td>
                        </tr>
                        <tr >
                           <td style="text-align:left;"><span style='font-family:Arial;'>Std - Sec </span></td>
                           <td style="text-align:left;">: <?php echo \app\components\Helper::getGradeInfo($getInvoiceMasterInfo['class']).' - '.\app\components\Helper::getSectionInfo($getInvoiceMasterInfo['section']);?></td>
                           <td style="text-align:left;"><span style='font-family:Arial;'>Bill No </span></td>
                           <td style="text-align:left;">: <?php echo $getInvoiceMasterInfo['invoice_number'];?></td>
                        </tr>
                        <tr >
                           <td style="text-align:left;"><span style='font-family:Arial;'>Academic Year </span></td>
                           <td style="text-align:left;">: <?php echo \app\components\Helper::getAcademicYearInfo($studentCourseInfo['academic_year']);?></td>
                           <td style="text-align:left;"><span style='font-family:Arial;'>Admission No </span></td>
                           <td style="text-align:left;">: <?php echo $getInvoiceMasterInfo['studentmaster']['admission_no'];?></td>
                         
                        </tr>
                        <tr >
                           <td style="text-align:left;"><span style='font-family:Arial;'>Phone No </span></td>
                           <td style="text-align:left;">: <?php echo ucfirst($getInvoiceMasterInfo['studentmaster']['father_contact_no']);?></td>
                           <td style="text-align:left;"><span style='font-family:Arial;'>Payment Type </span></td>
                           <td style="text-align:left;">: <?php echo $paymentMode[$getInvoiceMasterInfo['payment_mode']];?></td>
                          
                        </tr>
                        <tr>
                        <td style="text-align:left;"><span style='font-family:Arial;'>Father Name </span></td>
                           <td style="text-align:left;">: <?php echo ucfirst($getInvoiceMasterInfo['studentmaster']['father_name']);?></td>
                           <td style="text-align:left;"><span style='font-family:Arial;'>Mother Name </span></td>
                           <td style="text-align:left;">: <?php echo ucfirst($getInvoiceMasterInfo['studentmaster']['mother_name']);?></td>
                          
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
      foreach($productInfo as $key => $product){ 
        // pr($product);
          ?>
   <tr>
          <td width="5%"> <?php echo $key+1;?></td>
          <?php if($product['feestype']['description']!=''){ ?>
          <td width="75%" style='text-align:left;' > <?php echo \app\components\Helper::getFeesTypeInfo($product['fees_type']). ' ('.ucfirst($product['feestype']['description']).')';?></td>
          <?php }else {?>
            <td width="75%" style='text-align:left;' > <?php echo \app\components\Helper::getFeesTypeInfo($product['fees_type']);?></td>
            <?php } ?>
          <td width="20%" style='text-align:right;'>  <?php echo number_format($product['paid_amount'], 2, '.', ',');?></td>
    
     </tr>
     <?php } ?>
     <tr>
     <td colspan="3">&nbsp;</td>
     </tr>
         <?php     
    $invItemCount=count($productInfo);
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
    
      <?php if($getSibling == '1'){?>
    <tr>
        <td colspan="3" style="font-weight:bold;"> <?php echo "Notes: Sibling discount of ₹ ".$admissionFees." applied on admission fees as per school policy."?></td>

        </tr>   
        <?php } ?>
</tbody>
</table>
</body>
</html>