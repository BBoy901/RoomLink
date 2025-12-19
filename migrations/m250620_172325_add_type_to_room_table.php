<?php

use yii\db\Migration;

class m250620_172325_add_type_to_room_table extends Migration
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
        echo "m250620_172325_add_type_to_room_table cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m250620_172325_add_type_to_room_table cannot be reverted.\n";

        return false;
    }
    */
}
