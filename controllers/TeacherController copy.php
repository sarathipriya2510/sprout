<?php

namespace app\controllers;

use Yii;
use app\components\ApiHelper;
use app\modules\api\controllers\BaseController;
use app\models\StudentCourses;
use app\components\UserHelper;
use app\components\Helper;
use app\models\Employee;
use app\models\StudentMaster;
use app\models\AcademicYear;
use app\models\StudentHomework;
use app\models\StudentExamMarks;
use app\models\CheckInCheckOut;
use yii\helpers\ArrayHelper;
use app\models\ClassTiming;
use app\models\Subject;
use app\models\TimeTable;
use app\models\Grade;
use app\models\StudentAttendanceLog;


class TeacherController extends \yii\rest\Controller
{
    public function actionLogin()
    {
        $postData = ApiHelper::GetPostData();

        $checkCredentials = ApiHelper::CheckLoginCredentials($postData);

        if (!empty($checkCredentials) && is_array($checkCredentials)) {
            $userLogin = $checkCredentials;
            // pr($userLogin);
            $userId = (int)($userLogin['id']);
            // pr($userId);
            $token = ApiHelper::generateToken($userId);
            // $email = $postData['email'];

            $schoolCode = $userLogin['company_code'] . '_';

            $currentAcademicYearId = (new \yii\db\Query())
                ->select(['id'])
                ->from($schoolCode . 'academic_year')
                ->orderBy(['id' => SORT_DESC])
                ->one(\Yii::$app->db2)['id'] ?? 1;

            // pr($currentAcademicYearId);
            $data['userId'] = $userId;
            $data['email'] = $userLogin['email'];
            $data['username'] = ucfirst($userLogin['username']);
            $data['mobile'] = (int)($userLogin['phone_number']);
            $data['role'] = ApiHelper::getCurrentRoleName($userId);
            $data['schoolCode'] = $schoolCode;
            $data['academicYearId'] = $currentAcademicYearId;
            // pr($currentAcademicYearId);

            $result = ApiHelper::ResponseData("Success", 200, "Login Successfully", $token, $data);
        } else {
            $result = ApiHelper::ResponseData("Failed", 401, $checkCredentials);
        }

        return $this->asJson($result);
    }

    // Students List
    public function actionGetStudentsList()
    {
        $postData = ApiHelper::GetPostData();
        $token = ApiHelper::CheckTokenExistsOrNot($postData);

        if (empty($token)) {
            return $this->asJson(ApiHelper::ResponseData("Failed", 401, $token));
        }

        $userId = ApiHelper::decodeToken($token);
        $className = $postData['class'] ?? '';
        $section = $postData['section'] ?? '';
        $schoolCode = $postData['schoolCode'] ?? '';
        $currentAcademicYearId = $postData['academic_year'] ?? '';

        // Get the latest academic year ID
        $currentAcademicYearId = (new \yii\db\Query())
            ->select(['id'])
            ->from($schoolCode . 'academic_year')
            ->orderBy(['id' => SORT_DESC])
            ->one(\Yii::$app->db2)['id'] ?? 1;
        // pr($currentAcademicYearId);
        // Query to get student information
        $studentInfo = (new \yii\db\Query())
            ->select('sc.*, sm.*')
            ->from($schoolCode . 'student_courses sc')
            ->innerJoin($schoolCode . 'student_master sm', 'sc.student_id = sm.id')
            ->where([
                'sc.class' => $className,
                'sc.section' => $section,
                'sc.academic_year' => $currentAcademicYearId,
                'sm.status' => 1,
            ])
            ->all(\Yii::$app->db2);
        // pr($studentInfo);

        // Build the students list
        $studentsList = [];
        foreach ($studentInfo as $student) {
            $data = [
                'studentId' => $student['id'],
                'attendanceStatus' => (int)($student['status'] == 1),
                'admissionNo' => $student['admission_no'],
                'firstName' => ucfirst($student['first_name']),
            ];
            $studentsList[] = $data; // Add to array without specific keys
        }

        // Return the response
        return $this->asJson(ApiHelper::ResponseData("Success", 200, "Successfully", null, [
            'studentsList' => $studentsList
        ]));
    }

    // Retrieves section details for the specified class and school.  
    public function actionGetSectionInfo()
    {
        $postData = ApiHelper::GetPostData();

        // Token Validation
        $token = ApiHelper::CheckTokenExistsOrNot($postData);
        if (empty($token)) {
            return $this->asJson(ApiHelper::ResponseData("Failed", 401, "Token missing or invalid"));
        }

        $userId = ApiHelper::decodeToken($token);

        // Input values
        $className = $postData['class'] ?? '';
        $currentAcademicYearId = $postData['academicYearId'] ?? '';
        $schoolCode = $postData['schoolCode'] ?? '';

        // Required field validation
        if (empty($className) || empty($currentAcademicYearId) || empty($schoolCode)) {
            return $this->asJson(ApiHelper::ResponseData("Failed", 400, "Missing required fields"));
        }

        // Table name
        $studentCoursesTable = $schoolCode . 'student_courses';

        try {
            // Get section list
            $getSectionList = (new \yii\db\Query())
                ->select(['sc.section AS id', 'sc.section AS label'])
                ->from(["sc" => $studentCoursesTable])
                ->where([
                    'sc.class' => $className,
                    'sc.academic_year' => $currentAcademicYearId
                ])
                ->groupBy(['sc.section'])
                ->orderBy(['sc.section' => SORT_ASC])
                ->all(\Yii::$app->db2);

            if (empty($getSectionList)) {
                return $this->asJson(ApiHelper::ResponseData("Failed", 404, "No sections found for this class"));
            }

            // Convert label (e.g., 3 → C, 4 → D)
            foreach ($getSectionList as &$row) {
                $row['label'] = chr(64 + intval($row['label']));
            }

            $sectionDropdown = ArrayHelper::map($getSectionList, 'id', 'label');

            return $this->asJson(ApiHelper::ResponseData("Success", 200, "Sections fetched successfully", null, [
                'getSectionList' => $getSectionList,
                'sectionDropdown' => $sectionDropdown,
            ]));
        } catch (\yii\db\Exception $e) {
            return $this->asJson(ApiHelper::ResponseData("Failed", 500, "DB Error: " . $e->getMessage()));
        }
    }


