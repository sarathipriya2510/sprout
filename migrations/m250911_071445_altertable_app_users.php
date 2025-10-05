<?php

use dektrium\user\migrations\Migration;

class m250911_071445_altertable_app_users extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%app_users}}', 'is_attendance_edit', $this->tinyInteger()->notNull()->defaultValue(0) . ' AFTER reset_password');
        $this->addColumn('{{%app_users}}', 'is_homework_edit', $this->tinyInteger()->notNull()->defaultValue(0) . ' AFTER is_attendance_edit');
        $this->addColumn('{{%app_users}}', 'is_announcement_edit', $this->tinyInteger()->notNull()->defaultValue(0) . ' AFTER is_homework_edit');
         $this->addColumn('{{%app_users}}', 'is_weekly_report_edit', $this->tinyInteger()->notNull()->defaultValue(0) . ' AFTER is_announcement_edit');
        
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%app_users}}', 'is_attendance_edit');
        $this->dropColumn('{{%app_users}}', 'is_homework_edit');
        $this->dropColumn('{{%app_users}}', 'is_announcement_edit');
        $this->dropColumn('{{%app_users}}', 'is_weekly_report_edit');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m250911_071445_altertable_app_users cannot be reverted.\n";

        return false;
    }
    */
}
