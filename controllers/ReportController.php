<?php

namespace app\controllers;

use Yii;
use app\models\StudentMaster;
use app\components\Helper;
use app\models\FeesStructure;
use app\models\FeesType;
use app\models\Grade;
use app\models\Invoice;
use app\models\InvoiceMaster;
use app\models\NotAttentedTermsHistory;
use app\models\StudentCourses;
use yii\helpers\ArrayHelper;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Color;


class ReportController extends BaseController
{


  public function actionStudentDetails($classId = null)
    {
        $domainUrl = Yii::$app->params['domain_url'];
        $genderList = Yii::$app->params['gender'];
        $academicYearId = isset($_SESSION['academicYearId']) ? $_SESSION['academicYearId'] : '';
        $schoolCode = Helper::getSchoolCode();
        $studentsArray = [];

        // Fetch all Grade
        $classNameList = Helper::getAllGrade();

        // Build base query
        $query = StudentCourses::find()
            ->joinWith('studentmaster')
            ->where([$schoolCode . 'student_courses.academic_year' => $academicYearId])
            ->andWhere([$schoolCode . 'student_courses.course_status' => [1, 2]])
            //  ->andWhere([$schoolCode . 'student_master.status' => 1])
            ->orderBy(['id' => SORT_DESC]);

        // Apply class filter if selected
        if (!empty($classId)) {
            $query->andWhere(['class' => $classId]);
        }

        // Fetch student course information
        $studentCourseInfo = $query->asArray()->all();

        // Count total number of student
        $totalNumberOfStudents = count($studentCourseInfo);

        // Grade-wise counts
        $gradeStudentCounts = [];
        foreach ($classNameList as $gradeId => $gradeName) {
            $gradeStudentCounts[$gradeId] = 0; // Initialize count
        }

        // Process student data
        foreach ($studentCourseInfo as $courseValue) {
            $studentDetails = [];
            $studentDetails['courseId'] = $courseValue['id'] ?? '';
            $studentDetails['admissionNo'] = $courseValue['studentmaster']['admission_no'] ?? '';
            $studentDetails['studentName'] = (isset($courseValue['studentmaster']['first_name']) ? ucfirst($courseValue['studentmaster']['first_name']) . ' ' . ucfirst($courseValue['studentmaster']['last_name']) : '');
            $studentDetails['gender'] = isset($courseValue['studentmaster']['gender']) ? $genderList[$courseValue['studentmaster']['gender']] : '';
            $studentDetails['contactNumber'] = $courseValue['studentmaster']['father_contact_no'] ?? '';
            $studentDetails['className'] = isset($courseValue['class']) ? Helper::getGradeInfo($courseValue['class']) : '';
            $studentsArray[] = $studentDetails;

            // Increment Grade Count
            if (isset($courseValue['class'])) {
                $gradeStudentCounts[$courseValue['class']]++;
            }
        }

        return $this->render('student_details', [
            'searchModel' => [],
            'domainUrl' => $domainUrl,
            'studentsArray' => $studentsArray,
            'classNameList' => $classNameList,
            'classId' => $classId,
            'academicYearId' => $academicYearId,
            'gradeStudentCounts' => $gradeStudentCounts, // Pass grade counts
            'totalNumberOfStudents' => $totalNumberOfStudents,
        ]);
    }


