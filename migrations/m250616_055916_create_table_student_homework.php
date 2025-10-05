<?php

// use yii\db\Migration;
use dektrium\user\migrations\Migration;


class m250616_055916_create_table_student_homework extends Migration
{
    /**
     * {@inheritdoc}
     */
    
    /**
     * {@inheritdoc}
     */
    public function Up()
    {
        $this->createTable('{{%student_homework}}', [
        'id' => $this->primaryKey(),
        'academic_year' => $this->integer()->null(),
        'homework_date' => $this->date()->null(),
        'class' => $this->integer()->null(), 
        'section' => $this->string(50)->null(),
        'subject' => $this->string(100)->null(),
        'message' => $this->text()->null(), 
        'created_by' => $this->integer()->null(),
        'created_on' => $this->timestamp()->null()->defaultExpression('CURRENT_TIMESTAMP'),
        'updated_by' => $this->integer()->null(),
        'updated_on' => $this->timestamp()->null()->defaultExpression('CURRENT_TIMESTAMP'),
    ], $this->tableOptions);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%student_homework}}');
        
    }
    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m250616_055916_create_table_student_homework cannot be reverted.\n";

        return false;
    }
    */
}
