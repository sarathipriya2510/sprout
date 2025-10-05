<?php

use dektrium\user\migrations\Migration;

/**
 * Class m230713_053319_employee_salary
 */
class m230713_053319_employee_salary extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function Up()
    {
        $this->createTable('{{%employee_salary}}', [
            'id' => $this->primaryKey(),
            'employee_id' =>$this->integer(11)->null(),
            'salary_date'=> $this->datetime()->null(),
            'basic_salary' => $this->float()->null(),
            'revised_salary' => $this->float()->null(),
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
        $this->dropTable('{{%employee_salary}}');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230713_053319_employee_salary cannot be reverted.\n";

        return false;
    }
    */
}
