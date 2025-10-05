<?php
namespace app\components;

use app\models\AppUser;
use dektrium\user\models\User;
use Yii;
use yii\helpers\ArrayHelper;
use yii\web\Response;
use yii\data\ActiveDataProvider;
use app\models\Project;
use app\models\UserInfo;
use app\models\AuthAssignment;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use kartik\mpdf\Pdf;
use app\models\Employee;




class ApiHelper
{

    

    const DRAFT = 0;
    const REQUEST = 1;
    const APPROVED = 2;
    const UNAPPROVED = 3;
    const REJECTED = 4;

    public static function GetPostData() {
        Yii::$app->response->format = Response::FORMAT_JSON;
    
        // Check if the request content type is JSON
        if (Yii::$app->request->getContentType() === 'application/json') {
            // Get the raw request body and decode JSON
            $rawBody = Yii::$app->request->getRawBody();
            return json_decode($rawBody, true);
        } else {
            // If not JSON, use Yii's request->post() method
            return Yii::$app->request->post();
        }
    }
    
    public static function GetQueryData() {
        Yii::$app->response->format = Response::FORMAT_JSON;
    
        // Check if the request content type is JSON
        if (Yii::$app->request->getContentType() === 'application/json') {
            // Get the raw request body and decode JSON
            $rawBody = Yii::$app->request->getRawBody();
            return json_decode($rawBody, true);
        } else {
            // If not JSON, use Yii's request->get() method
            return Yii::$app->request->get();
        }
    }
    //Get User Role Name
    public static function getCurrentRoleName($userId)
    {
        $getUserRoleName = AuthAssignment::find()->where(['user_id' => $userId])->asArray()->one();
        return $getUserRoleName['item_name'];
    }
     public static function getCurrentRoleId($userId)
    {
        $getUserRoleName = AuthAssignment::find()->where(['user_id' => $userId])->asArray()->one();
        return $getUserRoleName['id'];
    }

    
    public static function CheckLoginCredentials($postData)
{
    if (empty($postData['username']) || empty($postData['password'])) {
        $missing = empty($postData['username']) ? 'username' : 'password';
        Yii::error("Missing the $missing", 'eazwork');
        return "Missing the $missing";
    }

    $username = $postData['username'];
    $password = $postData['password'];

    try {
        $employee = Employee::findOne(['username' => $username]);
       
        if (!$employee || empty($employee->password_hash)) {
            
            return "Invalid username or password";
        }

        if (!Yii::$app->security->validatePassword($password, $employee->password_hash)) {
            return "Invalid password";
        }

        return $employee->toArray(); // Return full data to use in controller

    } catch (\Throwable $e) {
        Yii::error("Unexpected Error: " . $e->getMessage(), 'eazwork');
        return "Unexpected Error";
    }
}
public static function CheckLoginCredentialsTeacher($postData)
{
    if (empty($postData['userid']) || empty($postData['password'])) {
        $missing = empty($postData['userid']) ? 'userid' : 'password';
        Yii::error("Missing the $missing", 'eazwork');
        return "Missing the $missing";
    }
   $userid = $postData['userid'];
$password = $postData['password'];
$schoolCode = $postData['schoolCode'];
try {
    $employee = (new \yii\db\Query())
        ->select(['au.user_id', 'au.password AS password','au.employee_id','au.id','es.employee_name']) // Include 'password' here
        ->from($schoolCode . 'app_users au')->innerJoin($schoolCode . 'employees es','au.employee_id=es.id')
        ->where(['user_id' => $userid])
        ->one(\Yii::$app->db2);

    // Check if user exists
    if (!$employee || empty($employee['password'])) {  
        // Yii::error("Invalid username or password", 'eazwork');
        return "Invalid username or password";
    }

    // Validate the password
    if (!Yii::$app->security->validatePassword($password, $employee['password'])) {
        // Yii::error("Invalid password", 'eazwork');
        return "Invalid password";
    }

    // Return full data (already an array)
    return $employee;

} catch (\Throwable $e) {
    Yii::error("Unexpected Error: " . $e->getMessage(), 'eazwork');
    return "Unexpected Error";
}

}


