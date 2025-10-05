<?php

use kartik\grid\GridView;
use yii\helpers\Html;
use yii\web\View;
use yii\helpers\Url;
use yii\bootstrap\Modal;

$this->params['breadcrumbs'][] = 'Exam';

?>
<link href="<?php echo $domainUrl . 'web/lib/css/apps/contacts.css'; ?>" rel="stylesheet" type="text/css" />


<link href="<?php echo $domainUrl . 'web/lib/css/listview.css'; ?>" rel="stylesheet" type="text/css" />
<div class="row">
  <div class="col-md-6 text-left add-label" style="font-size: 30px">
    <i class="fa fa-asterisk aria-hidden=" true"></i> Exam
  </div>
  <div class="col-md-6 text-right add-label" style="padding-top: 12px">
    <?= Html::button('Add New', ['value' => Url::to('create'), 'class' => 'btn btn-success', $visibleList['create'], 'id' => 'modalButton']) ?>
  </div>
</div>

<?php

Modal::begin([
  'header' => '<h4>[New] Exam</h4>',
  'id' => 'modal',
  'size' => 'modal-md',
  'clientOptions' => ['backdrop' => 'static', 'keyboard' => FALSE]
]);

echo "<div id ='modalContent'><div class='loader'></div></div>";
Modal::end();
?>

<?php

Modal::begin([
  'header' => '<h4>[Edit] Exam</h4>',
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
                            <h6><?php echo ucfirst($value['exam']) ?></h6>

                          </div>

                          
                        </div>
                        <div class="GridLex-col-3_sm-12_xs-12_xss-12">

<div class="GridLex-inner">
  <h6><?php echo isset($value['description'])? ucfirst($value['description']) :'' ?></h6>

</div>


</div>

                        <div class="GridLex-col-3_sm-12_xs-12_xss-12">
                          <div class="GridLex-inner">
                            <?= Html::button('Edit', ['href' => Url::to('update?id=' . $value['id']), 'data-id' => $value['id'], 'class' => 'btn btn-success updateData']) ?>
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
  var url = "<?php echo $domainUrl . 'exam/'; ?>";
  var apiUrl = "<?php echo $domainUrl . 'datamaster-api/'; ?>";
  $(document).ready(function() {
    

 $("body").on("click", ".delete", function() {
      let id = $(this).data("id");
      console.log('idss', id);
      // var id = $(this).parent("td").data('id');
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
                text: "Exam Deleted Successfully!",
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
  $("body").on("click", ".updateData", function() {
    let id = $(this).data("id");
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
