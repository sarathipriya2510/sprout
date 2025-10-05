<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;

class SubjectAllocationMasterSearch extends SubjectAllocationMaster
{
    public function rules()
    {
        return [
            [['id'], 'integer'],
            [['subject_name', 'teacher_name'], 'safe'],
        ];
    }

    public function search($params)
    {
        $query = SubjectAllocationMaster::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 10,
            ],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere(['id' => $this->id]);
        $query->andFilterWhere(['like', 'subject_name', $this->subject_name]);
        $query->andFilterWhere(['like', 'teacher_name', $this->teacher_name]);

        return $dataProvider;
    }
}
