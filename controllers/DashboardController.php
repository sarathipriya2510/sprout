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
use app\models\AcademicYear;
use app\models\Renewal;
use app\components\Helper;
use app\models\Grade;
use PhpParser\Builder\Class_;
use Yii;

class DashboardController extends BaseController {

    public function init() {
        date_default_timezone_set('Asia/Dubai');
        parent::init();
    }

    public function actions() {
        return [];
    }

    public function actionIndex() {
        $homeUrl=Yii::$app->homeUrl;
        $companyInfo = \app\components\Helper::getCompanyInfo();
        $createdDate=isset($companyInfo['incorporation_date']) ? $companyInfo['incorporation_date'] : '';
        $currentdate= date('Y-m-d');
        $classId = isset($_REQUEST['classId']) ? $_REQUEST['classId'] : '';
        $feesType = isset($_REQUEST['feesType']) ? $_REQUEST['feesType'] : '';
        $studentId = isset($_REQUEST['studentId']) ? $_REQUEST['studentId'] : '';
        $partyId = isset($_REQUEST['partyId']) ? $_REQUEST['partyId'] : '';
        $classNameList = \app\components\Helper::getAllGrade();
        $academicYearId = isset($_SESSION['academicYearId']) ? $_SESSION['academicYearId'] : '';

        //If academic year ID not set, get the latest.
        if (empty($academicYearId)) {
            $latestAcademicYear = AcademicYear::find()->orderBy(['id' => SORT_DESC])->one();
            if ($latestAcademicYear) {
                $academicYearId = $latestAcademicYear->id;
                $_SESSION['academicYearId'] = $academicYearId; // Set session
            } else {
                $academicYearId = null;  // or handle the case where there are no academic years
            }
        }

        $studentNameList = \app\components\Helper::getAllCurrentAcademicYearStudents($academicYearId);

        $feesTypeList = \app\components\Helper::getAllFeesType();
        $partyNameList = \app\components\Helper::getAllParties();
        $internalExpenseInfo = Transaction::find()->where(['academic_year' => $academicYearId])->andwhere(['transaction_type' => 2])->asArray()->all();
        $overallInternalExpense = 0;
        foreach ($internalExpenseInfo as $internalExpenseValue) {
          $overallInternalExpense = $overallInternalExpense+$internalExpenseValue['total_amount'];
        }
        $domainUrl = Yii::$app->params['domain_url'];
        $academicYear=1;
        if(!empty($academicYearId)){
          $getAcadmicYear = AcademicYear::find()->where(['id'=>$academicYearId])->asArray()->one();

          $academicYear= isset($getAcadmicYear['academic_year'])? $getAcadmicYear['academic_year']:'';
        }
        $getRenewalData=Renewal::find()->asArray()->all();
        //calling  the getAcademicYears function to access the `helper` to populate dropdown  at the view

        $academicYearsList= Helper::getAcademicYears();

       // Fetch all sums in a single query
$result = Transaction::find()
->select([
   
   'income_this_month' => 'SUM(
    CASE 
        WHEN academic_year = :academicYearId
        AND type = 1
        AND transaction_type IN (1, 7, 10)
        AND MONTH(transaction_date) = MONTH(CURDATE())
        AND YEAR(transaction_date) = YEAR(CURDATE())
        THEN total_amount
        ELSE 0
    END
)',
    'expense_this_month' => 'SUM(CASE WHEN academic_year = :academicYearId AND type = 2 AND MONTH(transaction_date) = MONTH(CURDATE()) AND YEAR(transaction_date) = YEAR(CURDATE()) THEN total_amount ELSE 0 END)',
    'income_this_year' => 'SUM(CASE WHEN academic_year = :academicYearId AND type = 1  AND transaction_type IN (1, 7, 10) AND YEAR(transaction_date) = YEAR(CURDATE()) THEN total_amount ELSE 0 END)',
    'expense_this_year' => 'SUM(CASE WHEN academic_year = :academicYearId AND type = 2 AND YEAR(transaction_date) = YEAR(CURDATE()) THEN total_amount ELSE 0 END)',
])
->params([':academicYearId' => $academicYearId])
->asArray()
->one(); // Fetch all the data in one go

// Extract values from the result

$getincomeThisMonth = Helper::formatIndianCurrency($result['income_this_month']);
$getexpenseThisMonth = Helper::formatIndianCurrency($result['expense_this_month']);
$getincomeThisYear = Helper::formatIndianCurrency($result['income_this_year']);
$getexpenseThisYear =Helper::formatIndianCurrency($result['expense_this_year']);
$getincomeThisYearwost = $result['income_this_year'];
$getexpenseThisYearwost =$result['expense_this_year'];
// Calculate profit or loss
$profitOrLossThisYear = $getincomeThisYearwost - $getexpenseThisYearwost;
$profitlossDisplay=Helper::formatIndianCurrency($profitOrLossThisYear);

$schoolCode = Helper::getSchoolCode();
    // Get all counts in a single query by selecting and grouping by necessary fields
$counts = StudentCourses::find()
->joinWith('studentmaster')
->where([$schoolCode.'student_courses.academic_year' => $academicYearId])

->select([
   
    'active_students' => 'SUM(CASE WHEN '.$schoolCode.'student_courses.course_status IN (1) THEN 1 ELSE 0 END)',

    'inactive_students' => 'SUM(CASE WHEN '.$schoolCode.'student_courses.course_status = 0 THEN 1 ELSE 0 END)'
   
])
->asArray()
->one();  // Fetch all counts in one query


// Extract counts from the result

$getActiveStudentsCount = $counts['active_students'];
$getInactiveStudentsCount = $counts['inactive_students'];


      return $this->render('dashboard_data',['getRenewalData'=>$getRenewalData,'academicYear'=>$academicYear,'getActiveStudentsCount'=>$getActiveStudentsCount,'getInactiveStudentsCount'=>$getInactiveStudentsCount,'profitOrLossThisYear'=>$profitlossDisplay,'getincomeThisYear'=>$getincomeThisYear,'getexpenseThisYear'=>$getexpenseThisYear,'getincomeThisMonth'=>$getincomeThisMonth,'getexpenseThisMonth'=>$getexpenseThisMonth,'homeUrl'=>$homeUrl,'createdDate'=>$createdDate,'classId'=>$classId,'partyId'=>$partyId,'feesType'=>$feesType,'overallInternalExpense'=>$overallInternalExpense,
      'profitofyear'=>$profitOrLossThisYear,
      'classNameList'=>$classNameList,'feesTypeList'=>$feesTypeList,'domainUrl'=>$domainUrl,'studentId'=>$studentId,'studentNameList'=>$studentNameList,'partyNameList'=>$partyNameList,'academicYearId'=>$academicYearId,'academicYearsList'=>$academicYearsList]);
      }
    
}