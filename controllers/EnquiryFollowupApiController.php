<?php

namespace app\controllers;
use app\components\Helper;
use app\models\Enquiry;
use app\models\EnquiryFollowupHistory;
use yii\helpers\ArrayHelper;
use Yii;

class EnquiryFollowupApiController extends \yii\rest\Controller
{

        public function actionGetEnquiryDetails()
        {
            \Yii::$app->response->format = \yii\web\Response:: FORMAT_JSON;
             $getData = \yii::$app->request->Get();
             $getEnquiryData=Enquiry::find()->where(['!=','status',4])->andwhere(['!=','status',5])->orderBy(['id' => SORT_DESC])->asArray()->all();
             $enquiryStatus = Yii::$app->params['enquiryStatus'];
             unset($enquiryStatus[4]);
    unset($enquiryStatus[5]);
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
                     $studentsEnquiryDataList['nextFollowupDate']=isset($enquiryData['next_followup_date'])? date('d-m-Y', strtotime($enquiryData['next_followup_date'])):'';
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
   
public function actionChangeStatus()
{
    \Yii::$app->response->format = \yii\web\Response:: FORMAT_JSON;
$postData = \yii::$app->request->post();
date_default_timezone_set('Asia/Kolkata');
$now = time();
$enquiryDateWithTime = date('Y-m-d H:i:s', $now);

$nextFollowupDate=date('Y-m-d', strtotime($postData['nextFollowupDate']));
$nextFollowupDateWithTime= $nextFollowupDate.' '.date('H:i:s');
    $enquiryHistory=new EnquiryFollowupHistory();
    // pr($postData);
    $enquiryHistory->student_enquiry_id=$postData['id'];
    $enquiryHistory->follow_up_date=$enquiryDateWithTime;
$enquiryHistory->enquiry_status=isset($postData['status'])?$postData['status']:'';
$enquiryHistory->next_follow_up_date=isset($postData['nextFollowupDate'])?$nextFollowupDateWithTime:'';
$enquiryHistory->remarks=isset($postData['remarks'])? $postData['remarks']:'';

    try {
        if (!$enquiryHistory->save()) {
           
            pr($enquiryHistory->getErrors());
            $result['msg'] = "Failed to Change Student Enquiry Status.";
            $result['code'] = 401;
            $result['response']="Failed";
            }else{
            $result['msg'] ="Student Enquiry Status Changed Successfully";
            $result['code'] = 200;
            $result['response']="Success";
            $result['data'] = $enquiryHistory;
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

public function actionChangeStatusSibling()
{
    \Yii::$app->response->format = \yii\web\Response:: FORMAT_JSON;
$postData = \yii::$app->request->post();
date_default_timezone_set('Asia/Kolkata');
$now = time();
$enquiryDateWithTime = date('Y-m-d H:i:s', $now);

$nextFollowupDate=date('Y-m-d', strtotime($postData['nextFollowupDate']));
$nextFollowupDateWithTime= $nextFollowupDate.' '.date('H:i:s');
    $enquiryHistory=new EnquiryFollowupHistory();
    // pr($postData);
    $enquiryHistory->sibling_enquiry_id=$postData['sid'];
    $enquiryHistory->follow_up_date=$enquiryDateWithTime;
$enquiryHistory->enquiry_status=isset($postData['status'])?$postData['status']:'';
$enquiryHistory->next_follow_up_date=isset($postData['nextFollowupDate'])?$nextFollowupDateWithTime:'';
$enquiryHistory->remarks=isset($postData['remarks'])? $postData['remarks']:'';

    try {
        if (!$enquiryHistory->save()) {
           
            pr($enquiryHistory->getErrors());
            $result['msg'] = "Failed to Change Student Enquiry Status.";
            $result['code'] = 401;
            $result['response']="Failed";
            }else{
            $result['msg'] ="Student Enquiry Status Changed Successfully";
            $result['code'] = 200;
            $result['response']="Success";
            $result['data'] = $enquiryHistory;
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

