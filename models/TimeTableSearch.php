<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\TimeTable;

/**
 * TimeTableSearch represents the model behind the search form of `app\models\TimeTable`.
 */
class TimeTableSearch extends TimeTable
{
    // Declare public properties for search attributes.  These MUST match the
    // name used in the form's input elements.
    public $grade_id;
    public $section_id;
    public $monday;  // Add properties for filtering subjects
    public $tuesday;
    public $wednesday;
    public $thursday;
    public $friday;
    public $saturday;
    public $sunday;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            // Define validation rules. 'safe' means these attributes can be
            // safely assigned values from user input.  This is *crucial* for
            // search forms.  Include ALL attributes you want to be searchable.
            [['id', 'grade_id', 'section_id', 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'], 'integer'],
            [['time_table_id', 'session_time'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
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
        // Create a query to the TimeTable model
        $query = TimeTable::find();

        // Add conditions that should always apply (e.g., ordering, default filters)

        // Create the data provider.  This will handle pagination and sorting.
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        // Load the search form data and validate.
        $this->load($params);

        if (!$this->validate()) {
            // If validation fails, you can either return the data provider
            // with no filtering (show all records) or modify the query to
            // return no results.
            // $query->where('0=1'); // Return no results
            return $dataProvider;  // Return all records
        }

        // Build the search conditions based on the loaded data.
        // Use strict comparison (===) to ensure that the value is not empty.
        if ($this->grade_id !== null && $this->grade_id !== '') {
            $query->andFilterWhere(['grade_id' => $this->grade_id]);
        }

        if ($this->section_id !== null && $this->section_id !== '') {
            $query->andFilterWhere(['section_id' => $this->section_id]);
        }

        if ($this->monday !== null && $this->monday !== '') {
            $query->andFilterWhere(['monday' => $this->monday]);
        }

        if ($this->tuesday !== null && $this->tuesday !== '') {
            $query->andFilterWhere(['tuesday' => $this->tuesday]);
        }

        if ($this->wednesday !== null && $this->wednesday !== '') {
            $query->andFilterWhere(['wednesday' => $this->wednesday]);
        }

        if ($this->thursday !== null && $this->thursday !== '') {
            $query->andFilterWhere(['thursday' => $this->thursday]);
        }

        if ($this->friday !== null && $this->friday !== '') {
            $query->andFilterWhere(['friday' => $this->friday]);
        }

        if ($this->saturday !== null && $this->saturday !== '') {
            $query->andFilterWhere(['saturday' => $this->saturday]);
        }

        if ($this->sunday !== null && $this->sunday !== '') {
            $query->andFilterWhere(['sunday' => $this->sunday]);
        }

        $query->andFilterWhere(['like', 'time_table_id', $this->time_table_id])
              ->andFilterWhere(['like', 'session_time', $this->session_time]);


        return $dataProvider;
    }
}