    public function actionPaymentDetails()
    {
        $domainUrl = Yii::$app->params['domain_url'];
        $genderList = Yii::$app->params['gender'];
        $academicYearId = isset($_SESSION['academicYearId']) ? $_SESSION['academicYearId'] : '';
        $classId = isset($_REQUEST['classId']) ? $_REQUEST['classId'] : '';
        $feesType = isset($_REQUEST['feesType']) ? $_REQUEST['feesType'] : '';
        $schoolCode = Helper::getSchoolCode();
        $discountAmount = 0;
        $paymentStatusId =  isset($_REQUEST['paymentStatus']) ? $_REQUEST['paymentStatus'] : '';
    
        if (empty($classId)) {
            $studentCourseInfo = StudentCourses::find()
                ->joinwith('studentmaster')
                ->where([$schoolCode . 'student_courses.academic_year' => $academicYearId])
                ->andWhere([$schoolCode . 'student_courses.course_status' => [1, 2]])
                  // ->andWhere([$schoolCode . 'student_master.status' => 1])
                ->orderby(['id' => SORT_DESC])
                ->asArray()
                ->All();
    
            $discountAmount = Invoicemaster::find()->where(['academic_year' => $academicYearId])->sum('discount');
        } else {
            $studentCourseInfo = StudentCourses::find()
                ->joinwith('studentmaster')
                ->where([$schoolCode . 'student_courses.academic_year' => $academicYearId])
                ->andWhere(['class' => $classId])
                ->andWhere([$schoolCode . 'student_courses.course_status' => [1, 2]])
                  // ->andWhere([$schoolCode . 'student_master.status' => 1])
                ->orderby(['id' => SORT_DESC])
                ->asArray()
                ->All();
    
            $discountAmount = Invoicemaster::find()->where(['class' => $classId])->andwhere(['academic_year' => $academicYearId])->sum('discount');
        }
    
        $classNameList = \app\components\Helper::getAllGrade();
        $feesTypeList = \app\components\Helper::getAllFeesType();
        $paymentStatusList = Yii::$app->params['paymentStatus'];
    
        $studentsArray = [];
        $totalInvoiceAmount = 0;
        $totalPaidAmount = 0;
        $totalNaFeesCategoryAmount = 0;
        $totalBalanceAmount = 0;
        $totalStudents = 0;
        $paidStudents = 0;
        $unpaidStudents = 0;
        $partiallyPaidStudents = 0;
     $notAttentedFeesCategoryAmount = 0;
        foreach ($studentCourseInfo as $courseValue) {
            // Initialize variables for each student
            $totalAmount = 0;
            $paidAmount = 0;
           
            $balanceAmount = 0;
            $status = '';
      $studentId = $courseValue['student_id'];
       $checkHaveSiblings = StudentMaster::find()->where(['id' => $studentId])->asArray()->one();
          $haveSiblings = $checkHaveSiblings['have_sibling'] ?? 2;

            // Determine total amount based on student type and fees type
            if (empty($feesType)) {
                if ($courseValue['is_new_student'] == 0 || $haveSiblings ==1) {
                    // Existing Student - Exclude fees_type 1
                    $totalAmountValue = FeesStructure::find()
                        ->where(['grade_id' => $courseValue['class']])
                        ->andWhere(['academic_year' => $academicYearId])
                        ->asArray()
                        ->all();
    
                    $filteredtotalAmount = array_filter($totalAmountValue, function ($fee) {
                        return $fee['fees_type'] != 1;
                    });
    
                    $amounts = array_column($filteredtotalAmount, 'amount');
                    $totalAmount = array_sum($amounts);
                } else {
                    // New Student - Include all fees
                    $totalAmount = FeesStructure::find()
                        ->where(['grade_id' => $courseValue['class']])
                        ->andWhere(['academic_year' => $academicYearId])
                        ->sum('amount');
                }
    
                $paidAmount = Invoice::find()
                    ->where(['course_id' => $courseValue['id']])
                    ->andWhere(['academic_year' => $academicYearId])
                    ->sum('paid_amount');
    
                $notAttentedFeesCategoryAmount = NotAttentedTermsHistory::find()
                    ->where(['course_id' => $courseValue['id']])
                    ->sum('total_amount');
                    

    
            } else {
                if ($courseValue['is_new_student'] == 0 || $haveSiblings ==1 ) {
                    // Existing Student, Specific Fees Type - Exclude fees_type 1
                    $totalAmountValue = FeesStructure::find()
                        ->where(['grade_id' => $courseValue['class']])
                        ->andWhere(['fees_type' => $feesType])
                        ->andWhere(['academic_year' => $academicYearId])
                        ->asArray()
                        ->all();
    
                    $filteredtotalAmount = array_filter($totalAmountValue, function ($fee) {
                        return $fee['fees_type'] != 1;
                    });
    
                    $amounts = array_column($filteredtotalAmount, 'amount');
                    $totalAmount = array_sum($amounts);
                } else {
                    // New Student, Specific Fees Type
                    $totalAmount = FeesStructure::find()
                        ->where(['grade_id' => $courseValue['class']])
                        ->andWhere(['fees_type' => $feesType])
                        ->andWhere(['academic_year' => $academicYearId])
                        ->sum('amount');
                }
    
                $paidAmount = Invoice::find()
                    ->where(['course_id' => $courseValue['id']])
                    ->andWhere(['academic_year' => $academicYearId])
                    ->andWhere(['fees_type' => $feesType])
                    ->sum('paid_amount');
    
                $notAttentedFeesCategoryAmount = NotAttentedTermsHistory::find()
                    ->where(['course_id' => $courseValue['id']])
                    ->andWhere(['fees_type' => $feesType])
                    ->sum('total_amount');
            }

              $studentDiscount = Invoicemaster::find()
              ->where(['student_id' => $studentId,'academic_year' => $academicYearId])
              ->sum('discount');

    
            // Calculate balance and status
            $totalPaidAmountForStudent = $paidAmount + $notAttentedFeesCategoryAmount +$studentDiscount;
            $balanceAmount = $totalAmount - $totalPaidAmountForStudent;
    
            if ($totalAmount == 0) {
                $status = 'N/A'; // No fees assigned.
            } elseif ($balanceAmount <= 0) {
                $status = 'Paid';
            } elseif ($paidAmount == 0) {
                $status = 'Unpaid';
            } else {
                $status = 'Partially Paid';
            }
    
            // Create student details array
            $studentDetails = [
                'courseId' => $courseValue['id'],
                'admissionNo' => $courseValue['studentmaster']['admission_no'] ?? '',
                'studentName' => ucfirst($courseValue['studentmaster']['first_name'] ?? '') . ' ' . ucfirst($courseValue['studentmaster']['last_name'] ?? ''),
                'gender' => $genderList[$courseValue['studentmaster']['gender']] ?? '',
                'contactNumber' => $courseValue['studentmaster']['father_contact_no'] ?? '',
                'className' => \app\components\Helper::getGradeInfo($courseValue['class']) ?? '',
                'totalAmount' => $totalAmount,
                'paidAmount' => $paidAmount,
                'notAttentedFeesCategoryAmount' => $notAttentedFeesCategoryAmount,
                  'discount' => $studentDiscount,
                'balanceAmount' => $balanceAmount,
                'status' => $status,
            ];
    
            $studentsArray[] = $studentDetails;
    
            // Update totals
            $totalInvoiceAmount += $totalAmount;
            $totalPaidAmount += $paidAmount;
            $totalNaFeesCategoryAmount += $notAttentedFeesCategoryAmount;
            $totalBalanceAmount += $balanceAmount; //Corrected Balance Amount
            $totalStudents++;
    
            if ($status == 'Paid') {
                $paidStudents++;
            } elseif ($status == 'Unpaid') {
                $unpaidStudents++;
            } elseif ($status == 'Partially Paid') {
                $partiallyPaidStudents++;
            }
        }
    
        // Filter based on payment status, if requested
        $finalArrayDataList = $studentsArray; // Default: show all
        if ($paymentStatusId === '1') {
            $finalArrayDataList = array_filter($studentsArray, function ($var) {
                return ($var['status'] == 'Unpaid');
            });
        } elseif ($paymentStatusId === '2') {
            $finalArrayDataList = array_filter($studentsArray, function ($var) {
                return ($var['status'] == 'Paid');
            });
        } elseif ($paymentStatusId === '3') {
            $finalArrayDataList = array_filter($studentsArray, function ($var) {
                return ($var['status'] == 'Partially Paid');
            });
        }
    
        // Pass data to the view
        return $this->render('payment_details', [
            'searchModel' => [],
            'domainUrl' => $domainUrl,
            'studentsArray' => $finalArrayDataList,
            'classNameList' => $classNameList,
            'feesTypeList' => $feesTypeList,
            'classId' => $classId,
            'feesType' => $feesType,
            'totalInvoiceAmount' => $totalInvoiceAmount,
            'totalPaidAmount' => $totalPaidAmount,
            'totalNaFeesCategoryAmount' => $totalNaFeesCategoryAmount,
            'totalBalanceAmount' => $totalBalanceAmount,
            'notAttentedFeesCategoryAmount' => $notAttentedFeesCategoryAmount,
            'discountAmount' => $discountAmount,
            'totalStudents' => $totalStudents,
            'paidStudents' => $paidStudents,
            'unpaidStudents' => $unpaidStudents,
            'partiallyPaidStudents' => $partiallyPaidStudents,
            'academicYearId' => $academicYearId,
            'paymentStatusId' => $paymentStatusId,
            'paymentStatusList' => $paymentStatusList,
        ]);
    }
  public function actionExportFeesCollection($academicYearId = null, $classId = null)
  {
    $academicYearId = isset($_SESSION['academicYearId']) ? $_SESSION['academicYearId']:'';
    $classId = isset($_REQUEST['classId']) ? $_REQUEST['classId'] :'';
    $studentCourseData = $this->getAllFeesCollectionData($academicYearId, $classId);
  
    $resultData = json_decode($studentCourseData, true);
    // pr($resultData);
    $getStudentCount=StudentCourses::find()->where(['academic_year'=>$academicYearId])->andwhere(['class'=>$classId])->orderBy(['updated_by' => SORT_DESC])->asArray()->all();
    $studentCount=count($getStudentCount);
    
    $getTotalFeesAmount=FeesStructure::find()->joinwith('grade')->where(['academic_year'=>$academicYearId])->andwhere(['grade_id'=>$classId])->sum('amount');
    $getTotalFees=$getTotalFeesAmount * $studentCount;
    $paidFees=InvoiceMaster::find()->joinwith('grade')->where(['academic_year'=>$academicYearId])->andwhere(['class'=>$classId])->sum('total_amount');
    $balancefees=$getTotalFees - $paidFees;

    $dataList[0] = ['', 'Student Fees Collection Report', '', ''];
    $dataList[1] = ['Academic Year : ', $academicYearId, 'Class Name : ', $classId];
    $dataList[2] = [''];
    $dataList[3] = ['Total Fees', $getTotalFees];
    $dataList[4] = ['Paid Amount', $paidFees];
    $dataList[5] = ['Balance Fees', $balancefees];
    $dataList[8] = [''];
    $dataList[9] = ['Student Name','Total Fees', 'Paid Amount', 'Balance Amount', 'Status'];

    foreach ($resultData as $data) {
      // pr($data);
      $dataList[] = [$data['studentName'],$data['totalfees'], $data['paidfees'], $data['balancefees'],$data['status']];
    }
    // pr($dataList);
    $file = \Yii::createObject([
      'class' => 'codemix\excelexport\ExcelFile',

      'sheets' => [
        'Transaction Report' => [
          'data' => $dataList,
          'styles' => [
            'A1:Z1' => [
              'font' => [
                'bold' => true,
                'color' => ['rgb' => '000080'],

                'size' => 13,
                'name' => 'Calibri'

              ]
            ],
            'A2' => [
              'font' => [
                'bold' => true,
                'color' => ['rgb' => 'ff2f00'],
                'size' => 12,
                'name' => 'Calibri'

              ]
            ],
            'C2' => [
              'font' => [
                'bold' => true,
                'color' => ['rgb' => 'ff2f00'],
                'size' => 12,
                'name' => 'Calibri'

              ]
            ],
            'A3' => [
              'font' => [
                'bold' => true,
                'color' => ['rgb' => 'ff2f00'],
                'size' => 12,
                'name' => 'Calibri'

              ]
            ],
            'C3' => [
              'font' => [
                'bold' => true,
                'color' => ['rgb' => 'ff2f00'],
                'size' => 12,
                'name' => 'Calibri'

              ]
            ],
            'B2' => [
              'font' => [
                'bold' => true,
                'color' => ['rgb' => '3d85c6'],
                'size' => 12,
                'name' => 'Calibri'

              ]
            ],
            'D2' => [
              'font' => [
                'bold' => true,
                'color' => ['rgb' => '3d85c6'],
                'size' => 12,
                'name' => 'Calibri'

              ]
            ],
            'B3' => [
              'font' => [
                'bold' => true,
                'color' => ['rgb' => '3d85c6'],
                'size' => 12,
                'name' => 'Calibri'

              ]
            ],
            'D3' => [
              'font' => [
                'bold' => true,
                'color' => ['rgb' => '3d85c6'],
                'size' => 12,
                'name' => 'Calibri'

              ]
            ],
            'A4:B8' => [
              'font' => [
                'bold' => true,
                // 'color' => ['rgb' => '359AFF'],
                'color' => ['rgb' => 'ff2f00'],
                'size' => 12,
                'name' => 'Calibri'

              ]
              ],
            'A8:E8' => [
              'font' => [
                'bold' => true,
                'color' => ['rgb' => '000080'],
                'size' => 12,
                'name' => 'Calibri'

              ]
            ]

          ]
        ],
      ]
    ]);
    if ($file->send('Fees Collection Report.xlsx')) {
      return $this->redirect('get-payment-collection-details?classId='.$classId);
    }

  }

  




public function actionExport($academicYearId = null, $classId = null)
{
    $academicYear = !empty($academicYearId) ? \app\components\Helper::getAcademicYearInfo($academicYearId) : 'All';
    $className = !empty($classId) ? \app\components\Helper::getGradeInfo($classId) : 'All';
    $studentCourseData = $this->getAllStudentsData($academicYearId, $classId);
    $schoolCode = Helper::getSchoolCode();

    $studentCourses = StudentCourses::find()
        ->joinWith('studentmaster')
        ->where([$schoolCode.'student_courses.academic_year' => $academicYearId])
        ->andWhere([$schoolCode.'student_master.status' => 1])
        ->orderBy(['id' => SORT_DESC])
        ->asArray()
        ->all();

    $playGroupStudents = $prekgStudents = $juniorkgStudents = $seniorkgStudents = 0;

    foreach ($studentCourses as $value) {
        switch ($value['class']) {
            case 1: $playGroupStudents++; break;
            case 2: $prekgStudents++; break;
            case 3: $juniorkgStudents++; break;
            case 4: $seniorkgStudents++; break;
        }
    }

    $totalNumberOfStudents = count($studentCourses);
    $resultData = json_decode($studentCourseData, true);

    // Create spreadsheet
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();
    $sheet->setTitle('Student Details');

    // Title
    $sheet->setCellValue('B1', 'Student Details Report');
    $sheet->mergeCells('B1:E1');

    // Header Info
    $sheet->setCellValue('A2', 'Academic Year:');
    $sheet->setCellValue('B2', $academicYear);
    $sheet->setCellValue('C2', 'Class Name:');
    $sheet->setCellValue('D2', $className);

    $sheet->setCellValue('A4', 'Total Students');
    $sheet->setCellValue('B4', $totalNumberOfStudents);
    $sheet->setCellValue('A5', 'Play Group Students');
    $sheet->setCellValue('B5', $playGroupStudents);
    $sheet->setCellValue('A6', 'Pre-Kg Students');
    $sheet->setCellValue('B6', $prekgStudents);
    $sheet->setCellValue('A7', 'Junior Kg Students');
    $sheet->setCellValue('B7', $juniorkgStudents);
    $sheet->setCellValue('A8', 'Senior Kg Students');
    $sheet->setCellValue('B8', $seniorkgStudents);

    // Table headers
    $sheet->setCellValue('A10', 'Admission No');
    $sheet->setCellValue('B10', 'Student Name');
    $sheet->setCellValue('C10', 'Class Name');
    $sheet->setCellValue('D10', 'DOB');
    $sheet->setCellValue('E10', 'Father Name');
    $sheet->setCellValue('F10', 'Mobile Number');
    $sheet->setCellValue('G10', 'Address');

    // Table content
    $row = 11;
    foreach ($resultData as $data) {
        $sheet->setCellValue('A' . $row, $data['admissionNo']);
        $sheet->setCellValue('B' . $row, $data['studentName']);
        $sheet->setCellValue('C' . $row, $data['className']);
        $sheet->setCellValue('D' . $row, $data['dob']);
        $sheet->setCellValue('E' . $row, $data['fatherName']);
        $sheet->setCellValue('F' . $row, $data['mobileNumber']);
        $sheet->setCellValue('G' . $row, $data['address']);
        $row++;
    }

    // ======== Apply Styling ========
    $sheet->getStyle('B1')->getFont()->setBold(true)->setSize(14)->getColor()->setRGB('000080');
    $sheet->getStyle('A2:D3')->getFont()->setBold(true)->getColor()->setRGB('ff2f00');
    $sheet->getStyle('B2:D3')->getFont()->getColor()->setRGB('3d85c6');
    $sheet->getStyle('A4:B8')->getFont()->setBold(true)->getColor()->setRGB('ff2f00');
    $sheet->getStyle('A10:G10')->getFont()->setBold(true)->getColor()->setRGB('000080');

    // Auto-size columns
    foreach (range('A', 'G') as $col) {
        $sheet->getColumnDimension($col)->setAutoSize(true);
    }

    // Clean buffer
    if (ob_get_length()) {
        ob_end_clean();
    }

    // Set headers and output
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment;filename="Student_Details_Report.xls"');
    header('Cache-Control: max-age=0');

    $writer = new Xls($spreadsheet);
    $writer->save('php://output');
    Yii::$app->end();
}

