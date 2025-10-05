<?php

namespace app\components;


use app\models\AuthItem ;
use app\models\Menu;
use app\models\RoleChild;


class PermissionHelper
{

    public static function DefaultRoles($role)
    {


        $getallRoles = AuthItem::find()->where(['type' => 1])->asArray()->all();

        $defaultPermissions = [
            'dashboard'=>['index', 'set-academic-year-id','monthwise-income-expense','get-invoice-details','get-loan-details','get-capital-amount','get-other-transaction','get-internal-expense','get-source-details'],
            'blood-group'=>['check-blood-group'],
            'employees'=>['update-salary','view','check-mobile-number','salary-payment'],
            'academic-year'=>['check-academic-year'],
            'reference-type'=>['check-reference-type'],
            'section'=>['check-section'],
            'special-program-names'=>['check-program-name'],
            'special-program-fees-category'=>['check-fees-category'],
            'special-program-names'=>['check-program-name'],
            'special-program-payments'=>['get-invoice-details','get-special-program-category'],
            'expense-category'=>['check-expense-category'],
            'grade'=>['check-grade'],
            'fees-type'=>['check-fees-type'],
            'fees-structure'=>['check-amount'],
            'bank-account'=>['check-account-number'],
            'parties'=>['check-parties','check-phone-number'],
            'enquiry'=>['check-mobile-number'],
            'enquiry-followup'=>['update-status'],
            'special-program-students-information'=>['view','check-mobile-number'],
            'student-promotion'=>['get-student-details','update-student-promotion'],
            'students-information'=>['check-mobile-number','promotion','transaction-history','change-status','check-status','get-admission','get-admission-details','check-admission','payment-history','check-education-details'],
            'payments'=>['get-invoice-data','get-student-details','get-fees-details','get-fees-type','get-status','print-payment-voucher'],
            'accounts'=>['get-advance-details','get-transaction-history','internal-expense-history','export','transactionhistoryexport','internalexpenseexport','get-expense-category','get-bank-balance'],
            'pettycash'=>['export','get-pettycash-transaction-history','transactionhistoryexport','pettycash-internal-expense-history','internalexpenseexport'],
        ];

        foreach ($defaultPermissions as $controller => $authlist) {
            foreach ($authlist as $data) {

                $child = 'auth/' . $controller . '/' . $data;


                $authItem = AuthItem::find()->where(['name' => $child])->andWhere(['=', 'type', 2])->asArray()->one();


                if (empty($authItem)) {

                    $authItem = new AuthItem();
                    $authItem->name = $child;
                    $authItem->type = 2;
                  //  $authItem->default_action = 1;
                    $authItem->description = $controller;
                    if (!$authItem->save()) {
                        pr($authItem->getErrors());
                        //  die();
                    }
                }


                $menuId = Menu::find()->where(['controller' => $controller])->andWhere(['action' => $data])->one();
                foreach ($getallRoles as $roles) {
                    $parent = $roles['name'];
                    $model = RoleChild::find()->where(['parent' => $parent])->andWhere(['=', 'child', $child])->asArray()->one();
                    if(empty($model)) {
                        $model = new RoleChild();
                        $model->child = $child;
                        $model->parent = $parent;
//                        $model->default_action = 1;
                        $model->menu_id = !empty($menuId) ? $menuId['id'] : '';
                        $model->associated_ids = !empty($menuId) ? $menuId['id'] . ',' . $menuId['parent_id'] : '';
                        try {
                            if (!$model->save()) {
                                pr($model->getErrors());
                            }
                        } catch (Exception $e) {
                            pr($e);
                        }
                    }




                }
            }


            //  return "DONE";


        }
    }
}
