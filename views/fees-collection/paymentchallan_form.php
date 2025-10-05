
<?php
use yii\helpers\Html;
use app\models\Transaction;
use yii\helpers\ArrayHelper;

$transactionMode=Yii::$app->params['paymentMode'];
?>

    <html>  
  <body>
<div class="new_recipt">
<div class="new_recipt_head;align:right"> <?php echo Html::img($companyLogo, ['width' => '80px', 'height' => '70px' ]) ?></div>
&nbsp;
<div>&nbsp;</div>
<table class='main-table' style='width:100%'>
    <tbody>
                        <tr>
                          <td style='width:40%;'>&nbsp;</td>
                            <td class="receipt text-center" style='text-align:center; width:20%;'>RECEIPT</td>
                            <td style='width:40%;'>&nbsp;</td>
                            </tr>
          </tbody>
</table>
<div class="new_recipt_head_body_1"><div class="borderbox-text-1 text-bold" style="font-weight:bold;">NO : </div> <div class="borderbox"><?php echo isset($model['invoice']['invoice_number']) ? $model['invoice']['invoice_number'] : ''; ?></div></div>
<div class="new_recipt_head_body_1"><div class="borderbox-text-2 text-bold text-right" style="font-weight:bold;"> Date: </div><div class="borderbox"><?php $rDate = explode(" ",$model['transaction_date']);  $date = new DateTime($rDate[0]);
                                    echo $date->format('d-m-Y');?></div></div>
</div>
<table class='main-table' style='width:100%'>
          <tbody>
                <tr >
                           <td class="name text-bold " style='font-weight:bold; width:18%;'>
                                
                                Received from:
                               
                           </td>
                            
                             <td class="value"  style='text-align:left; width:85%;' colspan='2'>
                             <?php echo ucfirst($model['admission']['first_name']) . " " . ucfirst($model['admission']['last_name']);?>
                                 <div><hr></div> 
                             </td>
                        </tr>
                        <tr >
                           <td class="name text-bold " style='font-weight:bold; width:18%;'>
                                
                                Parent of:
                               
                           </td>
                            
                             <td class="value"  style='text-align:left; width:85%;' colspan='2'>
                             <?php echo isset($model['admission']['father_name'])?ucfirst($model['admission']['father_name']):$model['admission']['mother_name'];?>
                                 <div><hr></div> 
                             </td>
                        </tr>
          </tbody>
</table>
<table class='main-table' style='width:100%'>
    <tbody>
                        <tr  >
                            <td class="name text-bold " style='font-weight:bold; width:10%;'>
                             Rupees:   
                            </td>
                            <td class="value"  style='text-align:left; width:35%;' colspan='2'>
                                <?php echo 'INR '.number_format($model['total_amount'], 2, '.', ','); ?>
                                <div><hr></div> 
                            </td>
                            <td class="name text-bold " style='font-weight:bold; width:20%;'>
                             Rupees in Words:
                            </td>
                            <td class="value"  style='text-align:left; width:77%;' colspan='2'>
                              <?php echo ucfirst($word)?>
                               <div><hr></div> 
                            </td>
                         
                        </tr>
    </tbody>
</table>
<table class='main-table' style='width:100%'>
    <tbody>
    <tr  >
                        <td class="name text-bold " style='font-weight:bold; width:10%;'>Towards:</td>
                        <td class="name text-bold " style='width:35%;'><?php echo $feesType;?></td>
                            <div><hr></div> </td>
                        <td class="name text-bold " style='font-weight:bold; width:20%;'>Mode of Payment:</td>
                            <td class="value"  style='text-align:left; width:60%;' colspan='3'>   <?php echo $transactionMode[$model['payment_mode']] ?>
                            <div><hr></div> </td>
                            </tr>
                          
    </tbody>
</table>
<?php if($model['payment_mode']==2 || $model['payment_mode']==3){ ?>
<table class='main-table' style='width:100%'>
    <tbody>
<tr>
                            <td class="name text-bold " style='width:10%;'>&nbsp;</td>
                            <td class="name text-bold " style='font-weight:bold; width:15%;'>Bank Name : </td>
                            <td class="value"  style='text-align:left; width:30%;' colspan='3'><?php echo ucfirst($model['bank_name']) ?>
                                <div><hr></div>
                            </td>
                            <td class="name text-bold " style='font-weight:bold;  width:16%;'>Reference No : </td>
                            <td class="value"  style='text-align:left; width:30%;' colspan='3'><?php echo $model['payment_reference_number'] ?>
                                <div><hr></div>
                            </td>
                            
                        </tr>
                        </tbody>
</table>
<?php } ?>
<table class='main-table' style='width:100%'>
    <tbody>
                           <tr>
                               <td class="name text-bold " style='font-weight:bold; width:10%;'>
                              Seal:
                            </td >
                               <td class="value"  style='text-align:left; width:50%;'>&nbsp;
                             </td>
                             <td class="name text-bold " style='font-weight:bold; width:5%;'>
                              For:
                            </td >
                               <td class="value"  style='font-weight:bold; text-align:left; width:50%;'><?php echo $companyInfo['company_name'];?>
                             </td>
                           </tr>
                           <tr>
                             <td>&nbsp;</td>
                          </tr>
                          

     </tbody>
    
</table>


<table width="100%"><tbody>
  <tr>
    <td colspan="3">&nbsp;</td>
  </tr>
                   <tr>
                     <td width="40%"></td>
                    <td class="text-left text-bold"  style='font-weight:bold;width:30%;'>Parent's Sign</td>
                    <td class="text-right text-bold" style='font-weight:bold;width:30%;'>
                      <div class="text-right text-bold" style='font-weight:bold;width:40%;'> Authorized Signature</div><br>
                       <div  class="text-right text-bold"></div>
                    </td>
                   </tr>

            </tbody>
            </table>

</body>
</html>
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    