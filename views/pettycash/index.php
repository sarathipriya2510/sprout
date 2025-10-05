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

$this->params['breadcrumbs'][] = 'Pettycash Transaction Activity';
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

    #detailviewButton{
        height: 30px;
        width: 100px;
        border-radius: 10px;
        background-color: #ff208b  !important;
        font-size: 13px;
        font-weight: bold;
        color: white;
        border-color: #ff208b  !important;
    }
    .widget.widget-bank {
        background: #eab718;
        border-radius: 10px;
        color: white;
    }

    .widget.widget-cash {
        background: #6c3de5;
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
    .btn-danger {
        margin-top: 30px;
    }

    .btn {
        font-weight: bold !important;
        padding: 4px 20px !important;
        line-height: 25px !important;
    }

    .search-container {
        background: #d8d5cd;
        border-radius: 10px;
        color: red;
        margin-top: 10px;

    }
    .period{
        margin-top: 2px;
    font-size: 12px;
    color: red;
    font-weight:600;
    }
    .downloadstyle{
      font-size:12px;
      font-weight:bold;

    }
</style>
<link href="<?php echo $domainUrl.'web/lib/css/main.css';?>" rel="stylesheet" type="text/css" />
<div class="row">
    <div class="col-md-6 text-left add-label" style="font-size: 25px">

        <i class="fa fa-shopping-bag" aria-hidden="true"></i> Pettycash Transaction Activity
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
                <div class="widget-title">Credit Amount</div>
                <div class="widget-subtitle"><?php echo !empty($creditAmount) ? number_format((float)$creditAmount, 2, '.', '') : '0.00'; ?></div>
            </div>

        </div>
    </div>

    <div class="col-md-3">
        <div class="widget widget-cash widget-item-icon">

            <div class="widget-item-left">
                <span class="fa fa-id-card"></span>
            </div>
            <div class="widget-data">
                <div class="widget-int num-count">&nbsp;</div>
                <div class="widget-title">Debit Amount</div>
                <div class="widget-subtitle"><?php echo !empty($debitAmount) ? number_format((float)$debitAmount, 2, '.', '') : '0.00'; ?></div>
            </div>

        </div>
    </div>

    <div class="col-md-3">
        <div class="widget widget-pettycash widget-item-icon">

            <div class="widget-item-left">
                <span class="fa fa-id-card"></span>
            </div>
            <div class="widget-data">
                <div class="widget-int num-count">&nbsp;</div>
                <div class="widget-title">Balance Amount</div>
                <div class="widget-subtitle"><?php echo !empty($balanceAmount) ? number_format((float)$balanceAmount, 2, '.', '') : '0.00'; ?></div>
            </div>

        </div>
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
            <input type="text" class="datepick" name="daterange" data-url="<?php echo Url::toRoute("index"); ?>" value="<?php echo $startDate . " - " . $endDate; ?>" style="margin-top:7px"/>

        </div>
        </div>
        <div class="col-md-3">
            <?= Html::submitButton('Search', ['class' => 'btn btn-danger btnformat searchbutton', 'id' => 'searchdate']) ?>

        </div>

     
    </div>
</div>

<div class="row">
<div class="col-md-10"></div>
<div class="col-md-2 text-right" style="padding-bottom:10px;">
<a class="downloadstyle" href="<?php echo 'export?typeId=' . $typeId .'&sDate=' . $startDate . '&eDate=' . $endDate;?>"><i id="color" class="fa fa-file-excel-o"></i> Download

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
            <?php if($typeId==1 || $typeId==0){?>
            <th>Credit</th>
            <?php } ?>
            <?php if($typeId==2 || $typeId==0){?>
            <th>Debit</th>
            <?php } ?>
            <th class="no-content">Actions</th>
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
                <?php if($typeId==1 || $typeId==0){?>
                <td><?php $res = 0;
                            if ($transactionData['Type'] == 1) {
                                $totalAmount = number_format((float)$transactionData['CreditAmount'], 2, '.', '');
                                $res =  $totalAmount ? $totalAmount : '';
                            } else {
                                $res = '';
                            }
                            echo $res ?>
                            </td>
                            <?php } ?>
                            <?php if($typeId==2 || $typeId==0){?>
                            <td><?php $res = 0;
                            if ($transactionData['Type'] == 2) {
                                $totalAmount = number_format((float)$transactionData['DebitAmount'], 2, '.', '');
                                $res =  $totalAmount ? $totalAmount : '';
                            } else {
                                $res = '';
                            }
                            echo $res ?>
                            </td>
                            <?php } ?>
                            <td data-id="<?php echo $transactionData['TransactionId']; ?>" class="skip-export" style="width:100px; text-align:center;">
                            <a class="glyphicon glyphicon-repeat icons view-item" href="<?php echo $domainUrl.'pettycash/get-pettycash-transaction-history?transactionId='.$transactionData['TransactionId'].'&typeId='.$typeId.'&partyId='.''.'&employeeId='.''.'&paymentId='.$transactionData['PaymentId'].'&startDate='.$transactionData['StartDate'].'&endDate='.$transactionData['EndDate']?>"></a>
                        </td>
              </tr>
          <?php }
          } ?>
        </tbody>

      </table>
    </div>
  </div>

