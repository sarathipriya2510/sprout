<?php

namespace app\components;
use app\models\CompanyInfo;
use yii\helpers\ArrayHelper;
use app\models\Grade;
use app\models\Section;
use app\models\Parties;
use app\models\Designation;
use app\models\Employees;
use app\models\BankAccount;
use app\models\BloodGroup;
use app\models\FeesStructure;
use app\models\AcademicYear;
use app\models\ExpenseCategory;
use app\models\FeesType;
use app\models\Transaction;
use app\models\Invoice;
use app\models\StudentMaster;
use app\models\StudentCourses;
use app\models\ReferenceType;
use app\models\Employee;
use app\models\CashHistory;
use app\models\AuthItem;
use app\models\Category;
use app\models\Item;
use app\models\SpecialProgramNames;
use app\models\SpecialProgramStudents;
use app\models\SpecialProgramFeesCategory;
use app\models\NotAttentedTermsHistory;
use app\models\StockMaintanance;
use app\models\Suppliers;
use app\models\Logo;
use app\models\Subject;
use app\models\Staff;
use app\models\ClassTiming;
use Yii;

class Helper {

    public static function getAllUsers() {
        $usersDetails = AuthItem::find()->where(['AND',['type'=>1],['!=','name','admin']])->asArray()->all();
    //    pr($usersDetails);
        $userslist = [];
        foreach ($usersDetails as $usersData) {
        $userRole = ucfirst($usersData['name']);
        $userslist[$usersData['name']] = $userRole;
        }
        return $userslist;
    }
    public static function getAllUsersnew() {
        $usersDetails = AuthItem::find()->where(['type'=>1])->asArray()->all();
    //    pr($usersDetails);
        $userslist = [];
        foreach ($usersDetails as $usersData) {
        $userRole = ($usersData['name']);
        $userslist[$usersData['name']] = $userRole;
        }
        return $userslist;
    }
   
    public static function getAlluserList() {
        $usersList=[];
        $getUsersData=Employee::find()->asArray()->all();
        // pr($getUsersData);
        if(!empty($getUsersData)){
        foreach($getUsersData as $userdata){
        $usersList[$userdata['id']]=ucfirst($userdata['username']);
        }
    }
        return $usersList;

    } 
    
    public static function getAllBloodGroup() {
        $bloodGroupDetails = BloodGroup::find()->orderBy(['id' => SORT_DESC])->asArray()->all();
        $bloodGroupList = [];
        foreach ($bloodGroupDetails as $bloodGroupData) {
        $bloodGroup = $bloodGroupData['blood_group'];
        $bloodGroupList[$bloodGroupData['id']] = $bloodGroup;
        }
        return $bloodGroupList;
    }
    public static function getAllExpenseCategory() {
        $expenseCategoryDetails = ExpenseCategory::find()->orderBy(['id' => SORT_DESC])->asArray()->all();
        $expenseCategoryList = [];
        foreach ($expenseCategoryDetails as $expenseCategoryData) {
        $expenseCategory = ucfirst($expenseCategoryData['expense_category']);
        $expenseCategoryList[$expenseCategoryData['id']] = $expenseCategory;
        }
        return $expenseCategoryList;
    }
    public static function getAllAcademicYear() {
        $academicYearDetails = AcademicYear::find()->orderBy(['id' => SORT_DESC])->asArray()->all();
        $academicYearList = [];
        foreach ($academicYearDetails as $academicYearData) {
        $academicYear = ucfirst($academicYearData['academic_year']);
        $academicYearList[$academicYearData['id']] = $academicYear;
        }
        // $removed = array_shift($academicYearList);
        // pr($academicYearList);
        return $academicYearList;
    }
    public static function getAllGrade() {
        $gradeDetails = Grade::find()->asArray()->all();
        $gradeList = [];
        foreach ($gradeDetails as $gradeData) {
        $gradeName = ucfirst($gradeData['grade_name']);
        $gradeList[$gradeData['id']] = $gradeName;
        }
        return $gradeList;
    }
    public static function getAllSection() {
        $sectionDetails = Section::find()->asArray()->all();
        $sectionList = [];
        foreach ($sectionDetails as $sectionData) {
        $sectionName = ucfirst($sectionData['section_name']);
        $sectionList[$sectionData['id']] = $sectionName;
        }
        return $sectionList;
    }
    public static function getAllFeesType() {
        $feesDetails = FeesType::find()->asArray()->all();
        $feesTypeList = [];
        foreach ($feesDetails as $feesData) {
        $feesType = ucfirst($feesData['fees_type']);
        $feesTypeList[$feesData['id']] = $feesType;
        }
        return $feesTypeList;
    }
    public static function getAllParties() {
        $partiesDetails = Parties::find()->asArray()->all();
        $partiesList = [];
        foreach ($partiesDetails as $partyData) {
        $partyName = ucfirst($partyData['party_name']);
        $partiesList[$partyData['id']] = $partyName;
        }
        return $partiesList;
    }
    public static function getAllReferenceType() {
        $referenceDetails = ReferenceType::find()->asArray()->all();
        $referenceTypeList = [];
        foreach ($referenceDetails as $referenceData) {
        $referenceType = ucfirst($referenceData['reference_type']);
        $referenceTypeList[$referenceData['id']] = $referenceType;
        }
        return $referenceTypeList;
    }
    public static function getAllSuppliers() {
        $supplierDetails = Suppliers::find()->asArray()->all();
        $supplierList = [];
        foreach ($supplierDetails as $supplierData) {
        $supplierName = ucfirst($supplierData['supplier_name']);
        $supplierList[$supplierData['id']] = $supplierName;
        }
        return $supplierList;
    }
    public static function getAllCategory() {
        $categoryDetails = Category::find()->asArray()->all();
        $categoryList = [];
        foreach ($categoryDetails as $categoryData) {
        $category = ucfirst($categoryData['category']);
        $categoryList[$categoryData['id']] = $category;
        }
        return $categoryList;
    }
    

