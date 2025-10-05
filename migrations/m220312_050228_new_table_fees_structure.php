<?php

use dektrium\user\migrations\Migration;

/**
 * Class m220312_050228_new_table_fees_structure
 */
class m220312_050228_new_table_fees_structure extends Migration
{
    /**
     * @inheritdoc
     */
    public function Up()
    {
        $this->createTable('{{%fees_structure}}', [
            'id' => $this->primaryKey(),
            'academic_year' => $this->text()->null(),
            'grade_id' => $this->integer(11)->null(),
            'fees_type' => $this->integer(11)->null(),
            'due_date' => $this->datetime()->null(),
            'amount' => $this->float()->null(),
            'fine_amount' => $this->float()->null(),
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
        $this->dropTable('{{%fees_structure}}');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m220312_050228_new_table_fees_structure cannot be reverted.\n";

        return false;
    }
    */
}
