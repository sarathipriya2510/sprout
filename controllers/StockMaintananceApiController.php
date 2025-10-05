<?php

namespace app\controllers;

use app\components\Helper;
use app\models\MaterialPurchaseMaster;
use app\models\MaterialPurchaseItems;
use app\models\MaterialDistributionMaster;
use app\models\MaterialDistributionItems;
use yii\web\NotFoundHttpException;
use app\models\StockMaintanance;
use app\models\StudentKit;
use app\models\Transaction;
use app\models\PurchasePayment;
use yii\helpers\ArrayHelper;
use app\models\Item;
use app\models\StockoutItems;
use app\models\StockoutMaster;
use Yii;

class StockMaintananceApiController extends \yii\rest\Controller
{

    public function actionCreateMaterialPurchase()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $postData = \yii::$app->request->post();
        // pr($postData);
        date_default_timezone_set('Asia/Kolkata');
        $orderDate = date('Y-m-d', strtotime($postData['date']));
        $orderDateWithTime = $orderDate . ' ' . date('H:i:s');
        $model1 = new MaterialPurchaseMaster();
        $LastRecord = MaterialPurchaseMaster::find()->orderBy(['id' => SORT_DESC])->asArray()->one();
        if (!empty($LastRecord)) {
            $materialPurchaseMasterId = $LastRecord['id'] + 1;
        } else {
            $materialPurchaseMasterId = 1;
        }
        // pr($_SESSION);
        $companyInfo = \app\components\Helper::getCompanyInfo();
        $receiptNumber = $companyInfo['material_purchase_prefix'] . '/' . $materialPurchaseMasterId . '/' . date('Y');
        $model1->academic_year_id = isset($_SESSION['academicYearId']) ? $_SESSION['academicYearId']:'';
        $model1->supplier_id = isset($postData['supplierId']) ? $postData['supplierId'] : '';
        $model1->receipt_number = isset($receiptNumber) ? $receiptNumber : '';
        $model1->purchase_date = isset($postData['date']) ? $orderDateWithTime : '';
          if($postData['orderStatus']==1){
        $model1->received_date = isset($postData['date']) ? $orderDateWithTime : '';
        }
        $model1->order_status = isset($postData['orderStatus']) ? $postData['orderStatus'] : '';
        $model1->gst_type = isset($postData['gst_type']) ? $postData['gst_type'] : '';
        $model1->remarks = isset($postData['description']) ? $postData['description'] : '';
        $model1->sub_total = isset($postData['subtotal']) ? $postData['subtotal'] : '';
        $model1->gst_amount = isset($postData['gstAmount']) ? $postData['gstAmount'] : '';
        $model1->discount = isset($postData['discountAmount']) ? $postData['discountAmount'] : '';
        $model1->grand_total = isset($postData['grandtotal']) ? $postData['grandtotal'] : '';
      
