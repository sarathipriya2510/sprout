<?php

namespace app\controllers;

use Yii;
use yii\web\NotFoundHttpException;
use yii\helpers\ArrayHelper;
use app\models\Enquiry;
use app\models\StudentMaster;
use app\models\StudentCourses;
use app\models\EnquiryFollowupHistory;
use yii\helpers\Url;
use app\components\MenuHelper;
use app\components\Helper;
use app\models\SiblingEnquiry;
use DateTime;

/**
 * EquipmentGroupController implements the CRUD actions for EquipmentGroup model.
 */
class EnquiryFollowupController extends BaseController 
{
  // public function actionIndex()
  // {
  //   $route = $this->route;
  //   $actionList = MenuHelper::getActionHelper($route);
  //   $visibleList = MenuHelper::getActionVisibleHelper($route);
  //   $studentName = isset($_REQUEST['studentName']) ? trim($_REQUEST['studentName']) : '';

  //   $getData = Enquiry::find()->joinwith('enquiryfollowup')->andwhere(['like', 'students_enquiry.student_name', $studentName])->orderby(['id' => SORT_DESC])->asArray()->all();
  // //  pr($getData);
  //   $domainUrl = Yii::$app->params['domain_url'];
  //   $enquiryStatus = Yii::$app->params['enquiryStatus'];
  //   $currentDate = date('d-m-Y');
  //   date_default_timezone_set('Asia/Kolkata');
  //   $getStartDate = date('Y-m-d', strtotime($currentDate));
  //   $getStartDateWithTime = $getStartDate . ' ' . date('00:00:00');
  //   $getEndDate = date('Y-m-d', strtotime($currentDate));
  //   $getEndDateWithTime = $getEndDate . ' ' . date('23:59:59');
  //   $startDate = $getStartDateWithTime;
  //   $endDate = $getEndDateWithTime;
  
  //   return $this->render('index', [
  //     'domainUrl' => $domainUrl,
  //     'actionList' => $actionList,
  //     'visibleList' => $visibleList, 
  //     'getData' => $getData,
  //     'enquiryStatus'=>$enquiryStatus,
  //     'startDate'=>$startDate,
  //     'endDate'=>$endDate,
  //     'studentName'=>$studentName,
  //   ]);
  // }