    /**
 * Generates a JSON Web Token (JWT) for the given user ID.
 *
 * @param int $uid The user ID for whom the token is generated.
 *
 * @return string The generated JWT for authentication purposes.
 */
public static function generateToken($uid)
{
    // Get the current timestamp
    $currentTimestamp = time();

    // Set the expiration duration for the token (e.g., 1 day)
    $expiryDay = UserInfo::$ExpriyDay;

    // Calculate the timestamp for one minute later than the current timestamp
    $oneMinuteLater = strtotime($expiryDay, $currentTimestamp);

    // Get the key for signing the token
    $keyValue = UserInfo::$key;
    $websiteUrl = Yii::$app->params['domain_url'];
    // Prepare the payload for the JWT
    $payload = [
        'website' => $websiteUrl,
        'user_id' => $uid,
        // 'password_hash'=>$userPassword, // Uncomment if needed
        'iat' => $currentTimestamp,     // Issued at timestamp
        'nbf' => $currentTimestamp,     // Not before timestamp
        'exp' => $oneMinuteLater        // Expiration timestamp
    ];
    
    // Generate the JWT using the specified algorithm (HS256)
    $jwt = JWT::encode($payload, $keyValue, 'HS256');
    // pr1($payload);
    // pr($jwt);
    // Return the generated JWT
    return $jwt;
}




    
    //Check Password Hash Correct Or Not
    public static function CheckPasswordHashCorrectOrNot($postData)
    {
        $token = $postData['token'];
        $userToken = explode('/', $token);
        array_pop($userToken);
        $passwordHash = implode('/', $userToken);
        $provider = new ActiveDataProvider([
            'query' => UserInfo::find()
                ->where(['password_hash' => $passwordHash])
                ->asArray()->one(),
        ]);
        return $provider->query;
    }

    //Get Previous Check In
   
    public static function getUserName($userId, $reportTo = false)
    {
        $employeeData = Employee::findOne($userId);
        if ($reportTo) {
            return $employeeData['report_to'];
        } else {
            return $employeeData['username'];
        }
    }
    
    public static function getRoleName($userId, $reportTo = false)
    {
        $roleModel = Yii::$app->db ->createCommand("Select * from auth_assignment where user_id=$userId") ->queryOne();
       // pr($roleModel );

        return $roleModel;

    }
   
    
public static function getUserLoginData($userId)
    {
        // Assuming you are using a database query
        $user = Employee::find()
            ->select(['employee_id', 'username', 'phone_number']) // Replace with your actual user table 
            ->where(['id' => $userId])
            ->one();

        return $user ?: null; // Return null if no user found
    }

      // Response Data Preparation
      public static function ResponseData($status, $code, $message, $token = null, $data = null)
      {
          $result['status'] = $status;
          $result['code'] = $code;
          $result['message'] = $message;
          if (!empty($token)) {
              $result['token'] = $token;
          }
          if (!empty($data)) {
              $result['data'] = $data;
          }else{
              $result['data'] = [];
          }
          return $result;
      }
  
          /**
       * Decode and verify a JSON Web Token (JWT) to retrieve user information.
       *
       * @param array $postData The input data containing the 'token' to be decoded.
       *
       * @return mixed|string|array Returns user information if the token is valid. 
       *                           If the token is expired, an empty string is returned. 
       *                           If the token is missing or invalid, an error message is returned.
       */
      
      public static function decodeToken($token)
  {
      $userId = [];
  
      if (!empty($token)) {
          try {
              // Get the key for decoding the JWT token
              $keyValue = UserInfo::$key;
  
              // Decode and verify the JWT
              $decoded = JWT::decode($token, new Key($keyValue, 'HS256'));
              $tokenData = json_decode(json_encode($decoded), true);
  
              // Extract user ID from token
              $userId = self::getUserId($tokenData);
  
              if (!empty($userId)) {
                  try {
                      // Fetch user model (MUST be ActiveRecord, not array)
                      $user = Employee::find()->where(['id' => $userId])->one();
  
                      if ($user !== null) {
                          // Assign the identity object to Yii::$app->user
                          // \Yii::$app->user->identity = $user;
                          $userId=$userId;
                      } else {
                          \Yii::error("User not found for ID: $userId", __METHOD__);
                          $userId = []; // Reset if user not found
                      }
  
                  } catch (\Exception $error) {
                      \Yii::error("Error fetching user: " . $error->getMessage(), __METHOD__);
                      $userId = []; // Reset on error
                  }
              } else {
                  \Yii::error("Invalid token data: missing user ID", __METHOD__);
              }
  
          } catch (\Exception $e) {
              if ($e->getMessage() === "Expired token") {
                  $userId = []; // Treat as empty for expired tokens
              } else {
                  \Yii::error("Token decode error: " . $e->getMessage(), __METHOD__);
                  $userId = [];
              }
          }
  
      } else {
          \Yii::error("Token missing in request", __METHOD__);
      }
  
      return $userId;
  }
  
          /**
       * Extracts and returns the user ID from token data.
       *
       * @param array $tokenData The decoded token data, typically containing 'user_id'.
       *
       * @return mixed|string Returns the user ID if it exists in the token data. 
       *                      If 'user_id' is not set, returns an error message indicating an invalid token.
       */
      public static function getUserId($tokenData)
      {
          // Check if 'user_id' is set in the token data
          if (!isset($tokenData['user_id'])) {
              // Return an error message for invalid token (missing 'user_id')
              return "Invalid Token";
          } else {
              // Extract and return the user ID from the token data
              $userId = $tokenData['user_id'];
              return $userId;
          }
      }
  
      //Check Whether Token is Exists or Not
      public static function CheckTokenExistsOrNot($postData)
      {
  
          if (isset($postData['token']) && !empty($postData['token'])) {
              $result = $postData['token'];
          } else {
              $result = 0;
          }
          return $result;
      }


}

   






   





