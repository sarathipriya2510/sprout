<?php
namespace app\components;
use app\models\Log;
use app\models\CustomErrorLog;
use Yii;
use yii\helpers\Json;
use yii\log\DbTarget as BaseDbTarget;
class CustomDbTarget extends BaseDbTarget
{

    /**
     * @inheritdoc
     */
    public function export()
    {
        foreach ($this->messages as $message) {
           
            list($text, $level, $category, $timestamp) = $message;
           // Yii::info('This is an error message'.$text);
            //Yii::info('This is an level message'.$level);

           // Yii::info('This is an category message'.$category);
           // Yii::info('This is an timestamp message'.$timestamp);
            $errorList=self::formatErrorMessage($text,$level,$category,$timestamp);
          
          //  $formattedMessage = $this->formatMessage($message);



        }
       // parent::export();

    }

    public function formatMessage($message)
    {
        list($text, $level, $category, $timestamp) = $message;

        // Customize the message format as needed
        $formattedMessage = "[$level][$category] $text"; // Example format: [error][application] Error message
     
        return $formattedMessage;
    }
    public static function formatErrorMessage($errorMessage,$level,$category,$timestamp)
    {
        $pattern = '/(.+?) in (.*?):(\d+)/';
        preg_match($pattern, $errorMessage, $matches);



        $errormsg = isset($matches[0])?$matches[0]:"";
        $error = isset($matches[1])?$matches[1]:"";

        $filepath = isset($matches[2])?$matches[2]:"";
        $line = isset($matches[3])?$matches[3]:"";
       
        $line2 = isset($matches[4])?$matches[4]:"";

        $url = Yii::$app->request->getUrl();
        $currentUserId = Yii::$app->user->id;
        $companyId = Yii::$app->user->identity->company_id;
        $companyCode = Yii::$app->user->identity->company_code;
     

       /* Yii::info('This is an Error message1111->'.$errormsg);
        Yii::info('This is an error 1233 message1111->'.$error);
        Yii::info('This is an Filepath Number message1111->'.$filepath);
        Yii::info('This is an Line  message111---->'.$line);
        Yii::info('This is an Line  message111---->'.$line2);

        Yii::info('This is an Request URL  message111---->'.$url);*/


        $stackTrace = $errorMessage;
       

        $module = Yii::$app->controller->id;
        // pr($module);
       

        if($module !='api') {
            $request = Yii::$app->request;
           pr($request);
            if (!empty($line)) {
               
               try {
    $rowsInserted = Yii::$app->db->createCommand()->insert('custom_error_log', [
        'user_id' => $currentUserId,
        'company_id' => $companyId,
        'company_id' => $companyCode,
        'url' => $url,
        'method' => $request->method,
        'post_data' => json_encode($request->post()),
        'params' => json_encode($request->queryParams),
        'error_title' => $category,
        'error_file' => $filepath,
        'error_line' => $line,
        'error_type' => $error,
        'error_level' => $level,
        'error_time' => date('Y-m-d H:i:s'),
        'status' => 0,
    ])->execute();
    echo "Insert Success!";
} catch (\Exception $e) {
    echo "Insert Failed: " . $e->getMessage();
}
                // $logsave->save();
                // echo "line-testing";
                // pr($line);
                // die();
            }
        }


    //    $logsave->save();


        return [$currentUserId,$error, $filepath, $line, $stackTrace,$url];
    }

    
}