    public static function getAllItem() {
        $itemDetails = Item::find()->asArray()->all();
        $itemList = [];
        foreach ($itemDetails as $itemData) {
        $item = ucfirst($itemData['item']);
        $itemList[$itemData['id']] = $item;
        }
        return $itemList;
    }

   

    public static function getSupplierName($supplierId) {
        $suppliersDetails = Suppliers::find()->where(['id'=>$supplierId])->asArray()->one();
        $supplierName = ucfirst($suppliersDetails['supplier_name']);
        return $supplierName;
    }
  
    public static function getAllSpecialProgramNames() {
        $programDetails = SpecialProgramNames::find()->asArray()->all();
        $programNameList = [];
        foreach ($programDetails as $programData) {
        $programName = isset($programData['special_program_name']) ? ucfirst($programData['special_program_name']):'';
        $programNameList[$programData['id']] = $programName;
        }
        return $programNameList;
    }
    public static function formatIndianCurrency($amount)
    {
        $amount = number_format($amount ?? 0, 2, '.', '');
        $amount_parts = explode('.', $amount); // Split into whole number and decimal
        $whole_number = $amount_parts[0];
        $decimal = isset($amount_parts[1]) ? $amount_parts[1] : '00';
    
        // Format the whole number for Indian numbering system
        if (strlen($whole_number) > 3) {
            $last3 = substr($whole_number, -3);
            $rest = substr($whole_number, 0, -3);
            $rest = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $rest); // Add commas every 2 digits
            $formatted_whole_number = $rest . ',' . $last3;
        } else {
            $formatted_whole_number = $whole_number;
        }
        return '₹' . $formatted_whole_number;
        // return '₹' . $formatted_whole_number . '.' . $decimal;
    }
    public static function getAllCurrentAcademicstudentssibling($academicYearId) {
        
        $schoolCode = Helper::getSchoolCode();

        $courseDetails = StudentCourses::find()->joinwith('studentmaster')->where([$schoolCode.'student_courses.academic_year'=>$academicYearId])->andwhere(['!=',$schoolCode.'student_courses.course_status',0])->asArray()->all();
        // pr($courseDetails);
        $studentNameList = [];
        foreach ($courseDetails as $courseData) {
        $studentName = isset($courseData['studentmaster']['first_name']) ? ucfirst($courseData['studentmaster']['first_name']).' '.ucfirst($courseData['studentmaster']['last_name']) :'';
        $studentNameList[$courseData['studentmaster']['id']] = $studentName;
        }
        return $studentNameList;
    }

    public static function getEmployeeId() {
        $getLastRecord = Employee::find()->orderBy(['id' => SORT_DESC])->asArray()->one();
        if(isset($_GET['id'])) {
            $autoId=$_GET['id'];
        } else {
            if (!empty($getLastRecord)) {
                $lastId = $getLastRecord['id'];
                $autoId = $lastId + 1;
            } else {
                $autoId = 1;
            }
        }
        $strpadnumber = str_pad($autoId, 5, '0', STR_PAD_LEFT);
//$employeeId = 'EID/'.date('Y').'/'.$strpadnumber;
         $autocode = Logo::find()->where(['status'=>1])->orderBy(['id' => SORT_DESC])->asArray()->one();
                $autocodeId = $autocode['short_code'];

       $employeeId = $autocodeId.'/'.'UID/'.date('Y').'/'.$strpadnumber;
       //$employeeId = 'MQS/UID/'.date('Y').'/'.$strpadnumber;
        return  $employeeId;
    }


    
    public static function getSchoolCode() {
        $user = \Yii::$app->user->identity;
        $companyCode = !empty($user->company_code) ? $user->company_code.'_' : '';
        return isset($companyCode)? $companyCode :'';
    }

    public static function getAllCurrentAcademicYearStudents($academicYearId) {
      
        $schoolCode = Helper::getSchoolCode();
// pr($companyCode);
        $courseDetails = StudentCourses::find()->joinwith('studentmaster')->where([$schoolCode.'student_courses.academic_year'=>$academicYearId])->andwhere(['!=',$schoolCode.'student_courses.course_status',0])->asArray()->all();
        // pr($courseDetails);
        $studentNameList = [];
        foreach ($courseDetails as $courseData) {
        $studentName = isset($courseData['studentmaster']['first_name']) ? ucfirst($courseData['studentmaster']['first_name']).' '.ucfirst($courseData['studentmaster']['last_name']) :'';
        $studentNameList[$courseData['id']] = $studentName;
        }
        return $studentNameList;
    }

    public static function getPartyName($partyId) {
        $partyDetails = Parties::find()->where(['id'=>$partyId])->asArray()->one();
        $partyName = ucfirst($partyDetails['party_name']);
        return $partyName;
    }
  
    public static function getSpecialProgramName($programId) {
        $programDetails = SpecialProgramNames::find()->where(['id'=>$programId])->asArray()->one();
        $programName = isset($programDetails['special_program_name']) ? ucfirst($programDetails['special_program_name']):'';
        return $programName;
    }

    public static function getSpecialProgramFeesCategory($categoryId) {
        $feesCategoryDetails = SpecialProgramFeesCategory::find()->where(['id'=>$categoryId])->asArray()->one();
        $feesCategory = isset($feesCategoryDetails['fees_category']) ? ucfirst($feesCategoryDetails['fees_category']):'';
        return $feesCategory;
    }

    public static function getSpecialProgramCategory($programId) {
        $spProgramDetails = SpecialProgramNames::find()->where(['id'=>$programId])->asArray()->one();
        $category = isset($spProgramDetails['category']) ? ucfirst($spProgramDetails['category']):'';
        return $category;
    }

    public static function getStudentName($studentId) {
        $studentDetails = StudentMaster::find()->where(['id'=>$studentId])->asArray()->one();
        // pr($studentDetails);
        $studentName = ucfirst($studentDetails['first_name']);
        return $studentName;
    }
  

    public static function getAcademicYearInfo($academicYear) {
        $academicYearDetails = AcademicYear::find()->where(['id'=>$academicYear])->asArray()->one();
        // pr($academicYearDetails);
        $academicYear = isset($academicYearDetails['academic_year']) ? $academicYearDetails['academic_year'] :'';
        return $academicYear;
    }
    public static function getAllFeesTypeInfo($class) {
        $schoolCode = Helper::getSchoolCode();
        $feesStructureDetails = FeesStructure::find()->joinwith('invoice')->where([$schoolCode.'fees_structure.grade_id'=>$class])->andwhere([$schoolCode.'invoice.paid_amount'=>null])->asArray()->all();
        // pr($feesStructureDetails);
        $feesTypeList = [];
        foreach ($feesStructureDetails as $feesTypeData) {
        $feesType = \app\components\Helper::getFeesTypeInfo($feesTypeData['fees_type']);
        $feesTypeList[$feesTypeData['id']] = $feesType;
        }
        return $feesTypeList;
    }
    public static function getFeesType($class,$academicYear) {
        $feesStructureDetail = FeesStructure::find()->where(['academic_year'=>$academicYear])->andwhere(['grade_id'=>$class])->asArray()->all();
        // pr($feesStructureDetail);
        $feesTypeLists = [];
        foreach ($feesStructureDetail as $feesType) {
        $feesTypeName = \app\components\Helper::getFeesTypeInfo($feesType['fees_type']);
        $feesTypeLists[$feesType['id']] = $feesTypeName;
        }
        return $feesTypeLists;
    }
    public static function getBloodGroupInfo($bloodGroup) {
        $bloodGroupDetails = BloodGroup::find()->where(['id'=>$bloodGroup])->asArray()->one();
        // pr($bloodGroupDetails);
        $bloodGroupName = $bloodGroupDetails['blood_group'];
        return $bloodGroupName;
    }

    

    public static function getExpenseCategory($expenseCategoryId) {
        $expenseCategoryDetails = ExpenseCategory::find()->where(['id'=>$expenseCategoryId])->asArray()->one();
        $expenseCategory = isset($expenseCategoryDetails['expense_category']) ? ucfirst($expenseCategoryDetails['expense_category']):'';
        return $expenseCategory;
    }
    
    public static function getUsersInfo($roleId) {
        $usersDetails = AuthItem::find()->where(['id'=>$roleId])->asArray()->one();
        // pr($usersDetails);
        $role = ucfirst($usersDetails['name']);
        return $role;
    }
    public static function getGradeInfo($gradeId) {
        $gradeDetails = Grade::find()->where(['id'=>$gradeId])->asArray()->one();
        // pr($gradeDetails);
        $gradeName = isset($gradeDetails['grade_name']) ? $gradeDetails['grade_name'] :'';
        return $gradeName;
    }
    public static function getFeesTypeInfo($feesType) {
        // $feesStructureDetails = FeesStructure::find()->where(['id'=>$feesType])->asArray()->one();
        $feesTypeDetails = FeesType::find()->where(['id'=>$feesType])->asArray()->one();
        // pr($feesTypeDetails);
        $feesType = ucfirst($feesTypeDetails['fees_type']);
        return $feesType;
    }
    public static function feesTypeInfo($feesType) {
        // $feesStructureDetails = FeesStructure::find()->where(['id'=>$feesType])->asArray()->one();
        $feesTypeDetails = FeesType::find()->where(['id'=>$feesType])->asArray()->one();
        // pr($feesTypeDetails);
        $feesType = ucfirst($feesTypeDetails['fees_type']);
        return $feesType;
    }
