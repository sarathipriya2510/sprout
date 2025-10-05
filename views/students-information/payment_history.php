<?php


use yii\helpers\Html;
use app\models\Transaction;
use app\models\FeesStructure;
use yii\data\ActiveDataProvider;
use yii\helpers\ArrayHelper;
use yii\bootstrap\Modal;

$this->params['breadcrumbs'][] = ['label' => 'Student Fees Details', 'url' => ['index']];
// pr($model);
$this->params['breadcrumbs'][] = ucfirst($studentInfo['first_name']) . ' ' . ucfirst($studentInfo['last_name']);
$currentDate = date('d-m-Y');
?>

<link href="<?php echo $domainUrl . 'web/lib/css/main.css'; ?>" rel="stylesheet" type="text/css" />
<style>
    .feesHead{
        font-size: 23px;
        font-weight:  bold;
        color: #8f8d8d !important;
        text-decoration: underline;
        }
        .table > thead > tr > th {
  text-transform: initial;
  font-weight: 600;
  border-top: none;
  background: rgba(234, 241, 255, 0.74);
  border-right: none;
  border-left: none;
  padding-top: 0;
  padding-bottom: 0;
  padding-left: 0;
  -webkit-transition: all 0.1s ease;
  transition: all 0.1s ease;
  padding: 10px 21px 10px 21px;
  color: #515365;
  font-weight: 600;
  font-size: 14px;
  letter-spacing: 0px;
  white-space: nowrap;
  }
  .status{
    display: inline;
    padding: 0.2em 0.6em 0.3em;
    font-size: 75%;
    font-weight: 700;
    line-height: 1;
    color: #fff;
    text-align: center;
    white-space: nowrap;
    vertical-align: baseline;
    border-radius: 0.25em;
  }
  .btn {
    border-radius: 6px;
  }
</style>

<div class="row">

  <div class="col-md-12 feesHead">
Student Information
  </div>

</div>
<div class="row">
  
    <table class="table" >
       
        <tbody>
            <tr>

                <td ></td>

            </tr>
            
            <tr>
               
            <td rowspan="4"><img width='70%' src='<?php echo $studentPhoto; ?>'></td>
            <td>Admission Date</td>
                <td><?php echo date('d-m-Y', strtotime($studentInfo['admission_date'])); ?></td>
                <td>Admission Number</td>
                <td><?php echo $studentInfo['admission_no']; ?></td>
        <tr>
            <td>Roll Number</td>
                <td ><?php echo $studentInfo['roll_no']; ?></td>
                <td>Student Name</td>
                <td><?php echo ucfirst($studentInfo['first_name']).' '.ucfirst($studentInfo['last_name']); ?></td>
               
            </tr>
            <tr>
            <td> Class & Section</td>
                <td ><?php echo \app\components\Helper::getGradeInfo($studentInfo['class']); ?> - (<?php echo \app\components\Helper::getSectionInfo($studentInfo['section']);?>)</td>

                <td> Father Name </td>
                <td><?php echo ucfirst($studentInfo['father_name']); ?></td>
               
               
            </tr>
            <tr>
            <td>Mother Name</td>
                <td><?php echo ucfirst($studentInfo['mother_name']); ?></td>
            <td>Mobile Number</td>
                <td><?php echo ucfirst($studentInfo['phone_number']); ?></td>
            </tr>
           

        </tbody>
    </table>
</div>
<div class="row">

  <div class="col-md-12 feesHead">
Fees Payment Details
  </div>

</div>
<br>
<div class="row">
      <table class="table table-striped" style="width:100%">
        <thead>
          <tr>
            <th>Fees Type</th>
            <th>Due Date</th>
            <th>Fees Amount</th>
            <th>Payment Date</th>
            <th>Total Paid</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php
          if (!empty($paymentContainer)) {
            foreach ($paymentContainer as $key => $paymentData) { 
                ?>
              <tr>
                <td><?php echo $paymentData['feesGroup'];?></td>
                <?php $payment = FeesStructure::find()->where(['id'=>$paymentData['paidFeesType']])->asArray()->all();
                // pr($payment);
                  $currentdate= date('y-m-d');
                  //pr($currentdate);
                  if($paymentData['dueDate']!=''){
                  $duedate=Yii::$app->formatter->asDate($paymentData['dueDate'],'php:Y-m-d');
                  $date1= new DateTime($currentdate);
                  $date2= new DateTime($duedate);
                  $diffdate=$date1->diff($date2);
                  $res;
                  $day = ($diffdate->format('%a') > 1)?$diffdate->format('%a')." days":$diffdate->format('%a')." day";
// pr($day);
               if ((strtotime($paymentData['dueDate']) < strtotime('now')) and ($payment!='') ){
                //  pr('1');
                   $res= Yii::$app->formatter->asDate($paymentData['dueDate'], 'php:d-m-Y');
                }
               elseif((strtotime($paymentData['dueDate']) < strtotime('now')) ){
                // pr('2');
                   $res= Yii::$app->formatter->asDate($paymentData['dueDate'], 'php:d-m-Y').' '.'<span style="color:#FF0000;font-size:10px;">Overdue on '.$day.'</span>';
                }
                else{
                  // pr('3');
                    $res= Yii::$app->formatter->asDate($paymentData['dueDate'], 'php:d-m-Y');
          
                }
              }else{
                $res = "-";
              }
                ?>
                <td><?php echo $res;?></td>
              
                <td><span style='font-family:Arial; font-weight:bold;'>&#x20b9;</span> <?php echo number_format((float) $paymentData['amount'], 2, '.', ''); ?></td>
                <td><?php echo $paymentData['paymentDate'];?></td>
               
                <td><span style='font-family:Arial; font-weight:bold;'>&#x20b9;</span> <?php echo number_format((float) $paymentData['paidAmount'], 2, '.', ''); ?></td>
               <td>
                <?php if($paymentData['balanceAmount']>=0 && $paymentData['balanceAmount']!=$paymentData['amount']){?>
                    <span class="status" style='background-color:#66aa18 !important; font-weight:bold'>Paid</span></td>
                <?php }else{?>
                    <span class="status" style='background-color:#e91e63 !important; font-weight:bold'>Unpaid</span></td>
                    <?php } ?>
                
              </tr>
          <?php }
          } ?>
        </tbody>

      </table>
    </div>
    