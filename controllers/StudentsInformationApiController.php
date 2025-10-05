<?php

namespace app\controllers;

use app\components\ApiHelper;
use app\components\Helper;
use app\models\StudentMaster;
use app\models\StudentCourses;
use app\models\AcademicYear;
use app\models\Grade;
use app\models\InvoiceMaster;
use app\models\Section;
use app\models\FeesStructure;
use yii\helpers\ArrayHelper;
use Yii;
use yii\web\UploadedFile;

class StudentsInformationApiController extends \yii\rest\Controller
{

        public function actionGetAdmissionDetails()
        {
            \Yii::$app->response->format = \yii\web\Response:: FORMAT_JSON;
             $getData = \yii::$app->request->Get();
            //  $academicYear = isset($getData['academicYear']) ? $getData['academicYear'] : '';
            $currentAcademicYearInfo=AcademicYear::find()->orderBy(['id' => SORT_DESC])->asArray()->one();
             $getAdmissionData=StudentMaster::find()->orderBy(['id' => SORT_DESC])->asArray()->all();
             
                $studentsAdmissionList=[];
                 foreach($getAdmissionData as $admissionData){
                    $courseInfo = Studentcourses::find()->where(['student_id'=>$admissionData['id']])->orderby(['id' => SORT_DESC])->asArray()->one();
                    $paymentStatus = \app\components\Helper::getPaymentStatus($courseInfo['id']);
                    $studentsAdmissionDataList=[];
                     $studentsAdmissionDataList['id']=$admissionData['id'];
                     $studentsAdmissionDataList['admissionNo']=isset($admissionData['admission_no'])?$admissionData['admission_no']:'';
                     $studentsAdmissionDataList['studentName']=isset($admissionData['first_name'])?ucfirst($admissionData['first_name']).' '.ucfirst($admissionData['last_name']):'';
                     $studentsAdmissionDataList['fatherName']=isset($admissionData['father_name'])?ucfirst($admissionData['father_name']):'';
                     $studentsAdmissionDataList['contactNumber']=isset($admissionData['father_contact_no'])?$admissionData['father_contact_no']:'';
                     $studentsAdmissionDataList['className']=isset($courseInfo['class'])? \app\components\Helper::getGradeInfo($courseInfo['class']):'';
                     $studentsAdmissionDataList['status']=isset($admissionData['status'])?$admissionData['status']:'';
                     $studentsAdmissionDataList['paymentStatus']=isset($paymentStatus)?$paymentStatus:'';
                     $studentsAdmissionList[]=$studentsAdmissionDataList;
                 }
                //  pr($studentsAdmissionList);
                 try{
                    if (!empty($studentsAdmissionList)) {
                        
                        $result['Response'] = "Success";
                        $result['code'] = 200;
                        $result['msg'] ="Get Student Admission Details Successfully";
                        $result['data'] = $studentsAdmissionList;
                        
                    } else {
                        $result['Response'] = "Failed";
                        $result['code'] = 401;
                        $result['data'] = "No Student Admission Records Found";
            
                    }
                }
                catch (\Exception $e) {
                    $result['Response'] = "Failed";
                    $result['code'] = 401;
                     $result['message'] = 'Unexpected Error';
                     pr($e);
                   
                }
                echo json_encode($result);
                    die();
                    

        }
      