//     public static function getPaymentStatus($courseId) {
//         $studentCourseInfo = StudentCourses::find()->joinwith('studentmaster')->where(['student_courses.id'=>$courseId])->asArray()->one();
//     // pr($studentCourseInfo);
//     $paymentDate = isset($_REQUEST['paymentDate']) ? date('Y-m-d', strtotime($_REQUEST['paymentDate'])) : '';
//       $invoiceInfo = Invoice::find()->where(['course_id'=>$courseId])->asArray()->all();
//     //  pr($invoiceInfo);
//     if($studentCourseInfo['course_status']==1){
//       if(empty($invoiceInfo)){
//         $pendingFeesTypeList = FeesStructure::find()->where(['grade_id'=>$studentCourseInfo['class']])->andwhere(['academic_year'=>$studentCourseInfo['academic_year']])->asArray()->all();
//       }else{
//         foreach ($invoiceInfo as $key2 => $invoice) {
//           $feesTypeId[] = $invoice['fees_type'];
//         $pendingFeesTypeList = FeesStructure::find()->where(['grade_id'=>$studentCourseInfo['class']])->andwhere(['academic_year'=>$studentCourseInfo['academic_year']])
//         ->andwhere(['NOT IN','fees_type',$feesTypeId])->asArray()->all();
//       }
//   }
// }else{
//     if(empty($invoiceInfo)){
//         $pendingFeesTypeList = FeesStructure::find()->where(['grade_id'=>$studentCourseInfo['class']])->andwhere(['academic_year'=>$studentCourseInfo['academic_year']])->andwhere(['NOT IN','fees_type',1])->asArray()->all();
//       }else{
//         foreach ($invoiceInfo as $key2 => $invoice) {
//           $feesTypeId[] = $invoice['fees_type'];
//         $pendingFeesTypeList = FeesStructure::find()->where(['grade_id'=>$studentCourseInfo['class']])->andwhere(['academic_year'=>$studentCourseInfo['academic_year']])
//         ->andwhere(['AND',['NOT IN','fees_type',$feesTypeId],['NOT IN','fees_type',1]])->asArray()->all();
//       }
//   }
// }
// // pr($pendingFeesTypeList);
//     $feesDataContainer = [];
//     $totalAmount = 0;
//     if (!empty($pendingFeesTypeList)) {
//       foreach ($pendingFeesTypeList as $feesStructureDetails) {
//         $totalAmount =$totalAmount+$feesStructureDetails['amount'];
//         $feesStructureData['feesCategoryId'] = isset($feesStructureDetails['fees_type']) ? $feesStructureDetails['fees_type'] : '';
//         $feesStructureData['feesCategory'] = isset($feesStructureDetails['fees_type']) ? \app\components\Helper::getFeesTypeInfo($feesStructureDetails['fees_type']) : '';
//         $feesStructureData['dueDate'] = isset($feesStructureDetails['due_date']) ? date('d-m-Y', strtotime($feesStructureDetails['due_date'])) : '';
//         $feesStructureData['amount'] = isset($feesStructureDetails['amount']) ? $feesStructureDetails['amount'] : '0.00';
//         $feesStructureData['totalAmount'] = isset($totalAmount) ? number_format($totalAmount, 2, '.', ',') : '';
//         $feesDataContainer[] = $feesStructureData;
//       }
//     }
//     return $feesDataContainer;
// }

