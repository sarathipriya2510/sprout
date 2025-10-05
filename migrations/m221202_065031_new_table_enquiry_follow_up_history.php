<?php

use dektrium\user\migrations\Migration;

/**
 * Class m221202_065031_new_table_enquiry_follow_up_history
 */
class m221202_065031_new_table_enquiry_follow_up_history extends Migration
{
    /**
     * @inheritdoc
     */
    public function Up()
    {
        $this->createTable('{{%enquiry_follow_up_history}}', [
            'id' => $this->primaryKey(),
            'student_enquiry_id' => $this->integer(11)->null(),
            'follow_up_date' => $this->datetime()->null(),
            'next_follow_up_date' => $this->datetime()->null(),
            'enquiry_status' => $this->integer(11)->null(),
            'remarks' => $this->string(256)->null(),
            'created_by' => $this->integer()->null(),
            'created_on' => $this->datetime()->null(),
            'updated_by' => $this->integer()->null(),
            'updated_on' => $this->datetime()->null(),
                ], $this->tableOptions);
    }

    /**
     * @inheritdoc
     */
    public function safeDown()
    {
        $this->dropTable('{{%enquiry_follow_up_history}}');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221202_065031_new_table_enquiry_follow_up_history cannot be reverted.\n";

        return false;
    }
    */
}
