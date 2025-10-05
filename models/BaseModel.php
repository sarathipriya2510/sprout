<?php

namespace app\models;
use app\models\pmt\Project;
use yii\db\ActiveRecord;
use yii\db\Expression;
use dektrium\user\models\User;
use yii\helpers\ArrayHelper;
use Yii;
use app\models\Menu\Relation;

class BaseModel extends \yii\db\ActiveRecord
{

    var $primaryKey = 'id';
    var $serial_no;
    public static $tableName;

    public function fields()
    {
        $fields = array_merge(parent::fields(), ['serial_no']);
        return $fields;

    }

    
    public static function getParentTable()
    {
        // Access the static property from the child class
        return static::$tableNameValue;
    }


    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            // Perform your custom logic here
            if (isset($this->project_id)) {
                // Find the record in AnotherModel based on some condition
                $projectModelRecord = Project::findOne(['id' => $this->project_id]);

                if ($projectModelRecord !== null) {
                    // Update the field in AnotherModel
                    $projectModelRecord->last_acitivity_date = date('Y-m-d');
                    $projectModelRecord->save(false); // Save without validation
                }
            }
            return true;
        } else {
            return false;
        }
    }
    // public static function tableName()
    // {
    //     $parentTableName  = self::getParentTable();
    //     $user = Yii::$app->user->identity;
    //     $db = Yii::$app->db2;
    //     $companyCode = !empty($user->company_code) ? $user->company_code: '';
    //     $tableName = !empty($companyCode) ? $companyCode."_".$parentTableName : $parentTableName;	
    //     $tableExists = $db->schema->getTableSchema($tableName) !== null;
    //     if ($tableExists) {          
    //         return $tableName;
    //     } else {
    //         return $parentTableName;
    //     }        
    // }


    public static function tableName()
{
    $parentTableName  = self::getParentTable();
    
    // Check if running in a web application context
    if (Yii::$app instanceof \yii\web\Application) {
        $user = Yii::$app->user->identity;
        $companyCode = !empty($user->company_code) ? $user->company_code : '';
    } else {
        // Fallback for console application (no user component)
        $companyCode = '';
    }

    $db = Yii::$app->db2;
    $tableName = !empty($companyCode) ? $companyCode . "_" . $parentTableName : $parentTableName;   
    $tableExists = $db->schema->getTableSchema($tableName) !== null;

    if ($tableExists) {
        return $tableName;
    } else {
        return $parentTableName;
    }
}


    public static function getDb() {	
        return \Yii::$app->get('db2');
    }

    public static function getMainDb() {	
        return \Yii::$app->get('db');
    }

//     public static function find($findEnable = 1)
//     {

//        /*// $currentUserId = Yii::$app->user->identity->id;
//         $currentUserId = Yii::$app->user->identity ? Yii::$app->user->identity->id : null;
//         $fetchRole = Yii::$app->authManager->getAssignments(Yii::$app->user->identity->id);
//         reset($fetchRole);
//         $role = current($fetchRole);
//         $roleName = $role->roleName;*/

//       /*  $currentUserId = null;
// $roleName = null;
// if (Yii::$app->user->identity !== null) {
//     $currentUserId = Yii::$app->user->identity->id;
//     $fetchRole = Yii::$app->authManager->getAssignments(Yii::$app->user->identity->id);
//     reset($fetchRole);
//     $role = current($fetchRole);
//     $roleName = $role->roleName;
// }*/
// $currentUserId = Yii::$app->user->identity ? Yii::$app->user->identity->id : null;

// if (Yii::$app->user->identity !== null) {
//     $fetchRole = Yii::$app->authManager->getAssignments(Yii::$app->user->identity->id);
//     reset($fetchRole);
//     $role = current($fetchRole);
//     $roleName = $role->roleName;
// }






//         if ($findEnable != 1) {
//             return parent::find();
//         } else {
//             return parent::find()->andWhere(['delete_status' => 0]);

//         }


//     }

    public function behaviors()
    {
        return [
            [
                'class' => 'yii\behaviors\BlameableBehavior',
                'createdByAttribute' => 'created_by',
                'updatedByAttribute' => 'updated_by',
            ],
            'timestamp' => [
                'class' => 'yii\behaviors\TimestampBehavior',
                'attributes' => [
                    ActiveRecord::EVENT_BEFORE_INSERT => ['created_on', 'updated_on'],
                    ActiveRecord::EVENT_BEFORE_UPDATE => ['updated_on'],
                ],
                'value' => new Expression('CURDATE()'),
            ],
        ];
    }


    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCreatedBy()
    {
        return $this->hasOne(User::className(), ['id' => 'created_by']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUpdatedBy()
    {
        return $this->hasOne(User::className(), ['id' => 'updated_by']);
    }


    public static function getRemainingHours($startDate, $endDate)
    {
        $startdateValue = date_create($startDate);
        $endDateValue = date_create($endDate);
        $remainInterval = date_diff($startdateValue, $endDateValue);
        $remainingHours = (intval($remainInterval->format('%r%H')) + 1 > 0) ? intval($remainInterval->format('%r%a')) + 1 : 0;
        return $remainingHours;
    }

    public function applyIndex($data, $field)
    {
        $result = ArrayHelper::index($data, $field);
        return $result;
    }

    public function getYearDirectory()
    {
        $dateDirectory = [];
        for ($i = 1; $i <= 12; $i++) {
            $temp = [];
            if (strlen($i) == 1) {
                $i = "0" . $i;
            }
            $temp['start'] = date("Y-$i-01");
            $temp['end'] = date('Y-m-t', strtotime($temp['start']));
            $dateDirectory[] = $temp;
        }

        return $dateDirectory;
    }

    public function getMonthlyList()
    {
        $dateDirectory = [];
        for ($i = 1; $i <= 12; $i++) {
            if (strlen($i) == 1) {
                $i = "0" . $i;
            }

            $dateDirectory[] = $i;
        }

        return $dateDirectory;
    }

    public function getDateDiff($d1, $d2)
    {

//        $d1 = date_create($d1);
//        $d2 = date_create($d2);
//        $diff1 = date_diff($d2,$d1);
//        $hour = $diff1->h;
//        $temp['Response Time (hr)'] = $hour;

        $date1 = new \DateTime($d1);
        $date2 = new \DateTime($d2);
        $diff = $date2->diff($date1);
        $hours = $diff->h;
        $hours = $hours + ($diff->days * 24);
        return $hours;
    }

    public function getLasrThreeYears()
    {
        $yearsList = [];
        for ($i = 0; $i < 3; $i++) {
            $yearsList[] = date("Y", strtotime("-$i year"));
        }
        return $yearsList;
    }

}
