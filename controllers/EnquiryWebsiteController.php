<?php

namespace app\controllers;

use Yii;
use yii\web\NotFoundHttpException;
use yii\helpers\ArrayHelper;
use app\models\Enquiry;
use yii\helpers\Url;
use app\components\MenuHelper;
use app\components\Helper;
use yii\web\Controller;
/**
 * EquipmentGroupController implements the CRUD actions for EquipmentGroup model.
 */
class EnquiryWebsiteController extends Controller
{
 
public function actionCreate()
  {
    $domainUrl = Yii::$app->params['domain_url'];
    $model = new Enquiry();
    // pr($model);
    $courseNameList= \app\components\Helper::getAllGrade();
    $gradeList= \app\components\Helper::getAllGrade();
    $referenceTypeList= \app\components\Helper::getAllReferenceType();
    $enquiryStatus = Yii::$app->params['enquiryStatus'];
    $currentDate = date('d-m-Y');
   return $this->render(
      'create',
      [
        'domainUrl' => $domainUrl,
        'model' => $model,
        'gradeList'=>$gradeList,
        'referenceTypeList'=>$referenceTypeList,
        'enquiryStatus'=>$enquiryStatus,
        'courseNameList'=>$courseNameList,
        'currentDate'=>$currentDate
    ]);
  }


  
 
}
