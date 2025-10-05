<?php

use kartik\grid\GridView;
use yii\helpers\Html;
use yii\web\View;
use yii\helpers\Url;
use yii\bootstrap\Modal;

$this->params['breadcrumbs'][] = 'Material Purchase Order';

?>

<style>
  .modal-lg{
width: 1300px;
  }
  .paymentData{
    cursor:pointer;
  }
  .paymentDatas{
    cursor:default;
  }
  </style>
<link href="<?php echo $domainUrl . 'web/lib/css/apps/contacts.css'; ?>" rel="stylesheet" type="text/css" />
<link href="<?php echo $domainUrl . 'web/lib/css/main.css'; ?>" rel="stylesheet" type="text/css" />
<div class="row">
  <div class="col-md-6 text-left add-label" style="font-size: 30px">
    <i class="fa fa-shopping-cart aria-hidden="true"></i> Material Purchase Order
  </div>
  
  <div class="col-md-6 text-right add-label" style="padding-top: 12px">
    <?= Html::button('Add New', ['value' => Url::to('create'), 'class' => 'btn btn-success', $visibleList['create'], 'id' => 'modalButton']) ?>
  </div>
</div>

<?php

Modal::begin([
  'header' => '<h4>[New] Material Purchase</h4>',
  'id' => 'modal',
  'size' => 'modal-lg',
  'clientOptions' => ['backdrop' => 'static', 'keyboard' => FALSE]
]);

echo "<div id ='modalContent'><div class='loader'></div></div>";
Modal::end();
?>

<?php

Modal::begin([
  'header' => '<h4>[Edit] Material Purchase</h4>',
  'id' => 'update',
  'size' => 'modal-lg',
  'clientOptions' => ['backdrop' => 'static', 'keyboard' => FALSE]
]);

echo "<div id ='modalUpdate'><div class='loader'></div></div>";
Modal::end();
?>

<?php

Modal::begin([
  'header' => '<h4>[New] Payment <span id="TopUP"></span></h4>',
  'id' => 'modalPay',
  'size' => 'modal-lg',
  'clientOptions' => ['backdrop' => 'static', 'keyboard' => FALSE]
]);

echo "<div id ='modalPayment'><div class='loader'></div></div>";
Modal::end();
?>

<div class="row layout-top-spacing" id="cancel-row">
  <div class="col-xl-12 col-lg-12 col-sm-12  layout-spacing">
    <div class="widget-content widget-content-area br-6">
      <table id="zero-config" class="table table-striped" style="width:100%">
        <thead>
          <tr>
            <th width="1%">S.No</th>
            <th>Order Date</th>
            <th>Order No</th>
            <th>Supplier</th>
            <th>Total Amount</th>
            <th>Order Status</th>
            
            <th class="no-content">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php
            
          if (!empty($getData)) {
          
            foreach ($getData as $key => $purchaseData) {
           
              $orderStatus = Yii::$app->params['orderStatus'];
              ?>
              <tr>
              
                <td><?php echo $key+1;?></td>
                <td><?php echo isset($purchaseData['purchase_date']) ? date('d-m-Y', strtotime($purchaseData['purchase_date'])):'';?></td>
                <td><?php echo isset($purchaseData['receipt_number']) ? $purchaseData['receipt_number']:''; ?></td>
                <td><?php echo isset($purchaseData['supplier_id']) ? $supplierNameList[$purchaseData['supplier_id']]:''; ?></td>
                <td><span style='font-family:Arial; font-weight:bold;'>&#x20b9;</span> <?php echo isset($purchaseData['grand_total']) ? number_format((float)$purchaseData['grand_total'], 2, '.', ''):''; ?></td>
                <td><?php echo isset($purchaseData['order_status']) ? $orderStatus[$purchaseData['order_status']] :''; ?></td>
               
              <td data-id="<?php echo $purchaseData['id']; ?>" class="skip-export" style="width:100px; text-align:center;">
                  <a class="glyphicon glyphicon-edit icons updateData" data-toggle="modal" data-target="#update"></a>
                  <a class="fa fa-list icons list-item" style="font-weight:bold;" href="<?php echo $domainUrl.'material-purchase/view?id='.$purchaseData['id']?>"></a>  
                </td>
              </tr>
          <?php }
          } ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?= $this->registerJs("
    $(function(){
$('#modalButton').click(function() {
    $('#modal').modal('show')
    .find('#modalContent')
    .load($(this).attr('value'));
   
});
});

 ", View::POS_READY); ?>

<script src="<?php echo $domainUrl . 'web/lib/js/jquery.min.js' ?>" type="text/javascript"></script>
<script>
  var url = "<?php echo $domainUrl . 'material-purchase/'; ?>";
  var apiUrl = "<?php echo $domainUrl . 'stock-maintanance-api/'; ?>";
  $(document).ready(function() {
 
 
    $("body").on("click", ".remove-item", function() {
      var id = $(this).parent("td").data('id');
      var c_obj = $(this).parents("tr");
      console.log('deleteid', id);
      swal({
        title: 'Are you sure?',
        text: "You want to delete the data!",
        showCancelButton: true,
        confirmButtonText: 'Delete',
        padding: '2em'
      }).then(function(result) {
        if (result.value) {
          $.ajax({
            dataType: 'json',
            type: 'POST',
            url: url + 'delete',
            data: {
              id: id
            },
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
              c_obj.remove();
              getPageData();
              swal({
                text: "Material Name Deleted Successfully!",
                type: 'success',
                padding: '2em'
              })
            },
            complete: function() {},

          });

        }
      })

    });
  });
</script>
<script>
   $(document).ready(function () {
  $("body").on("click", ".updateData", function() {
    var id = $(this).parent("td").data('id');
    $.ajax({
      url: url + 'update',
      data: {
        'id': id
      },
      type: 'POST',
      success: function(data) {
        $('#update').modal('show');
        $('#modalUpdate').empty().append(data);
      }
    });
  });

  $("body").on("click", ".paymentData", function() {
    var id = $(this).parent("td").data('id');
    var orderNumber = $("#orderNumber"+id).val();
    var supplierName = $("#supplierName"+id).val();
    var head = ' - '+supplierName+' ( '+orderNumber+ ' ) ';
    $.ajax({
      url: url + 'payment',
      data: {
        'id': id
      },
      type: 'POST',
      success: function(data) {
        $('#modalPay').modal('show');
        $('#TopUP').html(head);
        $('#modalPayment').empty().append(data);
      }
    });
  });
  
  });
</script>
<script>
  $(document).ready(function() {
    var table = $('#zero-config').DataTable({
      "dom": "<'dt--top-section'<'row'<'col-12 col-sm-6 d-flex justify-content-sm-start justify-content-center'l><'col-12 col-sm-6 d-flex justify-content-sm-end justify-content-center mt-sm-0 mt-3'f>>>" +
        "<'table-responsive'tr>" +
        "<'dt--bottom-section d-sm-flex justify-content-sm-between text-center'<'dt--pages-count  mb-sm-0 mb-3'i><'dt--pagination'p>>",
      "oLanguage": {
        // "oPaginate": { "sPrevious": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-left"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>', "sNext": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-right"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>' },
        "sInfo": "Showing page _PAGE_ of _PAGES_",
        "sSearch": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>',
        "sSearchPlaceholder": "Search...",
        "sLengthMenu": "Results :  _MENU_",
      },
      "stripeClasses": [],
      "lengthMenu": [25, 50, 75, 100],
      "pageLength": 25
    });
  });
</script>