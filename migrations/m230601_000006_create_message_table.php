<?php
use yii\db\Migration;

class m230601_000006_create_message_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('message', [
            'id' => $this->primaryKey(),
            'order_id' => $this->integer()->notNull(),
            'sender_id' => $this->integer()->notNull(),
            'message' => $this->text()->notNull(),
            'created_at' => $this->integer()->notNull(),
        ]);
        $this->addForeignKey('fk_message_order', 'message', 'order_id', 'order', 'id', 'CASCADE');
        $this->addForeignKey('fk_message_sender', 'message', 'sender_id', 'user', 'id', 'CASCADE');
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk_message_order', 'message');
        $this->dropForeignKey('fk_message_sender', 'message');
        $this->dropTable('message');
    }
} 