<?php

use yii\db\Migration;

class m250626_070403_altertable_student_master extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
$this->alterColumn('{{%student_master}}', 'aadhar_number', $this->string(255)->null()->after('aadhar_document'));
$this->alterColumn('{{%employees}}', 'aadhar_number', $this->string(255)->null()->after('class_taken'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
       $this->dropColumn('{{%student_master}}','aadhar_number');
        $this->dropColumn('{{%employees}}','aadhar_number');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m250626_070403_altertable_student_master cannot be reverted.\n";

        return false;
    }
    */
}
