<?php

namespace app\controllers;

use Yii;
use yii\web\NotFoundHttpException;
use yii\helpers\ArrayHelper;
use app\models\StockoutMaster;
use app\models\StudentCourses;
use yii\helpers\Url;
use app\components\MenuHelper;
use app\components\Helper;
use app\models\PurchasePayment;
use app\models\StockoutItems;
use app\models\Transaction;
use app\models\AcademicYear;

/**
 * EquipmentGroupController implements the CRUD actions for EquipmentGroup model.
 */
class StockoutController extends BaseController
{

  public function actionIndex()
  {
    $route = $this->route;
    $actionList = MenuHelper::getActionHelper($route);
    $visibleList = MenuHelper::getActionVisibleHelper($route);
    $getData = StockoutMaster::find()->orderby(['id' => SORT_DESC])->orderBy(['stockout_date'=>SORT_DESC])->asArray()->all();
    // pr($getData);

//     $groupedData = [];
// foreach ($getData as $item) {
//     $groupedData[$item['student_id']][] = $item;
// }

    $domainUrl = Yii::$app->params['domain_url'];
    $gradeList = \app\components\Helper::getAllGrade();
    $sectionList = \app\components\Helper::getAllSection();
    $studentList = Helper::getStudentInfo();
    

    $currentAcademicYearInfo = AcademicYear::find()->orderby(['id' => SORT_DESC])->one();

  $academicYearId = isset($_SESSION['academicYearId']) ? $_SESSION['academicYearId']:'';
  // if($academicYearId == $currentAcademicYearInfo['id']){
  //   $permissionAccess = 1;
  // }else{
  //   $permissionAccess = 0;
  // }
  if ($currentAcademicYearInfo !== null && $academicYearId == $currentAcademicYearInfo->id) {
    $permissionAccess = 1;
} else {
    $permissionAccess = 0;
}


    return $this->render('index', [
      'domainUrl' => $domainUrl,
      'actionList' => $actionList,
      'visibleList' => $visibleList,
      'getData' => $getData,
      'gradeList'=>$gradeList,
      'sectionList'=>$sectionList,
      'studentList'=>$studentList,
      'permissionAccess'=>$permissionAccess
    ]);
  }

  public function actionCreate()
  {
    $domainUrl = Yii::$app->params['domain_url'];
    $model = new StockoutMaster();
    $model2 = new StockoutItems();
    $gradeList = \app\components\Helper::getAllGrade();
    $sectionList = \app\components\Helper::getAllSection();
    $studentList = Helper::getStudentInfo();
    $itemList= \app\components\Helper::getAllItem();
    return $this->renderAjax(
      'create',
      [
        'domainUrl' => $domainUrl,
        'model' => $model,
        'model2'=>$model2,
        'gradeList'=>$gradeList,
        'studentList'=>$studentList,
        'sectionList'=>$sectionList,
        'itemList'=>$itemList
      ]
    );
  }

  public function actionUpdate()
  {

    $id = $_REQUEST['id'];
    $stockoutMaster = $this->findModel($id);
  //  pr($stockoutMaster);
  $schoolCode = Helper::getSchoolCode();
    $classId= $stockoutMaster['class_id'];
    $sectionId= $stockoutMaster['section_id'];
    $gradeList = \app\components\Helper::getAllGrade();
    $sectionList = \app\components\Helper::getAllSection();
    $itemList= \app\components\Helper::getAllItem();
    $academicYearId = isset($_SESSION['academicYearId']) ? $_SESSION['academicYearId']:'';
    $currentAcademicYearInfo = AcademicYear::find()->orderby(['id' => SORT_DESC])->one();
   
    $studentInfo = StudentCourses::find()->joinwith('studentmaster')->where([$schoolCode.'student_courses.class' => $classId])->andwhere([$schoolCode.'student_courses.section' => $sectionId])
    ->andwhere([$schoolCode.'student_courses.academic_year' => $academicYearId])
   ->asArray()->all();
    // pr($studentInfo);
    $studentList = [];
    foreach ($studentInfo as $studentData) {
      $studentName = ucfirst($studentData['studentmaster']['first_name']);
      $studentList[$studentData['studentmaster']['id']] = $studentName;
    }

    $originalPurchaseIds = [];
    foreach ($stockoutMaster->stockoutitems as $purchaseData) {
        $originalPurchaseIds[$purchaseData['id']] = $purchaseData['id'];
    }
    $domainUrl = Yii::$app->params['domain_url'];
    return $this->renderPartial('update', [
      'stockoutMaster' => $stockoutMaster,
      'id' => $id,
      'domainUrl' => $domainUrl,
      'gradeList'=>$gradeList,
      'sectionList'=>$sectionList,
      'studentList'=>$studentList,
      'itemList'=>$itemList
    ]);
  }

