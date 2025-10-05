<?php

namespace app\controllers;

use Yii;
use yii\web\NotFoundHttpException;
use yii\helpers\ArrayHelper;
use app\models\Loan;
use app\models\Transaction;
use app\models\AcademicYear;
use yii\helpers\Url;
use app\components\MenuHelper;
use app\components\Helper;

/**
 * EquipmentGroupController implements the CRUD actions for EquipmentGroup model.
 */
class LoanController extends BaseController
{

  public function actionIndex()
  {
    $route = $this->route;
    $actionList = MenuHelper::getActionHelper($route);
    $visibleList = MenuHelper::getActionVisibleHelper($route);
    $academicYearId = isset($_SESSION['academicYearId']) ? $_SESSION['academicYearId'] :'';
    $currentAcademicYearInfo = AcademicYear::find()->orderby(['id' => SORT_DESC])->asArray()->one();
    $getData = Loan::find()->orderby(['id' => SORT_DESC])->asArray()->all();
    $loanInfoContainer=[];
    foreach($getData as $loanInfo){
      
        $loanData['id']=$loanInfo['id'];
        $loanData['loanNumber']=isset($loanInfo['loan_number'])? $loanInfo['loan_number']:'';
        if($loanInfo['loan_type'] ==1){

          $loanData['partyName']=isset($loanInfo['party_id'])? \app\components\Helper::getPartyName($loanInfo['party_id']) .'Borrow':'';
        }else if($loanInfo['loan_type'] ==2){
          $loanData['partyName']=isset($loanInfo['party_id'])? \app\components\Helper::getPartyName($loanInfo['party_id']) .'Issued':'';
                 }

       
      
        $loanInfoContainer[]=$loanData;
    }
    $domainUrl = Yii::$app->params['domain_url'];
    // if($academicYearId == $currentAcademicYearInfo['id']){
    //   $permissionAccess = 1;
    // }else{
    //   $permissionAccess = 0;
    // } 
    if ($currentAcademicYearInfo !== null && $academicYearId == $currentAcademicYearInfo['id']) {
      $permissionAccess = 1;
  } else {
      $permissionAccess = 0;
  }

    return $this->render('index', [
      'domainUrl' => $domainUrl,
      'actionList' => $actionList,
      'visibleList' => $visibleList,
      'getData' => $getData,
      'loanInfoContainer'=>$loanInfoContainer,
      'permissionAccess'=>$permissionAccess
    ]);
  }



  // public function actionIndex()
  // {
  //   $route = $this->route;
  //   $actionList = MenuHelper::getActionHelper($route);
  //   $visibleList = MenuHelper::getActionVisibleHelper($route);
  //   $academicYearId = isset($_SESSION['academicYearId']) ? $_SESSION['academicYearId'] :'';
  //   $currentAcademicYearInfo = AcademicYear::find()->orderby(['id' => SORT_DESC])->asArray()->one();
  //   $getData = Loan::find()->where(['academic_year'=>$academicYearId])->orderby(['id' => SORT_DESC])->asArray()->all();
  //   $loanInfoContainer=[];
  //   foreach($getData as $loanInfo){
  //      $paidAmount=0;
  //    $paidAmount = Transaction::find()->where(['type'=>2])->andwhere(['source_type'=>8])->andwhere(['loan_id'=>$loanInfo['id']])->sum('total_amount');
  //    $balanceAmount = $loanInfo['total_amount']-$paidAmount;
  //       $loanData['id']=$loanInfo['id'];
  //       $loanData['loanNumber']=isset($loanInfo['loan_number'])? $loanInfo['loan_number']:'';
  //       if($loanInfo['loan_type'] ==1){

