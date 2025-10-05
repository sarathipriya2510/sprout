<?php

namespace app\controllers;

use app\models\Employee;
use app\models\AuthAssignment;
use app\components\Helper;

use Yii;

class UsersApiController extends \yii\rest\Controller
{

  

    public function actionGetUsers()
            {
                \Yii::$app->response->format = \yii\web\Response:: FORMAT_JSON;
                 $getData = \yii::$app->request->Get();
                 $getManagerData=Employee::find()->joinwith('rolename')->where(['!=','role',''])->orderby(['id'=>SORT_DESC])->asArray()->all();
                   
                    $managerList=[];
                     foreach($getManagerData as $managerData){
                         $managerDataList=[];
                         $managerDataList['id']=$managerData['id'];
                         $managerDataList['name']=ucfirst($managerData['first_name']);
                         $managerDataList['email']=$managerData['email'];
                         $managerDataList['mobileNumber']=$managerData['phone_number'];
                         $managerDataList['role']=$managerData['role'];
                         $managerDataList['userId']=($managerData['username']);
                           $managerDataList['password']=($managerData['password_hash']);
                         $managerList[]=$managerDataList;
                     }
                     try{
                        if (!empty($managerList)) {
                            
                            $result['Response'] = "Success";
                            $result['code'] = 200;
                            $result['msg'] ="Get Managers Successfully";
                            $result['data'] = $managerList;
                            
                        } else {
                            $result['Response'] = "Failed";
                            $result['code'] = 401;
                            $result['data'] = "No Managers Exist";
                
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

        
        public function actionCreateUsers()
        {
            \Yii::$app->response->format = \yii\web\Response:: FORMAT_JSON;
         
            $postData = \yii::$app->request->post();
            $q = Employee::find()->Where(['username' => $postData['userId']]);
            $userCheck = $q->asArray()->one();
    // pr($postData);
            /*user Create*/


            $companyId = Yii::$app->user->identity->company_id;
            $companyCode = Yii::$app->user->identity->company_code;
          
            $employeeId = Helper::getEmployeeId();
            if (empty($userCheck)) {
            $model = new Employee();
            $model2 = new AuthAssignment();
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            $model->first_name=$postData['name'];
            $model->email=$postData['email'];
            $model->employee_id=$employeeId;
            
            $model->mobile_number=$postData['mobileNumber'];
            $model->phone_number=$postData['mobileNumber'];
            $model->role=$postData['roleId'];
            $model->username=$postData['userId'];
            $model->password_hash=Yii::$app->security->generatePasswordHash($postData['password']);
            $model->company_code=$companyCode;
            $model->company_id=$companyId;
            $model->auth_key = \Yii::$app->security->generateRandomString();
            $model->confirmed_at = time();
            $model->last_login_at = date('Y-m-d H:i:s');

            if($model->save()){
         $model2->user_id = $model->id;
         $model2->item_name = $postData['roleId'];
       
         try {
            if (!$model2->save()) {
                pr($model2->getErrors());
                $result['msg'] = "User details not created";
                $result['Response'] = "failed";

            } else {
                $result['msg'] = "User details created successfully";
                $result['Response'] = "ok";
                $result['data'] = $model2;

            }

        } catch (\Exception $e) {
            $result['Response'] = "failed";
            $result['message'] = 'Unexpected Error';
            pr($e);


        }
    } 
}else {
        $result['msg'] = "Username is Already exits";
        $result['Response'] = "failed";
        $result['data'] = $userCheck;
    }
    echo json_encode($result);
    die();
    
        }
    

        public function actionUpdateUsers() {
            // pr($_POST);
            $id = $_POST['id'];
            $model = Employee::find()->where(['id' => $id])->one();
            $prevPwd = $model['password_hash'];
            $model2 = AuthAssignment::find()->where(['=', 'user_id', $id])->one();
                       if(!empty($_POST)){
                       


                           Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                           $model->first_name=$_POST['name'];
                          
                           $model->email=$_POST['email'];
                           $model->mobile_number=$_POST['mobileNumber'];
                           $model->role=$_POST['roleId'];
                           $model->username=$_POST['userId'];
                           if ($prevPwd==$_POST['password']) {  
                            $model->password_hash = $prevPwd;
                            }else{
                            $model->password_hash = Yii::$app->security->generatePasswordHash($_POST['password']);
                            }
                           $model2->item_name = 'Manager';
                           $model->auth_key = \Yii::$app->security->generateRandomString();
                           $model->confirmed_at = time();
                           $model->last_login_at = date('Y-m-d H:i:s');
               
                           if($model->save()){
                        //    echo \Yii::$app->getSession()->setFlash('success', 'Sucessfully Item  Created');
                        $model2->user_id = $model->id;
                        $model2->item_name = $_POST['roleId'];
                        
                        if (!$model2->save()) {
                            pr($model2->getErrors());
                        }
                               return [
                                   'data' => [
                                       'success' => true,
                                       'model' => $model,
                                       'model2' => $model2,
                                       'message' => 'Model has been saved.',
                                   ],
                                   'code' => 0,
                               ];
               
                           }else {
                               return [
                                   'data' => [
                                       'success' => false,
                                       'model' => null,
                                       'model2' => null,
                                       'message' => 'An error occured.',
                                   ],
                                   'code' => 1, // Some semantic codes that you know them for yourself
                               ];
                           }
               
                       }
               
                   }

                   public function actionDeleteUser()
                   {
                       \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
               
                       $postData = \yii::$app->request->post();
                       // pr($postData);
                       $userDetails = Employee::deleteAll(['id' => $postData['id']]);
                       try {
                           if ($userDetails != 0) {
                               // pr($priceDetails->getErrors());
                               $result['msg'] = "User Details not Deleted";
                               $result['Response'] = "failed";
                           } else {
                               $result['msg'] = "User Details Deleted Successfully";
                               $result['Response'] = "ok";
                               $result['data'] = $userDetails;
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

