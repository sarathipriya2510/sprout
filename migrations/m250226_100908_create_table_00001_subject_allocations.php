<?php

use yii\db\Migration;

/**
 * Handles the creation of table `00001_subject_allocations`.
 */
class m250226_100908_create_table_00001_subject_allocations extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        
        $this->createTable('{{%subject_allocations}}', [
            'id' => $this->primaryKey(),
            'academic_year' => $this->integer(11)->null(),
            'subject_allocation_master_id' => $this->integer(11)->null(),
            'subject_id' => $this->integer(11)->null(),
            'staff_id' => $this->integer(11)->null(),
            'maximum_class_per_week' => $this->integer(11)->null(),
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
        $this->dropTable('{{%subject_allocations}}');
        
    }
}
