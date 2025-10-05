<?php

namespace app\controllers;

use app\components\Helper;
use app\models\BloodGroup;
use app\models\AcademicYear;
use app\models\Section;
use app\models\BankAccount;
use app\models\Category;
use app\models\Transaction;
use app\models\Designation;
use app\models\Parties;
use app\models\ExpenseCategory;
use app\models\ReferenceType;
use app\models\Suppliers;
use app\models\Subject;
use app\models\Item;
use yii\web\Response;
use yii\helpers\ArrayHelper;
use app\models\Exam;
use app\models\Renewal;
use yii\web\UploadedFile;

use Yii;

class DatamasterApiController extends \yii\rest\Controller
{
    public function actionCreateBloodGroup()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $postData = \yii::$app->request->post();
        $bloodGroup = new BloodGroup;
        $bloodGroup->blood_group = $postData['bloodGroup'];
        $bloodGroup->description = $postData['description'];

        try {
            if (!$bloodGroup->save()) {
                pr($bloodGroup->getErrors());
                $result['msg'] = "Blood group not created";
                $result['Response'] = "failed";
            } else {
                $result['msg'] = "Blood group created successfully";
                $result['Response'] = "ok";
                $result['data'] = $bloodGroup;
            }
        } catch (\Exception $e) {
            $result['Response'] = "failed";
            $result['message'] = 'Unexpected Error';
            pr($e);
        }

