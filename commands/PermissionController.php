<?php
namespace app\commands;

use Yii;
use yii\console\Controller;
use app\models\AuthItem;

use app\components\PermissionHelper;

class PermissionController extends Controller
{
   
    
    public $permissions = [
        'admin' => [
            'index' =>['index'],
            'dashboard' => ['index'],
            'user' => ['index', 'create', 'view', 'update', 'delete', 'datatables', 'admin'],
            'changepass' => ['index'],
            'report' => ['student-details','payment-details','export','export-payment-details','fees-collection','fees-collection-report','get-payment-collection-details','export-fees-collection','all-students-details','student-detail-view'],
            'accounts' => ['transaction','get-advance-details','get-transaction-history','internal-expense-history','export','transactionhistoryexport','internalexpenseexport','get-expense-category','get-bank-balance'],
            'cash' => ['index'],
            'pettycash' => ['index','get-pettycash-transaction-history','export','pettycash-internal-expense-history','transactionhistoryexport','internalexpenseexport'],
            'permission' => ['index', 'rolelist', 'create', 'default-roles', 'roleupdate'],
            'menu' =>['index', 'create', 'view', 'update', 'delete'],
            'employee'=>['checkemail','checkusername','create','index','view','delete','update','download','employee-id-check','transactioncreate','transactionupdate'],
            'application-setting'=>['index','create','_form','update','view','login','admin'],
            'company-info'=>['update'],
            'admin'=>['index','creaaat','_form',],
            'role'=>['index','create','update','delete','check-role'],
            'activity'=>['index'],
            'parties'=>['index','create','update','delete','get-parties','check-parties','check-phone-number'],
            'bank-account'=>['index','create','update','delete','check-account-number'],
            'users'=>['get-manager','index','create','update','delete','view','checkemail','supervisors','create-supervisors','update-supervisors','get-managers','managers','create-managers','update-managers','get-managers','checkusername','switch-user','switch-admin'],
            'creditors'=>['index','create','repayment','delete','get-transaction-details'],
            'customer'=>['index','create','update','check-mobile-number'],
            'quality'=>['index','check-quality'],
            'capital'=>['index','create','withdraw','delete','get-transaction-details'],
            'loan'=>['index','create','repayment','delete','get-transaction-details'],
            'suppliers'=>['index','create','update','delete','check-supplier-name','check-contact-number'],
            'students-history'=>['index','get-student-details'],
            'promotion'=>['index','get-student-name','get-student-details'],
            'special-program-payments'=>['pdf','index','create','export','get-pending-invoice','get-special-program-category','get-invoice-details'],
            'payments'=>['pdf','index','create','update','get-invoice-data','get-status','get-fees','get-student-details','get-fees-details','get-update-fees-details','export','get-fees-type','print','print-payment-voucher','get-invoicemaster-details','get-invoice-details'],
            'blood-group'=>['index','create','update','delete','check-blood-group'],
            'grade'=>['index','create','update','delete','check-grade'],
            'fees-structure'=>['index','create','update','delete','get-fees-structure','check-amount','get-fees-structure-details','view','fees-structure-export'],
            'academic-year'=>['index','create','update','delete','check-academic-year'],
            'reference-type'=>['index','create','update','delete','check-reference-type'],
            'section'=>['index','create','update','delete','check-section'],
            'special-program-names'=>['index','create','update','delete','check-program-name'],
            'special-program-fees-category'=>['index','create','update','delete','check-fees-category'],
            'special-program-students-information'=>['index','create','update','view','delete','check-mobile-number'],
            'expense-category'=>['index','create','update','delete','check-expense-category'],
            'fees-type'=>['index','create','update','delete','check-fees-type'],
            'employees'=>['index','create','view','update','update-salary','delete','check-mobile-number','salary-payment','relieved-employees'],
            'designation'=>['index','create','update','delete','check-designation'],
            'enquiry'=>['index','create','update','delete','view','check-mobile-number','get-enquiry','get-enquiry-details','check-enquiry','create-sibling','update-sibling'],
            'enquiry-followup'=>['index','update','update-status','history','update-status-sibling'],
            'students-information'=>['transaction-history','index','create','update','delete','view','change-status','promotion','check-status','get-admission','get-admission-details','check-admission','payment-history','check-education-details'],
            'fees-collection'=>['index','get-fees','get-fees-details','check-fees','payment-details','print'],
            'invoice'=>['index','print','prints','preview','get-customer-details','check-mobile-number','get-invoicemaster-details','get-customer-list','get-invoice-details'],
            'enquiry-website'=>['create'],
            'category'=>['create','index','update','check-category'],
            'item'=>['create','index','update','check-item'],
            'material-purchase'=>['create','index','update','view','payment'],
            'stockout'=>['create','index','update','view','get-student-details'],
            'stock-maintanance'=>['index'],
            'student-promotion'=>['index','get-student-details','update-student-promotion'],
            'exam'=>['index','create','update','delete','check-exam'],
            'renewal'=>['index','create','update','delete','check-renewal'],
             'time-table'=>['index', 'create', 'update', 'delete'],
            'subject'=>['index','create','update','delete','check-subject'],
            'class-timing'=>['index', 'create', 'update', 'delete', 'check-class-timing'],
            'subject-allocation'=>['index', 'create', 'update', 'delete'],
            'view-time-table'=>['index', 'create', 'update', 'delete'],
            
            ]
        ];

    public function actionInit()
    {
        $auth = Yii::$app->authManager;
        $this->_permissions($auth, $this->permissions);
    }

    private function _permissions($auth, $permissionList)
    {
        foreach ($permissionList as $roleName => $permissions) {
            foreach ($permissions as $requestName => $actions) {
                foreach ($actions as $action) {
                    $name = 'auth/'.$requestName.'/'.$action;
                    $description = $requestName;
                    $permission = $auth->getPermission($name);
                    if(is_null($permission)) {
                        $permission = $auth->createPermission($name);
                        $permission->description = $description;
                        $auth->add($permission);
                        $auth->addChild($auth->getRole($roleName), $permission);
                    }
                }
            }
        }
    }

    public function actionDefaultRoles()
    {
        $getallRoles = AuthItem::find()->where(['type' => 1])->asArray()->all();
        PermissionHelper::DefaultRoles($getallRoles);

    }

    

}
