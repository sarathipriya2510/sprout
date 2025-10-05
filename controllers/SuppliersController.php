<?php

namespace app\controllers;

use Yii;
use yii\web\NotFoundHttpException;
use yii\helpers\ArrayHelper;
use app\models\Suppliers;
use yii\helpers\Url;
use app\components\MenuHelper;
use app\components\Helper;

/**
 * EquipmentGroupController implements the CRUD actions for EquipmentGroup model.
 */
class SuppliersController extends BaseController
{

  public function actionIndex()
  {
    $route = $this->route;
    $actionList = MenuHelper::getActionHelper($route);
    $visibleList = MenuHelper::getActionVisibleHelper($route);
    $getData = Suppliers::find()->orderby(['id' => SORT_DESC])->asArray()->all();
    $domainUrl = Yii::$app->params['domain_url'];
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
    $model = new Suppliers();
    // pr($model);
    return $this->renderAjax(
      'create',
      [
        'domainUrl' => $domainUrl,
        'model' => $model,
      ]
    );
  }

  public function actionUpdate()
  {

    $id = $_REQUEST['id'];
    $model = $this->findModel($id);
    $domainUrl = Yii::$app->params['domain_url'];
    return $this->renderPartial('update', [
      'model' => $model,
      'id' => $id,
      'domainUrl' => $domainUrl,
    ]);
  }


  protected function findModel($id)
  {
    if (($model = Suppliers::findOne($id)) !== null) {
      return $model;
    } else {
      throw new NotFoundHttpException('The requested page does not exist.');
    }
  }

  public function actionCheckSupplierName()
  {

    $supplierName = $_REQUEST['supplierName'];
    $existId = $_REQUEST['id'];
    $checkSupplierName = [];
    if ($existId == 0) {
      $checkSupplierName = Suppliers::find()->where(['supplier_name' => $supplierName])->asArray()->one();
    } else {
      $checkSupplierName = Suppliers::find()->where(['supplier_name' => $supplierName])->andwhere(['!=', 'id', $existId])->asArray()->one();
    }
    if (!empty($checkSupplierName)) {
      return 1;
    } else {
      return 0;
    }
  }

  public function actionCheckContactNumber()
  {

    $contactNumber = $_REQUEST['contactNumber'];
    $existId = $_REQUEST['id'];
    $checkContactNumber = [];
    if ($existId == 0) {
      $checkContactNumber = Suppliers::find()->where(['mobile_number' => $contactNumber])->asArray()->one();
    } else {
      $checkContactNumber = Suppliers::find()->where(['mobile_number' => $contactNumber])->andwhere(['!=', 'id', $existId])->asArray()->one();
    }
    if (!empty($checkContactNumber)) {
      return 1;
    } else {
      return 0;
    }
  }


  public function actionDelete()
  {
    $id  = $_POST["id"];
    Suppliers::deleteAll(['id' => $id]);
    return true;
  }
}
