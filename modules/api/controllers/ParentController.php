<?php

namespace app\modules\api\controllers;

use Yii;
use app\components\ApiHelper;
use yii\db\Expression;

class ParentController extends \yii\rest\Controller
{

    // Sign in (with mobile number)
    public function actionSignIn()
    {
        // Get POST request data
        $postData = ApiHelper::GetPostData();
        // Required fields for this API
        $required = ['mobile', 'schoolCode'];
        // Validate that required fields are present and not empty
        foreach ($required as $feild) {
            if (!isset($postData[$feild]) || trim($postData[$feild]) === '') {
                return [
                    'status' => 'Failed',
                    'code' => 400,
                    'message' => 'missing  required feild ' . $feild
                ];
            }
        }
        // Extract and sanitize input values
        $mobile = trim($postData['mobile'] ?? '');
        $schoolCode = trim($postData['schoolCode'] ?? '');

        // Define table names dynamically based on schoolCode
        $studentMasterTable = $schoolCode . 'student_master';
        $studentCoursesTable = $schoolCode . 'student_courses';

        // Fetch all active students where mobile matches father/mother contact number

        $students = (new \yii\db\Query())
            ->select('*')
            ->from($studentMasterTable)
            ->where(['status' => 1])
            ->andWhere([
                'or',
                new Expression("TRIM(mother_contact_no) = :mobile", [':mobile' => $mobile]),
                new Expression("TRIM(father_contact_no) = :mobile", [':mobile' => $mobile]),
            ])
            ->all(\Yii::$app->db2);
        // If no student found with this mobile number
        if (empty($students)) {
            return [
                'status' => 'Failed',
                'code' => 404,
                'message' => 'Student not found with this mobile number.'
            ];
        }
        $resultData = [];
        // Loop through each matched student to check if they have a course
        foreach ($students as $student) {
            $studentName = $student['first_name'] . ' ' . $student['last_name'];
            $studentId = $student['id'];
            $courseCheck = (new \yii\db\Query())->select(['id'])->from($studentCoursesTable)->where([
                'student_id' => $studentId
            ])->one(\Yii::$app->db2);
            // If course exists, add to result array
            if ($courseCheck) {
                $resultData[] = [
                    'mobile' => $mobile,
                    'student_id' => $studentId,
                    'student_name' => $studentName
                ];
            }
        }

        if (empty($resultData)) {
            return [
                'status' => 'Failed',
                'code' => 404,
                'message' => 'Student course not found.'
            ];
        }

        return [
            'status' => 'Success',
            'code' => 200,
            'message' => 'Mobile number verified successfully',
            'data' => $resultData
        ];
    }

    // Store Device Token

