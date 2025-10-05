<?php

namespace app\controllers;

use Yii;
use yii\web\NotFoundHttpException;
use yii\helpers\ArrayHelper;
use app\models\Employee;
use yii\helpers\Url;
use app\components\MenuHelper;
use app\components\Helper;
use \dektrium\user\models\User;

/**
 * EquipmentGroupController implements the CRUD actions for EquipmentGroup model.
 */
class UsersController extends BaseController
{
  public function actionIndex()
  {
    $route = $this->route;
    $actionList = MenuHelper::getActionHelper($route);
    $visibleList = MenuHelper::getActionVisibleHelper($route);
       $companyId = Yii::$app->user->identity->company_id;
    $getData = Employee::find()->joinwith('rolename')->where(['!=','role',''])->andwhere(['company_id'=>$companyId])->orderby(['id' => SORT_DESC])->asArray()->all();
    $domainUrl = Yii::$app->params['domain_url'];
    
    $currentRole = Yii::$app->user->identity->role ?? 'Guest';
    return $this->render('index', [
      'domainUrl' => $domainUrl,
      'actionList' => $actionList,
      'visibleList' => $visibleList, 
      'getData' => $getData,
      'currentRole'=>$currentRole
    ]);
  }

  public function actionCreate()
  {
    $domainUrl = Yii::$app->params['domain_url'];
    $usersList= \app\components\Helper::getAllUsers();
    $model = new Employee();
    // pr($model);
    return $this->renderAjax(
      'create',
      [
        'domainUrl' => $domainUrl,
        'usersList'=>$usersList,
        'model' => $model,
      ]
    );
  }

  public function actionUpdate()
  {
    // pr($_REQUEST);
    $id = $_REQUEST['id'];
  $model = $this->findModel($id);
        $domainUrl = Yii::$app->params['domain_url'];
        $usersList= \app\components\Helper::getAllUsersnew();
          return $this->renderPartial('update', [
               'model' => $model,
               'id'=>$id,
               'usersList'=>$usersList,
              'domainUrl'=>$domainUrl,]);
  }
  public function actionSwitchUser($id){
        
    $auth = Yii::$app->authManager;
    $adminRole = $auth->getRole('admin');
   
    $adminroleName = isset($adminRole->name)?$adminRole->name:"";
    if($adminroleName=='admin'){

        $_SESSION['admin_identity'] = Yii::$app->user->identity;

        // Find the user with the provided ID
        $userToImpersonate = User::findOne($id);
        $_SESSION['swtich_user']=1;

        if ($userToImpersonate !== null) {
            // Switch to the user's identity for the current request
            Yii::$app->user->switchIdentity($userToImpersonate);
            return $this->redirect(['/']);
            // Perform actions on behalf of the user
            // ...

            // Switch back to the original user's identity
            
        }
    }
}


public function actionSwitchAdmin(){
  // pr($_SESSION['admin_identity']);
  Yii::$app->user->switchIdentity($_SESSION['admin_identity']); 
  $_SESSION['swtich_user']=0;
  return $this->redirect(['/']);
}



  protected function findModel($id)
  {
      if (($model = Employee::findOne($id)) !== null) {
          return $model;
      } else {
          throw new NotFoundHttpException('The requested page does not exist.');
      }
  }
  public function actionCheckusername() {
    $username=$_REQUEST['username'];
    $existId=$_REQUEST['id'];
    $checkUsername=[];
    if($existId==0){
       $checkUsername=Employee::find()->where(['username'=>$username])->asArray()->one();
    }else{
       $checkUsername=Employee::find()->where(['username'=>$username])->andwhere(['!=','id',$existId])->asArray()->one();
    }
    if(!empty($checkUsername)){
         return 1;
    }else{
         return 0;
    }
}

public function actionCheckemail() {
    $email = $_REQUEST['email'];
    $emailidList = Employee::find()->where(['email' => $email])->one();
    echo $emailidList['email'];
}

  public function actionDelete() {
    // pr('ff');
    $id  = $_POST["id"];
    Employee::deleteAll(['id'=>$id]);
    return true;
 }
 
}
