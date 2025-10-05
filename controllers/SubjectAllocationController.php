<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;
use app\components\MenuHelper;
use app\components\Helper;
use app\models\SubjectAllocationMaster;
use app\models\SubjectAllocations;
use app\models\Section;
use yii\web\Response;
use yii\widgets\ActiveForm;

/**
 * SubjectAllocationController handles CRUD actions for Subject Allocation.
 */
class SubjectAllocationController extends Controller
{
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => \yii\filters\VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $route = $this->route;
        $actionList = MenuHelper::getActionHelper($route);
        $visibleList = MenuHelper::getActionVisibleHelper($route);
        $domainUrl = Yii::$app->params['domain_url'];

        $schoolCode = Helper::getSchoolCode(); // Ensure correct case

        // Fetch data from database
        $schoolCode = trim($schoolCode, '_'); // Remove any trailing underscore if present
    $subjectAllocationsTable = $schoolCode . "_subject_allocations";
    $subjectAllocationMasterTable = $schoolCode . "_subject_allocation_master";
    
    $rawAllocations = Yii::$app->db2->createCommand("
        SELECT
            sa.id AS id,
            sam.grade_id AS grade_id,
            sam.section_id AS section_id,
            sa.subject_id AS subject_id,
            sa.staff_id AS staff_id,
            sam.id AS subject_allocation_master_id
        FROM `" . $subjectAllocationsTable . "` sa
        LEFT JOIN `" . $subjectAllocationMasterTable . "` sam 
        ON sa.subject_allocation_master_id = sam.id
    ")->queryAll();
    

        // Process and group the data
        $groupedAllocations = [];
        foreach ($rawAllocations as $allocation) {
            $gradeSectionKey = $allocation['grade_id'] . '-' . $allocation['section_id'];

            if (!isset($groupedAllocations[$gradeSectionKey])) {
                $groupedAllocations[$gradeSectionKey] = [
                    'grade_id' => $allocation['grade_id'],
                    'section_id' => $allocation['section_id'],
                    'subject_ids' => [],
                    'staff_ids' => [],
                    'subject_allocation_master_id' => $allocation['subject_allocation_master_id'],
                    'allocations' => [], // Keep a list of all allocations for actions (editing/deleting).
                ];
            }

            $groupedAllocations[$gradeSectionKey]['subject_ids'][] = $allocation['subject_id'];
            $groupedAllocations[$gradeSectionKey]['staff_ids'][] = $allocation['staff_id'];
            $groupedAllocations[$gradeSectionKey]['allocations'][] = [
                'id' => $allocation['id'], // Keep allocation ID for individual action links (if needed)
                'subject_id' => $allocation['subject_id'],
                'staff_id' => $allocation['staff_id'],
            ];
        }
        $gradeList = Helper::getAllGrade();
        $subjectList = Helper::getAllsubjectlist();
        $sectionsList = Helper::getAllSection();

        $staffList = Helper::getAllEmployees();
        return $this->render('index', [
            'domainUrl' => $domainUrl,
            'actionList' => $actionList,
            'visibleList' => $visibleList,
            'groupedAllocations' => $groupedAllocations,
            'gradeList' => $gradeList,
                'sectionsList' => $sectionsList,
                'subjectList' => $subjectList,
                'staffList' => $staffList
        ]);
    }
    
   public function actionCreate()
    {
        $domainUrl = Yii::$app->params['domain_url'];
        $model = new SubjectAllocationMaster();

        // Fetch data for dropdown lists
        $gradeList = Helper::getAllGrade();
        $subjectList = Helper::getAllsubjectlist();
        $sectionsList = Helper::getAllSection();

      
        $staffList = Helper::getAllEmployees();

        if (Yii::$app->request->isPost) {
            Yii::$app->response->format = Response::FORMAT_JSON;

            // Load data into the SubjectAllocationMaster model
            $model->load(Yii::$app->request->post());

            // Get SubjectAllocationItems data
            $subjectAllocationItemsData = Yii::$app->request->post('SubjectAllocationItems', []);

            // Validate the SubjectAllocationMaster model
            $isValid = $model->validate();

            // Create SubjectAllocationItems models and validate them
            $subjectAllocationItems = [];
            foreach ($subjectAllocationItemsData as $itemData) {
                $subjectAllocationItem = new SubjectAllocations();
                $subjectAllocationItem->load(['SubjectAllocations' => $itemData]); // Load data with form name
                $subjectAllocationItems[] = $subjectAllocationItem;
                $isValid = $subjectAllocationItem->validate() && $isValid;
            }

            if ($isValid) {
                $transaction = Yii::$app->db->beginTransaction();
                try {
                    // Save the SubjectAllocationMaster model
                    if ($model->save()) { // Save WITH validation
                        // Save SubjectAllocationItems
                        foreach ($subjectAllocationItems as $subjectAllocationItem) {
                            $subjectAllocationItem->subject_allocation_master_id = $model->id;
                            if (!$subjectAllocationItem->save()) { // Save WITH validation
                                throw new \Exception('Could not save SubjectAllocationItem: ' . print_r($subjectAllocationItem->errors, true));
                            }
                        }

                        $transaction->commit();
                        return ['success' => true, 'message' => 'Subject Allocation created successfully.'];
                    } else {
                        $transaction->rollBack();
                        return ['success' => false, 'errors' => $model->errors];
                    }
                } catch (\Exception $e) {
                    $transaction->rollBack();
                    Yii::error("Error saving SubjectAllocation: " . $e->getMessage());
                    return ['success' => false, 'errors' => ['global' => [$e->getMessage()]]];
                }
            } else {
                // Prepare error response
                $errors = $model->errors;
                foreach ($subjectAllocationItems as $i => $item) {
                    if ($item->errors) {
                        $errors["SubjectAllocationItems[{$i}]"] = $item->errors; // Correct key format
                    }
                }

                return ['success' => false, 'errors' => $errors];
            }
        } else {
            // Render the form for the first time (not a POST request)
            return $this->renderAjax('create', [
                'domainUrl' => $domainUrl,
                'model' => $model,
                'gradeList' => $gradeList,
                'sectionsList' => $sectionsList,
                'subjectList' => $subjectList,
                'staffList' => $staffList
            ]);
        }
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $subjectAllocationItems = SubjectAllocations::find()->where(['subject_allocation_master_id' => $id])->all();

        // Fetch data for dropdown lists
        $gradeList = Helper::getAllGrade();
        $subjectList = Helper::getAllsubjectlist();
        $sectionsList = Helper::getAllSection();

        

        $staffList = Helper::getAllEmployees();

        return $this->renderAjax('update', [
            'model' => $model,
            'subjectAllocationItems' => $subjectAllocationItems,
            'gradeList' => $gradeList,
            'sectionsList' => $sectionsList,
            'subjectList' => $subjectList,
            'staffList' => $staffList
        ]);
    }

