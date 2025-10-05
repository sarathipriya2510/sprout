<?php
namespace app\components;
use Yii;
use yii\log\Target;
use yii\log\LogMessage;
use app\models\PostRequestLog;
use yii\log\DbTarget as BaseDbTarget;
use app\models\Employee;


class DbPostLogTarget extends BaseDbTarget
{
    /**
     * @inheritdoc
     */
     public function export()
    {
        foreach ($this->messages as $message) {
            list($text, $level, $category, $timestamp) = $message;

            if (Yii::$app->request->isPost) {
                $log = new PostRequestLog();
                $log->url = Yii::$app->request->url;
                $currentUserId = Yii::$app->user->id;
                 $log->user_id = $currentUserId;
                 $user = Employee::find()->where(['id'=>$currentUserId])->one();
                 $log->company_id = $user['company_id'];
                 $log->company_code = $user['company_code'];
             $log->post_data = json_encode(Yii::$app->request->post());
             $log->module = Yii::$app->controller->module->id;
                $log->controller = Yii::$app->controller->id;
                $log->action = Yii::$app->controller->action->id;
                $log->save();
            }
        }
    }
    
}
