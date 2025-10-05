<?php
use yii\helpers\Html;
use yii\bootstrap\Modal;
$this->params['breadcrumbs'][] = ['label' => 'Material Purchase', 'url' => ['index']];
// pr($model);
$this->params['breadcrumbs'][] = ucfirst($model['receipt_number']);
Modal::begin([
  'header' => '<h4>[New] Payment</h4>',
  'id' => 'update',
  'size' => 'modal-lg',
  'clientOptions' => ['backdrop' => 'static', 'keyboard' => FALSE]
]);

echo "<div id ='modalupdate'><div class='loader'></div></div>";
Modal::end();

?>



<style>
  .feesHead {
    font-size: 23px;
    font-weight: bold;
    color: #8f8d8d !important;
    text-decoration: underline;
  }

  .courseTitle {
    font-size: 17px;
    font-weight: bold;
    color: #0e3ff1;
  }

  .table>thead>tr>th {
    text-transform: initial;
    font-weight: 600;
    background: rgba(234, 241, 255, 0.74);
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

  table {
    border-collapse: unset;
  }

  .status {
    display: inline;
    padding: 0.2em 0.6em 0.3em;
    font-size: 12px;
    font-weight: bold;
    line-height: 1;
    color: #fff;
    text-align: center;
    white-space: nowrap;
    vertical-align: baseline;
    border-radius: 0.25em;
    cursor: pointer;
  }

  .btn {
    border-radius: 6px;
  }

  .activeMonth {
    font-size: 17px;
    font-family: times new roman;
    font-weight: bold;
    color: #e91e63;
    text-align: center;
  }

  .headingData {
    padding: 5px;
    border: 5px solid #b0a4a4;
  }

  .contentData {
    padding: 5px;
    border: 5px solid #b0a4a4;
    color: black;
  }

  .heading {
    position: relative;
    font-size: 21px;
    font-weight: 600;
    color: #3b3f5c;
    margin: 6px 0px 0 0;
  }

  .studentName {
    font-size: 30px;
    font-weight: bold;
    color: #eb0b83 !important;
  }

  .btn-danger {
    background-color: #c3202a !important;
    border-color: #c3202a !important;
  }
  .nav-tabs > li > a{
    width: 400px !important;

  }
</style>

<div class="row">
    <div id="tabsAlignments" class="col-lg-12 col-12 layout-spacing">
        <div class="statbox widget box box-shadow">
            <div class="widget-header">
                <div class="row">
                    <div class="col-xl-12 col-md-12 col-sm-12 col-12">
                        <h1 class="justify-tab" style="font-weight: bold;" >Material Purchase Items Information</h1>
                    </div>
                    <div class="col-xl-12 col-md-12 col-sm-12 col-12 studentName">
                        <h2 class="studentName">Receipt Number : <?php echo ucfirst($model['receipt_number']); ?></h2>
                    </div>

                </div>
            </div>

                    <ul class="nav nav-tabs mb-3 mt-3 nav-fill" role="tablist">
                        <li class="active nav-item" id="summarytab">
                        <a class="nav-link active" id="justify-home-tab" data-toggle="tab" href="#summary" role="tab" aria-controls="justify-home" aria-selected="true"><span style="text-align:center">Overview</span></a>
             
                        <li id="quotationtab" class="nav-item">
                        <a class="nav-link" id="justify-profile-tab" data-toggle="tab" href="#quotation"  role="tab" aria-controls="justify-profile" aria-selected="false"><span style="text-align:center">Payment History</span></a>    
                        </ul>
                    <div class="tab-content">
                        <div class="tab-pane summary active" id="summary">
                        <div class="col-md-10 ">&nbsp;</div><br><br>
                        <div class="row">
                    </div>
                <div class="row">
                    <div class="col-md-4">
                        <h3 style="text-align: left;"><span style="color: #3b3f5c !important;">Supplier : </span><?php echo $supplierNameList[$model['supplier_id']] ?></h1>
                    </div>
                    <div class="col-md-1"></div>
                    <div class="col-md-3">
                        <h3 style="text-align: left;"><span style="color: #3b3f5c !important;"> Purchase Status :</span> <?php echo $orderStatus[$model['order_status']]?> </h1>
                    </div>
                    
                </div>
                        <table id="zero-config" class="table table-striped" style="width:100%">
        <thead>
          <tr>
            <th width="1%">S.No</th>
           
            <th>Item</th>
            <th>Description</th>
            <th>Quantity</th>
            <th>Price </th>
            <th>Total Amount</th>
           </tr>
        </thead>
        <tbody>
          <?php
          if (!empty($getPurchaseItemData)) {
            foreach ($getPurchaseItemData as $key => $admissionData) { ?>
              <tr>
                <td><?php echo $key +1;?></td>
                
                <td><?php echo isset($admissionData['item_id'])? $itemList[$admissionData['item_id']]:''; ?></td>
                <td><?php echo isset($admissionData['description'])? ucfirst($admissionData['description']):''; ?></td>
                <td><?php echo isset($admissionData['quantity'])? ($admissionData['quantity']):''; ?></td>
                <td> <span  class="moneysymbol">&#x20b9;</span>  <?php echo isset($admissionData['price'])?number_format((float) $admissionData['price'], 2, '.', ''):''; ?></td>
             <td> <span  class="moneysymbol">&#x20b9;</span> <?php echo isset($admissionData['total_amount'])? number_format((float) $admissionData['total_amount'], 2, '.', ''):''; ?></td>
                
              </tr>
          <?php } 
          } ?>
        </tbody>
      </table>
      <div class="row">
                  
                        <h3 style="text-align: right;"><span style="color: #3b3f5c !important;">Sub Total : </span><span  class="moneysymbol">&#x20b9;</span> <?php echo isset($model['sub_total']) ? number_format((float) $model['sub_total'], 2, '.', '') :'';?></h1>
                        <?php if($model['gst_amount']>0){?>
                        <h3 style="text-align: right;"><span style="color: #3b3f5c !important;"> GST(18%) :</span> <span  class="moneysymbol">&#x20b9;</span> <?php echo isset($model['gst_amount']) ? number_format((float) $model['gst_amount'], 2, '.', '') :'';?> </h1>
                    <?php }?>
                        <?php if($model['discount']>0){?>
                        <h3 style="text-align: right;"><span style="color: #3b3f5c !important;"> Discount :</span> <span  class="moneysymbol">&#x20b9;</span> <?php echo isset($model['discount']) ? number_format((float) $model['discount'], 2, '.', '') :'';?> </h1>
                    <?php }?>
                        <h3 style="text-align: right;"><span style="color: #3b3f5c !important;"> Grand Total : </span><span  class="moneysymbol">&#x20b9;</span><?php echo isset($model['grand_total']) ? number_format((float) $model['grand_total'], 2, '.', '') :''; ?> </h1>
                   
                </div>        
                        </div>
                        <div class="tab-pane  quotes" id="quotation">
                            <div class="box-body table-responsive">
                                <div class="panel-body ">
                                <div class="col-md-10 "></div>
                                <div class="col-md-2 text-right add-label" style="padding-top: 12px">
                                <?=
              Html::a(Yii::t('app', ' {modelClass}', [
                          'modelClass' => 'Add Payment',
                      ]), ['material-purchase/payment', 'id' => $model['id']], ['class' => 'btn btn-success','id'=>'clientupdate']);
              ?> 
    
  </div>
  <table id="zero-config" class="table table-striped" style="width:100%">
        <thead>
          <tr>
            <th width="1%">S.No</th>
            <th>Payment Date</th>
            <th>Payment Mode</th>
            <th>Payment Ref No</th>
            <th>Bank Account </th>
            <th>Description</th>
            <th>Debit</th>
            
          </tr>
        </thead>
        <tbody class="paymentdatatable">
          <?php
          if (!empty($getData)) {
            foreach ($getData as $key => $admissionData) { ?>
              <tr>
                <td><?php echo $key +1;?></td>
                <td><?php echo date('d-m-Y', strtotime($admissionData['payment_date'])) ?></td>
                <td><?php echo isset($admissionData['payment_mode'])? $paymentModeList[$admissionData['payment_mode']]:''; ?></td>
                <td><?php echo isset($admissionData['payment_ref_no'])?ucfirst($admissionData['payment_ref_no']):''; ?></td>
                <td><?php echo isset($admissionData['bank_account_id'])?$allBankAccountList[$admissionData['bank_account_id']]:''; ?></td>
              <td><?php echo isset($admissionData['description'])?ucfirst($admissionData['description']):''; ?></td>
                <td> <span  class="moneysymbol">&#x20b9;</span> <?php echo isset($admissionData['paid_amount'])? number_format((float) $admissionData['paid_amount'], 2, '.', ''):''; ?></td>
                
              </tr>
          <?php } 
          } ?>
        </tbody>
      </table>
                                </div>



                            </div>
                        </div>
                    </div>
                    <?php
$this->registerJs("$(function() {
   $('#clientupdate').click(function(e) {
     e.preventDefault();
     $('#update').modal('show').find('#modalupdate')
     .load($(this).attr('href'));
   });
   

});");
?>

                <?php
                $js = <<< JS
$(document).ready(function(){
    
   var url_parts = location.href.split('#');
        
        
    var last_segment = url_parts[url_parts.length-1];
    if(url_parts.length==2) {
        try {
            $('.nav-tabs #summarytab').removeClass('active');
            $('.tab-content #summary').removeClass('active');
            $('.tab-content #'+last_segment).addClass('active');
            $('.nav-tabs #'+last_segment+'tab').addClass('active');
         } catch (e) {
            $('.nav-tabs #summarytab').addClass('active');
         }   
    }
            
});
JS;
                $this->registerJs($js);
                ?>