        public function actionCreateAdmission()
        {
            \Yii::$app->response->format = \yii\web\Response:: FORMAT_JSON;
         
            $postData = \yii::$app->request->post();
          
            date_default_timezone_set('Asia/Kolkata');
            $admissionDate=date('Y-m-d', strtotime($postData['admissionDate']));
            $admissionDateWithTime= $admissionDate.' '.date('H:i:s');
            $year = date('Y',strtotime($postData['admissionDate']));
            $admissionYear = substr( $year, -2);
            $dob=date('Y-m-d', strtotime($postData['dob']));
           
            $getLastRecord=StudentMaster::find()->orderBy(['id' => SORT_DESC])->asArray()->one();
          
             if(!empty($getLastRecord)){
              $newAdmissionId=$getLastRecord['id']+1;
              }else{
              $newAdmissionId=1;
              }
              $companyInfo = \app\components\Helper::getCompanyInfo();
              $admissionCodePrefix = $companyInfo['admission_prefix'];
             
               $admissionNumber=$admissionYear.$admissionCodePrefix.$newAdmissionId;
               $model= new StudentMaster();
               $model->academic_year=isset($_SESSION['academicYearId']) ? $_SESSION['academicYearId']:'';
                $model->admission_date=isset($postData['admissionDate'])?$admissionDateWithTime:'';
                $model->admission_no=isset($admissionNumber)?$admissionNumber:'';
                $model->date_of_birth=isset($postData['dob'])?$dob:'';
                $model->first_name=isset($postData['firstName'])?$postData['firstName']:'';
                $model->last_name=isset($postData['lastName'])?$postData['lastName']:'';
                $model->gender=isset($postData['gender'])?$postData['gender']:'';
                $model->reference_type=isset($postData['referenceType'])?$postData['referenceType']:'';
                $model->speaking_languages=isset($postData['speakingLanguage'])?$postData['speakingLanguage']:'';
                $model->food_type=isset($postData['foodType'])?$postData['foodType']:'';
                $model->street = isset($postData['street']) ? $postData['street'] : '';
                $model->city = isset($postData['city']) ? $postData['city'] : '';
                $model->pincode = isset($postData['pincode']) ? $postData['pincode'] : '';
                $model->blood_group=isset($postData['bloodGroup'])?$postData['bloodGroup']:'';
                $model->vaccinated_status=isset($postData['vaccinatedStatus'])?$postData['vaccinatedStatus']:'';
                $model->medical_problem_status=isset($postData['medicalProblemStatus'])?$postData['medicalProblemStatus']:'';
                $model->medical_problem_description=isset($postData['medicalProblem'])?$postData['medicalProblem']:'';
                $model->father_name=isset($postData['fatherName'])?$postData['fatherName']:'';
                $model->father_contact_no=isset($postData['fcontactNo'])?$postData['fcontactNo']:'';
                $model->father_occupation=isset($postData['foccupation'])?$postData['foccupation']:'';
                $model->father_email_id=isset($postData['femail'])?$postData['femail']:'';
                $model->mother_name=isset($postData['motherName'])?$postData['motherName']:'';
                $model->mother_contact_no=isset($postData['mcontactNo'])?$postData['mcontactNo']:'';
                $model->mother_occupation=isset($postData['moccupation'])?$postData['moccupation']:'';
                $model->mother_email_id=isset($postData['memail'])?$postData['memail']:'';
                $model->emergency_contact_name=isset($postData['emergencyContactName'])?$postData['emergencyContactName']:'';
                $model->emergency_contact_no=isset($postData['emergencyContactNo'])?$postData['emergencyContactNo']:'';
                $model->status=1;
                $model->have_sibling=isset($postData['haveSibling'])?$postData['haveSibling']:'';
                $model->sibling=isset($postData['sibling'])?$postData['sibling']:'';
                $model->aadhar_number=isset($postData['aadhar_no'])?$postData['aadhar_no']:'';
                $model->birth_certificate_number=isset($postData['birth_certificate_no'])?$postData['birth_certificate_no']:'';
               
                if ($model->save()) {
                 $studentId=$model['id'];
                   if ($model->load($_FILES)) {
             
                    $studentUpdate=StudentMaster::find()->where(['id'=>$studentId])->one();

                $supload = UploadedFile::getInstance($model, 'student_photo');
                $fupload = UploadedFile::getInstance($model, 'father_photo');
                $mupload = UploadedFile::getInstance($model, 'mother_photo');
                $aadharupload = UploadedFile::getInstance($model, 'aadhar_document');
                $birthupload = UploadedFile::getInstance($model, 'birth_document');
                if (!empty($supload)) {
                    
                    // Define folder path
                    $basePath = 'uploads/student_photo';
                   
                        if (!file_exists($basePath)) {
                            mkdir($basePath, 0777, true);
                        }

                    $targetDir = $basePath . '/' . $studentId;
                
                    // Create folder if it doesn't exist
                    if (!is_dir($targetDir)) {
                        mkdir($targetDir, 0777, true); // recursive create with proper permission
                    }
                
                    // Build filename
                    $fileName = $supload->baseName . '_' . time() . '.' . $supload->extension;
                    $fullPath = $targetDir . '/' . $fileName;
                
                    // Save file
                    if ($supload->saveAs($fullPath)) {
                        // Save relative path in DB if needed
                        $studentUpdate->student_photo = $studentId .'/' . $fileName;
                    }
                    $studentUpdate->student_photo = isset($fileName) ? $fileName : '';
                }
                if (!empty($fupload)) {
                    
                    // Define folder path
                    $basePath = 'uploads/father_photo';
                   
                        if (!file_exists($basePath)) {
                            mkdir($basePath, 0777, true);
                        }

                    $targetDir = $basePath . '/' . $studentId;
                
                    // Create folder if it doesn't exist
                    if (!is_dir($targetDir)) {
                        mkdir($targetDir, 0777, true); // recursive create with proper permission
                    }
                
                    // Build filename
                    $fileName = $fupload->baseName . '_' . time() . '.' . $fupload->extension;
                    $fullPath = $targetDir . '/' . $fileName;
                
                    // Save file
                    if ($fupload->saveAs($fullPath)) {
                        // Save relative path in DB if needed
                        $studentUpdate->father_photo = $studentId . '/' . $fileName;
                    }
                    $studentUpdate->father_photo = isset($fileName) ? $fileName : '';
                }

                if (!empty($mupload)) {
                    
                    // Define folder path
                    $basePath = 'uploads/mother_photo';
                   
                        if (!file_exists($basePath)) {
                            mkdir($basePath, 0777, true);
                        }

                    $targetDir = $basePath . '/' . $studentId;
                
                    // Create folder if it doesn't exist
                    if (!is_dir($targetDir)) {
                        mkdir($targetDir, 0777, true); // recursive create with proper permission
                    }
                
                    // Build filename
                    $fileName = $mupload->baseName . '_' . time() . '.' . $supload->extension;
                    $fullPath = $targetDir . '/' . $fileName;
                
                    // Save file
                    if ($mupload->saveAs($fullPath)) {
                        // Save relative path in DB if needed
                        $studentUpdate->mother_photo = $studentId . '/' . $fileName;
                    }
                    $studentUpdate->mother_photo = isset($fileName) ? $fileName : '';
                }

                if (!empty($aadharupload)) {
                    
                    // Define folder path
                    $basePath = 'uploads/aadhar_document';
                    if (!file_exists($basePath)) {
                        mkdir($basePath, 0777, true);
                    }

                    $targetDir = $basePath . '/' . $studentId;
                
                    // Create folder if it doesn't exist
                    if (!is_dir($targetDir)) {
                        mkdir($targetDir, 0777, true); // recursive create with proper permission
                    }
                
                    // Build filename
                    $aafileName = $aadharupload->baseName . '_' . time() . '.' . $aadharupload->extension;
                    $fullPath = $targetDir . '/' . $aafileName;
                
                    // Save file
                    if ($aadharupload->saveAs($fullPath)) {
                        // Save relative path in DB if needed
                        $studentUpdate->aadhar_document = $studentId . '/' . $aafileName;
                    }
                    $studentUpdate->aadhar_document = isset($aafileName) ? $aafileName : '';
                }

                if (!empty($birthupload)) {
                  
                    // Define folder path
                    $basePath = 'uploads/birth_document';
                    if (!file_exists($basePath)) {
                        mkdir($basePath, 0777, true);
                    }

                    $targetDir = $basePath . '/' . $studentId;
                
                    // Create folder if it doesn't exist
                    if (!is_dir($targetDir)) {
                        mkdir($targetDir, 0777, true); // recursive create with proper permission
                    }
                
                    // Build filename
                    $bfileName = $birthupload->baseName . '_' . time() . '.' . $birthupload->extension;
                    $fullPath = $targetDir . '/' . $bfileName;
                
                    // Save file
                    if ($birthupload->saveAs($fullPath)) {
                        // Save relative path in DB if needed
                        $studentUpdate->birth_document = $studentId . '/' . $bfileName;
                    }
                    $studentUpdate->birth_document = isset($bfileName) ? $bfileName : '';
                }
                 if (!$studentUpdate->save()) {
                    pr($studentUpdate->getErrors());
                }
    
              
            }


                  
                }else{
                   pr($model->getErrors());
                }
                
                $model2= new StudentCourses();
$model2->student_id=isset($model['id'])?$model['id']:'';
$model2->academic_year=isset($postData['academicYear'])?$postData['academicYear']:'';
                $model2->joining_date=isset($postData['admissionDate'])?$admissionDateWithTime:'';
                $model2->class=isset($postData['admissionFor'])?$postData['admissionFor']:'';
                $model2->section=isset($postData['section'])?$postData['section']:'';
                $model2->course_status=1;
                if($postData['haveSibling']==1){
                    $model2->is_new_student=0;
                }else{
                    $model2->is_new_student=1;
                }
                 try {
                    if (!$model2->save()) {
                       
                        pr($model2->getErrors());
                        $result['msg'] = "Failed to Create Student Admission Form Details";
                        $result['code'] = 401;
                        $result['response']="Failed";
                        }else{
                        $result['msg'] ="Student Admission Form Details Created Successfully";
                        $result['code'] = 200;
                        $result['response']="Success";
                        $result['data'] = $model2;
                        }
                 
                   }catch (\Exception $e) {
                    $result['response'] = "Failed";
                    $result['code'] = 401;
                     $result['message'] = 'Unexpected Error';
                     pr($e);
                   
            
                }

            
        echo json_encode($result);
        die();
    
        }
    
