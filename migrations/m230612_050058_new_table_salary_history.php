<?php

use dektrium\user\migrations\Migration;

/**
 * Class m230612_050058_new_table_salary_history
 */
class m230612_050058_new_table_salary_history extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function Up()
    {
        $this->createTable('{{%salary_history}}', [
            'id' => $this->primaryKey(),
            'employee_id' =>$this->integer(11)->null(),
            'salary_updated_date'=> $this->date()->null(),
            'last_updated_salary' => $this->float()->null(),
            'current_salary' => $this->float()->null(),
            'remarks' => $this->string(256)->null(),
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
        $this->dropTable('{{%salary_history}}');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230612_050058_new_table_salary_history cannot be reverted.\n";

        return false;
    }
    */
}
