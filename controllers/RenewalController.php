<?php

namespace app\controllers;

use Yii;
use yii\web\NotFoundHttpException;
use yii\helpers\ArrayHelper;
use app\models\Renewal;
use yii\helpers\Url;
use app\components\MenuHelper;
use app\components\Helper;
use yii\web\UploadedFile;


/**
 * RenewalController implements the CRUD actions for RenewalController model.
 */
class RenewalController extends BaseController
{
  public function actionIndex()
  {
    $route = $this->route;
    $actionList = MenuHelper::getActionHelper($route);
    $visibleList = MenuHelper::getActionVisibleHelper($route);
    $getData = Renewal::find()->orderby(['id' => SORT_DESC])->asArray()->all();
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
    $model = new Renewal();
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
 
  $renewalDoc = Yii::$app->params['domain_url'] . '/uploads/renewal/' .$model['document'];
  
        $domainUrl = Yii::$app->params['domain_url'];
          return $this->renderPartial('update', [
               'model' => $model,
               'id'=>$id,
              'domainUrl'=>$domainUrl,
            'renewalDoc'=>$renewalDoc]);
  }


  protected function findModel($id)
  {
      if (($model = Renewal::findOne($id)) !== null) {
          return $model;
      } else {
          throw new NotFoundHttpException('The requested page does not exist.');
      }
  }

  public function actionCheckRenewal()
  {

    $renewal = $_REQUEST['gradeName'];
    $existId = $_REQUEST['id'];
    $checkCourse = [];
    if ($existId == 0) {
      $checkCourse = Renewal::find()->where(['document' => $renewal])->asArray()->one(); // document_name
    } else {
      $checkCourse = Renewal::find()->where(['document' => $renewal])->andwhere(['!=', 'id', $existId])->asArray()->one(); // document_name
    }
    if (!empty($checkCourse)) {
      return 1;
    } else {
      return 0;
    }
  }

  public function actionDelete() {
    // pr('ff');
    $id  = $_POST["id"];
    Renewal::deleteAll(['id'=>$id]);
    return true;
 }
 
}