  public function getAllStudentsData($academicYearId = null, $classId = null)
  {
    $schoolCode = Helper::getSchoolCode();
    $studentCourseInfo=[];


    $query = StudentCourses::find()
            ->joinWith('studentmaster')
            ->where([$schoolCode . 'student_courses.academic_year' => $academicYearId])
            ->andWhere([$schoolCode . 'student_courses.course_status' => [1, 2]])
            //  ->andWhere([$schoolCode . 'student_master.status' => 1])
            ->orderBy(['id' => SORT_DESC]);

        // Apply class filter if selected
        if (!empty($classId)) {
            $query->andWhere(['class' => $classId]);
        }

        // Fetch student course information
        $studentCourseInfo = $query->asArray()->all();



  $studentsArray=[];
  foreach ($studentCourseInfo as $key => $courseValue) {
    // pr($courseValue);
    $studentDetails['courseId'] = isset($courseValue['id']) ? $courseValue['id']:'';
    $studentDetails['admissionNo'] = isset($courseValue['studentmaster']['admission_no']) ? $courseValue['studentmaster']['admission_no']:'';
    $studentDetails['studentName'] = isset($courseValue['studentmaster']['first_name']) ? ucfirst($courseValue['studentmaster']['first_name']).' '.ucfirst($courseValue['studentmaster']['last_name']):'';
    $studentDetails['dob'] = isset($courseValue['studentmaster']['date_of_birth']) ? date('d-m-Y', strtotime($courseValue['studentmaster']['date_of_birth'])):'';
    $studentDetails['fatherName'] = isset($courseValue['studentmaster']['father_name']) ? $courseValue['studentmaster']['father_name']:'';
    $studentDetails['mobileNumber'] = isset($courseValue['studentmaster']['father_contact_no']) ? $courseValue['studentmaster']['father_contact_no']:'';
    $studentDetails['className'] = isset($courseValue['class']) ? \app\components\Helper::getGradeInfo($courseValue['class']):'';
    $studentDetails['address'] = isset($courseValue['studentmaster']['street']) ? $courseValue['studentmaster']['street'].', '.$courseValue['studentmaster']['city'].' - '.$courseValue['studentmaster']['pincode']:'';
    $studentsArray[] = $studentDetails;
  }
    return json_encode($studentsArray);
  }




public function actionExportPaymentDetails($academicYearId = null, $classId = null, $feesType = null)
{
    $schoolCode = Helper::getSchoolCode();
    $academicYear = !empty($academicYearId) ? \app\components\Helper::getAcademicYearInfo($academicYearId) : 'All';
    $className = !empty($classId) ? \app\components\Helper::getGradeInfo($classId) : 'All';
    $studentCourseData = $this->getAllStudentsPaymentDetails($academicYearId, $classId);

    $studentCourses = StudentCourses::find()
        ->joinWith('studentmaster')
        ->where([$schoolCode . 'student_courses.academic_year' => $academicYearId])
        ->andWhere([$schoolCode . 'student_master.status' => 1])
        ->orderBy(['id' => SORT_DESC])
        ->asArray()
        ->all();

    $playGroupStudents = $prekgStudents = $juniorkgStudents = $seniorkgStudents = $totalNumberofStudents = 0;

    foreach ($studentCourses as $value) {
        $totalNumberofStudents++;
        switch ($value['class']) {
            case 1: $playGroupStudents++; break;
            case 2: $prekgStudents++; break;
            case 3: $juniorkgStudents++; break;
            case 4: $seniorkgStudents++; break;
        }
    }

    $resultData = json_decode($studentCourseData, true);
    $paidStudents = $unpaidStudents = 0;

    foreach ($resultData as $value) {
        if (isset($value['status']) && $value['status'] === 'Paid') {
            $paidStudents++;
        } else {
            $unpaidStudents++;
        }
    }

    // Create Spreadsheet
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();
    $sheet->setTitle('Student Payment Report');

    // Title
    $sheet->setCellValue('A1', 'Students Payment Details Report');
    $sheet->mergeCells('A1:G1');

    // Summary
    $sheet->setCellValue('A2', 'Academic Year:');
    $sheet->setCellValue('B2', $academicYear);
    $sheet->setCellValue('C2', 'Class Name:');
    $sheet->setCellValue('D2', $className);

    $sheet->setCellValue('A4', 'Total Students');
    $sheet->setCellValue('B4', $totalNumberofStudents);
    $sheet->setCellValue('C4', 'Paid Students');
    $sheet->setCellValue('D4', $paidStudents);
    $sheet->setCellValue('E4', 'Unpaid Students');
    $sheet->setCellValue('F4', $unpaidStudents);

    $sheet->setCellValue('A5', 'Play Group Students');
    $sheet->setCellValue('B5', $playGroupStudents);
    $sheet->setCellValue('A6', 'Pre-Kg Students');
    $sheet->setCellValue('B6', $prekgStudents);
    $sheet->setCellValue('A7', 'Junior Kg Students');
    $sheet->setCellValue('B7', $juniorkgStudents);
    $sheet->setCellValue('A8', 'Senior Kg Students');
    $sheet->setCellValue('B8', $seniorkgStudents);

    // Table Header
    $sheet->setCellValue('A10', 'Student Name');
    $sheet->setCellValue('B10', 'Class Name');
    $sheet->setCellValue('C10', 'Mobile Number');
    $sheet->setCellValue('D10', 'Total Amount');
    $sheet->setCellValue('E10', 'Paid Amount');
    $sheet->setCellValue('F10', 'Balance Amount');
    $sheet->setCellValue('G10', 'Status');

    // Student Data
    $row = 11;
    foreach ($resultData as $data) {
        $sheet->setCellValue('A' . $row, $data['studentName']);
        $sheet->setCellValue('B' . $row, $data['className']);
        $sheet->setCellValueExplicit('C' . $row, $data['contactNumber'], DataType::TYPE_STRING); // Fix scientific issue
        $sheet->setCellValue('D' . $row, $data['totalAmount']);
        $sheet->setCellValue('E' . $row, $data['paidAmount']);
        $sheet->setCellValue('F' . $row, $data['balanceAmount']);
        $sheet->setCellValue('G' . $row, $data['status']);
        $row++;
    }

    // ========= APPLY SAFE STYLES =========

    // Title styling
    $sheet->getStyle('A1:G1')->getFont()->setBold(true)->setSize(14);
    $sheet->getStyle('A1:G1')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFFF00'); // yellow

    // Header row styling
    $sheet->getStyle('A10:G10')->getFont()->setBold(true);
    $sheet->getStyle('A10:G10')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('D9E1F2'); // pastel blue

    // Autosize columns
    foreach (range('A', 'G') as $col) {
        $sheet->getColumnDimension($col)->setAutoSize(true);
    }

    // Clear buffer
    if (ob_get_length()) ob_end_clean();

    // Output
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment;filename="Students_Payment_Details_Report.xls"');
    header('Cache-Control: max-age=0');

    $writer = new Xls($spreadsheet);
    $writer->save('php://output');

    Yii::$app->end();
}




