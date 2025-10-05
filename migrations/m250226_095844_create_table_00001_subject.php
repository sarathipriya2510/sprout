<?php

use dektrium\user\migrations\Migration;

/**
 * Class m250226_095844_create_table_00001_subject
 */
class m250226_095844_create_table_00001_subject extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%subject}}', [
            'id' => $this->primaryKey(),
            'subject_code' => $this->string(256)->notNull(),
            'subject_name' => $this->string(256)->notNull(),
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
        $this->dropTable('{{%subject}}');
    }
}
