<?php
/* @var $this \yii\web\View */
/* @var $content string */

use yii\helpers\Html;
use yii\widgets\Breadcrumbs;
use app\assets\lite\AppAsset;
use yii\helpers\Url;
use app\widgets\noty\Wrapper;
use yii\widgets\Menu;
use app\components\MenuList;
use app\components\Helper;
use app\models\AcademicYear;
use kartik\select2\Select2;
use app\models\CompanyInfo;

AppAsset::register($this);

$homeUrl=Yii::$app->homeUrl;

$academicYearList = AcademicYear::find()->orderby(['id' => SORT_DESC])->asArray()->all();

$academicYearDataList = [];
foreach ($academicYearList as $academicYearData) {
   
    $academicYearDataList[$academicYearData['id']] = $academicYearData['academic_year'];
}
$getLatestAcademicYear=AcademicYear::find()->orderby(['id' => SORT_DESC])->asArray()->one();

$getLatestId=isset($getLatestAcademicYear['id']) ? $getLatestAcademicYear['id'] :'';

$academicYearId = isset($_SESSION['academicYearId']) ? $_SESSION['academicYearId'] :'';

if(empty($_SESSION['academicYearId'])){
    $_SESSION['academicYearId']=$getLatestId;
}

$getCompanyLogo=CompanyInfo::find()->one();

$companyLogo=isset($getCompanyLogo['company_logo']) ? $getCompanyLogo['company_logo']:'';
$companyName=isset($getCompanyLogo['company_name']) ? $getCompanyLogo['company_name']:'Jeyamsys Demo Server';


?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
    <head>
        <!-- META SECTION -->
        <title><?= Html::encode($this->title) ?></title>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <link rel="icon" href="<?= $homeUrl . 'web/lib/img/nidhar_icon.ico' ?>" type="image/x-icon" />

        
        <!-- <link rel="icon" href="favicon.ico" type="image/x-icon" /> -->
        <?= Html::csrfMetaTags() ?>
        <!-- END META SECTION -->

        <!-- CSS INCLUDE -->
        <?php $this->head(); ?>

        <!-- EOF CSS INCLUDE -->
    </head>
    <style>
    .x-navigation.x-navigation-horizontal > li.active > a{
        background: #4361ee !important;
    }
    .x-navigation.x-navigation-horizontal > li > a:hover{
        background: #4361ee !important;
    }
    .x-navigation li > a .fa, .x-navigation li > a .glyphicon{
        color: #fff;
    }
    .x-navigation li.xn-openable:before{
        color: #fff;
    }
</style>
    <body>
        <?php $this->beginBody() ?>

        <?php
        // echo Wrapper::widget([
        //     'layerClass' => 'lo\modules\noty\layers\Growl',
        //     'options' => [
        //         'fixed' => false,
        //         'size' => 'medium',
        //         'location' => 'tr',
        //         'delayOnHover' => true,
        //         'duration' => 3000
        //     ]
        // ]);

        ?>
        <!-- START PAGE CONTAINER -->
        <div class="page-container">
 <!-- START PAGE SIDEBAR -->
            <div class="page-sidebar">
            <?php
            $actionId = Yii::$app->controller->action->id;
            $controllerId = Yii::$app->controller->action->controller->id;
            echo Menu::widget(MenuList::getMenu($controllerId, $actionId));      
            ?>
            </div>
 <!-- END PAGE SIDEBAR -->
            <!-- PAGE CONTENT -->
            <div class="page-content">

                <!-- START X-NAVIGATION VERTICAL -->
                <ul class="x-navigation x-navigation-horizontal x-navigation-panel">
                    <!-- TOGGLE NAVIGATION -->
                    <li class="xn-icon-button">
                        <a href="#" class="x-navigation-minimize"><span class="fa fa-dedent"></span></a>
                    </li>
                    <!-- END TOGGLE NAVIGATION -->
                    <li>&nbsp;</li>
                    <li>
                        <?php if($companyLogo !=''){?>

                        
    <img src="<?php echo Yii::$app->params['domain_url']."/lib/img/system/".$companyLogo; ?>" style="height:50px;"> &nbsp;
<?php }else{?> 
    <img src="<?php echo Yii::$app->params['domain_url']."/lib/img/nidhar_logo.jpg"; ?>" style="height:50px;"> &nbsp;
    <?php }?> 
