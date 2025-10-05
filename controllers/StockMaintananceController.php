<?php

namespace app\controllers;

use Yii;
use yii\web\NotFoundHttpException;
use yii\helpers\ArrayHelper;
use app\models\StockMaintanance;
use yii\helpers\Url;
use app\components\MenuHelper;
use app\components\Helper;

/**
 * EquipmentGroupController implements the CRUD actions for EquipmentGroup model.
 */
class StockMaintananceController extends BaseController
{

  public function actionIndex()
  {
    $route = $this->route;
    $actionList = MenuHelper::getActionHelper($route);
    $visibleList = MenuHelper::getActionVisibleHelper($route);
    
    $itemId=isset($_REQUEST['itemId'])? $_REQUEST['itemId']:'';
    if($itemId ==''){

      $getData = StockMaintanance::find()->orderby(['updated_by' => SORT_DESC])->asArray()->all();
    }else{
      
      $getData = StockMaintanance::find()->where(['item_id'=>$itemId])->orderby(['updated_by' => SORT_DESC])->asArray()->all();
    }
  
    $domainUrl = Yii::$app->params['domain_url'];
    $categoryList= \app\components\Helper::getAllCategory();
    $itemList= \app\components\Helper::getAllItem();
    return $this->render('index', [
      'domainUrl' => $domainUrl,
      'actionList' => $actionList,
      'visibleList' => $visibleList,
      'getData' => $getData,
      'itemList'=>$itemList,
      'categoryList'=>$categoryList,
      'itemId'=>$itemId
    ]);
  }
 



}
