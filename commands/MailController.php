<?php


namespace app\commands;

use Yii;
use yii\console\Controller;
use app\models\Notification;


class MailController extends Controller
{
   
    public function actionSend() {

        $data = Notification::find()->andwhere(['read' => 0,'mode'=>'email'])->asArray()->all();
        //pr($data);
        foreach ($data as $notification) {
            $id = $notification['id'];
            $grouplist = $notification['group_id'];
            $userid = $notification['user_id'];
            $content = $notification['message_content'];
            $subject = $notification['subject'];
            $emaillist = [];
            // pr($grouplist);
            // die;
            if (!empty($grouplist)) {
                $grouplistDecode = json_decode($grouplist);
                if (is_array($grouplistDecode)) {
                    foreach ($grouplistDecode as $key => $val) {
                        $grouplistDecode[$key] = mysql_real_escape_string($val);
                    }

                    $grouplistDecode = "'" . implode("', '", $grouplistDecode) . "'";
                } else {
                    $grouplistDecode = "'" . $grouplistDecode . "'";
                }

                $userlist = \Yii::$app->db->createCommand("SELECT auth_assignment.*, user.email
FROM auth_assignment
INNER JOIN user ON auth_assignment.user_id=user.id where auth_assignment.item_name in($grouplistDecode)")->queryAll();

                foreach ($userlist as $useremail) {

                    $emaillist[] = $useremail['email'];
                }
            }
            if (!empty($userid)) {
                $userinfo = \app\models\UserSettings::find()->where(['id' => $userid])->asArray()->one();
                $useremail = [$userinfo['email']];

                $emaillist = array_merge($emaillist, $useremail);
            }

            Yii::$app->mailer->compose()
                    ->setFrom('testmms81@gmail.com')
                    ->setTo($emaillist)
                    ->setSubject($subject)
                    ->setTextBody($content)
                    ->send();



            yii::$app->db->createCommand()
                    ->update('notification', ['read' => 1], ['id' => $id])
                    ->execute();
        }
        echo "mail sent";
    }

}



