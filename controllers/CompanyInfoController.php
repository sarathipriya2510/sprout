<?php

namespace app\controllers;

use Yii;
use yii\web\NotFoundHttpException;
use yii\helpers\ArrayHelper;
use app\models\CompanyInfo;
use yii\web\UploadedFile;
/**
 * SystemSettingsController implements the CRUD actions for SystemSettings model.
 */
class CompanyInfoController extends BaseController {
   
    public function actionUpdate() {
        $model = CompanyInfo::find()->one();
        date_default_timezone_set('Asia/Kolkata');
     
         if ($model !== null) {
            $companyLogo = $model->company_logo;
        } else {
            
    $model=new CompanyInfo();
            $companyLogo = 'default_logo.png'; // Provide a default value
        }

        if ($model && $model->load(Yii::$app->request->post())) {

        // if ($model->load(Yii::$app->request->post())) {
            $request = Yii::$app->request->post();
            // pr($request);
            $checklogo = $_FILES['CompanyInfo']['name']['company_logo'];

            if (!empty($checklogo)) {
               $invoice = UploadedFile::getInstance($model, 'company_logo');
               if ($model->company_logo = $invoice) {
                    $filename = 'lib/img/system/';
                    $filenameDoc = $filename . $model->company_logo->baseName . '_' . time() . '.' . $model->company_logo->extension;
                }
                $model->company_logo->saveAs($filenameDoc);
                $model->company_logo = $model->company_logo->baseName . '_' . time() . '.' . $model->company_logo->extension;
            } else {
                  $model->company_logo = $companyLogo;
                }
                $model->incorporation_date = date('Y-m-d', strtotime($request['CompanyInfo']['incorporation_date']));
            if (!$model->save()) {
                pr($model->getErrors());
            }
            return $this->redirect(['update']);
        } else {

            // if (!$model) {
            //     throw new NotFoundHttpException('The requested record does not exist.');
            // }


           return $this->render('update', ['model' => $model]);
        }  
    }  

 
}