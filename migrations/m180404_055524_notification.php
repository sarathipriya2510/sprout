<?php


use dektrium\user\migrations\Migration;



class m180404_055524_notification extends Migration
{
   
    public function Up()
    {
        
        $this->createTable('{{%notification}}', [
            'id' => $this->primaryKey(),
            'master_id' => $this->integer()->null(),
            'section'  => $this->string(50)->notNull(),
            'subject'  => $this->string(50)->notNull(),
            'message_content'  => $this->string(50)->notNull(),
            'mode' =>  $this->string(50)->notNull(),
            'group_id' => $this->text()->null(),
            'user_id' => $this->integer(10)->defaultValue(0),
            'read' => $this->integer(1)->defaultValue(0),
            'sent_on' => $this->timestamp()->null(),
            'created_by' => $this->string(50)->null(),
            'created_on' => $this->timestamp()->null(),
            'updated_by' => $this->string(50)->null(),
            'updated_on' => $this->timestamp()->null(),
        ], $this->tableOptions);

    }
    
    /**
     * @inheritdoc
     */
    public function safeDown()
    {
        $this->dropTable('{{%notification}}');
    }

    
}
