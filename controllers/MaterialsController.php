<?php

namespace app\controllers;

use Yii;
use yii\web\NotFoundHttpException;
use yii\helpers\ArrayHelper;
use app\models\Materials;
use yii\helpers\Url;
use app\components\MenuHelper;
use app\components\Helper;

/**
 * EquipmentGroupController implements the CRUD actions for EquipmentGroup model.
 */
class MaterialsController extends BaseController
{

  public function actionIndex()
  {
    $route = $this->route;
    $actionList = MenuHelper::getActionHelper($route);
    $visibleList = MenuHelper::getActionVisibleHelper($route);
    $getData = Materials::find()->orderby(['id' => SORT_DESC])->asArray()->all();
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
    $model = new Materials();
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
    if (($model = Materials::findOne($id)) !== null) {
      return $model;
    } else {
      throw new NotFoundHttpException('The requested page does not exist.');
    }
  }

  public function actionCheckMaterialName()
  {

    $materialName = $_REQUEST['materialName'];
    $existId = $_REQUEST['id'];
    $checkMaterialName = [];
    if ($existId == 0) {
      $checkMaterialName = Materials::find()->where(['material_name' => $materialName])->asArray()->one();
    } else {
      $checkMaterialName = Materials::find()->where(['material_name' => $materialName])->andwhere(['!=', 'id', $existId])->asArray()->one();
    }
    if (!empty($checkMaterialName)) {
      return 1;
    } else {
      return 0;
    }
  }

  public function actionDelete()
  {
    $id  = $_POST["id"];
    Materials::deleteAll(['id' => $id]);
    return true;
  }
}
