<?php


use yii\helpers\Html;
use app\models\Transaction;
use app\models\FeesStructure;
use yii\data\ActiveDataProvider;
use yii\helpers\ArrayHelper;
use yii\bootstrap\Modal;

$this->params['breadcrumbs'][] = ['label' => 'Student Fees Details', 'url' => ['index']];
// pr($model);
$this->params['breadcrumbs'][] = ucfirst($getStudentMasterInformation['first_name']) . ' ' . ucfirst($getStudentMasterInformation['last_name']);
$currentDate = date('d-m-Y');
$studentPhoto = Yii::$app->params['domain_url'] . '/uploads/photos/photos/photos/' . $getStudentMasterInformation['student_photo'];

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
.widget{
  background:lightslategray;
}
  .widget.widget-info {
    background-color: #C5D6B3 !important;
  }

  .widget-infos {
    background-color: #D6C5B3;
    font-weight: bold;
    text-align: center;
  }

  .widget-infosd {
    background-color: #e0a86c;
    font-weight: bold;
    text-align: center;
  }

  
  .widget-infosn {
    background-color: #b9ef97;
    font-weight: bold;
    text-align: center;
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
               
            <td rowspan="5"><img width='70%' src='<?php //echo $studentPhoto; ?>'></td>
         
                <td>Admission Number</td>
                <td><?php echo $getStudentMasterInformation['admission_no']; ?></td>
        <tr>
           
                <td>Student Name</td>
                <td><?php echo ucfirst($getStudentMasterInformation['first_name']).' '.ucfirst($getStudentMasterInformation['last_name']); ?></td>
               
            </tr>
            <tr>
            <td> Class & Section</td>
                <td ><?php echo \app\components\Helper::getGradeInfo($getStudentCourseData['class']); ?> - (<?php echo \app\components\Helper::getSectionInfo($getStudentCourseData['section']);?>)</td>

              </tr>
            <tr>
           
            <td>Mobile Number</td>
                <td><?php echo ucfirst($getStudentMasterInformation['father_contact_no']); ?></td>
                
            </tr>
           
          
        </tbody>
    </table>
</div>

<div class="row">

  <div class="widget search-container">




    <div class="col-md-2">
      <div class="widget widget-infos widget-padding-sm" style="color: navy;font-size: 15px;">Total Fees
        <div style="color:darkred">
          <?php echo $getTotalFeesAmount; ?>
        </div>
      </div>
    </div>
    <div class="col-md-2">
      <div class="widget widget-infos widget-padding-sm" style="color: navy;font-size: 15px;">Paid Amount
        <div style="color:darkred">
          <?php echo $paidFees; ?>
        </div>
      </div>
    </div>
    
    <?php if(!empty($notAttendedtotalAmount)){?>
    <div class="col-md-2">
      <div class="widget widget-infosn widget-padding-sm" style="color: navy;font-size: 15px;">NA Fees Category Amount
        <div style="color:darkred">
          <?php echo $notAttendedtotalAmount; ?>
        </div>
      </div>
    </div>
<?php } if(!empty($discount)){?>
    <div class="col-md-2">
      <div class="widget widget-infosd widget-padding-sm" style="color: navy;font-size: 15px;">Discount
        <div style="color:darkred">
          <?php echo $discount; ?>
        </div>
      </div>
    </div>
<?php } ?>
<?php if($checkStudentStatus ==0){?>
    <div class="col-md-3">
      <div class="widget widget-infosd widget-padding-sm" style="color: navy;font-size: 15px;">Admission Fees Discount for Old Students
        <div style="color:darkred">
          <?php echo $admissionFeesDiscount; ?>
        </div>
      </div>
    </div>
<?php } ?>

    <div class="col-md-2">
      <div class="widget widget-infos widget-padding-sm" style="color: navy;font-size: 15px;">Balance Amount
        <div style="color:darkred">
          <?php echo $balanceAmount; ?>
        </div>
      </div>
    </div>

  </div>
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
            <th>Invoice Date</th>
            <th>Paid Amount</th>
            <th>Description</th>
          </tr>
        </thead>
        <tbody>
          <?php
          if (!empty($transactionHistoryData)) {
            foreach ($transactionHistoryData as $key => $paymentData) { 
                ?>
              <tr>
               
               <td><?php echo $paymentData['invoiceDate'];?></td>
               
                <td><span style='font-family:Arial; font-weight:bold;'>&#x20b9;</span> <?php echo number_format((float) $paymentData['paidAmount'], 2, '.', ''); ?></td>
              
                <td><?php echo $paymentData['description'];?></td>
              </tr>
          <?php }
          } ?>
        </tbody>

      </table>
    </div>

    <div class="row">

  <div class="col-md-12 feesHead">
Not Attented Fees Category Details
  </div>

</div>
<br>
<div class="row">
      <table class="table table-striped" style="width:100%">
        <thead>
          <tr>
            <th>Description</th>
            <th>Amount</th>
          </tr>
        </thead>
        <tbody>
          <?php
          if (!empty($notAttentedTermsHistoryInfo)) {
            foreach ($notAttentedTermsHistoryInfo as $key1 => $value1) { 
                ?>
              <tr>
                <td><?php echo \app\components\Helper::getFeesTypeInfo($value1['fees_type']);?></td>
                <td><span style='font-family:Arial; font-weight:bold;'>&#x20b9;</span> <?php echo number_format((float) $value1['total_amount'], 2, '.', ''); ?></td>
              
              </tr>
          <?php }
          } ?>
        </tbody>

      </table>
    </div>
    