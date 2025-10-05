<?php

namespace app\controllers;

use Yii;
use app\models\ClassTiming;
use yii\data\ActiveDataProvider;
use yii\web\Controller;
use yii\web\Response;
use yii\web\NotFoundHttpException;
use yii\web\ForbiddenHttpException;
use yii\filters\AccessControl;

class ClassTimingController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'actions' => ['index', 'create', 'create-session', 'update', 'delete', 'check-session-exists'], // Corrected action name
                        'roles' => ['@'],
                    ],
                ],
            ],
        ];
    }

    // Display all class timings
    public function actionIndex()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => ClassTiming::find(),
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }

    // Create a new class timing (Regular Form Submission)
    public function actionCreate()
    {
        $model = new ClassTiming();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Class timing created successfully.');
            return $this->redirect(['index']);
        }

        return $this->renderAjax('create', [
            'model' => $model,
        ]);
    }

    // Create a session via AJAX
    public function actionCreateSession()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!Yii::$app->request->isAjax || !Yii::$app->request->isPost) {
            return ['success' => false, 'message' => 'Invalid request type. AJAX and POST required.'];
        }

        $postData = Yii::$app->request->post();

        // CSRF validation
        if (!Yii::$app->request->validateCsrfToken($postData['_csrf'] ?? '')) {
            return ['success' => false, 'message' => 'CSRF token validation failed.'];
        }

        $model = new ClassTiming();
        if ($model->load($postData) && $model->validate()) {
            if ($model->save()) {
                return ['success' => true, 'message' => 'Class Timing added successfully.'];
            }
        }

        return ['success' => false, 'message' => 'Failed to add class timing.', 'errors' => $model->errors];
    }

    // Update an existing class timing via AJAX
    public function actionUpdate($id)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        
        $model = ClassTiming::findOne($id);

        if (!$model) {
            return ['success' => false, 'message' => 'Class timing not found.'];
        }

        if (Yii::$app->request->isAjax && Yii::$app->request->isPost) {
            if ($model->load(Yii::$app->request->post()) && $model->save()) {
                return ['success' => true, 'message' => 'Update successful!'];
            }
            return ['success' => false, 'message' => 'Update failed.', 'errors' => $model->errors];
        }

        return $this->renderAjax('update', [
            'model' => $model,
        ]);
    }

    // Delete a class timing via AJAX
    public function actionDelete()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!Yii::$app->request->isPost) {
            return ['success' => false, 'message' => 'Invalid request method. Only POST allowed.'];
        }

        $id = Yii::$app->request->post('id'); // Retrieve ID from POST request

        if (!$id) {
            return ['success' => false, 'message' => 'Missing required parameter: id'];
        }

        $model = ClassTiming::findOne($id);
        if (!$model) {
            return ['success' => false, 'message' => 'Class timing not found.'];
        }

        if ($model->delete()) {
            return ['success' => true, 'message' => 'Class timing deleted successfully.'];
        }

        return ['success' => false, 'message' => 'Failed to delete class timing.'];
    }

    // Check if session name exists
    public function actionCheckSessionExists()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $sessionName = Yii::$app->request->post('session_name', ''); // Use POST here
        // Removed unnecessary existId, since we're creating, it doesn't exist yet.

        if (empty($sessionName)) {
            return ['exists' => false]; // Return false if empty, handle on client side
        }

        $exists = ClassTiming::find()
            ->where(['session_name' => $sessionName])
            ->exists();

        return ['exists' => $exists];
    }
}