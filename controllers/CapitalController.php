<?php

namespace app\controllers;

use Yii;
use yii\web\NotFoundHttpException;
use yii\helpers\ArrayHelper;
use app\models\Capital;
use app\models\Parties;
use app\models\Transaction;
use app\models\AcademicYear;
use yii\helpers\Url;
use app\components\MenuHelper;
use app\components\DashboardHelper;
use app\components\Helper;

/**
 * EquipmentGroupController implements the CRUD actions for EquipmentGroup model.
 */
class CapitalController extends BaseController
{

  public function actionIndex()
  {
    $route = $this->route;
    $actionList = MenuHelper::getActionHelper($route);
    $visibleList = MenuHelper::getActionVisibleHelper($route);
    $academicYearId = isset($_SESSION['academicYearId']) ? $_SESSION['academicYearId'] :'';
    $currentAcademicYearInfo = AcademicYear::find()->orderby(['id' => SORT_DESC])->asArray()->one(); 
    $getData = Capital::find()->orderby(['id' => SORT_DESC])->asArray()->all();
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
    $capitalInfoContainer=[];
    foreach($getData as $capitalInfo){
        $partyId= $capitalInfo['party_id'];
        $capital[$partyId][]=isset($capitalInfo['total_amount'])? $capitalInfo['total_amount']:'';
        $capitalInfoContainer = $capital;
    }
    // pr($getData);
    $partiesList= Parties::find()->asArray()->all();
    $capitalContainer = [];
    foreach($partiesList as $value ){
      if (array_key_exists($value['id'], $capitalInfoContainer)) {
        $withdrawAmount = 0;
     $withdrawAmount = Transaction::find()->where(['type'=>2])->andwhere(['source_type'=>16])->andwhere(['party_id'=>$value['id']])->sum('total_amount');
        $capitalData['partyId']=isset($value['id'])? $value['id']:'';
        $capitalData['partyName']=isset($value['id'])? \app\components\Helper::getPartyName($value['id']):'';
        $capitalAmount = (array_sum($capitalInfoContainer[$value['id']]));
        $capitalData['capitalAmount']= $capitalAmount;
        $capitalData['withdrawAmount']= isset($withdrawAmount) ? $withdrawAmount:'';
        $capitalData['balanceAmount']= $capitalAmount-$withdrawAmount;
       $capitalContainer[] = $capitalData;
      }
    }
    return $this->render('index', [
      'domainUrl' => $domainUrl,
      'actionList' => $actionList,
      'visibleList' => $visibleList,
      'getData' => $getData,
      'capitalContainer'=>$capitalContainer,
      'permissionAccess'=>$permissionAccess,
     
    ]);
  }

  public function actionCreate()
  {
    $domainUrl = Yii::$app->params['domain_url'];
    $paymentModes = Yii::$app->params['paymentMode'];
     $companyInfo = \app\components\Helper::getCompanyInfo();
       $needPettycashTransaction = $companyInfo['need_pettycash_transaction'];
       if($needPettycashTransaction==0){
      unset($paymentModes[4],$paymentModes[5]);
    }else{
      unset($paymentModes[2]);
    }
    $partiesList= \app\components\Helper::getAllParties();
    $allBankAccountList = \app\components\Helper::getAllBankAccount();
    $totalAmount=0;
    $withdrawAmount=0;
    $balanceAmount=0;
    $model = Capital::find()->where(['party_id'=>$_REQUEST['id']])->asArray()->one();
    $totalAmount = Transaction::find()->where(['type'=>1])->andwhere(['source_type'=>5])->andwhere(['party_id'=>$_REQUEST['id']])->sum('total_amount');
    $withdrawAmount = Transaction::find()->where(['type'=>2])->andwhere(['source_type'=>16])->andwhere(['party_id'=>$_REQUEST['id']])->sum('total_amount');
    $balanceAmount = $totalAmount-$withdrawAmount;
    // pr($totalAmount);
    return $this->renderAjax(
      'create',
      [
        'domainUrl' => $domainUrl,
        'partiesList' => $partiesList,
        'model' => $model,
        'paymentModes'=>$paymentModes,
        'allBankAccountList'=>$allBankAccountList,
        'totalAmount'=>$totalAmount,
        'withdrawAmount'=>$withdrawAmount,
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
    $model = Transaction::find()->joinwith('parties')->where(['party_id'=>$id])->andwhere(['transaction_type'=>5])->orderby(['id' => SORT_DESC])->asArray()->all();
    // pr($model);
    return $this->render('transaction_details', [
      'domainUrl'=>$domainUrl,
      'model'=>$model,
      'partyName'=>$partyName
    ]);
}

  protected function findModel($id)
  {
    if (($model = Capital::findOne($id)) !== null) {
      return $model;
    } else {
      throw new NotFoundHttpException('The requested page does not exist.');
    }
  }

  public function actionDelete()
  {
    // pr('ff');
    $id  = $_POST["id"];
    Capital::deleteAll(['id' => $id]);
    Transaction::deleteAll(['loan_id' => $id]);
    return true;
  }
}
