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

$this->params['breadcrumbs'][] = ['label' => 'Loan Transaction Details', 'url' => ['index']];
$this->params['breadcrumbs'][] = $loanInfo['loan_number'];

?>

<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <i class="fa fa-gg-circle" aria-hidden="true"></i> Loan Number |  <small><?php echo $loanInfo['loan_number'].' ('.\app\components\Helper::getPartyName($loanInfo['party_id']).')';?></small> </h1>
        <ul class="breadcrumb">

        </ul>    </section>
</div>
                <div class="col-xl-4 col-lg-12 col-md-6 col-sm-12 col-12 layout-spacing">
                        <div class="widget widget-table-one">
                            <div class="widget-heading">
                                <h5 class="" style="color:#ca0d3c !important;font-weight:bold;">Loan Transaction Details</h5>
                            </div>


                            <div class="row">
            <div class="col-md-4">
                <div class="widget widget-info widget-padding-sm">
                    <div class="owl-carousel owl-theme" id="owl-example" style="opacity: 1; display: block;">
                        <div class="owl-wrapper-outer">
                            <div class="owl-wrapper" style="width: 1452px; left: 0px; display: block; transition: all 1000ms ease; transform: translate3d(0px, 0px, 0px);">
                                <div class="owl-item" style="width: 242px;">
                                    <div>
                                        <div class="widget-title">Total Amount</div>
                                        <div class="widget-subtitle"><?php echo  number_format($totalAmount, 2, '.', ',');   ?></div>
                                        <!-- <div class="widget-int"></div> -->
                                    </div>
                                </div>
                            </div>
                        </div>


                    </div>

                </div>


            </div>
            <div class="col-md-4">
                <div class="widget widget-info widget-padding-sm">
                    <div class="owl-carousel owl-theme" id="owl-example" style="opacity: 1; display: block;">
                        <div class="owl-wrapper-outer">
                            <div class="owl-wrapper" style="width: 1452px; left: 0px; display: block; transition: all 1000ms ease; transform: translate3d(0px, 0px, 0px);">
                                <div class="owl-item" style="width: 242px;">
                                    <div>
                                        <div class="widget-title">Loan Repayment</div>
                                        <div class="widget-subtitle"><?php echo  number_format($loanRepayment, 2, '.', ',');   ?></div>
                                        <!-- <div class="widget-int"></div> -->
                                    </div>
                                </div>
                            </div>
                        </div>


                    </div>

                </div>
            </div>

            <div class="col-md-4">
                <div class="widget widget-info widget-padding-sm">
                    <div class="owl-carousel owl-theme" id="owl-example" style="opacity: 1; display: block;">
                        <div class="owl-wrapper-outer">
                            <div class="owl-wrapper" style="width: 1400px; left: 0px; display: block; transition: all 1000ms ease; transform: translate3d(0px, 0px, 0px);">
                                <div class="owl-item" style="width: 242px;">
                                    <div>
                                        <div class="widget-title" id="test">Balance Amount</div>
                                        <div class="widget-subtitle " id="profit"><?php echo number_format($balanceAmount, 2, '.', ',');   ?></div>
                                        <div class="widget-int"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>


            </div>
        </div>
        


                            <?php 
if(!empty($model)){
  foreach ($model as $key => $loanData) {
    $paymentMode=Yii::$app->params['paymentMode'];
                                               ?>
                            <div class="widget-content">
<?php if($loanData['type']==1){ ?>
                                <div class="transactions-list t-info">
                                    <div class="t-item">
                                        <div class="t-company-name">
                                            <div class="t-icon">
                                           
                                            </div>
                                            <div class="t-name">
                                                <h4><?php echo ucfirst($loanData['remarks']);?><span style="font-weight:bold;color:#e7515a;"> - [<?php echo $paymentMode[$loanData['payment_mode']];?>]</span></h4>
                                                <p class="meta-date">Date : <?php echo date('d M, Y', strtotime($loanData['transaction_date']));?> </p>
                                            </div>
                                        </div>
                                        <div class="t-rate rate-inc">
                                            <p style="font-weight:bold;"><span>+₹ <?php echo number_format($loanData['total_amount'], 2, '.', ',');?></span></p>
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
                                            <h4><?php echo ucfirst($loanData['remarks']);?><span style="font-weight:bold;color:#e7515a;"> - [<?php echo $paymentMode[$loanData['payment_mode']];?>]</span></h4>
                                                <p class="meta-date">Date : <?php echo date('d M, Y', strtotime($loanData['transaction_date']));?> </p>
                                            </div>

                                        </div>
                                        <div class="t-rate rate-dec">
                                        <p style="font-weight:bold;"><span>-₹ <?php echo number_format($loanData['total_amount'], 2, '.', ',');?></span></p>
                                        </div>
                                    </div>
                                </div>

   <?php } ?>
   </div>
   <?php } 
   }?>
                          
                        </div>
                    </div>
                              