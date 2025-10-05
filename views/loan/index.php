<?php

use kartik\grid\GridView;
use yii\helpers\Html;
use yii\web\View;
use yii\helpers\Url;
use yii\bootstrap\Modal;
use app\models\Transaction;

$this->params['breadcrumbs'][] = 'Loan Details';

?>

<style>
  .paymentData{
cursor:pointer;
font-size: 15px;
color:blue;
  }
  </style>
<link href="<?php echo $domainUrl . 'web/lib/css/apps/contacts.css'; ?>" rel="stylesheet" type="text/css" />
<link href="<?php echo $domainUrl . 'web/lib/css/main.css'; ?>" rel="stylesheet" type="text/css" />
<div class="row">
  <div class="col-md-6 text-left add-label" style="font-size: 30px">
    <i class="fa fa-gg-circle aria-hidden="true"></i> Loan Details
  </div>
 
</div>

<?php

Modal::begin([
  'header' => '<h4>[New] Loan Repayment</h4>',
  'id' => 'modal',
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
            <th>Loan Number</th>
            <th>Party Name</th>
            <th>Loan Amount</th>
            <th>Paid Amount</th> 
            <th>Balance Amount</th> 
            <th>Repayment</th>
            <th class="no-content">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php
           $loanRepayment=0;
           $collectionAmount=0;
           $balanceAmount=0;

          if (!empty($getData)) {
            foreach ($getData as $key => $loanData) {
              if($loanData['loan_type'] ==1){
                $loanRepayment= Transaction::find()->joinwith('parties')->where(['loan_id'=>$loanData['id']])->andwhere(['type'=>2])->sum('total_amount');
              }else  if($loanData['loan_type'] ==2){
                  $collectionAmount = Transaction::find()->joinwith('parties')->where(['loan_id'=>$loanData['id']])->andwhere(['type'=>1])->sum('total_amount');
                
                }
              ?>
              <tr>
                <td><?php echo $key+1;?></td>
                <td><?php echo isset($loanData['loan_number'])? $loanData['loan_number']:''; ?></td>
                <td><?php 
                 if($loanData['loan_type'] ==1){
                  echo  isset($loanData['party_id'])? \app\components\Helper::getPartyName($loanData['party_id']). ' <br><span style=color:red;font-weight:700>Borrow</span>' :'';
                                  }else if($loanData['loan_type'] ==2){
                                   echo isset($loanData['party_id'])? \app\components\Helper::getPartyName($loanData['party_id']).'<br><span style=color:#FF8000;font-weight:700>Issued</span>' :'';
                                  }
                                  else{
                                    echo isset($loanData['party_id'])? \app\components\Helper::getPartyName($loanData['party_id']):'';
                                  }
               ?></td>
                <td><?php echo isset($loanData['total_amount'])? $loanData['total_amount']:''; ?></td>
                <td><?php 
                  if($loanData['loan_type'] ==1){
                    echo $loanRepayment; 
                    }else if($loanData['loan_type'] ==2){
                      echo $collectionAmount; 
                    }
                     ?></td>
                <td><?php 
                
                if($loanData['loan_type'] ==1){
                  echo $balanceAmount =$loanData['total_amount']- $loanRepayment; 
                  }else if($loanData['loan_type'] ==2){
                    echo $balanceAmount =$loanData['total_amount'] - $collectionAmount; 
                  }
                  ?></td>
                <td data-id="<?php echo $loanData['id']; ?>" style="width:100px; text-align:center;">
                <?php if($balanceAmount >0){?>

                <span class="fa fa-money paymentData" data-toggle="modal" data-target="#modal"></span>
                <?php }?>

                </td>
                <td data-id="<?php echo $loanData['id']; ?>" style="width:100px; text-align:center;">
                <a class="glyphicon glyphicon-repeat icons view-item" href="<?php echo $domainUrl.'loan/get-transaction-details?id='.$loanData['id']?>"></a>
                </td>
              </tr>
          <?php }
          } ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script src="<?php echo $domainUrl . 'web/lib/js/jquery.min.js' ?>" type="text/javascript"></script>
<script>
  var url = "<?php echo $domainUrl . 'loan/'; ?>";
  var apiUrl = "<?php echo $domainUrl . 'accounts-api/'; ?>";
  $(document).ready(function() {
    var permissionAccess = <?=$permissionAccess?>;
  if(permissionAccess==1){
    $(".paymentData").prop("disabled", false);
  }else{
    $(".paymentData").prop("disabled", true);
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
                text: "Loan Details Deleted Successfully!",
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
  $("body").on("click", ".paymentData", function() {
    var id = $(this).parent("td").data('id');
    $.ajax({
      url: url + 'create',
      data: {
        'id': id
      },
      type: 'POST',
      success: function(data) {
        $('#modal').modal('show');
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