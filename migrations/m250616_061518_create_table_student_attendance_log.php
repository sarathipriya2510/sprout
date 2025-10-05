<?php

// use yii\db\Migration;
use dektrium\user\migrations\Migration;


class m250616_061518_create_table_student_attendance_log extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function Up()
    {
         $this->createTable('{{%student_attendance_log}}', [
            'id' => $this->primaryKey(),
            'academic_year' => $this->string(10)->notNull(),
            'student_id' => $this->integer(11)->notNull(),
            'date' => $this->date()->notNull(),
            'class' => $this->string(10)->notNull(),
            'section' => $this->string(5)->notNull(),
            'check_in_time' => $this->string(50)->null(),  
            'check_out_time' =>$this->string(50)->null(),  
            'status' => $this->tinyInteger(1)->notNull(),
            'created_by' => $this->integer(11)->notNull(),
            'created_on' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_by' => $this->integer(11)->null(),
            'updated_on' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),

        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%student_attendance_log}}');
       
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m250616_061518_create_table_student_attendance_log cannot be reverted.\n";

        return false;
    }
    */
}
