<?php

namespace app\controllers;

use Yii;
use yii\web\NotFoundHttpException;
use yii\helpers\ArrayHelper;
use app\models\Employees;
use app\models\SalaryHistory;
use app\models\Transaction;
use app\models\AppUser;
use yii\helpers\Url;
use app\components\MenuHelper;
use app\components\Helper;
use \dektrium\user\models\User;
/**
 * EquipmentGroupController implements the CRUD actions for EquipmentGroup model.
 */
class EmployeesController extends BaseController
{
  public function actionIndex()
  {
    $route = $this->route;
    $actionList = MenuHelper::getActionHelper($route);
    $visibleList = MenuHelper::getActionVisibleHelper($route);
    $getData = Employees::find()->where(['relieving_date'=>NULL])->orderby(['updated_on' => SORT_DESC])->asArray()->all();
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

  public function actionRelievedEmployees()
  {
    $route = $this->route;
    $actionList = MenuHelper::getActionHelper($route);
    $visibleList = MenuHelper::getActionVisibleHelper($route);
    $getData = Employees::find()->where(['IS NOT','relieving_date',null])->orderby(['id' => SORT_DESC])->asArray()->all();
    $domainUrl = Yii::$app->params['domain_url'];
    return $this->render('relieved_employees', [
      'domainUrl' => $domainUrl,
      'actionList' => $actionList,
      'visibleList' => $visibleList, 
      'getData' => $getData
    ]);
  }

  public function actionCreate()
  {
    $domainUrl = Yii::$app->params['domain_url'];
    $designationList = \app\components\Helper::getAllDesignation();
    $classNameList = \app\components\Helper::getAllGrade();
    $employeeStatusList = Yii::$app->params['employeeStatus'];
    $getLastRecord=Employees::find()->orderBy(['id' => SORT_DESC])->asArray()->one();
    // pr($getLastRecord);
    if(!empty($getLastRecord)){
     $newEmployeeId=$getLastRecord['id']+1;
     }else{
     $newEmployeeId=1;
     }

     if($newEmployeeId<10) {
     $newEmployeeId="0".$newEmployeeId;
     }

     $companyInfo = \app\components\Helper::getCompanyInfo();
     $employeeCodePrefix = $companyInfo['employee_prefix'];
     //pr($employeeCodePrefix);
     $employeeCode=$employeeCodePrefix.$newEmployeeId;
    // pr($employeeCode);
    $model = new Employees();
   
    return $this->renderAjax(
      'create',
      [
        'domainUrl' => $domainUrl,
        'model' => $model,
        'employeeStatusList'=>$employeeStatusList,
        'classNameList'=>$classNameList,
        'employeeCode'=>$employeeCode,
        'designationList'=>$designationList
      ]
    );
  }

  public function actionUpdate()
  {
    // pr($_REQUEST);
    $id = $_REQUEST['id'];
  $model = $this->findModel($id);
  $salaryInfo = SalaryHistory::find()->where(['employee_id'=>$id])->orderby(['id' => SORT_DESC])->asArray()->one();
  $currentEmployeeSalary = isset($salaryInfo['current_salary']) ? $salaryInfo['current_salary']:'';
  $designationList = \app\components\Helper::getAllDesignation();
    $classNameList = \app\components\Helper::getAllGrade();
    $employeeStatusList = Yii::$app->params['employeeStatus'];
        $domainUrl = Yii::$app->params['domain_url'];
          return $this->renderPartial('update', [
               'model' => $model,
               'id'=>$id,
              'domainUrl'=>$domainUrl,
              'currentEmployeeSalary'=>$currentEmployeeSalary,
              'employeeStatusList'=>$employeeStatusList,
              'classNameList'=>$classNameList,
              'designationList'=>$designationList]);
  }

  public function actionView() {
    // pr($_REQUEST);
    $id = $_REQUEST['id'];
    $domainUrl=Yii::$app->params['domain_url'];
    $model = Employees::find()->where(['id'=>$id])->asArray()->one();
    $salaryInfo = SalaryHistory::find()->where(['employee_id'=>$id])->orderby(['id' => SORT_DESC])->asArray()->all();
  
    $designationList = \app\components\Helper::getAllDesignation();
      $classNameList = \app\components\Helper::getAllGrade();
      $employeeStatusList = Yii::$app->params['employeeStatus'];
      $genderList = Yii::$app->params['gender'];
      $employeeSalaryData = Transaction::find()->where(['employee_id'=>$id])->andwhere(['source_type'=>2])->orderby(['id' => SORT_DESC])->asArray()->all();
      $paymentModeList = \Yii::$app->params['paymentMode'];
      $checkAppUserEmployee=AppUser::find()->where(['employee_id'=>$id])->asArray()->one();
 $checkEnableStatus=0;
    if (isset($checkAppUserEmployee['status']) && $checkAppUserEmployee['status'] == 1) {
  $checkEnableStatus=1;
}
    return $this->render('detail_view', [
      'domainUrl'=>$domainUrl,
      'model'=>$model,
      'employeeStatusList'=>$employeeStatusList,
      'classNameList'=>$classNameList,
      'designationList'=>$designationList,
      'genderList'=>$genderList,
    'salaryInfo'=>$salaryInfo,
    'employeeSalaryData'=>$employeeSalaryData,
    'paymentModeList'=>$paymentModeList,
    'checkEnableStatus'=>$checkEnableStatus
  ]);
  }

  protected function findModel($id)
  {
      if (($model = Employees::findOne($id)) !== null) {
          return $model;
      } else {
          throw new NotFoundHttpException('The requested page does not exist.');
      }
  }


  



  public function actionCheckMobileNumber()
  {
    $mobileNumber = $_REQUEST['mobileNumber'];
    $existId = $_REQUEST['id'];
    $checkMobileNumber = [];
    if ($existId == 0) {
      $checkMobileNumber = Employees::find()->where(['mobile_number' => $mobileNumber])->asArray()->one();
    } else {
      $checkMobileNumber = Employees::find()->where(['mobile_number' => $mobileNumber])->andwhere(['!=', 'id', $existId])->asArray()->one();
    }
    if (!empty($checkMobileNumber)) {
      return 1;
    } else {
      return 0;
    }
  }

  public function actionUpdateSalary($id)
  {
    // pr($id);
    $domainUrl = Yii::$app->params['domain_url'];
    $model = Employees::find()->where(['id'=>$id])->asArray()->one();
    $model1 = new SalaryHistory();
    // pr($model);
    return $this->renderAjax(
      'update_salary',
      [
        'id'=>$id,
        'domainUrl' => $domainUrl,
        'model' => $model,
        'model1' => $model1
      ]
    );
  }

 


  public function actionSalaryPayment($id)
  {
   
    $domainUrl = Yii::$app->params['domain_url'];
    $model = Employees::find()->where(['id'=>$id])->asArray()->one();
    $model1 = new SalaryHistory();
    $paymentModeList = \Yii::$app->params['paymentMode'];
    unset($paymentModeList[2],$paymentModeList[5]);
    // pr($paymentModeList);
   $getCurrentCashBalance=Helper::getCurrentCashBalance();
    $allBankAccountList = \app\components\Helper::getAllBankAccount();
// pr($getCurrentCashBalance);
    return $this->renderAjax(
      'salary_payment',
      [
        'id'=>$id,
        'domainUrl' => $domainUrl,
        'model' => $model,
        'model1' => $model1,
        'paymentModeList'=>$paymentModeList,
        'allBankAccountList'=>$allBankAccountList,
        'getCurrentCashBalance'=>$getCurrentCashBalance
      ]
    );
  }


  public function actionDelete() {
    // pr('ff');
    $id  = $_POST["id"];
    Employees::deleteAll(['id'=>$id]);
    Transaction::deleteAll(['employee_id'=>$id]);
    return true;
 }
 
}
