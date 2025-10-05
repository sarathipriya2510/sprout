<?php


use yii\widgets\ActiveForm;
use yii\helpers\Html;
use kartik\select2\Select2;
use yii\web\View;
use app\models\Cash;
use yii\bootstrap\Modal;
use yii\helpers\ArrayHelper;
use kartik\grid\GridView;
use yii\helpers\Url;
use kartik\builder\FormGrid;
use kartik\builder\Form;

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

  #modalPaymentoutButton {
    height: 50px;
    width: 152px;
    border-radius: 10px;
    background-color: #00B300 !important;
    font-size: 15px;
    font-weight: bold;
    color: white;
    border-color: #06bb06 !important;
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
    background: #f75858;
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

  .btn {
    font-weight: bold !important;
    padding: 4px 20px !important;
    line-height: 25px !important;
    margin-top: 5px;
  }

  .btn-danger {
    margin-top: 30px;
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
  .widget-title1{
      font-size:15px;
      font-weight:bold;
    }
</style>
<link href="<?php echo $domainUrl . 'web/lib/css/main.css'; ?>" rel="stylesheet" type="text/css" />
<div class="row">
  <div class="col-md-6 text-left add-label" style="font-size: 32px">

    <i class="fa fa-money" aria-hidden="true"></i> Cash Transfer
  </div>

</div>

<link href=" <?php echo $homeUrl . 'web/lib/css/daterangepicker.css' ?>" rel="stylesheet" type="text/css">
<div class="row">
  <div class="col-md-3">
    <div class="widget widget-bank widget-item-icon">

      <div class="widget-item-left">
        <span class="fa fa-id-card"></span>
      </div>
      <div class="widget-data">
        <div class="widget-int num-count">&nbsp;</div>
        <div class="widget-title">Total Amount</div>
        <div class="widget-subtitle"><?php echo !empty($cash) ? number_format((float)$cash, 2, '.', '') : '0.00'; ?></div>
      </div>

    </div>
  </div>
  <?php foreach ($bankAccountInfo as $key1 => $bankAccount) { 
    // pr($bankAccount);
    $bankBalance=0;
    $bankBalance = \app\components\Helper::getBankTransferAmount($bankAccount['id']);
    if($bankBalance>0){?>
  <div class="col-md-3">
    <div class="widget widget-cash widget-item-icon">

      <div class="widget-item-left">
        <span class="fa fa-id-card"></span>
      </div>
      <div class="widget-data">
        <div class="widget-int num-count">&nbsp;</div>
        <div class="widget-title">Bank Transfer</div>
        <div class="widget-title1" style="text-align:center;"><?php echo ' (' . ucfirst($bankAccount['account_holder_name']).'-'.ucfirst($bankAccount['bank_name']) . ')' ?></div>
        <div class="widget-subtitle"><?php echo !empty($bankBalance) ? number_format((float)$bankBalance, 2, '.', '') : '0.00'; ?></div>
      </div>

    </div>
  </div>
<?php }} ?>
<?php if($needPettycashTransaction==1){?>
  <div class="col-md-3">
    <div class="widget widget-pettycash widget-item-icon">

      <div class="widget-item-left">
        <span class="fa fa-id-card"></span>
      </div>
      <div class="widget-data">
        <div class="widget-int num-count">&nbsp;</div>
        <div class="widget-title">Pettycash Transfer</div>
        <div class="widget-subtitle"><?php echo !empty($pettycashTransferAmount) ? number_format((float)$pettycashTransferAmount, 2, '.', '') : '0.00'; ?></div>
      </div>

    </div>
  </div>
<?php } ?>
</div>

<div class="row">
  <div class="col-md-10 text-left add-label">

  </div>

  <div class="col-md-1">
    <button type="button" class="btn btn-success" id="modalPaymentoutButton" data-toggle="modal" data-target="#create-transfer">
      Add Transfer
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
                'items' => $transferType,
                'options' => ['prompt' => 'All', 'class' => ' from-control type'],
                'value' => $paymentId,
                'label' => 'Transfer Type',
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
        <input type="text" class="datepick" name="daterange" data-url="<?php echo Url::toRoute("index"); ?>" value="<?php echo $startDate . " - " . $endDate; ?>" style="margin-top:7px" />

      </div>
    </div>
    <div class="col-md-3">
      <?= Html::submitButton('Search', ['class' => 'btn btn-danger btnformat searchbutton', 'id' => 'searchdate']) ?>

    </div>


  </div>
</div>
<br>
<div class="row layout-top-spacing" id="cancel-row">

  <div class="col-xl-12 col-lg-12 col-sm-12  layout-spacing">
    <div class="widget-content widget-content-area br-6">
      <table id="zero-config" class="table table-striped" style="width:100%">
        <thead>
          <tr>
            <th width="1%"></th>
            <th>Date</th>
            <th>Transfer Type</th>
            <th class="hide">Total Amount</th>
            <th>Transfer Amount</th>

          </tr>
        </thead>
        <tbody>
          <?php
          if (!empty($getData)) {
            foreach ($getData as $key => $transactionData) {
          ?>
              <tr>
                <td></td>
                <td><?php echo $transactionData['TransferDate'] ?></td>
                <td><?php echo $transactionData['TranasferType'] ?></td>
                <td class="hide"><?php echo $transactionData['TotalAmount'] ?></td>
                <td><?php echo $transactionData['TransferAmount'] ?></td>
              </tr>
          <?php }
          } ?>
        </tbody>

      </table>
    </div>
  </div>

</div>

<div class="modal fade" style="top:150px" id="create-transfer" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
    <div class="modal-content">
    <div class="modal-header">
<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
<h4>[New] Cash Transfer</h4>
</div>
      <div class="modal-body">
        <i class="flaticon-cancel-12 close" data-dismiss="modal"></i>
        <div class="add-contact-box">
          <div class="add-contact-content">
            <form id="addContactModalTitle">
              <input type="hidden" name="id" class="edit-id">
              <input type="hidden" name="academicYear" value="<?php echo $academicYearId;?>">
              <div class="row">
                <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 20px;">
                    <label>Date <span class="required" style="color:red">*</span></label>
                    <i class="flaticon-user-11"></i>
                    <input id="basicFlatpickr1" value="<?php echo $currentDate ?>" name="transferDate" class="form-control flatpickr flatpickr-input active" type="text" placeholder="Select Date..">
                    <span> &nbsp;</span>
                    <h5 class="error-msg1 hide text-danger" id="err1" style="font-size: 11px;"> </h5>
                  </div>
                </div>
                <input type="hidden" value="<?php echo $cash; ?>" id="total_amount" name="totalAmount">
                <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 20px;">
                    <label>Transfer Amount <span class="required" style="color:red">*</span></label>
                    <i class="flaticon-user-11"></i>
                    <input type="text" id="transfer_amount" name="transferAmount" class="form-control" placeholder="0.00">
                    <span> &nbsp;</span>
                    <h5 class="error-msg2 hide text-danger" id="err2" style="font-size: 11px;"> </h5>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 20px;">
                    <label>Transfer Type <span class="required" style="color:red">*</span></label>
                    <i class="flaticon-user-11"></i>
                    <select class="selectpicker show-menu-arrow" id="transfer_type" name="transferType" data-style="form-control" data-live-search="true">
                      <option value="">Please select </option>
                      <?php

                      foreach ($transferType as $key2 => $paymentMode) {

                      ?>
                        <option value="<?php echo $key2; ?>"><?php echo $paymentMode; ?></option>
                      <?php } ?>
                    </select>
                    <span> &nbsp;</span>
                    <h5 class="error-msg3 hide text-danger" id="err3" style="font-size: 11px;"> </h5>
                  </div>
                </div>
                      </div>
                      <div class="row">
                <div class="col-md-4 bankAccount">
                  <div class="contact-name" style="padding-top: 0px;">
                    <label>Bank Account <span class="required outpartylabel" style="color:red">*</span></label>
                    <i class="flaticon-user-11"></i>
                    <select class="selectpicker show-menu-arrow" id="bank_account" name="bankAccount" data-style="form-control" data-live-search="true">
                      <option value="">Please select </option>
                      <?php

                      foreach ($allBankAccountList as $key4 => $bankAccount) {

                      ?>
                        <option value="<?php echo $key4; ?>"><?php echo $bankAccount; ?></option>
                      <?php } ?>
                    </select>
                    <span> &nbsp;</span>
                    <h5 class="error-msg4 hide text-danger" id="err4" style="font-size: 11px;"> </h5>
                  </div>
                </div>
              </div>
          </div>
        </div>
      </div>
      <div class="modal-footer" style="border-top: 0 none;">
        <input class="btn transfer-create" type="submit" id="btn-add" style="background-color: #4361ee;color: #fff;font-weight: 600;border: 1px solid #4361ee;padding: 10px 25px;" value="Submit">
        <button class="btn" data-dismiss="modal" style="margin-top:5px;"> <i class="flaticon-delete-1"></i> Discard</button>
        </form>
      </div>
    </div>
  </div>
</div>
<script src="<?php echo $homeUrl ?>web/lib/js/jquery.min.js" type="text/javascript"></script>
<script>
  var url = "<?php echo $domainUrl . 'cash/'; ?>";
  var apiUrl = "<?php echo $domainUrl . 'accounts-api/'; ?>";
  $(document).ready(function() {

$('.bankAccount').hide();
    $('#basicFlatpickr1').datepicker({
      format: 'dd-mm-yyyy'
    });

    $("#transfer_type").selectpicker({
      'noneSelectedText': 'Please select'
    });

    $("#bank_account").selectpicker({
      'noneSelectedText': 'Please select'
    });

    $(document).on('shown.bs.modal', '.modal', function() {
      $("#create-transfer").find("input[name='transferAmount']").val('');
      $('#transfer_type').val(null).trigger('change');
      $('.text-danger').hide();
    });
    var date = $("#basicFlatpickr1").val();
    var transferType = $("#transfer_type").val();
    var transferAmount = $("#create-transfer").find("input[name='transferAmount']").val();

    // var page = 1;
    // var current_page = 1;
    // var total_page = 0;
    // var is_ajax_fire = 0;

    // manageData();


    // /* manage data list */
    // function manageData() {
    //   console.log('else');
    //   $.ajax({
    //     dataType: 'json',
    //     // url: url+'api/getData.php',
    //     url: apiUrl + 'get-transfer-details',
    //     data: {
    //       page: page
    //     }
    //   }).done(function(data) {
    //     console.log('data', data);
    //     total_page = Math.ceil(data.total / 10);
    //     current_page = page;
    //     manageRow(data.data);
    //     is_ajax_fire = 1;


    //   });


    // }


    // /* Get Page Data*/
    // function getPageData() {
    //   console.log('if');
    //   $.ajax({
    //     dataType: 'json',
    //     url: apiUrl + 'get-transfer-details',
    //     data: {
    //       page: page
    //     }
    //   }).done(function(data) {
    //     manageRow(data.data);
    //   });
    // }


    // /* Add new Item table row */
    // function manageRow(data) {
    //   var rows = '';
    //   var count = '';
    //   $.each(data, function(key, value) {

    //     rows = rows + '<tr>';
    //     rows = rows + '<td>' + count + '</td>';
    //     rows = rows + '<td>' + value.TransferDate + '</td>';
    //     rows = rows + '<td>' + value.TranasferType + '</td>';
    //     rows = rows + '<td>' + value.TotalAmount + '</td>';
    //     rows = rows + '<td>' + value.TransferAmount + '</td>';
    //     rows = rows + '</tr>';
    //   });



    //   $("tbody").html(rows);
    // }


    /* Create new Item */
    function validateform() {
      var date = $("#basicFlatpickr1").val();
      var transferType = $("#transfer_type").val();
      var bankAccount = $("#bank_account").val();
      var transferAmount = $("#create-transfer").find("input[name='transferAmount']").val();
      var cashBalance = <?=$balance?>;

      $('.text-danger').show();
      if (date == '') {
        $('#err1').removeClass("hide");
        $('#err1').html("Date cannot be empty.");
        return false;
      } else {
        $('#err1').addClass("hide");
      }

      if (transferAmount == '') {
        $('#err2').removeClass("hide");
        $('#err2').html("Transfer amount cannot be empty.");
        return false;
      } else {
        $('#err2').addClass("hide");
      }

      if (transferAmount == 0 || !transferAmount.match(/^[0-9]*([.,][0-9]+)?$/)) {
        $('#err2').removeClass("hide");
        $('#err2').html("Transfer amount must be a number or float number.");
        return false;
      } else {
        $('#err2').addClass("hide");
      }

      if(Number(transferAmount) > Number(cashBalance) ) {
  $('#err2').removeClass("hide");
$('#err2').html("Cash balance is low.");
return false;
}else{
$('#err2').addClass("hide");
}
      if (transferType == '') {
        $('#err3').removeClass("hide");
        $('#err3').html("Please select transfer type.");
        return false;
      } else {
        $('#err3').addClass("hide");
      }
      
      if(transferType==4){
        if (bankAccount == '') {
        $('#err4').removeClass("hide");
        $('#err4').html("Please select bank account.");
        return false;
      } else {
        $('#err4').addClass("hide");
      }
      }
    }
    $(document).ready(function() {
      $("form#addContactModalTitle").on("submit", function(event) {
        // alert('ss');
        event.preventDefault();
        var validated = validateform();
        if (validated == false) {
          event.preventDefault();
          return false;
        } else {
          var formValues = $(this).serialize();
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
                url: apiUrl + 'create-cash-transfer',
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
                  $.blockUI({
                    timeout: 1, //unblock after 2 seconds
                  });

                  // getPageData();
                  $("#create-transfer").modal('hide');
                  swal({
                    text: "Cash Transfer Created Successfully!",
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

    $("#transfer_type").on("change", function() {
      var paymentMode = $(this).val();
      if(paymentMode==4){
        $('.bankAccount').show();
      }else{
        $('.bankAccount').hide();
      }
    });
  });
</script>
<script>
  $(document).ready(function() {
    // $(function() {
    $('input[name="daterange"]').daterangepicker({
      opens: 'left'
    }, function(start, end, label) {
      console.log("A new date selection was made: " + start.format('YYYY-MM-DD') + ' to ' + end.format('YYYY-MM-DD'));
      var start = start.format('YYYY-MM-DD');
      console.log('start', start);
      var end = end.format('YYYY-MM-DD');
      console.log('end', end);


    });
    $("#searchdate").click(function() {
      var url = $('.datepick').attr('data-url');
      var paymentId = $('.type').val();
      var getstartDate = $('.datepick').val();
      //console.log('getstartDate',getstartDate);
      var splittedvalue = getstartDate.split('-');
      //alert(splittedvalue);
      var startDate = splittedvalue[0];
      var splittedDate = startDate.split('-');
      console.log('splittedDate', splittedDate);
      var newsDate = startDate.split('/').reverse().join('-');
      var start = newsDate.split(/\s+/).join('');

      var splittedvalue1 = start.split('-');
      console.log('newDate', newsDate);

      var syear = splittedvalue1[0];
      var sdate = splittedvalue1[1];
      var smonth = splittedvalue1[2];
      var startDateNew = syear + '-' + smonth + '-' + sdate;

      //   alert(startDateNew);

      var endDate = splittedvalue[1];

      var neweDate = endDate.split('/').reverse().join('-');
      var end = neweDate.split(/\s+/).join('');


      var splittedvalue2 = end.split('-');
      console.log('newDate', neweDate);
      var eyear = splittedvalue2[0];
      var edate = splittedvalue2[1];
      var emonth = splittedvalue2[2];
      var endDateNew = eyear + '-' + emonth + '-' + edate;
      console.log('startDateNew', startDateNew);
      console.log('startDateNew', endDateNew);
      location.href = url + '?paymentId=' + paymentId + '&startDate=' + startDateNew + '&endDate=' + endDateNew;



    });

  });
</script>