</li>


<li><span class="text-right text-bold" style="color:#e3e3e3; font-size:25px">
    <?php echo strtoupper(Helper::getCompanyInfo()['company_name'] ?? 'DEFAULT NAME'); ?>
</span></li>

<!--                    <li class="dropdown head-dpdn open pull-right" style="margin-right:25px;">&nbsp;</li>-->
                     <li class="dropdown head-dpdn open pull-right">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-expanded="true"><i class="fa fa-user"></i>
                            Welcome <?php echo ucfirst(Yii::$app->user->identity->username); ?></a>


                        <ul class="" style="width:170px; background:#6196cb;">
                                <li> <a href="javascript://" data-changepassurl="<?= Url::toRoute('changepass/index') ?>" id="change_pass" class="mb-control" ><i class="fa fa-cog"></i> Reset Password</a> </li>
<!--                                <li> <a href="#"><i class="fa fa-user"></i> Profile <?php //echo \Yii::$app->params['passwordExpiry'];?></a> </li> -->
                                <li> <a href="#" class="mb-control" data-box="#mb-signout"><span class="fa fa-sign-out"></span> Logout</a> </li>
                        </ul>
                        </li>
                        
                        <li class="dropdown  head-dpdn  open pull-right hide">
                        <a href="#"><span class="fa fa-bell hide"></span></a>
                       <?php  //if($alert_count!=0) { ?>
                        <div class="informer informer-danger"><?php //echo $alert_count;?></div> 
                       <?php //} ?>
                        <div class="panel panel-primary animated zoomIn xn-drop-left xn-panel-dragging">
                            
                            
                            
                               
                            <div class="panel-heading">
                                <h3 class="panel-title"><span class="fa fa-exclamation-triangle"></span> Notification</h3>                                
                                <div class="pull-right">
                                     <?php  //if($alert_count!=0) { ?>
                                    <span class="label label-danger"> <?php //echo $alert_count;?> new</span>
                                     <?php // } ?>
                                </div>
                            </div>
                            
                            <div class="panel-body list-group list-group-contacts scroll" style="height: 200px;">
                               
                                  <?php  //foreach($contractor_data as $key => $product){
                                                //    $project_id=$product['project_id'] ;   
                                                //    $project_name= app\models\Project::find()->where(['id'=>$project_id])->asarray()->one();
                                                           //pr($project_name['project_name']);?>
                                 <a href="<?php echo Yii::$app->params['domain_url']; ?>accounts/transaction" class="list-group-item">
                                    <div class="list-group-status status-online"></div>
                                    <span class="contacts-title"><?php  //echo $product['lpo_number'].' - '.ucfirst($project_name['project_name']) ;  ?></span>
                                     <p>Please ADD Transaction</p>
                                   
                                </a>
                               <?php //}?>
                            </div>     
                                                        
                        </div>                        
                    </li>
                        <li class="dropdown  head-dpdn  open pull-right">
                        <a class="dropdown-toggle " title="calculator" data-placement="bottom" href="#" data-toggle="dropdown"><i class="fa fa-calculator margin-right-0"></i>
                        </a>
                        <ul class="xn-drop-left calc">
                            <li class="dropdown-content">
                                <span id="inlineCalc"></span>
                            </li>
                        </ul>
                    </li>
                    <li class="dropdown head-dpdn open pull-right" style="margin-top:5px !important">
    <?php  
        echo Select2::widget([
            'name' => 'culture_topBar',
            'data' => $academicYearDataList,
            'value' => $academicYearId,
            'id' => 'academicYearId',
            'options' => [
                'placeholder' => 'Academic Year ...',  
                'autocomplete' => 'off',
                // 'disabled' => empty($academicYearId) ? true : false, // Disable when empty
            ],
        ]);   
    ?>
   
</li>




                </ul>
                <!-- END X-NAVIGATION VERTICAL -->

               

