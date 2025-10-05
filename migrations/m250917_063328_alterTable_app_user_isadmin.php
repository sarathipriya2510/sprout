<?php

use dektrium\user\migrations\Migration;

class m250917_063328_alterTable_app_user_isadmin extends Migration
{
    /**
     * {@inheritdoc}
     */
  public function safeUp()
    {
        $this->addColumn('{{%app_users}}', 'is_admin', $this->tinyInteger()->notNull()->defaultValue(0));
       
        
    }

    /**
     * {@inheritdoc}
     */
     public function safeDown()
    {
        $this->dropColumn('{{%app_users}}', 'is_admin');
    
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m250917_063328_alterTable_app_user_isadmin cannot be reverted.\n";

        return false;
    }
    */
}
