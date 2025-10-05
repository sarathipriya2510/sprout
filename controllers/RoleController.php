<?php

namespace app\controllers;

use Yii;
use app\models\Customer;
use app\models\RoleSearch;

use app\modules\role\models\AuthItemSearch;
use yii\web\NotFoundHttpException;
use yii\data\ActiveDataProvider;
use yii\web\Controller;
use yii\helpers\Html;
use kartik\grid\GridView;
use kartik\export\ExportMenu;
use yii\widgets\Pjax;
use yii\helpers\ArrayHelper;
use kartik\select2\Select2;
use kartik\mpdf\Pdf;
use yii\web\View;
use yii\helpers\Url;
use yii\bootstrap\Modal;
use app\controllers\BaseController;

use app\models\AuthItem;
use app\components\MenuHelper;

/**
 * EquipmentGroupController implements the CRUD actions for EquipmentGroup model.
 */
class RoleController extends BaseController
{
  public function actionIndex()
  {
    $route = $this->route;
    $actionList = MenuHelper::getActionHelper($route);
    $visibleList = MenuHelper::getActionVisibleHelper($route);
    $getData=AuthItem::find()->where(['type' => 1])->orderby(['name'=>SORT_DESC])->asArray()->all();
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
    $model = new AuthItem();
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
    // pr($_REQUEST);
    $id = $_REQUEST['id'];
  $model = $this->findModel($id);
        $domainUrl = Yii::$app->params['domain_url'];
          return $this->renderPartial('update', [
               'model' => $model,
               'id'=>$id,
              'domainUrl'=>$domainUrl,]);
  }


  protected function findModel($id)
  {
      if (($model = AuthItem::findOne($id)) !== null) {
          return $model;
      } else {
          throw new NotFoundHttpException('The requested page does not exist.');
      }
  }

  public function actionCheckRole()
  {

    $role = $_REQUEST['role'];
    $existId = $_REQUEST['id'];
    $checkRole = [];
    if ($existId == 0) {
      $checkRole = AuthItem::find()->where(['name' => $role])->asArray()->one();
    } else {
      $checkRole = AuthItem::find()->where(['name' => $role])->andwhere(['!=', 'id', $existId])->asArray()->one();
    }
    if (!empty($checkRole)) {
      return 1;
    } else {
      return 0;
    }
  }

  public function actionDelete() {
    // pr('ff');
    $id  = $_POST["id"];
    AuthItem::deleteAll(['id'=>$id]);
    return true;
 }
 
}
