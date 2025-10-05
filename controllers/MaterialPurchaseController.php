<?php

namespace app\controllers;

use Yii;
use yii\web\NotFoundHttpException;
use yii\helpers\ArrayHelper;
use app\models\MaterialPurchaseMaster;
use app\models\MaterialPurchaseItems;
use yii\helpers\Url;
use app\components\MenuHelper;
use app\components\Helper;
use app\models\PurchasePayment;
use app\models\Transaction;


/**
 * EquipmentGroupController implements the CRUD actions for EquipmentGroup model.
 */
class MaterialPurchaseController extends BaseController
{

  public function actionIndex()
  {
    $route = $this->route;
    $actionList = MenuHelper::getActionHelper($route);
    $visibleList = MenuHelper::getActionVisibleHelper($route);
    $getData = MaterialPurchaseMaster::find()->orderby(['purchase_date' => SORT_DESC])->asArray()->all();
    $domainUrl = Yii::$app->params['domain_url'];
    $supplierNameList= \app\components\Helper::getAllSuppliers();
    return $this->render('index', [
      'domainUrl' => $domainUrl,
      'actionList' => $actionList,
      'visibleList' => $visibleList,
      'getData' => $getData,
      'supplierNameList'=>$supplierNameList
    ]);
  }

  public function actionCreate()
  {
    $domainUrl = Yii::$app->params['domain_url'];
    $model = new MaterialPurchaseMaster();
    $model2 = new MaterialPurchaseItems();
    $supplierNameList= \app\components\Helper::getAllSuppliers();
    $itemList= \app\components\Helper::getAllItem();
    $staffList= \app\components\Helper::getAllEmployees();
    $orderStatus = Yii::$app->params['orderStatus'];
    // pr($model);
    return $this->renderAjax(
      'create',
      [
        'domainUrl' => $domainUrl,
        'model' => $model,
        'model2'=>$model2,
        'orderStatus'=>$orderStatus,
        'supplierNameList'=>$supplierNameList,
        'itemList'=>$itemList,
      ]
    );
  }

  public function actionUpdate()
  {

    $id = $_REQUEST['id'];
    $purchaseMaster = $this->findModel($id);
    // pr($purchaseMaster);
    $supplierNameList= \app\components\Helper::getAllSuppliers();
    $itemList= \app\components\Helper::getAllItem();
    $orderStatus = Yii::$app->params['orderStatus'];
    $originalPurchaseIds = [];
    foreach ($purchaseMaster->purchaseitems as $purchaseData) {
        $originalPurchaseIds[$purchaseData['id']] = $purchaseData['id'];
    }
    $domainUrl = Yii::$app->params['domain_url'];
    return $this->renderPartial('update', [
      'purchaseMaster' => $purchaseMaster,
      'id' => $id,
      'domainUrl' => $domainUrl,
      'orderStatus'=>$orderStatus,
      'supplierNameList'=>$supplierNameList,
      'itemList'=>$itemList
    ]);
  }

  public function actionView()
  {
    $id = $_REQUEST['id'];
    $domainUrl=Yii::$app->params['domain_url'];
    $model = MaterialPurchaseMaster::find()->where(['id'=>$id])->asArray()->one();
    $getData = PurchasePayment::find()->where(['purchase_master_id'=>$id])->asArray()->all();
    $allBankAccountList = \app\components\Helper::getAllBankAccount();
    $getPurchaseItemData = MaterialPurchaseItems::find()->where(['purchase_master_id'=>$id])->asArray()->all();
    $supplierNameList= \app\components\Helper::getAllSuppliers();
    $paymentModeList = \Yii::$app->params['paymentMode'];
    $categoryList= \app\components\Helper::getAllCategory();
    $itemList= \app\components\Helper::getAllItem();
    $orderStatus = Yii::$app->params['orderStatus'];
    return $this->render('view', [
      'domainUrl'=>$domainUrl,
      'model'=>$model,
      'getData'=>$getData,
      'allBankAccountList'=>$allBankAccountList,
      'paymentModeList'=>$paymentModeList,
      'supplierNameList'=>$supplierNameList,
      'categoryList'=>$categoryList,
      'itemList'=>$itemList,
      'orderStatus'=>$orderStatus,
      'getPurchaseItemData'=>$getPurchaseItemData

      ]);

  }

  public function actionPayment($id)
  {
   
    $domainUrl = Yii::$app->params['domain_url'];
    $model = new Transaction();
   
    $paymentModeList = \Yii::$app->params['paymentMode'];
    unset($paymentModeList[2],$paymentModeList[5]);
   
   
$currentDate = date('d-m-Y');
$allBankAccountList = \app\components\Helper::getAllBankAccount();
$getCurrentCashBalance=Helper::getCurrentCashBalance();
$schoolCode = Helper::getSchoolCode();
$getpurchaseTotalAmount=MaterialPurchaseMaster::find()->joinwith('purchasepayment')->where([$schoolCode.'material_purchase_master.id'=>$id])->asArray()->one();

$getTotalAmount=$getpurchaseTotalAmount['grand_total'];
$totalPaidAmount = 0;
if(isset($getpurchaseTotalAmount['purchasepayment'])){
foreach ($getpurchaseTotalAmount['purchasepayment'] as $payment) {
    $totalPaidAmount += (float)$payment['paid_amount'];
}
}
$balanceAmount=$getTotalAmount - $totalPaidAmount;

    return $this->renderAjax(
      'payment',
      [
        'domainUrl' => $domainUrl,
        'purchaseMaster' => $model,
        'paymentModeList'=>$paymentModeList,
        'id'=>$id,
        'currentDate'=>$currentDate,
        'allBankAccountList'=>$allBankAccountList,
        'getCurrentCashBalance'=>$getCurrentCashBalance,
        'getTotalAmount'=>$getTotalAmount,
        'totalPaidAmount'=>$balanceAmount
       
      ]
    );
  }
  
  protected function findModel($id)
  {
    if (($model = MaterialPurchaseMaster::findOne($id)) !== null) {
      return $model;
    } else {
      throw new NotFoundHttpException('The requested page does not exist.');
    }
  }

  public function actionDelete()
  {
    $id  = $_POST["id"];
    MaterialPurchaseMaster::deleteAll(['id' => $id]);
    MaterialPurchaseItems::deleteAll(['purchase_master_id' => $id]);
    return true;
  }
}
