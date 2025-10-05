<?php

namespace app\controllers;

use Yii;
use yii\web\NotFoundHttpException;
use yii\helpers\ArrayHelper;
use app\models\SpecialProgramNames;
use yii\helpers\Url;
use app\components\MenuHelper;
use app\components\Helper;

/**
 * EquipmentGroupController implements the CRUD actions for EquipmentGroup model.
 */
class SpecialProgramNamesController extends BaseController
{
  public function actionIndex()
  {
    $route = $this->route;
    $actionList = MenuHelper::getActionHelper($route);
    $visibleList = MenuHelper::getActionVisibleHelper($route);
    $getData = SpecialProgramNames::find()->orderby(['id' => SORT_DESC])->asArray()->all();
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
    $model = new SpecialProgramNames();
    $category = Yii::$app->params['category'];
    // pr($model);
    return $this->renderAjax(
      'create',
      [
        'domainUrl' => $domainUrl,
        'category'=>$category,
        'model' => $model,
      ]
    );
  }

  public function actionUpdate()
  {
    // pr($_REQUEST);
    $id = $_REQUEST['id'];
  $model = $this->findModel($id);
  // pr($model);
        $domainUrl = Yii::$app->params['domain_url'];
        $category = Yii::$app->params['category'];
          return $this->renderPartial('update', [
               'model' => $model,
               'id'=>$id,
              'domainUrl'=>$domainUrl,
            'category'=>$category]);
  }


  protected function findModel($id)
  {
      if (($model = SpecialProgramNames::findOne($id)) !== null) {
          return $model;
      } else {
          throw new NotFoundHttpException('The requested page does not exist.');
      }
  }

  public function actionCheckProgramName()
  {

    $programName = $_REQUEST['programName'];
    $existId = $_REQUEST['id'];
    $checkProgramName = [];
    if ($existId == 0) {
      $checkProgramName = SpecialProgramNames::find()->where(['special_program_name' => $programName])->asArray()->one();
    } else {
      $checkProgramName = SpecialProgramNames::find()->where(['special_program_name' => $programName])->andwhere(['!=', 'id', $existId])->asArray()->one();
    }
    if (!empty($checkProgramName)) {
      return 1;
    } else {
      return 0;
    }
  }

  public function actionDelete() {
    // pr('ff');
    $id  = $_POST["id"];
    SpecialProgramNames::deleteAll(['id'=>$id]);
    return true;
 }
 
}
