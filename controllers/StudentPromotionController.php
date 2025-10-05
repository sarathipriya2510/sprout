<?php

namespace app\controllers;

use Yii;
use yii\web\NotFoundHttpException;
use yii\helpers\ArrayHelper;
use app\models\StudentCourses;
use app\models\StudentsHistory;
use app\models\AcademicYear;
use app\models\Transaction;
use app\models\FeesStructure;
use app\models\Invoice;
use app\models\InvoiceMaster;
use yii\helpers\Url;
use app\components\MenuHelper;
use app\components\Helper;

/**
 * EquipmentGroupController implements the CRUD actions for EquipmentGroup model.
 */
class StudentPromotionController extends BaseController
{
  public function actionIndex()
  {

    $gradeList = \app\components\Helper::getAllGrade();

    $sectionsList = \app\components\Helper::getAllSection();


    $domainUrl = Yii::$app->params['domain_url'];
    $academicYearList = \app\components\Helper::getAllAcademicYear();

    $getcurrentAcademicYear = $_SESSION['academicYearId'];
    // Check if session expired
if (!isset($_SESSION['academicYearId'])) {
    Yii::$app->session->setFlash('error', 'Your session has expired. Please log in again.');
    return $this->redirect(['user/login']);
}

    $getPreviousId = AcademicYear::find()->where(['<', 'id', $getcurrentAcademicYear])->orderBy(['id' => SORT_DESC])->asArray()->one();

    $getPrevID = isset($getPreviousId['id'])?$getPreviousId['id']:'';
    // pr($getPrevID);
    return $this->render('index', [
      'domainUrl' => $domainUrl, 'gradeList' => $gradeList,
      'sectionsList' => $sectionsList, 'academicYearList' => $academicYearList, 'getPrevID' => $getPrevID, 'getcurrentAcademicYear' => $getcurrentAcademicYear
    ]);
  }

  public function actionGetStudentDetails()
  {

    $academicYear = isset($_REQUEST['oldacademicYear']) ? $_REQUEST['oldacademicYear'] : '';
    $className = isset($_REQUEST['oldclassName']) ? $_REQUEST['oldclassName'] : '';
    $section = isset($_REQUEST['oldSection']) ? $_REQUEST['oldSection'] : '';
    $schoolCode = Helper::getSchoolCode();
    $studentInfo = StudentCourses::find()->joinwith('studentmaster')->where([$schoolCode.'student_courses.class' => $className])->andwhere([$schoolCode.'student_courses.section' => $section])

      ->andwhere([$schoolCode.'student_courses.course_status' => 1])->andwhere([$schoolCode.'student_courses.academic_year'=>$academicYear])->asArray()->all();
   
    $studentsList = [];
    foreach ($studentInfo as $studentData) {
      $studentName = ucfirst($studentData['studentmaster']['first_name']);
      $studentsList[$studentData['studentmaster']['id']] = $studentName;
    }
    // pr($studentsList);
    $data = ['studentsList' => $studentsList];
    echo json_encode($data);
    exit();
  }

  // public function actionUpdateStudentPromotion()
  // {
  //   \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

  //   $postData = \yii::$app->request->post();
  //   // pr($postData);
  //   date_default_timezone_set('Asia/Kolkata');
  //   $joiningDate = date('Y-m-d', strtotime($postData['joiningDate']));
  //   $joiningDateWithTime = $joiningDate . ' ' . date('H:i:s');

  //   $checkupdate = StudentCourses::find()->where(['student_id' => $postData['studentId']])->andwhere(['class' => $postData['newclassName']])->andwhere(['section' => $postData['newsection']])->andwhere(['course_status' =>1])->asArray()->one();
  //   // pr($checkupdate);
  //   if (empty($checkupdate)) {
  //   //  $checkupdate->course_status
      
  //     $model2 = new StudentCourses();
  //     $model2->student_id = isset($postData['studentId']) ? $postData['studentId'] : '';
  //     $model2->academic_year = isset($postData['newacademicYear']) ? $postData['newacademicYear'] : '';
  //     $model2->joining_date = isset($postData['joiningDate']) ? $joiningDateWithTime : '';
  //     $model2->class = isset($postData['newclassName']) ? $postData['newclassName'] : '';
  //     $model2->section = isset($postData['newsection']) ? $postData['newsection'] : '';
  //     $model2->course_status = 1;
  //     $model2->is_new_student = 0;
  //     try {
  //       if (!$model2->save()) {

  //         pr($model2->getErrors());
  //         $result['msg'] = "Failed to Create Student Promotion Details";
  //         $result['code'] = 401;
  //         $result['response'] = "Failed";
  //       } else {
          
  //         $updateCourseComplete = StudentCourses::find()->where(['student_id' => $postData['studentId']])->andwhere(['class' => $postData['oldclassName']])->andwhere(['section' => $postData['oldsection']])->andwhere(['course_status' => 1])->andwhere(['academic_year'=>$postData['academicYear']])->one();
  //        $updateCourseComplete->course_status=2;
  //        if (!$updateCourseComplete->save()) {

