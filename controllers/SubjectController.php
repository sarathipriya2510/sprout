<?php

namespace app\controllers;

use Yii;
use yii\web\NotFoundHttpException;
use app\components\MenuHelper;
use app\models\Subject;
use yii\web\Response;
use yii\filters\AccessControl; // Add this line

/**
 * SubjectController implements the CRUD actions for Subject model.
 */
class SubjectController extends BaseController
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'actions' => ['index', 'create', 'update', 'delete', 'check-subject', 'check-subject-code'], // List allowed actions
                        'roles' => ['@'], // Requires authenticated user
                    ],
                ],
            ],
            'verbs' => [
                'class' => \yii\filters\VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $route = $this->route;
        $actionList = MenuHelper::getActionHelper($route);
        $visibleList = MenuHelper::getActionVisibleHelper($route);

        // Fetch subjects in ascending order (oldest first)
        $getData = Subject::find()->orderBy(['id' => SORT_DESC])->asArray()->all();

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
        $model = new Subject();
        return $this->renderAjax('create', [
            'domainUrl' => $domainUrl,
            'model' => $model,
        ]);
    }

    public function actionUpdate()
    {
        $id = $_REQUEST['id'];
        $model = $this->findModel($id);
        $domainUrl = Yii::$app->params['domain_url'];
        return $this->renderPartial('update', [
            'model' => $model,
            'id' => $id,
            'domainUrl' => $domainUrl,
        ]);
    }

    protected function findModel($id)
    {
        if (($model = Subject::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }


    public function actionCheckSubject()
    {
        Yii::$app->response->format = Response::FORMAT_RAW;
        $subjectName = Yii::$app->request->post('subject');
        $id = Yii::$app->request->post('id', 0); // Default to 0 if 'id' is not set

        $exists = Subject::find()
            ->where(['subject_name' => $subjectName])
            ->andWhere(['!=', 'id', $id])
            ->exists();

        return $exists ? 1 : 0;
    }

    public function actionCheckSubjectCode()
    {
        Yii::$app->response->format = Response::FORMAT_RAW;
        $subjectCode = Yii::$app->request->post('subject_code');
        $id = Yii::$app->request->post('id', 0);  // Default to 0 if 'id' is not set

        $exists = Subject::find()
            ->where(['subject_code' => $subjectCode])
            ->andWhere(['!=', 'id', $id])
            ->exists();

        return $exists ? 1 : 0;
    }

    public function actionDelete()
    {
        $id = $_POST["id"];
        Subject::deleteAll(['id' => $id]);
        return true;
    }
}