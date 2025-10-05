<?php
namespace app\controllers;
use app\models\CompanyInfo;
use yii\helpers\ArrayHelper;
use app\models\Transaction;
use app\components\DashboardHelper;
use app\models\StudentMaster;
use app\models\StudentCourses;
use app\models\FeesStructure;
use app\models\NotAttentedTermsHistory;
use app\models\ReferenceType;
use app\models\Invoice;
use app\models\InvoiceMaster;
use app\models\Grade;
use app\models\AcademicYear;
use app\components\Helper;
use Yii;

class DashboardApiController extends \yii\rest\Controller {

   

      public function actionMonthwiseIncomeExpense()
  {
    // pr($_SESSION);
    $academicYearId = isset($_SESSION['academicYearId']) ? $_SESSION['academicYearId'] : '';
      $incomeInfo = Transaction::find()
        ->where(['type' => 1])
         ->andWhere(['transaction_type' => [1, 7, 10]])
        ->andwhere(['academic_year' => $academicYearId])
        ->asArray()->all();
    $incomeContainer = [];
    foreach ($incomeInfo as $incomeData) {
      $dateValue = strtotime($incomeData['transaction_date']);
      $month = date('M', $dateValue);
      $income[$month][] = $incomeData['total_amount'];
      $incomeContainer = $income;
    }
    $incomeTotamount = DashboardHelper::monthDataPreparation($incomeContainer);
    $expenseContainer = [];
      $expenseInfo = Transaction::find()
        ->where(['type' => 2])
        ->andwhere(['academic_year' => $academicYearId])
        ->asArray()->all();
    foreach ($expenseInfo as $expenseData) {
      $dateValue1 = strtotime($expenseData['transaction_date']);
      $month1 = date('M', $dateValue1);
      $expense[$month1][] = $expenseData['total_amount'];
      $expenseContainer = $expense;
    }
    $expenseTotamount = DashboardHelper::monthDataPreparation($expenseContainer);

    $graphData = [0 => $incomeTotamount, 1 => $expenseTotamount];
    // pr($graphData);
    return json_encode($graphData);
  }



  public function actionNewAdmissionsCount()
  {
      \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
      $academicYearId = isset($_SESSION['academicYearId']) ? $_SESSION['academicYearId'] : '';
      $schoolCode = Helper::getSchoolCode();

      // Fetch class-wise new admission counts
      $admissions = (new \yii\db\Query())
          ->select([
              'grade_name',
              'new_admission_count' => 'COUNT('.$schoolCode.'student_courses.student_id)'
          ])
          ->from($schoolCode.'grade_names')
          ->leftJoin($schoolCode.'student_courses', $schoolCode.'student_courses.class = '.$schoolCode.'grade_names.id')
          ->where([$schoolCode.'student_courses.academic_year' => $academicYearId, $schoolCode.'student_courses.is_new_student' => 1]) // Filter by academic year and new admissions
          ->groupBy($schoolCode.'grade_names.id') // Group by class
          ->all(Yii::$app->db2);
      
      // Convert counts to integers to ensure proper format
      return [
          'labels' => array_column($admissions, 'grade_name'),
          'data' => array_map('intval', array_column($admissions, 'new_admission_count')), // Explicitly cast to integers
      ];
  }

  public function actionOverallStudentsCount()
  {
      \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
      $academicYearId = isset($_SESSION['academicYearId']) ? $_SESSION['academicYearId'] : '';
      $schoolCode = Helper::getSchoolCode();

      $grades = (new \yii\db\Query())
      ->select([
          'grade_name',
          'student_count' => 'COUNT('.$schoolCode.'student_courses.student_id)'
      ])
      ->from($schoolCode.'grade_names')
      ->leftJoin($schoolCode.'student_courses', $schoolCode.'student_courses.class = '.$schoolCode.'grade_names.id')
      ->where([$schoolCode.'student_courses.academic_year' => $academicYearId]) // Filter by academic year
      ->groupBy($schoolCode.'grade_names.id') // Group by grade
      ->all(Yii::$app->db2);
  
  return [
      'labels' => array_column($grades, 'grade_name'),
      'data' => array_column($grades, 'student_count'),
  ];
  }
  
  
  public function actionAcademicwiseStudentsCount()
  {
      \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
      $schoolCode = Helper::getSchoolCode();

      // Fetch the total student count grouped by academic year
      $academicYearData = (new \yii\db\Query())
          ->select([
              'academic_year' =>  $schoolCode.'student_courses.academic_year',
              'total_students' => 'COUNT('. $schoolCode.'student_courses.student_id)'
          ])
          ->from($schoolCode.'student_courses')
          ->groupBy( $schoolCode.'student_courses.academic_year') // Group by academic year
          ->all(Yii::$app->db2);
  
      // Get all academic year labels in one query
      $academicYears = AcademicYear::find()
          ->select(['id', 'academic_year']) // Select only necessary fields
          ->indexBy('id') // Use IDs as keys
          ->asArray()
          ->all();
  
      // Modify the labels using preloaded academic years
      $labels = array_map(function ($yearId) use ($academicYears) {
          return ($academicYears[$yearId]['academic_year'] ?? 'Unknown');
      }, array_column($academicYearData, 'academic_year'));
  
      // Prepare labels and data for the response
      return [
          'status' => 'success',
          'labels' => $labels,
          'data' => array_column($academicYearData, 'total_students'),
      ];
  }

  
  
