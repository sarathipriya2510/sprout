<?php

namespace app\controllers;
use app\components\Helper;
use app\models\AcademicYear;
use app\models\SpecialProgramStudents;
use Symfony\Component\CssSelector\Node\Specificity;
use yii\helpers\ArrayHelper;
use Yii;
use yii\web\UploadedFile;

class SpecialProgramStudentsInformationApiController extends \yii\rest\Controller
{

        public function actionGetStudentDetails()
        {
            \Yii::$app->response->format = \yii\web\Response:: FORMAT_JSON;
             $getData = \yii::$app->request->Get();
            //  $academicYear = isset($getData['academicYear']) ? $getData['academicYear'] : '';
            $currentAcademicYearInfo=AcademicYear::find()->orderBy(['id' => SORT_DESC])->asArray()->one();
             $getAdmissionData=SpecialProgramStudents::find()->orderBy(['id' => SORT_DESC])->asArray()->all();
             
                $studentsAdmissionList=[];
                 foreach($getAdmissionData as $admissionData){
                    $studentsAdmissionDataList=[];
                     $studentsAdmissionDataList['id']=$admissionData['id'];
                     $studentsAdmissionDataList['studentName']=isset($admissionData['student_name'])?ucfirst($admissionData['student_name']):'';
                     $studentsAdmissionDataList['contactNumber']=isset($admissionData['contact_no'])?$admissionData['contact_no']:'';
                     $studentsAdmissionDataList['className']=isset($admissionData['class_id'])? \app\components\Helper::getGradeInfo($admissionData['class_id']):'';
                     $studentsAdmissionDataList['programName']=isset($admissionData['program_id'])? \app\components\Helper::getSpecialProgramName($admissionData['program_id']):'';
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
            // pr($_FILES);
            // pr($postData);
            date_default_timezone_set('Asia/Kolkata');
            $admissionDate=date('Y-m-d', strtotime($postData['admissionDate']));
            $admissionDateWithTime= $admissionDate.' '.date('H:i:s');
            $year = date('Y',strtotime($postData['admissionDate']));
            $admissionYear = substr( $year, -2);
            $dob=date('Y-m-d', strtotime($postData['dateOfBirth']));
            $currentAcademicYearInfo=AcademicYear::find()->orderBy(['id' => SORT_DESC])->asArray()->one();
            $getLastRecord=SpecialProgramStudents::find()->orderBy(['id' => SORT_DESC])->asArray()->one();
             if(!empty($getLastRecord)){
              $newAdmissionId=$getLastRecord['id']+1;
              }else{
              $newAdmissionId=1;
              }

              if($newAdmissionId<10) {
              $newAdmissionId="00".$newAdmissionId;
              }
             
              $companyInfo = \app\components\Helper::getCompanyInfo();
              $admissionCodePrefix = $companyInfo['admission_prefix'];
              $admissionNumber=$admissionYear.$admissionCodePrefix.$newAdmissionId;
            $model= new SpecialProgramStudents();
            $model->academic_year=isset($postData['academicYear'])?$postData['academicYear']:'';
                $model->admission_date=isset($postData['admissionDate'])?$admissionDateWithTime:'';
                $model->admission_no=isset($admissionNumber)?$admissionNumber:'';
                $model->student_name=isset($postData['studentName'])?$postData['studentName']:'';
                $model->gender=isset($postData['gender'])?$postData['gender']:'';
                $model->class_id=isset($postData['className'])?$postData['className']:'';
                $model->program_id=isset($postData['programName'])?$postData['programName']:'';
                $model->date_of_birth=isset($postData['dateOfBirth'])?$dob:'';
                $model->age=isset($postData['age'])?$postData['age']:'';
                $model->contact_no=isset($postData['contactNumber'])?$postData['contactNumber']:'';
                $model->check_whatsapp_no=isset($postData['checkWhatsappNumber']) ? '1' : '0';
                $model->whatsapp_no=isset($postData['whatsappNumber'])?$postData['whatsappNumber']:'';
                $model->father_name=isset($postData['fatherName'])?$postData['fatherName']:'';
                $model->mother_name=isset($postData['motherName'])?$postData['motherName']:'';
                $model->reference_type=isset($postData['referenceType'])?$postData['referenceType']:'';
                $model->status=1;
                $model->address=isset($postData['address'])?$postData['address']:'';
                $model->remarks=isset($postData['remarks'])?$postData['remarks']:'';
                 try {
                    if (!$model->save()) {
                       
                        pr($model->getErrors());
                        $result['msg'] = "Failed to Create Special Program Students Details";
                        $result['code'] = 401;
                        $result['response']="Failed";
                        }else{
                        $result['msg'] ="Special Program Students Details Created Successfully";
                        $result['code'] = 200;
                        $result['response']="Success";
                        $result['data'] = $model;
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
    
        public function actionUpdateAdmission()
        {
            \Yii::$app->response->format = \yii\web\Response:: FORMAT_JSON;
      
        $postData = \yii::$app->request->post();
        // pr($postData);
        // pr($_FILES);
        date_default_timezone_set('Asia/Kolkata');
        $admissionDate=date('Y-m-d', strtotime($postData['admissionDate']));
        $admissionDateWithTime= $admissionDate.' '.date('H:i:s');
        $dob=date('Y-m-d', strtotime($postData['dateOfBirth']));
            $model = SpecialProgramStudents::findOne($postData['id']);
            $model->academic_year=isset($model['academic_year'])?$model['academic_year']:'';
            $model->admission_date=isset($postData['admissionDate'])?$admissionDateWithTime:'';
            $model->admission_no=isset($model->admission_no)?$model->admission_no:'';
            $model->student_name=isset($postData['studentName'])?$postData['studentName']:'';
            $model->gender=isset($postData['gender'])?$postData['gender']:'';
            $model->class_id=isset($postData['className'])?$postData['className']:'';
            $model->program_id=isset($postData['programName'])?$postData['programName']:'';
            $model->date_of_birth=isset($postData['dateOfBirth'])?$dob:'';
            $model->age=isset($postData['age'])?$postData['age']:'';
            $model->contact_no=isset($postData['contactNumber'])?$postData['contactNumber']:'';
            $model->check_whatsapp_no=isset($postData['checkWhatsappNumber'])?'1':'0';
            $model->whatsapp_no=isset($postData['whatsappNumber'])?$postData['whatsappNumber']:'';
            $model->father_name=isset($postData['fatherName'])?$postData['fatherName']:'';
            $model->mother_name=isset($postData['motherName'])?$postData['motherName']:'';
            $model->reference_type=isset($postData['referenceType'])?$postData['referenceType']:'';
            $model->address=isset($postData['address'])?$postData['address']:'';
            $model->remarks=isset($postData['remarks'])?$postData['remarks']:'';
            $model->status = $model->status;
                 try {
                    if (!$model->save()) {
                       
                        pr($model->getErrors());
                        $result['msg'] = "Failed to Update Special Program Student Details";
                        $result['code'] = 401;
                        $result['response']="Failed";
                        }else{
                        $result['msg'] ="Special PRogram Students Details Updated Successfully";
                        $result['code'] = 200;
                        $result['response']="Success";
                        $result['data'] = $model;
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

}

