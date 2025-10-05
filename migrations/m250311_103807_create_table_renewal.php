<?php

use dektrium\user\migrations\Migration;

// use yii\db\Migration;

/**
 * Class m250311_103807_create_table_renewal
 */
class m250311_103807_create_table_renewal extends Migration
{
    /**
     * @inheritdoc
     */
    public function safeUp()
    {
        $this->createTable('{{%renewal}}', [
            'id' => $this->primaryKey(),
            'document_name' => $this->string(256)->null(),
            'document' => $this->string(256)->null(),
            'start_date' => $this->string(256)->null(),
            'expiry_date' => $this->string(256)->null(),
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
        $this->dropTable('{{%renewal}}');

    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m250311_103807_create_table_renewal cannot be reverted.\n";

        return false;
    }
    */
}
