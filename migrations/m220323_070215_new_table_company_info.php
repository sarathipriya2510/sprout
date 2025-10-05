<?php

use dektrium\user\migrations\Migration;

/**
 * Class m220323_070215_new_table_company_info
 */
class m220323_070215_new_table_company_info extends Migration
{
    /**
     * @inheritdoc
     */
    public function Up()
    {
        $this->createTable('{{%company_info}}', [
            'id' => $this->primaryKey(),
            'company_name'=> $this->string(256),
            'school_quote'=> $this->string(256),
            'school_register_no'=> $this->string(256),
             'company_logo'=> $this->string(256),
            'email' => $this->string(256),
            'contact_number' => $this->string(256),
            'street'=>$this->string(255),
            'city'=>$this->string(255),
            'state'=>$this->string(255),
            'pincode'=>$this->integer(11)->null(),
            'website'=>$this->string(255)->null(),
            'gst_no' => $this->string(256),
            'invoice_prefix' => $this->string(256),
            'invoice_payment_prefix' => $this->string(256),
            'admission_prefix' => $this->string(256),
            'rollno_prefix' => $this->string(256),
            'loan_prefix' => $this->string(256),
            'employee_prefix' => $this->string(256),
            'incorporation_date'=>$this->date()->null(),
            'created_by' => $this->string(50)->null(),
            'created_on' => $this->timestamp()->null(),
            'updated_by' => $this->string(50)->null(),
            'updated_on' => $this->timestamp()->null()
        ], $this->tableOptions);
        $this->insert('{{%company_info}}', array(
            "company_name" => 'SPARKLING TOPAZ PLAY SCHOOL',
            "school_quote" => 'Educating the Leaders of Future',
            "school_register_no" => '111111111',
            "website" => 'www.test.com',
            "company_logo" => 'STA-logo.png',      
            "email" => 'sparklingtopazplayschool@gmail.com ',
            "contact_number" => '9361409397',
            "street" => 'Omsakthi Nagar 9th Street',
            "city" => 'Ramanathapuram',
            "state" => 'Tamilnadu',
            "pincode" => '623504',
            "gst_no" => '33ARUPJ1860A120',
            'invoice_prefix' => 'INV-',
            'invoice_payment_prefix' => 'FR',
            'admission_prefix' => 'STA-',
            'rollno_prefix' => 'R',
            'loan_prefix' => 'LNO',
            'employee_prefix' => 'STPS_',
             "incorporation_date" => date('Y-m-d'),
            "created_on" => date('Y-m-d'),
            "created_by" => 1,
            "updated_by" => 1,
            "updated_on" => date('Y-m-d')
        ));
    }

    /**
     * @inheritdoc
     */
    public function safeDown()
    {
        $this->dropTable('{{%company_info}}');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m220323_070215_new_table_company_info cannot be reverted.\n";

        return false;
    }
    */
}