public static function getPaymentStatus($courseId) {
    $studentCourseInfo = StudentCourses::find()->where(['id' => $courseId])->orderby(['id' => SORT_DESC])->asArray()->one();
    $invoiceInfo = Invoice::find()->where(['student_id'=>$studentCourseInfo['student_id']])->andwhere(['course_id'=>$courseId])->asArray()->all();
    $pendingFeesTypeList = [];
    $totalAmount = 0;
      if($studentCourseInfo['course_status']==1){
      $pendingFeesTypeList = FeesStructure::find()->where(['grade_id'=>$studentCourseInfo['class']])->andwhere(['academic_year'=>$studentCourseInfo['academic_year']])->asArray()->all();
      }else{
        $pendingFeesTypeList = FeesStructure::find()->where(['grade_id'=>$studentCourseInfo['class']])->andwhere(['academic_year'=>$studentCourseInfo['academic_year']])
        ->andwhere(['!=','fees_type',1])->asArray()->all();    
      }
//   pr($studentCourseInfo);
  $feesDataContainer = [];
  $totalAmount = 0;
  if (!empty($pendingFeesTypeList)) {
    foreach ($pendingFeesTypeList as $feesStructureDetails) {
      $paidAmount = Invoice::find()->where(['fees_type'=>$feesStructureDetails['fees_type']])->andwhere(['course_id'=>$courseId])->sum('paid_amount');
      if($paidAmount!=$feesStructureDetails['amount']){
      $feesStructureData['feesType'] = isset($feesStructureDetails['fees_type']) ? \app\components\Helper::getFeesTypeInfo($feesStructureDetails['fees_type']) : '';
      $feesStructureData['dueDate'] = isset($feesStructureDetails['due_date']) ? date('d-m-Y', strtotime($feesStructureDetails['due_date'])) : '';
        $feesStructureData['amount'] = $feesStructureDetails['amount'];
          $feesStructureData['paidAmount'] = $paidAmount;
          $feesStructureData['payableAmount'] = $feesStructureDetails['amount']-$paidAmount;
        $totalAmount =$totalAmount+$feesStructureData['payableAmount'];
      $feesStructureData['totalAmount'] = isset($totalAmount) ? number_format($totalAmount, 2, '.', ',') : '';
      $feesDataContainer[] = $feesStructureData;
    }
  }
  }
return $feesDataContainer;
}

