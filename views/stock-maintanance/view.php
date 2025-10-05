<?php
use yii\helpers\Html;
use yii\bootstrap\Modal;
use app\components\Helper;
$this->params['breadcrumbs'][] = ['label' => 'Stock History', 'url' => ['index']];



?>





<div class="row">
    <div id="tabsAlignments" class="col-lg-12 col-12 layout-spacing">
        <div class="statbox widget box box-shadow">
            <div class="widget-header">
                <div class="row">
                    <div class="col-xl-12 col-md-12 col-sm-12 col-12">
                        <h1 class="justify-tab" style="font-weight: bold;" >Material History</h1>
                    </div>
                    <div class="col-xl-12 col-md-12 col-sm-12 col-12 studentName">
                        <h2 class="studentName">Material Name : <?php echo ucfirst($materialName); ?></h2>
                    </div>

                </div>
            </div>
        
                    
            <div class="row">
                  
                    <div class="col-md-2">
                        <h3 style="text-align: right;"><span style="color: #3b3f5c !important;"> Current Quantity : </span><?php echo $currentQuantity?> </h1>
                    </div>
                      <!-- <div class="col-md-4 hide">
                        <h3 style="text-align: left;"><span style="color: #3b3f5c !important;">Total Purchased Quantity : </span><?php echo $totalPurchasedQuantity ?></h1>
                    </div>
                    <div class="col-md-1"></div>
                    <div class="col-md-3 hide">
                        <h3 style="text-align: left;"><span style="color: #3b3f5c !important;"> Total Stockout </span> <?php echo $totalStockoutQuantity?> </h1>
                    </div> -->
                </div>
                <table id="zero-config" class="table table-striped" style="width:100%">
        <thead>
          <tr>
            <th width="1%">S.No</th>
            <th>Delivered Date</th>
         
            <th>Student Name / School Name</th>
            <th>Material Name</th>
            <th>Stockout By</th>
            <!-- <th class="no-content">Actions</th> -->
          </tr>
        </thead>
        <tbody>
          <?php
          if (!empty($getData)) {
            // pr($getData);
            foreach ($getData as $key => $deliveredData) {
                // pr($deliveredData);
              $orderStatus = Yii::$app->params['orderStatus'];
             
              ?>
              <tr>
                <td><?php echo $key+1;?></td>
                <td><?php echo isset($deliveredData['studentkitmaster']['stockout_date']) ? date('d-m-Y', strtotime($deliveredData['studentkitmaster']['stockout_date'])):'';?></td>
                <td><?php 
                 $paymentModeList = \Yii::$app->params['paymentMode'];
              
echo isset($deliveredData['studentkitmaster']['student_id']) ? \app\components\Helper::getStudentName($deliveredData['studentkitmaster']['student_id']):'';
              
               ?></td>
                <td><?php echo $deliveredData['quantity']; ?></td>
                <td><?php
                 $usersList = Helper::getAlluserList();

                echo isset($deliveredData['created_by'])? $usersList[$deliveredData['created_by']]:''; ?></td>
              
              </tr>
          <?php }
          } ?>
        </tbody>
      </table>
                