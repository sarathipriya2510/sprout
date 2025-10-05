<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use app\models\TimeTable;
use yii\helpers\ArrayHelper;
use app\models\Grade;
use app\models\Section;
use app\models\Subject;
use yii\web\NotFoundHttpException;
use yii\web\Response;
use yii\filters\VerbFilter;
use app\models\TimeTableSearch; // Import the search model

class ViewTimeTableController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $searchModel = new TimeTableSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        $gradeOptions = ArrayHelper::map(Grade::find()->all(), 'id', 'name');
        $sectionOptions = ArrayHelper::map(Section::find()->all(), 'id', 'name');
        $subjectOptions = ArrayHelper::map(Subject::find()->all(), 'id', 'name');

        // **Get the actual data models from the data provider**
        $timeTableData = $dataProvider->getModels();

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'gradeOptions' => $gradeOptions,
            'sectionOptions' => $sectionOptions,
            'subjectOptions' => $subjectOptions,
            'timeTableData' => $timeTableData,  // Pass the data to the view
        ]);
    }

    public function actionCreate()
    {
        $model = new TimeTable();
        $subjectList = ArrayHelper::map(Subject::find()->all(), 'id', 'name');

        if (Yii::$app->request->isPost) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            $model->load(Yii::$app->request->post());

            if ($model->validate() && $model->save()) {
                return ['success' => true, 'message' => 'Time Table entry created successfully.'];
            } else {
                return ['success' => false, 'errors' => $model->getErrors()];
            }
        }

        return $this->renderAjax('create', [
            'model' => $model,
            'subjectList' => $subjectList,
        ]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $subjectList = ArrayHelper::map(Subject::find()->all(), 'id', 'name');

        Yii::$app->response->format = Response::FORMAT_JSON;
        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return ['success' => true, 'message' => 'Time Table entry updated successfully.'];
        }

        return $this->renderAjax('update', [
            'model' => $model,
            'subjectList' => $subjectList,
        ]);
    }

    // Added actionView
    public function actionView($id)
    {
        $model = $this->findModel($id);
        return $this->render('view', [
            'model' => $model,
        ]);
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $model->delete();

        Yii::$app->session->setFlash('success', 'Time Table entry deleted successfully.');
        return $this->redirect(['index']);
    }

    protected function findModel($id)
    {
        if (($model = TimeTable::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The    requested page does not exist.');
        
    }
}