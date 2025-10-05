<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * Search represents the model behind the search form about `app\modules\sales\models\Log`.
 */
class LogSearch extends CustomErrorLog
{
    /**
     * @inheritdoc
     */
      
    public function rules()
    {
        return [
            [['error_time','use_id','url','error_title','error_file','error_line','error_type','error_level','status'], 'safe'],

        ];
    }

    /**
     * @inheritdoc
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params)
    {

    $currentUser = Yii::$app->user->identity; // Assuming you are using Yii's built-in user component
     $userId = Yii::$app->user->getId();
    $isAdmin = Yii::$app->authManager->getAssignment('admin', $userId) !== null;
        $query = CustomErrorLog::find();
        
        // add conditions that should always apply here

    if ($isAdmin && empty($currentUser['company_id'])) {
    $query->where(['!=','user_id',''])->orderBy(['error_time' => SORT_DESC]);
} else if ($isAdmin && !empty($currentUser['company_id'])) {
    // Otherwise, retrieve employees based on the current user's company_id
    $query->where(['company_id' => $currentUser['company_id']])->andWhere(['!=','user_id',''])->orderBy(['error_time' => SORT_DESC]);
} else {
        $query->where(['user_id' => $userId])->andWhere(['!=','user_id',''])->orderBy(['error_time' => SORT_DESC]);;;
    }

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => $query->count(),
            ],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
          
        ]);
        $query->andFilterWhere(['like', 'user_id', $this->user_id])                                       
                
                ->andFilterWhere(['like', 'company_code', $this->company_code]);
            

         // $query->andFilterWhere(['like', 'log_time', $this->log_time])                                       
                
         //        ->andFilterWhere(['like', 'prefix', $this->prefix])
         //        ->andFilterWhere(['like', 'level', $this->level])
                
         //        ->andFilterWhere(['like', 'category', $this->category])
                
         //        ;
            
            
        return $dataProvider;
    }
    
}
