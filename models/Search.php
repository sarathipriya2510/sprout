<?php

namespace app\models;

/**
 * This is the model class for table "search".
 *
 * @property string $id
 * @property integer $location_id
 * @property integer $group_id
 * @property string $all
 * @property integer $search_module
 * @property integer $status
 * @property string $created_by
 * @property string $created_on
 * @property string $updated_by
 * @property string $updated_on
 * @property string $system_datetime
 */
class Search extends \yii\db\ActiveRecord
{
    const TYPE_ALL = 1;
    const TYPE_GROUP = 2;
    const TYPE_SCHOOL = 3;
    
    const PERIOD_DAILY=1;
    const PERIOD_MONTHLY=2;
    const PERIOD_YEARLY=3;

    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'search';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['location_id', 'group_id', 'search_module', 'status'], 'integer'],
            [['all', 'created_by', 'updated_by'], 'string'],
            [['search_type','yearly','startdate','enddate'], 'safe'],
            [['created_on', 'updated_on', 'system_datetime','select_period'], 'safe'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'location_id' => 'Location ID',
            'group_id' => 'Group ID',
            'all' => 'All',
            'search_module' => 'Search Module',
            'Yearly'=>'Select Year',
            'status' => 'Status',
            'created_by' => 'Created By',
            'created_on' => 'Created On',
            'updated_by' => 'Updated By',
            'updated_on' => 'Updated On',
            'system_datetime' => 'System Datetime',
        ];
    }
}