  //         pr($updateCourseComplete->getErrors());
  //       }
  //         $result['msg'] = "Student Promotion Details Created Successfully";
  //         $result['code'] = 200;
  //         $result['response'] = "Success";
  //         $result['data'] = $model2;
  //       }
  //     } catch (\Exception $e) {
  //       $result['response'] = "Failed";
  //       $result['code'] = 401;
  //       $result['message'] = 'Unexpected Error';
  //       pr($e);
  //     }
  //   } else {
  //     $checkupdate = StudentCourses::find()->where(['student_id' => $postData['studentId']])->andwhere(['class' => $postData['newclassName']])->andwhere(['section' => $postData['newsection']])->andwhere(['course_status' => 1])->asArray()->one();
     
  //     StudentCourses::deleteAll(['id'=>$checkupdate['id']]);
  //     $updateCourseComplete = StudentCourses::find()->where(['student_id' => $postData['studentId']])->andwhere(['class' => $postData['oldclassName']])->andwhere(['section' => $postData['oldsection']])->andwhere(['course_status' => 2])->andwhere(['academic_year'=>$postData['academicYear']])->one();
  //     $updateCourseComplete->course_status=1;
  //     if (!$updateCourseComplete->save()) {

  //      pr($updateCourseComplete->getErrors());
  //    }

  //     try {
  //       $result['msg'] = "Student Not Promoted";
  //       $result['code'] = 200;
  //       $result['response'] = "Success";
  //     } catch (\Exception $e) {
  //       $result['response'] = "Failed";
  //       $result['code'] = 401;
  //       $result['message'] = 'Unexpected Error';
  //       pr($e);
  //     }
  //   }




  //   echo json_encode($result);
  //   die();
  // }


  public function actionUpdateStudentPromotion()
{
    \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

    $postData = \Yii::$app->request->post();
    date_default_timezone_set('Asia/Kolkata');
    $joiningDate = date('Y-m-d', strtotime($postData['joiningDate']));
    $joiningDateWithTime = $joiningDate . ' ' . date('H:i:s');

    $studentIds = explode(',', $postData['studentId']); // Convert comma-separated IDs into an array
    $updatedCount = 0;
    $insertedCount = 0;
    $oldUpdatedCount = 0;
    $errors = [];

    foreach ($studentIds as $studentId) {
        // Step 1: Update old course status to 2
        $updateCourseComplete = StudentCourses::find()
            ->where([
                'student_id' => $studentId,
                'class' => $postData['oldclassName'],
                'section' => $postData['oldsection'],
                'academic_year' => $postData['academicYear'],
                'course_status' => 1
            ])
            ->one();

        if ($updateCourseComplete) {
            $updateCourseComplete->course_status = 2;
            if (!$updateCourseComplete->save()) {
                $errors[] = "Failed to update old record for Student ID: $studentId. Errors: " . json_encode($updateCourseComplete->getErrors());
            } else {
                $oldUpdatedCount++;
            }
        }

        // Step 2: Check if new record exists
        $checkupdate = StudentCourses::find()
            ->where([
                'student_id' => $studentId,
                'class' => $postData['newclassName'],
                'section' => $postData['newsection'],
                'course_status' => 1
            ])
            ->one();

        if ($checkupdate) {
            // If record exists, update it
            $checkupdate->academic_year = $postData['newacademicYear'];
            $checkupdate->joining_date = $joiningDateWithTime;
            $checkupdate->is_new_student = 0;

            if (!$checkupdate->save()) {
                $errors[] = "Failed to update existing record for Student ID: $studentId. Errors: " . json_encode($checkupdate->getErrors());
            } else {
                $updatedCount++;
            }
        } else {
            // If record does not exist, insert a new record
            $newCourse = new StudentCourses();
            $newCourse->student_id = $studentId;
            $newCourse->class = $postData['newclassName'];
            $newCourse->section = $postData['newsection'];
            $newCourse->academic_year = $postData['newacademicYear'];
            $newCourse->joining_date = $joiningDateWithTime;
            $newCourse->course_status = 1;
            $newCourse->is_new_student = 0;

            if (!$newCourse->save()) {
                $errors[] = "Failed to insert new record for Student ID: $studentId. Errors: " . json_encode($newCourse->getErrors());
            } else {
                $insertedCount++;
            }
        }
    }

    // Prepare success response
    $response = [
        'status' => empty($errors) ? 'success' : 'error',
        'message' => "Old Updated: $oldUpdatedCount, Updated: $updatedCount, Inserted: $insertedCount",
    ];

    // Include errors if any
    if (!empty($errors)) {
        $response['errors'] = $errors;
    }

    return json_encode($response);
}



}
