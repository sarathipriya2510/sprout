<?php

namespace app\controllers;

use app\components\ApiHelper;
use app\components\Helper;
use app\models\AppUser;
use app\models\Employees;
use app\models\EmployeeSalary;
use app\models\SalaryHistory;
use yii\helpers\ArrayHelper;
use app\models\Transaction;
use Yii;

class EmployeesApiController extends \yii\rest\Controller
{
    public function actionCreateEmployee()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $postData = \yii::$app->request->post();
        // pr($postData);
        $model = new Employees;
        $model->employee_id = isset($postData['employeeId']) ? $postData['employeeId'] : '';
        $model->employee_name = isset($postData['employeeName']) ? $postData['employeeName'] : '';
        $model->gender = isset($postData['gender']) ? $postData['gender'] : '';
        $model->mobile_number = isset($postData['mobileNumber']) ? $postData['mobileNumber'] : '';
        $model->emergency_contact_number = isset($postData['emergencyNumber']) ? $postData['emergencyNumber'] : '';
        $model->date_of_birth = isset($postData['dob']) ? date('Y-m-d', strtotime($postData['dob'])) : '';
        $model->designation = isset($postData['designation']) ? $postData['designation'] : '';
        $model->email = isset($postData['email']) ? $postData['email'] : '';
        $model->joining_date = isset($postData['joiningDate']) ? date('Y-m-d', strtotime($postData['joiningDate'])) : '';
        $model->probation_period_date = isset($postData['probationDate']) ? date('Y-m-d', strtotime($postData['probationDate'])) : '';
        $model->basic_salary = isset($postData['salary']) ? $postData['salary'] : '';
        $model->status = isset($postData['status']) ? $postData['status'] : '';
        $model->class_taken = isset($postData['classTaken']) ? $postData['classTaken'] : '';
        $model->street = isset($postData['street']) ? $postData['street'] : '';
        $model->city = isset($postData['city']) ? $postData['city'] : '';
        $model->pincode = isset($postData['pincode']) ? $postData['pincode'] : '';
        $model->aadhar_number = isset($postData['aadharNumber']) ? $postData['aadharNumber'] : '';
        $model->account_number = isset($postData['accountNumber']) ? $postData['accountNumber'] : '';
        $model->ifs_code = isset($postData['ifscode']) ? $postData['ifscode'] : '';
        $model->bank_name = isset($postData['bankName']) ? $postData['bankName'] : '';
        $model->branch_name = isset($postData['branchName']) ? $postData['branchName'] : '';
        $model->remarks = isset($postData['remarks']) ? $postData['remarks'] : '';


