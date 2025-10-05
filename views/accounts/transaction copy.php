<?php

use kartik\grid\GridView;
use yii\helpers\Html;
use yii\web\View;
use yii\helpers\Url;
use yii\bootstrap\Modal;
use app\models\Transaction;
use yii\helpers\ArrayHelper;
use kartik\widgets\ActiveForm;
use kartik\builder\FormGrid;
use kartik\builder\Form;

$this->params['breadcrumbs'][] = 'Transaction Activity';
$currentDate = date('d-m-Y');
$startDate = date('m/d/Y', strtotime($startDate));
$endDate = date('m/d/Y', strtotime($endDate));
?>

<style>
  .revenue {
    background-color: #ab4293;
  }

  thead a {
    color: white !important;

  }

  #modalPaymentinButton {
    height: 50px;
    width: 152px;
    border-radius: 10px;
    background-color: #00B300 !important;
    font-size: 15px;
    font-weight: bold;
    color: white;
    border-color: #00B300 !important;
  }

  #modalPaymentoutButton {
        height: 50px;
        width: 152px;
        border-radius: 10px;
        background-color: #fd002c !important;
        font-size: 15px;
        font-weight: bold;
        color: white;
        border-color: #ff0038 !important;
    }
    #modalCreditButton {
        height: 50px;
        width: 152px;
        border-radius: 10px;
        background-color: #0a0499  !important;
        font-size: 15px;
        font-weight: bold;
        color: white;
        border-color: #0a0499  !important;
    }

  #detailviewButton {
    height: 30px;
    width: 100px;
    border-radius: 10px;
    background-color: #ff208b !important;
    font-size: 13px;
    font-weight: bold;
    color: white;
    border-color: #ff208b !important;
  }

  .widget.widget-bank {
    background: linear-gradient(135deg, #7b4397, #dc2430);
    border-radius: 10px;
    color: white;
  }

  .widget.widget-cash {
    background: linear-gradient(135deg, #2980b9, #6dd5fa);
    border-radius: 10px;
    color: white;
  }

  .widget.widget-pettycash {
    background: #148cabf2;
    border-radius: 10px;
    color: white;
  }

  .iconpick {
    color: red;
  }

  .date {
    text-align: right;
    font-family: cambria;
    font-size: 14px !important;
  }

  .datepick {
    height: 42px;
    padding: 6px;
    width: 100% !important;
    border-radius: 4px;
    border: 2px solid #D5D5D5;
    text-indent: 40px;
    color: red;
  }

  .ranges {
    display: none;
  }

  #color {
    color: green;
    font-size: 20px !important;
  }

  .type {
    color: rgb(241, 6, 6) !important;
    width: 100% !important;
    height: 40px !important;
    border-width: 1px !important;
    border-style: solid !important;
    border-color: rgb(213, 213, 213) !important;
    border-image: initial !important;
    font-weight: bold;
    font-size: 13px;
  }

  .branch {
    color: rgb(241, 6, 6) !important;
    width: 100% !important;
    height: 40px !important;
    border-width: 1px !important;
    border-style: solid !important;
    border-color: rgb(213, 213, 213) !important;
    border-image: initial !important;
    font-weight: bold;
    font-size: 13px;
  }

  .btn-danger {
    margin-top: 30px;
  }

  .btn {
    font-weight: bold !important;
    padding: 4px 20px !important;
    line-height: 25px !important;
    margin-top: 7px;
  }

  .search-container {
    background: #d8d5cd;
    border-radius: 10px;
    color: red;
    margin-top: 10px;

  }

  .period {
    margin-top: 2px;
    font-size: 12px;
    color: red;
    font-weight: 600;
  }

  .downloadstyle {
    font-size: 12px;
    font-weight: bold;
  }

  .searchbutton {
    margin-top: 30px;
  }

  .widget-title1 {
    font-size: 15px;
    font-weight: bold;
    text-align: center;
  }

 
  
  .widget-infos {
        background-color: #042d4d;
        font-weight: bold;
        text-align: center;
    }

    .dashboard {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    /* 3 cards per row */
    gap: 20px;
    padding: 20px;
    width: 90%;
    max-width: 1200px;
  }

  .card {
    background: linear-gradient(135deg, #75004d, #ff0080);
    color: white;
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    padding: 20px;
    height: 88px;
    position: relative;
    overflow: hidden;
    width: 203px;
  }

  .card h3 {
    margin: 0;
    font-size: 14px;
    opacity: 0.8;
    color: #fff !important;
  }

  .card h1 {
    margin: 10px 0;
    font-size: 24px;
    color: #fff !important;
  }
  

</style>
<link href="<?php echo $domainUrl . 'web/lib/css/main.css'; ?>" rel="stylesheet" type="text/css" />
<div class="row">
  <div class="col-md-6 text-left add-label" style="font-size: 25px;font-weight:600">

    <i class="fa fa-database" aria-hidden="true"></i> Transaction Activity
  </div>

</div>

<link href=" <?php echo $homeUrl . 'web/lib/css/daterangepicker.css' ?>" rel="stylesheet" type="text/css">



<?php 

$creditSum = 0;
$debitSum = 0;
if(!empty($getData)){
  // pr($getData);
foreach ($getData as $transaction) {
 
    if ($transaction['CreditAmount'] >0) {
        $creditSum +=$transaction['CreditAmount'];
    }
     if ( $transaction['DebitAmount'] >0 ) {
     
        $debitSum +=$transaction['DebitAmount'];
    }
}
}
 ?>
<div class="row d-flex justify-content-between flex-wrap">
  <?php 
  foreach ($bankAccountInfo as $key1 => $bankAccount) {
    $bankBalance = \app\components\Helper::getCurrentBankBalance($bankAccount['id']);
    if ($bankBalance != 0 && $bankAccount['delete_status']==0) { ?>
    
    <div class="dashboard">
    <div class="card">
        <h3><?php echo ' (' . ucfirst($bankAccount['account_holder_name']) . '-' . ucfirst($bankAccount['bank_name']) . ')' ?></h3>
        <h1><?php echo $bankBalance; ?></h1>

        <div class="icon">&#128178;</div>
      </div>
    </div>
    <!-- <div class="col-md-3 d-flex">
      <div class="widget widget-bank widget-item-icon w-100">
        <div class="widget-item-left">
          <span class="fa fa-id-card"></span>
        </div>
        <div class="widget-data">
          <div class="widget-int num-count">&nbsp;</div>
          <div class="widget-title"><?php echo 'Bank Balance'; ?></div>
          <div class="widget-title1"><?php echo ' (' . ucfirst($bankAccount['account_holder_name']) . '-' . ucfirst($bankAccount['bank_name']) . ')' ?></div>
          <div class="widget-subtitle">₹<?php echo number_format((float)$bankBalance, 2, '.', '') ?: '0'; ?></div>
        </div>
      </div>
    </div> -->
  <?php } 
  } ?>
<div class="col-md-1"></div>
  <div class="col-md-3 d-flex">
    <div class="widget widget-cash widget-item-icon w-100">
      <div class="widget-item-left">
        <span class="fa fa-id-card"></span>
      </div>
      <div class="widget-data">
        <div class="widget-int num-count">&nbsp;</div>
        <div class="widget-title">Cash Balance</div>
        <div class="widget-subtitle">₹<?php echo number_format((float)$cashBalance, 2, '.', '') ?: '0'; ?></div>
      </div>
    </div>
  </div>

  <?php if ($needPettycashTransaction == 1) { ?>
  <div class="col-md-3 d-flex">
    <div class="widget widget-pettycash widget-item-icon w-100">
      <div class="widget-item-left">
        <span class="fa fa-id-card"></span>
      </div>
      <div class="widget-data">
        <div class="widget-int num-count">&nbsp;</div>
        <div class="widget-title">Pettycash Balance</div>
        <div class="widget-subtitle">₹<?php echo number_format((float)$pettycashBalance, 2, '.', '') ?: '0'; ?></div>
      </div>
    </div>
  </div>
  <?php } ?>
</div>


<div class="row">
  <div class="col-md-6 text-left add-label">

  </div>
  <div class="col-md-1">
    <button type="button" class="btn btn-success" id="modalPaymentinButton" data-toggle="modal" data-target="#create-paymentin">
      Payment In
    </button>
  </div>
  <div class="col-md-1"></div>
  <div class="col-md-1">
    <button type="button" class="btn btn-success" id="modalPaymentoutButton" data-toggle="modal" data-target="#create-paymentout">
      Payment Out
    </button>
  </div>
  <div class="col-md-1"></div>
  <div class="col-md-1">
    <button type="button" class="btn btn-success" id="modalCreditButton" data-toggle="modal" data-target="#create-credit">
      Credit
    </button>
  </div>
</div>

<div class="row">

  <div class="widget search-container">

    <div class="col-md-3">
      <?php
      echo FormGrid::widget([
        'formName' => 'transaction',
        'rows' => [
          [
            'attributes' => [

              'type' => [
                'type' => Form::INPUT_DROPDOWN_LIST,
                'items' => \Yii::$app->params['type'],
                'options' => ['prompt' => 'All', 'class' => ' from-control type'],
                'value' => $typeId,
                'label' => 'Type',
                'labelOptions' => ['class' => 'form control-label', 'style' => 'color:red;font-size:12px;'],
              ],

            ],

          ],

        ]
      ]);
      ?>
    </div>

    <div class="col-md-3">
      <div class="period">Transaction Period
        <i class="glyphicon glyphicon-calendar fa fa-calendar iconpick" style="top: 37px;right: 97px;"></i>&nbsp;
        <input type="text" class="datepick" name="daterange" data-url="<?php echo Url::toRoute("transaction"); ?>" value="<?php echo $startDate . " - " . $endDate; ?>" style="margin-top:7px" />

      </div>
    </div>
    <div class="col-md-1">
      <?= Html::submitButton('Search', ['class' => 'btn btn-danger btnformat searchbutton', 'id' => 'searchdate']) ?>

    </div>
<div class="col-md-2" style="padding-top: 10px;">
                <div class="widget widget-infos widget-padding-sm"> Total Credit<br>
                 
                ₹<?php echo   number_format((float)$creditSum, 2, '.', ''); ?>
                   
                </div>
      </div>
      <div class="col-md-2"  style="padding-top: 10px;" >
                <div class="widget widget-infos widget-padding-sm"> Total Debit<br>
                 
                ₹<?php echo   number_format((float)$debitSum, 2, '.', ''); ?>
                   
                </div>
      </div>

  </div>
</div>
<div class="row">
  <div class="col-md-10"></div>
  <div class="col-md-2 text-right" style="padding-bottom:10px;">
    <a class="downloadstyle" href="<?php echo 'export?typeId=' . $typeId . '&sDate=' . $startDate . '&eDate=' . $endDate; ?>"><i id="color" class="fa fa-file-excel-o"></i> Download

    </a>
  </div>
</div>
<div class="row layout-top-spacing" id="cancel-row">

  <div class="col-xl-12 col-lg-12 col-sm-12  layout-spacing">
    <div class="widget-content widget-content-area br-6">
      <table id="zero-config" class="table table-striped" style="width:100%">
        <thead>
          <tr>
            <th width="1%"></th>
            <th>Transaction Type</th>
            <?php if ($typeId == 1 || $typeId == '') { ?>
              <th>Credit</th>
            <?php } ?>
            <?php if ($typeId == 2 || $typeId == '') { ?>
              <th>Debit</th>
            <?php } ?>
            <th class="no-content">History</th>
          </tr>
        </thead>
        <tbody>
          <?php
          if (!empty($getData)) {
            foreach ($getData as $key => $transactionData) {
          ?>
              <tr>
                <td></td>
                <td><?php echo $transactionData['TransactionType'] ?></td>
                <?php if ($typeId == 1 || $typeId == '') { ?>
                  <td><?php $res = 0;
                      if ($transactionData['CreditAmount'] != '') {
                        $totalAmount = number_format((float)$transactionData['CreditAmount'], 2, '.', '');
                        $res =  $totalAmount ? $totalAmount : '-';
                      } else {
                        $res = '-';
                      }
                      echo $res; ?>
                  </td>
                <?php } ?>
                <?php if ($typeId == 2 || $typeId == '') { ?>
                  <td><?php $res = 0;
                      if ($transactionData['DebitAmount'] != '') {
                        $totalAmount = number_format((float)$transactionData['DebitAmount'], 2, '.', '');
                        $res =  $totalAmount ? $totalAmount : '-';
                      } else {
                        $res = '-';
                      }
                      echo $res ?>
                  </td>
                <?php } ?>
                <td data-id="<?php echo $transactionData['TransactionId']; ?>" class="skip-export" style="width:100px; text-align:center;">
                  <a class="glyphicon glyphicon-repeat icons view-item" href="<?php echo $domainUrl . 'accounts/get-transaction-history?transactionId=' . $transactionData['TransactionId'] . '&typeId=' . $typeId . '&partyId=' . '' . '&employeeId=' . '' . '&paymentId=' . '' . '&startDate=' . $transactionData['StartDate'] . '&endDate=' . $transactionData['EndDate'] ?>"></a>
                </td>
              </tr>
          <?php }
          } ?>
        </tbody>

      </table>
    </div>
  </div>

</div>


<div class="modal fade" style="top:20px" id="create-paymentin" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
        <h4>[New] Payment In</h4>
      </div>
      <div class="modal-body">
        <i class="flaticon-cancel-12 close" data-dismiss="modal"></i>
        <div class="add-contact-box">
          <div class="add-contact-content">
            <form id="paymentInContactModalTitle">
              <input type="hidden" name="id" class="edit-id">
              <div class="row">
              <input type="hidden" name="academicYear" value="<?php echo $academicYearId;?>">
                <div class="col-md-3">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Date <span class="required" style="color:red">*</span></label>
                    <i class="flaticon-user-11"></i>
                    <input id="basicFlatpickr2" value="<?php echo $currentDate ?>" name="paymentDate" class="form-control flatpickr flatpickr-input active" type="text" placeholder="Select Date..">
                    <span> &nbsp;</span>
                    <h5 class="error-msg1 hide text-danger" id="err1" style="font-size: 11px;"> </h5>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Transaction Type <span class="required" style="color:red">*</span></label>
                    <i class="flaticon-user-11"></i>
                    <select class="selectpicker show-menu-arrow" id="transaction_type" name="transactionType" data-style="form-control" data-live-search="true">
                      <option value="">Please select </option>
                      <?php

                      foreach ($transactionType as $key1 => $value1) {

                      ?>
                        <option value="<?php echo $key1; ?>"><?php echo $value1; ?></option>
                      <?php } ?>
                    </select>
                    <span> &nbsp;</span>
                    <h5 class="error-msg2 hide text-danger" id="err2" style="font-size: 11px;"> </h5>
                  </div>
                </div>

                <div class="col-md-4 partyIn">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Party Name <span class="required partylabel" style="color:red">*</span></label>
                    <i class="flaticon-user-11"></i>
                    <select class="selectpicker show-menu-arrow" id="party_name" name="partyName" data-style="form-control" data-live-search="true">
                      <option value="">Please select </option>
                      <?php

                      foreach ($partiesList as $key2 => $partyName) {

                      ?>
                        <option value="<?php echo $key2; ?>"><?php echo $partyName; ?></option>
                      <?php } ?>
                    </select>
                    <span> &nbsp;</span>
                    <h5 class="error-msg3 hide text-danger" id="err3" style="font-size: 11px;"> </h5>
                  </div>
                </div>
               

                <div class="col-md-4 employeeIn">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Employee Name <span class="required employeelabel" style="color:red">*</span></label>
                    <i class="flaticon-user-11"></i>
                    <select class="selectpicker show-menu-arrow" id="employee_in" name="employeeName" data-style="form-control" data-live-search="true">
                      <option value="">Please select </option>
                      <?php

                      foreach ($employeesList as $key4 => $employeeName) {

                      ?>
                        <option value="<?php echo $key4; ?>"><?php echo $employeeName; ?></option>
                      <?php } ?>
                    </select>
                    <span> &nbsp;</span>
                    <h5 class="error-msge3e hide text-danger" id="erre3e" style="font-size: 11px;"> </h5>
                  </div>
                </div>
                <div class="row advancein"></div>
                <div class="col-md-4 advanceIn">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Advance Amount</label>
                    <i class="flaticon-user-11"></i>
                    <input type="text" id="payable_amount" name="payableAmount" class="form-control" readonly="true" placeholder="0.00">
                    <span> &nbsp;</span>
                  </div>
                </div>
                <div class="row paymentModeIn"></div>
                <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Payment Mode <span class="required" style="color:red">*</span></label>
                    <i class="flaticon-user-11"></i>
                    <select class="selectpicker show-menu-arrow" id="payment_mode_in" name="paymentMode" data-style="form-control" data-live-search="true">
                      <option value="">Please select </option>
                      <?php

                      foreach ($paymentModeList as $key3 => $paymentMode) {

                      ?>
                        <option value="<?php echo $key3; ?>"><?php echo $paymentMode; ?></option>
                      <?php } ?>
                    </select>
                    <span> &nbsp;</span>
                    <h5 class="error-msg4 hide text-danger" id="err4" style="font-size: 11px;"> </h5>
                  </div>
                </div>
                <div class="col-md-4 bankAccount">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Bank Account <span class="required" style="color:red">*</span></label>
                    <i class="flaticon-user-11"></i>
                    <select class="selectpicker show-menu-arrow" id="bank_account_in" name="bankAccount" data-style="form-control" data-live-search="true">
                      <option value="">Please select </option>
                      <?php

                      foreach ($allBankAccountList as $key4 => $bankAccount) {

                      ?>
                        <option value="<?php echo $key4; ?>"><?php echo $bankAccount; ?></option>
                      <?php } ?>
                    </select>
                    <span> &nbsp;</span>
                    <h5 class="error-msg6 hide text-danger" id="err6" style="font-size: 11px;"> </h5>
                  </div>
                </div>
                <div class="row totalAmountIn"></div>
                <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Total Amount <span class="required" style="color:red">*</span></label>
                    <i class="flaticon-user-11"></i>
                    <input type="text" id="total_amount_in" name="totalAmount" class="form-control" placeholder="0.00">
                    <span> &nbsp;</span>
                    <h5 class="error-msg5 hide text-danger" id="err5" style="font-size: 11px;"> </h5>
                  </div>
                </div>
                <div class="col-md-4 loanNumber">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Loan Number </label>
                    <i class="flaticon-user-11"></i>
                    <input type="text" id="loan_number" name="loanNumber" class="form-control" placeholder="Enter Loan Number">
                    <span> &nbsp;</span>
                    <h5 class="error-msge3l hide text-danger" id="erre3l3" style="font-size: 11px;"> </h5>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Payment Reference Number</label>
                    <i class="flaticon-user-11"></i>
                    <input type="text" id="payment_reference_number_in" name="referenceNumber" class="form-control" placeholder="Enter Reference Number">
                    <span> &nbsp;</span>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Bank Name </label>
                    <i class="flaticon-user-11"></i>
                    <input type="text" id="bank_name_in" name="bankName" class="form-control" placeholder="Enter Bank Name">
                    <span> &nbsp;</span>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="contact-remarks" style="padding-top: 0px;">
                    <label>Description </label>
                    <i class="flaticon-mail-26"></i>
                    <textArea id="description_in" name="description" class="form-control" placeholder="Enter Description"></textArea>
                    <span> &nbsp;</span>

                  </div>
                </div>
              </div>
          </div>
        </div>
      </div>
      <div class="modal-footer" style="border-top: 0 none;">
        <input class="btn paymentin-create" type="submit" id="btn-add" style="background-color: #4361ee;color: #fff;font-weight: 600;border: 1px solid #4361ee;padding: 10px 25px;" value="Submit">
        <button class="btn" data-dismiss="modal" style="margin-top:5px;"> <i class="flaticon-delete-1"></i> Discard</button>
        </form>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" style="top:20px" id="create-paymentout" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
        <h4>[New] Payment Out</h4>
      </div>
      <div class="modal-body">
        <i class="flaticon-cancel-12 close" data-dismiss="modal"></i>
        <div class="add-contact-box">
          <div class="add-contact-content">
            <form id="addContactModalTitle">
              <input type="hidden" name="id" class="edit-id">
              <input type="hidden" name="academicYear" value="<?php echo $academicYearId;?>">
              
        <input type="hidden" id="cashBalance">
              <div class="row">
                <input type="hidden" id="bankBalance">
                <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Date <span class="required" style="color:red">*</span></label>
                    <i class="flaticon-user-11"></i>
                    <input id="basicFlatpickr1" value="<?php echo $currentDate ?>" name="paymentDate" class="form-control flatpickr flatpickr-input active" type="text" placeholder="Select Date..">
                    <span> &nbsp;</span>
                    <h5 class="error-msg11 hide text-danger" id="err11" style="font-size: 11px;"> </h5>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Transaction Type <span class="required" style="color:red">*</span></label>
                    <i class="flaticon-user-11"></i>
                    <select class="selectpicker show-menu-arrow" id="transaction_type_out" name="transactionType" data-style="form-control" data-live-search="true">
                      <option value="">Please select </option>
                      <?php

                      foreach ($paymentOutTransactionType as $key1 => $value1) {

                      ?>
                        <option value="<?php echo $key1; ?>"><?php echo $value1; ?></option>
                      <?php } ?>
                    </select>
                    <span> &nbsp;</span>
                    <h5 class="error-msg21 hide text-danger" id="err21" style="font-size: 11px;"> </h5>
                  </div>
                </div>

                <div class="col-md-4 parties">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Party Name <span class="required outpartylabel" style="color:red">*</span></label>
                    <i class="flaticon-user-11"></i>
                    <select class="selectpicker show-menu-arrow" id="party_name_out" name="partyName" data-style="form-control" data-live-search="true">
                      <option value="">Please select </option>
                      <?php

                      foreach ($partiesList as $key2 => $partyName) {

                      ?>
                        <option value="<?php echo $key2; ?>"><?php echo $partyName; ?></option>
                      <?php } ?>
                    </select>
                    <span> &nbsp;</span>
                    <h5 class="error-msg31 hide text-danger" id="err31" style="font-size: 11px;"> </h5>
                  </div>
                </div>
                <div class="row rloanOut"></div>
                <div class="col-md-4 loanNumberOut">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Loan Number </label>
                    <i class="flaticon-user-11"></i>
                    <input type="text" id="loan_number_out" name="loanNumber" class="form-control" placeholder="Enter Loan Number">
                    <span> &nbsp;</span>
                    <h5 class="error-msge3l hide text-danger" id="erre3l3" style="font-size: 11px;"> </h5>
                  </div>
                </div>

                <div class="col-md-4 expenseCategory">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Expense Category <span class="required" style="color:red">*</span></label>
                    <i class="flaticon-user-11"></i>
                    <select class="selectpicker show-menu-arrow" id="expense_category" name="expenseCategoryId" data-style="form-control" data-live-search="true">
                      <option value="">Please select </option>
                      <?php

                      foreach ($allExpenseCategoryList as $key3 => $expenseType) {

                      ?>
                        <option value="<?php echo $key3; ?>"><?php echo $expenseType; ?></option>
                      <?php } ?>
                    </select>
                    <span> &nbsp;</span>
                    <h5 class="error-msg41 hide text-danger" id="err41" style="font-size: 11px;"> </h5>
                  </div>
                </div>
                <div class="row employeeout"></div>
                <div class="col-md-4 employees">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Employee Name <span class="required employeelabel" style="color:red">*</span></label>
                    <i class="flaticon-user-11"></i>
                    <select class="selectpicker show-menu-arrow" id="employee" name="employeeName" data-style="form-control" data-live-search="true">
                      <option value="">Please select </option>
                      <?php

                      foreach ($employeesList as $key4 => $employeeName) {

                      ?>
                        <option value="<?php echo $key4; ?>"><?php echo $employeeName; ?></option>
                      <?php } ?>
                    </select>
                    <span> &nbsp;</span>
                    <h5 class="error-msge3 hide text-danger" id="erre3" style="font-size: 11px;"> </h5>
                  </div>
                </div>
                <div class="row advanceOut"></div>
                <div class="col-md-4 advance">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Advance Amount <span class="required" style="color:red">*</span></label>
                    <i class="flaticon-user-11"></i>
                    <input type="text" id="advance_amount" name="advanceAmount" class="form-control" readonly="true" placeholder="0.00">
                    <span> &nbsp;</span>
                    <h5 class="error-msg6a hide text-danger" id="err6a" style="font-size: 11px;"> </h5>
                  </div>
                </div>
                <div class="col-md-4 salaryDetect">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Advance Amount Detect From Salary? <span class="required" style="color:red">*</span></label>
                    <i class="flaticon-user-11"></i>
                    <input type="checkbox" id="salary_detect" name="salaryDetect">
                    <span> &nbsp;</span>
                    <h5 class="error-msg6b hide text-danger" id="err6b" style="font-size: 11px;"> </h5>
                  </div>
                </div>
                <div class="row paymentModeOut"></div>
                <div class="col-md-4 paymentMode">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Payment Mode <span class="required" style="color:red">*</span></label>
                    <i class="flaticon-user-11"></i>
                    <select class="selectpicker show-menu-arrow" id="payment_mode" name="paymentMode" data-style="form-control" data-live-search="true">
                      <option value="">Please select </option>
                      <?php

                      foreach ($outPaymentModeList as $key5 => $paymentMode) {

                      ?>
                        <option value="<?php echo $key5; ?>"><?php echo $paymentMode; ?></option>
                      <?php } ?>
                    </select>
                    <span> &nbsp;</span>
                    <h5 class="error-msg51 hide text-danger" id="err51" style="font-size: 11px;"> </h5>
                  </div>
                </div>
                <div class="row bankaccountOut"></div>
                <div class="col-md-4 bankAccountOut">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Bank Account <span class="required outpartylabel" style="color:red">*</span></label>
                    <i class="flaticon-user-11"></i>
                    <select class="selectpicker show-menu-arrow" id="bank_account_out" name="bankAccount" data-style="form-control" data-live-search="true">
                      <option value="">Please select </option>
                      <?php

                      foreach ($allBankAccountList as $key6 => $bankAccount) {

                      ?>
                        <option value="<?php echo $key6; ?>"><?php echo $bankAccount; ?></option>
                      <?php } ?>
                    </select>
                    <span> &nbsp;</span>
                    <h5 class="error-msg31b hide text-danger" id="err31b" style="font-size: 11px;"> </h5>
                  </div>
                </div>
                <div class="row totalAmount"></div>
                <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Total Amount <span class="required" style="color:red">*</span></label>
                    <i class="flaticon-user-11"></i>
                    <input type="text" id="total_amount" name="totalAmount" class="form-control" placeholder="0.00">
                    <span> &nbsp;</span>
                    <h5 class="error-msg61 hide text-danger" id="err61" style="font-size: 11px;"> </h5>
                  </div>
                </div>  
                <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Document </label>
                    <i class="flaticon-user-11"></i>
                    <input type="file" id="document" name="Transaction[document]" class="form-control" multiple="" accept="image/x-png,image/gif,image/jpeg"/>
                    <span> &nbsp;</span>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Payment Reference Number</label>
                    <i class="flaticon-user-11"></i>
                    <input type="text" id="payment_reference_number" name="referenceNumber" class="form-control" placeholder="Enter Reference Number">
                    <span> &nbsp;</span>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Bank Name </label>
                    <i class="flaticon-user-11"></i>
                    <input type="text" id="bank_name" name="bankName" class="form-control" placeholder="Enter Bank Name">
                    <span> &nbsp;</span>
                  </div>
                </div>

                <div class="col-md-4">
                  <div class="contact-remarks" style="padding-top: 0px;">
                    <label>Description </label>
                    <i class="flaticon-mail-26"></i>
                    <textArea id="description" name="description" class="form-control" placeholder="Enter Description"></textArea>
                    <span> &nbsp;</span>

                  </div>
                </div>
              </div>
          </div>
        </div>
      </div>
      <div class="modal-footer" style="border-top: 0 none;">
        <input class="btn payment-create" type="submit" id="btn-add" style="background-color: #4361ee;color: #fff;font-weight: 600;border: 1px solid #4361ee;padding: 10px 25px;" value="Submit">
        <button class="btn" data-dismiss="modal" style="margin-top:5px;"> <i class="flaticon-delete-1"></i> Discard</button>
        </form>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" style="top:20px" id="create-credit" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
        <h4>[New] Credit Transaction</h4>
      </div>
      <div class="modal-body">
        <i class="flaticon-cancel-12 close" data-dismiss="modal"></i>
        <div class="add-contact-box">
          <div class="add-contact-content">
            <form id="creditContactModalTitle">
              <input type="hidden" name="id" class="edit-id">
              <div class="row">
                <input type="hidden" id="bankBalance">
                <div class="col-md-4">
    <div class="contact-name" style="padding-top: 0px;">
        <label>Date <span class="required" style="color:red">*</span></label>
        <i class="flaticon-user-11"></i>
        <input id="basicFlatpickr3" value="<?php echo $currentDate ?>" name="paymentDate" class="form-control flatpickr flatpickr-input active" type="text" placeholder="Select Date..">
        <span>  </span>
        <h5 class="error-msg11 hide text-danger" id="err1c" style="font-size: 11px;"> </h5>
    </div>
</div>
                <div class="col-md-4 creditPartyOut">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Party Name <span class="required outpartylabel" style="color:red">*</span></label>
                    <i class="flaticon-user-11"></i>
                    <select class="selectpicker show-menu-arrow" id="party_name_credit" name="partyName" data-style="form-control" data-live-search="true">
                      <option value="">Please select </option>
                      <?php

                      foreach ($partiesList as $key2 => $partyName) {

                      ?>
                        <option value="<?php echo $key2; ?>"><?php echo $partyName; ?></option>
                      <?php } ?>
                    </select>
                    <span> &nbsp;</span>
                    <h5 class="error-msg3c hide text-danger" id="err3c" style="font-size: 11px;"> </h5>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Total Amount <span class="required" style="color:red">*</span></label>
                    <i class="flaticon-user-11"></i>
                    <input type="text" id="total_amount_credit" name="totalAmount" class="form-control" placeholder="0.00">
                    <span> &nbsp;</span>
                    <h5 class="error-msg5c hide text-danger" id="err5c" style="font-size: 11px;"> </h5>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Document </label>
                    <i class="flaticon-user-11"></i>
                    <input type="file" id="document" name="Creditors[document]" class="form-control" multiple="" accept="image/x-png,image/gif,image/jpeg"/>
                    <span> &nbsp;</span>
                   
                  </div>
                </div>
                <div class="col-md-5">
                  <div class="contact-remarks" style="padding-top: 0px;">
                    <label>Description <span class="required" style="color:red">*</span></label>
                    <i class="flaticon-mail-26"></i>
                    <textArea id="description_credit" rows="3" name="description" class="form-control" placeholder="Enter Description"></textArea>
                    <span> &nbsp;</span>
                    <h5 class="error-msg7c hide text-danger" id="err7c" style="font-size: 11px;"> </h5>
                  </div>
                      </div>
              </div>
          </div>
        </div>
      </div>
      <div class="modal-footer" style="border-top: 0 none;">
        <input class="btn credit-create" type="submit" id="btn-add" style="background-color: #4361ee;color: #fff;font-weight: 600;border: 1px solid #4361ee;padding: 10px 25px;" value="Submit">
        <button class="btn" data-dismiss="modal" style="margin-top:5px;"> <i class="flaticon-delete-1"></i> Discard</button>
        </form>
      </div>
    </div>
  </div>
</div>

<script src="<?php echo $homeUrl ?>web/lib/js/jquery.min.js" type="text/javascript"></script>
<script>
  var url = "<?php echo $domainUrl . 'accounts/'; ?>";
  var apiUrl = "<?php echo $domainUrl . 'accounts-api/'; ?>";
  $(document).ready(function() {

    var permissionAccess = <?=$permissionAccess?>;
  if(permissionAccess==1){
    $("#modalPaymentinButton").prop("disabled", false);
    $("#modalPaymentoutButton").prop("disabled", false);
    $("#modalCreditButton").prop("disabled", false);
  }else{
    $("#modalPaymentinButton").prop("disabled", true);
    $("#modalPaymentoutButton").prop("disabled", true);
    $("#modalCreditButton").prop("disabled", true);
  }

    $('.employeeIn').hide();
    $('.advanceIn').hide();
    $(".advance").hide();
    $('.salaryDetect').hide();
    $('.bankAccount').hide();
    $('.bankAccountOut').hide();
    $('.advanceOut').hide();
    $('.parties').hide();
    
    $('.loanNumber').hide();
    $(".loanNumberOut").hide();
    $(".rloanOut").hide();
    $('.employees').hide();
    $('.employeesIn').hide();
    $('.expenseCategory').show();
    $(".totalAmount").hide();
    $(".bankaccountOut").hide();
    $(".totalAmountIn").hide();
    $(".ctotalAmount").show();
  $(".cpaymentMode").show();
  $(".cbankAccount").hide();
  $(".paymentRefCredit").hide();
  $(".creditBankAccount").hide();
  $('.bankNameCredit').show();
      $('.descriptionCredit').hide();
    $('#basicFlatpickr1').datepicker({
      format: 'dd-mm-yyyy'
    });
    $('#basicFlatpickr2').datepicker({
      format: 'dd-mm-yyyy'
    });
    $('#basicFlatpickr3').datepicker({
      format: 'dd-mm-yyyy'
    });
    
    $("#expense_category").selectpicker({
      'noneSelectedText': 'Please select'
    });
    $("#transaction_type").selectpicker({
      'noneSelectedText': 'Please select'
    });
    $("#transaction_type_out").selectpicker({
      'noneSelectedText': 'Please select'
    });
    $("#transaction_type_credit").selectpicker({
      'noneSelectedText': 'Please select'
    });
    $("#employee").selectpicker({
      'noneSelectedText': 'Please select'
    });
    $("#employee_in").selectpicker({
      'noneSelectedText': 'Please select'
    });
    $("#payment_mode").selectpicker({
      'noneSelectedText': 'Please select'
    });
    $("#payment_mode_in").selectpicker({
      'noneSelectedText': 'Please select'
    });
    $("#payment_mode_credit").selectpicker({
      'noneSelectedText': 'Please select'
    });
    $("#bank_account_in").selectpicker({
      'noneSelectedText': 'Please select'
    });
    $("#bank_account_out").selectpicker({
      'noneSelectedText': 'Please select'
    });
    $("#bank_account_credit").selectpicker({
      'noneSelectedText': 'Please select'
    });
    $("#party_name").selectpicker({
      'noneSelectedText': 'Please select'
    });
    $("#party_name_out").selectpicker({
      'noneSelectedText': 'Please select'
    });
    $("#party_name_credit").selectpicker({
      'noneSelectedText': 'Please select'
    });
    $('#basicFlatpickr3').datepicker({
      format: 'dd-mm-yyyy'
    });
    $(document).on('shown.bs.modal', '.modal', function() {
      // alert("dd");

      $("#create-paymentout").find("input[name='totalAmount']").val('');
      $("#create-paymentout").find("input[name='referenceNumber']").val('');
      $("#create-paymentout").find("input[name='bankName']").val('');
      $("#create-paymentout").find("textarea[name='description']").val('');
      $('#expense_category').val(null).trigger('change');
      $('#payment_mode').val(null).trigger('change');
      $("#create-paymentin").find("input[name='totalAmount']").val('');
      $("#create-paymentin").find("input[name='referenceNumber']").val('');
      $("#create-paymentin").find("input[name='bankName']").val('');
      $("#create-paymentin").find("textarea[name='description']").val('');
      $('#transaction_type').val(null).trigger('change');
      $('#payment_mode_in').val(null).trigger('change');
      $('.text-danger').hide();
    });
 
    function validateform() {
      // alert('validation');
      console.log('validateform');
      var date = $("#basicFlatpickr1").val();
      var expenseCategoryId = $("#expense_category").val();
      var employeeName = $("#employee").val();
      var transactionType = $("#transaction_type_out").val();
      var partyName = $("#party_name_out").val();
      var paymentMode = $("#payment_mode").val();
      var bankAccount = $("#bank_account_out").val();
      var totalAmount = $("#create-paymentout").find("input[name='totalAmount']").val();
      var bankBalance = $("#bankBalance").val();
      var pettycashBalance = <?= $pettycashBalance ?>;
      var value = document.getElementById('salary_detect');
      var  getCurrentCashBalance="<?php echo $cashBalance; ?>";
     var loanNumberOut = $("#loan_number_out").val();

   $('#cashBalance').val(getCurrentCashBalance);

      $('.text-danger').show();
      if (date == '') {
        $('#err11').removeClass("hide");
        $('#err11').html("Date cannot be empty.");
        return false;
      } else {
        $('#err11').addClass("hide");
      }
      if (transactionType == '') {
        $('#err21').removeClass("hide");
        $('#err21').html("Please select transaction type.");
        return false;
      } else {
        $('#err21').addClass("hide");
      }
      if (transactionType == 2) {
        if (expenseCategoryId == '') {
          $('#err41').removeClass("hide");
          $('#err41').html("Please select expense category.");
          return false;
        } else {
          $('#err41').addClass("hide");
        }
      }
      if (transactionType == 5 ) {
        if (partyName == '') {
          $('#err31').removeClass("hide");
          $('#err31').html("Please select party name.");
          return false;
        } else {
          $('#err31').addClass("hide");
        }
      }

      if (transactionType == 6) {
        if (partyName == '') {
          $('#err31').removeClass("hide");
          $('#err31').html("Please select party name.");
          return false;
        } else {
          $('#err31').addClass("hide");
        }

        // if (loanNumberOut == '') {
        //   $('#erre3l3').removeClass("hide");
        //   $('#erre3l3').html("Please Enter Loan Number .");
        //   return false;
        // } else {
        //   $('#erre3l3').addClass("hide");
        // }

      }

      if (value.checked != true) {
        if (paymentMode == '') {
          $('#err51').removeClass("hide");
          $('#err51').html("Please select payment mode.");
          return false;
        } else {
          $('#err51').addClass("hide");
        }
      }
      if (paymentMode == 2 || paymentMode == 3) {
        if (bankAccount == '') {
          $('#err31b').removeClass("hide");
          $('#err31b').html("Please select bank account.");
          return false;
        } else {
          $('#err31b').addClass("hide");
        }
      }
      if (totalAmount == '') {
        $('#err61').removeClass("hide");
        $('#err61').html("Total amount cannot be empty.");
        return false;
      } else {
        $('#err61').addClass("hide");
      }

      if (totalAmount == 0 || !totalAmount.match(/^[0-9]*([.,][0-9]+)?$/)) {
        $('#err61').removeClass("hide");
        $('#err61').html("Total amount must be a number or float number.");
        return false;
      } else {
        $('#err61').addClass("hide");
      }

      var cashBalance=$('#cashBalance').val();
  if (paymentMode == 1) {
if (Number(totalAmount) > Number(cashBalance)) {
  $('#err61').removeClass("hide");
  $('#err61').html("Cash balance is low.");
  return false;
} else {
  $('#err61').addClass("hide");
}
  }
      if (paymentMode == 2 || paymentMode == 3 || paymentMode == 4) {

        if (Number(totalAmount) > Number(bankBalance)) {
          $('#err61').removeClass("hide");
          $('#err61').html("Bank balance is low.");
          return false;
        } else {
          $('#err61').addClass("hide");
        }
      }
      if (paymentMode == 5) {
        if (Number(totalAmount) > Number(pettycashBalance)) {
          $('#err61').removeClass("hide");
          $('#err61').html("Pettycash balance is low.");
          return false;
        } else {
          $('#err61').addClass("hide");
        }
      }
    }

    $(document).ready(function() {
      var checkedValueStatus = document.getElementById('salary_detect');
      if (checkedValueStatus.checked) {
        var checkedValue = 1;
      } else {
        var checkedValue = 0;
      }
      console.log('checkedValue', checkedValue);
      $('#salary_detect').val(checkedValue);
      $("form#addContactModalTitle").on("submit", function(event) {
        event.preventDefault();
        var validated = validateform();
        if (validated == false) {
          event.preventDefault();
          return false;
        } else {
          
          var data = new FormData();

//Form data
var form_data = $(this).serializeArray();
console.log('form_data',form_data);
$.each(form_data, function (key, input) {
    data.append(input.name, input.value);
});
//File data
var document = $('input[name="Transaction[document]"]')[0].files;
console.log('document',document);
for (var s = 0; s < document.length; s++) {
    data.append("Transaction[document]", document[s]);
}

//Custom data
data.append('key', 'value');
console.log('sss',data);
          swal({
            title: 'Are you sure?',
            text: "You want to submit the data!",
            showCancelButton: true,
            confirmButtonText: 'Submit',
            padding: '2em'
          }).then(function(result) {
            if (result.value) {
              $.ajax({
                dataType: 'json',
                type: 'POST',
                processData: false,
                contentType: false,
                url: apiUrl + 'create-payment-out',
                data: data,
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

                  // getPageData();
                  $("#modal").modal('hide');
                  swal({
                    text: "Payment Created Successfully!",
                    type: 'success',
                    padding: '2em'
                  }).then(function(result) {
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

    function validateformCredit() {
      // alert('validation');
      console.log('validateform');
      var date = $("#basicFlatpickr2").val();
      var partyName = $("#party_name_credit").val();
      var totalAmount = $("#total_amount_credit").val();
      var description = $("#description_credit").val();

      $('.text-danger').show();
      if (date == '') {
        $('#err1c').removeClass("hide");
        $('#err1c').html("Date cannot be empty.");
        return false;
      } else {
        $('#err1c').addClass("hide");
      }
      // if (branch == '') {
      //   $('#err8c').removeClass("hide");
      //   $('#err8c').html("Please select branch.");
      //   return false;
      // } else {
      //   $('#err8c').addClass("hide");
      // }
      // if (transactionType == '') {
      //   $('#err2c').removeClass("hide");
      //   $('#err2c').html("Please select transaction type.");
      //   return false;
      // } else {
      //   $('#err2c').addClass("hide");
      // }
        if (partyName == '') {
          $('#err3c').removeClass("hide");
          $('#err3c').html("Please select party name.");
          return false;
        } else {
          $('#err3c').addClass("hide");
        }
    
      // if (paymentMode == '') {
      //   $('#err4c').removeClass("hide");
      //   $('#err4c').html("Please select payment mode.");
      //   return false;
      // } else {
      //   $('#err4c').addClass("hide");
      // }

      // if (paymentMode == 2 || paymentMode == 3) {
      //   if (bankAccount == '') {
      //     $('#err6c').removeClass("hide");
      //     $('#err6c').html("Please select bank account.");
      //     return false;
      //   } else {
      //     $('#err6c').addClass("hide");
      //   }
      // }

      if (totalAmount == '') {
        $('#err5c').removeClass("hide");
        $('#err5c').html("Total amount cannot be empty.");
        return false;
      } else {
        $('#err5c').addClass("hide");
      }

      if (totalAmount == 0 || !totalAmount.match(/^[0-9]*([.,][0-9]+)?$/)) {
        $('#err5c').removeClass("hide");
        $('#err5c').html("Total amount must be a number or float number.");
        return false;
      } else {
        $('#err5c').addClass("hide");
      }
      if (description == '') {
        $('#err7c').removeClass("hide");
        $('#err7c').html("Description cannot be empty.");
        return false;
      } else {
        $('#err7c').addClass("hide");
      }
    
    }

    function validateformPaymentIn() {
      // alert('validation');
      console.log('validateform');
      var date = $("#basicFlatpickr2").val();
      var transactionType = $("#transaction_type").val();
      var partyName = $("#party_name").val();
      var employeeName = $("#employee_in").val();
      var paymentMode = $("#payment_mode_in").val();
      var bankAccount = $("#bank_account_in").val();
      var totalAmount = $("#create-paymentin").find("input[name='totalAmount']").val();

      $('.text-danger').show();
      if (date == '') {
        $('#err1').removeClass("hide");
        $('#err1').html("Date cannot be empty.");
        return false;
      } else {
        $('#err1').addClass("hide");
      }
      if (transactionType == '') {
        $('#err2').removeClass("hide");
        $('#err2').html("Please select transaction type.");
        return false;
      } else {
        $('#err2').addClass("hide");
      }
      if (transactionType == 5 || transactionType == 6) {
        if (partyName == '') {
          $('#err3').removeClass("hide");
          $('#err3').html("Please select party name.");
          return false;
        } else {
          $('#err3').addClass("hide");
        }
      }
      if (transactionType == 9) {
        if (employeeName == '') {
          $('#erre3e').removeClass("hide");
          $('#erre3e').html("Please select employee name.");
          return false;
        } else {
          $('#erre3e').addClass("hide");
        }
      }
      if (paymentMode == '') {
        $('#err4').removeClass("hide");
        $('#err4').html("Please select payment mode.");
        return false;
      } else {
        $('#err4').addClass("hide");
      }

      if (paymentMode == 2 || paymentMode == 3) {
        if (bankAccount == '') {
          $('#err6').removeClass("hide");
          $('#err6').html("Please select bank account.");
          return false;
        } else {
          $('#err6').addClass("hide");
        }
      }

      if (totalAmount == '') {
        $('#err5').removeClass("hide");
        $('#err5').html("Total amount cannot be empty.");
        return false;
      } else {
        $('#err5').addClass("hide");
      }

      if (totalAmount == 0 || !totalAmount.match(/^[0-9]*([.,][0-9]+)?$/)) {
        $('#err5').removeClass("hide");
        $('#err5').html("Total amount must be a number or float number.");
        return false;
      } else {
        $('#err5').addClass("hide");
      }

    }

    
    $(document).ready(function() {

$("form#creditContactModalTitle").on("submit", function(event) {
  // alert('ss');
  event.preventDefault();
  var validated = validateformCredit();
  console.log('if', validated);
  if (validated == false) {
    // alert("hai");
    console.log('if');
    event.preventDefault();
    return false;
  } else {
    var data = new FormData();

//Form data
var form_data = $(this).serializeArray();
console.log('form_data',form_data);
$.each(form_data, function (key, input) {
    data.append(input.name, input.value);
});
//File data
var document = $('input[name="Creditors[document]"]')[0].files;
console.log('document',document);
for (var s = 0; s < document.length; s++) {
    data.append("Creditors[document]", document[s]);
}

//Custom data
data.append('key', 'value');
console.log('sss',data);
          swal({
            title: 'Are you sure?',
            text: "You want to submit the data!",
            showCancelButton: true,
            confirmButtonText: 'Submit',
            padding: '2em'
          }).then(function(result) {
            if (result.value) {
              $.ajax({
                dataType: 'json',
                type: 'POST',
                processData: false,
                contentType: false,
                url: apiUrl + 'create-credit',
                data: data,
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

                  // getPageData();
                  $("#create-credit").modal('hide');
                  swal({
                    text: "Credit Transaction Created Successfully!",
                    type: 'success',
                    padding: '2em'
                  }).then(function(result) {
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


    $(document).ready(function() {

      $("form#paymentInContactModalTitle").on("submit", function(event) {
        // alert('ss');
        event.preventDefault();
        var validated = validateformPaymentIn();
        console.log('if', validated);
        if (validated == false) {
          // alert("hai");
          console.log('if');
          event.preventDefault();
          return false;
        } else {

          var formValues = $(this).serialize();
          console.log('formValues', formValues);
          swal({
            title: 'Are you sure?',
            text: "You want to submit the data!",
            showCancelButton: true,
            confirmButtonText: 'Submit',
            padding: '2em'
          }).then(function(result) {
            if (result.value) {
              $.ajax({
                dataType: 'json',
                type: 'POST',
                url: apiUrl + 'create-payment-in',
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
                  console.log('result', data);
                  $.blockUI({
                    timeout: 1, //unblock after 2 seconds
                  });
                  // getPageData();
                  $("#create-paymentin").modal('hide');
                  swal({
                    text: "Payment Created Successfully!",
                    type: 'success',
                    padding: '2em'
                  }).then(function(result) {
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
    $("#transaction_type").on("change", function() {
      var value = $(this).val();
      console.log('value', value);
      $('#party_name').val(null).trigger('change');
      $('#payment_mode_in').val(null).trigger('change');
      $('#bank_account_in').val(null).trigger('change');
      $(".bankrow").hide();
      $(".bankAccount").hide();
      if (value == 5) {
        $('.partyIn').show();
        $('.employeeIn').hide();
        $('.partylabel').show();
        $('.loanNumber').hide();
      }
      if (value == 7) {
        $('.partyIn').show();
        $('.employeeIn').hide();
        $('.loanNumber').hide();
        $('.partylabel').hide();
      }
      if (value == 9) {
        $('.partyIn').hide();
        $('.employeeIn').show();
        $('.loanNumber').hide();
      }
      if (value == 6) {
        $('.partyIn').show();
        $('.partylabel').show();
        $('.loanNumber').show();
        
      }


    });
    $("#transaction_type_out").on("change", function() {
      var value = $(this).val();
      console.log('value', value);
      $('#party_name_out').val(null).trigger('change');
      $('#expense_category').val(null).trigger('change');
      $('#payment_mode').val(null).trigger('change');
      $('#bank_account_out').val(null).trigger('change');
      $('#employee').val(null).trigger('change');
      $('.advance').hide();
      $('.salaryDetect').hide();
      if (value == 2) {
        $('.parties').hide();
        $('.expenseCategory').show();
        $('.employeeout').hide();
        $('.paymentModeOut').show();
        $('.advanceOut').hide();
        $('.employees').hide();
        $('.rloanOut').hide();
        $('.loanNumberOut').hide();


      } else if (value == 7) {
        $('.parties').show();
        $('.expenseCategory').hide();
        $('.employeeout').hide();
        $('.employees').hide();
        $('.paymentModeOut').show();
        $('.advanceOut').hide();
        $('.totalAmount').hide();
        $('.rloanOut').hide();
        $('.loanNumberOut').hide();
      }
      else if (value == 6) {
        $('.parties').show();
        $('.expenseCategory').hide();
        $('.employeeout').hide();
        $('.employees').hide();
        $('.paymentModeOut').show();
        $('.advanceOut').hide();
        $('.totalAmount').hide();
        $('.rloanOut').show();
        $('.loanNumberOut').show();
      } else {
        $('.parties').hide();
        $('.employeeout').hide();
        $('.employees').show();
        $('.expenseCategory').hide();
        $('.paymentModeOut').show();
        $('.advanceOut').hide();
        $('.totalAmount').hide();
        $('.rloanOut').hide();
        $('.loanNumberOut').hide();
      }
    });

    $("#payment_mode_credit").on("change", function() {
    var paymentMode = $(this).val();
    console.log('paymentMode',paymentMode);
    $('#bank_account_credit').val(null).trigger('change');
    if (paymentMode == 2 || paymentMode == 3 || paymentMode == 4) {
      $(".cbankAccount").hide();
      $(".creditBankAccount").show();
        $(".ctotalAmount").hide();
      $('.paymentRefCredit').show();
      $('.bankNameCredit').hide();
      $('.descriptionCredit').hide();
    }else{
      $(".cbankAccount").hide(); 
        $(".creditBankAccount").hide();
        $(".ctotalAmount").hide();
        $('.paymentRefCredit').hide();
          $('.bankNameCredit').show();
          $('.descriptionCredit').hide();
      }
  });

    $("#payment_mode_in").on("change", function() {
      var paymentMode = $(this).val();
      $('#payment_mode').val(null).trigger('change');
      $('#bank_account_in').val(null).trigger('change');
      var payableAmount = $("#payable_amount").val();

      if (payableAmount > 0) {
        if (paymentMode == 2 || paymentMode == 3 || paymentMode == 4) {
          $(".bankAccount").show();
          $(".totalAmountIn").show();
        } else {
          $(".bankAccount").hide();
          $(".totalAmountIn").hide();
        }
      } else {
        if (paymentMode == 2 || paymentMode == 3 || paymentMode == 4) {
          $(".bankAccount").show();
          $(".totalAmountIn").hide();
        } else {
          $(".bankAccount").hide();
          $(".totalAmountIn").hide();
        }
      }
    });

    $("#salary_detect").on("click", function() {
      var value = document.getElementById('salary_detect');
      $('#payment_mode').val(null).trigger('change');
      $('#bank_account_out').val(null).trigger('change');
      var transactionType = $("#transaction_type_out").val();
      if (value.checked == true) {
        var salaryDetection = 1;
      } else {
        var salaryDetection = 0;
      }
      if(transactionType==2){
      if (salaryDetection == 1) {
        $(".paymentMode").hide();
        $(".paymentModeOut").hide();
        $(".totalAmount").show();
      } else {
        $(".paymentMode").show();
        $(".paymentModeOut").show();
        $(".totalAmount").hide();
      }
    }
    });

    $("#payment_mode").on("change", function() {
      $('#bank_account_out').val(null).trigger('change');
      var paymentMode = $(this).val();
      var advanceAmount = $("#advance_amount").val();
      var transactionType = $("#transaction_type_out").val();
      if(transactionType==2){
      if (advanceAmount != 0) {
        if (paymentMode == 2 || paymentMode == 3 || paymentMode == 4) {
          $(".bankAccountOut").show();
          $(".bankaccountOut").hide();
          $(".totalAmount").hide();
        } else {
          $(".bankAccountOut").hide();
          $(".bankaccountOut").hide();
          $(".totalAmount").show();
        }
      } else {
        if (paymentMode == 2 || paymentMode == 3 || paymentMode == 4) {
          $(".bankAccountOut").show();
          $(".bankaccountOut").hide();
          $(".totalAmount").show();
        } else {
          $(".bankaccountOut").hide();
          $(".bankAccountOut").hide();
          $(".totalAmount").hide();
        }
      }
    }else{
     
      if (advanceAmount != 0) {
        if (paymentMode == 2 || paymentMode == 3 || paymentMode == 4) {
          $(".bankAccountOut").show();
          $(".bankaccountOut").show();
          $(".totalAmount").show();
        } else {
          $(".bankAccountOut").hide();
          $(".bankaccountOut").hide();
          $(".totalAmount").show();
        }
      } else {
        if (paymentMode == 2 || paymentMode == 3 || paymentMode == 4) {
          $(".bankAccountOut").show();
          $(".bankaccountOut").hide();
          $(".totalAmount").hide();
        } else {
          $(".bankaccountOut").hide();
          $(".bankAccountOut").hide();
          // $(".totalAmount").show();
        }
      }
    }
    });

    $("#expense_category").on("change", function() {
      var expenseCategoryId = $(this).val();
      var transactionType = $("#transaction_type_out").val();
      $.ajax({
        url: url + 'get-expense-category',
        data: {
          'expenseCategoryId': expenseCategoryId
        },
        type: 'POST',
        success: function(response) {
          var data = JSON.parse(response);
          var expenseCategory = data[0];
          if (transactionType == 2 && expenseCategory == 'Salary') {
            $(".employeeout").show();
            $('.paymentModeOut').hide();
            $('.advanceOut').hide();
            $(".employees").show();
            $(".bankaccountOut").hide();
            $(".bankAccountOut").hide();
          } else if (transactionType == 2 && expenseCategory != 'Salary') {
            $(".employeeout").hide();
            $('.paymentModeOut').show();
            $('.advanceOut').hide();
            $(".employees").hide();
          }
        },
        error: function(error) {
          console.log(error);
        }
      });
    });

    $("#employee_in").on("change", function() {
      var employeeId = $(this).val();
      $('#payment_mode_in').val(null).trigger('change');
      $.ajax({
        url: url + 'get-advance-details',
        data: {
          'employeeId': employeeId
        },
        type: 'POST',
        success: function(response) {
          var data = JSON.parse(response);
          var totalAmount = data[0];
          if (totalAmount != 0) {
            $(".advancein").show();
            $(".advanceIn").show();
            $(".paymentModeIn").hide();
            $("#payable_amount").val(totalAmount);
          } else {
            $(".advancein").show();
            $(".advanceIn").hide();
            $(".paymentModeIn").show();
            $(".payable").hide();
            $("#payable_amount").val(0);
          }
        },
        error: function(error) {
          console.log(error);
        }
      });
    });

    $("#employee").on("change", function() {
      $('#payment_mode').val(null).trigger('change');
      var employeeId = $(this).val();
      console.log('employeeId',employeeId);
      var transactionType = $("#transaction_type_out").val();
      $.ajax({
        url: url + 'get-advance-details',
        data: {
          'employeeId': employeeId
        },
        type: 'POST',
        success: function(response) {
          var data = JSON.parse(response);
          var totalAmount = data[0];
          if(transactionType==2){
            if(employeeId!=''){
          if (totalAmount != 0) {
            $(".paymentModeOut").show();
            $(".totalAmount").hide();
            $(".advanceOut").hide();
            $(".advance").show();
            $('.salaryDetect').show();
            $("#advance_amount").val(totalAmount);
          } else {
            $(".paymentModeOut").hide();
            $(".totalAmount").hide();
            $(".bankaccountOut").hide();
            $(".advance").hide();
            $(".advanceOut").hide();
            $(".employeeout").show();
            $('.salaryDetect').hide();
            $("#advance_amount").val(0);
          }
        }else{
          if (totalAmount != 0) {
            $(".paymentModeOut").show();
            $(".totalAmount").hide();
            $(".advanceOut").hide();
            $(".advance").show();
            $('.salaryDetect').show();
            $("#advance_amount").val(totalAmount);
          } else {
            $(".paymentModeOut").show();
            $(".totalAmount").hide();
            $(".advance").hide();
            $(".advanceOut").hide();
            $('.salaryDetect').hide();
            $(".employeeout").hide();
            $("#advance_amount").val(0);
          }
        }
      }else{
        $(".paymentModeOut").show();
        $(".totalAmount").hide();
      }
        },
        error: function(error) {
          console.log(error);
        }
      });
    });

    $("#total_amount").on("input", function() {
      var amount = $(this).val();
      var bankAccount = $("#bank_account_out").val();
      var paymentMode = $("#payment_mode_in").val();
      $.ajax({
        url: url + 'get-bank-balance',
        data: {
          'bankAccount': bankAccount
        },
        type: 'POST',
        success: function(response) {
          var data = JSON.parse(response);
          var bankBalance = data[0];
          console.log('bankBalance', bankBalance);
          $("#bankBalance").val(bankBalance);

        },
        error: function(error) {
          console.log(error);
        }
      });
    });


    
    $("#total_amount").on("input", function() {
      var amount = $(this).val();
      var bankAccount = $("#bank_account_out").val();
      var paymentMode = $("#payment_mode_in").val();
      $.ajax({
        url: url + 'get-bank-balance',
        data: {
          'bankAccount': bankAccount
        },
        type: 'POST',
        success: function(response) {
          var data = JSON.parse(response);
          var bankBalance = data[0];
          console.log('bankBalance', bankBalance);
          $("#bankBalance").val(bankBalance);

        },
        error: function(error) {
          console.log(error);
        }
      });
    });
    

    $("#total_amount_in").on("input", function() {
      var amount = $(this).val();
      var transactionType = $("#transaction_type").val();
      var advanceAmount = $("#payable_amount").val();
      var paidAmount = $("#paid_amount").val();
      var balanceAmount = advanceAmount - paidAmount;
      if (balanceAmount < amount) {
        $('#err5').removeClass("hide");
        $('#err5').html("Total amount is must be less than value of advance amount.");
        return false;
      } else {
        $('#err5').addClass("hide");
      }
    });

  });
</script>

<script>
  $(document).ready(function() {
    $('input[name="daterange"]').daterangepicker({
      opens: 'left'
    }, function(start, end, label) {
      console.log("A new date selection was made: " + start.format('YYYY-MM-DD') + ' to ' + end.format('YYYY-MM-DD'));
      var start = start.format('YYYY-MM-DD');
      var end = end.format('YYYY-MM-DD');
    });
    $("#searchdate").click(function() {
      var url = $('.datepick').attr('data-url');
      var typeId = $('.type').val();
      var getstartDate = $('.datepick').val();
      var splittedvalue = getstartDate.split('-');
      var startDate = splittedvalue[0];
      var splittedDate = startDate.split('-');
      var newsDate = startDate.split('/').reverse().join('-');
      var start = newsDate.split(/\s+/).join('');
      var splittedvalue1 = start.split('-');
      var syear = splittedvalue1[0];
      var sdate = splittedvalue1[1];
      var smonth = splittedvalue1[2];
      var startDateNew = syear + '-' + smonth + '-' + sdate;
      var endDate = splittedvalue[1];
      var neweDate = endDate.split('/').reverse().join('-');
      var end = neweDate.split(/\s+/).join('');
      var splittedvalue2 = end.split('-');
      var eyear = splittedvalue2[0];
      var edate = splittedvalue2[1];
      var emonth = splittedvalue2[2];
      var endDateNew = eyear + '-' + emonth + '-' + edate;
      location.href = url + '?typeId=' + typeId + '&startDate=' + startDateNew + '&endDate=' + endDateNew;

    });

  });
</script>