  public function actionView()
  {
    $id = $_REQUEST['student_id'];
    $domainUrl=Yii::$app->params['domain_url'];
    // pr($id);
    $getstockoutdata = StockoutItems::find()->joinWith('stockoutmasterdata')->where(['student_id'=>$id])->orderBy(['stockout_date'=>SORT_DESC])->asArray()->all();
    // pr($getstockoutdata);
    $getList=[];
    $studentName='';
    $className='';
    $sectionName='';
    $allStudentList = \app\components\Helper::getStudentInfo();
    $allClassList = \app\components\Helper::getAllGrade();
    $allSectionList = \app\components\Helper::getAllSection();
    foreach($getstockoutdata as $stockoutdata){
    
      $stockoutdatalist['id']=$stockoutdata['stockoutmasterdata']['id'];
      $stockoutdatalist['stockout_date']=$stockoutdata['stockout_date'];
      $stockoutdatalist['item_id']=$stockoutdata['item_id'];
      $stockoutdatalist['quantity']=$stockoutdata['quantity'];
      $studentName=$allStudentList[$stockoutdata['stockoutmasterdata']['student_id']];
      $className=$allClassList[$stockoutdata['stockoutmasterdata']['class_id']];
      $sectionName=$allSectionList[$stockoutdata['stockoutmasterdata']['section_id']];
      $getList[]=$stockoutdatalist;
    }
  
   
    $allItemList = \app\components\Helper::getAllItem();
    
    $paymentModeList = \Yii::$app->params['paymentMode'];
    return $this->render('view', [
      'domainUrl'=>$domainUrl,
      'getList'=>$getList,
      'allItemList'=>$allItemList,
      'paymentModeList'=>$paymentModeList,
      'studentName'=>$studentName,
      'className'=>$className,
      'sectionName'=>$sectionName
      ]);

  }

  
  public function actionGetStudentDetails()
  {
    // pr($_REQUEST);
    
    $currentAcademicYearInfo = AcademicYear::find()->orderby(['id' => SORT_DESC])->one();
    $className = isset($_REQUEST['className']) ? $_REQUEST['className'] : '';
    $section = isset($_REQUEST['section']) ? $_REQUEST['section'] : '';
    $schoolCode = Helper::getSchoolCode();
    $studentInfo = StudentCourses::find()->joinwith('studentmaster')->where([$schoolCode.'student_courses.class' => $className])->andwhere([$schoolCode.'student_courses.section' => $section])
    ->andwhere([$schoolCode.'student_courses.academic_year' => $currentAcademicYearInfo['id']])
    ->andwhere([$schoolCode.'student_master.status'=>1])->asArray()->all();
    // pr($studentInfo);
    $studentsList = [];
    foreach ($studentInfo as $studentData) {
      $studentName = ucfirst($studentData['studentmaster']['first_name']);
      $studentsList[$studentData['studentmaster']['id']] = $studentName;
    }
    $data = ['studentsList' => $studentsList];
    echo json_encode($data);
    exit();
  }

  protected function findModel($id)
  {
    if (($model = StockoutMaster::findOne($id)) !== null) {
      return $model;
    } else {
      throw new NotFoundHttpException('The requested page does not exist.');
    }
  }


}