  public function actionGetInvoiceDetails()
  {
    // pr($_REQUEST);
    $academicYearId = isset($_SESSION['academicYearId']) ? $_SESSION['academicYearId'] : '';
    $feesType = isset($_REQUEST['feesType']) ? $_REQUEST['feesType'] : '';
    $classId = isset($_REQUEST['classId']) ? $_REQUEST['classId'] :'';
    $schoolCode = Helper::getSchoolCode();
    $discountAmount = 0;
        if(empty($classId)){
    $studentCourseInfo = StudentCourses::find()->joinwith('studentmaster')->where([$schoolCode.'student_courses.academic_year'=>$academicYearId])->andwhere(['!=',$schoolCode.'student_courses.course_status',0])->orderby(['id' => SORT_DESC])->asArray()->All();
    $discountAmount = Invoicemaster::find()->where(['academic_year'=>$academicYearId])->sum('discount'); 
  }else{
    $studentCourseInfo = StudentCourses::find()->joinwith('studentmaster')->where([$schoolCode.'student_courses.academic_year'=>$academicYearId])->andwhere(['class'=>$classId])->andwhere(['!=',$schoolCode.'student_courses.course_status',0])->orderby(['id' => SORT_DESC])->asArray()->All();
    $discountAmount = Invoicemaster::find()->where(['class'=>$classId])->andwhere(['academic_year'=>$academicYearId])->sum('discount'); 
  }
  
    $classNameList = \app\components\Helper::getAllGrade();
    $feesTypeList = \app\components\Helper::getAllFeesType();
    // pr($genderList); 
    $studentsArray = [];
    $totalAmount = 0;
    $paidAmount = 0;
    $discount= 0;
    $notAttentedFeesCategoryAmount = 0;
    foreach ($studentCourseInfo as $key => $courseValue) {
      $discount = InvoiceMaster::find()->where(['academic_year'=>$academicYearId])->andwhere(['class'=>$courseValue['class']])->sum('discount');
      // pr($courseValue);
    if(empty($feesType)){
        $totalAmount = FeesStructure::find()->where(['grade_id'=>$courseValue['class']])->andwhere(['academic_year'=>$academicYearId])->sum('amount');
        $paidAmount = Invoice::find()->where(['course_id'=>$courseValue['id']])->andwhere(['academic_year'=>$academicYearId])->sum('paid_amount');
        $notAttentedFeesCategoryAmount = NotAttentedTermsHistory::find()->where(['course_id'=>$courseValue['id']])->sum('total_amount');
      }else{
        $totalAmount = FeesStructure::find()->where(['grade_id'=>$courseValue['class']])->andwhere(['fees_type'=>$feesType])->andwhere(['academic_year'=>$academicYearId])->sum('amount');
        $paidAmount = Invoice::find()->where(['course_id'=>$courseValue['id']])->andwhere(['academic_year'=>$academicYearId])->andwhere(['fees_type'=>$feesType])->sum('paid_amount');
        $notAttentedFeesCategoryAmount = NotAttentedTermsHistory::find()->where(['course_id'=>$courseValue['id']])->andwhere(['fees_type'=>$feesType])->sum('total_amount');
      }
      $studentDetails['classId'] = isset($courseValue['class']) ? $courseValue['class']:'';
      $studentDetails['totalAmount'] = isset($totalAmount) ? $totalAmount:'0';
      $studentDetails['paidAmount'] = isset($paidAmount) ? $paidAmount:'0';
      $studentDetails['notAttentedFeesCategoryAmount'] = isset($notAttentedFeesCategoryAmount) ? $notAttentedFeesCategoryAmount:'0';
      $studentsArray[] = $studentDetails;
    }
// pr($studentsArray);
$finalInvoiceAmount = 0;
$totalNotAttentedFeesCategoryAmount = 0;
$finalPaidAmount = 0;
$finalBalanceAmount = 0;
foreach ($studentsArray as $key1 => $value1) {
$finalInvoiceAmount = $finalInvoiceAmount+$value1['totalAmount'];
$finalPaidAmount = $finalPaidAmount+$value1['paidAmount'];
$totalNotAttentedFeesCategoryAmount = $totalNotAttentedFeesCategoryAmount+$value1['notAttentedFeesCategoryAmount'];
}
$finalBalanceAmount = $finalInvoiceAmount-($finalPaidAmount+$totalNotAttentedFeesCategoryAmount)-$discount;
    $graphData = [0 => $finalInvoiceAmount, 1 => $finalPaidAmount, 2 => $finalBalanceAmount];
    return json_encode($graphData);
  }

