<?php

use kartik\grid\GridView;
use yii\helpers\Html;
use yii\web\View;
use yii\helpers\Url;
use yii\bootstrap\Modal;

$this->params['breadcrumbs'][] = 'Payment';

?>
<link href="<?php echo $domainUrl . 'web/lib/css/apps/contacts.css'; ?>" rel="stylesheet" type="text/css" />
<link href="<?php echo $domainUrl . 'web/lib/css/main.css'; ?>" rel="stylesheet" type="text/css" />
<link href="<?php echo $domainUrl . 'web/lib/css/jquery.dataTables.min.css'; ?>" rel="stylesheet" type="text/css" />

<div class="row">
  <div class="col-md-6 text-left add-label" style="font-size: 30px">
    <i class="fa fa-money aria-hidden="true"></i> Payment 
  </div>
  <div class="col-md-6 text-right add-label" style="padding-top: 12px">
    <?= Html::button('Add New', ['value' => Url::to('create'), 'class' => 'btn btn-success', $visibleList['create'], 'id' => 'modalButton']) ?>
  </div>
</div>

<?php

Modal::begin([
  'header' => '<h4>[New] Payment</h4>',
  'id' => 'modal',
  'size' => 'modal-lg',
  'clientOptions' => ['backdrop' => 'static', 'keyboard' => FALSE]
]);

echo "<div id ='modalContent'><div class='loader'></div></div>";
Modal::end();
?>

<?php

Modal::begin([
  'header' => '<h4>[Edit] Fees Type</h4>',
  'id' => 'update',
  'size' => 'modal-lg',
  'clientOptions' => ['backdrop' => 'static', 'keyboard' => FALSE]
]);

echo "<div id ='modalUpdate'><div class='loader'></div></div>";
Modal::end();
?>


<div class="row layout-top-spacing" id="cancel-row">
  <div class="col-xl-12 col-lg-12 col-sm-12  layout-spacing">
    <div class="widget-content widget-content-area br-6">
      <table id="zero-config" class="table table-striped" style="width:100%">
        <thead>
          <tr>
          <th>S.No</th>
            <th>Payment Date</th>
            <th>Invoice No</th>
            <th>Student Name</th>
            <th>Paid Amount</th>
            <th class="no-content">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php
          // pr($getData);
          if (!empty($getData)) {
            foreach ($getData as $key => $paymentData) {
           ?>
              <tr>
              <td><?php echo $key+1;?></td>
                <td><?php echo date('d-m-Y', strtotime($paymentData['invoice_date']));?></td>
                <td><?php echo ucfirst($paymentData['invoice_number']) ?></td>
                <td><?php echo ucfirst($paymentData['studentmaster']['first_name']).' '.ucfirst($paymentData['studentmaster']['last_name']) ?></td>
                <td><?php echo number_format((float) $paymentData['total_amount'], 2, '.', '') ?></td>
                <td data-id="<?php echo $paymentData['id']; ?>" class="skip-export" style="width:100px; text-align:center;">
                <a class="glyphicon glyphicon-print icons print-item" href="<?php echo $domainUrl . 'payments/pdf?id=' . $paymentData['id'] ?>"></a>
                  <a class="glyphicon glyphicon-edit icons updateData hide" data-toggle="modal" data-target="#update"></a>
                  <a class="glyphicon glyphicon-trash icons remove-item hide"></a>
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
 var url = "<?php echo $domainUrl . 'payments/'; ?>";
  var apiUrl = "<?php echo $domainUrl . 'payments-api/'; ?>";
  $(document).ready(function() {

    var permissionAccess = <?=$permissionAccess?>;
    console.log('permissionaccess',permissionAccess);
    if(permissionAccess==1){
      $("#modalButton").prop("disabled", false);
    }else{
      $("#modalButton").prop("disabled", true);
    }
    
    var page = 1;
    var current_page = 1;
    var total_page = 0;
    var is_ajax_fire = 0;


    // manageData();


    /* manage data list */
    function manageData() {
      console.log('else');
      $.ajax({
        dataType: 'json',
        // url: url+'api/getData.php',
        url: apiUrl + 'get-fees-type-details',
        data: {
          page: page
        }
      }).done(function(data) {
        console.log('data', data);
        total_page = Math.ceil(data.total / 10);
        current_page = page;
        manageRow(data.data);
        is_ajax_fire = 1;


      });


    }


    /* Get Page Data*/
    function getPageData() {
      console.log('if');
      $.ajax({
        dataType: 'json',
        url: apiUrl + 'get-fees-type-details',
        data: {
          page: page
        }
      }).done(function(data) {
        manageRow(data.data);
      });
    }


    /* Add new Item table row */
    function manageRow(data) {
      var rows = '';
      var count = '';
      $.each(data, function(key, value) {

        rows = rows + '<tr>';
        rows = rows + '<td>' + count + '</td>';
        rows = rows + '<td>' + value.feesType + '</td>';
        rows = rows + '<td class="skip-export" style="width:100px; text-align:center;"data-id="' + value.id + '">';
        rows = rows + '<a class="glyphicon glyphicon-edit icons updateData" data-toggle="modal" data-target="#update"></a>';
        rows = rows + '<a class="glyphicon glyphicon-trash icons remove-item"></a>';
        rows = rows + '</td>';
        rows = rows + '</tr>';
      });



      $("tbody").html(rows);
    }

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
                text: "Fees Type Deleted Successfully!",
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
      "lengthMenu": [20, 40, 60, 80],
      "pageLength": 20

    });
  });
</script>