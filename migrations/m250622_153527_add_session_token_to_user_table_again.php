<?php

use yii\db\Migration;

class m250622_153527_add_session_token_to_user_table_again extends Migration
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
        echo "m250622_153527_add_session_token_to_user_table_again cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m250622_153527_add_session_token_to_user_table_again cannot be reverted.\n";

        return false;
    }
    */
}