  public function actionGetSourceDetails()
  {
    $academicYearId = isset($_SESSION['academicYearId']) ? $_SESSION['academicYearId'] : '';
      $studentReferenceInfo = StudentMaster::find()->where(['academic_year'=>$academicYearId])->asArray()->all();
    $referenceTypeList= ReferenceType::find()->asArray()->all();
    $studentReferenceContainer = [];
             foreach ($studentReferenceInfo as $referenceData) {
                 $referenceValue= \app\components\Helper::getReferenceTypeInfo($referenceData['reference_type']);
                  $temps[$referenceValue][] = $referenceData['id'];
                  $studentReferenceContainer = $temps;
             }
            //  pr($studentReferenceContainer);
    $chart_datas = [];
    
    foreach($referenceTypeList as $value){
        $sourceTypeCount = 0;
        $referenceType =  ucfirst($value['reference_type']);
        if (array_key_exists($referenceType, $studentReferenceContainer)) {
          foreach ($studentReferenceContainer[$referenceType] as $key => $referenceDatas) {
              $sourceTypeCount = $key+1;
          }
          $cat['referenceType']=$referenceType;
          $cat['count']=$sourceTypeCount;
          $chart_datas[]=$cat;
      } else {
          $cat['referenceType']=$referenceType;
          $cat['count']=$sourceTypeCount;
          $chart_datas[]=$cat;
      }
    }
    echo json_encode($chart_datas);
    exit();
}
public function actionGetLoanDetails()
  {
    // pr($_REQUEST);
    $academicYearId = isset($_SESSION['academicYearId']) ? $_SESSION['academicYearId'] : '';
    $partyId = isset($_REQUEST['partyId']) ? $_REQUEST['partyId'] : '';
    $totalLoanAmount = 0;
    $loanRepaymentAmount = 0;
    if(!empty($partyId)){
      $overallLoanInfo = Transaction::find()->where(['party_id' => $partyId])->andwhere(['type' => 1])->andwhere(['transaction_type' => 6])->asArray()->all();
      $loanRepaymentInfo = Transaction::find()->where(['party_id' => $partyId])->andwhere(['type' => 2])->andwhere(['transaction_type' => 6])->asArray()->all();
    }else{
      $overallLoanInfo = Transaction::find()->where(['type' => 1])->andwhere(['transaction_type' => 6])->asArray()->all();
      $loanRepaymentInfo = Transaction::find()->where(['type' => 2])->andwhere(['transaction_type' => 6])->asArray()->all();
    }
      foreach ($overallLoanInfo as $key => $loanValue) {
      $totalLoanAmount = $totalLoanAmount + $loanValue['total_amount'];
    }
    foreach ($loanRepaymentInfo as $key => $loanRepaymentValue) {
      $loanRepaymentAmount = $loanRepaymentAmount + $loanRepaymentValue['total_amount'];
    }
    $balanceAmount = $totalLoanAmount - $loanRepaymentAmount;
    $graphData = [0 => $totalLoanAmount, 1 => $loanRepaymentAmount, 2 => $balanceAmount];
    return json_encode($graphData);
  }

