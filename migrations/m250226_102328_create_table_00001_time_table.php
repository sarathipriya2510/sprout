<?php

use dektrium\user\migrations\Migration;

/**
 * Class m250226_102328_create_table_00001_time_table
 */
class m250226_102328_create_table_00001_time_table extends Migration
{
    /**
     * @inheritdoc
     */
    public function safeUp()
    {
        $this->createTable('{{%time_table}}', [
            'id' => $this->primaryKey(),
            'academic_year' => $this->integer(11)->null(),
            'grade_id' => $this->integer(11)->null(),
            'section_id' => $this->integer(11)->null(),
            'session_time' => $this->string(255)->null(), // Changed to string
            'sunday' => $this->integer(11)->null(),
            'monday' => $this->integer(11)->null(),
            'tuesday' => $this->integer(11)->null(),
            'wednesday' => $this->integer(11)->null(),
            'thursday' => $this->integer(11)->null(),
            'friday' => $this->integer(11)->null(),
            'saturday' => $this->integer(11)->null(),
            'created_on' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_by' => $this->integer(11)->null(),
            'updated_on' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'created_by' => $this->integer(11)->null(),
            'time_table_id' => $this->string(255)->null(), // ADDED THIS LINE
        ], $this->tableOptions);
    }

    /**
     * @inheritdoc
     */
    public function safeDown()
    {
        $this->dropTable('{{%time_table}}');
        
    }
}