    // Get Subject List 
    public function actionGetSubjectList()
    {
        $postData = ApiHelper::GetPostData();
        $token = ApiHelper::CheckTokenExistsOrNot($postData);

        if (empty($token)) {
            return $this->asJson(ApiHelper::ResponseData("Failed", 401, "Invalid token"));
        }

        $schoolCode = $postData['schoolCode'] ?? '_';
        $class = $postData['class'] ?? '';
        $section = $postData['section'] ?? '';
        $academicYear = $postData['academic_year'] ?? '';

        if (!$schoolCode || !$class || !$section || !$academicYear) {
            return $this->asJson(ApiHelper::ResponseData("Failed", 400, "Missing required fields"));
        }

        $subjectMasterTable = $schoolCode . 'subject_allocation_master';
        $subjectAllocTable = $schoolCode . 'subject_allocations';
        $subjectTable = $schoolCode . 'subject';
        $gradeTable = $schoolCode . 'grade_names';

        try {
            //  Validate grade
            $grade = (new \yii\db\Query())
                ->select(['id'])
                ->from($gradeTable)
                ->where(['id' => $class])
                ->one(Yii::$app->db2);

            if (!$grade) {
                return $this->asJson(ApiHelper::ResponseData("Failed", 404, "Invalid class/grade"));
            }

            //  Fetch subject allocation master ID
            $subjectMaster = (new \yii\db\Query())
                ->select(['id'])
                ->from($subjectMasterTable)
                ->where([
                    'academic_year' => $academicYear,
                    'grade_id' => $class,
                    'section_id' => $section,
                ])
                ->one(Yii::$app->db2);

            if (!$subjectMaster) {
                return $this->asJson(ApiHelper::ResponseData("Failed", 404, "No subject master found"));
            }

            //  Get subjects
            $subjects = (new \yii\db\Query())
                ->select(['s.id', 's.subject_name'])
                ->from(['sa' => $subjectAllocTable])
                ->leftJoin(['s' => $subjectTable], 's.id = sa.subject_id')
                ->where([
                    'sa.subject_allocation_master_id' => $subjectMaster['id'],
                    'sa.academic_year' => $academicYear,
                ])
                ->all(Yii::$app->db2);

            if ($subjects) {
                return $this->asJson(ApiHelper::ResponseData(
                    "Success",
                    200,
                    "Subjects fetched successfully",
                    $postData['token'],
                    ['subjects' => $subjects]
                ));
            }

            return $this->asJson(ApiHelper::ResponseData("Failed", 404, "No subjects found"));
        } catch (\Exception $e) {
            return $this->asJson(ApiHelper::ResponseData("Failed", 500, "Server Error: " . $e->getMessage()));
        }
    }

    //  class list based on academic year and schoolCode

    public function actionGetClassInfo()
    {
        $postData = ApiHelper::GetPostData();

        // Token Validation
        $token = ApiHelper::CheckTokenExistsOrNot($postData);
        if (empty($token)) {
            return $this->asJson(ApiHelper::ResponseData("Failed", 401, "Token missing or invalid"));
        }

        $userId = ApiHelper::decodeToken($token);
        $schoolCode = $postData['schoolCode'] ?? '';
        $academicYear = $postData['academic_year'] ?? '';

        // Validation
        if (empty($schoolCode) || empty($academicYear)) {
            return $this->asJson(ApiHelper::ResponseData("Failed", 400, "Missing schoolCode or academic_year"));
        }

        // Table name
        $studentTable = $schoolCode . 'grade_names';

        // Get distinct class list
        $getClassList = (new \yii\db\Query())
            ->select(['id AS id', 'grade_name AS label'])
            ->from($schoolCode . 'grade_names')

            ->all(\Yii::$app->db2);

        if (empty($getClassList)) {
            return $this->asJson(ApiHelper::ResponseData("Failed", 404, "No classes found for the given academic year"));
        }

        $classDropdown = \yii\helpers\ArrayHelper::map($getClassList, 'id', 'label');

        return $this->asJson(ApiHelper::ResponseData("Success", 200, "Classes fetched successfully", null, [
            'getClassList' => $getClassList,
            'classDropdown' => $classDropdown
        ]));
    }


    //   00008_student_master 

    public function actionGetStudentsInfo()
    {
        $postData = ApiHelper::GetPostData();
        $token = ApiHelper::CheckTokenExistsOrNot($postData);

        if (empty($token)) {
            return $this->asJson(ApiHelper::ResponseData("Failed", 401, $token));
        }

        $userId    = ApiHelper::decodeToken($token);
        $schoolCode = $postData['schoolCode'] ?? '';
        $studentId = $postData['student_id'] ?? '';

        $currentAcademicYearId = (new \yii\db\Query())
            ->select(['id'])
            ->from($schoolCode . 'academic_year')
            ->orderBy(['id' => SORT_DESC])
            ->one(\Yii::$app->db2)['id'] ?? 1;

        // pr($currentAcademicYearId);
        $studentInfo = (new \yii\db\Query())
            ->from($schoolCode . 'student_master sm')          // SELECT id,roll_no FROM `00008_student_master` WHERE status = 1;
            ->where([
                'sm.id' => $studentId,
                'sm.status' => 1
            ])
            ->one(\Yii::$app->db2);

        // pr($studentInfo);
        if (!$studentInfo) {
            return $this->asJson(ApiHelper::ResponseData("Failed", 404, "Student not found"));
        }
        $currentDate = date('Y-m-d');

        $data['studentId'] = $studentId;
        $data['admissionNo'] = $studentInfo['admission_no'];
        $data['firstName'] = ucfirst($studentInfo['first_name']);
        $data['status'] = (int)($studentInfo['status'] == 1);
        $data['currentDate'] = $currentDate;


        $result = ApiHelper::ResponseData("Success", 200, "Login Successfully", $token, $data); // Now correctly placed
        return $this->asJson($result);
    }


    //  Save Student Attendance 
    public function actionSaveStudentAttendance()
    {
        $postData = ApiHelper::GetPostData();
        $token = ApiHelper::CheckTokenExistsOrNot($postData);

        if (empty($token)) {
            return $this->asJson(ApiHelper::ResponseData("Failed", 401, "Token missing"));
        }

        $userId = ApiHelper::decodeToken($token);
        $schoolCode = $postData['schoolCode'] ?? '';
        $attendanceData = $postData['attendance_data'] ?? [];
        $academicYear = $postData['academic_year'] ?? null;

        // Validation
        if (empty($schoolCode) || empty($attendanceData) || empty($academicYear)) {
            return $this->asJson(ApiHelper::ResponseData("Failed", 400, "Missing schoolCode, attendance_data, or academic_year"));
        }

        $currentDate = date('Y-m-d');
        $currentTime = date('Y-m-d H:i:s');

        $successData = [];
        $errorData = [];

        foreach ($attendanceData as $item) {
            $studentId = $item['student_id'] ?? '';
            $class = $item['class'] ?? '';
            $section = $item['section'] ?? '';
            $attendanceStatus = $item['attendance_status'] ?? '';
            $attendanceDate = $item['attendance_date'] ?? $currentDate;

            if (empty($studentId) || empty($class) || empty($section) || $attendanceStatus === '') {
                $errorData[] = ['student_id' => $studentId, 'error' => 'Missing fields'];
                continue;
            }

            $studentInfo = (new \yii\db\Query())
                ->from($schoolCode . 'student_master sm')
                ->where(['sm.id' => $studentId, 'sm.status' => 1])
                ->one(\Yii::$app->db2);

            if (!$studentInfo) {
                $errorData[] = ['student_id' => $studentId, 'error' => 'Student not found'];
                continue;
            }

            try {
                \Yii::$app->db2->createCommand()->insert($schoolCode . 'student_attendance', [
                    'student_id' => $studentId,
                    'academic_year' => $academicYear,
                    'attendance_date' => $attendanceDate,
                    'class' => $class,
                    'section' => $section,
                    'attendance_status' => $attendanceStatus,
                    'created_by' => $userId,
                    'created_on' => $currentTime,
                    'updated_by' => $userId,
                    'updated_on' => $currentTime,
                ])->execute();

                $successData[] = [
                    'studentId' => $studentId,
                    'class' => $class,
                    'section' => ucfirst($section),
                    'attendance_status' => (int)$attendanceStatus,
                    'attendance_date' => $attendanceDate,

                ];
            } catch (\Exception $e) {
                $errorData[] = ['student_id' => $studentId, 'error' => $e->getMessage()];
            }
        }

        return $this->asJson(ApiHelper::ResponseData("Success", 200, "Student Attendance successfully", $token, [
            'Student Attendance Data' => $successData,
            // 'errors' => $errorData  // Uncomment if you want to return errors too
        ]));
    }