  public function actionGetCapitalAmount()
  {
    // pr($_REQUEST);
    $academicYearId = isset($_SESSION['academicYearId']) ? $_SESSION['academicYearId'] : '';
    $partyId = isset($_REQUEST['partyId']) ? $_REQUEST['partyId'] : '';
    if(!empty($partyId)){
    $totalCapitalInfo = Transaction::find()->where(['party_id' => $partyId])->andwhere(['type' => 1])->andwhere(['transaction_type' => 5])->asArray()->all();
    $capitalWithdrawInfo = Transaction::find()->where(['party_id' => $partyId])->andwhere(['type' => 2])->andwhere(['transaction_type' => 5])->asArray()->all();
    }else{
      $totalCapitalInfo = Transaction::find()->where(['type' => 1])->andwhere(['transaction_type' => 5])->asArray()->all();
    $capitalWithdrawInfo = Transaction::find()->where(['type' => 2])->andwhere(['transaction_type' => 5])->asArray()->all();
    }
    $totalCapitalAmount = 0;
    $capitalWithdrawAmount = 0;
    foreach ($totalCapitalInfo as $key => $capitalValue) {
      $totalCapitalAmount = $totalCapitalAmount + $capitalValue['total_amount'];
    }
    foreach ($capitalWithdrawInfo as $key => $capitalWithdrawValue) {
      $capitalWithdrawAmount = $capitalWithdrawAmount + $capitalWithdrawValue['total_amount'];
    }
    $balanceAmount = $totalCapitalAmount - $capitalWithdrawAmount;
    $graphData = [0 => $totalCapitalAmount, 1 => $capitalWithdrawAmount, 2 => $balanceAmount];
    return json_encode($graphData);
  }

  public function actionGetOtherTransaction()
  {
    // pr($_REQUEST);
    $academicYearId = isset($_SESSION['academicYearId']) ? $_SESSION['academicYearId'] : '';
    $otherIncomeInfo = Transaction::find()->where(['academic_year' => $academicYearId])->andwhere(['type' => 1])->andwhere(['transaction_type' => 7])->asArray()->all();
    
      $otherIncomeContainer = [];
    foreach ($otherIncomeInfo as $otherIncomeData) {
      $dateValue = strtotime($otherIncomeData['transaction_date']);
      $month = date('M', $dateValue);
      $otherIncome[$month][] = $otherIncomeData['total_amount'];
      $otherIncomeContainer = $otherIncome;
    }
    $otherIncomeAmount = DashboardHelper::monthDataPreparation($otherIncomeContainer);
    $otherExpenseInfo = Transaction::find()->where(['academic_year' => $academicYearId])->andwhere(['type' => 2])->andwhere(['transaction_type' => 7])->asArray()->all();
      $otherExpenseContainer = [];
    foreach ($otherExpenseInfo as $otherExpenseData) {
      $dateValue = strtotime($otherExpenseData['transaction_date']);
      $month = date('M', $dateValue);
      $otherExpense[$month][] = $otherExpenseData['total_amount'];
      $otherExpenseContainer = $otherExpense;
    }
    $otherExpenseAmount = DashboardHelper::monthDataPreparation($otherExpenseContainer);
    //  pr($otherExpenseAmount);
    $graphData = [0 => $otherIncomeAmount, 1 => $otherExpenseAmount];
    return json_encode($graphData);
  }

  public function actionGetInternalExpense()
  {
    // pr($_REQUEST);
    $academicYearId = isset($_SESSION['academicYearId']) ? $_SESSION['academicYearId'] : '';
    $internalExpenseInfo = Transaction::find()->where(['academic_year' => $academicYearId])->andwhere(['transaction_type' => 2])->asArray()->all();
    $internalExpenseContainer = [];
    foreach ($internalExpenseInfo as $internalExpenseData) {
      $dateValue = strtotime($internalExpenseData['transaction_date']);
      $month = date('M', $dateValue);
      $internalExpense[$month][] = $internalExpenseData['total_amount'];
      $internalExpenseContainer = $internalExpense;
    }
    $internalExpenseAmount = DashboardHelper::monthDataPreparation($internalExpenseContainer);
    //  pr($internalExpenseAmount);
    $graphData = [0 => $internalExpenseAmount];
    return json_encode($graphData);
  }

      public function actionSetAcademicYearId() {
        $academicYear=$_REQUEST['academicYearId'];
        $session = Yii::$app->session;
        $session['academicYearId']= $academicYear;
        return $session['academicYearId'];
  
      }
    
}