        public function actionCreatePromotion()
        {
            \Yii::$app->response->format = \yii\web\Response:: FORMAT_JSON;
         
            $postData = \yii::$app->request->post();
            // pr($postData);
            date_default_timezone_set('Asia/Kolkata');
            $joiningDate=date('Y-m-d', strtotime($postData['joiningDate']));
            $joiningDateWithTime= $joiningDate.' '.date('H:i:s');
                $model2= new StudentCourses();
                $model2->student_id=isset($postData['studentId'])?$postData['studentId']:'';
                $model2->academic_year=isset($postData['academicYear'])?$postData['academicYear']:'';
                $model2->joining_date=isset($postData['joiningDate'])?$joiningDateWithTime:'';
                $model2->class=isset($postData['class'])?$postData['class']:'';
                $model2->section=isset($postData['section'])?$postData['section']:'';
                $model2->course_status=2;
                 try {
                    if (!$model2->save()) {
                       
                        pr($model2->getErrors());
                        $result['msg'] = "Failed to Create Student Promotion Details";
                        $result['code'] = 401;
                        $result['response']="Failed";
                        }else{
                        $result['msg'] ="Student Promotion Details Created Successfully";
                        $result['code'] = 200;
                        $result['response']="Success";
                        $result['data'] = $model2;
                        }
                 
                   }catch (\Exception $e) {
                    $result['response'] = "Failed";
                    $result['code'] = 401;
                     $result['message'] = 'Unexpected Error';
                     pr($e);
                   
            
                }

            
        echo json_encode($result);
        die();
    
        }

