<?php

namespace app\controllers;

use Yii;
use yii\web\NotFoundHttpException;
use yii\helpers\ArrayHelper;
use app\models\FeesStructure;
use app\models\AcademicYear;
use yii\helpers\Url;
use app\components\MenuHelper;
use app\components\Helper;

/**
 * EquipmentGroupController implements the CRUD actions for EquipmentGroup model.
 */
class FeesStructureController extends BaseController
{
  public function actionIndex()
  {
    // pr($_REQUEST);
    $academicYearId = isset($_SESSION['academicYearId']) ? $_SESSION['academicYearId'] :'';
    $route = $this->route;
    $actionList = MenuHelper::getActionHelper($route);
    $visibleList = MenuHelper::getActionVisibleHelper($route);
    $selectedAcademicYear =  isset($_REQUEST['academicYear'])?$_REQUEST['academicYear']:$academicYearId;
    if(!empty($selectedAcademicYear)){
    $getData = FeesStructure::find()->where(['academic_year' => $selectedAcademicYear])->orderby(['id' => SORT_DESC])->asArray()->all();
    }else{
      $getData = FeesStructure::find()->orderby(['id' => SORT_DESC])->asArray()->all();
    }
    $domainUrl = Yii::$app->params['domain_url'];
    $academicYearList= \app\components\Helper::getAllAcademicYear();
    return $this->render('index', [
      'domainUrl' => $domainUrl,
      'actionList' => $actionList,
      'visibleList' => $visibleList, 
      'getData' => $getData,
      'academicYearList'=>$academicYearList,
      'selectedAcademicYear'=>$selectedAcademicYear,
    ]);
  }

  public function actionCreate()
  {
    $domainUrl = Yii::$app->params['domain_url'];
    $model = new FeesStructure();
    // pr($model);
    $gradeList= \app\components\Helper::getAllGrade();
    $feesTypeList= \app\components\Helper::getAllFeesType();
    $academicYearList= \app\components\Helper::getAllAcademicYear();
    $currentAcademicYearInfo=AcademicYear::find()->orderBy(['id' => SORT_DESC])->asArray()->one();
    return $this->renderAjax(
      'create',
      [
        'domainUrl' => $domainUrl,
        'model' => $model,
        'gradeList'=>$gradeList,
        'feesTypeList'=>$feesTypeList,
        'academicYearList'=>$academicYearList,
        'currentAcademicYearInfo'=>$currentAcademicYearInfo,
      ]
    );
  }

  public function actionUpdate()
  {
    // pr($_REQUEST);
    $id = $_REQUEST['id'];
  $model = $this->findModel($id);
  // pr($model);
      

  $gradeList= \app\components\Helper::getAllGrade();
  $feesTypeList= \app\components\Helper::getAllFeesType();
  $academicYearList= \app\components\Helper::getAllAcademicYear();
        $domainUrl = Yii::$app->params['domain_url'];
      
          return $this->renderPartial('update', [
               'model' => $model,
               'id'=>$id,
              'domainUrl'=>$domainUrl,
              'gradeList'=>$gradeList,
              'feesTypeList'=>$feesTypeList,
              'academicYearList'=>$academicYearList,
            ]);
  }


  protected function findModel($id)
  {
      if (($model = FeesStructure::findOne($id)) !== null) {
          return $model;
      } else {
          throw new NotFoundHttpException('The requested page does not exist.');
      }
  }

  public function actionCheckAmount()
  {
// pr($_REQUEST);
    $academicYear = $_REQUEST['academicYear'];
    $grade = $_REQUEST['grade'];
    $feesType = $_REQUEST['feesType'];
    $existId = $_REQUEST['id'];
    $checkAmount = [];
    if ($existId == 0) {
      $checkAmount = FeesStructure::find()->where(['academic_year' => $academicYear])->andwhere(['grade_id' => $grade])
      ->andwhere(['fees_type' => $feesType])->asArray()->one();
    } else {
      $checkAmount = FeesStructure::find()->where(['academic_year' => $academicYear])->andwhere(['grade_id' => $grade])
      ->andwhere(['fees_type' => $feesType])->andwhere(['!=', 'id', $existId])->asArray()->one();
    }
    if (!empty($checkAmount)) {
      return 1;
    } else {
      return 0;
    }
  }

  public function actionDelete() {
    // pr('ff');
    $id  = $_POST["id"];
    FeesStructure::deleteAll(['id'=>$id]);
    return true;
 }
 
}