    // History Attendance 
    public function actionStudentsHistoryAttendance()
    {
        $postData = ApiHelper::GetPostData();
        $token = ApiHelper::CheckTokenExistsOrNot($postData);

        if (empty($token)) {
            return $this->asJson(ApiHelper::ResponseData("Failed", 401, "Invalid Token"));
        }

        // Extract input data
        $schoolCode = $postData['schoolCode'] ?? '';
        $currentAcademicYearId = $postData['academic_year'] ?? '';
        // pr($currentAcademicYearId);
        $attendanceDate = $postData['attendance_date'] ?? '';
        $class = $postData['class'] ?? '';
        $section = $postData['section'] ?? '';


        // Input validation
        if (empty($schoolCode) || empty($attendanceDate) || empty($class) || empty($section) || empty($currentAcademicYearId)) {
            return $this->asJson(ApiHelper::ResponseData("Failed", 400, "schoolCode, academic_year, attendance_date, class, and section are required"));
        }

        // Validate date format
        if (empty($attendanceDate)) {
            return $this->asJson(ApiHelper::ResponseData("Failed", 400, "Invalid date format for attendance data"));
        }

        // Validate date is real
        try {
            $date = new \DateTime($attendanceDate);
        } catch (\Exception $e) {
            return $this->asJson(ApiHelper::ResponseData("Failed", 400, "Invalid date for attendance data"));
        }

        // Query 
        $query = (new \yii\db\Query())
            ->select([
                'sa.student_id',
                'sm.first_name',
                'sm.admission_no',
                'sa.class',
                'sa.section',
                'sa.attendance_status',
                'sa.attendance_date'
            ])
            ->from($schoolCode . 'student_attendance sa')
            ->innerJoin($schoolCode . 'student_master sm', 'sa.student_id = sm.id')
            ->where([
                'sa.attendance_date' => $attendanceDate,
                'sa.academic_year' => $currentAcademicYearId,
                'sa.class' => $class,
                'sa.section' => $section,
                'sm.status' => 1
            ]);

        $attendanceRecords = $query->all(\Yii::$app->db2);

        // If no records found
        if (empty($attendanceRecords)) {

            return $this->asJson(['status' => 'Failed', 'code' => 404, 'message' => 'No attendance records found for the specified date.']);
        }

        // Map attendance records to response format
        $studentList = array_map(function ($postData) {
            return [
                'student_id' => $postData['student_id'],
                'first_name' => ucfirst($postData['first_name']),
                'admission_no' => strtoupper($postData['admission_no']),
                'class' => $postData['class'],
                'section' => $postData['section'],
                'attendance_status' => $postData['attendance_status'], //  0=Absent, 1=Present
                'attendance_date' => $postData['attendance_date']
            ];
        }, $attendanceRecords);

        // Return successful response
        return $this->asJson(ApiHelper::ResponseData("Success", 200, "Attendance history fetched", $token, [
            'students' => $studentList
        ]));
    }


    // Student Home Work Save                  
    public function actionSaveStudentHomeworkData()
    {
        $postData = ApiHelper::GetPostData();
        $token = ApiHelper::CheckTokenExistsOrNot($postData);

        if (empty($token)) {
            return $this->asJson(ApiHelper::ResponseData("Failed", 401, "Token missing"));
        }

        $userId = ApiHelper::decodeToken($token);
        $schoolCode = $postData['schoolCode'] ?? '';
        $homeworks = $postData['homeworks'] ?? [];

        if (empty($schoolCode) || empty($homeworks)) {
            return $this->asJson(ApiHelper::ResponseData("Failed", 400, "Missing required fields"));
        }

        $currentTime = date('Y-m-d H:i:s');
        $successData = [];
        $errorData = [];
        $transaction = \Yii::$app->db2->beginTransaction();

        try {
            foreach ($homeworks as $homework) {
                $academicYear = $homework['academic_year'] ?? '';
                $homeworkDate = $homework['homework_date'] ?? '';
                $class = $homework['class'] ?? '';
                $section = $homework['section'] ?? '';
                $subject = $homework['subject'] ?? '';
                $message = $homework['message'] ?? '';

                // Validate input fields
                if (
                    empty($academicYear) || empty($homeworkDate) || empty($class) ||
                    empty($section) || empty($subject) || empty($message)
                ) {
                    $errorData[] = ['error' => 'Missing required fields for homework entry'];
                    continue;
                }

                // Validate academic year exists
                $academicYearId = (new \yii\db\Query())
                    ->select(['id'])
                    ->from($schoolCode . 'academic_year')
                    ->where(['id' => $academicYear])
                    ->one(\Yii::$app->db2)['id'] ?? null;

                if (empty($academicYearId)) {
                    $errorData[] = ['error' => 'Invalid academic year for class ' . $class . ' section ' . $section];
                    continue;
                }

                \Yii::$app->db2->createCommand()->insert($schoolCode . 'student_homework', [
                    'academic_year' => $academicYearId,
                    'homework_date' => date('Y-m-d', strtotime($homeworkDate)),
                    'class' => $class,
                    'section' => $section,
                    'subject' => $subject,
                    'message' => $message,
                    'created_by' => $userId,
                    'created_on' => $currentTime,
                    'updated_by' => $userId,
                    'updated_on' => $currentTime,
                ])->execute();

                $successData[] = [
                    'class' => $class,
                    'section' => ucfirst($section),
                    'homework_date' => $homeworkDate,
                    'subject' => $subject,
                    'message' => $message,
                ];
            }

            if (!empty($successData)) {
                $transaction->commit();
                return $this->asJson(ApiHelper::ResponseData("Success", 200, "Student Homework saved successfully", $token, [
                    'Student Homework Data' => $successData,
                    // 'errors' => $errorData
                ]));
            } else {
                $transaction->rollBack();
                return $this->asJson(ApiHelper::ResponseData("Failed", 400, "No valid homework data saved", $token, [
                    'errors' => $errorData
                ]));
            }
        } catch (\Exception $e) {
            $transaction->rollBack();
            $errorData[] = ['error' => $e->getMessage()];
            return $this->asJson(ApiHelper::ResponseData("Failed", 500, "Failed to save homework", $token, [
                'errors' => $errorData
            ]));
        }
    }

