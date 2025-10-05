<?php

use yii\db\Migration;

/**
 * Class m250226_102910_create_table_00001_class_timing
 */
class m250226_102910_create_table_00001_class_timing extends Migration

{
    public function safeUp()
    {
        $this->createTable('{{%class_timing}}', [
            'id' => $this->primaryKey(),
            'session_name' => $this->string(256)->null(),
            'start_time' => $this->time()->notNull(),
            'end_time' => $this->time()->notNull(),
            'created_by' => $this->integer()->null(),
            'created_on' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_by' => $this->integer()->null(),
            'updated_on' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
        ]);
    }

    public function safeDown()
    {
        $this->dropTable('{{%class_timing}}');
    }
}