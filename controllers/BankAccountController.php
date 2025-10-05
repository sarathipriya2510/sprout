<?php

namespace app\controllers;

use Yii;
use yii\web\NotFoundHttpException;
use yii\helpers\ArrayHelper;
use app\models\BankAccount;
use app\models\Transaction;
use yii\helpers\Url;
use app\components\MenuHelper;
use app\components\Helper;

/**
 * EquipmentGroupController implements the CRUD actions for EquipmentGroup model.
 */
class BankAccountController extends BaseController
{
  public function actionIndex()
  {
    $route = $this->route;
    $actionList = MenuHelper::getActionHelper($route);
    $visibleList = MenuHelper::getActionVisibleHelper($route);
    $getData = BankAccount::find()->where(['delete_status'=>0])->orderby(['id' => SORT_DESC])->asArray()->all();
    $domainUrl = Yii::$app->params['domain_url'];
    $academicYearId = isset($_SESSION['academicYearId']) ? $_SESSION['academicYearId'] :'';
    return $this->render('index', [
      'domainUrl' => $domainUrl,
      'actionList' => $actionList,
      'visibleList' => $visibleList, 
      'getData' => $getData
    ]);
  }

  public function actionCreate()
  {
    $domainUrl = Yii::$app->params['domain_url'];
    $model = new BankAccount();
    $academicYearId = isset($_SESSION['academicYearId']) ? $_SESSION['academicYearId'] :'';
    // pr($model);
    return $this->renderAjax(
      'create',
      [
        'domainUrl' => $domainUrl,
        'model' => $model,
        'academicYearId'=>$academicYearId,
      ]
    );
  }

  public function actionUpdate()
  {
    // pr($_REQUEST);
    $id = $_REQUEST['id'];
  $model = $this->findModel($id);
        $domainUrl = Yii::$app->params['domain_url'];
        $academicYearId = isset($_SESSION['academicYearId']) ? $_SESSION['academicYearId'] :'';
          return $this->renderPartial('update', [
               'model' => $model,
               'id'=>$id,
               'academicYearId'=>$academicYearId,
              'domainUrl'=>$domainUrl,]);
  }


  protected function findModel($id)
  {
      if (($model = BankAccount::findOne($id)) !== null) {
          return $model;
      } else {
          throw new NotFoundHttpException('The requested page does not exist.');
      }
  }

  public function actionCheckAccountNumber()
  {

    $accountNumber = $_REQUEST['accountNumber'];
    $existId = $_REQUEST['id'];
    $checkAccountNumber = [];
    if ($existId == 0) {
      $checkAccountNumber = BankAccount::find()->where(['account_number' => $accountNumber])->asArray()->one();
    } else {
      $checkAccountNumber = BankAccount::find()->where(['account_number' => $accountNumber])->andwhere(['!=', 'id', $existId])->asArray()->one();
    }
    if (!empty($checkAccountNumber)) {
      return 1;
    } else {
      return 0;
    }
  }

  public function actionDelete() {
    // pr('ff');
    $id  = $_POST["id"];

    $checkData = Transaction::find()
        ->where(['bank_id' => $id])
        ->andWhere(['!=', 'transaction_type', 8])
        ->asArray()
        ->one();
   
    if (!empty($checkData)) {
        return 1;
    } else {
     
        $bankAccount = BankAccount::findOne($id); // Use findOne() instead of asArray()->one()
        // pr($bankAccount);
       
            $bankAccount->delete_status = 1;
            
            if (!$bankAccount->save()) {
                pr($bankAccount->getErrors());
            }
            return 0;
       
    }
 }
 
}
