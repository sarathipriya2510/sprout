<?php

use dektrium\user\migrations\Migration;

/**
 * Class m230425_094607_alter_table_cash_history
 */
class m230425_094607_alter_table_cash_history extends Migration
{
    /**
     * @inheritdoc
     */
    public function Up()
    {
        $this->addColumn('{{%cash_history}}','academic_year',  $this->integer(11)->null().' AFTER id');
    }

    /**
     * @inheritdoc
     */
    public function safeDown()
    {
        $this->dropColumn('{{%cash_history}}','academic_year');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230425_094607_alter_table_cash_history cannot be reverted.\n";

        return false;
    }
    */
}
