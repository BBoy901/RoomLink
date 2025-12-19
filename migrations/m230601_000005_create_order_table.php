<?php
use yii\db\Migration;

class m230601_000005_create_order_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('order', [
            'id' => $this->primaryKey(),
            'student_id' => $this->integer()->notNull(),
            'room_id' => $this->integer()->notNull(),
            'agent_id' => $this->integer()->notNull(),
            'status' => $this->string(20)->notNull()->defaultValue('pending'),
            'created_at' => $this->integer()->notNull(),
        ]);
        $this->addForeignKey('fk_order_student', 'order', 'student_id', 'user', 'id', 'CASCADE');
        $this->addForeignKey('fk_order_room', 'order', 'room_id', 'room', 'id', 'CASCADE');
        $this->addForeignKey('fk_order_agent', 'order', 'agent_id', 'user', 'id', 'CASCADE');
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk_order_student', 'order');
        $this->dropForeignKey('fk_order_room', 'order');
        $this->dropForeignKey('fk_order_agent', 'order');
        $this->dropTable('order');
    }
} 