<?php

namespace app\controllers;

use Yii;
use yii\web\NotFoundHttpException;
use yii\helpers\ArrayHelper;
use app\models\Grade;
use app\models\StudentCourses;
use yii\helpers\Url;
use app\components\MenuHelper;
use app\components\Helper;

/**
 * EquipmentGroupController implements the CRUD actions for EquipmentGroup model.
 */
class GradeController extends BaseController
{
  public function actionIndex()
  {
    $route = $this->route;
    $actionList = MenuHelper::getActionHelper($route);
    $visibleList = MenuHelper::getActionVisibleHelper($route);
    $getData = Grade::find()->orderby(['updated_on' => SORT_DESC])->asArray()->all();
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
    $model = new Grade();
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
  // pr($model);
        $domainUrl = Yii::$app->params['domain_url'];
          return $this->renderPartial('update', [
               'model' => $model,
               'id'=>$id,
              'domainUrl'=>$domainUrl,]);
  }


  protected function findModel($id)
  {
      if (($model = Grade::findOne($id)) !== null) {
          return $model;
      } else {
          throw new NotFoundHttpException('The requested page does not exist.');
      }
  }

  public function actionCheckGrade()
  {

    $grade = $_REQUEST['gradeName'];
    $existId = $_REQUEST['id'];
    $checkCourse = [];
    if ($existId == 0) {
      $checkCourse = Grade::find()->where(['grade_name' => $grade])->asArray()->one();
    } else {
      $checkCourse = Grade::find()->where(['grade_name' => $grade])->andwhere(['!=', 'id', $existId])->asArray()->one();
    }
    if (!empty($checkCourse)) {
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
    $checkSectionData = StudentCourses::find()->where(['class' => $id])->exists();

    if ($checkSectionData) {
        return [
            'status' => 'error',
            'message' => 'Cannot delete. Students are linked to this Grade.'
        ];
    }

    try {
        Grade::deleteAll(['id' => $id]);
        return [
            'status' => 'success',
            'message' => 'Grade deleted successfully.'
        ];
    } catch (\Exception $e) {
        return [
            'status' => 'error',
            'message' => 'Delete failed: ' . $e->getMessage()
        ];
    }
}
 
}
