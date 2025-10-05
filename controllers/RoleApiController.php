<?php

namespace app\controllers;
use app\models\AuthItem;
use app\models\Employee;
use app\models\AuthAssignment;

use Yii;

class RoleApiController extends \yii\rest\Controller
{

  

    public function actionGetRole()
            {
                \Yii::$app->response->format = \yii\web\Response:: FORMAT_JSON;
                 $getData = \yii::$app->request->Get();
                 $getRoleData=AuthItem::find()->where(['type' => 1])->orderby(['name'=>SORT_DESC])->asArray()->all();
                   
                    $roleList=[];
                     foreach($getRoleData as $roleData){
                         $roleDataList=[];
                         $roleDataList['name']=isset($roleData['name'])? ucfirst($roleData['name']):'';
                         $roleDataList['description']= isset($roleData['description'])? $roleData['description']:'';
                         $roleList[]=$roleDataList;
                     }
                     try{
                        if (!empty($roleList)) {
                            
                            $result['Response'] = "Success";
                            $result['code'] = 200;
                            $result['msg'] ="Get Roles Successfully";
                            $result['data'] = $roleList;
                            
                        } else {
                            $result['Response'] = "Failed";
                            $result['code'] = 401;
                            $result['data'] = "No Role Exist";
                
                        }
                    }
                    catch (\Exception $e) {
                        $result['Response'] = "Failed";
                        $result['code'] = 401;
                         $result['message'] = 'Unexpected Error';
                         pr($e);
                       
                    }
                    echo json_encode($result);
                        die();
                        
    
            }

        
        public function actionCreateRole()
        {
            \Yii::$app->response->format = \yii\web\Response:: FORMAT_JSON;
         
            $postData = \yii::$app->request->post();
            $model = new AuthItem();
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            $model->name=$postData['role'];
            $model->description=$postData['description'];
            $model->type=1;
          
         try {
            if (!$model->save()) {
                pr($model->getErrors());
                $result['msg'] = "Role not created";
                $result['Response'] = "failed";

            } else {
                $result['msg'] = "Role created successfully";
                $result['Response'] = "ok";
                $result['data'] = $model;

            }

        } catch (\Exception $e) {
            $result['Response'] = "failed";
            $result['message'] = 'Unexpected Error';
            pr($e);


        }
    
    echo json_encode($result);
    die();
    
        }
    

        public function actionUpdateRole() {
            // pr($_POST);
            \Yii::$app->response->format = \yii\web\Response:: FORMAT_JSON;
         
            $postData = \yii::$app->request->post();
            $model = AuthItem::find()->where(['name' => $postData['role']])->one();
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            $model->name=$postData['role'];
            $model->description=$postData['description'];
            $model->type=1;
            try {
                if (!$model->save()) {
                    pr($model->getErrors());
                    $result['msg'] = "Role not updated";
                    $result['Response'] = "failed";
    
                } else {
                    $result['msg'] = "Role updated successfully";
                    $result['Response'] = "ok";
                    $result['data'] = $model;
    
                }
    
            } catch (\Exception $e) {
                $result['Response'] = "failed";
                $result['message'] = 'Unexpected Error';
                pr($e);
    
    
            }
        
        echo json_encode($result);
        die();
                   }

           
}

