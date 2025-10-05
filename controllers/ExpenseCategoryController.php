<?php

namespace app\controllers;

use Yii;
use yii\web\NotFoundHttpException;
use yii\helpers\ArrayHelper;
use app\models\ExpenseCategory;
use yii\helpers\Url;
use app\components\MenuHelper;
use app\components\Helper;

/**
 * EquipmentGroupController implements the CRUD actions for EquipmentGroup model.
 */
class ExpenseCategoryController extends BaseController
{
  public function actionIndex()
  {
    $route = $this->route;
    $actionList = MenuHelper::getActionHelper($route);
    $visibleList = MenuHelper::getActionVisibleHelper($route);
    $getData = ExpenseCategory::find()->orderby(['id' => SORT_DESC])->asArray()->all();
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
    $model = new ExpenseCategory();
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
      if (($model = ExpenseCategory::findOne($id)) !== null) {
          return $model;
      } else {
          throw new NotFoundHttpException('The requested page does not exist.');
      }
  }

  public function actionCheckExpenseCategory()
  {

    $expenseCategory = $_REQUEST['expenseCategory'];
    $existId = $_REQUEST['id'];
    $checkExpenseCategory = [];
    if ($existId == 0) {
      $checkExpenseCategory = ExpenseCategory::find()->where(['expense_category' => $expenseCategory])->asArray()->one();
    } else {
      $checkExpenseCategory = ExpenseCategory::find()->where(['expense_category' => $expenseCategory])->andwhere(['!=', 'id', $existId])->asArray()->one();
    }
    if (!empty($checkExpenseCategory)) {
      return 1;
    } else {
      return 0;
    }
  }

  public function actionDelete() {
    // pr('ff');
    $id  = $_POST["id"];
    ExpenseCategory::deleteAll(['id'=>$id]);
    return true;
 }
 
}
