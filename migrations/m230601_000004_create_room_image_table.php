<?php
use yii\db\Migration;

class m230601_000004_create_room_image_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('room_image', [
            'id' => $this->primaryKey(),
            'room_id' => $this->integer()->notNull(),
            'file_path' => $this->string()->notNull(),
        ]);
        $this->addForeignKey('fk_room_image_room', 'room_image', 'room_id', 'room', 'id', 'CASCADE');
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk_room_image_room', 'room_image');
        $this->dropTable('room_image');
    }
} 