    // Fetch student homework details based on input data            
    public function actionGetStudentHomeworkData()
    {
        $postData = ApiHelper::GetPostData();
        $token = ApiHelper::CheckTokenExistsOrNot($postData);

        if (empty($token)) {
            return $this->asJson(ApiHelper::ResponseData("Failed", 401, "Token missing"));
        }

        $userId = ApiHelper::decodeToken($token);
        $schoolCode = $postData['schoolCode'] ?? '';
        $academicYear = $postData['academic_year'] ?? '';
        $homeworkDate = $postData['homework_date'] ?? '';
        $class = $postData['class'] ?? '';
        $section = $postData['section'] ?? '';
        $subject = $postData['subject'] ?? '';

        if (empty($schoolCode) || empty($academicYear) || empty($homeworkDate) || empty($class) || empty($section) || empty($subject)) {
            return $this->asJson(ApiHelper::ResponseData("Failed", 400, "Missing required fields"));
        }

        try {
            $query = (new \yii\db\Query())
                ->select(['subject', 'message'])
                ->from($schoolCode . 'student_homework')
                ->where([
                    'academic_year' => $academicYear,
                    'class' => $class,
                    'section' => $section,
                    'subject' => $subject,
                    'homework_date' => date('Y-m-d', strtotime($homeworkDate))
                ]);

            $data = $query->all(\Yii::$app->db2);

            if (!empty($data)) {
                $results = [];
                foreach ($data as $item) {
                    $results[] = [
                        'subject' => $item['subject'],
                        'message' => $item['message']
                    ];
                }

                return $this->asJson([
                    'status' => 'Success',
                    'code' => 200,
                    'message' => 'Homework data retrieved successfully',
                    'token' => $token,
                    'homework_date' => date('Y-m-d', strtotime($homeworkDate)),
                    'data' => $results
                ]);
            } else {
                return $this->asJson(ApiHelper::ResponseData("Failed", 404, "No homework data found"));
            }
        } catch (\Exception $e) {
            return $this->asJson(ApiHelper::ResponseData("Failed", 500, "Error retrieving data", $token, [
                'error' => $e->getMessage()
            ]));
        }
    }

    // Student Home Work  Update 
    public function actionUpdateStudentHomeworkData()
    {
        $postData = ApiHelper::GetPostData();
        $token = ApiHelper::CheckTokenExistsOrNot($postData);

        if (empty($token)) {
            return $this->asJson(ApiHelper::ResponseData("Failed", 401, "Token missing"));
        }

        $userId = ApiHelper::decodeToken($token);
        $schoolCode = $postData['schoolCode'] ?? '';
        $homeworks = $postData['homeworks'] ?? [];

        if (empty($schoolCode) || empty($homeworks)) {
            return $this->asJson(ApiHelper::ResponseData("Failed", 400, "Missing required fields"));
        }

        if (!preg_match('/^[a-zA-Z0-9_]+$/', $schoolCode)) {
            return $this->asJson(ApiHelper::ResponseData("Failed", 400, "Invalid school code format"));
        }

        $currentTime = date('Y-m-d H:i:s');
        $successData = [];
        $errorData = [];
        $transaction = \Yii::$app->db2->beginTransaction();

        try {
            foreach ($homeworks as $homework) {
                $academicYear = $homework['academic_year'] ?? '';
                $homeworkDate = $homework['homework_date'] ?? '';
                $class = $homework['class'] ?? '';
                $section = $homework['section'] ?? '';
                $subject = $homework['subject'] ?? '';
                $messages = $homework['messages'] ?? [];

                // Message array validation
                if (!is_array($messages) || empty($messages)) {
                    $errorData[] = ['error' => 'Missing or invalid messages array for class ' . $class];
                    continue;
                }

                // Combine all messages into a single string (optional)
                $messageText = '';
                foreach ($messages as $msgObj) {
                    if (isset($msgObj['message'])) {
                        $messageText .= $msgObj['message'] . " ";
                    }
                }
                $messageText = trim($messageText);

                // Validate input fields
                $missingFields = [];
                if (empty($academicYear)) $missingFields[] = 'academic_year';
                if (empty($homeworkDate)) $missingFields[] = 'homework_date';
                if (empty($class)) $missingFields[] = 'class';
                if (empty($section)) $missingFields[] = 'section';
                if (empty($subject)) $missingFields[] = 'subject';
                if (empty($messageText)) $missingFields[] = 'message';

                if (!empty($missingFields)) {
                    $errorData[] = ['error' => 'Missing required fields: ' . implode(', ', $missingFields)];
                    continue;
                }

                // Validate academic_year and class are numeric
                if (!is_numeric($academicYear)) {
                    $errorData[] = ['error' => 'Invalid academic year: must be numeric for class ' . $class];
                    continue;
                }
                if (!is_numeric($class)) {
                    $errorData[] = ['error' => 'Invalid class: must be numeric for class ' . $class];
                    continue;
                }

                // Validate homework_date
                $parsedHomeworkDate = date('Y-m-d', strtotime($homeworkDate));
                if (!$parsedHomeworkDate || $parsedHomeworkDate === '1970-01-01') {
                    $errorData[] = ['error' => 'Invalid homework date format for class ' . $class];
                    continue;
                }

                // Validate academic year exists
                $academicYearId = (new \yii\db\Query())
                    ->select(['id'])
                    ->from($schoolCode . 'academic_year')
                    ->where(['id' => $academicYear])
                    ->scalar(\Yii::$app->db2);

                if (empty($academicYearId)) {
                    $errorData[] = ['error' => 'Academic year does not exist for class ' . $class];
                    continue;
                }

                // Update homework record(s)
                $rowsAffected = \Yii::$app->db2->createCommand()
                    ->update($schoolCode . 'student_homework', [
                        'academic_year' => $academicYearId,
                        'homework_date' => $parsedHomeworkDate,
                        'class' => $class,
                        'section' => $section,
                        'subject' => $subject,
                        'message' => $messageText,
                        'updated_by' => $userId,
                        'updated_on' => $currentTime,
                    ], [
                        'class' => $class,
                        'section' => $section,
                        'subject' => $subject,
                        'homework_date' => $parsedHomeworkDate
                    ])->execute();

                if ($rowsAffected > 0) {
                    $successData[] = [
                        'academic_year' => $academicYearId,
                        'homework_date' => $parsedHomeworkDate,
                        'class' => $class,
                        'section' => $section,
                        'subject' => $subject,
                        'message' => $messageText,
                    ];
                } else {
                    $errorData[] = ['error' => "No homework records found for class: $class, section: $section, subject: $subject, homework_date: $homeworkDate"];
                }
            }

            if (!empty($successData)) {
                $transaction->commit();
                return $this->asJson(ApiHelper::ResponseData("Success", 200, "Student Homework updated successfully", $token, [
                    'Student Homework Data' => $successData,
                ]));
            } else {
                $transaction->rollBack();
                return $this->asJson(ApiHelper::ResponseData("Failed", 400, "No valid homework data updated", [
                    'errors' => $errorData ?: ['error' => 'No records were updated']
                ]));
            }
        } catch (\Exception $e) {
            $transaction->rollBack();
            \Yii::error("Failed to update homework: " . $e->getMessage(), __METHOD__);
            $errorData[] = ['error' => 'Internal server error'];
            return $this->asJson([
                'status'  => 'error',
                'code'    => 404,
                'message' => 'No homework records found',
            ]);
        }
    }


