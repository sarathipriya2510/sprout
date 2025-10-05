<?php

use dektrium\user\migrations\Migration;
/**
 * Class m240908_160745_alter_table_loan
 */
class m240908_160745_alter_table_loan extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function Up()
    {
        $this->addColumn('{{%loan}}','loan_type',  $this->integer(11)->null().' AFTER id');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%loan}}','loan_type');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m240908_160745_alter_table_loan cannot be reverted.\n";

        return false;
    }
    */
}
