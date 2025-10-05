<?php

use dektrium\user\migrations\Migration;

class m250902_053302_create_table_weekly_reports extends Migration
{
    /**
     * {@inheritdoc}
     */
   public function safeUp()
       {
        $this->createTable('{{%weekly_reports}}', [
            'id' => $this->primaryKey(),
            'weekly_reports_master_id' => $this->integer()->null(),
            'subject' => $this->integer()->null(),
            'topic' => 'MEDIUMTEXT',
            'remarks' =>'MEDIUMTEXT',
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
         $this->dropTable('{{%weekly_reports}}');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m250902_053302_create_table_weekly_reports cannot be reverted.\n";

        return false;
    }
    */
}
