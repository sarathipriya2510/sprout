<?php

use dektrium\user\migrations\Migration;

/**
 * Class m230209_075527_alter_table_loan
 */
class m230209_075527_alter_table_loan extends Migration
{
    /**
     * @inheritdoc
     */
    public function Up()
    {
        $this->addColumn('{{%loan}}','academic_year',  $this->integer(11)->null().' AFTER id');
    }

    /**
     * @inheritdoc
     */
    public function safeDown()
    {
        $this->dropColumn('{{%loan}}','academic_year');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230209_075527_alter_table_loan cannot be reverted.\n";

        return false;
    }
    */
}
