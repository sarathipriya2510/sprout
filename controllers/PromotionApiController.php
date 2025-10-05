<?php

namespace app\controllers;
use app\components\Helper;
use app\models\Admission;
use app\models\StudentsHistory;
use app\models\AcademicYear;
use app\models\Promotion;
use yii\helpers\ArrayHelper;
use Yii;
use yii\web\UploadedFile;

class PromotionApiController extends \yii\rest\Controller
{
        public function actionCreatePromotion()
        {
            \Yii::$app->response->format = \yii\web\Response:: FORMAT_JSON;
         
            $postData = \yii::$app->request->post();
            // pr($_FILES);
            // pr($postData);
            $studentPromotionDetails = Promotion::find()->where(['student_id'=>$postData['studentId']])->andwhere(['from_academic_year'=>$postData['prevAcademicYear']])
            ->andwhere(['to_academic_year'=>$postData['academicYear']])->andwhere(['from_class'=>$postData['prevClass']])
            ->andwhere(['to_class'=>$postData['className']])->andwhere(['from_section'=>$postData['prevSection']])
            ->andwhere(['to_section'=>$postData['section']])->asArray()->one();
            // pr($studentPromotionDetails);
            if(empty($studentPromotionDetails)){
                // pr('if');
            $model3= new Promotion();
            $model3->from_academic_year=isset($postData['prevAcademicYear'])?$postData['prevAcademicYear']:'';
            $model3->to_academic_year=isset($postData['academicYear'])?$postData['academicYear']:'';
            $model3->from_class=isset($postData['prevClass'])?$postData['prevClass']:'';
            $model3->to_class=isset($postData['className'])?$postData['className']:'';
            $model3->from_section=isset($postData['prevSection'])?$postData['prevSection']:'';
            $model3->to_section=isset($postData['section'])?$postData['section']:'';
            $model3->student_id=isset($postData['studentId'])?$postData['studentId']:'';
            if (!$model3->save()) {
                pr($model3->getErrors());
            }
            date_default_timezone_set('Asia/Kolkata');
            $currentdate= date('Y-m-d');
            $admissionDateWithTime= $currentdate.' '.date('H:i:s');
            $studentDetails = StudentsHistory::find()->where(['id'=>$postData['studentId']])->asArray()->one();
            // pr($studentDetails);
            $currentAcademicYearInfo=AcademicYear::find()->orderBy(['id' => SORT_DESC])->asArray()->one();
            $getLastRecord=StudentsHistory::find()->orderBy(['id' => SORT_DESC])->asArray()->one();
    
            //  pr($getLastRecord);
             if(!empty($getLastRecord)){
              $newAdmissionId=$getLastRecord['id']+1;
              }else{
              $newAdmissionId=1;
              }
      
              if($newAdmissionId<10) {
              $newAdmissionId="0".$newAdmissionId;
              }
              $getAdmissionLastRecord=Admission::find()->orderBy(['id' => SORT_DESC])->asArray()->one();
          
              //  pr($getAdmissionLastRecord);
               if(!empty($getAdmissionLastRecord)){
                $newRollNoId=$getAdmissionLastRecord['id']+1;
                }else{
                $newRollNoId=1;
                }
        
                if($newRollNoId<10) {
                $newRollNoId="0".$newRollNoId;
                }
              $companyInfo = \app\components\Helper::getCompanyInfo();
              $admissionCodePrefix = $companyInfo['admission_prefix'];
              //pr($admissionCodePrefix);
              $admissionNumber=$admissionCodePrefix.$newAdmissionId;
            //  pr($admissionNumber); 
             $rollNumber=substr($currentAcademicYearInfo['academic_year'],2,-5).$companyInfo['rollno_prefix'].$newRollNoId;
            //  pr($rollNumber);
            $model= new StudentMaster();
// pr($model);
$model->student_photo = isset($studentDetails['student_photo']) ? $studentDetails['student_photo'] : '';
$model->father_photo = isset($studentDetails['father_photo']) ? $studentDetails['father_photo'] : '';
$model->mother_photo = isset($studentDetails['mother_photo']) ? $studentDetails['mother_photo'] : '';
$model->guardian_photo = isset($studentDetails['guardian_photo']) ? $studentDetails['guardian_photo'] : '';
                $model->admission_date=isset($admissionDateWithTime)?$admissionDateWithTime:'';
                $model->academic_year=isset($postData['academicYear'])?$postData['academicYear']:'';
                $model->admission_no=isset($admissionNumber)?$admissionNumber:'';
                $model->roll_no=isset($rollNumber)?$rollNumber:'';
                $model->date_of_birth=isset($studentDetails['date_of_birth'])?$studentDetails['date_of_birth']:'';
                $model->first_name=isset($studentDetails['first_name'])?$studentDetails['first_name']:'';
                $model->last_name=isset($studentDetails['last_name'])?$studentDetails['last_name']:'';
                $model->class=isset($postData['className'])?$postData['className']:'';
                $model->section=isset($postData['section'])?$postData['section']:'';
                $model->nationality=isset($studentDetails['nationality'])?$studentDetails['nationality']:'';
                $model->religion=isset($studentDetails['religion'])?$studentDetails['religion']:'';
                $model->community=isset($studentDetails['community'])?$studentDetails['community']:'';
                $model->city=isset($studentDetails['city'])?$studentDetails['city']:'';
                $model->pin_no=isset($studentDetails['pin_no'])?$studentDetails['pin_no']:'';
                $model->phone_number=isset($studentDetails['phone_number'])?$studentDetails['phone_number']:'';
                $model->mother_tongue=isset($studentDetails['mother_tongue'])?$studentDetails['mother_tongue']:'';
                $model->address=isset($studentDetails['address'])?$studentDetails['address']:'';
                if(!empty($studentDetails)){
                $model->old_student=1;
                }
                $model->blood_group=isset($studentDetails['blood_group'])?$studentDetails['blood_group']:'';
                $model->vaccine_status=isset($studentDetails['vaccine_status'])?$studentDetails['vaccine_status']:'';
                $model->medical_problem=isset($studentDetails['medical_problem'])?$studentDetails['medical_problem']:'';
                $model->medical_problem_description=isset($studentDetails['medical_problem_description'])?$studentDetails['medical_problem_description']:'';
                $model->father_name=isset($studentDetails['father_name'])?$studentDetails['father_name']:'';
                $model->father_contact_no=isset($studentDetails['father_contact_no'])?$studentDetails['father_contact_no']:'';
                $model->father_occupation=isset($studentDetails['father_occupation'])?$studentDetails['father_occupation']:'';
                $model->father_email_id=isset($studentDetails['father_email_id'])?$studentDetails['father_email_id']:'';
                $model->mother_name=isset($studentDetails['mother_name'])?$studentDetails['mother_name']:'';
                $model->mother_contact_no=isset($studentDetails['mother_contact_no'])?$studentDetails['mother_contact_no']:'';
                $model->mother_occupation=isset($studentDetails['mother_occupation'])?$studentDetails['mother_occupation']:'';
                $model->mother_email_id=isset($studentDetails['mother_email_id'])?$studentDetails['mother_email_id']:'';
                $model->guardian_name=isset($studentDetails['guardian_name'])?$studentDetails['guardian_name']:'';
                $model->guardian_contact_no=isset($studentDetails['guardian_contact_no'])?$studentDetails['guardian_contact_no']:'';
                $model->guardian_occupation=isset($studentDetails['guardian_occupation'])?$studentDetails['guardian_occupation']:'';
                $model->guardian_email_id=isset($studentDetails['guardian_email_id'])?$studentDetails['guardian_email_id']:'';
                // pr($model);
                if (!$model->save()) {
                    pr($model->getErrors());
                }
                $model2= new StudentsHistory();
// pr($model);
$model2->student_photo = isset($model->student_photo) ? $model->student_photo : '';
$model2->father_photo = isset($model->father_photo) ? $model->father_photo : '';
$model2->mother_photo = isset($model->mother_photo) ? $model->mother_photo : '';
$model2->guardian_photo = isset($model->guardian_photo) ? $model->guardian_photo : '';
$model2->student_history_id=isset($model->student_history_id)?$model->student_history_id:'';
                $model2->admission_date=isset($admissionDateWithTime)?$admissionDateWithTime:'';
                $model2->admission_no=isset($admissionNumber)?$admissionNumber:'';
                $model2->roll_no=isset($rollNumber)?$rollNumber:'';
                $model2->date_of_birth=isset($studentDetails['date_of_birth'])?$studentDetails['date_of_birth']:'';
                $model2->first_name=isset($studentDetails['first_name'])?$studentDetails['first_name']:'';
                $model2->last_name=isset($studentDetails['last_name'])?$studentDetails['last_name']:'';
                $model2->class=isset($postData['className'])?$postData['className']:'';
                $model2->section=isset($postData['section'])?$postData['section']:'';
                $model2->nationality=isset($studentDetails['nationality'])?$studentDetails['nationality']:'';
                $model2->religion=isset($studentDetails['religion'])?$studentDetails['religion']:'';
                $model2->community=isset($studentDetails['community'])?$studentDetails['community']:'';
                $model2->city=isset($studentDetails['city'])?$studentDetails['city']:'';
                $model2->pin_no=isset($studentDetails['pin_no'])?$studentDetails['pin_no']:'';
                $model2->phone_number=isset($studentDetails['phone_number'])?$studentDetails['phone_number']:'';
                $model2->mother_tongue=isset($studentDetails['mother_tongue'])?$studentDetails['mother_tongue']:'';
                $model2->address=isset($studentDetails['address'])?$studentDetails['address']:'';
                if(!empty($studentDetails)){
                    $model2->old_student=1;
                    }
                if($model2->admission_no==$model->admission_no){
                $model2->status=1;
                }else{
                    $model2->status=0;
                }
                $model2->blood_group=isset($studentDetails['blood_group'])?$studentDetails['blood_group']:'';
                $model2->vaccine_status=isset($studentDetails['vaccine_status'])?$studentDetails['vaccine_status']:'';
                $model2->medical_problem=isset($studentDetails['medical_problem'])?$studentDetails['medical_problem']:'';
                $model2->medical_problem_description=isset($studentDetails['medical_problem_description'])?$studentDetails['medical_problem_description']:'';
                $model2->father_name=isset($studentDetails['father_name'])?$studentDetails['father_name']:'';
                $model2->father_contact_no=isset($studentDetails['father_contact_no'])?$studentDetails['father_contact_no']:'';
                $model2->father_occupation=isset($studentDetails['father_occupation'])?$studentDetails['father_occupation']:'';
                $model2->father_email_id=isset($studentDetails['father_email_id'])?$studentDetails['father_email_id']:'';
                $model2->mother_name=isset($studentDetails['mother_name'])?$studentDetails['mother_name']:'';
                $model2->mother_contact_no=isset($studentDetails['mother_contact_no'])?$studentDetails['mother_contact_no']:'';
                $model2->mother_occupation=isset($studentDetails['mother_occupation'])?$studentDetails['mother_occupation']:'';
                $model2->mother_email_id=isset($studentDetails['mother_email_id'])?$studentDetails['mother_email_id']:'';
                $model2->guardian_name=isset($studentDetails['guardian_name'])?$studentDetails['guardian_name']:'';
                $model2->guardian_contact_no=isset($studentDetails['guardian_contact_no'])?$studentDetails['guardian_contact_no']:'';
                $model2->guardian_occupation=isset($studentDetails['guardian_occupation'])?$studentDetails['guardian_occupation']:'';
                $model2->guardian_email_id=isset($studentDetails['guardian_email_id'])?$studentDetails['guardian_email_id']:'';
                $model2->previous_class=isset($postData['prevClass'])?$postData['prevClass']:'';
                $model2->previous_section=isset($postData['prevSection'])?$postData['prevSection']:'';
                $model2->prev_educational_academic_year=isset($postData['prevAcademicYear'])?$postData['prevAcademicYear']:'';
                $model2->educational_academic_year=isset($postData['academicYear'])?$postData['academicYear']:'';
                
                // pr($model2);
                 try {
                    if (!$model2->save()) {
                       
                        pr($model2->getErrors());
                        $result['msg'] = "Failed to Create Student Promtion Details";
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
            }else{
                // pr('else');
                $result['msg'] = "Promotion is already created for this student.";
                $result['code'] = 401;
                $result['response']="Promotion Failed";
            }
            
        echo json_encode($result);
        die();
    
        }
    
}