    // Save Student Exam Mark 
    public function actionSaveStudentExamMark()
    {
        $postData = ApiHelper::GetPostData();
        $token = ApiHelper::CheckTokenExistsOrNot($postData);

        if (empty($token)) {
            return ApiHelper::ResponseData("Failed", 401, "Token missing");
        }

        $userId = ApiHelper::decodeToken($token);
        $schoolCode = $postData['schoolCode'] ?? '';
        $academicYear = $postData['academic_year'] ?? '';
        $class = $postData['class'] ?? '';
        $section = $postData['section'] ?? '';
        $examTerm = $postData['exam_term'] ?? '';
        $subjectName = $postData['subject_name'] ?? '';
        $students = $postData['students'] ?? [];

        // Validate required fields
        if (empty($schoolCode) || empty($academicYear) || empty($class) || empty($section) || empty($examTerm) || empty($subjectName) || empty($students)) {
            return ApiHelper::ResponseData("Failed", 400, "Missing required fields.");
        }

        $currentTime = date('Y-m-d H:i:s');
        $successData = [];
        $errorData = [];
        $studentIds = array_column($students, 'student_id');

        // Fetch student names from 00001_student_master table using id
        $studentNames = \Yii::$app->db2->createCommand(
            "SELECT id, first_name FROM {$schoolCode}student_master WHERE id IN ('" . implode("','", $studentIds) . "')"
        )->queryAll();
        $studentNameMap = array_column($studentNames, 'first_name', 'id');

        foreach ($students as $student) {
            $rollNo = $student['roll_no'] ?? ''; // Keep roll_no as per input and exam_marks table
            $studentId = $student['student_id'] ?? '';
            $marks = $student['marks'] ?? '';

            if (empty($rollNo) || empty($studentId) || $marks === '') {
                $errorData[] = ['roll_no' => $rollNo, 'error' => 'Missing fields'];
                continue;
            }

            try {
                \Yii::$app->db2->createCommand()->insert($schoolCode . 'student_exam_marks', [
                    'academic_year' => $academicYear,
                    'class' => $class,
                    'section' => $section,
                    'exam_term' => $examTerm,
                    'roll_no' => $rollNo, // Matches the column in 00001_student_exam_marks
                    'subject_name' => $subjectName,
                    'student_id' => $studentId,
                    'marks' => $marks,
                    'created_by' => $userId,
                    'created_on' => $currentTime,
                    'updated_by' => $userId,
                    'updated_on' => $currentTime,
                ])->execute();

                $studentName = $studentNameMap[$studentId] ?? 'Unknown';
                $successData[] = [
                    'roll_no' => $rollNo,
                    'student_name' => $studentName,
                    'marks' => $marks,
                ];
            } catch (\Exception $e) {
                $errorData[] = ['roll_no' => $rollNo, 'error' => $e->getMessage()];
            }
        }

        return ApiHelper::ResponseData("Success", 200, "Student Exam Marks saved successfully", $token, [
            'saved' => $successData,
            'errors' => $errorData
        ]);
    }
    // Get Student Exam Mark 
    public function actionGetStudentExamMark()
    {
        $postData = ApiHelper::GetPostData();
        $token = ApiHelper::CheckTokenExistsOrNot($postData);

        if (empty($token)) {
            return $this->asJson(ApiHelper::ResponseData("Failed", 401, "Token missing"));
        }

        $schoolCode = $postData['schoolCode'] ?? '';
        $academicYear = $postData['academic_year'] ?? '';
        $class = $postData['class'] ?? '';
        $section = $postData['section'] ?? '';
        $examTerm = $postData['exam_term'] ?? '';
        $subjectName = $postData['subject_name'] ?? '';
        $students = $postData['students'] ?? [];

        // Validate required fields
        $missingFields = [];
        if (empty($schoolCode)) $missingFields[] = 'schoolCode';
        if (empty($academicYear)) $missingFields[] = 'academic_year';
        if (empty($class)) $missingFields[] = 'class';
        if (empty($section)) $missingFields[] = 'section';
        if (empty($examTerm)) $missingFields[] = 'exam_term';
        if (empty($subjectName)) $missingFields[] = 'subject_name';
        if (empty($students)) $missingFields[] = 'students';

        if (!empty($missingFields)) {
            return $this->asJson(ApiHelper::ResponseData("Failed", 400, "Missing fields: " . implode(', ', $missingFields)));
        }

        // Fetch student names from 00010_student_master table using student_id
        $studentIds = array_column($students, 'student_id');
        $studentNames = \Yii::$app->db2->createCommand(
            "SELECT id, first_name FROM {$schoolCode}student_master WHERE id IN ('" . implode("','", $studentIds) . "')"
        )->queryAll();
        $studentNameMap = array_column($studentNames, 'first_name', 'id');

        $result = [];

        foreach ($students as $student) {
            $rollNo = $student['roll_no'] ?? '';
            $studentId = $student['student_id'] ?? '';

            if (empty($rollNo) || empty($studentId)) {
                continue;
            }

            // Fetch marks from 00010_student_exam_marks table using student_id and academic_year directly
            $marks = (new \yii\db\Query())
                ->select(['marks'])
                ->from($schoolCode . 'student_exam_marks')
                ->where([
                    'academic_year' => $academicYear,
                    'class' => $class,
                    'section' => $section,
                    'exam_term' => $examTerm,
                    'subject_name' => $subjectName,
                    'student_id' => $studentId
                ])
                ->scalar(\Yii::$app->db2) ?? '';

            $studentName = $studentNameMap[$studentId] ?? 'Unknown';

            $result[] = [
                'roll_no' => $rollNo,
                'student_id' => $studentId,
                'student_name' => $studentName,
                'marks' => $marks
            ];
        }

        return $this->asJson(ApiHelper::ResponseData("Success", 200, "Student Exam Marks Fetched", $token, $result));
    }


