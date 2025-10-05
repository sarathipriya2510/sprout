<?php

use kartik\grid\GridView;
use yii\helpers\Html;
use yii\web\View;
use yii\helpers\Url;
use yii\bootstrap\Modal;

$this->params['breadcrumbs'][] = 'Stockout';

?>
<style>
  .status{
    display: inline;
    padding: 0.2em 0.6em 0.3em;
    font-size: 75%;
    font-weight: 700;
    line-height: 1;
    color: #fff;
    text-align: center;
    white-space: nowrap;
    vertical-align: baseline;
    border-radius: 0.25em;
  }
  .updateData{
    cursor:pointer;
  }
  </style>
<link href="<?php echo $domainUrl . 'web/lib/css/apps/contacts.css'; ?>" rel="stylesheet" type="text/css" />
<link href="<?php echo $domainUrl . 'web/lib/css/main.css'; ?>" rel="stylesheet" type="text/css" />


<div class="row">
  <div class="col-md-6 text-left add-label" style="font-size: 30px">
    <i class="fa fa-address-card-o aria-hidden="true"></i> Stockout History
  </div>
  
</div>



<br>
<div class="row">
<div class="col-md-4">
                        <h3 style="text-align: left;"><span style="color: #3b3f5c !important;"> Student :</span> <?php echo $studentName?> </h1>
                    </div>
                    <div class="col-md-4">
                        <h3 style="text-align: left;"><span style="color: #3b3f5c !important;">Class : </span><?php echo $className ?></h1>
                    </div>
                  
                    <div class="col-md-4">
                        <h3 style="text-align: left;"><span style="color: #3b3f5c !important;"> Section :</span> <?php echo $sectionName?> </h1>
                    </div>
                    
                </div>
<br>
<div class="row layout-top-spacing" id="cancel-row">
  <div class="col-xl-12 col-lg-12 col-sm-12  layout-spacing">
    <div class="widget-content widget-content-area br-6">
      <table id="zero-config" class="table table-striped" style="width:100%">
        <thead>
          <tr>
            <th width="1%">S.No</th>
            <th>Stockout Date</th>
            <th>Item</th>
          
            <th>quantity</th>
            
          </tr>
        </thead>
        <tbody>
          <?php
          if (!empty($getList)) {
            foreach ($getList as $key => $admissionData) { ?>
              <tr>
                <td><?php echo $key +1;?></td>
                <td><?php echo date('d-m-Y', strtotime($admissionData['stockout_date'])) ?></td>
                <td><?php echo isset($admissionData['item_id'])? $allItemList[$admissionData['item_id']]:''; ?></td>
                <td><?php echo isset($admissionData['quantity'])?ucfirst($admissionData['quantity']):''; ?></td>
               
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
