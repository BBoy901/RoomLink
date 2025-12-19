<?php

namespace app\models;

use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;

class Location extends ActiveRecord
{
    // ... existing code ...

    public function getRooms()
    {
        return $this->hasMany(Room::class, ['location_id' => 'id']);
    }

    public function getDisplayName()
    {
        $parts = [];
        if (!empty($this->city)) {
            $parts[] = $this->city;
        }
        if (!empty($this->area)) {
            $parts[] = $this->area;
        }
        return implode(', ', $parts);
    }
} 