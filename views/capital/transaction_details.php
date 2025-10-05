<?php


use yii\helpers\Html;
use yii\data\ActiveDataProvider;
use yii\helpers\ArrayHelper;
use yii\bootstrap\Modal;
use app\models\CourseStatusHistory;
use app\models\StudentCourses;
use app\components\Helper;
use app\components\MenuHelper;
use yii\helpers\Url;
use yii\web\View;
use app\models\CoursePayment;

$this->params['breadcrumbs'][] = ['label' => 'Capital Transaction Details', 'url' => ['index']];
$this->params['breadcrumbs'][] = $partyName;

?>

<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <i class="fa fa-handshake-o" aria-hidden="true"></i> Party Name |  <small><?php echo $partyName;?></small> </h1>
        <ul class="breadcrumb">

        </ul>    </section>
</div>
                <div class="col-xl-4 col-lg-12 col-md-6 col-sm-12 col-12 layout-spacing">
                        <div class="widget widget-table-one">
                            <div class="widget-heading">
                                <h5 class="" style="color:#ca0d3c !important;font-weight:bold;">Capital Transaction Details</h5>
                            </div>
                            <?php 
if(!empty($model)){
  foreach ($model as $key => $capitalData) {
    $paymentMode=Yii::$app->params['paymentMode'];
                                               ?>
                            <div class="widget-content">
<?php if($capitalData['type']==1){ ?>
                                <div class="transactions-list t-info">
                                    <div class="t-item">
                                        <div class="t-company-name">
                                            <div class="t-icon">
                                           
                                            </div>
                                            <div class="t-name">
                                                <h4><?php echo ucfirst($capitalData['remarks']);?><span style="font-weight:bold;color:#e7515a;"> - [<?php echo $paymentMode[$capitalData['payment_mode']];?>]</span></h4>
                                                <p class="meta-date">Date : <?php echo date('d M, Y', strtotime($capitalData['transaction_date']));?> </p>
                                            </div>
                                        </div>
                                        <div class="t-rate rate-inc">
                                            <p style="font-weight:bold;"><span>+₹ <?php echo number_format($capitalData['total_amount'], 2, '.', ',');?></span></p>
                                        </div>
                                    </div>
                                </div>
                                <?php }else{ ?>
                                <div class="transactions-list t-secondary">
                                    <div class="t-item">
                                        <div class="t-company-name">
                                            <div class="t-icon">
                                                
                                            </div>
                                            <div class="t-name">
                                            <h4><?php echo ucfirst($capitalData['remarks']);?><span style="font-weight:bold;color:#e7515a;"> - [<?php echo $paymentMode[$capitalData['payment_mode']];?>]</span></h4>
                                                <p class="meta-date">Date : <?php echo date('d M, Y', strtotime($capitalData['transaction_date']));?> </p>
                                            </div>

                                        </div>
                                        <div class="t-rate rate-dec">
                                        <p style="font-weight:bold;"><span>-₹ <?php echo number_format($capitalData['total_amount'], 2, '.', ',');?></span></p>
                                        </div>
                                    </div>
                                </div>

   <?php } ?>
   </div>
   <?php } 
   }?>
                          
                        </div>
                    </div>
                              