</div>

<div class="modal fade" style="top:20px" id="create-payment" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-body">
        <i class="flaticon-cancel-12 close" data-dismiss="modal"></i>
        <div class="add-contact-box">
          <div class="add-contact-content">
            <form id="addContactModalTitle">
              <input type="hidden" name="id" class="edit-id">
              <div class="row">
              <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 20px;">
                    <label>Date <span class="required" style="color:red">*</span></label>
                    <i class="flaticon-user-11"></i>
                    <input id="basicFlatpickr1" value="<?php echo $currentDate ?>" name="paymentDate" class="form-control flatpickr flatpickr-input active" type="text" placeholder="Select Date..">
                    <span> &nbsp;</span>
                    <h5 class="error-msg1 hide text-danger" id="err1" style="font-size: 11px;"> </h5>
                  </div>
                </div>
              <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 20px;">
                    <label>Expense Category <span class="required" style="color:red">*</span></label>
                    <i class="flaticon-user-11"></i>
                    <select class="selectpicker show-menu-arrow" id="expense_category_id" name="expenseCategoryId" data-style="form-control" data-live-search="true">
                      <option value="">Please select </option>
                      <?php

                      foreach ($allExpenseCategoryList as $key1 => $expenseType) {

                      ?>
                        <option value="<?php echo $key1; ?>"><?php echo $expenseType; ?></option>
                      <?php } ?>
                    </select>
                    <span> &nbsp;</span>
                    <h5 class="error-msg2 hide text-danger" id="err2" style="font-size: 11px;"> </h5>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 20px;">
                    <label>Payment Mode <span class="required" style="color:red">*</span></label>
                    <i class="flaticon-user-11"></i>
                    <select class="selectpicker show-menu-arrow" id="payment_mode" name="paymentMode" data-style="form-control" data-live-search="true">
                      <option value="">Please select </option>
                      <?php

                      foreach ($paymentModeList as $key2 => $paymentMode) {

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
                <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 20px;">
                    <label>Total Amount <span class="required" style="color:red">*</span></label>
                    <i class="flaticon-user-11"></i>
                    <input type="text" id="total_amount" name="totalAmount" class="form-control" placeholder="0.00">
                    <span> &nbsp;</span>
                    <h5 class="error-msg4 hide text-danger" id="err4" style="font-size: 11px;"> </h5>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 20px;">
                    <label>Payment Reference Number</label>
                    <i class="flaticon-user-11"></i>
                    <input type="text" id="payment_reference_number" name="referenceNumber" class="form-control" placeholder="Enter Reference Number">
                    <span> &nbsp;</span>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="contact-name" style="padding-top: 20px;">
                    <label>Bank Name </label>
                    <i class="flaticon-user-11"></i>
                    <input type="text" id="bank_name" name="bankName" class="form-control" placeholder="Enter Bank Name">
                    <span> &nbsp;</span>
                  </div>
                </div>
                      </div>
                      <div class="row">
                <div class="col-md-4">
                  <div class="contact-remarks" style="padding-top: 20px;">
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

<script src="<?php echo $homeUrl ?>web/lib/js/jquery.min.js" type="text/javascript"></script>
<script>
  var url = "<?php echo $domainUrl . 'accounts/'; ?>";
  var apiUrl = "<?php echo $domainUrl . 'accounts-api/'; ?>";
  $(document).ready(function() {

    $('#basicFlatpickr1').datepicker({
      format: 'dd-mm-yyyy'
    });
    $("#expense_category_id").selectpicker({
      'noneSelectedText': 'Please select'
    });
    $("#payment_mode").selectpicker({
      'noneSelectedText': 'Please select'
    });

    $(document).on('shown.bs.modal', '.modal', function() {
      // alert("dd");
      $("#create-payment").find("input[name='totalAmount']").val('');
      $("#create-payment").find("input[name='referenceNumber']").val('');
      $("#create-payment").find("input[name='bankName']").val('');
      $("#create-payment").find("textarea[name='description']").val('');
      $('#expense_category_id').val(null).trigger('change');
      $('#payment_mode').val(null).trigger('change');
      $('.text-danger').hide();
    });
    var form_action = $("#create-payment").find("form").attr("action");
    var totalAmount = $("#create-payment").find("input[name='totalAmount']").val();
    var referenceNumber = $("#create-payment").find("input[name='referenceNumber']").val();
    var bankName = $("#create-payment").find("input[name='bankName']").val();
    var description = $("#create-payment").find("textarea[name='description']").val();

    // var page = 1;
    // var current_page = 1;
    // var total_page = 0;
    // var is_ajax_fire = 0;
    // var typeId= $('.type').val();
    // var getstartDate= $('.datepick').val();
    // var splittedvalue = getstartDate.split('-');
    // var startDate= splittedvalue[0];
    // var endDate= splittedvalue[1];
    // manageData();


    // /* manage data list */
    // function manageData() {
    //   console.log('else');
    //   $.ajax({
    //     dataType: 'json',
    //     // url: url+'api/getData.php',
    //     url: apiUrl + 'get-transaction-details',
    //     data: {
    //         page: page, typeId: typeId, startDate: startDate, endDate: endDate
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
    //     url: apiUrl + 'get-transaction-details',
    //     data: {
    //         page: page, typeId: typeId, startDate: startDate, endDate: endDate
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
    //     rows = rows + '<td>' + value.TransactionType + '</td>';
    //     rows = rows + '<td>' + value.CreditAmount + '</td>';
    //     rows = rows + '<td>' + value.DebitAmount + '</td>';
    //     rows = rows + '<td class="skip-export" style="width:100px; text-align:center;"data-id="' + value.TransactionType + '">';

    //     rows = rows + '<a class="glyphicon glyphicon-repeat icons view-item"  href="'+url+'get-transaction-history?transactionId='+value.TransactionId+'&paymentId=' + value.PaymentId +'&startDate=' + value.StartDate + '&endDate=' + value.EndDate+'" ></a>';
    //     rows = rows + '</td>';
    //     rows = rows + '</tr>';
    //   });



    //   $("tbody").html(rows);
    // }

    function validateform() {
      // alert('validation');
      console.log('validateform');
      var date = $("#basicFlatpickr1").val();
      var expenseCategoryId = $("#expense_category_id").val();
      var paymentMode = $("#payment_mode").val();
      var totalAmount = $("#create-payment").find("input[name='totalAmount']").val();
    
      $('.text-danger').show();
      if (date == '') {
        $('#err1').removeClass("hide");
        $('#err1').html("Date cannot be empty.");
        return false;
      } else {
        $('#err1').addClass("hide");
      }
      if (expenseCategoryId == '') {
        $('#err2').removeClass("hide");
        $('#err2').html("Please select expense category.");
        return false;
      } else {
        $('#err2').addClass("hide");
      }
      if (paymentMode == '') {
        $('#err3').removeClass("hide");
        $('#err3').html("Please select payment mode.");
        return false;
      } else {
        $('#err3').addClass("hide");
      }

      if (totalAmount == '') {
        $('#err4').removeClass("hide");
        $('#err4').html("Total amount cannot be empty.");
        return false;
      } else {
        $('#err4').addClass("hide");
      }

      if(totalAmount==0 || !totalAmount.match(/^[0-9]*([.,][0-9]+)?$/) ) {
        $('#err4').removeClass("hide");
        $('#err4').html("Total amount must be a number or float number.");
        return false;
    }else{
      $('#err4').addClass("hide");
        }

    }

    $(document).ready(function() {

      $("form#addContactModalTitle").on("submit", function(event) {
        // alert('ss');
        event.preventDefault();
        var validated = validateform();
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
                url: apiUrl + 'create-payment',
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
                  $("#create-payment").modal('hide');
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
        $("#searchdate").click(function(){
    var url = $('.datepick').attr('data-url');
    var typeId= $('.type').val();
    var getstartDate= $('.datepick').val();
    //console.log('getstartDate',getstartDate);
    var splittedvalue = getstartDate.split('-');
    //alert(splittedvalue);
    var startDate= splittedvalue[0];
    var splittedDate = startDate.split('-');
    console.log('splittedDate',splittedDate);
   var newsDate = startDate.split('/').reverse().join('-');
   var start= newsDate.split(/\s+/).join('');
  
   var splittedvalue1 = start.split('-');
   console.log('newDate',newsDate);
   
   var syear= splittedvalue1[0];
   var sdate= splittedvalue1[1];
   var smonth= splittedvalue1[2];
  var startDateNew= syear+'-'+smonth+'-'+sdate;

//   alert(startDateNew);
  
    var endDate= splittedvalue[1];

    var neweDate = endDate.split('/').reverse().join('-');
    var end= neweDate.split(/\s+/).join('');
  

   var splittedvalue2 = end.split('-');
   console.log('newDate',neweDate);
   var eyear= splittedvalue2[0];
   var edate= splittedvalue2[1];
   var emonth= splittedvalue2[2];
  var endDateNew= eyear+'-'+emonth+'-'+edate;
  console.log('startDateNew',startDateNew);
  console.log('startDateNew',endDateNew);
location.href = url + '?typeId=' + typeId + '&startDate=' + startDateNew +'&endDate='+endDateNew;
    

  
 });

    });
</script>