    public function actionStoreDeviceToken()
    {

        // Get raw POST data from API request
        $postData = ApiHelper::GetPostData();
        // Extract and sanitize required fields
        $schoolCode   = trim($postData['schoolCode'] ?? '');
        $studentsIds  = array_filter(array_map('trim', $postData['students_id'] ?? []));
        $phoneNumber  = trim($postData['phone_number'] ?? '');
        $deviceToken  = trim($postData['device_token'] ?? '');
        // Validate required input
        if (empty($schoolCode) || empty($studentsIds) || empty($phoneNumber) || empty($deviceToken)) {
            return [
                'status' => 'Failed',
                'code' => 400,
                'message' => 'Required fields are missing.'
            ];
        }
        // Define table names dynamically based on school code
        $deviceLogsTable     =  $schoolCode . "device_logs";
        $studentMasterTable  = $schoolCode . "student_master";
        $studentCoursesTable = $schoolCode . "student_courses";
        $gradeNamesTable     = $schoolCode . "grade_names";
        $sectionTable        = $schoolCode . "section";

        $db = Yii::$app->db2;
        $studentsData = [];

        try {
            $userId = reset($studentsIds);
            $token = ApiHelper::generateToken($userId);
            // Loop through each student ID provided
            foreach ($studentsIds as $studentId) {
                $student = (new \yii\db\Query())
                    ->select(['id', 'first_name', 'last_name', 'father_name', 'father_contact_no', 'mother_name', 'mother_contact_no', 'admission_no', 'academic_year', 'student_photo'])
                    ->from($studentMasterTable)
                    ->where(['id' => $studentId])
                    ->andWhere(['status' => 1])
                    ->andWhere([
                        'or',
                        ['father_contact_no' => $phoneNumber],
                        ['mother_contact_no' => $phoneNumber],

                    ])
                    ->one($db);

                if (!$student) {
                    return ApiHelper::ResponseData("Failed", 400, "Student ID $studentId does not match the provided phone number or is inactive.", []);
                }

                // Check if course exists for student
                $courseExists = (new \yii\db\Query())
                    ->select(['id'])
                    ->from($studentCoursesTable)
                    ->where(['student_id' => $student['id']])
                    ->one($db);

                if (!$courseExists) {
                    return ApiHelper::ResponseData("Failed", 404, "Student ID $studentId does not have a course assigned.", []);
                }

                // $existing = (new \yii\db\Query())->select(['id'])->from($deviceLogsTable)->where([
                //     'phone_number' => $phoneNumber
                // ])->one($db);

                $currentTime = date('Y-m-d H:i:s');

                // if ($existing) {
                //     // Update existing device log
                //     $db->createCommand()->update(
                //         $schoolCode . 'device_logs',
                //         [
                //             'device_token' => $deviceToken,
                //             'phone_number' => $phoneNumber,
                //             'school_code'  => $schoolCode,
                //             'updated_by'   => 0,
                //             'updated_on'   => $currentTime
                //         ],
                //         ['student_id' => $studentId]
                //     )->execute();
                // } else {
                // Insert new device log
                $db->createCommand()->insert(
                    $schoolCode . 'device_logs',
                    [
                        'student_id'   => $studentId,
                        'phone_number' => $phoneNumber,
                        'device_token' => $deviceToken,
                        'school_code'  => $schoolCode,
                        'created_by'   => 0,
                        'created_on'   => $currentTime
                    ]
                )->execute();
                // }

                // Class/Section
                $courseInfo = (new \yii\db\Query())
                    ->select(['class', 'section'])
                    ->from($studentCoursesTable)
                    ->where(['student_id' => $student['id']])
                    ->orderBy(['id' => SORT_DESC])
                    ->limit(1)
                    ->one($db);
                $class = $courseInfo['class'] ?? '';
                $section = $courseInfo['section'] ?? '';

                $gradeName = !empty($class)
                    ? (new \yii\db\Query())->select('grade_name')->from($gradeNamesTable)->where(['id' => $class])->scalar($db)
                    : '';

                $sectionName = !empty($section)
                    ? (new \yii\db\Query())->select('section_name')->from($sectionTable)->where(['id' => $section])->scalar($db)
                    : '';

                $currentAcademicYearId = (new \yii\db\Query())
                    ->select(['id'])
                    ->from($schoolCode . 'academic_year')
                    ->orderBy(['id' => SORT_DESC])
                    ->one(\Yii::$app->db2)['id'] ?? 1;

                $studentsData[] = [
                    'student_id'    => (string)$student['id'],
                    'student_name'  => $student['first_name'] . ' ' . $student['last_name'],
                    'father_name'   => $student['father_name'],
                    'father_contact_no' => $student['father_contact_no'],
                    'mother_name'   => $student['mother_name'],
                    'mother_contact_no' => $student['mother_contact_no'],
                    'student_photo' => $student['student_photo'],
                    'class'         => $class,
                    'grade_name'    => $gradeName,
                    'section'       => $section,
                    'section_name'  => $sectionName,
                    'admission_no'  => $student['admission_no'],
                    'academic_year' => $currentAcademicYearId,
                    'schoolCode'    => $schoolCode
                ];
            }

            return [
                'status' => 'Success',
                'code' => 200,
                'message' => 'Login Successfully',
                'token' => $token,
                'data' => $studentsData
            ];
        } catch (\Exception $e) {
            return [
                'status' => 'Failed',
                'code' => 500,
                'message' => 'Database Error: ' . $e->getMessage()
            ];
        }
    }