  public function actionIndex()
  {
    $route = $this->route;
    $actionList = MenuHelper::getActionHelper($route);
    $visibleList = MenuHelper::getActionVisibleHelper($route);
    $currentDate = date('d-m-Y');
    date_default_timezone_set('Asia/Kolkata');
    $getStartDate = date('Y-m-d', strtotime($currentDate));
    $getStartDateWithTime = $getStartDate . ' ' . date('00:00:00');
    $getEndDate = date('Y-m-d', strtotime($currentDate));
    $getEndDateWithTime = $getEndDate . ' ' . date('23:59:59');
    $startDate = $getStartDateWithTime;
    $endDate = $getEndDateWithTime;
    $schoolCode = Helper::getSchoolCode();
    $studentName = isset($_REQUEST['studentName']) ? trim($_REQUEST['studentName']) : '';
    // $enquiryInfo = Enquiry::find()->joinwith('enquiryfollowup')->where(['OR',[$schoolCode.'students_enquiry.status'=>1],[$schoolCode.'students_enquiry.status'=>2],[$schoolCode.'students_enquiry.status'=>3],[$schoolCode.'students_enquiry.status'=>6]])
    // ->andwhere(['!=', $schoolCode.'students_enquiry.enquiry_type',2])->orderby(['enquiry_date' => SORT_DESC])->andwhere(['like', $schoolCode.'students_enquiry.student_name', $studentName])->asArray()->all();
    // $siblingsInfo = SiblingEnquiry::find()->joinwith('enquiry')->joinwith('enquiryfollowup')->where(['OR',[$schoolCode.'sibling_enquiry.enquiry_status'=>1],[$schoolCode.'sibling_enquiry.enquiry_status'=>2],[$schoolCode.'sibling_enquiry.enquiry_status'=>3],[$schoolCode.'sibling_enquiry.enquiry_status'=>6]])
    // ->orderby(['enquiry_date' => SORT_DESC])->andwhere(['like', $schoolCode.'students_enquiry.student_name', $studentName])->asArray()->all();
    // pr($siblingsInfo);
    $enquiryInfo = Enquiry::find()
    ->joinWith('enquiryfollowup')
    ->where(['not in', $schoolCode . 'students_enquiry.status', [4, 5]])
    ->asArray()
    ->andwhere(['like', $schoolCode.'students_enquiry.student_name', $studentName])
    ->all();
    $siblingsInfo = SiblingEnquiry::find()
    ->joinWith(['enquiry', 'enquiryfollowup'])
    ->where(['not in', $schoolCode.'sibling_enquiry.enquiry_status', [4, 5]])
    ->andwhere(['like', $schoolCode.'students_enquiry.student_name', $studentName])
    ->asArray()
    ->all();
    // pr($siblingsInfo);
    $domainUrl = Yii::$app->params['domain_url'];
    $enquiryStatus = Yii::$app->params['enquiryStatus'];
    
    $enquiryDetails = [];
    foreach ($enquiryInfo as $key => $enquiryData) { 
        $currentFollowupInfo = EnquiryFollowupHistory::find()->where(['student_enquiry_id'=>$enquiryData['id']])
        ->orderBy(['id' => SORT_DESC])->asArray()->one();
        
        $temp['id'] = isset($enquiryData['id']) ? $enquiryData['id'] : '';
        $temp['enquiryDate'] = isset($enquiryData['enquiry_date']) ? date('d-m-Y', strtotime($enquiryData['enquiry_date'])) : '';
        $temp['studentName'] = isset($enquiryData['student_name']) ? $enquiryData['student_name'] : '';
        $temp['contactNumber'] = isset($enquiryData['contact_number']) ? $enquiryData['contact_number'] : '';
        $temp['whatsappNumber'] = isset($enquiryData['whatsapp_number']) ? $enquiryData['whatsapp_number'] : '';
        $temp['admissionFor'] = isset($enquiryData['admission_for']) ? \app\components\Helper::getGradeInfo($enquiryData['admission_for']): '';
        
        if(empty($currentFollowupInfo)) {
          // pr("dd");
            $currentdate= date('y-m-d');
            // Handle invalid next_follow_up_date
            $duedate = isset($enquiryData['next_followup_date']) ? Yii::$app->formatter->asDate($enquiryData['next_followup_date'], 'php:Y-m-d') : '';
            
            if (strtotime($duedate) === false || $duedate === '<span class="not-set">(not set)</span>') {
                $duedate = $currentdate; // Default to current date if invalid
            }
    
            $date1 = new DateTime($currentdate);
            $date2 = new DateTime($duedate);
            $diffdate = $date1->diff($date2);
            $day = ($diffdate->format('%a') > 1) ? $diffdate->format('%a') . " days" : $diffdate->format('%a') . " day";
            // pr1($enquiryData['']);
            // pr($enquiryStatus);
            $temp['enquiryStatus'] = isset($enquiryData['status']) ? $enquiryStatus[$enquiryData['status']] : '-';
            $temp['enquiryStatusId'] = isset($enquiryData['status']) ? $enquiryData['status'] : '';
            
            if (!empty($enquiryData['next_followup_date']) && (strtotime($enquiryData['next_followup_date']) < strtotime('now'))) {
                if ($day == '0 day') {
                    $temp['nextFollowUpDate'] = date('d-m-Y', strtotime($enquiryData['next_followup_date'])) . ' <span style="color:#104ce7;font-size:10px;font-weight:bold;">Today is follow-up date</span>';
                } else {
                    $temp['nextFollowUpDate'] = date('d-m-Y', strtotime($enquiryData['next_followup_date'])) . ' <span style="color:#FF0000;font-size:10px;font-weight:bold;">Overdue on ' . $day . '</span>';
                }
            } else {
                $temp['nextFollowUpDate'] = isset($enquiryData['next_followup_date']) ? date('d-m-Y', strtotime($enquiryData['next_followup_date'])) : '-';
            }
        } else {
          // pr("else");
            $currentdate = date('y-m-d');
            $duedate = Yii::$app->formatter->asDate($currentFollowupInfo['next_follow_up_date'], 'php:Y-m-d');
            
            if (strtotime($duedate) === false || $duedate === '<span class="not-set">(not set)</span>') {
                $duedate = $currentdate; // Default to current date if invalid
            }
    
            $date1 = new DateTime($currentdate);
            $date2 = new DateTime($duedate);
            $diffdate = $date1->diff($date2);
            $day = ($diffdate->format('%a') > 1) ? $diffdate->format('%a') . " days" : $diffdate->format('%a') . " day";
            // pr($currentFollowupInfo);
            $temp['enquiryStatus'] = isset($currentFollowupInfo['enquiry_status']) ? $enquiryStatus[$currentFollowupInfo['enquiry_status']] : '';
            $temp['enquiryStatusId'] = isset($currentFollowupInfo['enquiry_status']) ? $currentFollowupInfo['enquiry_status'] : '-';
            
            if (!empty($currentFollowupInfo['next_follow_up_date']) && (strtotime($currentFollowupInfo['next_follow_up_date']) < strtotime('now'))) {
                if ($day == '0 day') {
                    if ($currentFollowupInfo['enquiry_status'] == 4) {
                        $temp['nextFollowUpDate'] = '-';
                    } else {
                        $temp['nextFollowUpDate'] = date('d-m-Y', strtotime($currentFollowupInfo['next_follow_up_date'])) . ' <span style="color:#104ce7;font-size:10px;font-weight:bold;">Today is follow-up date</span>';
                    }
                } else {
                    if ($currentFollowupInfo['enquiry_status'] == 4) {
                        $temp['nextFollowUpDate'] = '-';
                    } else {
                        $temp['nextFollowUpDate'] = date('d-m-Y', strtotime($currentFollowupInfo['next_follow_up_date'])) . ' <span style="color:#FF0000;font-size:10px;font-weight:bold;">Overdue on ' . $day . '</span>';
                    }
                }
            } else {
                if ($currentFollowupInfo['enquiry_status'] == 4) {
                    $temp['nextFollowUpDate'] = '-';
                } else {
                    $temp['nextFollowUpDate'] = isset($currentFollowupInfo['next_follow_up_date']) ? date('d-m-Y', strtotime($currentFollowupInfo['next_follow_up_date'])) : '';
                }
            }
        }
        
        $enquiryDetails[] = $temp;
    }
    
    // Process siblings info
    $siblingsDetails = [];
    foreach ($siblingsInfo as $key1 => $siblingsData) { 
     
        $siblingsCurrentFollowupInfo = EnquiryFollowupHistory::find()->where(['sibling_enquiry_id' => $siblingsData['id']])
        ->orderBy(['id' => SORT_DESC])->asArray()->one();
        // pr($siblingsData);
        $temp1['siblingId'] = isset($siblingsData['id']) ? $siblingsData['id'] : '';
        $temp1['enquiryDate'] = isset($siblingsData['enquiry_date']) ? date('d-m-Y', strtotime($siblingsData['enquiry_date'])) : '';
        $temp1['studentName'] = isset($siblingsData['student_name']) ? $siblingsData['student_name'] : '';
        $temp1['admissionFor'] = isset($siblingsData['admission_for']) ? \app\components\Helper::getGradeInfo($siblingsData['admission_for']) : '';
        $temp1['contactNumber'] = isset($siblingsData['enquiry']['contact_number']) ? $siblingsData['enquiry']['contact_number'] : '';
        $temp1['whatsappNumber'] = isset($siblingsData['enquiry']['whatsapp_number']) ? $siblingsData['enquiry']['whatsapp_number'] : '';
        if(empty($siblingsCurrentFollowupInfo)) {
          // pr("dd");
            $currentdate= date('y-m-d');
            // Handle invalid next_follow_up_date
            $duedate = isset($siblingsData['next_followup_date']) ? Yii::$app->formatter->asDate($siblingsData['next_followup_date'], 'php:Y-m-d') : '';
            
            if (strtotime($duedate) === false || $duedate === '<span class="not-set">(not set)</span>') {
                $duedate = $currentdate; // Default to current date if invalid
            }
    
            $date1 = new DateTime($currentdate);
            $date2 = new DateTime($duedate);
            $diffdate = $date1->diff($date2);
            $day = ($diffdate->format('%a') > 1) ? $diffdate->format('%a') . " days" : $diffdate->format('%a') . " day";
            // pr1($enquiryData['']);
            // pr($siblingsData);
            $temp1['enquiryStatus'] = isset($siblingsData['enquiry_status']) ? $enquiryStatus[$siblingsData['enquiry_status']] : '-';
            $temp1['enquiryStatusId'] = isset($siblingsData['enquiry_status']) ? $siblingsData['enquiry_status'] : '';
            
            if (!empty($enquiryData['next_followup_date']) && (strtotime($siblingsData['next_followup_date']) < strtotime('now'))) {
                if ($day == '0 day') {
                    $temp1['nextFollowUpDate'] = date('d-m-Y', strtotime($siblingsData['next_followup_date'])) . ' <span style="color:#104ce7;font-size:10px;font-weight:bold;">Today is follow-up date</span>';
                } else {
                    $temp1['nextFollowUpDate'] = date('d-m-Y', strtotime($siblingsData['next_followup_date'])) . ' <span style="color:#FF0000;font-size:10px;font-weight:bold;">Overdue on ' . $day . '</span>';
                }
            } else {
                $temp1['nextFollowUpDate'] = isset($siblingsData['next_followup_date']) ? date('d-m-Y', strtotime($siblingsData['next_followup_date'])) : '';
            }
        } else {
          // pr("else");
            $currentdate = date('y-m-d');
            $duedate = Yii::$app->formatter->asDate($siblingsCurrentFollowupInfo['next_follow_up_date'], 'php:Y-m-d');
            
            if (strtotime($duedate) === false || $duedate === '<span class="not-set">(not set)</span>') {
                $duedate = $currentdate; // Default to current date if invalid
            }
    
            $date1 = new DateTime($currentdate);
            $date2 = new DateTime($duedate);
            $diffdate = $date1->diff($date2);
            $day = ($diffdate->format('%a') > 1) ? $diffdate->format('%a') . " days" : $diffdate->format('%a') . " day";
            // pr($currentFollowupInfo);
            $temp1['enquiryStatus'] = isset($siblingsCurrentFollowupInfo['enquiry_status']) ? $enquiryStatus[$siblingsCurrentFollowupInfo['enquiry_status']] : '';
            $temp1['enquiryStatusId'] = isset($siblingsCurrentFollowupInfo['enquiry_status']) ? $siblingsCurrentFollowupInfo['enquiry_status'] : '-';
            
            if (!empty($siblingsCurrentFollowupInfo['next_follow_up_date']) && (strtotime($siblingsCurrentFollowupInfo['next_follow_up_date']) < strtotime('now'))) {
                if ($day == '0 day') {
                    if ($siblingsCurrentFollowupInfo['enquiry_status'] == 4) {
                        $temp1['nextFollowUpDate'] = '-';
                    } else {
                        $temp1['nextFollowUpDate'] = date('d-m-Y', strtotime($siblingsCurrentFollowupInfo['next_follow_up_date'])) . ' <span style="color:#104ce7;font-size:10px;font-weight:bold;">Today is follow-up date</span>';
                    }
                } else {
                    if ($siblingsCurrentFollowupInfo['enquiry_status'] == 4) {
                        $temp1['nextFollowUpDate'] = '-';
                    } else {
                        $temp1['nextFollowUpDate'] = date('d-m-Y', strtotime($siblingsCurrentFollowupInfo['next_follow_up_date'])) . ' <span style="color:#FF0000;font-size:10px;font-weight:bold;">Overdue on ' . $day . '</span>';
                    }
                }
            } else {
                if ($siblingsCurrentFollowupInfo['enquiry_status'] == 4) {
                    $temp1['nextFollowUpDate'] = '-';
                } else {
                    $temp1['nextFollowUpDate'] = isset($siblingsCurrentFollowupInfo['next_follow_up_date']) ? date('d-m-Y', strtotime($siblingsCurrentFollowupInfo['next_follow_up_date'])) : '';
                }
            }
        }
        $siblingsDetails[]=$temp1;
        // Same logic for siblings as above
        // Your processing for siblings here
    }
    // pr($enquiryDetails);
    // pr($siblingsDetails);
    $enquiryFollowupInfo = array_merge($enquiryDetails, $siblingsDetails);
    // pr($enquiryFollowupInfo);
    $filteredData = array_filter($enquiryFollowupInfo, function ($item) {
        return $item['enquiryStatusId'] != 5 && $item['enquiryStatusId'] != 4;
    });
    
$totalFollowupCount=count($filteredData);
    return $this->render('index', [
   'domainUrl' => $domainUrl,
      'actionList' => $actionList,
      'visibleList' => $visibleList, 
      'enquiryInfo' => $enquiryInfo,
      'siblingsInfo' => $siblingsInfo,
      'enquiryStatus'=>$enquiryStatus,
      'startDate'=>$startDate,
      'endDate'=>$endDate,
      'enquiryFollowupInfo'=>$filteredData,
      'studentName'=>$studentName,
      'totalFollowupCount'=>$totalFollowupCount
    ]);
  }

