<?php

namespace app\controllers;

use Yii;
use yii\web\NotFoundHttpException;
use yii\helpers\ArrayHelper;
use app\models\SpecialProgramFeesCategory;
use yii\helpers\Url;
use app\components\MenuHelper;
use app\components\Helper;

/**
 * EquipmentGroupController implements the CRUD actions for EquipmentGroup model.
 */
class SpecialProgramFeesCategoryController extends BaseController
{
  public function actionIndex()
  {
    $route = $this->route;
    $actionList = MenuHelper::getActionHelper($route);
    $visibleList = MenuHelper::getActionVisibleHelper($route);
    $getData = SpecialProgramFeesCategory::find()->orderby(['id' => SORT_DESC])->asArray()->all();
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
    $model = new SpecialProgramFeesCategory();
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
      if (($model = SpecialProgramFeesCategory::findOne($id)) !== null) {
          return $model;
      } else {
          throw new NotFoundHttpException('The requested page does not exist.');
      }
  }

  public function actionCheckFeesCategory()
  {

    $feesCategory = $_REQUEST['feesCategory'];
    $existId = $_REQUEST['id'];
    $checkFeesCategory = [];
    if ($existId == 0) {
      $checkFeesCategory = SpecialProgramFeesCategory::find()->where(['fees_category' => $feesCategory])->asArray()->one();
    } else {
      $checkFeesCategory = SpecialProgramFeesCategory::find()->where(['fees_category' => $feesCategory])->andwhere(['!=', 'id', $existId])->asArray()->one();
    }
    if (!empty($checkFeesCategory)) {
      return 1;
    } else {
      return 0;
    }
  }

  public function actionDelete() {
    // pr('ff');
    $id  = $_POST["id"];
    SpecialProgramFeesCategory::deleteAll(['id'=>$id]);
    return true;
 }
 
}
