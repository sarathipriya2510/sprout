<?php

use dektrium\user\migrations\Migration;

/**
 * Class m221213_054148_new_table_not_attented_terms
 */
class m221213_054148_new_table_not_attented_terms_history extends Migration
{
    /**
     * @inheritdoc
     */
    public function Up()
    {
        $this->createTable('{{%not_attented_terms_history}}', [
            'id' => $this->primaryKey(),
            'student_id' => $this->integer(11)->null(),
            'course_id' => $this->integer(11)->null(),
            'fees_type' => $this->integer(11)->null(),
            'total_amount' => $this->float()->null(),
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
        $this->dropTable('{{%not_attented_terms_history}}');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221213_054148_new_table_not_attented_terms cannot be reverted.\n";

        return false;
    }
    */
}