  public function actionUpdate()
  {
    // pr($_REQUEST);
    $id = $_REQUEST['id'];
  $model = $this->findModel($id);
  $courseNames = json_decode($model['admission_for']);
        $domainUrl = Yii::$app->params['domain_url'];
        $courseNameList= \app\components\Helper::getAllGrade();
    $referenceTypeList= \app\components\Helper::getAllReferenceType();
    $enquiryStatus = Yii::$app->params['enquiryStatus'];
          return $this->renderAjax('update', [
               'model' => $model,
               'id'=>$id,
              'domainUrl'=>$domainUrl,
              'courseNameList' => $courseNameList,
              'referenceTypeList' => $referenceTypeList,
              'enquiryStatus'=>$enquiryStatus,
              'courseNames'=>$courseNames,
    ]);
  }

//   public function actionHistory($id=null)
//     {
//       $enquiryDetails = [];
//       $status=Yii::$app->params['enquiryStatus'];
//       if (!empty($_REQUEST['id'])) {
//         $enquiryId = $_REQUEST['id'];
//         $model = Enquiry::find()->where(['id'=>$enquiryId])->asArray()->one();
//         $enquiryFollowUpHistoryInfo = EnquiryFollowupHistory::find()->where(['student_enquiry_id'=>$enquiryId])->orderBy(['id'=>SORT_ASC])->asArray()->all();
//         $enquiryData['remarks']=isset($model['remarks'])? ucfirst($model['remarks']):'';
//         $enquiryData['status']=isset($model['status'])? $status[$model['status']]:'';
      
//     } else {
//         $enquiryId = $_REQUEST['sid'];
//         $model = SiblingEnquiry::find()->where(['id'=>$enquiryId])->asArray()->one();
//         $enquiryFollowUpHistoryInfo = EnquiryFollowupHistory::find()->where(['sibling_enquiry_id'=>$enquiryId])->orderBy(['id'=>SORT_ASC])->asArray()->all();
//         $enquiryData['remarks']=isset($model['description'])? ucfirst($model['description']):'';
//         $enquiryData['status']=isset($model['enquiry_status'])? $status[$model['enquiry_status']]:'';
      
//     }
//       $domainUrl=Yii::$app->params['domain_url'];
     
// // pr($model);       
//      //  pr($statusHistoryInfo);
//       $domainUrl=Yii::$app->params['domain_url'];
     
//       $usersList = Helper::getAlluserList();
//       // pr($usersList);
     
//       $enquiryData['followUpdate']=isset($model['enquiry_date'])? date('d-m-Y', strtotime($model['enquiry_date'])):'';
//         $enquiryData['nextFollowUpdate']=isset($model['next_followup_date'])? date('d-m-Y', strtotime($model['next_followup_date'])):'';
       
//         if (isset($usersList[$model['created_by']])) {
//   $enquiryData['userName']=isset($model['created_by'])? $usersList[$model['created_by']]:'';
// } else {
//   $enquiryData['userName']='This user not found in the Database ';
// }

//         $enquiryDetails[]=$enquiryData;  
 
//       $followupHistoryDataContainer=[];
//       foreach ($enquiryFollowUpHistoryInfo as $followupHistory) {
//         $followupHistoryData = [];
//         $followupHistoryData['followUpdate']=isset($followupHistory['follow_up_date'])? date('d-m-Y', strtotime($followupHistory['follow_up_date'])):'';
//         $followupHistoryData['nextFollowUpdate']=isset($followupHistory['next_follow_up_date'])? date('d-m-Y', strtotime($followupHistory['next_follow_up_date'])):'';
//         $followupHistoryData['status']=isset($followupHistory['enquiry_status'])? $status[$followupHistory['enquiry_status']]:'';
//         $followupHistoryData['remarks']=isset($followupHistory['remarks'])? ucfirst($followupHistory['remarks']):'';
       
//         if (isset($usersList[$followupHistory['created_by']])) {
//           $followupHistoryData['userName']=isset($followupHistory['created_by'])? $usersList[$followupHistory['created_by']]:'';
//         } else {
//           $followupHistoryData['userName']='This user not found in the Database ';
//         }


//         $followupHistoryDataContainer[]=$followupHistoryData;  
 
//       }
//       $enquiryDataContainer = array_merge($enquiryDetails,$followupHistoryDataContainer);
//       // pr($enquiryDataContainer);
//       usort($enquiryDataContainer, function ($a, $b) {
//         // Convert dates to timestamps for comparison
//         $dateA = strtotime($a['followUpdate']);
//         $dateB = strtotime($b['followUpdate']);
//         return $dateB <=> $dateA; // Sort in descending order
//     });

//       return $this->render('followup_history', [
//         'domainUrl'=>$domainUrl,
//         'enquiryId' => $enquiryId,
//         'enquiryDataContainer'=>$enquiryDataContainer,
//         'model'=>$model
//       ]);
//     }

public function actionHistory($id = null)
{
    $statusList = Yii::$app->params['enquiryStatus'];
    $domainUrl = Yii::$app->params['domain_url'];
    $usersList = Helper::getAlluserList();

    $enquiryDetails = [];
    $followupHistoryDataContainer = [];
    $model = [];
    $enquiryData = [];

    if (!empty($_REQUEST['id'])) {
        // Main Enquiry
        $enquiryId = $_REQUEST['id'];
        $model = Enquiry::find()->where(['id' => $enquiryId])->asArray()->one();
        $followups = EnquiryFollowupHistory::find()->where(['student_enquiry_id' => $enquiryId])->orderBy(['id' => SORT_ASC])->asArray()->all();

        $enquiryData['remarks'] = ucfirst($model['remarks'] ?? '');
        $enquiryData['status'] = $statusList[$model['status']] ?? '';
    } else {
        // Sibling Enquiry
        $siblingId = $_REQUEST['sid'];
        $model = SiblingEnquiry::find()->where(['id' => $siblingId])->asArray()->one();
        $followups = EnquiryFollowupHistory::find()->where(['sibling_enquiry_id' => $siblingId])->orderBy(['id' => SORT_ASC])->asArray()->all();

        $enquiryData['remarks'] = ucfirst($model['description'] ?? '');
        $enquiryData['status'] = $statusList[$model['enquiry_status']] ?? '';
    }

    // Common Data
    $enquiryData['followUpdate'] = !empty($model['enquiry_date']) ? date('d-m-Y', strtotime($model['enquiry_date'])) : '';
    $enquiryData['nextFollowUpdate'] = !empty($model['next_followup_date']) ? date('d-m-Y', strtotime($model['next_followup_date'])) : '';
    $enquiryData['userName'] = $usersList[$model['created_by']] ?? 'This user not found in the Database';
    $enquiryDetails[] = $enquiryData;

    // Follow-up History Loop
    foreach ($followups as $followup) {
        $followupData = [
            'followUpdate' => !empty($followup['follow_up_date']) ? date('d-m-Y', strtotime($followup['follow_up_date'])) : '',
            'nextFollowUpdate' => !empty($followup['next_follow_up_date']) ? date('d-m-Y', strtotime($followup['next_follow_up_date'])) : '',
            'status' => $statusList[$followup['enquiry_status']] ?? '',
            'remarks' => ucfirst($followup['remarks'] ?? ''),
            'userName' => $usersList[$followup['created_by']] ?? 'This user not found in the Database',
        ];
        $followupHistoryDataContainer[] = $followupData;
    }

    // Merge and Sort
    $enquiryDataContainer = array_merge($enquiryDetails, $followupHistoryDataContainer);
    usort($enquiryDataContainer, function ($a, $b) {
        return strtotime($b['followUpdate']) <=> strtotime($a['followUpdate']);
    });

    return $this->render('followup_history', [
        'domainUrl' => $domainUrl,
       'enquiryId' => $enquiryId ?? null,
       'siblingId' => $siblingId ?? null,
        'enquiryDataContainer' => $enquiryDataContainer,
        'model' => $model
    ]);
}