<?php if (!empty($this->title)) { ?>
                    <div class="page-title">
                        <h2>
                            <span class="fa <?= isset($this->params['title_icon']) ? $this->params['title_icon'] : '' ?>"></span>
    <?= Html::encode($this->title) ?>
                        </h2>
                    </div>
<?php } ?>

                <!-- PAGE CONTENT WRAPPER -->
                <div class="page-content-wrap">
                    <div class="row">
                        <div class="col-md-12" style="padding-left: 2px; padding-right: 12px">
                            <!-- START DEFAULT DATATABLE -->
                            <div class="panel panel-default">
                                <div class="panel-body">
                       <!-- START BREADCRUMB -->
                <?=
                Breadcrumbs::widget([
                    'links' => isset($this->params['breadcrumbs']) ? $this->params['breadcrumbs'] : [],
                ])
                ?>
                <!-- END BREADCRUMB -->
      <div id="loading">   <div class="loader"></div></div>                              
<?= $content ?>
                
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- END PAGE CONTENT WRAPPER -->
                

            </div>
            <!-- END PAGE CONTENT -->
            <div class="clearfix"></div>
            <div class="row"><div class="col-md-3">&nbsp;</div><div class="col-md-6 text-center" style="color:#8d8d8d;">Jeyamsys© Copyright <?php echo date("Y"); ?>  All Rights Reserved.</div><div class="col-md-3 text-right" style="color:#8d8d8d;"> Version v1.0.5</div></div>

        </div>
        <!-- END PAGE CONTAINER -->

<?php if (!Yii::$app->user->isGuest): ?>
            <!-- MESSAGE BOX-->
            <div class="message-box animated fadeIn" data-sound="alert" id="mb-signout">
                <div class="mb-container">
                    <div class="mb-middle">
                        <div class="mb-title"><span class="fa fa-sign-out"></span> Log <strong>Out</strong> ?</div>
                        <div class="mb-content">
                            <p>Are you sure you want to log out?</p>
                            <p>Press No if youwant to continue work. Press Yes to logout current user.</p>
                        </div>
                        <div class="mb-footer">
                            <div class="pull-right">
                                <?php
                                echo Html::beginForm(['/user/security/logout'], 'post', ['style' => 'display: inline;']);
                                echo Html::submitButton(
                                        'Yes', ['class' => 'btn btn-success btn-lg']
                                );
                                echo Html::endForm()
                                ?>
                                <button class="btn btn-default btn-lg mb-control-close">No</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- END MESSAGE BOX-->
<?php endif; ?>


        <!-- START PRELOADS -->
        <audio id="audio-alert" src="<?= Url::to('@web/') . 'lib/audio/alert.mp3'; ?>" preload="auto"></audio>
        <audio id="audio-fail" src="<?= Url::to('@web/') . 'lib/audio/fail.mp3'; ?>" preload="auto"></audio>
        <!-- END PRELOADS -->

<?php $this->endBody() ?>
<script type="text/javascript">
$(window).load(function() {
		// Animate loader off screen
		$("#loading").fadeOut("slow");
        $('#academicYearId').on('change', function() {
    // alert('ff');

var url = '<?= $homeUrl; ?>' + 'dashboard-api/set-academic-year-id';

var getAcademicYear = $(this).val();

$.ajax({
dataType: 'json',
url: url ,
data: {
    academicYearId: getAcademicYear
}
}).done(function(data) {
var newURL = window.location.protocol + "//" + window.location.host  + window.location.pathname;
location.href =newURL;

});
});
	$('#inlineCalc').calculator({layout: ['_%+-CABS','_7_8_9_/','_4_5_6_*','_1_2_3_-','_0_._=_+'], showFormula:true});
    $('.calc').click(function(e) { e.stopPropagation();});
    });

    var academic_year='<?php echo $academicYearId?>';
    if(academic_year==''){
        swal({
        text: "Academic Year Required Please Select!",
        type: 'error',
        padding: '2em'
      })
    }
</script>
    </body>
    
</html>
<?php $this->endPage() ?>
