<?php

use dektrium\user\migrations\Migration;

/**
 * Class m220323_073433_new_table_section
 */
class m220323_073433_new_table_section extends Migration
{
    /**
     * @inheritdoc
     */
    public function safeUp()
    {
        $this->createTable('{{%section}}', [
            'id' => $this->primaryKey(),
            'section_name' => $this->string(256)->null(),
            'description' => $this->string(256)->null(),
            'created_by' => $this->integer()->null(),
            'created_on' => $this->datetime()->null(),
            'updated_by' => $this->integer()->null(),
            'updated_on' => $this->datetime()->null(),
                ], $this->tableOptions);
    }

    /**
     * @inheritdoc
     */
    public function safeDown()
    {
        $this->dropTable('{{%section}}');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m220323_073433_new_table_section cannot be reverted.\n";

        return false;
    }
    */
}
