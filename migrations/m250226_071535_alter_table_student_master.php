<?php

use dektrium\user\migrations\Migration;

/**
 * Class m250226_071535_alter_table_student_master
 */
class m250226_071535_alter_table_student_master extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function Up()
    {
        $this->addColumn('{{%student_master}}','aadhar_document',  $this->string(255)->null().' AFTER status');
        $this->addColumn('{{%student_master}}','birth_document',  $this->string(255)->null().' AFTER aadhar_document');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%student_master}}','aadhar_document');
        $this->dropColumn('{{%student_master}}','birth_document');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m250226_071535_alter_table_student_master cannot be reverted.\n";

        return false;
    }
    */
}
