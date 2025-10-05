<?php

use dektrium\user\migrations\Migration;

class m250918_092929_alterTable_company_info extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%company_info}}', 'app_inout', $this->tinyInteger()->notNull()->defaultValue(1));
        $this->addColumn('{{%company_info}}', 'app_weekly_reports', $this->tinyInteger()->notNull()->defaultValue(1));
        $this->addColumn('{{%company_info}}', 'app_fees', $this->tinyInteger()->notNull()->defaultValue(1));
    }

    /**
     * {@inheritdoc}
     */
       public function safeDown()
    {
        $this->dropColumn('{{%company_info}}', 'app_inout');
        $this->dropColumn('{{%company_info}}', 'app_weekly_reports');
        $this->dropColumn('{{%company_info}}', 'app_fees');
    
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m250918_092929_alterTable_company_info cannot be reverted.\n";

        return false;
    }
    */
}