        if (!$model1->save()) {
            pr($model1->getErrors());
        }
        $materialPurchaseItemsContainer = $this->invoiceReformat($postData['MaterialPurchaseItems']);
        // pr($materialPurchaseItemsContainer);
        foreach ($materialPurchaseItemsContainer as $purchaseItemsData) {
            $model2 = new MaterialPurchaseItems();
            $model2->purchase_master_id = $model1->id;
            $model2->academic_year_id = isset($_SESSION['academicYearId']) ? $_SESSION['academicYearId']:'';
            $model2->purchase_date = isset($postData['date']) ? $orderDateWithTime : '';
            if($postData['orderStatus']==1){
            $model2->received_date = isset($postData['date']) ? $orderDateWithTime : '';  
            }
            $model2->item_id = isset($purchaseItemsData['item']) ? $purchaseItemsData['item'] : '';
            $model2->description = isset($purchaseItemsData['description']) ? $purchaseItemsData['description'] : '';
            $model2->quantity = isset($purchaseItemsData['quantity']) ? $purchaseItemsData['quantity'] : '';
            $model2->price = isset($purchaseItemsData['price']) ? $purchaseItemsData['price'] : '';
            $model2->total_amount = isset($purchaseItemsData['totalAmount']) ? $purchaseItemsData['totalAmount'] : '';
       
        try {
            if ($model2->save()) {
                if ($postData['orderStatus'] == 1) {

                    $stockquery = StockMaintanance::find()
                    ->where(['item_id' => $model2->item_id])
                    ->andwhere(['academic_year_id' => $_SESSION['academicYearId']])
                   ->asArray()->one();

                    if (empty($stockquery)) {
                        $stackmaintance = new StockMaintanance();
                        $stackmaintance->academic_year_id = $_SESSION['academicYearId'];
                       
                        $stackmaintance->item_id = $model2->item_id;
                        $stackmaintance->item_count = $purchaseItemsData['quantity'];
                        if (!$stackmaintance->save()) {
                            pr($stackmaintance->getErrors());
                        }
                    } else {
                        $id1 = $stockquery['id'];
                        $stackmaintance = StockMaintanance::findOne($id1);
                        $stackmaintance->academic_year_id = $_SESSION['academicYearId'];
                      
                        $stackmaintance->item_id = $model2->item_id;
                        $updatedStock = $purchaseItemsData['quantity'] + $stackmaintance['item_count'];
                        $stackmaintance->item_count = $updatedStock;
                        if (!$stackmaintance->save()) {
                            pr($stackmaintance->getErrors());
                        }
                    }
                }
                $result['msg'] = "Material Purchase Order Created Successfully";
                $result['code'] = 200;
                $result['response'] = "Success";
                $result['data'] = $model2;
                
            } else {
                pr($model2->getErrors());
                $result['msg'] = "Failed to Create Material Purchase Order";
                $result['code'] = 401;
                $result['response'] = "Failed";
            }
        } catch (\Exception $e) {
            $result['response'] = "Failed";
            $result['code'] = 401;
            $result['message'] = 'Unexpected Error';
            pr($e);
        }
    }
        return [
            'data' => $model1

        ]; 
    }

    public function actionCreatePurchaseOrderPayment()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $postData = \yii::$app->request->post();
        // pr($postData);
        date_default_timezone_set('Asia/Kolkata');
        $paymentDate=date('Y-m-d', strtotime($postData['paymentDate']));
        $dateWithTime= $paymentDate.' '.date('H:i:s');

        $purchasePayment=new PurchasePayment();
        $purchasePayment->purchase_master_id=$postData['purchaseMasterId'];
        $purchasePayment->payment_date= isset($postData['paymentDate'])?$dateWithTime:'';
        $purchasePayment->payment_mode=isset($postData['paymentMode'])?$postData['paymentMode']:'';
        $purchasePayment->bank_account_id = isset($postData['bankAccount'])?$postData['bankAccount']:'';
        $purchasePayment->paid_amount=isset($postData['totalAmount'])?$postData['totalAmount']:'';
        $purchasePayment->payment_ref_no=isset($postData['referenceNumber'])?$postData['referenceNumber']:'';
        $purchasePayment->description=isset($postData['description'])?$postData['description']:'';
        if ($purchasePayment->save()) {
            $model= new Transaction();
            $model->type = 2;
            $model->academic_year = isset($_SESSION['academicYearId']) ? $_SESSION['academicYearId']:'';
            $model->transaction_type = 11;
            $model->source_type = 17;    
            $model->bank_id = isset($postData['bankAccount'])?$postData['bankAccount']:'';
            $model->purchase_payment_id=$purchasePayment->id;
            $model->transaction_date= isset($postData['paymentDate'])?$dateWithTime:'';
            $model->payment_mode=isset($postData['paymentMode'])?$postData['paymentMode']:'';
            $model->amount=isset($postData['totalAmount'])?$postData['totalAmount']:'';
            $model->total_amount=isset($postData['totalAmount'])?$postData['totalAmount']:'';
            $model->payment_reference_number=isset($postData['referenceNumber'])?$postData['referenceNumber']:'';
            $model->remarks=isset($postData['description'])?$postData['description']:'';
            
                try {
                    if (!$model->save()) {
                       
                        pr($model->getErrors());
                        $result['msg'] = "Failed to Create Payment";
                        $result['code'] = 401;
                        $result['response']="Failed";
                        }else{
                        $result['msg'] ="Payment Created Successfully";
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
            }else{
                pr($purchasePayment->getErrors());
            }
        
        
       
             
    echo json_encode($result);
    die();
    }

    public function actionCreateStockout()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $postData = \yii::$app->request->post();
      
        date_default_timezone_set('Asia/Kolkata');
        $orderDate = date('Y-m-d', strtotime($postData['date']));
        $orderDateWithTime = $orderDate . ' ' . date('H:i:s');
        $model1 = new StockoutMaster();
        $model1->academic_year_id = isset($_SESSION['academicYearId']) ? $_SESSION['academicYearId']:'';
        $model1->class_id = isset($postData['classId']) ? $postData['classId'] : '';
        $model1->stockout_date = isset($postData['date']) ? $orderDateWithTime : '';
        $model1->section_id = isset($postData['sectionId']) ? $postData['sectionId'] : '';
        $model1->student_id = isset($postData['studentId']) ? $postData['studentId'] : '';
        $model1->description = isset($postData['description']) ? $postData['description'] : '';
          if (!$model1->save()) {
            pr($model1->getErrors());
        }
        $stockItemsContainer = $this->invoiceReformat($postData['StockoutItems']);
        
        foreach ($stockItemsContainer as $stockItemsData) {
            $model2 = new StockoutItems();
            $model2->stockout_master_id= $model1->id;
            $model2->stockout_date = isset($postData['date']) ? $orderDateWithTime : '';
            $model2->academic_year_id = isset($_SESSION['academicYearId']) ? $_SESSION['academicYearId']:'';
            $model2->item_id = isset($stockItemsData['item']) ? $stockItemsData['item'] : '';
            $model2->quantity = isset($stockItemsData['reqquantity']) ? $stockItemsData['reqquantity'] : '';
           
        try {
            if ($model2->save()) {
                $stockquery = StockMaintanance::find()
                    ->where(['item_id' => $model2->item_id])
                    
                    ->andwhere(['academic_year_id' => $_SESSION['academicYearId']])
                  ->one();
                   $id1 = $stockquery['id'];
                   $stockmaintanance = StockMaintanance::findOne($id1);
                   $stockmaintanance->item_id = $model2->item_id;
                   $stockmaintanance->academic_year_id = isset($_SESSION['academicYearId']) ? $_SESSION['academicYearId']:'';
                   $updatedStock = $stockmaintanance['item_count'] - $stockItemsData['reqquantity'];
                   $stockmaintanance->item_count = $updatedStock; 

                        if (!$stockmaintanance->save()) {
                            pr($stockmaintanance->getErrors());
                        }
                   
                $result['msg'] = "Student Kit Provided Successfully";
                $result['code'] = 200;
                $result['response'] = "Success";
                $result['data'] = $model2;
                
            } else {
                pr($model2->getErrors());
                $result['msg'] = "Failed to Provide Student Kit";
                $result['code'] = 401;
                $result['response'] = "Failed";
            }
        } catch (\Exception $e) {
            $result['response'] = "Failed";
            $result['code'] = 401;
            $result['message'] = 'Unexpected Error';
            pr($e);
        }
    }
        return [
            'data' => $model1

        ]; 
    }


    public function actionUpdateMaterialPurchase()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $postData = \yii::$app->request->post();
        // pr($postData);
        date_default_timezone_set('Asia/Kolkata');
        $orderDate = date('Y-m-d', strtotime($postData['purchase_date']));
        $orderDateWithTime = $orderDate . ' ' . date('H:i:s');
        $purchaseMaster = $this->findModel($postData['id']);
        $orderStatus = isset($postData['orderStatus']) ? $postData['orderStatus'] :'';
        $originalPurchaseOrderIds = [];
        foreach ($purchaseMaster->purchaseitems as $purchaseData) {
            $originalPurchaseOrderIds[$purchaseData['id']] = $purchaseData['id'];
        }
        $purchaseMaster->academic_year_id = isset($_SESSION['academicYearId']) ? $_SESSION['academicYearId']:'';
        $purchaseMaster->supplier_id = isset($postData['supplierId']) ? $postData['supplierId'] : '';
        $purchaseMaster->receipt_number = isset($purchaseMaster['receipt_number']) ? $purchaseMaster['receipt_number'] : '';
        $purchaseMaster->purchase_date = isset($postData['purchase_date']) ? $orderDateWithTime : '';
        if($orderStatus==1){
        $purchaseMaster->received_date = isset($postData['purchase_date']) ? $orderDateWithTime : '';
        }
        $purchaseMaster->order_status = isset($postData['orderStatus']) ? $postData['orderStatus'] : '';
        $purchaseMaster->sub_total = isset($postData['subtotal']) ? $postData['subtotal'] : '';
        $purchaseMaster->gst_amount = isset($postData['gstAmount']) ? $postData['gstAmount'] : '';
        $purchaseMaster->gst_type = isset($postData['editgst_type']) ? $postData['editgst_type'] : '';
        $purchaseMaster->remarks = isset($postData['description']) ? $postData['description'] : '';
        $purchaseMaster->discount = isset($postData['editdiscountAmount']) ? $postData['editdiscountAmount'] : '';
      
        $purchaseMaster->grand_total = isset($postData['grandtotal']) ? $postData['grandtotal'] : '';
       

    
       
        if (!$purchaseMaster->save()) {
            pr($purchaseMaster->getErrors());
        }
        $currentPurchaseOrderIds = (array_flip($postData['MaterialPurchaseItems']['id']));

        $deletedIds = [];
        foreach ($originalPurchaseOrderIds as $ids) {
            if (!array_key_exists($ids, $currentPurchaseOrderIds)) {
                $deletedIds[] = $ids;
            }
            // if ($deletedIds) {
            //     MaterialPurchaseItems::deleteAll(['id' => $deletedIds]);
            // }
        }
              if (!empty($deletedIds)) {
                foreach ($deletedIds as $getData) {
                    $getMaterialPurchaseItemsData = MaterialPurchaseItems::find()->where(['id' => $getData])->asArray()->all();
                    
                    if (!empty($getMaterialPurchaseItemsData)) {
                        foreach ($getMaterialPurchaseItemsData as $itemData) {
                          
                            $getItemId = $itemData['item_id'];

                            $getQuantity = MaterialPurchaseItems::find()->where(['id' => $itemData['id']])->asArray()->one();
                            $quantity = $getQuantity['quantity'];

                            $stock = StockMaintanance::find()->where(['item_id' => $getItemId])->andwhere(['academic_year_id' => $_SESSION['academicYearId']])->one();
                            $getNewQuantity = $stock['item_count'] - $quantity;
                            $stock->item_count = $getNewQuantity;
                            if (!$stock->save()) {
                                pr($stock->getErrors());
                            }
                        }
                    }
                }
                MaterialPurchaseItems::deleteAll(['id' => $deletedIds]);
            }
        $materialPurchaseItemsContainer = $this->invoiceReformat($postData['MaterialPurchaseItems']);
        // pr($materialPurchaseItemsContainer);
        foreach ($materialPurchaseItemsContainer as $purchaseItemsData) {
            if ($purchaseItemsData['id'] == '') {
                $purchaseItems = new MaterialPurchaseItems();
            } else {
                $purchaseItems = MaterialPurchaseItems::findOne($purchaseItemsData['id']);
            }
            $purchaseItems->purchase_master_id = $purchaseMaster->id;
            $purchaseItems->purchase_date = isset($purchaseMaster['purchase_date']) ? $purchaseMaster['purchase_date'] : '';
            if($orderStatus==1){
            $purchaseItems->received_date = isset($postData['date']) ? $orderDateWithTime : '';  
            }
            $purchaseItems->academic_year_id = isset($_SESSION['academicYearId']) ? $_SESSION['academicYearId']:'';
          
            $purchaseItems->item_id = isset($purchaseItemsData['item']) ? $purchaseItemsData['item'] : '';
            $purchaseItems->description = isset($purchaseItemsData['description']) ? $purchaseItemsData['description'] : '';
            $purchaseItems->quantity = isset($purchaseItemsData['quantity']) ? $purchaseItemsData['quantity'] : '';
            $purchaseItems->price = isset($purchaseItemsData['price']) ? $purchaseItemsData['price'] : '';
            $purchaseItems->total_amount = isset($purchaseItemsData['totalAmount']) ? $purchaseItemsData['totalAmount'] : '';

        try {
            if ($purchaseItems->save()) {
                if ($orderStatus == 1) {

                    $stockquery = StockMaintanance::find()
                    ->where(['item_id' => $purchaseItems->item_id])
                    ->andwhere(['academic_year_id' => $_SESSION['academicYearId']])
                   ->asArray()->one();

                    if (empty($stockquery)) {
                        $stackmaintance = new StockMaintanance();
                        $stackmaintance->academic_year_id = isset($_SESSION['academicYearId']) ? $_SESSION['academicYearId']:'';
                  
                        $stackmaintance->item_id = $purchaseItems->item_id;
                        $stackmaintance->item_count = $purchaseItemsData['quantity'];
                        if (!$stackmaintance->save()) {
                            pr($stackmaintance->getErrors());
                        }
                    } else {
                        $id1 = $stockquery['id'];
                        $stackmaintance = StockMaintanance::findOne($id1);
                        $stackmaintance->academic_year_id = isset($_SESSION['academicYearId']) ? $_SESSION['academicYearId']:'';
                      
                        $stackmaintance->item_id = $purchaseItems->item_id;
                        $updatedStock = $purchaseItemsData['quantity'] + $stackmaintance['item_count'];
                        $stackmaintance->item_count = $updatedStock;
                        if (!$stackmaintance->save()) {
                            pr($stackmaintance->getErrors());
                        }
                    }
                }
                $result['msg'] = "Material Purchase Order Updated Successfully";
                $result['code'] = 200;
                $result['response'] = "Success";
                $result['data'] = $purchaseItems;
                
            } else {
                pr($purchaseItems->getErrors());
                $result['msg'] = "Failed to Update Material Purchase Order";
                $result['code'] = 401;
                $result['response'] = "Failed";
            }
        } catch (\Exception $e) {
            $result['response'] = "Failed";
            $result['code'] = 401;
            $result['message'] = 'Unexpected Error';
            pr($e);
        }
    }
    // pr($purchaseItems);
        return [
            'data' => $purchaseMaster

        ]; 
    }

    


    protected function findModel($id)
    {
      if (($model = MaterialPurchaseMaster::findOne($id)) !== null) {
        return $model;
      } else {
        throw new NotFoundHttpException('The requested page does not exist.');
      }
    }
    protected function findModelStock($id)
    {
      if (($model = StockoutMaster::findOne($id)) !== null) {
        return $model;
      } else {
        throw new NotFoundHttpException('The requested page does not exist.');
      }
    }
    protected function invoiceReformat($invoiceDatas)
    {

        $invKeysvalue = array_keys($invoiceDatas);
        $invoiceData = array_values($invoiceDatas);
        $invTotalCount = count(array_values($invoiceData[0]));

        $invoiceContainer = [];
        for ($i = 0; $i < $invTotalCount; $i++) {
            $invTemp = [];
            foreach ($invKeysvalue as $key) {
                $invTemp[$key] = isset($invoiceDatas[$key][$i]) ? $invoiceDatas[$key][$i] : '';
            }
            $invoiceContainer[] = $invTemp;
        }
        return $invoiceContainer;
    }

    public function actionGetPurchaseOrderDetails()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $getData = \yii::$app->request->Get();
            $getData = MaterialPurchaseMaster::find()->orderby(['updated_by' => SORT_DESC])->asArray()->all();
            $orderStatus = Yii::$app->params['orderStatus'];
            $supplierNameList= \app\components\Helper::getAllSuppliers();
        $courseNameDataList = [];
        foreach ($getData as $purchaseOrderData) {
            $courseDataList = [];
            $courseDataList['id'] = $purchaseOrderData['id'];
            $courseDataList['orderDate'] = isset($purchaseOrderData['purchase_date']) ? date('d-m-Y', strtotime($purchaseOrderData['purchase_date'])):'';
            $courseDataList['orderNumber'] = isset($purchaseOrderData['receipt_number']) ? ($purchaseOrderData['receipt_number']) :'';
            $courseDataList['supplierName'] = isset($purchaseOrderData['supplier_id']) ? $supplierNameList[$purchaseOrderData['supplier_id']] :'';
            $courseDataList['totalAmount'] = isset($purchaseOrderData['grand_total']) ? number_format((float)$purchaseOrderData['grand_total'], 2, '.', '') :'';
            $courseDataList['orderStatus'] = isset($purchaseOrderData['order_status']) ? ($orderStatus[$purchaseOrderData['order_status']]) :'';
          
            $courseNameDataList[] = $courseDataList;
        }
        // pr($courseNameDataList);
        try {
            if (!empty($courseNameDataList)) {

                $result['Response'] = "Success";
                $result['code'] = 200;
                $result['msg'] = "Get Material Purchase Order Details Successfully";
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
    public function actionGetStockoutDetails()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $getData = \yii::$app->request->Get();
            $getData = StockoutMaster::find()->orderby(['id' => SORT_DESC])->asArray()->all();
            $gradeList = \app\components\Helper::getAllGrade();
            $sectionList = \app\components\Helper::getAllSection();
            $studentList = Helper::getStudentInfo();
        $courseNameDataList = [];
        foreach ($getData as $purchaseOrderData) {
            $courseDataList = [];
            $courseDataList['id'] = $purchaseOrderData['id'];
            $courseDataList['stockoutDate'] = isset($purchaseOrderData['stockout_date']) ? date('d-m-Y', strtotime($purchaseOrderData['stockout_date'])):'';
            $courseDataList['className'] = isset($purchaseOrderData['class_id']) ? $gradeList[$purchaseOrderData['class_id']] :'';
            $courseDataList['sectionName'] = isset($purchaseOrderData['section_id']) ? $sectionList[$purchaseOrderData['section_id']] :'';
            $courseDataList['studentName'] = isset($purchaseOrderData['student_id']) ?$studentList[$purchaseOrderData['student_id']] :'';
          
            $courseNameDataList[] = $courseDataList;
        }
        // pr($courseNameDataList);
        try {
            if (!empty($courseNameDataList)) {

                $result['Response'] = "Success";
                $result['code'] = 200;
                $result['msg'] = "Get Material Purchase Order Details Successfully";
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

    public function actionGetPaymentHistory()
    {
        $id = isset($_REQUEST['id']) ? $_REQUEST['id'] :'';
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        // $getData = \yii::$app->request->Get();
            $getData = PurchasePayment::find()->where(['purchase_master_id'=>$id])->orderby(['id' => SORT_DESC])->asArray()->all();
            $paymentModeList = \Yii::$app->params['paymentMode'];
            $allBankAccountList = \app\components\Helper::getAllBankAccount();
        $courseNameDataList = [];
        foreach ($getData as $paymentData) {
            $courseDataList = [];
            $courseDataList['id'] = $paymentData['id'];
            $courseDataList['paymentDate'] = isset($paymentData['payment_date']) ? date('d-m-Y', strtotime($paymentData['payment_date'])):'';
            $courseDataList['paymentMode'] = isset($paymentData['payment_mode']) ? ($paymentModeList[$paymentData['payment_mode']]) :'';
            $courseDataList['paymentRefNo'] = isset($paymentData['payment_ref_no']) ? $paymentData['payment_ref_no'] :'';
            $courseDataList['paidAmount'] = isset($paymentData['paid_amount']) ? number_format((float)$paymentData['paid_amount'], 2, '.', '') :'';
            $courseDataList['bankAccount'] = isset($paymentData['bank_account_id']) ? ($allBankAccountList[$paymentData['bank_account_id']]) :'';
            $courseDataList['description'] = isset($paymentData['description']) ? ucfirst($paymentData['description']) :'';
          
            $courseNameDataList[] = $courseDataList;
        }
        // pr($courseNameDataList);
        try {
            if (!empty($courseNameDataList)) {

                $result['Response'] = "Success";
                $result['code'] = 200;
                $result['msg'] = "Get Material Purchase Order Details Successfully";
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
    public function actionGetAvailableQuantity(){
        $getItemId=$_REQUEST['itemId'];
        $getAvailableQuantity=StockMaintanance::find()->where(['item_id'=>$getItemId])->orderBy(['id' => SORT_DESC])->asArray()->one();
   

       if(empty($getAvailableQuantity)){
        return  'No Stock Available';
       }else{
        $quantity=$getAvailableQuantity['item_count'];
        return  isset($quantity) ? $quantity :0;
       }
       

    }

    public function actionGetBankBalance()
    {
      $bankAccount = isset($_REQUEST['bankAccount']) ? $_REQUEST['bankAccount'] : '';
      $bankBalance = \app\components\Helper::getCurrentBankBalance($bankAccount);
    //   pr($bankBalance);
    $data=[0=>$bankBalance];
    echo json_encode($data);
    exit();
    }

  
}
