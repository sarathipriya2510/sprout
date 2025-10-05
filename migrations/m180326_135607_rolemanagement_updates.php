<?php

use yii\db\Migration;
use yii\db\Schema;

/**
 * Class m180326_135607_rolemanagement_updates
 */
class m180326_135607_rolemanagement_updates extends Migration
{
    public function Up()
    
    {
        $this->addColumn('{{%auth_item_child}}', 'menu_id', Schema::TYPE_INTEGER);
        $this->addColumn('{{%auth_item_child}}', 'menu_others', Schema::TYPE_INTEGER);
        


    }

    /**
     * @inheritdoc
     */
    public function safeDown()
    {
        $this->dropColumn('{{%auth_item_child}}', 'menu_id');
        $this->dropColumn('{{%auth_item_child}}', 'menu_others');
   
    }
}