        public function actionChangeStatus()
        {
            \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
    
            $postData = \yii::$app->request->post();
            // pr($postData);
             $academicYearId = isset($_SESSION['academicYearId']) ? $_SESSION['academicYearId'] : '';

            $model = StudentMaster::findOne($postData['studentId']);
            $model->status = isset($postData['status']) ? $postData['status'] : '';
            if ($model->save()) {
                // $studentCourses = StudentCourses::findOne($postData['studentId']);
                $studentCourses = StudentCourses::find()->where(['student_id'=>$postData['studentId']])->andwhere(['academic_year'=>$academicYearId])->one();
                $studentCourses->course_status=isset($postData['status']) ? $postData['status'] : '';
                try {
                    if (!$studentCourses->save()) {
                        pr($studentCourses->getErrors());
                        $result['msg'] = "Failed to Change Student Status";
                        $result['code'] = 401;
                        $result['response'] = "Failed";
                    } else {
                        $result['msg'] = "Student Status Changed Successfully";
                        $result['code'] = 200;
                        $result['response'] = "Success";
                        $result['data'] = $studentCourses;
                    }
                } catch (\Exception $e) {
                    $result['response'] = "Failed";
                    $result['code'] = 401;
                    $result['message'] = 'Unexpected Error';
                    pr($e);
                }


            }else{
                pr($model->getErrors());
            }
           

          
            echo json_encode($result);
            die();
        }

