<?php

namespace app\controllers;

use Yii;
use yii\web\Response;
use app\models\Subject;
use app\models\ClassTiming;

class SubjectApiController extends \yii\web\Controller
{
    public $enableCsrfValidation = false;

    public function beforeAction($action)
    {
        if ($action->id == 'create-subject' || $action->id == 'update-subject') {
            $this->enableCsrfValidation = false;
        }

        return parent::beforeAction($action);
    }

    public function actionCreateSubject()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $postData = Yii::$app->request->post();
        $subject = new Subject();
        $subject->subject_code = $postData['subject_code'] ?? null;
        $subject->subject_name = $postData['subject_name'] ?? null;

        try {
            if ($subject->validate()) {
                if ($subject->save()) {
                    $result = [
                        'msg' => "Subject created successfully",
                        'Response' => "ok",
                        'data' => $subject,
                    ];
                } else {
                    $result = [
                        'msg' => "Subject not created",
                        'Response' => "failed",
                        'errors' => $subject->getErrors(),
                    ];
                    Yii::error('Subject save failed: ' . print_r($subject->getErrors(), true), 'app');
                }
            } else {
                $result = [
                    'msg' => "Subject not created",
                    'Response' => "failed",
                    'errors' => $subject->getErrors(),
                ];
                Yii::error('Subject validation failed: ' . print_r($subject->getErrors(), true), 'app');
            }
        } catch (\Exception $e) {
            $result = [
                'Response' => "failed",
                'message' => 'Unexpected Error: ' . $e->getMessage(),
            ];
            Yii::error('Exception during subject creation: ' . $e->getMessage() . "\n" . $e->getTraceAsString(), 'app');
        }

        return $result;
    }

    public function actionUpdateSubject()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $postData = Yii::$app->request->post();

        try {
            $subject = Subject::findOne($postData['id'] ?? null);

            if (!$subject) {
                return [
                    'Response' => 'failed',
                    'message' => 'Subject not found with ID: ' . ($postData['id'] ?? 'null'),
                ];
            }

            $subject->subject_code = $postData['subject_code'] ?? $subject->subject_code;
            $subject->subject_name = $postData['subject_name'] ?? $subject->subject_name;

            if ($subject->validate()) {
                if ($subject->save()) {
                    $result = [
                        'msg' => "Subject updated successfully",
                        'Response' => "ok",
                        'data' => $subject,
                    ];
                } else {
                    $result = [
                        'msg' => "Subject not updated",
                        'Response' => "failed",
                        'errors' => $subject->getErrors(),
                    ];
                    Yii::error('Subject update failed: ' . print_r($subject->getErrors(), true), 'app');
                }
            } else {
                $result = [
                    'msg' => "Subject not updated",
                    'Response' => "failed",
                    'errors' => $subject->getErrors(),
                ];
                Yii::error('Subject update validation failed: ' . print_r($subject->getErrors(), true), 'app');
            }
        } catch (\Exception $e) {
            $result = [
                'Response' => "failed",
                'message' => 'Unexpected Error: ' . $e->getMessage(),
            ];
            Yii::error('Exception during subject update: ' . $e->getMessage() . "\n" . $e->getTraceAsString(), 'app');
        }

        return $result;
    }

    public function actionCreateClassTiming()
    {
        \Yii::$app->response->format = Response::FORMAT_JSON;
        $postData = \Yii::$app->request->post();
        $classTiming = new ClassTiming();
        $domainUrl = \Yii::$app->request->hostInfo;

        return $this->render('create', [
            'classTiming' => $classTiming,
            'domainUrl' => $domainUrl,
        ]);
    }
}