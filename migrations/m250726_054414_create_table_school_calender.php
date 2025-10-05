<?php

use dektrium\user\migrations\Migration;

class m250726_054414_create_table_school_calender extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
 $this->createTable('{{%school_calender}}', [
            'id' => $this->primaryKey(),
            'date' => $this->date()->null(),
            'is_holiday' => $this->boolean()->null(),
            'holiday_name' => $this->string(256)->null(),
            'is_weekend' =>  $this->boolean()->null(),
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
        echo "m250726_054414_create_table_school_calender cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m250726_054414_create_table_school_calender cannot be reverted.\n";

        return false;
    }
    */
}
