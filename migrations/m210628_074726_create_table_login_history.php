<?php

use dektrium\user\migrations\Migration;

/**
 * Class m210628_074726_create_table_login_history
 */
class m210628_074726_create_table_login_history extends Migration
{
    /**
     * @inheritdoc
     */
    public function Up()
    {
        $this->createTable('{{%login_history}}', [
            'id' => $this->primaryKey(),
            'user_id'=>$this->integer()->null(),
            'login_date' => $this->datetime()->null(),
            'location' => $this->string(256)->null(),
            'device' => $this->string(256)->null(),
                ], $this->tableOptions);
    }

    /**
     * @inheritdoc
     */
    public function safeDown()
    {
        $this->dropTable('{{%login_history}}');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m210628_074726_create_table_login_history cannot be reverted.\n";

        return false;
    }
    */
}