    // Update Student Exam Mark 
    public function actionUpdateStudentExamMark()
    {
        $postData = ApiHelper::GetPostData();
        $token = ApiHelper::CheckTokenExistsOrNot($postData);

        if (empty($token)) {
            return $this->asJson(ApiHelper::ResponseData("Failed", 401, "Token missing"));
        }

        $userId = ApiHelper::decodeToken($token);
        $schoolCode = $postData['schoolCode'] ?? '';
        $academicYearStr = $postData['academic_year'] ?? '';
        $class = $postData['class'] ?? '';
        $section = $postData['section'] ?? '';
        $examTerm = $postData['exam_term'] ?? '';
        $subjectName = $postData['subject_name'] ?? '';
        $students = $postData['students'] ?? [];

        // Validate common fields
        $missingFields = [];
        if (empty($schoolCode)) $missingFields[] = 'schoolCode';
        if (empty($academicYearStr)) $missingFields[] = 'academic_year';
        if (empty($class)) $missingFields[] = 'class';
        if (empty($section)) $missingFields[] = 'section';
        if (empty($examTerm)) $missingFields[] = 'exam_term';
        if (empty($subjectName)) $missingFields[] = 'subject_name';
        if (empty($students)) $missingFields[] = 'students';

        if (!empty($missingFields)) {
            return $this->asJson(ApiHelper::ResponseData("Failed", 400, "Missing fields: " . implode(', ', $missingFields)));
        }

        // Fetch student IDs and names to validate roll_no
        $rollNos = array_column($students, 'roll_no');
        $studentNames = (new \yii\db\Query())
            ->select(['sm.id', 'sm.first_name', 'sm.admission_no'])
            ->from($schoolCode . 'student_master sm')
            ->innerJoin($schoolCode . 'student_courses sc', 'sc.student_id = sm.id')
            ->where(['sc.academic_year' => $academicYearStr, 'sc.class' => $class, 'sc.section' => $section])
            ->all(\Yii::$app->db2);
        $studentNameMap = array_column($studentNames, 'first_name', 'id');
        $rollNoToIdMap = array_column($studentNames, 'id', 'admission_no');

        $successData = [];
        $errorData = [];
        $currentTime = date('Y-m-d H:i:s');

        foreach ($students as $student) {
            $rollNo = $student['roll_no'] ?? '';
            $studentName = $student['student_name'] ?? '';
            $marks = $student['marks'] ?? '';

            if (empty($rollNo) || $marks === '') {
                $errorData[] = ['roll_no' => $rollNo, 'error' => 'Missing roll_no or marks'];
                continue;
            }

            // Map roll_no to student_id
            $studentId = $rollNoToIdMap[$rollNo] ?? null;
            if (empty($studentId)) {
                $errorData[] = ['roll_no' => $rollNo, 'error' => 'Student not found for roll_no'];
                continue;
            }

            // Verify student_name matches
            if ($studentName !== ($studentNameMap[$studentId] ?? '')) {
                $errorData[] = ['roll_no' => $rollNo, 'error' => 'Student name mismatch'];
                continue;
            }

            try {
                $rowsAffected = \Yii::$app->db2->createCommand()
                    ->update($schoolCode . 'student_exam_marks', [
                        'academic_year' => $academicYearStr,
                        'class' => $class,
                        'section' => $section,
                        'exam_term' => $examTerm,
                        'subject_name' => $subjectName,
                        'marks' => $marks,
                        'updated_by' => $userId,
                        'updated_on' => $currentTime
                    ], [
                        'student_id' => $studentId,
                        'class' => $class,
                        'section' => $section,
                        'exam_term' => $examTerm,
                        'subject_name' => $subjectName,
                        'roll_no' => $rollNo
                    ])->execute();

                if ($rowsAffected > 0) {
                    $successData[] = [
                        'roll_no' => $rollNo,
                        'student_name' => $studentName,
                        'marks' => $marks
                    ];
                } else {
                    $errorData[] = ['roll_no' => $rollNo, 'error' => 'Record not found for update'];
                }
            } catch (\Exception $e) {
                \Yii::error("Update failed: " . $e->getMessage(), __METHOD__);
                $errorData[] = ['roll_no' => $rollNo, 'error' => 'Internal server error: ' . $e->getMessage()];
            }
        }

        if (!empty($successData)) {
            return $this->asJson(ApiHelper::ResponseData("Success", 200, "Student marks updated", $token, [
                'updated' => $successData,
                'errors' => $errorData
            ]));
        } else {
            return $this->asJson(ApiHelper::ResponseData("Failed", 500, "No marks updated", $token, [
                'errors' => $errorData
            ]));
        }
    }
    // Staff Check-in and Check-out
    public function actionCheckInCheckOut()
    {
        $postData = ApiHelper::GetPostData();

        // Token Validation
        $token = ApiHelper::CheckTokenExistsOrNot($postData);
        if (empty($token)) {
            return $this->asJson(ApiHelper::ResponseData("Failed", 401, "Token missing"));
        }

        // token
        $decodedToken = ApiHelper::DecodeToken($postData['token']);
        $userId = $decodedToken['user_id'] ?? null;

        // Extract data
        $schoolCode    = trim($postData['schoolCode'] ?? '');
        $academicYear  = trim($postData['academic_year'] ?? '');
        $employeeId    = trim($postData['employee_id'] ?? '');
        $date          = !empty($postData['date']) ? date('Y-m-d', strtotime($postData['date'])) : '';
        $checkInTime   = $postData['check_in_time'] ?? null;
        $checkOutTime  = $postData['check_out_time'] ?? null;
        $status        = $postData['status'] ?? null;

        // Debug log for field presence
        \Yii::info("Check-in POST input: " . json_encode($postData), __METHOD__);

        // Validate required fields
        $missingFields = [];
        if (empty($schoolCode))    $missingFields[] = 'schoolCode';
        if (empty($academicYear))  $missingFields[] = 'academic_year';
        if (empty($employeeId))    $missingFields[] = 'employee_id';
        if (empty($date))          $missingFields[] = 'date';

        if (!empty($missingFields)) {
            return $this->asJson(ApiHelper::ResponseData(
                "Failed",
                400,
                "Required fields missing: " . implode(', ', $missingFields),
                $token
            ));
        }

        //  table name
        $tableName = $schoolCode . 'employee_attendance_log';

        // Check table exists
        if (!\Yii::$app->db2->schema->getTableSchema($tableName)) {
            \Yii::error("Table does not exist: $tableName", __METHOD__);
            return $this->asJson(ApiHelper::ResponseData("Failed", 400, "Table $tableName does not exist", $token));
        }

        $transaction = \Yii::$app->db2->beginTransaction();
        try {
            // Check if record exists
            $existing = (new \yii\db\Query())
                ->from($tableName)
                ->where(['employee_id' => $employeeId, 'date' => $date])
                ->one(\Yii::$app->db2);

            if ($existing) {
                // Update logic
                $updateData = [
                    'updated_by' => $userId,
                    'updated_on' => date('Y-m-d H:i:s'),
                ];
                if (!empty($checkInTime))  $updateData['check_in_time']  = $checkInTime;
                if (!empty($checkOutTime)) $updateData['check_out_time'] = $checkOutTime;
                if (!empty($status))       $updateData['status']         = $status;

                $rowsAffected = \Yii::$app->db2->createCommand()
                    ->update($tableName, $updateData, ['id' => $existing['id']])
                    ->execute();

                if ($rowsAffected > 0) {
                    $transaction->commit();
                    return $this->asJson(ApiHelper::ResponseData("Success", 200, "Check-in/out updated successfully", $token, $postData));
                } else {
                    $transaction->rollBack();
                    return $this->asJson(ApiHelper::ResponseData("Info", 200, "No changes made. Same data already exists.", $token, $postData));
                }
            } else {
                // Insert logic
                $insertData = [
                    'academic_year'  => $academicYear,
                    'employee_id'    => $employeeId,
                    'date'           => $date,
                    'check_in_time'  => $checkInTime,
                    'check_out_time' => $checkOutTime,
                    'status'         => $status,
                    'created_by'     => $userId,
                    'created_on'     => date('Y-m-d H:i:s'),
                    'updated_by'     => $userId,
                    'updated_on'     => date('Y-m-d H:i:s'),
                ];

                $rowsAffected = \Yii::$app->db2->createCommand()
                    ->insert($tableName, $insertData)
                    ->execute();

                if ($rowsAffected > 0) {
                    $transaction->commit();
                    return $this->asJson(ApiHelper::ResponseData("Success", 200, "Check-in/out saved successfully", $token, $postData));
                } else {
                    $transaction->rollBack();
                    return $this->asJson(ApiHelper::ResponseData("Failed", 500, "Insert operation failed", $token));
                }
            }
        } catch (\Exception $e) {
            $transaction->rollBack();
            \Yii::error("Error in actionCheckInCheckOut: " . $e->getMessage(), __METHOD__);
            return $this->asJson(ApiHelper::ResponseData("Failed", 500, "Error: " . $e->getMessage(), $token));
        }
    }


