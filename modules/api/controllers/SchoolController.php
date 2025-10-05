<?php

namespace app\modules\api\controllers;

use Yii;
use app\components\ApiHelper;

class SchoolController extends \yii\rest\Controller
{
    public function actionLogin()
    {
        $postData = ApiHelper::GetPostData();

        $checkCredentials = ApiHelper::CheckLoginCredentials($postData);

        if (!empty($checkCredentials) && is_array($checkCredentials)) {
            $userLogin = $checkCredentials;
            $userId = (int)($userLogin['id']);
            $token = ApiHelper::generateToken($userId);
            $schoolCode = $userLogin['company_code'] . '_';
            $currentAcademicYearId = (new \yii\db\Query())
                ->select(['id'])
                ->from($schoolCode . 'academic_year')
                ->orderBy(['id' => SORT_DESC])
                ->one(\Yii::$app->db2)['id'] ?? 1;
            $data['userId'] = $userId;
            $data['email'] = $userLogin['email'];
            $data['username'] = ucfirst($userLogin['username']);
            $data['mobile'] = (int)($userLogin['phone_number']);
            $data['role'] = ApiHelper::getCurrentRoleName($userId);
            $data['schoolCode'] = $schoolCode;
            $data['academicYearId'] = $currentAcademicYearId;
            $result = ApiHelper::ResponseData("Success", 200, "Login Successfully", $token, $data);
        } else {
            $result = ApiHelper::ResponseData("Failed", 401, $checkCredentials);
        }

        return $this->asJson($result);
    }


