<?php

// use yii\db\Migration;
use dektrium\user\migrations\Migration;

class m250616_061315_create_table_student_exam_marks extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function Up()
    {
         $this->createTable('{{%student_exam_marks}}', [
            'id' => $this->primaryKey(),
            'academic_year' => $this->integer()->null(),
            'class' => $this->string(50)->null(),
            'section' => $this->string(50)->null(),
            'exam_term' => $this->string(50)->null(),
            'roll_no' => $this->integer()->null(),
            'subject_name' => $this->string(50)->null(),
           'student_id' => $this->integer()->null(),
            'marks' => $this->integer()->null(),
            'created_by' => $this->integer()->null(),
            'created_on' => $this->timestamp()->null(),
            'updated_by' => $this->integer()->null(),
            'updated_on' => $this->timestamp()->null(),
        ], $this->tableOptions);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
               $this->dropTable('{{%student_exam_marks}}');        

    }
    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m250616_061315_create_table_student_exam_marks cannot be reverted.\n";

        return false;
    }
    */
}