        try {
            if (!$model->save()) {
                pr($model->getErrors());
                $result['msg'] = "Employee details not created";
                $result['Response'] = "failed";
            } else {
                $result['msg'] = "Employee details created successfully";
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

    public function actionUpdateEmployee()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $postData = \yii::$app->request->post();
        //  pr($postData);

        $model = Employees::find()->where(['id' => $postData['id']])->one();
        $model->employee_id = isset($postData['employeeId']) ? $postData['employeeId'] : '';
        $model->employee_name = isset($postData['employeeName']) ? $postData['employeeName'] : '';
        $model->gender = isset($postData['gender']) ? $postData['gender'] : '';
        $model->mobile_number = isset($postData['mobileNumber']) ? $postData['mobileNumber'] : '';
        $model->emergency_contact_number = isset($postData['emergencyNumber']) ? $postData['emergencyNumber'] : '';
        $model->date_of_birth = isset($postData['dob']) ? date('Y-m-d', strtotime($postData['dob'])) : '';
        $model->designation = isset($postData['designation']) ? $postData['designation'] : '';
        $model->email = isset($postData['email']) ? $postData['email'] : '';
        $model->joining_date = isset($postData['joiningDate']) ? date('Y-m-d', strtotime($postData['joiningDate'])) : '';
        $model->probation_period_date = isset($postData['probationDate']) ? date('Y-m-d', strtotime($postData['probationDate'])) : '';
        if (!empty($postData['relievingDate'])) {
            $model->relieving_date =  date('Y-m-d', strtotime($postData['relievingDate']));
        } else {
            $model->relieving_date = NULL;
        }

        $model->basic_salary = isset($postData['salary']) ? $postData['salary'] : '';
        $model->status = isset($postData['status']) ? $postData['status'] : '';
        $model->class_taken = isset($postData['classTaken']) ? $postData['classTaken'] : '';
        $model->street = isset($postData['street']) ? $postData['street'] : '';
        $model->city = isset($postData['city']) ? $postData['city'] : '';
        $model->pincode = isset($postData['pincode']) ? $postData['pincode'] : '';
        $model->aadhar_number = isset($postData['aadharNumber']) ? $postData['aadharNumber'] : '';
        $model->account_number = isset($postData['accountNumber']) ? $postData['accountNumber'] : '';
        $model->ifs_code = isset($postData['ifscode']) ? $postData['ifscode'] : '';
        $model->bank_name = isset($postData['bankName']) ? $postData['bankName'] : '';
        $model->branch_name = isset($postData['branchName']) ? $postData['branchName'] : '';
        $model->remarks = isset($postData['remarks']) ? $postData['remarks'] : '';
        try {
            if (!$model->save()) {
                pr($model->getErrors());
                $result['msg'] = "Employee details not updated";
                $result['Response'] = "failed";
            } else {
                $result['msg'] = "Employee details updated successfully";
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

    public function actionGetEmployeeDetails()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $getData = \yii::$app->request->Get();
        $getEmployeesData = Employees::find()->orderby(['id' => SORT_DESC])->asArray()->all();
        $employeesList = [];
        foreach ($getEmployeesData as $employeeData) {
            $employeesDataList = [];
            $employeesDataList['id'] = $employeeData['id'];
            $employeesDataList['employeeName'] = isset($employeeData['employee_name']) ? ucfirst($employeeData['employee_name']) : '';
            $employeesDataList['designation'] = isset($employeeData['designation']) ? \app\components\Helper::getDesignation($employeeData['designation']) : '';
            $employeesDataList['mobileNumber'] = isset($employeeData['mobile_number']) ? $employeeData['mobile_number'] : '';
            $employeesList[] = $employeesDataList;
        }
        try {
            if (!empty($employeesList)) {

                $result['Response'] = "Success";
                $result['code'] = 200;
                $result['msg'] = "Get Course Names Successfully";
                $result['data'] = $employeesList;
            } else {
                $result['Response'] = "Failed";
                $result['code'] = 401;
                $result['data'] = "No Course Names Exist";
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
    public function actionUpdateSalary()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $postData = \yii::$app->request->post();
        //  pr($postData);

        $model = Employees::find()->where(['id' => $postData['id']])->one();

        $lastUpdatedSalary = 0;
        if ($model['basic_salary'] !== '') {
            $lastUpdatedSalary = $model['basic_salary'];
        }
        $model3 = new SalaryHistory();
        $model3->employee_id = isset($postData['id']) ? $postData['id'] : '';
        $model3->salary_updated_date = isset($postData['salaryUpdatedDate']) ? date('Y-m-d', strtotime($postData['salaryUpdatedDate'])) : '';
        $model3->last_updated_salary = $lastUpdatedSalary;
        $model3->current_salary = isset($postData['currentSalary']) ? $postData['currentSalary'] : '';
        $model3->remarks = isset($postData['remarks']) ? $postData['remarks'] : '';
        if ($model3->save()) {
            $model->basic_salary = isset($postData['currentSalary']) ? $postData['currentSalary'] : '';
            try {
                if ($model->save()) {
                    $getHistoryList = SalaryHistory::find()->asArray()->all();
                    $result['Response'] = "Success";
                    $result['code'] = 200;
                    $result['msg'] = "Salary Updated Successfully";
                    $result['data'] = $getHistoryList;
                } else {
                    $result['Response'] = "Failed";
                    $result['code'] = 401;
                    $result['data'] = "No Course Names Exist";
                }
            } catch (\Exception $e) {
                $result['Response'] = "Failed";
                $result['code'] = 401;
                $result['message'] = 'Unexpected Error';
                pr($e);
            }
        } else {
            pr($model3->getErrors());
        }




        echo json_encode($result);
        die();
    }

    public function actionSalaryPay()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $postData = \yii::$app->request->post();
        //  pr($postData);

        $model = Employees::find()->where(['id' => $postData['id']])->one();

        $lastUpdatedSalary = 0;
        if ($model['basic_salary'] !== '') {
            $lastUpdatedSalary = $model['basic_salary'];
        }

        if ($model->save()) {

            $salaryHistory = new SalaryHistory();
            $salaryHistory->employee_id = isset($postData['id']) ? $postData['id'] : '';
            $salaryHistory->salary_updated_date = isset($postData['salaryUpdatedDate']) ? date('Y-m-d', strtotime($postData['salaryUpdatedDate'])) : '';
            $salaryHistory->last_updated_salary = $lastUpdatedSalary;
            $salaryHistory->current_salary = isset($postData['currentSalary']) ? $postData['currentSalary'] : '';
            $salaryHistory->remarks = isset($postData['remarks']) ? $postData['remarks'] : '';
            if ($salaryHistory->save()) {
                $transaction = new Transaction();
                $transaction->expense_category_id = 1;
                $transaction->employee_id = isset($postData['id']) ? $postData['id'] : '';
                $transaction->transaction_date = isset($postData['salaryUpdatedDate']) ? date('Y-m-d', strtotime($postData['salaryUpdatedDate'])) : '';
                $transaction->amount = isset($postData['currentSalary']) ? $postData['currentSalary'] : '';
                $transaction->total_amount = isset($postData['currentSalary']) ? $postData['currentSalary'] : '';
                $transaction->type = 2;
                $transaction->academic_year = isset($_SESSION['academicYearId']) ? $_SESSION['academicYearId'] : '';
                $transaction->source_type = 2;
                $transaction->transaction_type = 2;
                $transaction->bank_id = isset($postData['bankAccount']) ? $postData['bankAccount'] : '';
                $transaction->payment_mode = isset($postData['paymentMode']) ? $postData['paymentMode'] : '';
                $transaction->remarks = isset($postData['remarks']) ? $postData['remarks'] : '';
                if ($transaction->save()) {
                    $model->basic_salary = isset($postData['currentSalary']) ? $postData['currentSalary'] : '';
                    try {
                        if ($model->save()) {
                            $getHistoryList = SalaryHistory::find()->asArray()->all();
                            $result['Response'] = "Success";
                            $result['code'] = 200;
                            $result['msg'] = "Get Course Names Successfully";
                            $result['data'] = $getHistoryList;
                        } else {
                            $result['Response'] = "Failed";
                            $result['code'] = 401;
                            $result['data'] = "No Course Names Exist";
                        }
                    } catch (\Exception $e) {
                        $result['Response'] = "Failed";
                        $result['code'] = 401;
                        $result['message'] = 'Unexpected Error';
                        pr($e);
                    }
                }
            }

            // }
            // else{

            //     pr($model2->getErrors());
            // }

        } else {
            pr($model->getErrors());
        }
        echo json_encode($result);
        die();
    }

    public function actionGetBankBalance()
    {
        $bankAccount = isset($_REQUEST['bankAccount']) ? $_REQUEST['bankAccount'] : '';
        $bankBalance = \app\components\Helper::getCurrentBankBalance($bankAccount);
        //   pr($bankBalance);
        $data = [0 => $bankBalance];
        echo json_encode($data);
        exit();
    }

    public function actionGetSalaryHistory($id)
    {
        $paymentModeList = \Yii::$app->params['paymentMode'];
        $courseNameDataList = [];
        $employeeSalaryData = Transaction::find()->where(['employee_id' => $id])->andwhere(['source_type' => 2])->orderby(['id' => SORT_DESC])->asArray()->all();
        if (!empty($employeeSalaryData)) {
            foreach ($employeeSalaryData as $salaryData) {
                $courseDataList['paymentDate'] = isset($salaryData['transaction_date']) ? date('d-m-Y', strtotime($salaryData['transaction_date'])) : '';
                $courseDataList['paymentMode'] = isset($salaryData['payment_mode']) ? $paymentModeList[$salaryData['payment_mode']] : '';
                $courseDataList['salary'] = isset($salaryData['total_amount']) ? $salaryData['total_amount'] : '';
                $courseDataList['remarks'] = isset($salaryData['remarks']) ? ucfirst($salaryData['remarks']) : '';
                $courseNameDataList[] = $courseDataList;
            }
            try {
                if (!empty($courseNameDataList)) {

                    $result['Response'] = "Success";
                    $result['code'] = 200;
                    $result['msg'] = "Get Employee Salary Details Successfully";
                    $result['data'] = $courseNameDataList;
                } else {
                    $result['Response'] = "Failed";
                    $result['code'] = 401;
                    $result['data'] = "No Material Purchase Order Exist";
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
    }

    public function actionEnableAppuser()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $postData = json_decode(file_get_contents('php://input'), true);

        if (empty($postData['id'])) {
            return ['success' => false, 'message' => 'Employee ID not provided.'];
        }

        $employeeId = $postData['id'];
        $status = $postData['status'] ?? 1;

        // Try to find AppUser linked to this employee
        $checkAppUser = AppUser::find()
            ->where(['employee_id' => $employeeId])
            ->one();
        if (!empty($checkAppUser)) {
            // Update existing AppUser's status
            $checkAppUser->status = $status;

            if ($checkAppUser->save()) {
                return ['success' => true, 'message' => 'AppUser status updated successfully.'];
            } else {
                return ['success' => false, 'errors' => $checkAppUser->getErrors()];
            }
        } else {
            // AppUser not found – create new
            $employee = Employees::findOne($employeeId);
            if (!$employee) {
                return ['success' => false, 'message' => 'Employee not found.'];
            }

            $newAppUser = new AppUser();
            $newAppUser->user_id = $employee->mobile_number;
            $newAppUser->password = Yii::$app->security->generatePasswordHash('1234');
            $newAppUser->employee_id = $employeeId;
            $newAppUser->status = $status;

            if ($newAppUser->save()) {
                return ['success' => true, 'message' => 'New AppUser created successfully.'];
            } else {
                return ['success' => false, 'errors' => $newAppUser->getErrors()];
            }
        }
    }

    public function actionResetPassword()
    {
        $postData = ApiHelper::GetPostData();
        if (empty($postData['userId']) || empty($postData['schoolCode']) || empty($postData['password'])) {
            return [
                'Status' => "Failed",
                "code" => "401",
                "message" => " requried data missing"
            ];
        }
        $employeeId = $postData['userId'] ?? null;
        $school_code = $postData['schoolCode'] ?? '';
        $password = $postData['password'];

        $tableappuser = Yii::$app->db->quoteTableName($school_code . 'app_users');
        // $model = Employees::findOne($employeeId);

        // Example: Fetch user by user_id or employee_id
        $rowsAffected = \Yii::$app->db2->createCommand()
            ->update($tableappuser, [
                'password' => Yii::$app->security->generatePasswordHash($password),
                'reset_password' => 0

            ], [
                'user_id' => $employeeId,
            ])->execute();

        if ($rowsAffected > 0) {
            return [
                "Status" => "Success",
                "code" => 200,
                "message" => " Password updated successfully"
            ];
        }else{
            return[
                'Status' => "Failed",
                "code" => "401",
                "message" => "Not changed"
            ];
        }
    }
}
