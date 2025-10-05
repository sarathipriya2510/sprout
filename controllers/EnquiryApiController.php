<?php

namespace app\controllers;
use app\components\Helper;
use app\models\Enquiry;
use app\models\SiblingEnquiry;
use yii\helpers\ArrayHelper;
use Yii;
use app\models\EnquiryFollowupHistory;

class EnquiryApiController extends \yii\rest\Controller
{

        public function actionGetEnquiryDetails()
        {
            \Yii::$app->response->format = \yii\web\Response:: FORMAT_JSON;
             $getData = \yii::$app->request->Get();
             $getEnquiryData=Enquiry::find()->joinwith('enquiryfollowup')->orderBy(['id' => SORT_DESC])->asArray()->all();
             $enquiryStatus = Yii::$app->params['enquiryStatus'];
                $studentsEnquiryList=[];
                 foreach($getEnquiryData as $enquiryData){
                     $studentsEnquiryDataList=[];
                     $studentsEnquiryDataList['id']=$enquiryData['id'];
                     $studentsEnquiryDataList['enquiryDate']=isset($enquiryData['enquiry_date'])? date('d-m-Y', strtotime($enquiryData['enquiry_date'])):'';
                     $studentsEnquiryDataList['studentName']=isset($enquiryData['student_name'])?ucfirst($enquiryData['student_name']):'';
                     $studentsEnquiryDataList['fatherContactNumber']=isset($enquiryData['father_contact_number'])?$enquiryData['father_contact_number']:'';
                     $studentsEnquiryDataList['motherContactNumber']=isset($enquiryData['mother_contact_number'])?$enquiryData['mother_contact_number']:'';
                     $studentsEnquiryDataList['whatsappNumber']=isset($enquiryData['whatsapp_number'])?$enquiryData['whatsapp_number']:'';
                     $studentsEnquiryDataList['courseName']=isset($enquiryData['admission_for'])? \app\components\Helper::getGradeInfo($enquiryData['admission_for']):'';
                     if($enquiryData['enquiryfollowup']!=''){
                     $studentsEnquiryDataList['status']=isset($enquiryData['enquiryfollowup']['enquiry_status'])? $enquiryStatus[$enquiryData['enquiryfollowup']['enquiry_status']]:'';
            }else{
                $studentsEnquiryDataList['status']=isset($enquiryData['status'])? $enquiryStatus[$enquiryData['status']]:'';
            }
                     $studentsEnquiryList[]=$studentsEnquiryDataList;
                 }
                 try{
                    if (!empty($studentsEnquiryList)) {
                        
                        $result['Response'] = "Success";
                        $result['code'] = 200;
                        $result['msg'] ="Get Student Admission Enquiry Details Successfully";
                        $result['data'] = $studentsEnquiryList;
                        
                    } else {
                        $result['Response'] = "Failed";
                        $result['code'] = 401;
                        $result['data'] = "No Student Admission Enquiry Records Found";
            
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
      
        public function actionCreateEnquiry()
        {
            \Yii::$app->response->format = \yii\web\Response:: FORMAT_JSON;
         
            $postData = \yii::$app->request->post();
           
            date_default_timezone_set('Asia/Kolkata');
            $enquiryDate=date('Y-m-d', strtotime($postData['enquiryDate']));
            $enquiryDateWithTime= $enquiryDate.' '.date('H:i:s');
            

            $followDate=date('Y-m-d', strtotime($postData['enquiryDate'].' +7 days'));
            $followDateWithTime= $followDate.' '.date('H:i:s');
                $enquiry= new Enquiry();
                $enquiry->enquiry_date=isset($postData['enquiryDate'])?$enquiryDateWithTime:'';
                $enquiry->enquiry_type=isset($postData['enquiryType'])? $postData['enquiryType'] :'';
                $enquiry->student_name=isset($postData['studentName'])?$postData['studentName']:'';
                $enquiry->admission_for=isset($postData['admissionFor'])? $postData['admissionFor']:'';
                $enquiry->date_of_birth= isset($postData['dob'])?date('Y-m-d', strtotime($postData['dob'])):'';
                $enquiry->age=isset($postData['age'])?$postData['age']:'';
                $enquiry->contact_number=isset($postData['contactNumber'])?$postData['contactNumber']:'';
                $enquiry->transport_need=isset($postData['transportNeed'])?$postData['transportNeed']:'';
                $enquiry->father_name=isset($postData['fatherName'])?$postData['fatherName']:'';
                $enquiry->father_contact_number=isset($postData['fatherNumber'])?$postData['fatherNumber']:'';
                $enquiry->father_email=isset($postData['fatherEmail'])?$postData['fatherEmail']:'';
                $enquiry->father_occupation=isset($postData['fatherOccupation'])?$postData['fatherOccupation']:'';
                $enquiry->mother_name=isset($postData['motherName'])?$postData['motherName']:'';
                $enquiry->mother_contact_number=isset($postData['motherNumber'])?$postData['motherNumber']:'';
                $enquiry->mother_email=isset($postData['motherEmail'])?$postData['motherEmail']:'';
                $enquiry->mother_occupation=isset($postData['motherOccupation'])?$postData['motherOccupation']:'';
                $enquiry->whatsapp_number=isset($postData['whatsappNumber'])?$postData['whatsappNumber']:'';
                $enquiry->address=isset($postData['address'])?$postData['address']:'';
                $enquiry->reference_type=isset($postData['sourceId'])?$postData['sourceId']:'';
                $enquiry->next_followup_date=$followDateWithTime;
                $enquiry->status=isset($postData['status'])?$postData['status']:'';
                $enquiry->remarks=isset($postData['remarks'])?$postData['remarks']:'';
                $enquiry->attended_by=isset($postData['attendedBy'])?$postData['attendedBy']:'';
                
            // pr($enquiry);
                 try {
                    if (!$enquiry->save()) {
                       
                        pr($enquiry->getErrors());
                        $result['msg'] = "Failed to Create Student Enquiry Details";
                        $result['code'] = 401;
                        $result['response']="Failed";
                        }else{
                        $result['msg'] ="Student Enquiry Details Created Successfully";
                        $result['code'] = 200;
                        $result['response']="Success";
                        $result['data'] = $enquiry;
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

        public function actionGetSiblingData()
        {
            \Yii::$app->response->format = \yii\web\Response:: FORMAT_JSON;
             $getData = \yii::$app->request->Get();
             $getEnquiryData=SiblingEnquiry::find()->orderBy(['id' => SORT_DESC])->asArray()->all();
             $enquiryStatus = Yii::$app->params['enquiryStatus'];
             $courseNameList= \app\components\Helper::getAllGrade();
  
    
                $studentsEnquiryList=[];
                 foreach($getEnquiryData as $enquiryData){
                     $studentsEnquiryDataList=[];
                     $studentsEnquiryDataList['id']=$enquiryData['id'];
                     $studentsEnquiryDataList['enquiryDate']=isset($enquiryData['enquiry_date'])? date('d-m-Y', strtotime($enquiryData['enquiry_date'])):'';
                     $studentsEnquiryDataList['studentName']=isset($enquiryData['student_name'])?ucfirst($enquiryData['student_name']):'';
                     $studentsEnquiryDataList['admissionFor']=isset($enquiryData['admission_for'])?$courseNameList[$enquiryData['admission_for']]:'';
                     $studentsEnquiryDataList['dob']=isset($enquiryData['dob'])? date('d-m-Y', strtotime($enquiryData['dob'])):'';
                     $studentsEnquiryDataList['age']=isset($enquiryData['age'])?$enquiryData['age']:'';
                     $studentsEnquiryDataList['nextFollowupDate']=isset($enquiryData['nextFollowupDate'])? date('d-m-Y', strtotime($enquiryData['nextFollowupDate'])):'';
                     $studentsEnquiryDataList['enquiryStatus']=isset($enquiryData['enquiry_status'])? $enquiryStatus[$enquiryData['enquiry_status']]:'';
                     $studentsEnquiryDataList['description']=isset($enquiryData['description'])? $enquiryData['description']:'';
                 
                     $studentsEnquiryList[]=$studentsEnquiryDataList;
                 }
                 try{
                    if (!empty($studentsEnquiryList)) {
                        
                        $result['Response'] = "Success";
                        $result['code'] = 200;
                        $result['msg'] ="Get Student Admission Enquiry Details Successfully";
                        $result['data'] = $studentsEnquiryList;
                        
                    } else {
                        $result['Response'] = "Failed";
                        $result['code'] = 401;
                        $result['data'] = "No Student Admission Enquiry Records Found";
            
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


        public function actionCreateSibling()
        {
            \Yii::$app->response->format = \yii\web\Response:: FORMAT_JSON;
         
            $postData = \yii::$app->request->post();
           
           $id=$postData['id'];
            date_default_timezone_set('Asia/Kolkata');
            $enquiryDate=date('Y-m-d', strtotime($postData['enquiryDate']));
            $enquiryDateWithTime= $enquiryDate.' '.date('H:i:s');
            $followDate=date('Y-m-d', strtotime($postData['followDate']));
            $followDateWithTime= $followDate.' '.date('H:i:s');
            $getStudentName=Enquiry::find()->where(['id'=>$id])->asArray()->one();
            $studentName=$getStudentName['student_name'];
                $enquiry= new SiblingEnquiry();
                $enquiry->enquiry_date=isset($postData['enquiryDate'])?$enquiryDateWithTime:'';
                $enquiry->sibling_name=$studentName;
                $enquiry->enquiry_id=$id;
                $enquiry->student_name=isset($postData['studentName'])?$postData['studentName']:'';
                $enquiry->admission_for=isset($postData['admissionFor'])? $postData['admissionFor']:'';
                $enquiry->dob= isset($postData['dob'])?date('Y-m-d', strtotime($postData['dob'])):'';
                $enquiry->age=isset($postData['age'])?$postData['age']:'';
                $enquiry->next_followup_date=isset($postData['followDate'])?$followDateWithTime:'';
                $enquiry->enquiry_status=isset($postData['status'])?$postData['status']:'';
                $enquiry->description=isset($postData['remarks'])?$postData['remarks']:'';
               
            // pr($enquiry);
                 try {
                    if (!$enquiry->save()) {
                       
                        pr($enquiry->getErrors());
                        $result['msg'] = "Failed to Create Student Enquiry Details";
                        $result['code'] = 401;
                        $result['response']="Failed";
                        }else{
                        $result['msg'] ="Student Enquiry Details Created Successfully";
                        $result['code'] = 200;
                        $result['response']="Success";
                        $result['data'] = $enquiry;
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

        public function actionUpdateSibling()
        {
            \Yii::$app->response->format = \yii\web\Response:: FORMAT_JSON;
         
            $postData = \yii::$app->request->post();
           
           $id=$postData['id'];
            date_default_timezone_set('Asia/Kolkata');
            // pr($postData);
           
            $enquiryDate=date('Y-m-d', strtotime($postData['enquiryDate']));
            $enquiryDateWithTime= $enquiryDate.' '.date('H:i:s');
            $followDate=date('Y-m-d', strtotime($postData['followDate']));
            $followDateWithTime= $followDate.' '.date('H:i:s');
         
                $enquiry= SiblingEnquiry::find()->where(['id'=>$id])->one();
                
                $enquiry->enquiry_date=isset($postData['enquiryDate'])?$enquiryDateWithTime:'';
                $enquiry->sibling_name=$enquiry->sibling_name;
                $enquiry->student_name=isset($postData['studentName'])?$postData['studentName']:'';
                $enquiry->admission_for=isset($postData['admissionFor'])? $postData['admissionFor']:'';
                $enquiry->dob= isset($postData['dob'])?date('Y-m-d', strtotime($postData['dob'])):'';
                $enquiry->age=isset($postData['age'])?$postData['age']:'';
                $enquiry->next_followup_date=isset($postData['followDate'])?$followDateWithTime:'';
                $enquiry->enquiry_status=isset($postData['status'])?$postData['status']:'';
                $enquiry->description=isset($postData['remarks'])?$postData['remarks']:'';
               
            // pr($enquiry);
                 try {
                    if (!$enquiry->save()) {
                       
                        pr($enquiry->getErrors());
                        $result['msg'] = "Failed to Create Student Enquiry Details";
                        $result['code'] = 401;
                        $result['response']="Failed";
                        }else{
                        $result['msg'] ="Student Enquiry Details Created Successfully";
                        $result['code'] = 200;
                        $result['response']="Success";
                        $result['data'] = $enquiry;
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
        public function actionCreateEnquiryWeb()
        {
            \Yii::$app->response->format = \yii\web\Response:: FORMAT_JSON;
         
            $postData = \yii::$app->request->post();
            // pr($postData);
            date_default_timezone_set('Asia/Kolkata');
            $enquiryDate=date('Y-m-d', strtotime($postData['enquiryDate']));
            $enquiryDateWithTime= $enquiryDate.' '.date('H:i:s');
           
                $enquiry= new Enquiry();
                $enquiry->enquiry_date=isset($postData['enquiryDate'])?$enquiryDateWithTime:'';
                $enquiry->enquiry_type=2;
                $enquiry->student_name=isset($postData['studentName'])?$postData['studentName']:'';
                $enquiry->admission_for=isset($postData['admissionFor'])? $postData['admissionFor']:'';
                $enquiry->date_of_birth= isset($postData['dob'])?date('Y-m-d', strtotime($postData['dob'])):'';
                $enquiry->age=isset($postData['age'])?$postData['age']:'';
                $enquiry->transport_need=isset($postData['transportNeed'])?$postData['transportNeed']:'';
                $enquiry->father_name=isset($postData['fatherName'])?$postData['fatherName']:'';
                $enquiry->father_contact_number=isset($postData['fatherNumber'])?$postData['fatherNumber']:'';
                $enquiry->father_email=isset($postData['fatherEmail'])?$postData['fatherEmail']:'';
                $enquiry->father_occupation=isset($postData['fatherOccupation'])?$postData['fatherOccupation']:'';
                $enquiry->mother_name=isset($postData['motherName'])?$postData['motherName']:'';
                $enquiry->mother_contact_number=isset($postData['motherNumber'])?$postData['motherNumber']:'';
                $enquiry->mother_email=isset($postData['motherEmail'])?$postData['motherEmail']:'';
                $enquiry->mother_occupation=isset($postData['motherOccupation'])?$postData['motherOccupation']:'';
                $enquiry->whatsapp_number=isset($postData['whatsappNumber'])?$postData['whatsappNumber']:'';
                $enquiry->address=isset($postData['address'])?$postData['address']:'';
                $enquiry->reference_type=isset($postData['sourceId'])?$postData['sourceId']:'';
                $enquiry->next_followup_date=isset($postData['enquiryDate'])?$enquiryDateWithTime:'';
                $enquiry->status=1;
               
               
                 try {
                    if (!$enquiry->save()) {
                       
                        pr($enquiry->getErrors());
                        $result['msg'] = "Failed to Create Student Enquiry Details";
                        $result['code'] = 401;
                        $result['response']="Failed";
                        }else{
                        $result['msg'] ="Student Enquiry Details Created Successfully";
                        $result['code'] = 200;
                        $result['response']="Success";
                        $result['data'] = $enquiry;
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

    
        public function actionUpdateEnquiry()
        {
            \Yii::$app->response->format = \yii\web\Response:: FORMAT_JSON;
      
        $postData = \yii::$app->request->post();
        // pr($postData);
        date_default_timezone_set('Asia/Kolkata');
        $enquiryDate=date('Y-m-d', strtotime($postData['enquiryDate']));
        $enquiryDateWithTime= $enquiryDate.' '.date('H:i:s');
       
            $enquiry = Enquiry::find()->Where(['id' => $postData['id']])->one();
            $enquiry->enquiry_type=isset($postData['enquiryType'])?$postData['enquiryType']:'';
            $enquiry->enquiry_date=isset($postData['enquiryDate'])?$enquiryDateWithTime:'';
            $enquiry->student_name=isset($postData['studentName'])?$postData['studentName']:'';
            $enquiry->admission_for=isset($postData['admissionFor'])? $postData['admissionFor']:'';
            if($postData['dob']!=''){
            $enquiry->date_of_birth= date('Y-m-d', strtotime($postData['dob']));
            }
            $enquiry->age=isset($postData['age'])?$postData['age']:'';
            $enquiry->transport_need=isset($postData['transportNeed'])?$postData['transportNeed']:'';
            $enquiry->father_name=isset($postData['fatherName'])?$postData['fatherName']:'';
            $enquiry->father_contact_number=isset($postData['fatherNumber'])?$postData['fatherNumber']:'';
            $enquiry->father_email=isset($postData['fatherEmail'])?$postData['fatherEmail']:'';
            $enquiry->father_occupation=isset($postData['fatherOccupation'])?$postData['fatherOccupation']:'';
            $enquiry->mother_name=isset($postData['motherName'])?$postData['motherName']:'';
            $enquiry->contact_number=isset($postData['contactNumber'])?$postData['contactNumber']:'';
            $enquiry->mother_contact_number=isset($postData['motherNumber'])?$postData['motherNumber']:'';
            $enquiry->mother_email=isset($postData['motherEmail'])?$postData['motherEmail']:'';
            $enquiry->mother_occupation=isset($postData['motherOccupation'])?$postData['motherOccupation']:'';
            $enquiry->whatsapp_number=isset($postData['whatsappNumber'])?$postData['whatsappNumber']:'';
            $enquiry->address=isset($postData['address'])?$postData['address']:'';
            $enquiry->reference_type=isset($postData['sourceId'])?$postData['sourceId']:'';
           
            $enquiry->remarks=isset($postData['remarks'])?$postData['remarks']:'';
            $enquiry->attended_by=isset($postData['attendedBy'])?$postData['attendedBy']:'';
            try {
                if (!$enquiry->save()) {
                   
                    pr($enquiry->getErrors());
                    $result['msg'] = "Failed to Update Student Enquiry Details";
                    $result['code'] = 401;
                    $result['response']="Failed";
                    }else{
                    $result['msg'] ="Student Enquiry Details Updated Successfully";
                    $result['code'] = 200;
                    $result['response']="Success";
                    $result['data'] = $enquiry;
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
public function actionDeleteEnquiry()
{
    \Yii::$app->response->format = \yii\web\Response:: FORMAT_JSON;
  
    $postData = \yii::$app->request->post();
    // pr($postData);
    $enquiry = Enquiry::deleteAll(['id'=>$postData['id']]);
        try {
            if ($enquiry!=0) {
                // pr($labours->getErrors());
                $result['msg'] = "Student Admission Enquiry Details not Deleted";
                $result['Response'] = "failed";

            } else {
                $result['msg'] = "Student Admission Enquiry Details Deleted Successfully";
                $result['Response'] = "ok";
                $result['data'] = $enquiry;

            }

        } catch (\Exception $e) {
            $result['Response'] = "failed";
            $result['message'] = 'Unexpected Error';
            pr($e);


        }
   
    echo json_encode($result);
    die();

}

}

