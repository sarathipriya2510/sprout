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
        // Fetch using a LEFT JOIN to get all allocations
        $getData = SubjectAllocationMaster::find()->all();
        $domainUrl = Yii::$app->params['domain_url'];

        return $this->render('index', [
            'domainUrl' => $domainUrl,
            'actionList' => $actionList,
            'visibleList' => $visibleList,
            'getData' => $getData
        ]);
    }

    public function actionCreate()
    {
        $domainUrl = Yii::$app->params['domain_url'];
        $model = new SubjectAllocationMaster();

        // Fetch data for dropdown lists
        $gradeList = Helper::getAllGrade();
        $subjectList = Helper::getAllsubjectlist();
        $sectionsList = Section::find()->asArray()->all();

        // Manually map staff IDs to names
        $staffNames = [
            1 => "Sarathi",
            2 => "Pragathi",
            3 => "Parameshwari",
            4 => "Karthik"
        ];

        $staffList = $staffNames;

        return $this->renderAjax('create', [
            'domainUrl' => $domainUrl,
            'model' => $model,
            'gradeList' => $gradeList,
            'sectionsList' => $sectionsList,
            'subjectList' => $subjectList,
            'staffList' => $staffList
        ]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $subjectAllocationItems = SubjectAllocations::find()->where(['subject_allocation_master_id' => $id])->all();

        // Fetch data for dropdown lists
        $gradeList = Helper::getAllGrade();
        $subjectList = Helper::getAllsubjectlist();
        $sectionsList = Section::find()->asArray()->all();

        // Manually map staff IDs to names
        $staffNames = [
            1 => "Sarathi",
            2 => "Pragathi",
            3 => "Parameshwari",
            4 => "Karthik"
        ];

        $staffList = $staffNames;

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

            if ($model) {
                // Delete associated SubjectAllocations first
                SubjectAllocations::deleteAll(['subject_allocation_master_id' => $id]);

                // Now delete the SubjectAllocationMaster
                $model->delete();

                return ['success' => true, 'message' => 'Subject Allocation deleted successfully.'];
            } else {
                return ['success' => false, 'message' => 'Record not found'];
            }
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
            $allocationModel->load($itemData, '');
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
                    if (!$allocationModel->save(false)) {
                        throw new \Exception('Could not save allocation item.');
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
                    $errors["SubjectAllocationItems"][$i] = $allocationModel->errors;
                }
            }
        }

        $response['errors'] = $errors ?: [];
        Yii::error("Validation errors: " . print_r($response['errors'], true));
    }

    return $response;
}
}