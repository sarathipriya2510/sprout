<?php

use dektrium\user\migrations\Migration;

/**
 * Class m230121_055513_alter_table_not_attented_terms_history
 */
class m230121_055513_alter_table_not_attented_terms_history extends Migration
{
    /**
     * @inheritdoc
     */
    public function Up()
    {
        $this->addColumn('{{%not_attented_terms_history}}','payment_month',  $this->string(50)->null().' AFTER fees_type');
    }

    /**
     * @inheritdoc
     */
    public function safeDown()
    {
        $this->dropColumn('{{%not_attented_terms_history}}','payment_month');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230121_055513_alter_table_not_attented_terms_history cannot be reverted.\n";

        return false;
    }
    */
}
