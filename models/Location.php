<?php
namespace app\models;

use yii\db\ActiveRecord;

class Location extends ActiveRecord
{
    public static function tableName()
    {
        return 'location';
    }

    public function getRooms()
    {
        return $this->hasMany(Room::class, ['location_id' => 'id']);
    }
} 