<?php

use dektrium\user\migrations\Migration;

/**
 * Class m250111_093910_alter_table_enquiry_follow_up_history
 */
class m250111_093910_alter_table_enquiry_follow_up_history extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function Up()
    {
        $this->addColumn('{{%enquiry_follow_up_history}}','sibling_enquiry_id',  $this->integer(11)->null().' AFTER student_enquiry_id');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%enquiry_follow_up_history}}','sibling_enquiry_id');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m250111_093910_alter_table_enquiry_follow_up_history cannot be reverted.\n";

        return false;
    }
    */
}
