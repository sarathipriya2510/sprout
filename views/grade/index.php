<?php

use kartik\grid\GridView;
use yii\helpers\Html;
use yii\web\View;
use yii\helpers\Url;
use yii\bootstrap\Modal;

$this->params['breadcrumbs'][] = 'Grade Names';

?>
<link href="<?php echo $domainUrl . 'web/lib/css/apps/contacts.css'; ?>" rel="stylesheet" type="text/css" />
<link href="<?php echo $domainUrl . 'web/lib/css/listview.css'; ?>" rel="stylesheet" type="text/css" />
<div class="row">
  <div class="col-md-6 text-left add-label" style="font-size: 30px">
    <i class="fa fa-language aria-hidden="true"></i> Grade Names
  </div>
  <div class="col-md-6 text-right add-label" style="padding-top: 12px">
    <?= Html::button('Add New', ['value' => Url::to('create'), 'class' => 'btn btn-success', $visibleList['create'], 'id' => 'modalButton']) ?>
  </div>
</div>

<?php

Modal::begin([
  'header' => '<h4>[New] Grade Name</h4>',
  'id' => 'modal',
  'size' => 'modal-md',
  'clientOptions' => ['backdrop' => 'static', 'keyboard' => FALSE]
]);

echo "<div id ='modalContent'><div class='loader'></div></div>";
Modal::end();
?>

<?php

Modal::begin([
  'header' => '<h4>[Edit] Grade Name</h4>',
  'id' => 'update',
  'size' => 'modal-md',
  'clientOptions' => ['backdrop' => 'static', 'keyboard' => FALSE]
]);

echo "<div id ='modalUpdate'><div class='loader'></div></div>";
Modal::end();
?>


<div class="row layout-top-spacing" id="cancel-row">
  <div class="col-xl-12 col-lg-12 col-sm-12  layout-spacing">
    <div class="widget-content widget-content-area br-6">
    <?php
if (!empty($getData)) {
    foreach ($getData  as $value) { ?>
        <div class="col-xs-12 col-sm-12 col-md-12 mt-20">

            <div class="dashboard-wrapper">
                <div class="trip-list-wrapper no-bb-last">

                    <div class="trip-list-item">

                        <div class="content">

                            <div class="GridLex-gap-20 mb-5">

                                <div class="GridLex-grid-noGutter-equalHeight GridLex-grid-middle">

                                    <div class="GridLex-col-3_sm-12_xs-12_xss-12">

                                        <div class="GridLex-inner">
                                            <h6><?php echo ucfirst($value['grade_name']) ?></h6>

                                        </div>
                                        

                                    </div>

                                    <div class="GridLex-col-3_sm-12_xs-12_xss-12">
                                        <div class="GridLex-inner">
                                            <?= Html::button('Edit', ['href' => Url::to('update?id=' . $value['id']), 'data-id' => $value['id'], 'class' => 'btn btn-success update']) ?>
                                            <?= Html::button('Delete', ['href' => Url::to('delete?id=' . $value['id']), 'class' => 'btn btn-danger delete', 'id' => 'delete', 'data-id' => $value['id']]) ?>


                                           
                                        </div>

                                    </div>



                                </div>

                            </div>

                        </div>
                    </div>

                </div>



            </div>


        </div>
    <?php }
} else { ?>
    <div class="row norecords">
        No records exist.
    </div>
<?php } ?>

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
 var url = "<?php echo $domainUrl . 'grade/'; ?>";
  var apiUrl = "<?php echo $domainUrl . 'feesmaster-api/'; ?>";
  $(document).ready(function() {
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
        url: apiUrl + 'get-grade-details',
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
        url: apiUrl + 'get-grade-details',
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
        var keyValue=key+1;
        rows = rows + '<tr>';
        rows = rows + '<td>' + keyValue + '</td>';
        rows = rows + '<td>' + value.gradeName + '</td>';
        rows = rows + '<td class="skip-export" style="width:100px; text-align:center;"data-id="' + value.id + '">';
        rows = rows + '<a class="glyphicon glyphicon-edit icons updateData" data-toggle="modal" data-target="#update"></a>';
        rows = rows + '<a class="glyphicon glyphicon-trash icons remove-item"></a>';
        rows = rows + '</td>';
        rows = rows + '</tr>';
      });



      $("tbody").html(rows);
    }

    $("body").on("click", ".delete", function() {
      var id = $(this).data("id");
      var c_obj = $(this).parents("tr");
      console.log('deleteid', id);

      swal({
        title: 'Are you sure?',
        text: "You want to delete the data!",
        showCancelButton: true,
        confirmButtonText: 'Delete',
        cancelButtonText: 'Cancel',
        padding: '2em'
      }).then(function(result) {
        console.log('first----resultyyy', result);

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
              console.log('data----------', data);
              $.blockUI({
                timeout: 1
              }); // unblock UI

              if (data.status === 'success') {
                c_obj.remove();
                swal({
                  text: data.message || "Deleted successfully!",
                  type: 'success',
                  padding: '2em'
                }).then(function(result) {
                  if (result.value) {
                    location.reload(true);
                  }
                });
              } else {
                swal({
                  text: data.message || "Something went wrong!",
                  type: 'error',
                  padding: '2em'
                });
              }
            },
            error: function(xhr, status, error) {
              console.error("AJAX error:", xhr.responseText);
              $.unblockUI();
              swal({
                title: 'Error!',
                text: "Failed to delete. Server error occurred.",
                type: 'error',
                padding: '2em'
              });
            },
            complete: function() {
              // Optional: cleanup after request is done
            }
          });
        }
      });
    });
  });
</script>
<script>
  $("body").on("click", ".update", function() {
    var id = $(this).data("id");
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
      "lengthMenu": [7, 10, 20, 50],
      "pageLength": 7
    });
  });
</script>