    public function actionAppLogin()
    {
        $postData = ApiHelper::GetPostData();

        $checkCredentials = ApiHelper::CheckLoginCredentialsTeacher($postData);

        if (!empty($checkCredentials) && is_array($checkCredentials)) {
            $userLogin = $checkCredentials;
            // pr($userLogin);
            $employeeId = (int)($userLogin['employee_id']);
            // pr($userId);
            $token = ApiHelper::generateToken($employeeId);
            // $email = $postData['email'];

            $schoolCode = $postData['schoolCode'];

            $currentAcademicYearId = (new \yii\db\Query())
                ->select(['id'])
                ->from($schoolCode . 'academic_year')
                ->orderBy(['id' => SORT_DESC])
                ->one(\Yii::$app->db2)['id'] ?? 1;

            // pr($currentAcademicYearId);
            $data['employeeId'] = $employeeId;
            $data['userId'] = $userLogin['user_id'];
            $data['schoolCode'] = $schoolCode;
            $data['academicYearId'] = $currentAcademicYearId;
            $data['username'] = $userLogin['employee_name'];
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
        $studentInfo = (new \yii\db\Query())
            ->select('sc.*, sm.*')
            ->from($schoolCode . 'student_courses sc')
            ->innerJoin($schoolCode . 'student_master sm', 'sc.student_id = sm.id')
            ->where([
                'sc.class' => $className,
                'sc.section' => $section,
                'sc.academic_year' => $currentAcademicYearId,
                'sm.status' => 1,
                'sc.course_status' => 1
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

    // Retrieves section details for the specified class and schoo   
    public function actionGetSectionInfo()
    {
        $postData = ApiHelper::GetPostData();
        // Token Validation
        $token = ApiHelper::CheckTokenExistsOrNot($postData);
        if (empty($token)) {
            return $this->asJson(ApiHelper::ResponseData("Failed", 401, "Token missing or invalid"));
        }

        // Input values
        $className = $postData['class'] ?? '';
        $currentAcademicYearId = $postData['academicYearId'] ?? '';
        $schoolCode = $postData['schoolCode'] ?? '';

        // Required field validation
        if (empty($className) || empty($currentAcademicYearId) || empty($schoolCode)) {
            return $this->asJson(ApiHelper::ResponseData("Failed", 400, "Missing required fields"));
        }

        // Table names
        $studentCoursesTable = $schoolCode . 'student_courses';
        $sectionTable = $schoolCode . 'section';

        try {
            // Join section with section_name
            $getSectionList = (new \yii\db\Query())
                ->select([
                    's.id AS id',
                    's.section_name AS label'
                ])
                ->from(["sc" => $studentCoursesTable])
                ->innerJoin(["s" => $sectionTable], 's.id = sc.section')
                ->where([
                    'sc.class' => $className,
                    'sc.academic_year' => $currentAcademicYearId
                ])
                ->groupBy(['s.id', 's.section_name'])
                ->orderBy(['s.section_name' => SORT_ASC])
                ->all(\Yii::$app->db2);
            if (empty($getSectionList)) {
                return $this->asJson(ApiHelper::ResponseData("Failed", 404, "No sections found for this class"));
            }


            return $this->asJson(ApiHelper::ResponseData("Success", 200, "Sections fetched successfully", null, [
                'getSectionList' => $getSectionList,
            ]));
        } catch (\yii\db\Exception $e) {
            return $this->asJson(ApiHelper::ResponseData("Failed", 500, "DB Error: " . $e->getMessage()));
        }
    }

    // Get Subject List 
    public function actionGetSubjectList()
    {
        $postData = ApiHelper::GetPostData();
        // $token = ApiHelper::CheckTokenExistsOrNot($postData);

        // if (empty($token)) {
        //     return $this->asJson(ApiHelper::ResponseData("Failed", 401, "Invalid token"));
        // }

        $schoolCode = $postData['schoolCode'] ?? '_';
        $class = $postData['class'] ?? '';
        $section = $postData['section'] ?? '';
        if (!$schoolCode || !$class || !$section) {
            return $this->asJson(ApiHelper::ResponseData("Failed", 400, "Missing required fields"));
        }

        $subjectMasterTable = $schoolCode . 'subject_allocation_master';
        $subjectAllocTable = $schoolCode . 'subject_allocations';
        $subjectTable = $schoolCode . 'subject';

        try {

            //  Fetch subject allocation master ID
            $subjectMaster = (new \yii\db\Query())
                ->select(['id'])
                ->from($subjectMasterTable)
                ->where([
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
                    // 'sa.academic_year' => $academicYear,
                ])
                ->all(Yii::$app->db2);

            if ($subjects) {
                return [
                    "status" =>   "Success",
                    "code" => 200,
                    "message" => "Subjects fetched successfully",
                    // $postData['token'],
                    'subjects' => $subjects
                ];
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

        // $userId = ApiHelper::decodeToken($token);
        $schoolCode = $postData['schoolCode'] ?? '';
        $academicYear = $postData['academic_year'] ?? '';

        // Validation
        if (empty($schoolCode) || empty($academicYear)) {
            return $this->asJson(ApiHelper::ResponseData("Failed", 400, "Missing schoolCode or academic_year"));
        }

        $studentCoursesTable = $schoolCode . 'student_courses';
        $gradeNamesTable = $schoolCode . 'grade_names';

        $getClassList = (new \yii\db\Query())
            ->select(['gn.id AS id', 'gn.grade_name AS label'])
            ->from(["sc" => $studentCoursesTable])
            ->innerJoin(["gn" => $gradeNamesTable], 'gn.id = sc.class')
            ->where(['sc.academic_year' => $academicYear])
            ->groupBy(['gn.id', 'gn.grade_name'])
            ->orderBy(['gn.id' => SORT_ASC])
            ->all(\Yii::$app->db2);

        if (empty($getClassList)) {
            return $this->asJson(ApiHelper::ResponseData("Failed", 404, "No classes found for the given academic year"));
        }

        return $this->asJson(ApiHelper::ResponseData("Success", 200, "Classes fetched successfully", null, [
            'getClassList' => $getClassList,
        ]));
    }


    // _student_master 
    //lasta pakkanum ................................................................
    public function actionGetStudentsInfo()
    {

        $postData = ApiHelper::GetPostData();
        $token = ApiHelper::CheckTokenExistsOrNot($postData);

        if (empty($token)) {
            return $this->asJson(ApiHelper::ResponseData("Failed", 401, $token));
        }

        // $userId    = ApiHelper::decodeToken($token);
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
    //lasta pakkanum ................................................................
    // -----------------------------------------------------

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
            $created_by = $item['created_by'] ?? '';
            $attendanceDate = $item['attendance_date'] ?? $currentDate;

            if (empty($studentId) || empty($class) || empty($section) || $attendanceStatus === '') {
                $errorData[] = ['student_id' => $studentId, 'error' => 'Missing fields'];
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
                    'created_by' => $created_by,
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
        $attendanceDate = $postData['attendance_date'] ?? '';
        $class = $postData['class'] ?? '';
        $section = $postData['section'] ?? '';


        // Input validation
        if (empty($schoolCode) || empty($attendanceDate) || empty($class) || empty($section) || empty($currentAcademicYearId)) {
            return $this->asJson(ApiHelper::ResponseData("Failed", 400, "missing required feild"));
        }

        // Validate date is real
        try {
            $date = new \DateTime($attendanceDate);
        } catch (\Exception $e) {
            return $this->asJson(ApiHelper::ResponseData("Failed", 400, "Invalid date for attendance data"));
        }

        // Query 
        $attendanceRecords = (new \yii\db\Query())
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
            ])->all(\Yii::$app->db2);



        // If no records found
        if (empty($attendanceRecords)) {

            return $this->asJson(['status' => 'Failed', 'code' => 404, 'message' => 'No attendance records found for the specified date.']);
        }

        //  attendance records to response format
        $studentList = array_map(function ($arraydata) {
            return [
                'studentId' => $arraydata['student_id'],
                'firstName' => ucfirst($arraydata['first_name']),
                'admissionNo' => strtoupper($arraydata['admission_no']),
                'class' => $arraydata['class'],
                'section' => $arraydata['section'],
                'attendanceStatus' => $arraydata['attendance_status'], //  0=Absent, 1=Present
                'attendance_date' => $arraydata['attendance_date']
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

        $schoolCode = $postData['schoolCode'] ?? '';
        $userId = $postData['created_by'] ?? '';
        $homeworks = $postData['homeworks'] ?? [];

        if (empty($schoolCode) || empty($homeworks)) {
            return $this->asJson(ApiHelper::ResponseData("Failed", 400, "Missing required fields"));
        }
        $currentTime = date('Y-m-d H:i:s');
        $successData = [];
        try {
            foreach ($homeworks as $homework) {
                $academicYear = $homework['academic_year'] ?? '';
                $homeworkDate = $homework['homework_date'] ?? '';
                $class = $homework['class'] ?? '';
                $section = $homework['section'] ?? '';
                $subject = $homework['subject'] ?? '';
                $message = $homework['message'] ?? '';

                // Validate input fields
                if (empty($academicYear) || empty($homeworkDate) || empty($class) || empty($section)  || empty($message)) {
                    // || empty($subject)
                    return [
                        'status' => 'feild',
                        'code' => 404,
                        'error' => 'Missing required fields for homework entry'
                    ];
                }

                \Yii::$app->db2->createCommand()->insert($schoolCode . 'student_homework', [
                    'academic_year' => $academicYear,
                    'homework_date' => date('Y-m-d', strtotime($homeworkDate)),
                    'class' => $class,
                    'section' => $section,
                    'subject' => $subject,
                    'message' => $message,
                    'created_by' => $userId,
                    'created_on' => $currentTime,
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
                return $this->asJson(ApiHelper::ResponseData("Success", 200, "Student Homework saved successfully", $token, [
                    'Student Homework Data' => $successData,
                ]));
            } else {
                return $this->asJson(ApiHelper::ResponseData("Failed", 400, "No valid homework data saved", $token));
            }
        } catch (\Exception $e) {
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
        $schoolCode = $postData['schoolCode'] ?? '';
        $academicYear = $postData['academic_year'] ?? '';
        $homeworkDate = $postData['homework_date'] ?? '';
        $class = $postData['class'] ?? '';
        $section = $postData['section'] ?? '';
        $subject = $postData['subject'] ?? '';

        if (empty($schoolCode) || empty($academicYear) || empty($homeworkDate) || empty($class) || empty($section)) {
            // || empty($subject)
            return $this->asJson(ApiHelper::ResponseData("Failed", 400, "Missing required fields"));
        }

        try {
            $data = (new \yii\db\Query())
                ->select(['message'])
                ->from($schoolCode . 'student_homework')
                ->where([
                    'academic_year' => $academicYear,
                    'class' => $class,
                    'section' => $section,
                    // 'subject' => $subject,
                    'homework_date' => date('Y-m-d', strtotime($homeworkDate))
                ])->all(\Yii::$app->db2);



            if (!empty($data)) {
                $results = [];
                foreach ($data as $item) {
                    $results[] = [
                        // 'subject' => $item['subject'],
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


        // Validate required fields

        if (empty($schoolCode) || empty($academicYear) || empty($employeeId) || empty($date)) {
            return $this->asJson(ApiHelper::ResponseData(
                "Failed",
                400,
                "Required fields missing",

            ));
        }

        //  table name
        $tableName = $schoolCode . 'employee_attendance_log';
        try {
            // Check if record exists
            $existing = (new \yii\db\Query())
                ->from($tableName)
                ->where(['employee_id' => $employeeId, 'date' => $date])
                ->one(\Yii::$app->db2);

            if ($existing) {
                // Update logic
                $updateData = [
                    // 'updated_by' => $userId,
                    'updated_on' => date('Y-m-d H:i:s'),
                ];
                if (!empty($checkInTime))  $updateData['check_in_time']  = $checkInTime;
                if (!empty($checkOutTime)) $updateData['check_out_time'] = $checkOutTime;
                if (!empty($status))       $updateData['status']         = $status;

                $rowsAffected = \Yii::$app->db2->createCommand()
                    ->update($tableName, $updateData, ['id' => $existing['id']])
                    ->execute();

                if ($rowsAffected > 0) {
                    return $this->asJson(ApiHelper::ResponseData("Success", 200, "Check-in/out updated successfully", $token, $postData));
                } else {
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

                    return $this->asJson(ApiHelper::ResponseData("Success", 200, "Check-in/out saved successfully", $token, $postData));
                } else {
                    return $this->asJson(ApiHelper::ResponseData("Failed", 500, "Insert operation failed", $token));
                }
            }
        } catch (\Exception $e) {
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


        //  Get input values
        $schoolCode = $postData['schoolCode'] ?? '';
        $academicYear = $postData['academic_year'] ?? '';
        $employeeId = $postData['employee_id'] ?? '';
        $date = isset($postData['date']) ? date('Y-m-d', strtotime($postData['date'])) : '';

        // Validate input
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
                return $this->asJson(['status' => 'Failed', 'code' => 404, 'message' => 'No check-in/out data found']);
            }
        } catch (\Exception $e) {
            return $this->asJson(ApiHelper::ResponseData("Failed", 500, "Internal Server Error: " . $e->getMessage(), $token));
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
        $errors = [];

        foreach ($postData['student_ids'] as $studentId) {
            $existing = (new \yii\db\Query())->select('*')->from($tableName)->where([
                'student_id' => $studentId,
                'date' => $postData['date']
            ])->one(\Yii::$app->db2);


            if ($existing) {
                return $this->asJson(ApiHelper::ResponseData("Failed", 404, "Student already marked"));
            } else {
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
        }

        return $this->asJson(ApiHelper::ResponseData("Success", 200, "Check-in completed", $postData['token'], [
            'checked_in_students' => $successList,

        ]));
    }

    // Student CheckOut
    public function actionStudentCheckOut()
    {
        $postData = ApiHelper::GetPostData();

        // Token Validation
        $validtoken = ApiHelper::CheckTokenExistsOrNot($postData);
        if (empty($validtoken)) {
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



        foreach ($postData['student_ids'] as $studentId) {
            $existing = (new \yii\db\Query())->select(['*'])->from($tableName)->where([
                'student_id' => $studentId,
                'date' => $postData['date']
            ])->one(\Yii::$app->db2);

            if (($existing['check_out_time'] ?? null) !== null) {
                return $this->asJson(ApiHelper::ResponseData('Failed', 404, 'Student Already out'));
            }

            if ($existing) {


                // Prepare update data
                $data = [
                    'check_out_time' => $checkOutTime,
                    'status'         => 1,
                    'updated_by'     => $validtoken,
                    'updated_on'     => date('Y-m-d H:i:s'),
                ];

                try {
                    Yii::$app->db2->createCommand()
                        ->update($tableName, $data, ['id' => $existing['id']])
                        ->execute();

                    $checkedOut[] = $studentId;
                } catch (\Exception $e) {
                    return  [
                        'student_id' => $studentId,
                        'error' => $e->getMessage()
                    ];
                }
            } else {
                return $this->asJson(ApiHelper::ResponseData('Failed', 404, 'Student not fount'));
            }
        }
        return $this->asJson(ApiHelper::ResponseData("Success", 200, "Check-out processed", $postData['token'], [
            'schoolCode'      => $postData['schoolCode'],
            'academicyear'    => $postData['academicyear'],
            'date'            => $postData['date'],
            'check_out_time'  => $checkOutTime,
            'status'          => 1,
            'checked_out'     => $checkedOut,
        ]));
    }

    // Get Student Check In/Out
    public function actionGetStudentCheckInOut()
    {
        $postData = ApiHelper::GetPostData();

        // Token Validation
        $validtoken = ApiHelper::CheckTokenExistsOrNot($postData);
        if (empty($validtoken)) {
            return $this->asJson(ApiHelper::ResponseData("Failed", 401, "Token missing or invalid"));
        }

        // Required fields
        $schoolCode = $postData['schoolCode'] ?? '';
        $academicYear = $postData['academic_year'] ?? '';
        $class = $postData['class'] ?? '';
        $section = $postData['section'] ?? '';
        $date = isset($postData['date']) ? date('Y-m-d', strtotime($postData['date'])) : '';
        $required = ['schoolCode', 'academic_year', 'class', 'section', 'date'];
        foreach ($required  as $feild) {
            if (!isset($postData[$feild]) || trim($postData[$feild]) === '') {
                return $this->asJson(ApiHelper::ResponseData("Failed", 400, "Missing required fields is " . $feild));
            }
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

    // Send Otp Notification
    public function actionSendOtpNotification()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $postData = ApiHelper::GetPostData();
        $serverToken = trim($postData['server_token'] ?? '');
        $date = trim($postData['date'] ?? '');
        $check_in_time = trim($postData['check_in_time'] ?? '');
        $check_out_time = trim($postData['check_out_time'] ?? '');
        $student_ids = $postData['student_id'] ?? [];
        $school_code = trim($postData['school_code'] ?? '');


        if (empty($serverToken) || empty($student_ids) || empty($date) || empty($school_code)) {
            return [
                'status' => 'Failed',
                'code' => 400,
                'message' => 'Missing required parameters'
            ];
        }

        if (empty($check_in_time) && empty($check_out_time)) {
            return [
                'status' => 'Failed',
                'code' => 400,
                'message' => 'Either check-in or check-out time required'
            ];
        }

        $successList = [];
        $failList = [];
        $companytableName = $school_code . "company_info";
        $getcompanyName = (new \yii\db\Query())->select(['company_name'])->from($companytableName)->one(Yii::$app->db2);
        $companyName = $getcompanyName['company_name'] ?? '';

        foreach ($student_ids as $studentId) {
            $tableName = "{$school_code}device_logs";

            $deviceLog = Yii::$app->db2->createCommand("
            SELECT device_token 
            FROM `$tableName`
            WHERE student_id = :student_id AND device_token IS NOT NULL
            ORDER BY updated_on DESC
         ")->bindValue(':student_id', $studentId)->queryColumn();

            $fcmToken1 = $deviceLog ?? [];

            if (empty($fcmToken1)) {
                $failList[] = [
                    'student_id' => $studentId,
                    'message' => 'No FCM tokens found'
                ];
                continue;
            }

            $getstudentName = (new \Yii\db\Query())->select(['first_name', 'last_name'])->from($school_code . 'student_master')->where([
                'id' => $studentId
            ])->one(\Yii::$app->db2);
            if (empty($getstudentName)) {
                return [
                    'status' => 'Failed',
                    'code' => 400,
                    'message' => 'student Name not found'
                ];
            }
            $studentName = ucfirst($getstudentName['first_name']) . ' ' . ucfirst($getstudentName['last_name']);

            foreach ($fcmToken1 as $fcmToken) {
                $headers = [
                    "Authorization: Bearer $serverToken",
                    "Content-Type: application/json"
                ];
                $url = "https://fcm.googleapis.com/v1/projects/eduproconnect-35bfd/messages:send";

                // Only if check-in time is given
                if (!empty($check_in_time)) {
                    $checkInBody = [
                        "message" => [
                            "token" => $fcmToken,
                            "notification" => [
                                "title" => "$companyName",
                                "body" => "⏰ IN TIME - $studentName reached school at $check_in_time on $date"

                                // "Your kid reached school. Check-In Time: $check_in_time on $date"
                            ],
                            "data" => [
                                "student_id" => (string)$studentId,
                                "date" => $date,
                                "type" => "check_in"
                            ]
                        ]
                    ];

                    $ch1 = curl_init();
                    curl_setopt($ch1, CURLOPT_URL, $url);
                    curl_setopt($ch1, CURLOPT_POST, true);
                    curl_setopt($ch1, CURLOPT_RETURNTRANSFER, true);
                    curl_setopt($ch1, CURLOPT_HTTPHEADER, $headers);
                    curl_setopt($ch1, CURLOPT_POSTFIELDS, json_encode($checkInBody));
                    $response1 = curl_exec($ch1);
                    $httpCode1 = curl_getinfo($ch1, CURLINFO_HTTP_CODE);
                    $error1 = curl_error($ch1);
                    curl_close($ch1);

                    if ($httpCode1 == 200) {
                        $successList[] = [
                            'student_id' => $studentId,
                            'notification' => 'Check-In',
                            'response' => json_decode($response1, true)
                        ];
                    } else {
                        $failList[] = [
                            'student_id' => $studentId,
                            'notification' => 'Check-In',
                            'error' => $error1,
                            'response' => json_decode($response1, true)
                        ];
                    }
                }

                // Only if check-out time is given
                if (!empty($check_out_time)) {
                    $checkOutBody = [
                        "message" => [
                            "token" => $fcmToken,
                            "notification" => [
                                "title" => "$companyName",
                                "body" => "⏰ OUT TIME - $studentName left school at $check_out_time on $date"
                            ],
                            "data" => [
                                "student_id" => (string)$studentId,
                                "date" => $date,
                                "type" => "check_in"
                            ]
                        ]
                    ];

                    $ch2 = curl_init();
                    curl_setopt($ch2, CURLOPT_URL, $url);
                    curl_setopt($ch2, CURLOPT_POST, true);
                    curl_setopt($ch2, CURLOPT_RETURNTRANSFER, true);
                    curl_setopt($ch2, CURLOPT_HTTPHEADER, $headers);
                    curl_setopt($ch2, CURLOPT_POSTFIELDS, json_encode($checkOutBody));
                    $response2 = curl_exec($ch2);
                    $httpCode2 = curl_getinfo($ch2, CURLINFO_HTTP_CODE);
                    $error2 = curl_error($ch2);
                    curl_close($ch2);

                    if ($httpCode2 == 200) {
                        $successList[] = [
                            'student_id' => $studentId,
                            'notification' => 'Check-Out',
                            'response' => json_decode($response2, true)
                        ];
                    } else {
                        $failList[] = [
                            'student_id' => $studentId,
                            'notification' => 'Check-Out',
                            'error' => $error2,
                            'response' => json_decode($response2, true)
                        ];
                    }
                }
            }
        }

        return [
            'status' => 'Completed',
            'code' => 207,
            'success' => $successList,
            'failed' => $failList
        ];
    }

    public function actionHomeworkNotification()
    {
        $postData = ApiHelper::GetPostData();
        $required = ['schoolCode', 'academic_year', 'class', 'section', 'serverToken'];

        foreach ($required as $feild) {
            if (!isset($postData[$feild]) ||  trim($postData[$feild]) === '') {
                return [
                    'status' => 'Failed',
                    'code' => 400,
                    'message' => 'missing  required feild ' . $feild
                ];
            }
        }
        $school_code = $postData['schoolCode'];
        $academic_year = $postData['academic_year'];
        $class_id = $postData['class'];
        $section = $postData['section'];
        $serverToken = trim($postData['serverToken'] ?? '');
        $studentCoursesTable = $school_code . 'student_courses';
        $successList = [];
        $failList = [];

        try {
            $getstudentids = (new \yii\db\Query())->select(['student_id'])->from($studentCoursesTable)->where([
                'academic_year' => $academic_year,
                'class' => $class_id,
                'section' => $section

            ])->andWhere(['course_status' => 1])->column(Yii::$app->db2);
            $companytableName = $school_code . "company_info";
            $getcompanyName = (new \yii\db\Query())->select(['company_name'])->from($companytableName)->one(Yii::$app->db2);
            $companyName = $getcompanyName['company_name'] ?? '';

            foreach ($getstudentids as $studentId) {
                $divicetableName = $school_code . "device_logs";
                $divicelog = (new \yii\db\Query())->select(['device_token'])->from($divicetableName)->where(['student_id' => $studentId])->column(\Yii::$app->db2);
                if (empty($divicelog)) {
                    $failList[] = [
                        'student_id' => $studentId,
                        'message' => 'missing FCM token'
                    ];
                    continue;
                }

                $getstudentName = (new \yii\db\Query())->select(['first_name', 'last_name'])->from($school_code . 'student_master')->where([
                    'id' => $studentId
                ])->one(\Yii::$app->db2);
                if (empty($getstudentName)) {
                    return [
                        'status' => 'Failed',
                        'code' => 400,
                        'message' => 'student Name not found'
                    ];
                }
                $studentName = ucfirst($getstudentName['first_name']) . ' ' . ucfirst($getstudentName['last_name']);

                foreach ($divicelog as $fcmTokendata) {
                    $fcmToken = $fcmTokendata;
                    $headers = [
                        "Authorization: Bearer $serverToken",
                        "Content-Type: application/json"
                    ];
                    $url = "https://fcm.googleapis.com/v1/projects/eduproconnect-35bfd/messages:send";



                    $homeworkBody = [
                        "message" => [
                            "token" => $fcmToken,
                            "notification" => [
                                "title" => "$companyName",
                                "body" => "📝 Dear Parent, Today’s homework has been posted for your child. Please check the Parent Portal app for details"
                            ],
                            "data" => [
                                "student_id" => (string)$studentId,
                                "type" => "Homework"
                            ]
                        ]
                    ];

                    $curlData = curl_init();
                    curl_setopt($curlData, CURLOPT_URL, $url);
                    curl_setopt($curlData, CURLOPT_HTTPHEADER, $headers);
                    curl_setopt($curlData, CURLOPT_POSTFIELDS, json_encode($homeworkBody));
                    curl_setopt($curlData, CURLOPT_POST, true);
                    curl_setopt($curlData, CURLOPT_RETURNTRANSFER, true);
                    $response = curl_exec($curlData);
                    $httpCode = curl_getinfo($curlData, CURLINFO_HTTP_CODE);
                    $error = curl_error($curlData);
                    curl_close($curlData);

                    if ($httpCode == 200) {
                        $successList[] = [
                            'student_id' => $studentId,
                            'notification' => 'homework',
                            'response' => json_decode($response, true)
                        ];
                    } else {
                        $failList[] = [
                            'student_id' => $studentId,
                            'notification' => 'homework',
                            'error' => $error,
                            'response' => json_decode($response, true)
                        ];
                    }
                }

                // $fcmToken = $deviceLog['device_token'] ?? null;
                // print_r(fcmToken);



            }

            return [
                'status' => 'Completed',
                'code' => 207,
                'success' => $successList,
                'failed' => $failList
            ];
        } catch (\Exception $e) {
            return [
                'status' => 'Failed',
                'code' => 500,
                'message' => $e->getMessage()
            ];
        }
    }

    //Get All Student
    public function actionGetallStudent()
    {
        /**
         * Get all students list (either full details by class & section OR only student IDs for all students)
         *
         * POST JSON Parameters:
         *   Required:
         *     - academic_year (string)  => Academic year filter 
         *     - school_code   (string)  => School DB table prefix 
         *   Optional:
         *     - class   (string)  => Student class filter 
         *     - section (string)  => Student section filter 
         *
         *
         * Logic:
         *   - If class & section are given → fetch full student details
         *   - If not → fetch only student_id for all active students in that academic year
         */

        $postdata = ApiHelper::GetPostData();
        // Validate required fields
        $required = ['academic_year', 'school_code'];
        foreach ($required as $feild) {
            if (!isset($postdata[$feild]) || trim($postdata[$feild]) === '') {
                return $this->asJson(ApiHelper::ResponseData("Failed", 401, "required data missing is " . $feild));
            }
        }

        // Assign required variables
        $academicYear = $postdata['academic_year'] ?? '';
        $school_code = $postdata['school_code'] ?? '';
        // CASE 1: Fetch full student details (Class + Section provided)
        if (!empty($postdata['class']) && !empty($postdata['section'])) {

            $class = $postdata['class'] ?? '';
            $section = $postdata['section'] ?? '';
            // Dynamic table names based on school_code
            $tableName = Yii::$app->db->quoteTableName($school_code . 'student_master');
            $tablecourse = Yii::$app->db->quoteTableName($school_code . 'student_courses');
            // Fetch student details (joins student_master with student_courses)

            $getstudentlist = (new \yii\db\Query())->select(['ms.id', 'ms.admission_no', 'ms.gender', 'ms.status', 'ms.first_name', 'ms.academic_year', 'ms.last_name', 'tc.class', 'tc.section'])->from([$tablecourse . 'tc'])->innerJoin([$tableName . 'ms'], 'tc.student_id=ms.id')->where([
                'tc.academic_year' => $academicYear,

                'tc.class' => $class,
                'tc.section' => $section,
                'tc.course_status' => 1


            ])->all(\Yii::$app->db2);

            // If no students found
            if (empty($getstudentlist)) {
                return [
                    'Status' => "Failed",
                    "code" => "401",
                    "message" => "Student Not Fount"
                ];
            }
            // Format output array
            $returnstudetlist = [];

            foreach ($getstudentlist as $newstudenty) {

                $data = [
                    "id" => $newstudenty['id'],
                    "admission_no" => $newstudenty['admission_no'],
                    "gender" => $newstudenty['gender'],
                    "status" => $newstudenty['status'],
                    "first_name" => $newstudenty['first_name'] . ' ' . $newstudenty['last_name'],
                    "academic_year" => $newstudenty['academic_year'],
                    "class" => $newstudenty['class'],
                    "section" => $newstudenty['section'],

                ];
                $returnstudetlist[] = $data;
            }

            return [
                'Status' => "Success",
                "code" => "200",
                "message" => "Student Fetched Successfully",
                "data" => $returnstudetlist
            ];
        }
        // ------------------------------------------------------
        // CASE 2: Fetch only student IDs (Class & Section not provided)
        // ------------------------------------------------------
        else {

            $tableName = Yii::$app->db->quoteTableName($school_code . 'student_courses');
            // Fetch only student IDs for the given academic year
            $getstudentlist = (new \yii\db\Query())->select(['student_id'])->from($tableName)->where([

                'academic_year' => $academicYear,
                'course_status' => 1


            ])->all(\Yii::$app->db2);
            // If no students found
            if (empty($getstudentlist)) {
                return [
                    'Status' => "Failed",
                    "code" => "401",
                    "message" => "Student Not Fount"
                ];
            }
            // Format output array
            $returnstudetlist = [];

            foreach ($getstudentlist as $newstudenty) {

                $data = [
                    "student_id" => $newstudenty['student_id']


                ];
                $returnstudetlist[] = $data;
            }

            return [
                'Status' => "Success",
                "code" => "200",
                "message" => "Student Fetched Successfully",
                "data" => $returnstudetlist
            ];
        }
    }

    public function actionGetEmployeeDetails()
    {
        $postData = ApiHelper::GetPostData();
        // Required fields
        $required = ['id', 'schoolCode'];
        // Validate required fields
        foreach ($required as $feild) {
            if (!isset($postData[$feild]) || trim($postData[$feild]) === '') {
                return $this->asJson(ApiHelper::ResponseData("Failed", "401", "requried data missing " . $feild));
            }
        }
        // Extract input values
        $employeeId = $postData['id'] ?? '';
        $school_code = $postData['schoolCode'] ?? '';
        $tableemployees = Yii::$app->db2->quoteTableName($school_code . 'employees');
        $tabledesignation = Yii::$app->db2->quoteTableName($school_code . 'designation');
        // Fetch employee details from the database
        $getemployyedetails = (new \yii\db\Query())
            ->select(['te.employee_name', 'te.id', 'te.employee_id', 'te.email', 'te.date_of_birth', 'te.gender', 'td.designation'])
            ->from(["$tableemployees te"])
            ->innerJoin("$tabledesignation td", 'te.designation = td.id')
            ->where(['te.id' => $employeeId])
            ->one(\Yii::$app->db2);
        // If no matching employee found, return error response
        if (empty($getemployyedetails)) {
            return [
                "Status" => "Failed",
                "code" => "401",
                "message" => " user data not found"
            ];
        }
        // Prepare the employee details in a clean array format
        $returnemployeelist = [];

        $data = [
            "username" => $getemployyedetails['employee_name'],
            "id" => $getemployyedetails['id'],
            "date_of_birth" => $getemployyedetails['date_of_birth'],
            "gender" => $getemployyedetails['gender'],
            "role" => $getemployyedetails['designation'],
            "employee_id" => $getemployyedetails['employee_id'],
            "email" => $getemployyedetails['email'],


        ];
        $returnemployeelist[] = $data;
        // Return success response with employee details

        return [
            'Status' => "Success",
            "code" => "200",
            "message" => "Employee Fetched Successfully",
            'data' => $returnemployeelist
        ];
    }


    public function actionGetAppUser()
    {

        $postData = ApiHelper::GetPostData();
        // Required input fields
        $required = ['userId', 'schoolCode'];
        // Validate that all required fields are present and not empty
        foreach ($required as $feild) {
            // If a required field is missing or empty, return a failure response
            if (!isset($postData[$feild]) || trim($postData[$feild]) === '') {
                return $this->asJson(ApiHelper::ResponseData("Failed", "404", "requried data missing " . $feild));
            }
        }
        // Assign variables from POST data
        $employeeId = $postData['userId'] ?? null;
        $school_code = $postData['schoolCode'] ?? '';

        // Prepare table name for the app_users table (school-specific)
        $tableappuser = Yii::$app->db->quoteTableName($school_code . 'app_users');
        // Fetch user details from the database using db2 connection
        $getappuser = (new \yii\db\Query())->select(['user_id', 'employee_id', 'reset_password', 'is_attendance_edit', 'is_homework_edit', 'is_announcement_edit', 'is_weekly_report_edit', 'is_admin'])->from($tableappuser)->where(['user_id' => $employeeId])->one(\Yii::$app->db2);
        // If user record is found, return success response
        if ($getappuser !== null) {
            return [
                'Status' => "Success",
                'code' => "200",
                'data' => $getappuser
            ];
        } else {
            return [
                'Status' => "Failed",
                "code" => "401",
                "message" => "user not found"
            ];
        }
    }


    public function actionGetoneStudent()
    {
        // Read POST data (JSON body parsed via ApiHelper)
        $getstudentdata = ApiHelper::GetPostData();
        // Required fields for the request
        $required = ['school_code', 'academic_year', 'student_id'];
        // Validate each required field (check existence & not empty)
        foreach ($required as $feild) {
            if (!isset($getstudentdata[$feild]) || trim($getstudentdata[$feild]) === '') {
                return $this->asJson(ApiHelper::ResponseData("Failed", "404", "requried data missing " . $feild));
            }
        }
        //  Extract request parameters
        $school_code = $getstudentdata['school_code'] ?? null;
        $academicYear = $getstudentdata['academic_year'] ?? null;
        $studentid = isset($getstudentdata['student_id']) ? $getstudentdata['student_id'] : null;
        //  Build table names dynamically using school code 
        $tablemaster = Yii::$app->db2->quoteTableName($school_code . 'student_master');
        $tablecoruse = Yii::$app->db2->quoteTableName($school_code . 'student_courses');
        $tableclass = Yii::$app->db2->quoteTableName($school_code . 'grade_names');
        $tablesection = Yii::$app->db->quoteTableName($school_code . 'section');
        $tableacadamicyear = Yii::$app->db->quoteTableName($school_code . 'academic_year');
        // Fetch student details by joining multiple tables
        $getsinglestudentlist = (new Yii\db\Query())
            ->select([
                'm.first_name',
                'm.last_name',
                'm.admission_no',
                'm.father_contact_no',
                'c.course_status',
                'm.admission_date',
                'm.gender',
                'c.student_id',
                'c.class',
                'c.section',
                'cl.grade_name',
                'ts.section_name',
                'ta.academic_year',
                'm.date_of_birth'
            ])
            ->from([$tablecoruse . 'c'])
            ->innerJoin([$tablemaster . 'm'], 'c.student_id=m.id')->innerJoin([$tableacadamicyear . 'ta'], 'c.academic_year = ta.id')
            ->leftJoin([$tableclass . 'cl'], 'c.class=cl.id')->leftJoin([$tablesection . 'ts'], 'c.section=ts.id')
            ->where([
                'c.academic_year' => $academicYear,
                'c.student_id' => $studentid
            ])
            ->one(\Yii::$app->db2);
        //  If no record found, return error
        if (empty($getsinglestudentlist)) {
            return [
                "Status" => "Failed",
                "code" => "401",
                "message" => " student data not found"
            ];
        }

        //  Format final student data for response
        $data = [
            "first_name" => $getsinglestudentlist['first_name'] . ' ' . $getsinglestudentlist['last_name'],
            "admission_no" => $getsinglestudentlist['admission_no'],
            "father_contact_no" => $getsinglestudentlist['father_contact_no'],
            "status" => $getsinglestudentlist['course_status'],
            "academic_year" => $getsinglestudentlist['academic_year'],
            "admission_date" => $getsinglestudentlist['admission_date'],
            "id" => $getsinglestudentlist['student_id'],
            "gender" => $getsinglestudentlist['gender'],
            "class" => $getsinglestudentlist['class'],
            "class_label" => $getsinglestudentlist['grade_name'],
            "section" => $getsinglestudentlist['section'],
            "section_label" => $getsinglestudentlist['section_name'],
            "date_of_birth" => $getsinglestudentlist['date_of_birth'],
        ];

        //  Return success response

        return [
            'Status' => "Success",
            "code" => "200",
            "message" => "Student Fetched Successfully",
            "data" => $data
        ];
    }



    public function actionResetPassword()
    {
        $postData = ApiHelper::GetPostData();
        if (empty($postData['userId']) || empty($postData['schoolCode']) || empty($postData['password'])) {
            return [
                'Status' => "Failed",
                "code" => "401",
                "message" => " requried data missing"
            ];
        }
        $employeeId = $postData['userId'] ?? null;
        $school_code = $postData['schoolCode'] ?? '';
        $password = $postData['password'];

        $tableappuser = Yii::$app->db->quoteTableName($school_code . 'app_users');
        // $model = Employees::findOne($employeeId);

        // Example: Fetch user by user_id or employee_id
        $rowsAffected = \Yii::$app->db2->createCommand()
            ->update($tableappuser, [
                'password' => Yii::$app->security->generatePasswordHash($password),
                'reset_password' => 0

            ], [
                'user_id' => $employeeId,
            ])->execute();

        if ($rowsAffected > 0) {
            return [
                "Status" => "Success",
                "code" => 200,
                "message" => " Password updated successfully"
            ];
        } else {
            return [
                'Status' => "Failed",
                "code" => "401",
                "message" => "Not changed"
            ];
        }
    }

    public function actionSaveWeeklyReports()
    {
        $postData = ApiHelper::GetPostData();
        // $weekly_report_master_data = $postData['master_data'] ?? [];

        $weekly_report_master_data_required = ['year_month', 'week', 'behaviour_participation', 'meal_time', 'teacher_remarks', 'academic_year', 'class', 'section', 'student_id', 'schoolCode', 'motor_skill', 'created_by'];

        foreach ($weekly_report_master_data_required as $feild) {
            if (!isset($postData[$feild]) || trim($postData[$feild]) === '') {
                return [
                    'status' => 'Failed',
                    'code' => 400,
                    'message' => 'missing  requiretd feild ' . $feild
                ];
            }
        }
        $weekly_report_data = $postData['child_data'] ?? [];
        $weekly_report_data_required = ['subject', 'topic', 'remarks'];

        if (empty($weekly_report_data)) {
            return [
                'status' => 'Failed',
                'code' => 400,
                'message' => 'missing  child_data'
            ];
        }

        foreach ($weekly_report_data as $index => $child) {
            foreach ($weekly_report_data_required as $feild) {
                if (!isset($child[$feild]) || trim($child[$feild]) === '') {
                    return [
                        'status' => 'Failed',
                        'code' => 400,
                        'message' => 'missing  required feild ' . $index . ' ' . $feild
                    ];
                }
            }
        }
        $school_code = $postData['schoolCode'];
        $weekly_reports_master_table = Yii::$app->db2->quoteTableName($school_code . 'weekly_reports_master');
        $weekly_reports_table = Yii::$app->db2->quoteTableName($school_code . 'weekly_reports');
        $currentTime = date('Y-m-d H:i:s');
        $userId = $postData['created_by'];

        try {
            \Yii::$app->db2->createCommand()->insert($weekly_reports_master_table, [
                'year_month' => $postData['year_month'],
                'week' => $postData['week'],
                'student_id' => $postData['student_id'],
                'academic_year' => $postData['academic_year'],
                'class' => $postData['class'],
                'section' => $postData['section'],
                'behaviour_participation' => $postData['behaviour_participation'],
                'meal_time' => $postData['meal_time'],
                'motor_skill' => $postData['motor_skill'],
                'teacher_remarks' => $postData['teacher_remarks'],
                'created_by' => $userId,
                'created_on' => $currentTime

            ])->execute();
            $masterId  = \yii::$app->db2->getLastInsertID();
            foreach ($weekly_report_data as $child) {
                \Yii::$app->db2->createCommand()->insert($weekly_reports_table, [
                    'weekly_reports_master_id' => $masterId,
                    'subject' => $child['subject'],
                    'topic' => $child['topic'],
                    'remarks' => $child['remarks'],
                    'created_by' => $userId,
                    'created_on' => $currentTime
                ])->execute();
            }

            return [
                'status' => 'Success',
                'code' => 200,
                'message' => 'Weekly report saved successfully'
            ];
        } catch (\Exception $e) {
            return [
                'status' => 'Failed',
                'code' => 500,
                'message' => $e->getMessage()
            ];
        }
    }


    public function actionGetWeeklyReports()
    {

        $postdata = ApiHelper::GetPostData();
        $required = ['year_month', 'week', 'student_id', 'academic_year', 'class', 'section', 'schoolCode'];
        foreach ($required as $feild) {
            if (!isset($postdata[$feild]) || trim($postdata[$feild]) === '') {
                return $this->asJson(ApiHelper::ResponseData("Failed", "401", "requried data missing " . $feild));
            }
        }

        $class = $postdata['class'];
        $section = $postdata['section'];
        $academic_year = $postdata['academic_year'];
        $student_id = $postdata['student_id'];
        $week = $postdata['week'];
        $year_month = $postdata['year_month'];
        $school_code = $postdata['schoolCode'];
        $weekly_reports_master_table = Yii::$app->db2->quoteTableName($school_code . 'weekly_reports_master');
        $weekly_reports_table = Yii::$app->db2->quoteTableName($school_code . 'weekly_reports');
        $subjecttable = Yii::$app->db2->quoteTableName($school_code . 'subject');

        try {
            $getweekly_mastr_Reports = (new \yii\db\Query())
                ->select(['wrmt.id', 'wrmt.year_month', 'wrmt.week', 'wrmt.student_id', 'wrmt.academic_year', 'wrmt.class', 'wrmt.section', 'wrmt.behaviour_participation', 'wrmt.meal_time', 'wrmt.motor_skill', 'wrmt.teacher_remarks'])
                ->from($weekly_reports_master_table . ' wrmt')
                ->where([
                    'wrmt.student_id' => $student_id,
                    'wrmt.academic_year' => $academic_year,
                    'wrmt.class' => $class,
                    'wrmt.section' => $section,
                    'wrmt.week' => $week,
                ])
                ->andWhere("DATE_FORMAT(wrmt.year_month, '%Y-%m') = :yearMonth", [':yearMonth' => $year_month])
                ->one(\Yii::$app->db2);



            if (empty($getweekly_mastr_Reports)) {
                return $this->asJson(ApiHelper::ResponseData("Failed", "401", "weekly repots master data not Found"));
            }

            $getmaster_id = $getweekly_mastr_Reports['id'];
            $getweekly_Reports = (new \yii\db\Query())->select(['wrt.id', 'wrt.weekly_reports_master_id', 'wrt.subject', 'wrt.topic', 'wrt.remarks', 'st.subject_name'])->from($weekly_reports_table . ' wrt')->leftJoin($subjecttable . ' st', 'wrt.subject=st.id')->where([
                'weekly_reports_master_id' => $getmaster_id
            ])->all(\yii::$app->db2);

            if (empty($getweekly_Reports)) {
                return $this->asJson(ApiHelper::ResponseData("Failed", "401", "weekly reports data not Found"));
            }
            $data = [];
            foreach ($getweekly_Reports as $feilds) {
                $data[] = [
                    "id" => $feilds['id'],
                    "weekly_reports_master_id" => $feilds['weekly_reports_master_id'],
                    "subject_id" => $feilds['subject'],
                    "subject" => $feilds['subject_name'],
                    "topic" => $feilds['topic'],
                    "remarks" => $feilds['remarks']
                ];
            }



            return [
                'status' => 'Success',
                'code' => 200,
                'message' => 'weekly data fetched succesfully',
                'master_data' => $getweekly_mastr_Reports,
                'data' => $data
            ];
        } catch (\Exception $e) {
            return [
                'status' => 'Failed',
                'code' => 500,
                'message' => $e->getMessage()
            ];
        }
    }

    public function actionUpdateWeeklyReports()
    {
        $postData = ApiHelper::GetPostData();
        $weekly_report_master_data_required = ['id',  'year_month', 'week', 'behaviour_participation', 'meal_time', 'teacher_remarks',  'schoolCode', 'motor_skill', 'updated_by'];

        foreach ($weekly_report_master_data_required as $feild) {
            if (!isset($postData[$feild]) || trim($postData[$feild]) === '') {
                return [
                    'status' => 'Failed',
                    'code' => 400,
                    'message' => 'missing  required feild ' . $feild
                ];
            }
        }


        $weekly_report_data = $postData['child_data'] ?? [];
        $weekly_report_data_required = ['subject', 'topic', 'remarks',];

        foreach ($weekly_report_data as $index => $child) {
            foreach ($weekly_report_data_required as $feild) {
                if (!isset($child[$feild]) || trim($child[$feild]) === '') {
                    return [
                        'status' => 'Failed',
                        'code' => 400,
                        'message' => 'missing  required feild ' . $index . ' ' . $feild
                    ];
                }
            }
        }
        $school_code = $postData['schoolCode'];
        $userId = $postData['updated_by'];
        $currentTime = date('Y-m-d H:i:s');
        $weekly_reports_master_table = Yii::$app->db2->quoteTableName($school_code . 'weekly_reports_master');
        $weekly_reports_table = Yii::$app->db2->quoteTableName($school_code . 'weekly_reports');

        try {
            $masterDataCheck = (new \yii\db\Query)->select(['id'])->from($weekly_reports_master_table)->where(['id' => $postData['id']])->one(Yii::$app->db2);
            if (empty($masterDataCheck)) {
                return [
                    'status' => 'Failed',
                    'code' => 404,
                    'message' => "Weekly master data  not found"
                ];
            }

            $updatemasterData = Yii::$app->db2->createCommand()->update(
                $weekly_reports_master_table,
                [

                    'year_month' => $postData['year_month'],
                    'week' => $postData['week'],
                    'behaviour_participation' => $postData['behaviour_participation'],
                    'meal_time' => $postData['meal_time'],
                    'motor_skill' => $postData['motor_skill'],
                    'teacher_remarks' => $postData['teacher_remarks'],
                    'updated_by' => $userId,
                    'updated_on' => $currentTime
                ],

                ['id' => $postData['id']]
            )->execute();


            $postedChildIds = [];
            foreach ($weekly_report_data as $child) {
                if (!empty($child['id'])) {
                    $postedChildIds[] = $child['id'];
                }
            }

            $existingChildIds = (new \yii\db\Query)->select(['id'])->from($weekly_reports_table)->where(['weekly_reports_master_id' => $postData['id']])->column(Yii::$app->db2);
            $idsToDelete = array_diff($existingChildIds, $postedChildIds);

            if (!empty($idsToDelete)) {
                foreach ($idsToDelete as $feild) {
                    Yii::$app->db2->createCommand()
                        ->delete($weekly_reports_table, ['id' => $feild])
                        ->execute();
                }
            }


            foreach ($weekly_report_data as $child) {
                if (!empty($child['id'])) {

                    Yii::$app->db2->createCommand()->update(
                        $weekly_reports_table,
                        [
                            'subject' => $child['subject'],
                            'topic'   => $child['topic'],
                            'remarks' => $child['remarks'],
                            'updated_by' => $userId,
                            'updated_on' => $currentTime
                        ],
                        ['id' => $child['id']]
                    )->execute();
                } else {
                    \Yii::$app->db2->createCommand()->insert($weekly_reports_table, [
                        'weekly_reports_master_id' => $postData['id'],
                        'subject' => $child['subject'],
                        'topic' => $child['topic'],
                        'remarks' => $child['remarks'],
                        'updated_by' => $userId,
                        'updated_on' => $currentTime
                    ])->execute();
                }
            }



            return [
                'status' => 'Success',
                'code' => 200,
                'message' => 'Weekly report Update successfully'
            ];
        } catch (\Exception $e) {
            return [
                'status' => 'Failed',
                'code' => 500,
                'message' => $e->getMessage()
            ];
        }
    }


    public function actionSaveAppNotification()
    {
        $postData = ApiHelper::GetPostData();
        $required = ['schoolCode', 'academic_year', 'date', 'message', 'created_by'];
        for ($i = 0; $i < count($required); $i++) {
            if (!isset($postData[$required[$i]]) || trim($postData[$required[$i]]) === '') {
                return [
                    'status' => 'Failed',
                    'code' => 400,
                    'message' => 'missing  required feild ' . $required[$i]
                ];
            }
        }
        $school_code = trim($postData['schoolCode']);
        $academic_year = trim($postData['academic_year']);
        $userId = trim($postData['created_by']);
        $date = trim($postData['date']);
        $message = isset($postData['message']) ? trim($postData['message']) : '';
        $notification_table = $school_code . 'app_notification';
        $currentTime = date('Y-m-d H:i:s');

        try {
            $savenotificationdata = \Yii::$app->db2->createCommand()->insert($notification_table, [
                'academic_year' => $academic_year,
                'date' => $date,
                'message' => $message,
                'created_on' => $currentTime,
                'created_by' => $userId

            ])->execute();
            if ($savenotificationdata > 0) {
                return [
                    'status' => 'Success',
                    'code' => 200,
                    'message' => 'App notification saved successfully'
                ];
            } else {
                return [
                    'status' => 'Failed',
                    'code' => 400,
                    'message' => 'App notification not saved'
                ];
            }
        } catch (\Exception $e) {
            return [
                'status' => 'Failed',
                'code' => 500,
                'message' => $e->getMessage()
            ];
        }
    }

    public function actionGetAppNotification()
    {

        $postData = ApiHelper::GetPostData();
        $required = ['schoolCode', 'academic_year', 'date'];
        for ($i = 0; $i < count($required); $i++) {
            if (!isset($postData[$required[$i]]) || trim($postData[$required[$i]]) === '') {
                return [
                    'status' => 'Failed',
                    'code' => 400,
                    'message' => 'missing  required feild ' . $required[$i]
                ];
            }
        }
        $school_code = trim($postData['schoolCode']);
        $academic_year = trim($postData['academic_year']);
        $date = date('Y-m-d', strtotime(trim($postData['date'])));
        $startDate = date('Y-m-d', strtotime($date . ' -3 months'));
        $notification_table = $school_code . 'app_notification';

        try {

            $getappnotification = (new \yii\db\Query())->select(['id', 'type', 'academic_year', 'date', 'student_id', 'message'])->from($notification_table)->where([
                'academic_year' => $academic_year,


            ])->andWhere(['between', 'date', $startDate, $date])
                ->orderBy(['date' => SORT_ASC])->all(\Yii::$app->db2);
            if (empty($getappnotification)) {
                return [
                    'status' => 'Failed',
                    'code' => 404,
                    'message' => 'App notification not found'
                ];
            } else {
                return [
                    'status' => 'Success',
                    'code' => 200,
                    'message' => 'App notification data fetched successfully',
                    'data' => $getappnotification
                ];
            }
        } catch (\Exception $e) {
            return [
                'status' => 'Failed',
                'code' => 500,
                'message' => $e->getMessage()
            ];
        }
    }

    public function actionUpdateAppNotification()
    {
        $postData = ApiHelper::GetPostData();
        $required = ['schoolCode', 'academic_year', 'id', 'message'];
        for ($i = 0; $i < count($required); $i++) {
            if (!isset($postData[$required[$i]]) || trim($postData[$required[$i]]) === '') {
                return [
                    'status' => 'Failed',
                    'code' => 400,
                    'message' => 'Missing required field' . $required[$i]
                ];
            }
        }

        $school_code = trim($postData['schoolCode']);
        $academic_year = trim($postData['academic_year']);
        $notification_id = trim($postData['id']);
        $message = trim($postData['message']);
        $appnotificationtable = $school_code . 'app_notification';
        try {
            $ischeck = (new \yii\db\Query())->select(['id'])->from($appnotificationtable)->where([
                'id' => $notification_id,
                'academic_year' => $academic_year
            ])->one(Yii::$app->db2);
            if (empty($ischeck)) {
                return [
                    'status' => 'Failed',
                    'code' => 404,
                    'message' => "app notifocation data  not found"
                ];
            }

            $updateData = \Yii::$app->db2->createCommand()->update($appnotificationtable, [
                'message' => $message,
                'is_edit' => 1
            ], ['id' => $notification_id])->execute();
            if ($updateData > 0) {
                return [
                    'status' => 'Success',
                    'code' => 200,
                    'message' => 'App notification update successfully'
                ];
            }
        } catch (\Exception $e) {
            return [
                'status' => 'Failed',
                'code' => 500,
                'message' => $e->getMessage()
            ];
        }
    }
    public function actionUpdateStudentAttandance()
    {
        $postData = ApiHelper::GetPostData();
        $required = ['schoolCode', 'academic_year', 'attendance_status', 'student_id', 'attendance_date', 'class', 'section', 'updated_by'];
        for ($i = 0; $i < count($required); $i++) {
            if (!isset($postData[$required[$i]]) || trim($postData[$required[$i]]) === '') {
                return [
                    'status' => 'Failed',
                    'code' => 400,
                    'message' => 'Missing required field' . ' ' . $required[$i]
                ];
            }
        }

        $school_code = trim($postData['schoolCode']);
        $class = trim($postData['class']);
        $section = trim($postData['section']);
        $student_id = trim($postData['student_id']);
        $attendance_date = trim($postData['attendance_date']);
        $academic_year = trim($postData['academic_year']);
        $attendance_status = trim($postData['attendance_status']);
        $updated_by = trim($postData['updated_by']);
        $studentattendancetable = $school_code . 'student_attendance';
        try {
            $ischeck = (new \yii\db\Query())->select(['id'])->from($studentattendancetable)->where([
                'academic_year' => $academic_year,
                'class' => $class,
                'section' => $section,
                'student_id' => $student_id,
                'attendance_date' => $attendance_date
            ])->one(Yii::$app->db2);
            if (empty($ischeck)) {
                return [
                    'status' => 'Failed',
                    'code' => 404,
                    'message' => "Student attendance data not found"
                ];
            }
            $currentDateTime = date('Y-m-d H:i:s');
            $updateData = \Yii::$app->db2->createCommand()->update($studentattendancetable, [
                'attendance_status' => $attendance_status,
                'updated_on' => $currentDateTime,
                'updated_by' => $updated_by
            ], [
                'academic_year' => $academic_year,
                'class' => $class,
                'student_id' => $student_id,
                'section' => $section,
                'attendance_date' => $attendance_date
            ])->execute();
            if ($updateData > 0) {
                return [
                    'status' => 'Success',
                    'code' => 200,
                    'message' => 'Student attendance updated successfully'
                ];
            }
        } catch (\Exception $e) {
            return [
                'status' => 'Failed',
                'code' => 500,
                'message' => $e->getMessage()
            ];
        }
    }

    public function actionGetEmployeeInOut()
    {
        $postData = ApiHelper::GetPostData();
        $required = ['schoolCode', 'academicyear', 'employee_id', 'month'];
        foreach ($required as $field) {
            if (!isset($postData[$field]) || trim($postData[$field]) === '') {
                return [
                    'status' => 'Failed',
                    'code' => 400,
                    'message' => 'missing  required feild ' . $field
                ];
            }
        }
        $school_code = trim($postData['schoolCode']);
        $academic_year = trim($postData['academicyear']);
        $employeeId = trim($postData['employee_id']);
        $year_month = trim($postData['month']);
        $employeelogintable = $school_code . 'employee_attendance_log';
        $employeetable = $school_code . 'employees';
        try {
            $startDate = date('Y-m-01', strtotime($year_month));
            $endDate = date('Y-m-t', strtotime($year_month));
            $checkemployee = (new \yii\db\Query())->select(['*'])->from($employeetable)->where(['id' => $employeeId])->one(Yii::$app->db2);
            if (empty($checkemployee)) {
                return [
                    'status' => 'Failed',
                    'code' => 404,
                    'message' => 'Employee not found'
                ];
            }
            $checkinrecords = (new \yii\db\Query())->select(['id', 'academic_year', 'employee_id', 'date', 'check_in_time', 'check_out_time'])->from($employeelogintable)->where([
                'academic_year' => $academic_year,
                'employee_id' => $employeeId
            ])->andWhere(['between', 'date', $startDate, $endDate])
                ->indexBy('date')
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
                if (isset($checkinrecords[$dateStr])) {
                    $record = $checkinrecords[$dateStr];
                    $finalData[] = [
                        "date" => $record['date'],
                        "check_in_time" => $record['check_in_time'],
                        "check_out_time" => $record['check_out_time']

                    ];
                } else {
                    $finalData[] = [
                        "date" => $dateStr,
                        "check_in_time" => '',
                        "check_out_time" => ''

                    ];
                }
            }

            return ApiHelper::ResponseData(
                "Successed",
                200,
                "Monthly check-in/out data for employee fetched",
                null,
                ['employee_records' => $finalData]
            );
        } catch (\Exception $e) {
            return [
                'status' => 'Failed',
                'code' => 500,
                'message' => $e->getMessage()
            ];
        }
    }

    public function actionGetAllEmployeeDetails()
    {
        $postData = ApiHelper::GetPostData();
        $required = ['schoolCode'];
        foreach ($required as $feilds) {
            if (!isset($postData[$feilds]) || trim($postData[$feilds]) == '') {
                return [
                    'status' => 'Failed',
                    'code' => 400,
                    'message' => 'missing  required feild ' . $feilds
                ];
            }
        }
        $school_code = trim($postData['schoolCode']);

        $appuserTable = $school_code . 'app_users';
        $employeeTable = $school_code . 'employees';
        try {
            $getDetails = (new \yii\db\Query())->select(['at.employee_id', 'et.employee_name'])->from($appuserTable . ' at')->innerJoin($employeeTable . ' et', 'at.employee_id=et.id')->orderBy(['at.employee_id' => SORT_ASC])->all(Yii::$app->db2);
            if (empty($getDetails)) {
                return [
                    'status' => 'Failed',
                    'code' => 404,
                    'message' => "Employees not found"
                ];
            }
            return [
                'status' => 'Success',
                'code' => 200,
                'message' => $getDetails
            ];
        } catch (\Exception $e) {
            return [
                'status' => 'Failed',
                'code' => 500,
                'message' => $e->getMessage()
            ];
        }
    }

    public function actionGetParentAppOtp()
    {
        $postData = ApiHelper::GetPostData();
        $required = ['schoolCode'];
        foreach ($required as $feild) {
            if (!isset($postData[$feild]) || trim($postData[$feild]) === '') {
                return [
                    'status' => 'Failed',
                    'code' => 400,
                    'message' => 'missing  required feild ' . $feild
                ];
            }
        }


        $school_code = trim($postData['schoolCode']);
        $parentOtpTable = $school_code . 'parent_app_otp';
        try {

            $getparentAppotp = (new \yii\db\Query())->select(['date', 'mobile_number', 'message'])->from($parentOtpTable)->orderBy(
                ['date' => SORT_DESC]
            )->all(Yii::$app->db2);
            if (!empty($getparentAppotp)) {

                return [
                    'status' => 'Success',
                    'code' => 200,
                    'message' => "Parent OTP fetched successfully",
                    'data' => $getparentAppotp
                ];
            } else {
                return [
                    'status' => 'Failed',
                    'code' => 404,
                    'message' => "Employees not found"
                ];
            }
        } catch (\Exception $e) {
            return [
                'status' => 'Failed',
                'code' => 500,
                'message' => $e->getMessage()
            ];
        }
    }
}
