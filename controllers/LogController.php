<?php

namespace app\controllers;

use app\models\CustomErrorLog;
use Yii;
use app\models\LogSearch;
use app\models\Log;
use app\components\MenuHelper;
use app\controllers\BaseController;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use app\models\PostRequestLog;
use app\models\PostRequestLogSearch;
use app\models\CustomMobileErrorLog;
use app\models\MobileApiLog;




class LogController extends BaseController
{
    public function actionIndex()
    {
        $route = $this->route;
        $actionList = MenuHelper::getActionHelper($route);
        $visibleList = MenuHelper::getActionVisibleHelper($route);

        $searchModel = new LogSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
       // $dataProvider->pagination = ['PageSize'=>50];

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'actionList' => $actionList,
            'visibleList' => $visibleList,
        ]);
    }


    public function actionPostLogIndex()
    {
        $route = $this->route;
        $actionList = MenuHelper::getActionHelper($route);
        $visibleList = MenuHelper::getActionVisibleHelper($route);

        $searchModel = new PostRequestLogSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
       // $dataProvider->pagination = ['PageSize'=>50];

        return $this->render('post_log_index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'actionList' => $actionList,
            'visibleList' => $visibleList,
        ]);
    }

    public function actionStatus($id)
    {

        $model = CustomErrorLog::findOne($id);
        if (Yii::$app->request->isAjax && $model->load(Yii::$app->request->post())) {
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return \yii\widgets\ActiveForm::validate($model);
        }
        if ($model->load(Yii::$app->request->post())) {
            $request = Yii::$app->request->post();
            // pr($request);
            $model = CustomErrorLog::findOne($id);
            $model->status = $request['CustomErrorLog']['status'];
            $model->remarks = $request['CustomErrorLog']['remarks'];
            // pr($model);
            if (!$model->save()) {
                pr($model->getErrors());
            }

            return $this->redirect(['index']);
        } else {
            return $this->renderAjax('status', [
                'model' => $model,
            ]);
        }
    }



    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $model->delete();
        return $this->redirect(['index']);
    }
    
    protected function findModel($id)
    {
        if (($model = Log::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }

      public function actionMobileIndex()
    {
        $route = $this->route;
        $actionList = MenuHelper::getActionHelper($route);
        $visibleList = MenuHelper::getActionVisibleHelper($route);

        $searchModel = new CustomMobileErrorLog();
        $dataProvider = $searchModel->mobilesearch(Yii::$app->request->queryParams);
        // $dataProvider->pagination = ['PageSize'=>50];


        return $this->render('mobile_index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'actionList' => $actionList,
            'visibleList' => $visibleList,
        ]);
    }

     public function actionDataIndex()
    {
        $route = $this->route;
        $actionList = MenuHelper::getActionHelper($route);
        $visibleList = MenuHelper::getActionVisibleHelper($route);

        $searchModel = new MobileApiLog();
        $dataProvider = $searchModel->mobilesearch(Yii::$app->request->queryParams);
        // $dataProvider->pagination = ['PageSize'=>50];


        return $this->render('data-index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'actionList' => $actionList,
            'visibleList' => $visibleList,
        ]);
    }

    public function actionDeviceDetails()
    {
        $searchModel = new DevicesDetails();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('device_details', [
            'dataProvider' => $dataProvider,
            'searchModel' => $searchModel,

        ]);
    }

     public function actionMobileStatus($id)
    {

        $model = CustomMobileErrorLog::findOne($id);
        if (Yii::$app->request->isAjax && $model->load(Yii::$app->request->post())) {
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return \yii\widgets\ActiveForm::validate($model);
        }
        if ($model->load(Yii::$app->request->post())) {
            $request = Yii::$app->request->post();
            // pr($request);
            $model = CustomMobileErrorLog::findOne($id);
            $model->status = $request['CustomMobileErrorLog']['status'];
            $model->remarks = $request['CustomMobileErrorLog']['remarks'];
            // pr($model);
            if (!$model->save()) {
                pr($model->getErrors());
            }

            return $this->redirect(['mobile-index']);
        } else {
            return $this->renderAjax('status', [
                'model' => $model,
            ]);
        }
    }

}
