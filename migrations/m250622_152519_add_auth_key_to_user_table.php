<?php

use yii\db\Migration;

class m250622_152519_add_auth_key_to_user_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m250622_152519_add_auth_key_to_user_table cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m250622_152519_add_auth_key_to_user_table cannot be reverted.\n";

        return false;
    }
    */
}