  protected function findModel($id)
  {
      if (($model = Enquiry::findOne($id)) !== null) {
          return $model;
      } else {
          throw new NotFoundHttpException('The requested page does not exist.');
      }
  }

  public function actionUpdateStatus($id)
  {
    // pr($_REQUEST);
      $schoolCode = Helper::getSchoolCode();
    $domainUrl = Yii::$app->params['domain_url'];
    $model = Enquiry::find()->joinwith('enquiryfollowup')->where([$schoolCode.'students_enquiry.id'=>$id])->asArray()->one();
    $courseNameList= \app\components\Helper::getAllGrade();
    $referenceTypeList= \app\components\Helper::getAllReferenceType();
    $enquiryStatus = Yii::$app->params['enquiryStatus'];
    $courseNames = json_decode($model['admission_for']);
   $checkfollowupdata=EnquiryFollowupHistory::find()->where(['student_enquiry_id'=>$id])->orderBy(['updated_on'=>SORT_DESC])->asArray()->one();
  //  pr($checkfollowupdata);
  if(empty($checkfollowupdata)){
    $nextFollowupdate=$model['next_followup_date'];
  }else{
    $nextFollowupdate=$checkfollowupdata['next_follow_up_date'];
  }
  // pr($model);
    return $this->renderAjax(
      'update',
      [
        'id'=>$id,
        'domainUrl' => $domainUrl,
        'model' => $model,
        'courseNameList' => $courseNameList,
              'referenceTypeList' => $referenceTypeList,
              'enquiryStatus'=>$enquiryStatus,
              'courseNames'=>$courseNames,
              'nextFollowupdate'=>$nextFollowupdate
       
      ]
    );
  }