  public function getAllStudentsPaymentDetails($academicYearId = null, $classId = null, $feesType = null)
  {

    $genderList = Yii::$app->params['gender'];
    $studentCourseInfo=[];
    $schoolCode = Helper::getSchoolCode();
    if(empty($classId)){
      $studentCourseInfo = StudentCourses::find()->joinwith('studentmaster')->where([$schoolCode.'student_courses.academic_year'=>$academicYearId])->andwhere(['!=',$schoolCode.'student_courses.course_status',0])->orderby(['id' => SORT_DESC])->asArray()->All();
    }else{
      $studentCourseInfo = StudentCourses::find()->joinwith('studentmaster')->where([$schoolCode.'student_courses.academic_year'=>$academicYearId])->andwhere(['class'=>$classId])->andwhere(['!=',$schoolCode.'student_courses.course_status',0])->orderby(['id' => SORT_DESC])->asArray()->All();
    }
    
      $classNameList = \app\components\Helper::getAllGrade();
      $feesTypeList = \app\components\Helper::getAllFeesType();
      // pr($genderList); 
      $studentsArray = [];
      $totalAmount = 0;
      $paidAmount = 0;
      $notAttentedFeesCategoryAmount = 0;
      foreach ($studentCourseInfo as $key => $courseValue) {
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
        $totalPaidAmount = $paidAmount+$notAttentedFeesCategoryAmount;
        $balanceAmount = $totalAmount-$totalPaidAmount;
        $studentDetails['courseId'] = isset($courseValue['id']) ? $courseValue['id']:'';
        $studentDetails['admissionNo'] = isset($courseValue['studentmaster']['admission_no']) ? $courseValue['studentmaster']['admission_no']:'';
        $studentDetails['studentName'] = isset($courseValue['studentmaster']['first_name']) ? ucfirst($courseValue['studentmaster']['first_name']).' '.ucfirst($courseValue['studentmaster']['last_name']):'';
        $studentDetails['gender'] = isset($courseValue['studentmaster']['gender']) ? $genderList[$courseValue['studentmaster']['gender']]:'';
        $studentDetails['contactNumber'] = isset($courseValue['studentmaster']['father_contact_no']) ? $courseValue['studentmaster']['father_contact_no']:'';
        $studentDetails['className'] = isset($courseValue['class']) ? \app\components\Helper::getGradeInfo($courseValue['class']):'';
        $studentDetails['totalAmount'] = isset($totalAmount) ? $totalAmount:'0';
        $studentDetails['paidAmount'] = isset($paidAmount) ? $paidAmount:'0';
        $studentDetails['notAttentedFeesCategoryAmount'] = isset($notAttentedFeesCategoryAmount) ? $notAttentedFeesCategoryAmount:'0';
        $studentDetails['balanceAmount'] = isset($balanceAmount) ? $balanceAmount:'';
        if(($totalAmount!=0) && ($totalAmount == $totalPaidAmount || $totalAmount < $totalPaidAmount)){
          $studentDetails['status'] = 'Paid';
        }else if(($totalAmount!=0) && ($totalPaidAmount==0) && ($totalAmount > $totalPaidAmount)){
          $studentDetails['status'] = 'Unpaid';
        }else if(($totalAmount!=0) && ($totalPaidAmount!=0) && ($totalAmount > $totalPaidAmount)){
          $studentDetails['status'] = 'Partially Paid';
        }
        $studentsArray[] = $studentDetails;
      }
  // pr($studentsArray);

    return json_encode($studentsArray);
  }

