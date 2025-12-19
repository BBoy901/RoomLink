<?php
use yii\db\Migration;

class m230601_000003_create_room_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('room', [
            'id' => $this->primaryKey(),
            'title' => $this->string()->notNull(),
            'description' => $this->text()->notNull(),
            'type' => $this->string()->notNull(),
            'rent' => $this->decimal(10,2)->notNull(),
            'location_id' => $this->integer()->notNull(),
            'agent_id' => $this->integer()->notNull(),
            'amenities' => $this->text()->null(),
            'status' => $this->string(20)->notNull()->defaultValue('available'),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ]);
        $this->addForeignKey('fk_room_location', 'room', 'location_id', 'location', 'id', 'CASCADE');
        $this->addForeignKey('fk_room_agent', 'room', 'agent_id', 'user', 'id', 'CASCADE');
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk_room_location', 'room');
        $this->dropForeignKey('fk_room_agent', 'room');
        $this->dropTable('room');
    }
} 