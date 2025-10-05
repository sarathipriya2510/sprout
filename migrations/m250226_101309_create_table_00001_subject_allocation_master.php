<?php

use yii\db\Migration;

/**
 * Handles the creation of table `00001_subject_allocation_master`.
 */
class m250226_101309_create_table_00001_subject_allocation_master extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
       
        $this->createTable('{{%subject_allocation_master}}', [
            'id' => $this->primaryKey(),
            'academic_year' => $this->integer(11)->null(),
            'grade_id' => $this->integer(11)->null(),
            'section_id' => $this->integer(11)->null(),
            'created_on' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_by' => $this->integer(11)->null(),
            'updated_on' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'created_by' => $this->integer(11)->null(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
   
        $this->dropTable('{{%subject_allocation_master}}');
    }
}