        echo json_encode($result);
        die();
    }

    public function actionUpdateBloodGroup()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $postData = \yii::$app->request->post();
        //  pr($postData);
        $bloodGroup = BloodGroup::find()->where(['id' => $postData['id']])->one();
        $bloodGroup->blood_group = $postData['bloodGroup'];
        $bloodGroup->description = $postData['description'];

        try {
            if (!$bloodGroup->save()) {
                pr($bloodGroup->getErrors());
                $result['msg'] = "Blood group not updated";
                $result['Response'] = "failed";
            } else {
                $result['msg'] = "Blood group updated successfully";
                $result['Response'] = "ok";
                $result['data'] = $bloodGroup;
            }
        } catch (\Exception $e) {
            $result['Response'] = "failed";
            $result['message'] = 'Unexpected Error';
            pr($e);
        }

        echo json_encode($result);
        die();
    }

    public function actionDeleteBloodGroup()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $postData = \yii::$app->request->post();
        // pr($postData);
        $bloodGroup = BloodGroup::deleteAll(['id' => $postData['id']]);
        try {
            if ($bloodGroup != 0) {
                // pr($attendance->getErrors());
                $result['msg'] = "Blood Group Details not Deleted";
                $result['Response'] = "failed";
            } else {
                $result['msg'] = "Blood Group Details Deleted Successfully";
                $result['Response'] = "ok";
                $result['data'] = $bloodGroup;
            }
        } catch (\Exception $e) {
            $result['Response'] = "failed";
            $result['message'] = 'Unexpected Error';
            pr($e);
        }

        echo json_encode($result);
        die();
    }

    public function actionGetBloodGroupDetails()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $getData = \yii::$app->request->Get();
        $getBloodGroupData = BloodGroup::find()->orderby(['id' => SORT_DESC])->asArray()->all();

        $bloodGroupList = [];
        foreach ($getBloodGroupData as $bloodGroupData) {
            $bloodGroupDataList = [];
            $bloodGroupDataList['id'] = $bloodGroupData['id'];
            $bloodGroupDataList['bloodGroup'] = ucfirst($bloodGroupData['blood_group']);
            $bloodGroupDataList['description'] = ucfirst($bloodGroupData['description']);
            $bloodGroupList[] = $bloodGroupDataList;
        }
        try {
            if (!empty($bloodGroupList)) {

                $result['Response'] = "Success";
                $result['code'] = 200;
                $result['msg'] = "Get Blood Group Names Successfully";
                $result['data'] = $bloodGroupList;
            } else {
                $result['Response'] = "Failed";
                $result['code'] = 401;
                $result['data'] = "No Blood Group Names Exist";
            }
        } catch (\Exception $e) {
            $result['Response'] = "Failed";
            $result['code'] = 401;
            $result['message'] = 'Unexpected Error';
            pr($e);
        }
        echo json_encode($result);
        die();
    }

    public function actionCreateBankAccount()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $postData = \yii::$app->request->post();
        //    pr($postData);

        $model = new BankAccount;
        date_default_timezone_set('Asia/Kolkata');
        $openingBalanceDate=date('Y-m-d', strtotime($postData['openingBalanceDate']));
        $dateWithTime= $openingBalanceDate.' '.date('H:i:s');
        $model->account_holder_name = isset($postData['accountHolderName']) ? $postData['accountHolderName'] : '';
        $model->account_number = isset($postData['accountNumber']) ? $postData['accountNumber'] : '';
        $model->bank_name = isset($postData['bankName']) ? $postData['bankName'] : '';
        $model->opening_balance_date = isset($postData['openingBalanceDate']) ? $dateWithTime : '';
        $model->opening_balance_amount = isset($postData['openingBalance']) ? $postData['openingBalance'] : '';
        $model->branch_name = isset($postData['branchName']) ? $postData['branchName'] : '';
        $model->ifs_code = isset($postData['ifsCode']) ? $postData['ifsCode'] : '';
        $model->remarks = isset($postData['description']) ? $postData['description'] : '';
        if (!$model->save()) {
            pr($model->getErrors());
        }
        $model2= new Transaction();
        $model2->academic_year = isset($postData['academicYear'])?$postData['academicYear']:'';
        $model2->type = 1;
        $model2->transaction_type = 8;
            $model2->source_type=13;
            $model2->bank_id = $model['id'];
            $model2->transaction_date= isset($postData['openingBalanceDate'])?$dateWithTime:'';
            $model2->payment_mode= 4;
            $model2->amount=isset($postData['openingBalance'])?$postData['openingBalance']:'';
            $model2->total_amount=isset($postData['openingBalance'])?$postData['openingBalance']:'';
           
        try {
            if (!$model2->save()) {
                pr($model2->getErrors());
                $result['msg'] = "Bank Account Details not created";
                $result['Response'] = "failed";
            } else {
                $result['msg'] = "Bank Account Details created successfully";
                $result['Response'] = "ok";
                $result['data'] = $model2;
            }
        } catch (\Exception $e) {
            $result['Response'] = "failed";
            $result['message'] = 'Unexpected Error';
            pr($e);
        }

        echo json_encode($result);
        die();
    }

    public function actionUpdateBankAccount()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $postData = \yii::$app->request->post();
        //  pr($postData);
        date_default_timezone_set('Asia/Kolkata');
        $openingBalanceDate=date('Y-m-d', strtotime($postData['openingBalanceDate']));
        $dateWithTime= $openingBalanceDate.' '.date('H:i:s');
        $model = BankAccount::find()->where(['id' => $postData['id']])->one();
        $model->account_holder_name = isset($postData['accountHolderName']) ? $postData['accountHolderName'] : '';
        $model->account_number = isset($postData['accountNumber']) ? $postData['accountNumber'] : '';
        $model->opening_balance_date = isset($postData['openingBalanceDate']) ? $dateWithTime : '';
        $model->opening_balance_amount = isset($postData['openingBalance']) ? $postData['openingBalance'] : '';
        $model->bank_name = isset($postData['bankName']) ? $postData['bankName'] : '';
        $model->branch_name = isset($postData['branchName']) ? $postData['branchName'] : '';
        $model->ifs_code = isset($postData['ifsCode']) ? $postData['ifsCode'] : '';
        $model->remarks = isset($postData['description']) ? $postData['description'] : '';
        // pr($model);
        try {
            if (!$model->save()) {
                pr($model->getErrors());
                $result['msg'] = "Bank account details not updated";
                $result['Response'] = "failed";
            } else {
                $result['msg'] = "Bank account details updated successfully";
                $result['Response'] = "ok";
                $result['data'] = $model;
            }
        } catch (\Exception $e) {
            $result['Response'] = "failed";
            $result['message'] = 'Unexpected Error';
            pr($e);
        }

        echo json_encode($result);
        die();
    }

    public function actionGetBankAccountDetails()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $getData = \yii::$app->request->Get();
        $getData = BankAccount::find()->orderby(['id' => SORT_DESC])->asArray()->all();

        $bankAccountList = [];
        foreach ($getData as $bankAccountData) {
            $bankAccountDataList = [];
            $bankAccountDataList['id'] = $bankAccountData['id'];
            $bankAccountDataList['accountHolderName'] = isset($bankAccountData['account_holder_name']) ? ucfirst($bankAccountData['account_holder_name']) : '';
            $bankAccountDataList['accountNumber'] = isset($bankAccountData['account_number']) ? ucfirst($bankAccountData['account_number']) : '';
            $bankAccountDataList['openingBalance'] = isset($bankAccountData['opening_balance_amount']) ? ucfirst($bankAccountData['opening_balance_amount']) : '';
            $bankAccountDataList['bankName'] = isset($bankAccountData['bank_name']) ? $bankAccountData['bank_name'] : '';
            $bankAccountList[] = $bankAccountDataList;
        }
        try {
            if (!empty($bankAccountList)) {

                $result['Response'] = "Success";
                $result['code'] = 200;
                $result['msg'] = "Get Bank Account Details Successfully";
                $result['data'] = $bankAccountList;
            } else {
                $result['Response'] = "Failed";
                $result['code'] = 401;
                $result['data'] = "No Bank Account Details Exist";
            }
        } catch (\Exception $e) {
            $result['Response'] = "Failed";
            $result['code'] = 401;
            $result['message'] = 'Unexpected Error';
            pr($e);
        }
        echo json_encode($result);
        die();
    }

    public function actionGetPartiesDetails()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $getData = \yii::$app->request->Get();
        $getPartiesData = Parties::find()->orderby(['id' => SORT_DESC])->asArray()->all();

        $partiesList = [];
        foreach ($getPartiesData as $partiesData) {
            $partiesDataList = [];
            $partiesDataList['id'] = $partiesData['id'];
            $partiesDataList['partyName'] = isset($partiesData['party_name']) ? ucfirst($partiesData['party_name']) : '';
            $partiesDataList['mobileNumber'] = isset($partiesData['phone_number']) ? $partiesData['phone_number'] : '';
            $partiesList[] = $partiesDataList;
        }
        try {
            if (!empty($partiesList)) {

                $result['Response'] = "Success";
                $result['code'] = 200;
                $result['msg'] = "Get Parties Details Successfully";
                $result['data'] = $partiesList;
            } else {
                $result['Response'] = "Failed";
                $result['code'] = 401;
                $result['data'] = "No Party Details Exist";
            }
        } catch (\Exception $e) {
            $result['Response'] = "Failed";
            $result['code'] = 401;
            $result['message'] = 'Unexpected Error';
            pr($e);
        }
        echo json_encode($result);
        die();
    }
    public function actionCreateSubject()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $postData = Yii::$app->request->post();
        $subject = new Subject();
        $subject->subject_code = $postData['subject_code'] ?? null;
        $subject->subject_name = $postData['subject_name'] ?? null;

        try {
            if ($subject->validate()) {
                if ($subject->save()) {
                    $result = [
                        'msg' => "Subject created successfully",
                        'response' => "ok",  // Corrected: 'Response' to 'response'
                        'data' => $subject,
                    ];
                } else {
                    $result = [
                        'msg' => "Subject not created",
                        'response' => "failed", // Corrected: 'Response' to 'response'
                        'errors' => $subject->getErrors(),
                    ];
                    Yii::error('Subject save failed: ' . print_r($subject->getErrors(), true), 'app');
                }
            } else {
                $result = [
                    'msg' => "Subject not created",
                    'response' => "failed", // Corrected: 'Response' to 'response'
                    'errors' => $subject->getErrors(),
                ];
                Yii::error('Subject validation failed: ' . print_r($subject->getErrors(), true), 'app');
            }
        } catch (\Exception $e) {
            $result = [
                'response' => "failed", // Corrected: 'Response' to 'response'
                'message' => 'Unexpected Error: ' . $e->getMessage(),
            ];
            Yii::error('Exception during subject creation: ' . $e->getMessage() . "\n" . $e->getTraceAsString(), 'app');
        }

        return $result;
    }

    /**
     * Updates an existing Subject.
     *
     * @return array
     */
    public function actionUpdateSubject()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $postData = Yii::$app->request->post();

        try {
            $subject = Subject::findOne($postData['id'] ?? null);

            if (!$subject) {
                return [
                    'response' => 'failed', // Corrected: 'Response' to 'response'
                    'message' => 'Subject not found with ID: ' . ($postData['id'] ?? 'null'),
                ];
            }

            $subject->subject_code = $postData['subject_code'] ?? $subject->subject_code;
            $subject->subject_name = $postData['subject_name'] ?? $subject->subject_name;

            if ($subject->validate()) {
                if ($subject->save()) {
                    $result = [
                        'msg' => "Subject updated successfully",
                        'response' => "ok", // Corrected: 'Response' to 'response'
                        'data' => $subject,
                    ];
                } else {
                    $result = [
                        'msg' => "Subject not updated",
                        'response' => "failed", // Corrected: 'Response' to 'response'
                        'errors' => $subject->getErrors(),
                    ];
                    Yii::error('Subject update failed: ' . print_r($subject->getErrors(), true), 'app');
                }
            } else {
                $result = [
                    'msg' => "Subject not updated",
                    'response' => "failed", // Corrected: 'Response' to 'response'
                    'errors' => $subject->getErrors(),
                ];
                Yii::error('Subject update validation failed: ' . print_r($subject->getErrors(), true), 'app');
            }
        } catch (\Exception $e) {
            $result = [
                'response' => "failed", // Corrected: 'Response' to 'response'
                'message' => 'Unexpected Error: ' . $e->getMessage(),
            ];
            Yii::error('Exception during subject update: ' . $e->getMessage() . "\n" . $e->getTraceAsString(), 'app');
        }

        return $result;
    }


    public function actionGetSuppliersDetails()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $getData = \yii::$app->request->Get();
        $getSuppliersData = Suppliers::find()->orderby(['id' => SORT_DESC])->asArray()->all();

        $suppliersList = [];
        foreach ($getSuppliersData as $supplierData) {
            $supplierDataList = [];
            $supplierDataList['id'] = $supplierData['id'];
            $supplierDataList['supplierName'] = isset($supplierData['supplier_name']) ? ucfirst($supplierData['supplier_name']) : '';
            $supplierDataList['contactNumber'] = isset($supplierData['mobile_number']) ? $supplierData['mobile_number'] : '';
            $supplierDataList['email'] = isset($supplierData['email']) ? $supplierData['email'] : '';
            $supplierDataList['contactPersonName'] = isset($supplierData['contact_person_name']) ? ucfirst($supplierData['contact_person_name']) : '';
            $supplierDataList['contactPersonNumber'] = isset($supplierData['contact_person_number']) ? $supplierData['contact_person_number'] : '';
            $suppliersList[] = $supplierDataList;
        }
        try {
            if (!empty($suppliersList)) {

                $result['Response'] = "Success";
                $result['code'] = 200;
                $result['msg'] = "Get Supplier Details Successfully";
                $result['data'] = $suppliersList;
            } else {
                $result['Response'] = "Failed";
                $result['code'] = 401;
                $result['data'] = "No Supplier Details Exist";
            }
        } catch (\Exception $e) {
            $result['Response'] = "Failed";
            $result['code'] = 401;
            $result['message'] = 'Unexpected Error';
            pr($e);
        }
        echo json_encode($result);
        die();
    }

    public function actionCreateSection()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $postData = \yii::$app->request->post();
        //    pr($postData);

        $section = new Section;

        $section->section_name = $postData['sectionName'];
        $section->description = $postData['description'];

        try {
            if (!$section->save()) {
                pr($section->getErrors());
                $result['msg'] = "Section not created";
                $result['Response'] = "failed";
            } else {
                $result['msg'] = "Section created successfully";
                $result['Response'] = "ok";
                $result['data'] = $section;
            }
        } catch (\Exception $e) {
            $result['Response'] = "failed";
            $result['message'] = 'Unexpected Error';
            pr($e);
        }

        echo json_encode($result);
        die();
    }

    public function actionCreateParties()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $postData = \yii::$app->request->post();
        //    pr($postData);

        $parties = new Parties;

        $parties->party_name = isset($postData['partyName']) ? $postData['partyName'] : '';
        $parties->email = isset($postData['email']) ? $postData['email'] : '';
        $parties->phone_number = isset($postData['phoneNumber']) ? $postData['phoneNumber'] : '';
        $parties->gst_no = isset($postData['gstNumber']) ? $postData['gstNumber'] : '';
        $parties->address = isset($postData['address']) ? $postData['address'] : '';

        try {
            if (!$parties->save()) {
                pr($parties->getErrors());
                $result['msg'] = "Party Details not created";
                $result['Response'] = "failed";
            } else {
                $result['msg'] = "Party Details created successfully";
                $result['Response'] = "ok";
                $result['data'] = $parties;
            }
        } catch (\Exception $e) {
            $result['Response'] = "failed";
            $result['message'] = 'Unexpected Error';
            pr($e);
        }

        echo json_encode($result);
        die();
    }

    public function actionCreateSupplier()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $postData = \yii::$app->request->post();
         $supplier = new Suppliers();
          $supplier->supplier_name = isset($postData['supplierName']) ? $postData['supplierName'] : '';
        $supplier->email = isset($postData['email']) ? $postData['email'] : '';
        $supplier->mobile_number = isset($postData['contactNumber']) ? $postData['contactNumber'] : '';
        $supplier->address = isset($postData['address']) ? $postData['address'] : '';
        $supplier->contact_person_name = isset($postData['contactPersonName']) ? $postData['contactPersonName'] : '';
        $supplier->contact_person_number = isset($postData['contactPersonNumber']) ? $postData['contactPersonNumber'] : '';
        $supplier->remarks = isset($postData['description']) ? $postData['description'] : '';

        try {
            if (!$supplier->save()) {
                pr($supplier->getErrors());
                $result['msg'] = "Supplier Details not created";
                $result['Response'] = "failed";
            } else {
                $result['msg'] = "Supplier Details created successfully";
                $result['Response'] = "ok";
                $result['data'] = $supplier;
            }
        } catch (\Exception $e) {
            $result['Response'] = "failed";
            $result['message'] = 'Unexpected Error';
            pr($e);
        }

        echo json_encode($result);
        die();
    }

    public function actionUpdateSection()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $postData = \yii::$app->request->post();
        //  pr($postData);

        $section = Section::find()->where(['id' => $postData['id']])->one();
        $section->section_name = $postData['sectionName'];
        $section->description = $postData['description'];
        // pr($section);
        try {
            if (!$section->save()) {
                pr($section->getErrors());
                $result['msg'] = "Section not updated";
                $result['Response'] = "failed";
            } else {
                $result['msg'] = "Section updated successfully";
                $result['Response'] = "ok";
                $result['data'] = $section;
            }
        } catch (\Exception $e) {
            $result['Response'] = "failed";
            $result['message'] = 'Unexpected Error';
            pr($e);
        }

        echo json_encode($result);
        die();
    }

    public function actionUpdateParties()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $postData = \yii::$app->request->post();
        //  pr($postData);

        $parties = Parties::find()->where(['id' => $postData['id']])->one();
        $parties->party_name = isset($postData['partyName']) ? $postData['partyName'] : '';
        $parties->email = isset($postData['email']) ? $postData['email'] : '';
        $parties->phone_number = isset($postData['phoneNumber']) ? $postData['phoneNumber'] : '';
        $parties->gst_no = isset($postData['gstNumber']) ? $postData['gstNumber'] : '';
        $parties->address = isset($postData['address']) ? $postData['address'] : '';
        // pr($parties);
        try {
            if (!$parties->save()) {
                pr($parties->getErrors());
                $result['msg'] = "Party details not updated";
                $result['Response'] = "failed";
            } else {
                $result['msg'] = "Party details updated successfully";
                $result['Response'] = "ok";
                $result['data'] = $parties;
            }
        } catch (\Exception $e) {
            $result['Response'] = "failed";
            $result['message'] = 'Unexpected Error';
            pr($e);
        }

        echo json_encode($result);
        die();
    }

    public function actionUpdateSupplier()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $postData = \yii::$app->request->post();
        //  pr($postData);

        $supplier = Suppliers::find()->where(['id' => $postData['id']])->one();
        $supplier->supplier_name = isset($postData['supplierName']) ? $postData['supplierName'] : '';
        $supplier->email = isset($postData['email']) ? $postData['email'] : '';
        $supplier->mobile_number = isset($postData['contactNumber']) ? $postData['contactNumber'] : '';
        $supplier->address = isset($postData['address']) ? $postData['address'] : '';
        $supplier->contact_person_name = isset($postData['contactPersonName']) ? $postData['contactPersonName'] : '';
        $supplier->contact_person_number = isset($postData['contactPersonNumber']) ? $postData['contactPersonNumber'] : '';
        $supplier->remarks = isset($postData['description']) ? $postData['description'] : '';
        try {
            if (!$supplier->save()) {
                pr($supplier->getErrors());
                $result['msg'] = "Supplier details not updated";
                $result['Response'] = "failed";
            } else {
                $result['msg'] = "Supplier details updated successfully";
                $result['Response'] = "ok";
                $result['data'] = $supplier;
            }
        } catch (\Exception $e) {
            $result['Response'] = "failed";
            $result['message'] = 'Unexpected Error';
            pr($e);
        }

        echo json_encode($result);
        die();
    }

    public function actionDeleteSection()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $postData = \yii::$app->request->post();
        // pr($postData);
        $section = Section::deleteAll(['id' => $postData['id']]);
        try {
            if ($section != 0) {
                // pr($attendance->getErrors());
                $result['msg'] = "Section Details not Deleted";
                $result['Response'] = "failed";
            } else {
                $result['msg'] = "Section Details Deleted Successfully";
                $result['Response'] = "ok";
                $result['data'] = $section;
            }
        } catch (\Exception $e) {
            $result['Response'] = "failed";
            $result['message'] = 'Unexpected Error';
            pr($e);
        }

        echo json_encode($result);
        die();
    }

    public function actionDeleteParties()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $postData = \yii::$app->request->post();
        // pr($postData);
        $parties = Parties::deleteAll(['id' => $postData['id']]);
        try {
            if ($parties != 0) {
                // pr($attendance->getErrors());
                $result['msg'] = "Party Details not Deleted";
                $result['Response'] = "failed";
            } else {
                $result['msg'] = "Party Details Deleted Successfully";
                $result['Response'] = "ok";
                $result['data'] = $parties;
            }
        } catch (\Exception $e) {
            $result['Response'] = "failed";
            $result['message'] = 'Unexpected Error';
            pr($e);
        }

        echo json_encode($result);
        die();
    }

    public function actionGetSectionDetails()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $getData = \yii::$app->request->Get();
        $getSectionData = Section::find()->orderby(['id' => SORT_DESC])->asArray()->all();

        $sectionList = [];
        foreach ($getSectionData as $sectionData) {
            $sectionDataList = [];
            $sectionDataList['id'] = $sectionData['id'];
            $sectionDataList['sectionName'] = ucfirst($sectionData['section_name']);
            $sectionDataList['description'] = ucfirst($sectionData['description']);
            $sectionList[] = $sectionDataList;
        }
        try {
            if (!empty($sectionList)) {

                $result['Response'] = "Success";
                $result['code'] = 200;
                $result['msg'] = "Get Section Names Successfully";
                $result['data'] = $sectionList;
            } else {
                $result['Response'] = "Failed";
                $result['code'] = 401;
                $result['data'] = "No Section Names Exist";
            }
        } catch (\Exception $e) {
            $result['Response'] = "Failed";
            $result['code'] = 401;
            $result['message'] = 'Unexpected Error';
            pr($e);
        }
        echo json_encode($result);
        die();
    }

    public function actionCreateExpenseCategory()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $postData = \yii::$app->request->post();
        //    pr($postData);

        $expenseCategory = new ExpenseCategory;

        $expenseCategory->expense_category = $postData['expenseCategory'];
        $expenseCategory->description = $postData['description'];

        try {
            if (!$expenseCategory->save()) {
                pr($expenseCategory->getErrors());
                $result['msg'] = "Expense category not created";
                $result['Response'] = "failed";
            } else {
                $result['msg'] = "Expense category created successfully";
                $result['Response'] = "ok";
                $result['data'] = $expenseCategory;
            }
        } catch (\Exception $e) {
            $result['Response'] = "failed";
            $result['message'] = 'Unexpected Error';
            pr($e);
        }

        echo json_encode($result);
        die();
    }

    public function actionUpdateExpenseCategory()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $postData = \yii::$app->request->post();
        //  pr($postData);

        $expenseCategory = ExpenseCategory::find()->where(['id' => $postData['id']])->one();
        $expenseCategory->expense_category = $postData['expenseCategory'];
        $expenseCategory->description = $postData['description'];
        // pr($expenseCategory);
        try {
            if (!$expenseCategory->save()) {
                pr($expenseCategory->getErrors());
                $result['msg'] = "Expense category not updated";
                $result['Response'] = "failed";
            } else {
                $result['msg'] = "Expense category updated successfully";
                $result['Response'] = "ok";
                $result['data'] = $expenseCategory;
            }
        } catch (\Exception $e) {
            $result['Response'] = "failed";
            $result['message'] = 'Unexpected Error';
            pr($e);
        }

        echo json_encode($result);
        die();
    }

    public function actionDeleteExpenseCategory()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $postData = \yii::$app->request->post();
        // pr($postData);
        $expenseCategory = ExpenseCategory::deleteAll(['id' => $postData['id']]);
        try {
            if ($expenseCategory != 0) {
                // pr($attendance->getErrors());
                $result['msg'] = "Section Details not Deleted";
                $result['Response'] = "failed";
            } else {
                $result['msg'] = "Section Details Deleted Successfully";
                $result['Response'] = "ok";
                $result['data'] = $expenseCategory;
            }
        } catch (\Exception $e) {
            $result['Response'] = "failed";
            $result['message'] = 'Unexpected Error';
            pr($e);
        }

        echo json_encode($result);
        die();
    }

    public function actionGetExpenseCategoryDetails()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $getData = \yii::$app->request->Get();
        $getExpenseCategoryData = ExpenseCategory::find()->orderby(['id' => SORT_DESC])->asArray()->all();

        $expenseCategoryList = [];
        foreach ($getExpenseCategoryData as $expenseCategoryData) {
            $expenseCategoryDataList = [];
            $expenseCategoryDataList['id'] = $expenseCategoryData['id'];
            $expenseCategoryDataList['expenseCategory'] = ucfirst($expenseCategoryData['expense_category']);
            $expenseCategoryDataList['description'] = ucfirst($expenseCategoryData['description']);
            $expenseCategoryList[] = $expenseCategoryDataList;
        }
        try {
            if (!empty($expenseCategoryList)) {

                $result['Response'] = "Success";
                $result['code'] = 200;
                $result['msg'] = "Get Expense Category Details Successfully";
                $result['data'] = $expenseCategoryList;
            } else {
                $result['Response'] = "Failed";
                $result['code'] = 401;
                $result['data'] = "No Expense Category Details Exist";
            }
        } catch (\Exception $e) {
            $result['Response'] = "Failed";
            $result['code'] = 401;
            $result['message'] = 'Unexpected Error';
            pr($e);
        }
        echo json_encode($result);
        die();
    }

    public function actionCreateAcademicYear()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $postData = \yii::$app->request->post();
        //    pr($postData);

        $academicYear = new AcademicYear;

        $academicYear->academic_year = $postData['academicYear'];
        $academicYear->description = $postData['description'];

        try {
            if (!$academicYear->save()) {
                pr($academicYear->getErrors());
                $result['msg'] = "Academic year not created";
                $result['Response'] = "failed";
            } else {
                $result['msg'] = "Academic year created successfully";
                $result['Response'] = "ok";
                $result['data'] = $academicYear;
            }
        } catch (\Exception $e) {
            $result['Response'] = "failed";
            $result['message'] = 'Unexpected Error';
            pr($e);
        }

        echo json_encode($result);
        die();
    }

    public function actionUpdateAcademicYear()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $postData = \yii::$app->request->post();
        //  pr($postData);

        $academicYear = AcademicYear::find()->where(['id' => $postData['id']])->one();
        $academicYear->academic_year = $postData['academicYear'];
        $academicYear->description = $postData['description'];

        try {
            if (!$academicYear->save()) {
                pr($academicYear->getErrors());
                $result['msg'] = "Academic year not updated";
                $result['Response'] = "failed";
            } else {
                $result['msg'] = "Academic year updated successfully";
                $result['Response'] = "ok";
                $result['data'] = $academicYear;
            }
        } catch (\Exception $e) {
            $result['Response'] = "failed";
            $result['message'] = 'Unexpected Error';
            pr($e);
        }

        echo json_encode($result);
        die();
    }

    public function actionDeleteAcademicYear()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $postData = \yii::$app->request->post();
        // pr($postData);
        $academicYear = AcademicYear::deleteAll(['id' => $postData['id']]);
        try {
            if ($academicYear != 0) {
                // pr($attendance->getErrors());
                $result['msg'] = "Academic year not Deleted";
                $result['Response'] = "failed";
            } else {
                $result['msg'] = "Academic year Deleted Successfully";
                $result['Response'] = "ok";
                $result['data'] = $academicYear;
            }
        } catch (\Exception $e) {
            $result['Response'] = "failed";
            $result['message'] = 'Unexpected Error';
            pr($e);
        }

        echo json_encode($result);
        die();
    }

    public function actionGetAcademicYearDetails()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $getData = \yii::$app->request->Get();
        $getAcademicYearData = AcademicYear::find()->orderby(['id' => SORT_DESC])->asArray()->all();

        $academicYearList = [];
        foreach ($getAcademicYearData as $academicData) {
            $academicYearListDataList = [];
            $academicYearListDataList['id'] = $academicData['id'];
            $academicYearListDataList['academicYear'] = ucfirst($academicData['academic_year']);
            $academicYearListDataList['description'] = ucfirst($academicData['description']);
            $academicYearList[] = $academicYearListDataList;
        }
        try {
            if (!empty($academicYearList)) {

                $result['Response'] = "Success";
                $result['code'] = 200;
                $result['msg'] = "Get Academic Year Successfully";
                $result['data'] = $academicYearList;
            } else {
                $result['Response'] = "Failed";
                $result['code'] = 401;
                $result['data'] = "No Academic Year Exist";
            }
        } catch (\Exception $e) {
            $result['Response'] = "Failed";
            $result['code'] = 401;
            $result['message'] = 'Unexpected Error';
            pr($e);
        }
        // pr($result);
        echo json_encode($result);
        die();
    }

    public function actionCreateReferenceType()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $postData = \yii::$app->request->post();
        //    pr($postData);

        $referenceType = new ReferenceType;

        $referenceType->reference_type = $postData['referenceType'];
        $referenceType->description = $postData['description'];

        try {
            if (!$referenceType->save()) {
                pr($referenceType->getErrors());
                $result['msg'] = "Reference type not created";
                $result['Response'] = "failed";
            } else {
                $result['msg'] = "Reference type created successfully";
                $result['Response'] = "ok";
                $result['data'] = $referenceType;
            }
        } catch (\Exception $e) {
            $result['Response'] = "failed";
            $result['message'] = 'Unexpected Error';
            pr($e);
        }

        echo json_encode($result);
        die();
    }

    public function actionUpdateReferenceType()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $postData = \yii::$app->request->post();
        //  pr($postData);

        $referenceType = ReferenceType::find()->where(['id' => $postData['id']])->one();
        $referenceType->reference_type = $postData['referenceType'];
        $referenceType->description = $postData['description'];

        try {
            if (!$referenceType->save()) {
                pr($referenceType->getErrors());
                $result['msg'] = "Reference type not updated";
                $result['Response'] = "failed";
            } else {
                $result['msg'] = "Reference type updated successfully";
                $result['Response'] = "ok";
                $result['data'] = $referenceType;
            }
        } catch (\Exception $e) {
            $result['Response'] = "failed";
            $result['message'] = 'Unexpected Error';
            pr($e);
        }

        echo json_encode($result);
        die();
    }

    public function actionDeleteReferenceType()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $postData = \yii::$app->request->post();
        // pr($postData);
        $referenceType = ReferenceType::deleteAll(['id' => $postData['id']]);
        try {
            if ($referenceType != 0) {
                // pr($attendance->getErrors());
                $result['msg'] = "Reference type not Deleted";
                $result['Response'] = "failed";
            } else {
                $result['msg'] = "Reference type Deleted Successfully";
                $result['Response'] = "ok";
                $result['data'] = $referenceType;
            }
        } catch (\Exception $e) {
            $result['Response'] = "failed";
            $result['message'] = 'Unexpected Error';
            pr($e);
        }

        echo json_encode($result);
        die();
    }

    public function actionGetReferenceTypeDetails()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $getData = \yii::$app->request->Get();
        $getReferenceTypeData = ReferenceType::find()->orderby(['id' => SORT_DESC])->asArray()->all();

        $referenceTypeList = [];
        foreach ($getReferenceTypeData as $referenceData) {
            $referenceDataList = [];
            $referenceDataList['id'] = $referenceData['id'];
            $referenceDataList['referenceType'] = ucfirst($referenceData['reference_type']);
            $referenceDataList['description'] = ucfirst($referenceData['description']);
            $referenceTypeList[] = $referenceDataList;
        }
        try {
            if (!empty($referenceTypeList)) {

                $result['Response'] = "Success";
                $result['code'] = 200;
                $result['msg'] = "Get Reference Types Successfully";
                $result['data'] = $referenceTypeList;
            } else {
                $result['Response'] = "Failed";
                $result['code'] = 401;
                $result['data'] = "No Reference Type Exist";
            }
        } catch (\Exception $e) {
            $result['Response'] = "Failed";
            $result['code'] = 401;
            $result['message'] = 'Unexpected Error';
            pr($e);
        }
        echo json_encode($result);
        die();
    }
    public function actionCreateDesignation()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $postData = \yii::$app->request->post();
        //    pr($postData);

        $designation = new Designation;

        $designation->designation = $postData['designation'];
        $designation->description = $postData['description'];
