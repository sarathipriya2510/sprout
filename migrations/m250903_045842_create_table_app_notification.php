<?php

use dektrium\user\migrations\Migration;

class m250903_045842_create_table_app_notification extends Migration
{
    /**
     * {@inheritdoc}
     */
      public function safeUp()
    {
        $this->createTable('{{%app_notification}}', [
            'id' => $this->primaryKey(),
            'type' => $this->tinyInteger()->notNull()->defaultValue(1),
            'academic_year' => $this->integer()->null(),
            'date' => $this->datetime()->null(),
            'student_id' => $this->integer()->null(),
            'message' => 'MEDIUMTEXT',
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
         $this->dropTable('{{%app_notification}}');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m250903_045842_create_table_app_notification cannot be reverted.\n";

        return false;
    }
    */
}