  public function getAllFeesCollectionData($academicYearId, $classId)
  {
    $classId=$_REQUEST['classId'];
    $schoolCode = Helper::getSchoolCode();
    $domainUrl = Yii::$app->params['domain_url'];
    $academicYearId = isset($_SESSION['academicYearId']) ? $_SESSION['academicYearId']:'';
  $getClassName=Grade::find()->where(['id'=>$classId])->asArray()->one();
  $className=$getClassName['grade_name'];
  $getStudentCount=StudentCourses::find()->where(['academic_year'=>$academicYearId])->andwhere(['class'=>$classId])->asArray()->all();
  $studentCount=count($getStudentCount);
  
  $getTotalFeesAmount=FeesStructure::find()->joinwith('grade')->where(['academic_year'=>$academicYearId])->andwhere(['grade_id'=>$classId])->sum('amount');
  $getTotalFees=$getTotalFeesAmount * $studentCount;
  $paidFees=InvoiceMaster::find()->joinwith('grade')->where(['academic_year'=>$academicYearId])->andwhere(['class'=>$classId])->sum('total_amount');
  $balancefees=$getTotalFees - $paidFees;
  $studentCourseInfo = StudentCourses::find()->joinwith('studentmaster')->where(['class'=>$classId])->andwhere([$schoolCode.'student_courses.academic_year'=>$academicYearId])->orderBy(['updated_by' => SORT_DESC])->asArray()->All();
  
  $studentsArray=[];
  if(!empty($studentCourseInfo)){
    foreach($studentCourseInfo as $studentData){
      $paidFeesperStudent=InvoiceMaster::find()->joinwith('grade')->where(['student_id'=>$studentData['student_id']])->andwhere(['class'=>$classId])->andwhere(['academic_year'=>$academicYearId])->sum('total_amount');
      $studentList['studentName']= $studentData['studentmaster']['first_name'];
      $studentList['totalfees']=$getTotalFeesAmount;
      $studentList['paidfees']=$paidFeesperStudent;
      $studentList['balancefees']=$getTotalFeesAmount - $paidFeesperStudent ;
      if($studentList['balancefees']==0){
        $studentList['status']='Fully Paid' ;
  
      }else if($studentList['paidfees'] >0){
        $studentList['status']='Partially Paid' ;
      }else if($studentList['paidfees']===0){
        $studentList['status']='Not Paid' ;
      }
      
      $studentsArray[]= $studentList;
    }
  
  }
    return json_encode($studentsArray);
  }