// pr($designation);
        try {
            if (!$designation->save()) {
                pr($designation->getErrors());
                $result['msg'] = "Designation not created";
                $result['Response'] = "failed";
            } else {
                $result['msg'] = "Designation created successfully";
                $result['Response'] = "ok";
                $result['data'] = $designation;
            }
        } catch (\Exception $e) {
            $result['Response'] = "failed";
            $result['message'] = 'Unexpected Error';
            pr($e);
        }

        echo json_encode($result);
        die();
    }

    public function actionUpdateDesignation()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $postData = \yii::$app->request->post();
        //  pr($postData);

        $designation = Designation::find()->where(['id' => $postData['id']])->one();
        $designation->designation = $postData['designation'];
        $designation->description = $postData['description'];

        try {
            if (!$designation->save()) {
                pr($designation->getErrors());
                $result['msg'] = "Designation not updated";
                $result['Response'] = "failed";
            } else {
                $result['msg'] = "Designation updated successfully";
                $result['Response'] = "ok";
                $result['data'] = $designation;
            }
        } catch (\Exception $e) {
            $result['Response'] = "failed";
            $result['message'] = 'Unexpected Error';
            pr($e);
        }

        echo json_encode($result);
        die();
    }

    public function actionDeleteDesignation()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $postData = \yii::$app->request->post();
        // pr($postData);
        $designation = Designation::deleteAll(['id' => $postData['id']]);
        // pr($designation);
        try {
            if ($designation != 1) {
                // pr($attendance->getErrors());
                $result['msg'] = "Designation not Deleted";
                $result['Response'] = "failed";
            } else {
                $result['msg'] = "Designation Deleted Successfully";
                $result['Response'] = "ok";
                $result['data'] = $designation;
            }
        } catch (\Exception $e) {
            $result['Response'] = "failed";
            $result['message'] = 'Unexpected Error';
            pr($e);
        }

        echo json_encode($result);
        die();
    }

    public function actionGetDesignationDetails()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $getData = \yii::$app->request->Get();
        $getDesignationData = Designation::find()->orderby(['id' => SORT_DESC])->asArray()->all();

        $designationList = [];
        foreach ($getDesignationData as $designationData) {
            $designationDataList = [];
            $designationDataList['id'] = $designationData['id'];
            $designationDataList['designation'] = ucfirst($designationData['designation']);
            $designationDataList['description'] = ucfirst($designationData['description']);
            $designationList[] = $designationDataList;
        }
        try {
            if (!empty($designationList)) {

                $result['Response'] = "Success";
                $result['code'] = 200;
                $result['msg'] = "Get Designation Details Successfully";
                $result['data'] = $designationList;
            } else {
                $result['Response'] = "Failed";
                $result['code'] = 401;
                $result['data'] = "No Designation Exist";
            }
        } catch (\Exception $e) {
            $result['Response'] = "Failed";
            $result['code'] = 401;
            $result['message'] = 'Unexpected Error';
            pr($e);
        }
        echo json_encode($result);
        die();
    }

    public function actionCreateCategory()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $postData = \yii::$app->request->post();
        //    pr($postData);

        $category = new Category;

        $category->category = $postData['category'];
        $category->description = $postData['description'];

        try {
            if (!$category->save()) {
                pr($category->getErrors());
                $result['msg'] = "Category  not created";
                $result['Response'] = "failed";
            } else {
                $result['msg'] = "Category  created successfully";
                $result['Response'] = "ok";
                $result['data'] = $category;
            }
        } catch (\Exception $e) {
            $result['Response'] = "failed";
            $result['message'] = 'Unexpected Error';
            pr($e);
        }

        echo json_encode($result);
        die();
    }

    public function actionUpdateCategory()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $postData = \yii::$app->request->post();
        //  pr($postData);

        $category = Category::find()->where(['id' => $postData['id']])->one();
        $category->category = $postData['category'];
        $category->description = $postData['description'];

        try {
            if (!$category->save()) {
                pr($category->getErrors());
                $result['msg'] = "category  not updated";
                $result['Response'] = "failed";
            } else {
                $result['msg'] = "category updated successfully";
                $result['Response'] = "ok";
                $result['data'] = $category;
            }
        } catch (\Exception $e) {
            $result['Response'] = "failed";
            $result['message'] = 'Unexpected Error';
            pr($e);
        }

        echo json_encode($result);
        die();
    }

    public function actionDeleteCategory()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $postData = \yii::$app->request->post();
        // pr($postData);
        $category = Category::deleteAll(['id' => $postData['id']]);
        try {
            if ($category != 0) {
                // pr($attendance->getErrors());
                $result['msg'] = "Category not Deleted";
                $result['Response'] = "failed";
            } else {
                $result['msg'] = "category Deleted Successfully";
                $result['Response'] = "ok";
                $result['data'] = $category;
            }
        } catch (\Exception $e) {
            $result['Response'] = "failed";
            $result['message'] = 'Unexpected Error';
            pr($e);
        }

        echo json_encode($result);
        die();
    }

    public function actionGetCategoryDetails()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $getData = \yii::$app->request->Get();
        $getCategoryData = Category::find()->orderby(['id' => SORT_DESC])->asArray()->all();

        $categoryList = [];
        foreach ($getCategoryData as $categoryData) {
            $categoryDataList = [];
            $categoryDataList['id'] = $categoryData['id'];
            $categoryDataList['category'] = ucfirst($categoryData['category']);
            $categoryDataList['description'] = ucfirst($categoryData['description']);
            $categoryList[] = $categoryDataList;
        }
        try {
            if (!empty($categoryList)) {

                $result['Response'] = "Success";
                $result['code'] = 200;
                $result['msg'] = "Get Category Successfully";
                $result['data'] = $categoryList;
            } else {
                $result['Response'] = "Failed";
                $result['code'] = 401;
                $result['data'] = "No Category Exist";
            }
        } catch (\Exception $e) {
            $result['Response'] = "Failed";
            $result['code'] = 401;
            $result['message'] = 'Unexpected Error';
            pr($e);
        }
        echo json_encode($result);
        die();
    }

    public function actionCreateItem()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $postData = \yii::$app->request->post();
        //    pr($postData);

        $item = new Item;

        $item->item = $postData['item'];
        $item->description = $postData['description'];

        try {
            if (!$item->save()) {
                pr($item->getErrors());
                $result['msg'] = "item  not created";
                $result['Response'] = "failed";
            } else {
                $result['msg'] = "item  created successfully";
                $result['Response'] = "ok";
                $result['data'] = $item;
            }
        } catch (\Exception $e) {
            $result['Response'] = "failed";
            $result['message'] = 'Unexpected Error';
            pr($e);
        }

        echo json_encode($result);
        die();
    }

    public function actionUpdateItem()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $postData = \yii::$app->request->post();
        //  pr($postData);

        $item = Item::find()->where(['id' => $postData['id']])->one();
        $item->item = $postData['item'];
        $item->description = $postData['description'];

        try {
            if (!$item->save()) {
                pr($item->getErrors());
                $result['msg'] = "item  not updated";
                $result['Response'] = "failed";
            } else {
                $result['msg'] = "item updated successfully";
                $result['Response'] = "ok";
                $result['data'] = $item;
            }
        } catch (\Exception $e) {
            $result['Response'] = "failed";
            $result['message'] = 'Unexpected Error';
            pr($e);
        }

        echo json_encode($result);
        die();
    }

    public function actionDeleteItem()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $postData = \yii::$app->request->post();
        // pr($postData);
        $item = Item::deleteAll(['id' => $postData['id']]);
        try {
            if ($item != 0) {
                // pr($attendance->getErrors());
                $result['msg'] = "Item not Deleted";
                $result['Response'] = "failed";
            } else {
                $result['msg'] = "Item Deleted Successfully";
                $result['Response'] = "ok";
                $result['data'] = $item;
            }
        } catch (\Exception $e) {
            $result['Response'] = "failed";
            $result['message'] = 'Unexpected Error';
            pr($e);
        }

        echo json_encode($result);
        die();
    }

    public function actionGetItemDetails()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $getData = \yii::$app->request->Get();
        $getItemData = Item::find()->orderby(['id' => SORT_DESC])->asArray()->all();

        $itemList = [];
        foreach ($getItemData as $itemData) {
            $itemDataList = [];
            $itemDataList['id'] = $itemData['id'];
            $itemDataList['item'] = ucfirst($itemData['item']);
            $itemDataList['description'] = ucfirst($itemData['description']);
            $itemList[] = $itemDataList;
        }
        try {
            if (!empty($itemList)) {

                $result['Response'] = "Success";
                $result['code'] = 200;
                $result['msg'] = "Get Item Successfully";
                $result['data'] = $itemList;
            } else {
                $result['Response'] = "Failed";
                $result['code'] = 401;
                $result['data'] = "No Item Exist";
            }
        } catch (\Exception $e) {
            $result['Response'] = "Failed";
            $result['code'] = 401;
            $result['message'] = 'Unexpected Error';
            pr($e);
        }
        echo json_encode($result);
        die();
    }
    public function actionCreateExam()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $postData = \yii::$app->request->post();
        $exam = new Exam;
        $exam->exam = $postData['exam'];
        $exam->description = $postData['description'];

        try {
            if (!$exam->save()) {
                pr($exam->getErrors());
                $result['msg'] = "Student group not created";
                $result['Response'] = "failed";
            } else {
                $result['msg'] = "Student group created successfully";
                $result['Response'] = "ok";
                $result['data'] = $exam;
            }
        } catch (\Exception $e) {
            $result['Response'] = "failed";
            $result['message'] = 'Unexpected Error';
            pr($e);
        }

        echo json_encode($result);
        die();
    }
    // Update
    public function actionUpdateExam()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $postData = \yii::$app->request->post();
        //  pr($postData);
        $exam = Exam::find()->where(['id' => $postData['id']])->one();
        $exam->exam = $postData['exam'];
        $exam->description = $postData['description'];

        try {
            if (!$exam->save()) {
                pr($exam->getErrors());
                $result['msg'] = "Student group not updated";
                $result['Response'] = "failed";
            } else {
                $result['msg'] = "Student group updated successfully";
                $result['Response'] = "ok";
                $result['data'] = $exam;
            }
        } catch (\Exception $e) {
            $result['Response'] = "failed";
            $result['message'] = 'Unexpected Error';
            pr($e);
        }

        echo json_encode($result);
        die();
    }

    // file upload   
    public function actionCreateRenewal()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $postData = \yii::$app->request->post();
