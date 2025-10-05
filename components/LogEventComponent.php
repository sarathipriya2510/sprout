<?php

namespace app\components;

use Yii;
use app\models\AuditLog;
use dektrium\user\models\LoginForm;
use dektrium\user\models\User;

class LogEventComponent
{
    public static $smsLogActionList = ['login'];

    public static function init()
    {
      
       Yii::$app->layout = Yii::$app->user->isGuest ? '@app/views/layouts/guest.php' : '@app/views/layouts/main.php';

        //log model
        //self::logRequest();
    } 

    public function logRequest()
    {
        $model = new AuditLog();
        if (!empty($_POST)) {
            $pathinfo = pathinfo(Yii::$app->request->getUrl());
            $actionname = isset($pathinfo['filename']) ? $pathinfo['filename'] : "";
        } else {

            $actionname = "";
        }
        $log['AuditLog'] = [
            'uri' => Yii::$app->request->getUrl(),
            'method' => Yii::$app->request->getMethod(),
            'group' => AuditLog::LOG_GROUP_COMMON,
            //'action_name' => $actionname,
        ];

        try {
            $model->load($log);
            //$model->save();
        } catch (Exception $e) {
            //$e->getMessage();
        }
        
    }
}