  public function actionFeesCollection()
  {
    $domainUrl = Yii::$app->params['domain_url'];
    $genderList = Yii::$app->params['gender'];
    $schoolCode = Helper::getSchoolCode();
    $academicYearId = isset($_SESSION['academicYearId']) ? $_SESSION['academicYearId']:'';
    $classId = isset($_REQUEST['classId']) ? $_REQUEST['classId'] :'';
    $gradeList= \app\components\Helper::getAllGrade();
    if(empty($academicYearId)){
      if(empty($classId)){
        $studentCourseInfo = StudentCourses::find()->joinwith('studentmaster')->where(['student_master.status'=>1])->orderby(['id' => SORT_DESC])->asArray()->All();
        }else{
        $studentCourseInfo = StudentCourses::find()->joinwith('studentmaster')->where(['class'=>$classId])->andwhere([$schoolCode.'student_master.status'=>1])->orderby(['id' => SORT_DESC])->asArray()->All();
        }
      }else{
        if(empty($classId)){
    $studentCourseInfo = StudentCourses::find()->joinwith('studentmaster')->where([$schoolCode.'student_courses.academic_year'=>$academicYearId])->andwhere([$schoolCode.'student_master.status'=>1])->orderby(['id' => SORT_DESC])->asArray()->All();
    }else{
    $studentCourseInfo = StudentCourses::find()->joinwith('studentmaster')->where([$schoolCode.'student_courses.academic_year'=>$academicYearId])->andwhere(['class'=>$classId])->andwhere([$schoolCode.'student_master.status'=>1])->orderby(['id' => SORT_DESC])->asArray()->All();
    }
  }
    $classNameList = \app\components\Helper::getAllGrade();
    // pr($genderList); 
    $studentCourses = StudentCourses::find()->joinwith('studentmaster')->where([$schoolCode.'student_courses.academic_year'=>$academicYearId])->andwhere([$schoolCode.'student_master.status'=>1])->orderby(['id' => SORT_DESC])->asArray()->All();
    $playGroupStudentsArray = [];
    $prekgStudentsArray = [];
    $juniorkgStudentsArray = [];
    $seniorkgStudentsArray = [];
    $totalNumberofStudentsArray = [];
    foreach ($studentCourses as $key => $value) {
      $totalNumberofStudentsArray[] = $value['id'];
      if($value['class']==1){
        $playGroupStudentsArray[] = isset($value['id']) ? $value['id']:'';
      }else if($value['class']==2){
        $prekgStudentsArray[] = isset($value['id']) ? $value['id']:'';
      }else if($value['class']==3){
        $juniorkgStudentsArray[] = isset($value['id']) ? $value['id']:'';
      }else if($value['class']==4){
        $seniorkgStudentsArray[] = isset($value['id']) ? $value['id']:'';
      }
    }
    $totalNumberOfStudents = count($totalNumberofStudentsArray);
    $playGroupStudents = count($playGroupStudentsArray);
    $prekgStudents = count($prekgStudentsArray);
    $juniorkgStudents = count($juniorkgStudentsArray);
    $seniorkgStudents = count($seniorkgStudentsArray);
    $studentsArray=[];
    // pr1($academicYearId);
    $getFeesDetails = FeesStructure::find()->where(['grade_id'=>$classId])->andwhere(['academic_year'=>$academicYearId])->sum('amount');
    
    foreach ($studentCourseInfo as $key => $courseValue) {
      // pr($courseValue);
      $studentDetails['courseId'] = isset($courseValue['id']) ? $courseValue['id']:'';
      $studentDetails['admissionNo'] = isset($courseValue['studentmaster']['admission_no']) ? $courseValue['studentmaster']['admission_no']:'';
      $studentDetails['studentName'] = isset($courseValue['studentmaster']['first_name']) ? ucfirst($courseValue['studentmaster']['first_name']).' '.ucfirst($courseValue['studentmaster']['last_name']):'';
      $studentDetails['gender'] = isset($courseValue['studentmaster']['gender']) ? $genderList[$courseValue['studentmaster']['gender']]:'';
      $studentDetails['contactNumber'] = isset($courseValue['studentmaster']['father_contact_no']) ? $courseValue['studentmaster']['father_contact_no']:'';
      $studentDetails['className'] = isset($courseValue['class']) ? \app\components\Helper::getGradeInfo($courseValue['class']):'';
      $studentDetails['totalFees'] = $getFeesDetails;
      $studentsArray[] = $studentDetails;
    }
    // pr($studentsArray);
   
    return $this->render('fees_collection', [
      'searchModel' => [],
      'domainUrl' => $domainUrl,
      'studentsArray' => $studentsArray,
      'gradeList' => $classNameList,
      'classId' => $classId,
      'academicYearId'=>$academicYearId,
      'playGroupStudents'=>$playGroupStudents,
      'prekgStudents'=>$prekgStudents,
      'juniorkgStudents'=>$juniorkgStudents,
      'seniorkgStudents'=>$seniorkgStudents,
      'totalNumberOfStudents'=>$totalNumberOfStudents
    ]);
  
}

public function actionFeesCollectionReport()
{
  $domainUrl = Yii::$app->params['domain_url'];
  $genderList = Yii::$app->params['gender'];
  $academicYearId = isset($_SESSION['academicYearId']) ? $_SESSION['academicYearId']:'';
  $classId = isset($_REQUEST['classId']) ? $_REQUEST['classId'] :'';
  // $academicYearId = 3;
  // $classId = '3';

  $classNameList = \app\components\Helper::getAllGrade();
// pr1($academicYearId);
// pr($classId);
$studentsArray=[];
  if(!empty($academicYearId)){
    if(!empty($classId)){
      $studentCourses = Grade::find()->where(['id'=>$classId])->asArray()->All();
    
    }else{
      $studentCourses = Grade::find()->asArray()->All();
      
    }
  }

 if(!empty($studentCourses)){
  foreach($studentCourses as $key=>$courseData){
   
    $getStudentCount=StudentCourses::find()->where(['academic_year'=>$academicYearId])->andwhere(['class'=>$courseData['id']])
    ->andwhere(['!=','course_status',0])->asArray()->all();
    $studentCount=count($getStudentCount);
   
    $getTotalFeesAmount=FeesStructure::find()->joinwith('grade')->where(['academic_year'=>$academicYearId])->andwhere(['grade_id'=>$courseData['id']])->sum('amount');
   $totalFees= $getTotalFeesAmount *$studentCount;

    $paidFees=InvoiceMaster::find()->joinwith('grade')->where(['academic_year'=>$academicYearId])->andwhere(['class'=>$courseData['id']])->sum('total_amount');
    $discount=InvoiceMaster::find()->joinwith('grade')->where(['academic_year'=>$academicYearId])->andwhere(['class'=>$courseData['id']])->sum('discount');
    $notAttentedFeesCategoryAmount=NotAttentedTermsHistory::find()->where(['class'=>$courseData['id']])->sum('total_amount');
    $studentDetails['classId'] = isset($courseData['id']) ? $courseData['id']:'';
    $studentDetails['className'] = isset($courseData['grade_name']) ? $courseData['grade_name']:'';
    $studentDetails['totalfees']= $totalFees;
    $studentDetails['paidfees']=$paidFees;
    $studentDetails['discount']=$discount;
    $studentDetails['notAttentedFeesCategoryAmount']=$notAttentedFeesCategoryAmount;
    $studentDetails['balancefees']=$totalFees - ($paidFees+$discount+$notAttentedFeesCategoryAmount);
   $studentsArray[]=$studentDetails;
  
  }
  
 }


  $classNameList = \app\components\Helper::getAllGrade();
 
 

  
 
  return $this->render('fees_collection1', [
    'searchModel' => [],
    'domainUrl' => $domainUrl,
   'studentsArray'=>$studentsArray,
    'gradeList' => $classNameList,
    'classId' => $classId,
    'academicYearId'=>$academicYearId,
   
  ]);

}
public function actionAllStudentsDetails()
{
  $domainUrl = Yii::$app->params['domain_url'];
  $getAllStudentsData = StudentMaster::find()->joinwith('studentcourses')->orderby(['id' => SORT_DESC])->asArray()->all();
  $genderList = Yii::$app->params['gender'];
  return $this->render('all_students_list', [
    'getData' => $getAllStudentsData,
    'domainUrl' => $domainUrl,
    'genderList'=>$genderList
  ]);
}

public function actionStudentDetailView() {
  // pr($_REQUEST);
  $id = $_REQUEST['id'];
  $domainUrl=Yii::$app->params['domain_url'];

  $currentDate = date('Y-m-d');
  date_default_timezone_set('Asia/Kolkata');
  $getStartDate = date('Y-m-d', strtotime($currentDate));
  $getStartDateWithTime = $getStartDate . ' ' . date('00:00:00');
  $getEndDate = date('Y-m-d', strtotime($currentDate));
  $getEndDateWithTime = $getEndDate . ' ' . date('23:59:59');
  $startDate = $getStartDateWithTime;
  $endDate = $getEndDateWithTime;
  $currentYearWithMonth = date("Y-m", strtotime($currentDate));
// pr($currentYearWithMonth);
  $model = StudentMaster::find()->where(['id'=>$id])->asArray()->one();
  $model2 = StudentCourses::find()->where(['student_id'=>$id])->orderby(['id' => SORT_DESC])->asArray()->All();
  $genderList = Yii::$app->params['gender'];
  $vaccinatedStatus = Yii::$app->params['vaccineStatus'];
  return $this->render('student_detail_view', [
    'domainUrl'=>$domainUrl,
    'model'=>$model,
    'model2'=>$model2,
    'startDate'=>$startDate,
    'endDate'=>$endDate,
    'genderList'=>$genderList,
    'vaccinatedStatus'=>$vaccinatedStatus,
  ]);
}

public function actionGetPaymentCollectionDetails($classId)
{
  
  $classId=$_REQUEST['classId'];
  $domainUrl = Yii::$app->params['domain_url'];
  $academicYearId = isset($_SESSION['academicYearId']) ? $_SESSION['academicYearId']:'';
$getClassName=Grade::find()->where(['id'=>$classId])->asArray()->one();
$className=$getClassName['grade_name'];
$getStudentCount=StudentCourses::find()->where(['academic_year'=>$academicYearId])->andwhere(['class'=>$classId])->asArray()->all();
$studentCount=count($getStudentCount);

$getTotalFeesAmount=FeesStructure::find()->joinwith('grade')->where(['academic_year'=>$academicYearId])->andwhere(['grade_id'=>$classId])->sum('amount');
$getTotalFees=$getTotalFeesAmount * $studentCount;
$paidFees=InvoiceMaster::find()->joinwith('grade')->where(['academic_year'=>$academicYearId])->andwhere(['class'=>$classId])->sum('total_amount');
$balancefees=$getTotalFees - $paidFees;
$studentCourseInfo = StudentCourses::find()->joinwith('studentmaster')->where(['class'=>$classId])->andwhere(['student_courses.academic_year'=>$academicYearId])->orderBy(['updated_by'=>SORT_DESC])->asArray()->All();

$studentsArray=[];
if(!empty($studentCourseInfo)){
  foreach($studentCourseInfo as $studentData){
    $paidFeesperStudent=InvoiceMaster::find()->joinwith('grade')->where(['student_id'=>$studentData['student_id']])->andwhere(['class'=>$classId])->andwhere(['academic_year'=>$academicYearId])->sum('total_amount');
    $studentList['studentName']= $studentData['studentmaster']['first_name'];
    $studentList['totalfees']=$getTotalFeesAmount;
    $studentList['paidfees']=$paidFeesperStudent;
    $studentList['balancefees']=$getTotalFeesAmount - $paidFeesperStudent ;
    if($studentList['balancefees']==0){
      $studentList['status']='Fully Paid' ;

    }else if($studentList['paidfees'] >0){
      $studentList['status']='Partially Paid' ;
    }else if($studentList['paidfees']===0){
      $studentList['status']='Not Paid' ;
    }
    
    $studentsArray[]= $studentList;
  }

}
  return $this->render('fees_collection2', [
    'searchModel' => [],
    'domainUrl' => $domainUrl,
   'studentsArray'=>$studentsArray,
   'className'=>$className,
   'getTotalFeesAmount'=>$getTotalFees,
   'paidFees'=>$paidFees,
   'balancefees'=>$balancefees,
   'academicYearId'=>$academicYearId,
   'classId'=>$classId
  ]);

}


}
