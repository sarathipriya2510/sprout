<?php
//error_reporting(E_ALL);
//ini_set('display_errors', 1);
//params = require(__DIR__ . '/params.php');
$defaultParams = require(__DIR__ . '/params.php');
$applicationParams = require(__DIR__ . '/applicationParams.php');
$db = require __DIR__ . '/db.php';
// pr($db);
$params= array_merge($defaultParams,$applicationParams);
$config = [
    'id' => 'basic',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'components' => [
        'request' => [
            'baseUrl' => $params['sub_folder_path'],
            // !!! insert a secret key in the following (if it is empty) - this is required by cookie validation
            'enableCsrfValidation' => true,
            'cookieValidationKey' => 'absd8dr7VjKgsssss767878gUIvpOdVjgGI2oPq7zZJMV',
           
        ],
        //Overwrite Default Session name(PHPSESSID) by assigning unique session name
        'session' => [
			'name' => 'schoolERP'
		],
        'i18n' => [
            'translations' => [
                'app' => [
                    'class' => 'yii\i18n\PhpMessageSource',
                    'basePath' => '@app/messages',
                ],
                'kvgrid' => [
                    'class' => 'yii\i18n\PhpMessageSource',
                    'basePath' => '@app/messages',
                ]]],

        'cache' => [
            'class' => 'yii\caching\FileCache',
        ],
        'user' => [
            'identityClass' => 'dektrium\user\models\User',
            // 'enableAutoLogin' => true,
        ],
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
        /*'mailer' => [
            'class' => 'yii\swiftmailer\Mailer',
            // send all mails to a file by default. You have to set
            // 'useFileTransport' to false and configure a transport
            // for the mailer to send real emails.
           // 'viewPath' => '@backend/mail',
            //'useFileTransport' => false,
            'transport' => [
             'class' => 'Swift_SmtpTransport',
             'host' => 'smtp.gmail.com',  // e.g. smtp.mandrillapp.com or smtp.gmail.com
             'username' => 'testmms81@gmail.com',
             'password' => 'testmms@1',
             'port' => '587', // Port 25 is a very common port too
             'encryption' => 'tls', // It is often used, check your provider or mail server specs
         ],
        ],*/
//        'mailer' => [
//            'class' => 'yii\swiftmailer\Mailer',
//            //'viewPath' => '@common/mail',
//            'useFileTransport' => false,
//            'transport' => [
//                'class' => 'Swift_SmtpTransport',
//                'host' => gethostbyname('smtp.gmail.com'),
//                'username' => 'testmms81@gmail.com',
//                'password' => 'testmms@1',
//                'port' => '587',
//                'encryption' => 'tls',
//                'streamOptions' => [ 
//                    'ssl' => [ 
//                        'allow_self_signed' => true,
//                        'verify_peer' => false,
//                        'verify_peer_name' => false,
//                    ],
//                ]
//                ],
//        ],
        // 'log' => [
        //     'traceLevel' => YII_DEBUG ? 3 : 0,
        //     'targets' => [
        //         [
        //             'class' => 'yii\log\FileTarget',
        //             'levels' => ['error', 'warning'],
        //         ],
        //     ],
        // ],
         'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => 'yii\log\FileTarget',
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],
        

        // 'log' => [
        //     'targets' => [
        //         [
        //             'class' => 'app\components\CustomFileTarget',
        //             'levels' => ['error', 'warning'],
        //             'logVars'=>[],
        //             'logFile' => '@app/runtime/logs/app.log',
        //         ],
        //         [
        //             'class' => 'yii\log\DbTarget',
        //             'levels' => ['error', 'warning'], // Adjusted log levels
        //             'logTable' => 'log',
        //         ],
        //         [
        //             'class' => 'app\components\CustomDbTarget',
        //             'levels' => ['error', 'warning',],
        //             'logVars'=>[],
        //             'logTable' => '{{%log}}', // Define your database log table
        //         ],
        //         [
        //             'class' => 'app\components\CustomMobileDbTarget',
        //             'levels' => ['error', 'warning',],
        //             'logVars'=>[],
        //             'logTable' => '{{%log}}', // Define your database log table
        //         ],
        //         [
        //             'class' => 'yii\log\FileTarget',
        //             'levels' => ['error', 'warning', 'info'],
        //             'logVars'=>[],
        //             'logFile' => '@app/runtime/logs/app2.log',
        //         ],
        //     ],
        // ],



        // 'db' => require(__DIR__ . '/db.php'),
        'db' => $db['db'],
        'db2' => $db['db2'],
        '/' => 'grade',
        'urlManager' => [
            'class' => 'yii\web\UrlManager',
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'baseUrl' => $params['sub_folder_path'],
            'rules' => [
                 '/' => 'dashboard/index',
                 'class' => 'yii\rest\UrlRule', 'controller' => 'datamaster-api',
                 'class' => 'yii\rest\UrlRule', 'controller' => 'feesmaster-api',
                 'class' => 'yii\rest\UrlRule', 'controller' => 'enquiry-api',
                 'class' => 'yii\rest\UrlRule', 'controller' => 'fees-structure-api',
                 'class' => 'yii\rest\UrlRule', 'controller' => 'accounts-api',
                 'class' => 'yii\rest\UrlRule', 'controller' => 'fees-collection-api',
                 'class' => 'yii\rest\UrlRule', 'controller' => 'admissions-api',
            ],
        ],
        'view' => [
            'theme' => [
                'pathMap' => [
                    '@app/views' => '@app/themes/lite',
                    '@dektrium/user/views' => '@app/themes/lite/vendor/user',
                    '@dektrium/rbac/widgets/views' => '@app/themes/lite/vendor/rbac/widgets',
                    '@dektrium/rbac/views' => '@app/themes/lite/vendor/rbac/views'

                ],
                'baseUrl' => '@web/../themes/lite',
            ],
        ],
        'assetManager' => [
            'bundles' => [
                'yii\web\JqueryAsset' => [
                    'sourcePath' => '@webroot/lib/js/plugins/jquery/',
                    'js'=>[
                        'jquery.min.js',
                        'jquery-ui.min.js'
                    ],
                    'css' => []
                ],
                'yii\bootstrap\BootstrapPluginAsset' => [
                    'sourcePath' => '@webroot/lib/js/plugins/bootstrap/',
                    'js'=>[
                        'bootstrap.min.js'
                    ]
                ],
                'yii\bootstrap\BootstrapAsset' => [
                    'sourcePath' => '@webroot/lib/',
                    'css' => [
                        'css/theme-default.css',
                        'css/custom.css'
                    ]
                ],
                // 'nullref\datatable\DataTableAsset' => [
                //     'styling' => false,
                // ],
                'yii2fullcalendar\CoreAsset' => [
                    'sourcePath' => '@webroot/lib/',
                    'css' => [],
                    'js' => ['js/plugins/fullcalendar/fullcalendar.min.js'],
                    'depends' => [
                        'yii\web\JqueryAsset',
                        'yii2fullcalendar\MomentAsset'
                    ]
                ]
            ],
        ],
        'formatter' => [
            'dateFormat' => 'yyyy-MM-dd',
            'timeFormat' => 'php:H:i',
        ],

    ],
   
    
    'modules' => [
        'user' => [
            'class' => 'dektrium\user\Module',
            'enableRegistration' => false,
            'enableConfirmation' => false,
            'enableUnconfirmedLogin' => true,
            'modelMap' => [
                'User' => 'app\models\UserInfo',
                'Profile' => 'app\models\Profile',
            ],
            'adminPermission' => 'auth/user/admin',
            'admins'=>['demo']
        ],
        'reports' => [

            'class' => 'app\modules\reports\Reports',

        ],  
        'api' => [ 'class' => 'app\modules\api\api'],      
        // 'changepass' => [ 'class' => 'app\modules\changepass\changepass'],
        'rbac' => 'dektrium\rbac\RbacWebModule',
        'noty' => [
            'class' => 'lo\modules\noty\Module',
        ],

        'debug' => [
            'class' => 'yii\debug\Module',
        ],
       
        'gridview' =>  [
            'class' => '\kartik\grid\Module',
            // your other grid module settings
        ],
       

    ],

    'params' => $params,
    // 'defaultRoute' => 'dashboard',
    'on beforeRequest' => array('\app\components\LogEventComponent', 'init'),
];

if (YII_ENV_DEV) {
    // configuration adjustments for 'dev' environment
    // $config['bootstrap'][] = 'debug';
    $config['modules']['debug'] = [
        'class' => 'yii\debug\Module',
        // uncomment the following to add your IP if you are not connecting from localhost.
        //'allowedIPs' => ['127.0.0.1', '::1'],
    ];

    $config['bootstrap'][] = 'gii';
    $config['modules']['gii'] = [
        'class' => 'yii\gii\Module',
        // uncomment the following to add your IP if you are not connecting from localhost.
        'allowedIPs' => ['127.0.0.1', '::1'],
        'generators' => [
            'crud' => [
                'class' => 'yii\gii\generators\crud\Generator',
                'templates' => [
                    'myCrud' => '@app/mms/crud/default',
                ]
            ]
        ],
    ];
}

return $config;
