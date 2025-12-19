<?php
use yii\db\Migration;

class m230601_000002_create_location_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('location', [
            'id' => $this->primaryKey(),
            'city' => $this->string()->notNull(),
            'area' => $this->string()->notNull(),
            'latitude' => $this->decimal(10,8)->null(),
            'longitude' => $this->decimal(11,8)->null(),
        ]);
    }

    public function safeDown()
    {
        $this->dropTable('location');
    }
} 