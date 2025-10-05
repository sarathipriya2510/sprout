<?php

use dektrium\user\migrations\Migration;

/**
 * Class m230209_073444_alter_table_capital
 */
class m230209_073444_alter_table_capital extends Migration
{
    /**
     * @inheritdoc
     */
    public function Up()
    {
        $this->addColumn('{{%capital}}','academic_year',  $this->integer(11)->null().' AFTER id');
    }

    /**
     * @inheritdoc
     */
    public function safeDown()
    {
        $this->dropColumn('{{%capital}}','academic_year');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230209_073444_alter_table_capital cannot be reverted.\n";

        return false;
    }
    */
}