        public function actionUpdateAdmission()
        {
            \Yii::$app->response->format = \yii\web\Response:: FORMAT_JSON;
      
        $postData = \yii::$app->request->post();
        // pr($postData);
        // pr($_FILES);
        date_default_timezone_set('Asia/Kolkata');
        $admissionDate=date('Y-m-d', strtotime($postData['admissionDate']));
        $admissionDateWithTime= $admissionDate.' '.date('H:i:s');
        $dob=date('Y-m-d', strtotime($postData['dob']));
            $model = StudentMaster::findOne($postData['id']);
            // $model2 = StudentCourses::findOne($model['id']);
         $getStudentCourseId = StudentCourses::find()->select('id')->where(['student_id'=>$model['id']])->asArray()->one();
        // //    pr($getStudentCourseId);
     $model2 = StudentCourses::findOne($getStudentCourseId['id']);
         $model->academic_year=isset($model['academic_year'])?$model['academic_year']:'';
            $model->admission_date=isset($postData['admissionDate'])?$admissionDateWithTime:'';
            $model->admission_no=isset($model['admission_no'])?$model['admission_no']:'';
                $model->date_of_birth=isset($postData['dob'])?$dob:'';
                $model->first_name=isset($postData['firstName'])?$postData['firstName']:'';
                $model->last_name=isset($postData['lastName'])?$postData['lastName']:'';
                $model->gender=isset($postData['gender'])?$postData['gender']:'';
                $model->reference_type=isset($postData['referenceType'])?$postData['referenceType']:'';
                $model->speaking_languages=isset($postData['speakingLanguage'])?$postData['speakingLanguage']:'';
                $model->food_type=isset($postData['foodType'])?$postData['foodType']:'';
                $model->street = isset($postData['street']) ? $postData['street'] : '';
                $model->city = isset($postData['city']) ? $postData['city'] : '';
                $model->pincode = isset($postData['pincode']) ? $postData['pincode'] : '';
                $model->blood_group=isset($postData['bloodGroup'])?$postData['bloodGroup']:'';
                $model->vaccinated_status=isset($postData['vaccinatedStatus'])?$postData['vaccinatedStatus']:'';
                $model->medical_problem_status=isset($postData['medicalProblemStatus'])?$postData['medicalProblemStatus']:'';
                $model->medical_problem_description=isset($postData['medicalProblem'])?$postData['medicalProblem']:'';
                $model->father_name=isset($postData['fatherName'])?$postData['fatherName']:'';
                $model->father_contact_no=isset($postData['fcontactNo'])?$postData['fcontactNo']:'';
                $model->father_occupation=isset($postData['foccupation'])?$postData['foccupation']:'';
                $model->father_email_id=isset($postData['femail'])?$postData['femail']:'';
                $model->mother_name=isset($postData['motherName'])?$postData['motherName']:'';
                $model->mother_contact_no=isset($postData['mcontactNo'])?$postData['mcontactNo']:'';
                $model->mother_occupation=isset($postData['moccupation'])?$postData['moccupation']:'';
                $model->mother_email_id=isset($postData['memail'])?$postData['memail']:'';
                $model->emergency_contact_name=isset($postData['emergencyContactName'])?$postData['emergencyContactName']:'';
                $model->emergency_contact_no=isset($postData['emergencyContactNo'])?$postData['emergencyContactNo']:'';
                // pr($postData);
                $model->have_sibling=isset($postData['haveSibling'])?$postData['haveSibling']:'';
                $model->sibling=isset($postData['editSibling'])?$postData['editSibling']:'';
                $model->aadhar_number=$postData['aadhar_no'];
                $model->birth_certificate_number=isset($postData['birth_certificate_no'])?$postData['birth_certificate_no']:'';
               

                $model->status=$model->status;
                if ($model->save()) {
                  $studentId=$model['id'];
                  if($_FILES!=null){
                   if ($model->load($_FILES)) {
             
                    $studentUpdate=StudentMaster::find()->where(['id'=>$studentId])->one();

                $supload = UploadedFile::getInstance($model, 'student_photo');
                $fupload = UploadedFile::getInstance($model, 'father_photo');
                $mupload = UploadedFile::getInstance($model, 'mother_photo');
                $aadharupload = UploadedFile::getInstance($model, 'aadhar_document');
                $birthupload = UploadedFile::getInstance($model, 'birth_document');
              
               
                if (!empty($supload)) {
                    
                    // Define folder path
                    $basePath = 'uploads/student_photo';
                   
                        if (!file_exists($basePath)) {
                            mkdir($basePath, 0777, true);
                        }

                    $targetDir = $basePath . '/' . $studentId;
                
                    // Create folder if it doesn't exist
                    if (!is_dir($targetDir)) {
                        mkdir($targetDir, 0777, true); // recursive create with proper permission
                    }
                
                    // Build filename
                    $fileName = $supload->baseName . '_' . time() . '.' . $supload->extension;
                    $fullPath = $targetDir . '/' . $fileName;
                
                    // Save file
                    if ($supload->saveAs($fullPath)) {
                        // Save relative path in DB if needed
                        $studentUpdate->student_photo = $studentId .'/' . $fileName;
                    }
                    $studentUpdate->student_photo = isset($fileName) ? $fileName : '';
                }
                if (!empty($fupload)) {
                    
                    // Define folder path
                    $basePath = 'uploads/father_photo';
                   
                        if (!file_exists($basePath)) {
                            mkdir($basePath, 0777, true);
                        }

                    $targetDir = $basePath . '/' . $studentId;
                
                    // Create folder if it doesn't exist
                    if (!is_dir($targetDir)) {
                        mkdir($targetDir, 0777, true); // recursive create with proper permission
                    }
                
                    // Build filename
                    $fileName = $fupload->baseName . '_' . time() . '.' . $fupload->extension;
                    $fullPath = $targetDir . '/' . $fileName;
                
                    // Save file
                    if ($fupload->saveAs($fullPath)) {
                        // Save relative path in DB if needed
                        $studentUpdate->father_photo = $studentId . '/' . $fileName;
                    }
                    $studentUpdate->father_photo = isset($fileName) ? $fileName : '';
                }

                if (!empty($mupload)) {
                    
                    // Define folder path
                    $basePath = 'uploads/mother_photo';
                   
                        if (!file_exists($basePath)) {
                            mkdir($basePath, 0777, true);
                        }

                    $targetDir = $basePath . '/' . $studentId;
                
                    // Create folder if it doesn't exist
                    if (!is_dir($targetDir)) {
                        mkdir($targetDir, 0777, true); // recursive create with proper permission
                    }
                
                    // Build filename
                    $fileName = $mupload->baseName . '_' . time() . '.' . $supload->extension;
                    $fullPath = $targetDir . '/' . $fileName;
                
                    // Save file
                    if ($mupload->saveAs($fullPath)) {
                        // Save relative path in DB if needed
                        $studentUpdate->mother_photo = $studentId . '/' . $fileName;
                    }
                    $studentUpdate->mother_photo = isset($fileName) ? $fileName : '';
                }

                if (!empty($aadharupload)) {
                    
                    // Define folder path
                    $basePath = 'uploads/aadhar_document';
                    if (!file_exists($basePath)) {
                        mkdir($basePath, 0777, true);
                    }

                    $targetDir = $basePath . '/' . $studentId;
                
                    // Create folder if it doesn't exist
                    if (!is_dir($targetDir)) {
                        mkdir($targetDir, 0777, true); // recursive create with proper permission
                    }
                
                    // Build filename
                    $aafileName = $aadharupload->baseName . '_' . time() . '.' . $aadharupload->extension;
                    $fullPath = $targetDir . '/' . $aafileName;
                
                    // Save file
                    if ($aadharupload->saveAs($fullPath)) {
                        // Save relative path in DB if needed
                        $studentUpdate->aadhar_document = $studentId . '/' . $aafileName;
                    }
                    $studentUpdate->aadhar_document = isset($aafileName) ? $aafileName : '';
                }

                if (!empty($birthupload)) {
                  
                    // Define folder path
                    $basePath = 'uploads/birth_document';
                    if (!file_exists($basePath)) {
                        mkdir($basePath, 0777, true);
                    }

                    $targetDir = $basePath . '/' . $studentId;
                
                    // Create folder if it doesn't exist
                    if (!is_dir($targetDir)) {
                        mkdir($targetDir, 0777, true); // recursive create with proper permission
                    }
                
                    // Build filename
                    $bfileName = $birthupload->baseName . '_' . time() . '.' . $birthupload->extension;
                    $fullPath = $targetDir . '/' . $bfileName;
                
                    // Save file
                    if ($birthupload->saveAs($fullPath)) {
                        // Save relative path in DB if needed
                        $studentUpdate->birth_document = $studentId . '/' . $bfileName;
                    }
                    $studentUpdate->birth_document = isset($bfileName) ? $bfileName : '';
                }
                 if (!$studentUpdate->save()) {
                    pr($studentUpdate->getErrors());
                }
    
              
            }
        }
                }else{
               pr($model->getErrors());
                }
                $model2->student_id=isset($model->id)?$model->id:'';
                $model2->joining_date=isset($postData['admissionDate'])?$admissionDateWithTime:'';
                $model2->class=isset($postData['admissionFor'])?$postData['admissionFor']:'';
                $model2->section=isset($postData['section'])?$postData['section']:'';
                $model2->academic_year=isset($model['academic_year'])?$model['academic_year']:'';
               
                 try {
                    if (!$model2->save()) {
                       
                        pr($model2->getErrors());
                        $result['msg'] = "Failed to Update Student Admission Form Details";
                        $result['code'] = 401;
                        $result['response']="Failed";
                        }else{
                        $result['msg'] ="Student Admission Form Details Updated Successfully";
                        $result['code'] = 200;
                        $result['response']="Success";
                        $result['data'] = $model2;
                        }
                 
                   }catch (\Exception $e) {
                    $result['response'] = "Failed";
                    $result['code'] = 401;
                     $result['message'] = 'Unexpected Error';
                     pr($e);
                   
            
                }

       
        echo json_encode($result);
        die();

     
}
public function actionDeleteAdmission()
{
    \Yii::$app->response->format = \yii\web\Response:: FORMAT_JSON;
  
    $postData = \yii::$app->request->post();
    // pr($postData);
    $admission = Admission::deleteAll(['id'=>$postData['id']]);
        try {
            if ($admission!=0) {
                // pr($labours->getErrors());
                $result['msg'] = "Student Admission Details not Deleted";
                $result['Response'] = "failed";

            } else {
                $result['msg'] = "Student Admission Details Deleted Successfully";
                $result['Response'] = "ok";
                $result['data'] = $admission;

            }
            
        } catch (\Exception $e) {
            $result['Response'] = "failed";
            $result['message'] = 'Unexpected Error';
            pr($e);


        }
   
    echo json_encode($result);
    die();

}

public function actionContactsSearch()
{

$getLocationList = \app\models\Enquiry::find()->asArray()->all();

$temp = array_unique(array_column($getLocationList, 'contact_number'));
$unique_arr = array_intersect_key($getLocationList, $temp);

$locationList = [];
if (!empty($unique_arr)) {
    foreach ($unique_arr as $value) {
        if($value['contact_number'] !=NULL){
            $locationList[] = $value['contact_number'];
        }
        
    }
}

echo json_encode($locationList);
die();
}


public function actionEnquiryData()
    {
        $getContactNumber=$_REQUEST['contactNumber'];
    
        $getStudentDatalist=[];
    $getStudentData = \app\models\Enquiry::find()->where(['contact_number'=>$getContactNumber])
    ->orWhere(['father_contact_number' => $getContactNumber])->orWhere(['mother_contact_number' => $getContactNumber])->orWhere(['whatsapp_number' => $getContactNumber])->asArray()->one();
// pr($getStudentData);


    $getStudentDatalist['studentName']=isset($getStudentData['student_name'])? $getStudentData['student_name']:'';
    
    $getStudentDatalist['motherNumber']=isset($getStudentData['mother_contact_number'])? $getStudentData['mother_contact_number']:'';


    $getStudentDatalist['fatherName']=isset($getStudentData['father_name'])? $getStudentData['father_name']:'';

    $getStudentDatalist['motherName']=isset($getStudentData['mother_name'])? $getStudentData['mother_name']:'';
    $getStudentDatalist['f_email']=isset($getStudentData['father_email'])? $getStudentData['father_email']:'';
    $getStudentDatalist['mother_email']=isset($getStudentData['mother_email'])? $getStudentData['mother_email']:'';
    $getStudentDatalist['f_occupation']=isset($getStudentData['father_occupation'])? $getStudentData['father_occupation']:'';
    $getStudentDatalist['m_occupation']=isset($getStudentData['mother_occupation'])? $getStudentData['mother_occupation']:'';
    $getStudentDatalist['dob']=isset($getStudentData['date_of_birth'])? $getStudentData['date_of_birth']:'';
    $getStudentDatalist['admissionFor']=isset($getStudentData['admission_for'])? $getStudentData['admission_for']:'';
    $getStudentDatalist['referenceType']=isset($getStudentData['reference_type'])? $getStudentData['reference_type']:'';
   
    

    echo json_encode($getStudentDatalist);
    die();

    }


    public function actionStudentgetdata(){
       
        $getstudentlist=StudentMaster::find(['id'])->all();



    }
    


   
}

