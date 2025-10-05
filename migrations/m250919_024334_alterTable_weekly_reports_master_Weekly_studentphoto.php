<?php

use dektrium\user\migrations\Migration;

class m250919_024334_alterTable_weekly_reports_master_Weekly_studentphoto extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%weekly_reports_master}}', 'student_weekly_photo', $this->string(256)->null());
    }

    /**
     * {@inheritdoc}
     */
        public function safeDown()
    {
        $this->dropColumn('{{%weekly_reports_master}}', 'student_weekly_photo');
       
    
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m250919_024334_alterTable_weekly_reports_master_Weekly_studentphoto cannot be reverted.\n";

        return false;
    }
    */
}