// pr($postData);
        $renewal = new Renewal;
        $checklogo = $_FILES;
        // pr($checklogo);

            // if (!empty($checklogo)) {
            //    $invoice = UploadedFile::getInstance($model, 'company_logo');
            //    if ($model->company_logo = $invoice) {
            //         $filename = 'lib/img/system/';
            //         $filenameDoc = $filename . $model->company_logo->baseName . '_' . time() . '.' . $model->company_logo->extension;
            //     }
            //     $model->company_logo->saveAs($filenameDoc);
            //     $model->company_logo = $model->company_logo->baseName . '_' . time() . '.' . $model->company_logo->extension;
            // } else {
            //       $model->company_logo = $companyLogo;
            //     }
        $renewal->start_date = isset($postData['start_date']) ? $postData['start_date'] : '';
        $renewal->expiry_date = isset($postData['expiry_date']) ? $postData['expiry_date'] : '';
        $renewal->status = isset($postData['status']) ? $postData['status'] : '';
        $renewal->reminder_days = isset($postData['reminder_days']) ? $postData['reminder_days'] : '';

        try {
            if (!$renewal->save()) {
                $result['msg'] = "Renewal is not created";
                $result['Response'] = "failed";
                $result['errors'] = $renewal->getErrors();
            } else {
                $result['msg'] = "Renewal is created successfully";
                $result['Response'] = "ok";
                $result['data'] = $renewal;
            }
        } catch (\Exception $e) {
            $result['Response'] = "failed";
            $result['message'] = 'Unexpected Error';
            $result['error'] = $e->getMessage();
        }

       
        echo json_encode($result);
        die();
    }


    // public function actionGetRenewalDetails()
    // {
    //     \Yii::$app->response->format = Response::FORMAT_JSON;

    //     // Example data (replace with your logic)
    //     $data = [
    //         'total' => 10,
    //         'data' => [
    //             ['id' => 1, 'Document Name' => 'Start Date', 'Expiry Date' => 'Status', 'Reminder Days'],
    //             ['id' => 2, 'documentName' => 'Document 2', 'startDate' => '2023-10-02', 'expiryDate' => '2023-12-31', 'status' => 'Inactive'],
    //         ],
    //     ];

    //     return $data;
    // }

}
