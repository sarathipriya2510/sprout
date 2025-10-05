<?php

use yii\db\Migration;

class m171203_121358_authitem_childtable_new_field extends Migration
{
  public function Up()
    {
        $this->addColumn('{{%auth_item_child}}', 'associated_ids', $this->string(1500)->null());

    }

    public function safeDown() {
        
        try {
            $this->dropColumn('{{%auth_item_child}}', 'associated_ids');
        } catch (Exception $ex) {
            $content = $ex->getMessage();
            if (preg_match_all("/The object '(.*?)'(.*?)is/is", $content, $match, PREG_SET_ORDER)) {

                $frValue = $match[0][1];
                $dropsql = "ALTER TABLE [auth_item_child] DROP CONSTRAINT $frValue";
                $this->execute($dropsql);
                $this->dropColumn('{{%auth_item_child}}', 'associated_ids');
            }
        }
    }
}