  //         $loanData['partyName']=isset($loanInfo['party_id'])? \app\components\Helper::getPartyName($loanInfo['party_id']) .'Borrow':'';
  //       }else if($loanInfo['loan_type'] ==2){
  //         $loanData['partyName']=isset($loanInfo['party_id'])? \app\components\Helper::getPartyName($loanInfo['party_id']) .'Issued':'';
  //                }

       
  //       $loanData['loanAmount']=isset($loanInfo['total_amount'])? $loanInfo['total_amount']:'';
  //       $loanData['paidAmount']=isset($paidAmount)? $paidAmount:'';
  //       $loanData['balanceAmount']=isset($balanceAmount)? $balanceAmount:'';
  //       $loanInfoContainer[]=$loanData;
  //   }
  //   $domainUrl = Yii::$app->params['domain_url'];
  //   if($academicYearId == $currentAcademicYearInfo['id']){
  //     $permissionAccess = 1;
  //   }else{
  //     $permissionAccess = 0;
  //   } 
  //   return $this->render('index', [
  //     'domainUrl' => $domainUrl,
  //     'actionList' => $actionList,
  //     'visibleList' => $visibleList,
  //     'getData' => $getData,
  //     'loanInfoContainer'=>$loanInfoContainer,
  //     'permissionAccess'=>$permissionAccess
  //   ]);
  // }

  public function actionCreate()
  {
    $domainUrl = Yii::$app->params['domain_url'];
    $paymentModes = Yii::$app->params['paymentMode'];
    unset($paymentModes[5]);
    $partiesList= \app\components\Helper::getAllParties();
    $allBankAccountList = \app\components\Helper::getAllBankAccount();
    $model = Loan::find()->where(['id'=>$_REQUEST['id']])->asArray()->one();
       $paidAmount=0;

   $balanceAmount=0;
    if($model['loan_type'] ==1){
      $repaymentAmount= Transaction::find()->joinwith('parties')->where(['loan_id'=>$model['id']])->andwhere(['type'=>2])->sum('total_amount');
   $paidAmount=$repaymentAmount;
   $balanceAmount = $model['total_amount'] - $paidAmount;
    }else  if($model['loan_type'] ==2){
        $collectionAmount = Transaction::find()->joinwith('parties')->where(['loan_id'=>$model['id']])->andwhere(['type'=>1])->sum('total_amount');
        $paidAmount=$collectionAmount;
        $balanceAmount = $model['total_amount'] - $paidAmount;
      }
    return $this->renderAjax(
      'create',
      [
        'domainUrl' => $domainUrl,
        'partiesList' => $partiesList,
        'model' => $model,
        'paymentModes'=>$paymentModes,
        'allBankAccountList'=>$allBankAccountList,
        'paidAmount'=>$paidAmount,
        'balanceAmount'=>$balanceAmount,
        'cashBalance' => Helper::getCurrentCashBalance(),
      ]
    );
  }

  public function actionGetTransactionDetails() {
    // pr($_REQUEST);
    $id = $_REQUEST['id'];
    $loanInfo = Loan::find()->where(['id'=>$_REQUEST['id']])->asArray()->one();
    $getLoanType= $loanInfo['loan_type'];
    $domainUrl=Yii::$app->params['domain_url'];
    $model = Transaction::find()->joinwith('parties')->where(['loan_id'=>$id])->orderby(['id' => SORT_DESC])->asArray()->all();
   
    $loanRepayment = 0;
    $balanceAmount = 0;
    $totalAmount= $loanInfo['total_amount']; 
      foreach ($model as $key => $value) {
        if($getLoanType ==1){
          if($value['type']==2){
            $loanRepayment +=$value['total_amount'];
          }
        }else{
          if($value['type']==1){
            $loanRepayment += $value['total_amount'];
          }
        }
       
     }
    $balanceAmount = $totalAmount - $loanRepayment;
    return $this->render('transaction_details', [
      'domainUrl'=>$domainUrl,
      'model'=>$model,
      'loanInfo'=>$loanInfo,
      'totalAmount'=>$totalAmount,
      'loanRepayment'=>$loanRepayment,
      'balanceAmount'=>$balanceAmount
    ]);
}

  protected function findModel($id)
  {
    if (($model = Loan::findOne($id)) !== null) {
      return $model;
    } else {
      throw new NotFoundHttpException('The requested page does not exist.');
    }
  }

  public function actionDelete()
  {
    // pr('ff');
    $id  = $_POST["id"];
    Loan::deleteAll(['id' => $id]);
    Transaction::deleteAll(['loan_id' => $id]);
    return true;
  }
}
