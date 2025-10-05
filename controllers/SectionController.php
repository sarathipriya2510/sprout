<?php

namespace app\controllers;

use Yii;
use yii\web\NotFoundHttpException;
use yii\helpers\ArrayHelper;
use app\models\Section;
use yii\helpers\Url;
use app\components\MenuHelper;
use app\components\Helper;
use app\models\StudentCourses;

/**
 * EquipmentGroupController implements the CRUD actions for EquipmentGroup model.
 */
class SectionController extends BaseController
{
  public function actionIndex()
  {
    $route = $this->route;
    $actionList = MenuHelper::getActionHelper($route);
    $visibleList = MenuHelper::getActionVisibleHelper($route);
    $getData = Section::find()->orderby(['id' => SORT_DESC])->asArray()->all();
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
    $model = new Section();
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
      if (($model = Section::findOne($id)) !== null) {
          return $model;
      } else {
          throw new NotFoundHttpException('The requested page does not exist.');
      }
  }

  public function actionCheckSection()
  {

    $section = $_REQUEST['section'];
    $existId = $_REQUEST['id'];
    $checkSection = [];
    if ($existId == 0) {
      $checkSection = Section::find()->where(['section_name' => $section])->asArray()->one();
    } else {
      $checkSection = Section::find()->where(['section_name' => $section])->andwhere(['!=', 'id', $existId])->asArray()->one();
    }
    if (!empty($checkSection)) {
      return 1;
    } else {
      return 0;
    }
  }
 public function actionDelete()
{
    Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

    $id = Yii::$app->request->post("id");

    // Check if any student is linked to the section
    $checkSectionData = StudentCourses::find()->where(['section' => $id])->exists();

    if ($checkSectionData) {
        return [
            'status' => 'error',
            'message' => 'Cannot delete. Students are linked to this section.'
        ];
    }

    try {
        Section::deleteAll(['id' => $id]);
        return [
            'status' => 'success',
            'message' => 'Section deleted successfully.'
        ];
    } catch (\Exception $e) {
        return [
            'status' => 'error',
            'message' => 'Delete failed: ' . $e->getMessage()
        ];
    }
}

 
}