    // Get Student Homework Data
    public function actionGetStudentHomeworkData()
    {
        // Get POST request data from API helper
        $postData = ApiHelper::GetPostData();
        // Required fields for the request
        $required = ['schoolCode', 'academic_year', 'homework_date', 'class', 'section'];
        // Validate required fields: must be set and not empty
        foreach ($required as $feild) {
            if (!isset($postData[$feild]) || trim($postData[$feild]) === '') {
                return $this->asJson(ApiHelper::ResponseData("Failed", 400, "Missing required fields " . $feild));
            }
        }
        // Extract input data with defaults
        $schoolCode = $postData['schoolCode'] ?? '';
        $academicYear = $postData['academic_year'] ?? '';
        $homeworkDate = $postData['homework_date'] ?? '';
        $class = $postData['class'] ?? '';
        $section = $postData['section'] ?? '';




        try {
            $table = $schoolCode . 'student_homework';
            $formattedDate = date('Y-m-d', strtotime($homeworkDate));
            $lastThreeFromHomework = date('Y-m-d', strtotime('-3 months', strtotime($formattedDate)));

            $successdata = [];
            $query = (new \yii\db\Query())
                ->select(['subject', 'message', 'homework_date'])
                ->from($table)
                ->where([
                    'academic_year' => $academicYear,
                    'class' => $class,
                    'section' => $section,
                    // 'homework_date' => $formattedDate,
                ])->andWhere(['between', 'homework_date', $lastThreeFromHomework, $formattedDate])
                ->orderBy(['homework_date' => SORT_DESC])
                ->all(\Yii::$app->db2);



            foreach ($query as $data) {
                $homeworkday = date('l', strtotime($data['homework_date']));
                $successdata[] = [
                    "subject" => $data['subject'],
                    "message" => $data['message'],
                    "date" => $data['homework_date'],
                    "day" => $homeworkday
                ];
            }
            // If homework data exists, return success response
            if (!empty($successdata)) {
                return $this->asJson([
                    'status' => 'Success',
                    'code' => 200,
                    'message' => 'Homework data retrieved successfully',
                    'homework_date' => $formattedDate,
                    'data' => $successdata
                ]);
            } else {
                return $this->asJson(ApiHelper::ResponseData("Failed", 404, "No homework data found"));
            }
        } catch (\Exception $e) {
            return $this->asJson(ApiHelper::ResponseData("Failed", 500, "Error retrieving data", null, [
                'error' => $e->getMessage()
            ]));
        }
    }


