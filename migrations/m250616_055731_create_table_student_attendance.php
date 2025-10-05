<?php

// use yii\db\Migration;
use dektrium\user\migrations\Migration;

class m250616_055731_create_table_student_attendance extends Migration
{
    /**
     * {@inheritdoc}
     */
     public function Up()
    {
         $this->createTable('{{%student_attendance}}', [
            'id' => $this->primaryKey(),
            'academic_year' => $this->integer(11)->null(),
            'student_id' => $this->integer(11)->null(),
            'attendance_date' => $this->date()->null(),
            'class' => $this->integer(11)->null(),
            'section' => $this->integer(11)->null(),
            'attendance_status' => $this->integer(11)->null(),
            'created_by' => $this->integer(11)->null(),
            'created_on' => $this->timestamp()->null(),
            'updated_by' => $this->integer(11)->null(),
            'updated_on' => $this->timestamp()->null(),    
        ], $this->tableOptions);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%student_attendance}}');
        
    }


    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m250616_055731_create_table_student_attendance cannot be reverted.\n";

        return false;
    }
    */
}
