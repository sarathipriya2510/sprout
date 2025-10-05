<?php

use dektrium\user\migrations\Migration;

class m250902_052722_create_table_weekly_reports_master extends Migration
{
    /**
     * {@inheritdoc}
     */
  
        public function safeUp()
    {
        $this->createTable('{{%weekly_reports_master}}', [
            'id' => $this->primaryKey(),
            'year_month' => $this->datetime()->null(),
            'week' => $this->integer()->null(),
            'student_id' => $this->integer()->null(),
            'academic_year' => $this->integer()->null(),
            'class' => $this->integer()->null(),
            'section' =>$this->integer()->null(),
            'behaviour_participation' =>'MEDIUMTEXT',
            'meal_time' => 'MEDIUMTEXT',
            'motor_skill' => 'MEDIUMTEXT',
            'teacher_remarks' =>'MEDIUMTEXT',
            'created_by' => $this->integer()->null(),
            'created_on' => $this->datetime()->null(),
            'updated_by' => $this->integer()->null(),
            'updated_on' => $this->datetime()->null(),
        ], $this->tableOptions);
    }

    /**
     * {@inheritdoc}
     */
     public function safeDown()
    {
         $this->dropTable('{{%weekly_reports_master}}');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m250902_052722_create_table_weekly_reports_master cannot be reverted.\n";

        return false;
    }
    */
}
