<?php

use kartik\grid\GridView;
use yii\helpers\Html;
use yii\web\View;
use yii\helpers\Url;
use yii\bootstrap\Modal;

$this->params['breadcrumbs'][] = 'Certificate';

?>
<link href="<?php echo $domainUrl . 'web/lib/css/apps/contacts.css'; ?>" rel="stylesheet" type="text/css" />
<link href="<?php echo $domainUrl . 'web/lib/css/main.css'; ?>" rel="stylesheet" type="text/css" />
<div class="row">
  <div class="col-md-6 text-left add-label" style="font-size: 30px">
    <i class="fa fa-refresh" aria-hidden="true"></i> Certificate 
  </div>
  <div class="col-md-6 text-right add-label" style="padding-top: 12px">
    <?= Html::button('Add New', ['value' => Url::to('create'), 'class' => 'btn btn-success', $visibleList['create'], 'id' => 'modalButton']) ?>
  </div>
</div>

<?php

Modal::begin([
  'header' => '<h4>[New] Certificate</h4>',
  'id' => 'modal',
  'size' => 'modal-lg',
  'clientOptions' => ['backdrop' => 'static', 'keyboard' => FALSE]
]);

echo "<div id ='modalContent'><div class='loader'></div></div>";
Modal::end();
?>

<?php

Modal::begin([
  'header' => '<h4>[Edit] Certificate</h4>',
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
            <th width="1%">S.No</th>
            <th> Name</th>
           <th>Start Date</th>
            <th>Expiry Date</th> 
            <th class="no-content">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php
          if (!empty($getData)) {
            foreach ($getData as $key => $accountData) { ?>
              <tr>
                <td><?php echo $key+1;?></td>
                <td><?php echo ucfirst($accountData['document_name']); ?></td>
              
       <td><?php echo isset($accountData['start_date']) ?  date('d-m-Y', strtotime($accountData['start_date'])) :''; ?></td>
               
                <td><?php echo isset($accountData['expiry_date']) ? date('d-m-Y', strtotime($accountData['expiry_date'])) :''; ?></td>
                <td data-id="<?php echo $accountData['id']; ?>" class="skip-export" style="width:100px; text-align:center;">

                  <a class="glyphicon glyphicon-edit icons updateData" data-toggle="modal" data-target="#update"></a>
                  <a class="glyphicon glyphicon-trash icons remove-item"></a>
                  <a href="<?= $domainUrl . 'uploads/renewal/' . $accountData['document']; ?>" download="<?= $accountData['document']; ?>">
<button class="btn btn-primary">
        <i class="fa fa-download"></i>
    </button>
        </a>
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
  var url = "<?php echo $domainUrl . 'renewal/'; ?>";
  var apiUrl = "<?php echo $domainUrl . 'renewal-api/'; ?>";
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
             
            
                swal({
                text: "The Certificate can be deleted is complete.",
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