  public function actionUpdateStatusSibling($sid)
  {
    // pr($_REQUEST);
    $domainUrl = Yii::$app->params['domain_url'];
    $schoolCode = Helper::getSchoolCode();
    $model = SiblingEnquiry::find()->joinwith('enquiryfollowup')->where([$schoolCode.'sibling_enquiry.id'=>$sid])->asArray()->one();
    $courseNameList= \app\components\Helper::getAllGrade();
    $referenceTypeList= \app\components\Helper::getAllReferenceType();
    $enquiryStatus = Yii::$app->params['enquiryStatus'];
    $courseNames = json_decode($model['admission_for']);
   $checkfollowupdata=EnquiryFollowupHistory::find()->where(['sibling_enquiry_id'=>$sid])->orderBy(['updated_on'=>SORT_DESC])->asArray()->one();
 
  if(empty($checkfollowupdata)){
    $nextFollowupdate=$model['next_followup_date'];
  }else{
    $nextFollowupdate=$checkfollowupdata['next_follow_up_date'];
  }
    return $this->renderAjax(
      'update_sibling',
      [
        'sid'=>$sid,
        'domainUrl' => $domainUrl,
        'model' => $model,
        'courseNameList' => $courseNameList,
              'referenceTypeList' => $referenceTypeList,
              'enquiryStatus'=>$enquiryStatus,
              'courseNames'=>$courseNames,
              'nextFollowupdate'=>$nextFollowupdate
       
      ]
    );
  }


  public function actionDelete() {
    // pr('ff');
    $id  = $_POST["id"];
    Enquiry::deleteAll(['id'=>$id]);
    return true;
 }
   
}