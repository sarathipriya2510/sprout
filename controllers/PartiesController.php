<?php

namespace app\controllers;

use Yii;
use yii\web\NotFoundHttpException;
use yii\helpers\ArrayHelper;
use app\models\Parties;
use yii\helpers\Url;
use app\components\MenuHelper;
use app\components\Helper;

/**
 * EquipmentGroupController implements the CRUD actions for EquipmentGroup model.
 */
class PartiesController extends BaseController
{
  public function actionIndex()
  {
    $route = $this->route;
    $actionList = MenuHelper::getActionHelper($route);
    $visibleList = MenuHelper::getActionVisibleHelper($route);
    $getData = Parties::find()->orderby(['id' => SORT_DESC])->asArray()->all();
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
    $model = new Parties();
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
      if (($model = Parties::findOne($id)) !== null) {
          return $model;
      } else {
          throw new NotFoundHttpException('The requested page does not exist.');
      }
  }

  public function actionCheckParties()
  {
    $partyName = $_REQUEST['partyName'];
    $existId = $_REQUEST['id'];
    $checkPartyName = [];
    if ($existId == 0) {
      $checkPartyName = Parties::find()->where(['party_name' => $partyName])->asArray()->one();
    } else {
      $checkPartyName = Parties::find()->where(['party_name' => $partyName])->andwhere(['!=', 'id', $existId])->asArray()->one();
    }
    if (!empty($checkPartyName)) {
      return 1;
    } else {
      return 0;
    }
  }

  public function actionCheckPhoneNumber()
  {
    $phoneNumber = $_REQUEST['phoneNumber'];
    $existId = $_REQUEST['id'];
    $checkPhoneNumber = [];
    if ($existId == 0) {
      $checkPhoneNumber = Parties::find()->where(['phone_number' => $phoneNumber])->asArray()->one();
    } else {
      $checkPhoneNumber = Parties::find()->where(['phone_number' => $phoneNumber])->andwhere(['!=', 'id', $existId])->asArray()->one();
    }
    if (!empty($checkPhoneNumber)) {
      return 1;
    } else {
      return 0;
    }
  }

  public function actionDelete() {
    // pr('ff');
    $id  = $_POST["id"];
    Parties::deleteAll(['id'=>$id]);
    return true;
 }
 
}
