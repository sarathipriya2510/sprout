<?php

namespace app\controllers;

use Yii;
use yii\web\NotFoundHttpException;
use yii\helpers\ArrayHelper;
use app\models\BloodGroup;
use yii\helpers\Url;
use app\components\MenuHelper;
use app\components\Helper;

/**
 * EquipmentGroupController implements the CRUD actions for EquipmentGroup model.
 */
class BloodGroupController extends BaseController
{
  public function actionIndex()
  {
    $route = $this->route;
    $actionList = MenuHelper::getActionHelper($route);
    $visibleList = MenuHelper::getActionVisibleHelper($route);
    $getData = BloodGroup::find()->orderby(['id' => SORT_DESC])->asArray()->all();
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
    $model = new BloodGroup();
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
      if (($model = BloodGroup::findOne($id)) !== null) {
          return $model;
      } else {
          throw new NotFoundHttpException('The requested page does not exist.');
      }
  }

  public function actionCheckBloodGroup()
  {

    $bloodGroup = $_REQUEST['bloodGroup'];
    $existId = $_REQUEST['id'];
    $checkBloodGroup = [];
    if ($existId == 0) {
      $checkBloodGroup = BloodGroup::find()->where(['blood_group' => $bloodGroup])->asArray()->one();
    } else {
      $checkBloodGroup = BloodGroup::find()->where(['blood_group' => $bloodGroup])->andwhere(['!=', 'id', $existId])->asArray()->one();
    }
    if (!empty($checkBloodGroup)) {
      return 1;
    } else {
      return 0;
    }
  }

  public function actionDelete() {
    // pr('ff');
    $id  = $_POST["id"];
    BloodGroup::deleteAll(['id'=>$id]);
    return true;
 }
 
}