public static function getInvoiceInfo($studentId) {
    $schoolCode = Helper::getSchoolCode();
$studentId = isset($_REQUEST['studentId']) ? $_REQUEST['studentId'] : '';
    $studentInfo = SpecialProgramStudents::find()->joinwith('specialprogramnames')->where([$schoolCode.'special_program_students.id'=>$studentId])->asArray()->one();
    $currentDate = date('Y-m-d',strtotime(date('d-m-Y')));
     $pendingPaymentList = [];
      $admissionDate = date('Y-m-d', strtotime($studentInfo['admission_date']));
      if($studentInfo['status']==1){
      while (strtotime($admissionDate) <= strtotime($currentDate)) {
        $paymentMonthValue = date('Y-m-d', strtotime($admissionDate));
        $paymentMonth = date('Y-m', strtotime($admissionDate));
        $notAttentedCourseInfo = NotAttentedTermsHistory::find()->where(['sp_student_id' => $studentId])->andwhere(['payment_month' => $paymentMonth])->asArray()->one();
        $courseData['NA'] = $notAttentedCourseInfo;
        $paidAmount = Invoice::find()->where(['special_program_student_id' => $studentId])->andwhere(['payment_month' => $paymentMonth])->sum('paid_amount');
        $courseData['paymentMonthName'] = date('F', strtotime($paymentMonthValue));
        $courseData['paymentMonth'] = date('Y-m', strtotime($admissionDate));
        $courseData['totalAmount'] = isset($studentInfo['specialprogramnames']['amount']) ? number_format((float) $studentInfo['specialprogramnames']['amount'], 2, '.', '') : '0.00';
        $courseData['paidAmount'] = isset($paidAmount) ? number_format((float) $paidAmount, 2, '.', '') : '0.00';
        $payableAmount = $courseData['totalAmount'] - $courseData['paidAmount'];
        $courseData['payableAmount'] = isset($payableAmount) ? number_format((float) $payableAmount, 2, '.', '') : '0.00';
        $pendingPaymentList[]=$courseData;  
        $admissionDate = date('01 M Y', strtotime($admissionDate . '+ 1 month'));
    }
          }
          // pr($pendingPaymentList);
      return $pendingPaymentList;
    }

    // public static function getFeesTypeName($feesType) {
    //     $feesTypeDetails = FeesType::find()->where(['id'=>$feesStructureDetails['fees_type']])->asArray()->one();
    //     // pr($feesTypeDetails);
    //     $feesType = ucfirst($feesTypeDetails['fees_type']);
    //     return $feesType;
    // }
    public static function getSectionInfo($section) {
        $sectionDetails = Section::find()->where(['id'=>$section])->asArray()->one();
        // pr($sectionDetails);
        $section = isset($sectionDetails['section_name']) ?ucfirst($sectionDetails['section_name']) :'';
        return $section;
    }
    public static function getAllDesignation() {
        $designationDetails = Designation::find()->orderBy(['id' => SORT_DESC])->asArray()->all();
        $designationList = [];
        foreach ($designationDetails as $designationData) {
        $designation = ucfirst($designationData['designation']);
        $designationList[$designationData['id']] = $designation;
        }
        return $designationList;
    }

    public static function getAllEmployees() {
        $employeeDetails = Employees::find()->asArray()->all();
        $employeesList = [];
        foreach ($employeeDetails as $employee) {
        $employeeName = ucfirst($employee['employee_name']);
        $employeesList[$employee['id']] = $employeeName;
        }
        return $employeesList;
    }
    public static function getActiveEmployees() {
        $employeeDetails = Employees::find()->where(['relieving_date'=>NULL])->asArray()->all();
        $employeesList = [];
        foreach ($employeeDetails as $employee) {
        $employeeName = ucfirst($employee['employee_name']);
        $employeesList[$employee['id']] = $employeeName;
        }
        return $employeesList;
    }
  
    public static function getReferenceTypeInfo($referenceType) {
        $referenceTypeDetails = ReferenceType::find()->where(['id'=>$referenceType])->asArray()->one();
        // pr($referenceTypeDetails);
        $referenceType = ucfirst($referenceTypeDetails['reference_type']);
        return $referenceType;
    }

    public static function getStudentInfo() {
        $studentDetails = StudentMaster::find()->asArray()->all();
        $studentsList = [];
        foreach ($studentDetails as $studentData) {
        $studentName = ucfirst($studentData['first_name']).' '.ucfirst($studentData['father_name']);
        $studentsList[$studentData['id']] = $studentName;
        }
        return $studentsList;
     }
     public static function getSiblingInfo($sibling) {
        $bloodGroupDetails = StudentMaster::find()->where(['sibling'=>$sibling])->asArray()->one();
        // pr($bloodGroupDetails);
        $bloodGroupName = $bloodGroupDetails['sibling'];
        return $bloodGroupName;
    }

     public static function getSpecialProgramStudentsInfo() {
        
        $academicYearId = isset($_SESSION['academicYearId']) ? $_SESSION['academicYearId'] :'';
        $studentDetails = SpecialProgramStudents::find()->where(['academic_year'=>$academicYearId])->asArray()->all();
        $studentsList = [];
        foreach ($studentDetails as $studentData) {
        $studentName = ucfirst($studentData['student_name']);
        $studentsList[$studentData['id']] = $studentName;
        }
        return $studentsList;
     }

     public static function getSpecialProgramStudentName($studentId) {
        $spStudentDetails = SpecialProgramStudents::find()->where(['id'=>$studentId])->asArray()->one();
        $studentName = ucfirst($spStudentDetails['student_name']);
        return $studentName;
     }

     public static function getAllSpecialProgramFeesCategory() {
        $feesCategoryDetails = SpecialProgramFeesCategory::find()->asArray()->all();
        $feesCategoryList = [];
        foreach ($feesCategoryDetails as $feesCategoryData) {
        $feesCategory = ucfirst($feesCategoryData['fees_category']);
        $feesCategoryList[$feesCategoryData['id']] = $feesCategory;
        }
        return $feesCategoryList;
     }

     public static function getDesignation($designationId) {
        $designationDetails = Designation::find()->where(['id'=>$designationId])->asArray()->one();
        $designation =isset($designationDetails['designation'])? ucfirst($designationDetails['designation']):'';
        return $designation;
    }
   
    public static function getEmployeeName($employeeId) {
        $employeeDetails = Employees::find()->where(['id'=>$employeeId])->asArray()->one();
        $employeeName = ucfirst($employeeDetails['employee_name']);
        return $employeeName;
    }

     public static function getBankAccount($bankId) {
        $bankAccountDetails = BankAccount::find()->where(['id'=>$bankId])->asArray()->one();
        $bankAccount = ucfirst($bankAccountDetails['account_holder_name']).' ('.ucfirst($bankAccountDetails['bank_name']).')';
        return $bankAccount;
    }

    // public static function getAllBankAccount()
    // {
    //     $schoolCode = self::getSchoolCode();
    //     $schoolCode = trim($schoolCode, '_');
    //     $bankAccounts = \app\models\BankAccount::find()
    //         ->where(['delete_status' => 0])  // ADDED SCHOOL CODE PREFIX!
    //         ->select(['bank_name', 'id'])
    //         ->asArray()
    //         ->all();

    //     return ArrayHelper::map($bankAccounts, 'id', 'bank_name');
    // }

    public static function getAllBankAccount() {
        $bankAccountDetails = BankAccount::find()->where(['delete_status'=>0])->asArray()->all();
        $bankNameList = [];
        foreach ($bankAccountDetails as $bankAccountData) {
        $bankName = ucfirst($bankAccountData['account_holder_name']).' ('.ucfirst($bankAccountData['bank_name']).')';
        $bankNameList[$bankAccountData['id']] = $bankName;
        }
        return $bankNameList;
    }


     public static function getCurrentCashBalance() {
        $cashCredit  =Transaction::find()->where(['type'=>1])->andwhere(['payment_mode'=>1])->sum('total_amount');
        $cashDebit  =Transaction::find()->where(['type'=>2])->andwhere(['payment_mode'=>1])->andwhere(['!=','source_type',11])->andwhere(['!=','source_type',10])->sum('total_amount');
      //  pr($cashCredit);
        $transferAmount = CashHistory::find()->sum('transfer_amount');
           $cashBalance= $cashCredit-($transferAmount+$cashDebit);
            return $cashBalance;
     }
     public static function getCurrentBankBalance($bankId) {
        // pr($bankId);
        $bankCredit  =Transaction::find()->where(['type'=>1])->andwhere(['OR',['payment_mode'=>2],['payment_mode'=>3],['payment_mode'=>4]])->andwhere(['bank_id'=>$bankId])->sum('total_amount');
        $bankDebit  =Transaction::find()->where(['type'=>2])->andwhere(['OR',['payment_mode'=>2],['payment_mode'=>3],['payment_mode'=>4]])->andwhere(['bank_id'=>$bankId])->sum('total_amount');
        $bankBalance=$bankCredit-$bankDebit;
        // pr($bankDebit);
        return $bankBalance;
     }
   
     public static function getBankTransferAmount($bankId) {
        $academicYearId = isset($_SESSION['academicYearId']) ? $_SESSION['academicYearId'] :'';
        $bankTransferAmount = CashHistory::find()->where(['transfer_type'=>4])->andwhere(['bank_id'=>$bankId])
        ->andwhere(['academic_year'=>$academicYearId])->sum('transfer_amount');
        return $bankTransferAmount;
    }
    
     public static function getCurrentPettycashBalance() {
        $pettycashCredit  =Transaction::find()->where(['type'=>1])->andwhere(['!=','transaction_type',3])->andwhere(['payment_mode'=>5])->sum('total_amount');
        $pettycashDebit  =Transaction::find()->where(['type'=>2])->andwhere(['payment_mode'=>5])->sum('total_amount');
        $pettycashBalanceAmount=$pettycashCredit-$pettycashDebit;
        return $pettycashBalanceAmount;
     }

     public static function getPettycashCredit() {
        $pettycashCreditAmount  =Transaction::find()->where(['type'=>1])->andwhere(['payment_mode'=>5])->sum('total_amount');
        return $pettycashCreditAmount;
     }
     public static function getPettycashDebit() {
        $pettycashDebitAmount  =Transaction::find()->where(['type'=>2])->andwhere(['payment_mode'=>5])->sum('total_amount');
        return $pettycashDebitAmount;
     }
   
    public static function getCompanyInfo() {
        return CompanyInfo::find()->one();
    }
   
    public static function getAddress($clientInfo) {
        $address = $clientInfo['street'].', '.$clientInfo['city'].",<br>".$clientInfo['state'].", Pin Code ".$clientInfo['pincode'].', '.$clientInfo['country'];
        return $address;
    }

    public static function get_timeago($ptime) {
        $estimate_time = time() - $ptime;

        if ($estimate_time < 1) {
            return 'less than 1 second ago';
        }

        $condition = array(
            12 * 30 * 24 * 60 * 60 => 'year',
            30 * 24 * 60 * 60 => 'month',
            24 * 60 * 60 => 'day',
            60 * 60 => 'hour',
            60 => 'minute',
            1 => 'second'
        );

        foreach ($condition as $secs => $str) {
            $d = $estimate_time / $secs;

            if ($d >= 1) {
                $r = round($d);
                return $r . ' ' . $str . ( $r > 1 ? 's' : '' ) . ' ago';
            }
        }
    }
    

    public static function numtowords2($number){
       
            $no = floor($number);
            $point = round($number - $no, 2) * 100;
            $hundred = null;
            $digits_1 = strlen($no);
            $i = 0;
            $str = array();
            $words = array('0' => '', '1' => 'one', '2' => 'two',
                '3' => 'three', '4' => 'four', '5' => 'five', '6' => 'six',
                '7' => 'seven', '8' => 'eight', '9' => 'nine',
                '10' => 'ten', '11' => 'eleven', '12' => 'twelve',
                '13' => 'thirteen', '14' => 'fourteen',
                '15' => 'fifteen', '16' => 'sixteen', '17' => 'seventeen',
                '18' => 'eighteen', '19' =>'nineteen', '20' => 'twenty',
                '30' => 'thirty', '40' => 'forty', '50' => 'fifty',
                '60' => 'sixty', '70' => 'seventy',
                '80' => 'eighty', '90' => 'ninety');
            $digits = array('', 'hundred', 'thousand', 'lakh', 'crores');
            while ($i < $digits_1) {
                $divider = ($i == 2) ? 10 : 100;
                $number = floor($no % $divider);
                $no = floor($no / $divider);
                $i += ($divider == 10) ? 1 : 2;
                if ($number) {
                    $plural = (($counter = count($str)) && $number > 9) ? 's' : null;
                    $hundred = ($counter == 1 && $str[0]) ? ' and ' : null;
                    $str [] = ($number < 21) ? $words[$number] .
                        " " . $digits[$counter] . $plural . " " . $hundred
                        :
                        $words[floor($number / 10) * 10]
                        . " " . $words[$number % 10] . " "
                        . $digits[$counter] . $plural . " " . $hundred;
                } else $str[] = null;
            }

            // pr($plural);
            $str = array_reverse($str);
            $resultstr = implode('', $str);
            $result=$resultstr.'Only';
            
            $points = ($point) ?
                "." . $words[$point / 10] . " " . 
                    $words[$point = $point % 10] : '';
                    // pr($points);
            // echo $result . "Rupees  " . $points . " Paise";
            return $result;
        }

   
        public static function getInvoiceItemsContainerBottomHeight($invItemCount, $fromwhere=null, $discount=0, $fineAmount=0) { 
            $heightVal='1px';
            if($invItemCount==1) { 
                $heightVal=($fromwhere=='invoice')?(($discount==0 || $fineAmount==0)?'70':'60'):(($discount==0 || $fineAmount==0)?'60':'40');   
            } else if($invItemCount==2) { 
                $heightVal=($fromwhere=='invoice')?(($discount==0 || $fineAmount==0)?'50':'60'):(($discount==0 || $fineAmount==0)?'40':'20');   
            } else if($invItemCount==3) {  
                $heightVal=($fromwhere=='invoice')?(($discount==0 || $fineAmount==0)?'30':'40'):(($discount==0 || $fineAmount==0)?'20':'0');  
            } else if($invItemCount==4) {  
                $heightVal=($fromwhere=='invoice')?(($discount==0 || $fineAmount==0)?'0':'20'):(($discount==0 || $fineAmount==0)?'20':'0');  
            } else if($invItemCount==5) {  
                $heightVal=($fromwhere=='invoice')?(($discount==0 || $fineAmount==0)?'10':'0'):(($discount==0 || $fineAmount==0)?'20':'0');  
            }
            // pr($heightVal);
            return $heightVal;
        }
        public static function getAllsubjectlist() {
            $subject = Subject::find()->asArray()->all();
            $subjectList = [];
            foreach ($subject as $subjectData) {
            $subjectName = ucfirst($subjectData['subject_name']);
            $subjectList[$subjectData['id']] = $subjectName;
            }
            return $subjectList;
        }
     
        public static function getRemoteaddress() {   
            if (!empty($_SERVER['HTTP_CLIENT_IP']))   
                        {
                            $ip_address = $_SERVER['HTTP_CLIENT_IP'];
                        }
                        //whether ip is from proxy
                        elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR']))  
                        {
                            $ip_address = $_SERVER['HTTP_X_FORWARDED_FOR'];
                        }
                        //whether ip is from remote address
                        else
                        {
                            $ip_address = $_SERVER['REMOTE_ADDR'];
                        }
                        return  $ip_address; 
                 }
                 public static function getSubjectName($subjectId)
                 {
                     $subject = \app\models\Subject::findOne($subjectId);
                     return $subject ? $subject->subject_description : null;
                 }
             
                 public static function getStaffName($staffId)
                 {
                     // Assuming Staff model has a 'staff_full_name' attribute
                     $staff = \app\models\Staff::findOne($staffId);
                     return $staff ? $staff->staff_full_name : null;
                 }

                 public static function getAllTimingList()
                 {
                     $timingDetails = ClassTiming::find()->asArray()->all(); //Use ClassTiming
                     $timingList = [];
                     foreach ($timingDetails as $timingData) {
                         // Assuming your ClassTiming model has 'start_time' and 'end_time' attributes
                         $startTime = $timingData['start_time'];
                         $endTime = $timingData['end_time'];
             
                         // Format the time slot label as "start_time - end_time"
                         $timeSlotLabel = $startTime . ' - ' . $endTime;
             
                         // Use the combined start_time and end_time as the key and the formatted label as the value
                         $timingList[$timeSlotLabel] = $timeSlotLabel;
                     }
                     return $timingList;
                 }
        
                 public static function getPartyBalance($partyId)
                 {
                     // **IMPLEMENT YOUR LOGIC HERE TO FETCH THE PARTY BALANCE FROM THE DATABASE.**
                     // This is a placeholder.  Replace this with your actual data retrieval code.
             
                     // Example (adapt to YOUR database structure):
                     $balance = 0; // Initialize balance to 0
                     try {
                        //  Replace "PartyBalance" with your actual table name
                        // Replace "party_id" with the correct column name
                        // Replace "balance" with the correct column name
                         $balance = (float) \Yii::$app->db->createCommand("
                             SELECT balance FROM PartyBalance WHERE party_id = :partyId
                         ")
                         ->bindValue(':partyId', $partyId)
                         ->queryScalar();
                     } catch (\Exception $e) {
                         \Yii::error("Error getting party balance for party ID $partyId: " . $e->getMessage());
                         // Handle the error appropriately (e.g., log it, return a default value)
                         return 0; // Or throw the exception, depending on your error handling strategy
                     }
             
                     return $balance;
             
                    // return rand(0, 1000); // REMOVE THIS IN PRODUCTION!
                 }
                 public static function getAcademicYears()
                 {
                     $data = AcademicYear::find()
                         ->select(['id', 'academic_year'])
                         ->asArray()
                         ->all();
             
                     return ArrayHelper::map($data, 'id', 'academic_year');
                 }
             
}