    // Get Staff Check-in and check-out
    public function actionGetCheckInCheckOutData()
    {
        $postData = ApiHelper::GetPostData();

        //  Token validation
        $token = ApiHelper::CheckTokenExistsOrNot($postData);
        if (empty($token)) {
            return $this->asJson(ApiHelper::ResponseData("Failed", 401, "Token is missing"));
        }

        //  Decode token (optional use if needed)
        $decodedToken = ApiHelper::DecodeToken($postData['token']);
        $userId = $decodedToken['user_id'] ?? null;

        //  Get input values
        $schoolCode = $postData['schoolCode'] ?? '';
        $academicYear = $postData['academic_year'] ?? '';
        $employeeId = $postData['employee_id'] ?? '';
        $date = isset($postData['date']) ? date('Y-m-d', strtotime($postData['date'])) : '';

        // Step 4: Validate input
        if (empty($schoolCode) || empty($academicYear) || empty($employeeId) || empty($date)) {
            return $this->asJson(ApiHelper::ResponseData("Failed", 400, "Missing required fields"));
        }

        //  Build table name
        $tableName = $schoolCode . 'employee_attendance_log';

        try {
            //  Fetch record from DB
            $record = (new \yii\db\Query())
                ->select(['check_in_time', 'check_out_time', 'status'])
                ->from($tableName)
                ->where([
                    'employee_id' => $employeeId,
                    'date' => $date,
                    'academic_year' => $academicYear
                ])
                ->one(\Yii::$app->db2);

            // Build response
            if ($record) {
                $responseData = [
                    'check_in_out_time' => [
                        [
                            'check_in_time' => $record['check_in_time'] ?? '',
                            'check_out_time' => $record['check_out_time'] ?? '',
                            'status' => $record['status'] ?? ''
                        ]
                    ]
                ];

                return $this->asJson(ApiHelper::ResponseData("Success", 200, "Check-in/out fetched successfully", $token, $responseData));
            } else {
                //    return $this->asJson(ApiHelper::ResponseData("Failed", 404, "No check-in/out data found"));
                return $this->asJson(['status' => 'Failed', 'code' => 404, 'message' => 'No check-in/out data found']);
            }
        } catch (\Exception $e) {
            return $this->asJson(ApiHelper::ResponseData("Failed", 500, "Internal Server Error: " . $e->getMessage(), $token));
        }
    }

