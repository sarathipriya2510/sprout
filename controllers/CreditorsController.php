<?php

namespace app\controllers;

use Yii;
use yii\web\NotFoundHttpException;
use yii\helpers\ArrayHelper;
use app\models\Creditors;
use app\models\Parties;
use app\models\Transaction;
use app\models\AcademicYear;
use yii\helpers\Url;
use app\components\MenuHelper;
use app\components\Helper;

/**
 * EquipmentGroupController implements the CRUD actions for EquipmentGroup model.
 */
class CreditorsController extends BaseController
{
  public function actionIndex()
  {
    $route = $this->route;
    $actionList = MenuHelper::getActionHelper($route);
    $visibleList = MenuHelper::getActionVisibleHelper($route);
    $academicYearId = isset($_SESSION['academicYearId']) ? $_SESSION['academicYearId'] :'';
    $currentAcademicYearInfo = AcademicYear::find()->orderby(['id' => SORT_DESC])->asArray()->one(); 
    $getData = Creditors::find()->orderby(['id' => SORT_DESC])->asArray()->all();
    $domainUrl = Yii::$app->params['domain_url'];
    // if($academicYearId == $currentAcademicYearInfo['id']){
    //   $permissionAccess = 1;
    // }else{
    //   $permissionAccess = 0;
    // } 

    if ($currentAcademicYearInfo !== null && $academicYearId == $currentAcademicYearInfo['id']) {
      $permissionAccess = 1;
  } else {
      $permissionAccess = 0;
  }

    $creditInfoContainer=[];
    foreach($getData as $creditInfo){
        $partyId= $creditInfo['party_id'];
        $creditDetails[$partyId][]=isset($creditInfo['total_amount'])? $creditInfo['total_amount']:'';
        $creditInfoContainer = $creditDetails;
    }
    $partiesList= Parties::find()->asArray()->all();
    $creditDataContainer = [];
    foreach($partiesList as $value ){
      if (array_key_exists($value['id'], $creditInfoContainer)) {
        $creditRepaymentAmount = 0;
     $creditRepaymentAmount = Transaction::find()->where(['type'=>2])->andwhere(['source_type'=>18])->andwhere(['party_id'=>$value['id']])->sum('total_amount');
        $creditData['partyId']=isset($value['id'])? $value['id']:'';
        $creditData['partyName']=isset($value['id'])? \app\components\Helper::getPartyName($value['id']):'';
        $creditAmount = (array_sum($creditInfoContainer[$value['id']]));
        $creditData['creditAmount']= $creditAmount;
        $creditData['creditRepaymentAmount']= isset($creditRepaymentAmount) ? $creditRepaymentAmount:'';
        $creditData['balanceAmount']= $creditAmount-$creditRepaymentAmount;
       $creditDataContainer[] = $creditData;
      }
    }
    // pr($creditDataContainer);
    return $this->render('index', [
      'domainUrl' => $domainUrl,
      'actionList' => $actionList,
      'visibleList' => $visibleList, 
      'creditDataContainer'=>$creditDataContainer,
      'getData' => $getData,
      'permissionAccess'=>$permissionAccess
    ]);
  }

  public function actionCreate()
  {
    $domainUrl = Yii::$app->params['domain_url'];
    $paymentModes = Yii::$app->params['paymentMode'];
    unset($paymentModes[5]);
    // $companyInfo = \app\components\Helper::getCompanyInfo();
    //     $needPettycashTransaction = $companyInfo['need_pettycash_transaction'];
    // if($needPettycashTransaction==0){
    //   unset($paymentModes[4],$paymentModes[5]);
    // }else{
    //   unset($paymentModes[1],$paymentModes[4]);
    // }
    $partiesList= \app\components\Helper::getAllParties();
    $allBankAccountList = \app\components\Helper::getAllBankAccount();
    $totalAmount=0;
    $repaymentAmount=0;
    $balanceAmount=0;
    $model = Creditors::find()->where(['party_id'=>$_REQUEST['id']])->asArray()->one();
    $totalAmount = Creditors::find()->where(['party_id'=>$_REQUEST['id']])->sum('total_amount');
    $repaymentAmount = Transaction::find()->where(['type'=>2])->andwhere(['source_type'=>18])->andwhere(['party_id'=>$_REQUEST['id']])->sum('total_amount');
    $balanceAmount = $totalAmount-$repaymentAmount;
    return $this->renderAjax(
      'create',
      [
        'domainUrl' => $domainUrl,
        'partiesList' => $partiesList,
        'model' => $model,
        'paymentModes'=>$paymentModes,
        'allBankAccountList'=>$allBankAccountList,
        'totalAmount'=>$totalAmount,
        'repaymentAmount'=>$repaymentAmount,
        'balanceAmount'=>$balanceAmount,
         'cashBalance' => Helper::getCurrentCashBalance(),
      ]
    );
  }

  public function actionGetTransactionDetails() {
    // pr($_REQUEST);
    $id = $_REQUEST['partyId'];
    $partyName = \app\components\Helper::getPartyName($id);
    $domainUrl=Yii::$app->params['domain_url'];
    $creditTransactionInfo = Creditors::find()->where(['party_id'=>$id])->orderby(['id' => SORT_DESC])->asArray()->all();
    $model = Transaction::find()->joinwith('parties')->where(['party_id'=>$id])->andwhere(['transaction_type'=>12])->orderby(['id' => SORT_DESC])->asArray()->all();
    // pr($creditTransactionInfo);
    $totalAmount = 0;
    foreach ($creditTransactionInfo as $key1 => $value1) {
      $totalAmount = $totalAmount+$value1['total_amount'];
  }
    $paidAmount = 0;
    foreach ($model as $key => $value) {
      $paidAmount = $paidAmount+$value['total_amount'];
  }
  $balanceAmount = $totalAmount - $paidAmount;
    return $this->render('transaction_details', [
      'domainUrl'=>$domainUrl,
      'model'=>$model,
      'creditTransactionInfo'=>$creditTransactionInfo,
      'partyName'=>$partyName,
      'totalAmount'=>$totalAmount,
      'paidAmount'=>$paidAmount,
      'balanceAmount'=>$balanceAmount
    ]);
}

  public function actionDelete() {
    // pr('ff');
    $id  = $_POST["id"];
    Creditors::deleteAll(['id'=>$id]);
    return true;
 }
 
}