    //Get Student fees details
    public function actionGetFeesDetails()
    {
        // Get POST request data using custom helper
        $postdata = ApiHelper::GetPostData();
        // List of required fields for this API
        $required = ['schoolCode', 'academic_year', 'class', 'studentId'];
        // Validate that all required fields are present and not empty
        foreach ($required as $feild) {
            if (!isset($postdata[$feild]) || trim($postdata[$feild]) === '') {
                return [
                    'status' => 'Failed',
                    'code' => 400,
                    'message' => 'missing  required feild ' . $feild
                ];
            }
        }
        // Extract values from request
        $academicYear = $postdata['academic_year'] ?? null;
        $schoolCode = $postdata['schoolCode'] ?? null;
        $class = $postdata['class'] ?? null;
        $studentId = $postdata['studentId'] ?? null;

        $tableStructure = Yii::$app->db->quoteTableName($schoolCode . 'fees_structure');
        $tableFeesType = Yii::$app->db->quoteTableName($schoolCode . 'fees_type');
        $tableInvoice = Yii::$app->db->quoteTableName($schoolCode . 'invoice');
        $tableInvoicemaster = Yii::$app->db->quoteTableName($schoolCode . 'invoice_master');
        $tablecourse = Yii::$app->db->quoteTableName($schoolCode . 'student_courses');
        $tablenotattended = Yii::$app->db->quoteTableName($schoolCode . 'not_attented_terms_history');
        $studentmasterTable    = $schoolCode . 'student_master';
        $getsibling = (new \yii\db\Query())->select(['sibling'])->from($studentmasterTable)->where(['id' => $studentId])->one(Yii::$app->db2);
        if (empty($getsibling)) {
            return [
                'status' => 'Failed',
                'code' => 400,
                'message' => 'sibling data not fount',
            ];
        }
        $getFeesData = (new \yii\db\Query())
            ->select([
                'ft.fees_type',
                'MAX(ts.due_date) AS due_date',
                'MAX(ts.amount) AS amount',

                'SUM(ti.paid_amount) AS paid_amount',
                'sc.is_new_student AS is_new_student',
                'ft.id AS id',
                'tna.fees_type AS not_attend'
            ])
            ->from([$tableStructure . ' ts'])
            ->innerJoin([$tableFeesType . ' ft'], 'ts.fees_type = ft.id')
            ->leftJoin(
                [$tableInvoice . ' ti'],
                "ft.id = ti.fees_type AND ti.student_id = :studentId AND ti.academic_year = :academicYear",
                [':studentId' => $studentId, ':academicYear' => $academicYear]
            )->leftJoin([$tablecourse . ' sc'], 'sc.student_id = :studentId', [':studentId' => $studentId])->leftJoin(
                [$tablenotattended . ' tna'],
                'ft.id = tna.fees_type AND tna.student_id = :studentId',
                [':studentId' => $studentId]
            )->where([
                'sc.course_status' => 1,
                'sc.academic_year' => $academicYear,
                'ts.academic_year' => $academicYear,
                'ts.grade_id' => $class,

            ])->groupBy(['ft.id', 'ft.fees_type', 'sc.is_new_student'])
            ->orderBy(['ft.id' => SORT_ASC])
            ->all(\Yii::$app->db2);
        // If no data found, return failure response
        if (empty($getFeesData)) {

            return [
                'status' => 'Failed',
                'code' => 400,
                'message' => 'data not fount',
            ];
        }

        // foreach ($getFeesData as $row) {

        //     $isNew = $row['is_new_student'] ?? 0;

        //     if ($isNew == 0 && $row['id'] == 1) {
        //         continue; // skip this row
        //     }
        //     //   print_r($getFeesData);

        //     $finalreturndata[] = $row;
        // }

        // reindex
        $finalreturndata = array_values($getFeesData);
        $getbilldata = (new \yii\db\Query())->select('*')->from($tableInvoicemaster)->where([
            'academic_year' => $academicYear,
            'student_id' => $studentId
        ])
            ->all(\Yii::$app->db2);
        $billdatareturn = [];
        foreach ($getbilldata as $row) {
            $paymentMode = Yii::$app->params['paymentMode'];
            // $feesStructureData['paymentMode'] = $paymentMode[$feesStructureDetails['invoicemaster']['payment_mode']];
            $billdatareturn[] = [
                "invoice_date" => $row['invoice_date'],
                "invoice_number" => $row['invoice_number'],
                "total_paid" => $row['total_amount'],
                "dicount" => $row['discount'],
                "total_amount" => $row['sub_total'],
                "payment_mode" => $paymentMode[$row['payment_mode']]
            ];
        }

        return [
            'status' => 'Success',
            'code' => 200,
            'message' => 'data fetched successful',
            'condition_data' => [
                'sibling' => $getsibling['sibling'],
                'is_new_student' => $getFeesData[0]['is_new_student']
            ],

            'data' => $finalreturndata,
            'billdata' => $billdatareturn
        ];
    }


