<?php

namespace app\controllers;

use app\models\Renewal;
use yii\web\Controller;
use yii\web\Response;
use Yii;
use yii\web\UploadedFile;

class RenewalApiController extends \yii\rest\Controller
{
    public function actionCreateRenewal()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $postData = \Yii::$app->request->post();

        // Start Date & Expiry Date Conversion
        $startDate = isset($postData['start_date']) ? date('Y-m-d', strtotime($postData['start_date'])) : null;
        $expiryDate = isset($postData['expiry_date']) ? date('Y-m-d', strtotime($postData['expiry_date'])) : null;

        // Create a new model instance for each entry
        $model = new Renewal();

        // Check if File is Uploaded
        if (!empty($_FILES['document']['name'])) {
            $invoice = UploadedFile::getInstanceByName('document');

            if ($invoice) {
                $uploadPath = Yii::getAlias('@webroot') . '/uploads/renewal/';

                // Create Directory if Not Exists
                if (!is_dir($uploadPath)) {
                    mkdir($uploadPath, 0777, true);
                }

                // Generate Unique Filename
                $filenameDoc = 'uploads/renewal/' . $invoice->baseName . '_' . time() . '.' . $invoice->extension;

                // Save File
                if ($invoice->saveAs(Yii::getAlias('@webroot') . '/' . $filenameDoc)) {
                    $model->document = $invoice->baseName . '_' . time() . '.' . $invoice->extension;
                } else {
                    return [
                        "Response" => "failed",
                        "message" => "File upload failed!"
                    ];
                }
            }
        } else {
            $model->document = 'default_logo.png';
        }

        // Assign Form Data to Model
        $model->start_date = $startDate;
        $model->expiry_date = $expiryDate;
        $model->document_name = isset($postData['document_name']) ? $postData['document_name'] : '';
        // $model->reminder_days = isset($postData['reminder_days']) ? $postData['reminder_days'] : '';

        // Save Model
        try {
            if (!$model->save()) {
                return [
                    "Response" => "failed",
                    "message" => "Data not saved",
                    "errors" => $model->getErrors()
                ];
            } else {
                return [
                    "Response" => "ok",
                    "msg" => "Renewal created successfully",
                    "data" => $model
                ];
            }
        } catch (\Exception $e) {
            return [
                "Response" => "failed",
                "message" => "Unexpected Error",
                "error" => $e->getMessage()
            ];
        }
    }

    public function actionUpdateRenewal()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $postData = \Yii::$app->request->post();
        $id = isset($postData['id']) ? $postData['id'] : null;

      
        $model = Renewal::find()->where(['id' => $id])->one(); //
        // Start Date & Expiry Date Conversion
        $startDate = isset($postData['start_date']) ? date('Y-m-d', strtotime($postData['start_date'])) : null;
        $expiryDate = isset($postData['expiry_date']) ? date('Y-m-d', strtotime($postData['expiry_date'])) : null;

        if (!empty($_FILES['document']['name'])) {
            $invoice = UploadedFile::getInstanceByName('document');

            if ($invoice) {
                $uploadPath = Yii::getAlias('@webroot') . '/uploads/renewal/';

                // Create Directory if Not Exists
                if (!is_dir($uploadPath)) {
                    mkdir($uploadPath, 0777, true);
                }

                // Generate Unique Filename
                $filenameDoc = 'uploads/renewal/' . $invoice->baseName . '_' . time() . '.' . $invoice->extension;

                // Save File
                if ($invoice->saveAs(Yii::getAlias('@webroot') . '/' . $filenameDoc)) {
                    $model->document = $invoice->baseName . '_' . time() . '.' . $invoice->extension;
                } else {
                    return [
                        "Response" => "failed",
                        "message" => "File upload failed!"
                    ];
                }
            }
        } else {
            $model->document = 'default_logo.png';
        }

        // Assign Form Data to Model
        $model->start_date = $startDate;
        $model->expiry_date = $expiryDate;
        $model->document_name = isset($postData['document_name']) ? $postData['document_name'] : '';
       
        // Save Model
        try {
            if (!$model->save()) {
                return [
                    "Response" => "failed",
                    "message" => "Data not saved",
                    "errors" => $model->getErrors()
                ];
            } else {
                return [
                    "Response" => "ok",
                    "msg" => "Renewal updated successfully",
                    "data" => $model
                ];
            }
        } catch (\Exception $e) {
            return [
                "Response" => "failed",
                "message" => "Unexpected Error",
                "error" => $e->getMessage()
            ];
        }
    }
}