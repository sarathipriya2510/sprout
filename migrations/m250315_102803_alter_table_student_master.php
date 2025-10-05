<?php

use yii\db\Migration;

/**
 * Class m250315_102803_alter_table_student_master
 */
class m250315_102803_alter_table_student_master extends Migration
{
    /**
     * @inheritdoc
     */
    public function Up()
    {
        $this->addColumn('{{%student_master}}','aadhar_number',  $this->integer(11)->null().' AFTER aadhar_document');
        $this->addColumn('{{%student_master}}','birth_certificate_number',  $this->string(255)->null().' AFTER birth_document');
    }

    /**
     * @inheritdoc
     */
    public function safeDown()
    {
        $this->dropColumn('{{%student_master}}','aadhar_number');
        $this->dropColumn('{{%student_master}}','birth_certificate_number');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m250315_102803_alter_table_student_master cannot be reverted.\n";

        return false;
    }
    */
}
