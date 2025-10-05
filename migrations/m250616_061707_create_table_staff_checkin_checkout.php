<?php

// use yii\db\Migration;
use dektrium\user\migrations\Migration;


class m250616_061707_create_table_staff_checkin_checkout extends Migration
{
    /**
     * {@inheritdoc}
     */
   public function Up()
    {
        $this->createTable('{{%employee_attendance_log}}', [
            'id' => $this->primaryKey(),
            'academic_year' => $this->integer()->null(),
            'employee_id' => $this->string(50)->null(),
            'date' => $this->date()->null(),
            'check_in_time'   => $this->string(50)->null(),        
            'check_out_time'  => $this->string(50)->null(),        
            'status'          => $this->string(50)->null(),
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
        $this->dropTable('{{%employee_attendance_log}}');
    }
    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m250616_061707_create_table_staff_checkin_checkout cannot be reverted.\n";

        return false;
    }
    */
}