    public function actionDelete($id)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        try {
            $model = SubjectAllocationMaster::findOne($id);

            if (!$model) {
                return ['success' => false, 'message' => 'Record not found'];
            }

            // Delete associated SubjectAllocations first
            SubjectAllocations::deleteAll(['subject_allocation_master_id' => $id]);

            // Now delete the SubjectAllocationMaster
            if (!$model->delete()) {
                Yii::error("Error deleting SubjectAllocationMaster: " . print_r($model->errors, true));
                return ['success' => false, 'message' => 'Failed to delete record.  See server logs for details.'];
            }

            return ['success' => true, 'message' => 'Subject Allocation deleted successfully.'];
        } catch (\Exception $e) {
            Yii::error("Error deleting SubjectAllocationMaster: " . $e->getMessage());
            return ['success' => false, 'message' => 'Error deleting record: ' . $e->getMessage()];
        }
    }
    protected function findModel($id)
    {
        if (($model = SubjectAllocationMaster::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    public function actionUpdateSubjectAllocation($id)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $model = $this->findModel($id);

        // Load the POST data into the model
        $model->load(Yii::$app->request->post());

        // Load the existing SubjectAllocationItems related to this master ID
        $existingAllocationItems = SubjectAllocations::find()->where(['subject_allocation_master_id' => $id])->indexBy('id')->all();

        // Get the new SubjectAllocationItems from the POST data
        $newAllocationItems = Yii::$app->request->post('SubjectAllocations', []);

        // Validate the model
        $isValid = $model->validate();

        // Validate each of the allocation items, both existing and new
        $allocationModels = [];
        if (is_array($newAllocationItems)) {
            foreach ($newAllocationItems as $itemKey => $itemData) {
                if (strpos($itemKey, 'new') === false) { // Existing item, update it
                    $allocationModel = $existingAllocationItems[$itemKey];
                    unset($existingAllocationItems[$itemKey]); // Remove from existing list
                } else { // New item, create it
                    $allocationModel = new SubjectAllocations();
                }
               $allocationModel->load(['SubjectAllocations' => $itemData]);  // Load data with the form name
                $allocationModels[] = $allocationModel;
                $isValid = $allocationModel->validate() && $isValid;
            }
        }

        $response = ['success' => false, 'errors' => []];

        if ($isValid) {
            $transaction = Yii::$app->db->beginTransaction();
            try {
                if ($model->save()) { // Attempt to save WITH validation

                    foreach ($allocationModels as $allocationModel) {
                        $allocationModel->subject_allocation_master_id = $model->id;
                        if (!$allocationModel->save()) {  //Save with validation.
                            throw new \Exception('Could not save allocation item: '.print_r($allocationModel->errors, true));
                        }
                    }

                    // Delete any remaining items in $existingAllocationItems (they were removed)
                    foreach ($existingAllocationItems as $allocationModel) {
                        $allocationModel->delete();
                    }

                    $transaction->commit();
                    $response['success'] = true;
                    $response['message'] = "Subject Allocation updated successfully";
                } else {
                    $transaction->rollBack();
                    $response['errors'] = $model->errors ?: [];
                    Yii::error("Error saving SubjectAllocationMaster: " . print_r($response['errors'], true));
                }
            } catch (\Exception $e) {
                $transaction->rollBack();
                $response['errors'] = ['global' => [$e->getMessage()]];
                Yii::error("Exception saving SubjectAllocation: " . $e->getMessage());
            }
        } else {
           $errors = $model->errors ?: [];

            if (is_array($newAllocationItems)) {
                foreach ($allocationModels as $i => $allocationModel) {
                    if ($allocationModel->errors) {
                        // Correct error key format to match the input names.
                        $errors["SubjectAllocations[{$i}]"] = $allocationModel->errors;
                    }
                }
            }

            $response['errors'] = $errors ?: [];
            Yii::error("Validation errors: " . print_r($response['errors'], true));
        }

        return $response;
    }

    public function actionDeleteAllocation()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $id = Yii::$app->request->post('id');

        if ($id === null) {
            return ['success' => false, 'message' => 'Invalid request: ID not provided.'];
        }
        $model = SubjectAllocations::findOne($id);
        if ($model) {
            if ($model->delete()) {
                return ['success' => true, 'message' => 'Record deleted successfully.'];
            } else {
                return ['success' => false, 'message' => 'Failed to delete record.'];
            }
        } else {
            return ['success' => false, 'message' => 'Record not found.'];
        }

        ob_end_clean(); // Clean the buffer
        return $response;
    }
}