    //Get STudent Attandance
    public function actionGetAttandance()
    {
        // Get POST data from API request
        $postdata = ApiHelper::GetPostData();
        // Required fields that must be present in the request
        $required = ['school_code', 'academic_year', 'studentId'];
        // Validate required fields
        foreach ($required as $feild) {
            if (!isset($postdata[$feild]) || trim($postdata[$feild]) === '') {
                return [
                    'status' => 'Failed',
                    'code' => 400,
                    'message' => 'missing  required feild ' . $feild
                ];
            }
        }
        // Assign POST data to variables
        $schoolCode = $postdata['school_code'];
        $academic_year = $postdata['academic_year'];
        $studentId = $postdata['studentId'];
        // Dynamic table names based on school code
        $calendarTable = $schoolCode . 'school_calender';
        $attendanceTable = $schoolCode . 'student_attendance';

        $query = (new \yii\db\Query())
            ->select([
                new \yii\db\Expression("DATE_FORMAT(SC.date, '%Y-%m') AS month"),
                new \yii\db\Expression("SUM(SC.is_holiday = 1) AS holidays"),
                new \yii\db\Expression("SUM(SC.is_weekend = 1) AS weekends"),
                new \yii\db\Expression("COUNT(SC.date) AS total_days"),
                new \yii\db\Expression("SUM(CASE WHEN TA.attendance_status = 1 THEN 1 ELSE 0 END) AS present"),
                new \yii\db\Expression("SUM(CASE WHEN TA.attendance_status = 0 THEN 1 ELSE 0 END) AS absent"),

            ])
            ->from(['SC' => $calendarTable])
            ->leftJoin(
                ['TA' => $attendanceTable],
                new \yii\db\Expression("
                SC.date = TA.attendance_date AND 
                TA.academic_year = :academic_year AND 
                TA.student_id = :student_id
            "),
                [':academic_year' => $academic_year, ':student_id' => $studentId]
            )
            ->where(['between', 'SC.date', '2025-06-01', '2026-03-31'])
            ->groupBy(new \yii\db\Expression("DATE_FORMAT(SC.date, '%Y-%m')"))
            ->orderBy(new \yii\db\Expression("DATE_FORMAT(SC.date, '%Y-%m')"))
            ->all(Yii::$app->db2);
        // If no data found, return error response
        if (empty($query)) {
            return [
                "status" => "failed",
                "code" => 404,
                "message" => "No data found"
            ];
        }

        return [
            "status" => "success",
            "code" => 200,
            "message" => "Student Attandance data fetched successfully",
            "data" => $query
        ];
    }


    //Get Student Checkin and Out
    public function actionGetStudentCheckIn()
    {
        $postData = ApiHelper::GetPostData();
        // Extract and sanitize parameters
        $schoolCode     = $postData['schoolCode'] ?? '';
        $academicYear   =  $postData['academicyear'] ?? '';
        $class          = $postData['class'] ?? '';
        $section        = $postData['section'] ?? '';
        $month          = $postData['month'] ?? '';
        $studentId      = $postData['student_id'] ?? null;
        // Validate required fields
        if (empty($schoolCode) || empty($academicYear) || empty($class) || empty($section) || empty($month) || empty($studentId)) {
            return $this->asJson(ApiHelper::ResponseData("Failed", 400, "Missing  required fields"));
        }
        // Calculate month start and end dates
        $startDate = date('Y-m-01', strtotime($month));
        $endDate   = date('Y-m-t', strtotime($month));
        // Dynamic table names based on school code
        $attendanceTable = $schoolCode . 'student_attendance_log';
        $studentTable    = $schoolCode . 'student_master';
        $calendarTable = $schoolCode . 'school_calender';
        $studentattendanceTable = $schoolCode . 'student_attendance';

        try {
            // Fetch student information from student_master table
            $studentInfo = (new \yii\db\Query())
                ->select(['id', 'first_name', 'last_name'])
                ->from($studentTable)
                ->where(['id' => $studentId])
                ->one(Yii::$app->db2);
            // If student not found, return error
            if (!$studentInfo) {
                return $this->asJson(ApiHelper::ResponseData("Failed", 404, "Student not found"));
            }


            $getattandanceData = (new \yii\db\Query())->select(['attendance_date'])->from($studentattendanceTable)->where([
                'student_id' => $studentId,
                'class' => $class,
                'section' => $section,
                'attendance_status' => 0
            ])->andWhere(['between', 'attendance_date', $startDate, $endDate])->column(Yii::$app->db2);

            $currentmonthattandance = !empty($getattandanceData) ? $getattandanceData : [];

            $getholidays = (new \yii\db\Query())
                ->select(['date'])
                ->from($calendarTable)
                ->where(['between', 'date', $startDate, $endDate])
                ->andWhere([
                    'or',
                    ['is_holiday' => 1],
                    ['is_weekend' => 1]
                ])
                ->column(Yii::$app->db2);




            // Get attendance records for the month
            $records = (new \yii\db\Query())
                ->select([
                    'a.date',
                    'a.check_in_time',
                    'a.check_out_time',
                    'a.status'
                ])
                ->from(['a' => $attendanceTable])
                ->where([
                    'a.academic_year' => $academicYear,
                    'a.class' => $class,
                    'a.section' => $section,
                    'a.student_id' => $studentId
                ])
                ->andWhere(['between', 'a.date', $startDate, $endDate])
                ->andWhere(['IN', 'a.status', [0, 1]])
                ->indexBy('date') // Easy lookup by date
                ->all(Yii::$app->db2);

            // Generate full month date range
            $period = new \DatePeriod(
                new \DateTime($startDate),
                new \DateInterval('P1D'),
                (new \DateTime($endDate))->modify('+1 day')
            );

            $finalData = [];

            foreach ($period as $date) {
                $dateStr = $date->format('Y-m-d');

                if (isset($records[$dateStr])) {
                    $record = $records[$dateStr];
                    $isHoliday = in_array($dateStr, $getholidays) ? 1 : 0;
                    $isAbsent = ($isHoliday === 0 && in_array($dateStr, $currentmonthattandance)) ? 1 : 0;

                    $finalData[] = [
                        'date' => $dateStr,
                        'check_in_time' => $record['check_in_time'],
                        'check_out_time' => $record['check_out_time'],
                        'status' => $record['status'],
                        'is_holiday' => $isHoliday,
                        'absent' => $isAbsent


                    ];
                } else {
                    $finalData[] = [
                        'date' => $dateStr,
                        'check_in_time' => '',
                        'check_out_time' => '',
                        'status' => '',
                        'is_holiday' => in_array($dateStr, $getholidays) ? 1 : 0,
                        'absent' => in_array($dateStr, $currentmonthattandance) ? 1 : 0

                    ];
                }
            }

            return $this->asJson(ApiHelper::ResponseData(
                "Successed",
                200,
                "Monthly check-in/out data for student fetched",
                null,
                [
                    'student_records' => $finalData,
                    'holiday_dates' => $getholidays
                ],

            ));
        } catch (\Exception $e) {
            return $this->asJson(ApiHelper::ResponseData("Failed", 500, "Internal Server Error: " . $e->getMessage()));
        }
    }

    public function actionGetStudentInformation()
    {
        try {
            $postdata = ApiHelper::GetPostData();
            $required = ["student_id", "academic_year", "schoolCode"];
            foreach ($required as $feild) {
                if (!isset($postdata[$feild]) || trim($postdata[$feild]) === '') {
                    return [
                        'status' => 'Failed',
                        'code' => 400,
                        'message' => 'missing  required feild ' . $feild
                    ];
                }
            }
            $schoolCode = $postdata['schoolCode'];
            $studentId = $postdata['student_id'];
            $academic_year = $postdata['academic_year'];
            $studentMasterTable  = $schoolCode . "student_master";
            $studentCoursesTable = $schoolCode . "student_courses";
            $gradeNamesTable     = $schoolCode . "grade_names";
            $sectionTable        = $schoolCode . "section";
            $studentInformation = (new \yii\db\Query())
                ->select(['id', 'first_name', 'last_name', 'father_name', 'father_contact_no', 'mother_name', 'mother_contact_no', 'admission_no',  'student_photo'])
                ->from($studentMasterTable)
                ->where(['id' => $studentId])->andWhere(['status' => 1])->one(\Yii::$app->db2);

            if (empty($studentInformation)) {
                return [
                    'status' => 'Failed',
                    'code' => 400,
                    'message' => 'student not found'
                ];
            }
            $getcouredetails = (new \yii\db\Query())->select(['class', 'section'])->from($studentCoursesTable)->where([
                'student_id' => $studentId,
                "academic_year" => $academic_year
            ])->one(\Yii::$app->db2);
            if (empty($getcouredetails)) {
                return [
                    'status' => 'Failed',
                    'code' => 400,
                    'message' => 'student Course deatils  not found'
                ];
            }
            $class = $getcouredetails['class'] ?? '';
            $section = $getcouredetails['section'] ?? '';
            $gradename = !empty($class) ? (new \yii\db\Query())->select(['grade_name'])->from($gradeNamesTable)->where(['id' => $class])->one(\Yii::$app->db2) : [];
            $sectionName = !empty($section) ? (new \yii\db\Query())->select(['section_name'])->from($sectionTable)->where(['id' => $section])->one(\Yii::$app->db2) : [];

            $finalreturndata = [
                "ID" => $studentInformation['id'],
                "studentName" => $studentInformation['first_name'] . ' ' . $studentInformation['last_name'],
                "grade_name" => $gradename['grade_name'],
                "sectionName" => $sectionName['section_name'],
                "admission_no" => $studentInformation['admission_no'],
                "student_photo" => $studentInformation['student_photo'],
                "father_name" => $studentInformation['father_name'],
                "father_contact_no" => $studentInformation['father_contact_no'],
                "mother_name" => $studentInformation['mother_name'],
                "mother_contact_no" => $studentInformation['mother_contact_no'],
                "class" => $class,
                "section" => $section

            ];

            return [
                'status' => 'Success',
                'code' => 200,
                'message' => 'student fetched  Successfully',
                // 'token' => $token,
                'data' => $finalreturndata
            ];
        } catch (\Exception $e) {
            return [
                'status' => 'Failed',
                'code' => 500,
                'message' => 'An unexpected error occurred: ' . $e->getMessage()
            ];
        }
    }
    public function actionSaveParentAppOtp()
    {
        $postData = ApiHelper::GetPostData();
        $required = ['schoolCode', 'date', 'message', 'mobile_number'];
        foreach ($required as $feild) {
            if (!isset($postData[$feild]) || trim($postData[$feild]) === '') {
                return [
                    'status' => 'Failed',
                    'code' => 400,
                    'message' => 'missing  required feild ' . $feild
                ];
            }
        }

        $schoolCode = trim($postData['schoolCode']);
        $message = trim($postData['message']);
        $mopileNumber = trim($postData['mobile_number']);
        $date = trim($postData['date']);
        $parentotptable = $schoolCode . 'parent_app_otp';
        // $currentDateTime = date('Y-m-d H:i:s', strtotime($date));

        try {
            $saveData = \Yii::$app->db2->createCommand()->insert($parentotptable, [
                'date' => $date,
                'message' => $message,
                'mobile_number' => $mopileNumber

            ])->execute();
            if ($saveData > 0) {
                return [
                    'status' => 'success',
                    'code' => 201,
                    'message' => "save parent otp successfully"
                ];
            } else {
                return [
                    'status' => 'Failed',
                    'code' => 404,
                    'message' => "save parent otp Failed"
                ];
            }
        } catch (\Exception $e) {
            return [
                'status' => 'Failed',
                'code' => 500,
                'message' => 'An unexpected error occurred: ' . $e->getMessage()
            ];
        }
    }
}