    // Task Schedule 
    public function actionGetTaskSchedule()
    {
        $postData = ApiHelper::GetPostData();
        $token = ApiHelper::CheckTokenExistsOrNot($postData);

        if (empty($token)) {
            return $this->asJson(ApiHelper::ResponseData("Failed", 401, [], "Invalid or missing token"));
        }

        // Extract input parameters
        $schoolCode = $postData['schoolCode'] ?? '';
        $academicYear = $postData['academic_year'] ?? '';
        $day = $postData['day'] ?? '';
        $gradeId = $postData['grade_id'] ?? '';
        $sectionId = $postData['section_id'] ?? '';

        // Validate input parameters
        if (empty($schoolCode) || empty($academicYear) || empty($day) || empty($gradeId) || empty($sectionId)) {
            return $this->asJson(ApiHelper::ResponseData("Failed", 400, "Missing required parameters"));
        }

        // Validate schoolCode format
        if (!preg_match('/^[a-zA-Z0-9_]+$/', $schoolCode)) {
            return $this->asJson(ApiHelper::ResponseData("Failed", 400, "Invalid school code format"));
        }

        // Validate day
        $day = strtolower($day);
        $validDays = ['sunday', 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday'];
        if (!in_array($day, $validDays)) {
            return $this->asJson(ApiHelper::ResponseData("Failed", 400, "Invalid day"));
        }

        // Validate grade_id and section_id as integers
        if (!is_numeric($gradeId) || !is_numeric($sectionId)) {
            return $this->asJson(ApiHelper::ResponseData("Failed", 400, "Invalid grade_id or section_id"));
        }

        try {
            // SQL query to fetch schedule
            $sql = "
            SELECT 
                ct.start_time,
                ct.end_time,
                subj.subject_name,
                g.grade_name,
                tt.`$day` AS subject_id
            FROM {$schoolCode}time_table tt
            LEFT JOIN {$schoolCode}class_timing ct 
                ON tt.session_time = CONCAT(SUBSTRING(ct.start_time, 1, 5), ' - ', SUBSTRING(ct.end_time, 1, 5))
            LEFT JOIN {$schoolCode}subject subj 
                ON subj.id = tt.`$day`
            LEFT JOIN {$schoolCode}grade_names g 
                ON g.id = tt.grade_id
            WHERE tt.academic_year = :academic_year
                AND tt.grade_id = :grade_id
                AND tt.section_id = :section_id
            ORDER BY ct.start_time ASC
        ";

            $result = \Yii::$app->db2->createCommand($sql)
                ->bindValues([
                    ':academic_year' => $academicYear,
                    ':grade_id' => $gradeId,
                    ':section_id' => $sectionId
                ])
                ->queryAll();

            // Format results
            $formattedResult = [];
            foreach ($result as $row) {
                if (empty($row['subject_id'])) {
                    continue;
                }
                $formattedResult[] = [
                    'start_time' => $row['start_time'],
                    'end_time' => $row['end_time'],
                    'subject_name' => $row['subject_name'],
                    'grade_name' => $row['grade_name'],
                    'subject_id' => (int)$row['subject_id']
                ];
            }

            // Return response
            return $this->asJson(ApiHelper::ResponseData(
                "Success",
                200,
                "Schedule fetched successfully",
                $token,
                $formattedResult
            ));
        } catch (\Exception $e) {
            return $this->asJson(ApiHelper::ResponseData("Failed", 500, "Internal server error: " . $e->getMessage()));
        }
    }

    // Student Check-in and check-out
    public function actionStudentCheckIn()
    {
        $postData = ApiHelper::GetPostData();

        // Token Validation
        $userId = ApiHelper::CheckTokenExistsOrNot($postData);
        if (empty($userId)) {
            return $this->asJson(ApiHelper::ResponseData("Failed", 401, "Token missing or invalid"));
        }

        // Required fields check excluding student_id for now
        $required = ['schoolCode', 'academicyear', 'class', 'section', 'date', 'status', 'check_in_time'];
        foreach ($required as $field) {
            if (!isset($postData[$field]) || trim($postData[$field]) === '') {
                return $this->asJson(ApiHelper::ResponseData("Failed", 400, "$field is required"));
            }
        }

        // Validate 
        $checkInTime = trim($postData['check_in_time']);

        // student_ids array check
        if (empty($postData['student_ids']) || !is_array($postData['student_ids'])) {
            return $this->asJson(ApiHelper::ResponseData("Failed", 400, "student_ids array is required"));
        }

        // Validate status
        $status = (int)$postData['status'];
        if ($status !== 0) {
            return $this->asJson(ApiHelper::ResponseData("Failed", 400, "Invalid status. Only check-in (status = 0) allowed in this API"));
        }

        $tableName = $postData['schoolCode'] . 'student_attendance_log';
        $successList = [];
        $alreadyCheckedIn = [];
        $errors = [];

        foreach ($postData['student_ids'] as $studentId) {
            // Check for duplicate check-in
            $existing = Yii::$app->db2->createCommand("SELECT * FROM {$tableName} WHERE student_id = :student_id AND date = :date")
                ->bindValues([
                    ':student_id' => $studentId,
                    ':date' => $postData['date']
                ])
                ->queryOne();

            if ($existing) {
                $alreadyCheckedIn[] = $studentId;
                continue;
            }

            $data = [
                'academic_year' => $postData['academicyear'],
                'student_id'    => $studentId,
                'class'         => $postData['class'],
                'section'       => $postData['section'],
                'date'          => $postData['date'],
                'status'        => 0,
                'check_in_time' => $checkInTime,
                'created_by'    => $userId,
                'created_on'    => date('Y-m-d H:i:s'),
            ];

            try {
                Yii::$app->db2->createCommand()
                    ->insert($tableName, $data)
                    ->execute();
                $successList[] = $studentId;
            } catch (\Exception $e) {
                $errors[] = [
                    'student_id' => $studentId,
                    'error' => $e->getMessage()
                ];
            }
        }

        return $this->asJson(ApiHelper::ResponseData("Success", 200, "Check-in completed", $postData['token'], [
            'checked_in_students' => $successList,
            // 'already_checked_in' => $alreadyCheckedIn,
            // 'errors' => $errors
        ]));
    }

    // Student CheckOut
    public function actionStudentCheckOut()
    {
        $postData = ApiHelper::GetPostData();

        // Token Validation
        $userId = ApiHelper::CheckTokenExistsOrNot($postData);
        if (empty($userId)) {
            return $this->asJson(ApiHelper::ResponseData("Failed", 401, "Token missing or invalid"));
        }

        // Required fields check
        $required = ['schoolCode', 'academicyear', 'class', 'section', 'date', 'status', 'check_out_time'];
        foreach ($required as $field) {
            if (!isset($postData[$field]) || trim($postData[$field]) === '') {
                return $this->asJson(ApiHelper::ResponseData("Failed", 400, "$field is required"));
            }
        }

        // Validate student_ids
        if (empty($postData['student_ids']) || !is_array($postData['student_ids'])) {
            return $this->asJson(ApiHelper::ResponseData("Failed", 400, "student_ids array is required"));
        }

        // Validate status
        $status = (int)$postData['status'];
        if ($status !== 1) {
            return $this->asJson(ApiHelper::ResponseData("Failed", 400, "Invalid status. Only check-out (status = 1) allowed in this API"));
        }

        // Table name
        $tableName = $postData['schoolCode'] . 'student_attendance_log';

        // Get string checkout time
        $checkOutTime = trim($postData['check_out_time']);

        // Results tracking
        $checkedOut = [];
        $notFound = [];
        $errors = [];

        foreach ($postData['student_ids'] as $studentId) {
            // Check if check-in record exists
            $existing = Yii::$app->db2->createCommand("SELECT * FROM {$tableName} WHERE student_id = :student_id AND date = :date")
                ->bindValues([
                    ':student_id' => $studentId,
                    ':date' => $postData['date']
                ])
                ->queryOne();

            if (!$existing) {
                $notFound[] = $studentId;
                continue;
            }

            // Prepare update data
            $data = [
                'check_out_time' => $checkOutTime,
                'status'         => 1,
                'updated_by'     => $userId,
                'updated_on'     => date('Y-m-d H:i:s'),
            ];

            try {
                Yii::$app->db2->createCommand()
                    ->update($tableName, $data, ['id' => $existing['id']])
                    ->execute();

                $checkedOut[] = $studentId;
            } catch (\Exception $e) {
                $errors[] = [
                    'student_id' => $studentId,
                    'error' => $e->getMessage()
                ];
            }
        }

        return $this->asJson(ApiHelper::ResponseData("Success", 200, "Check-out processed", $postData['token'], [
            'schoolCode'      => $postData['schoolCode'],
            'academicyear'    => $postData['academicyear'],
            'date'            => $postData['date'],
            'check_out_time'  => $checkOutTime,
            'status'          => 1,
            'checked_out'     => $checkedOut,
            // 'not_found'       => $notFound,
            // 'errors'          => $errors
        ]));
    }

    // Get Student Check In/Out
    public function actionGetStudentCheckInOut()
    {
        $postData = ApiHelper::GetPostData();

        // Token Validation
        $userId = ApiHelper::CheckTokenExistsOrNot($postData);
        if (empty($userId)) {
            return $this->asJson(ApiHelper::ResponseData("Failed", 401, "Token missing or invalid"));
        }

        // Required fields
        $schoolCode = $postData['schoolCode'] ?? '';
        $academicYear = $postData['academic_year'] ?? '';
        $class = $postData['class'] ?? '';
        $section = $postData['section'] ?? '';
        $date = isset($postData['date']) ? date('Y-m-d', strtotime($postData['date'])) : '';

        // Validation
        if (empty($schoolCode) || empty($academicYear) || empty($class) || empty($section) || empty($date)) {
            return $this->asJson(ApiHelper::ResponseData("Failed", 400, "Missing required fields"));
        }

        // Table names
        $attendanceTable = $schoolCode . 'student_attendance_log';
        $studentTable = $schoolCode . 'student_master';

        try {
            $records = (new \yii\db\Query())
                ->select([
                    'a.student_id',
                    'm.first_name',
                    'a.check_in_time',
                    'a.check_out_time',
                    'a.status'
                ])
                ->from(['a' => $attendanceTable])
                ->leftJoin(['m' => $studentTable], 'm.id = a.student_id')
                ->where([
                    'a.academic_year' => $academicYear,
                    'a.date' => $date,
                    'a.class' => $class,
                    'a.section' => $section,
                ])
                ->all(Yii::$app->db2);

            if (!empty($records)) {
                return $this->asJson(ApiHelper::ResponseData(
                    "Success",
                    200,
                    "Student check-in/out data fetched successfully",
                    $postData['token'],
                    ['students' => $records]
                ));
            } else {
                return $this->asJson(ApiHelper::ResponseData("Failed", 404, "No data found for given inputs"));
            }
        } catch (\Exception $e) {
            return $this->asJson(ApiHelper::ResponseData("Failed", 500, "Internal Server Error: " . $e->getMessage()));
        }
    }

    
}
