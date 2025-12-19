<?php

namespace app\models;

use yii\db\ActiveRecord;
use Yii;

class RoomImage extends ActiveRecord
{
    public static function tableName()
    {
        return 'room_image';
    }

    public function getRoom()
    {
        return $this->hasOne(Room::class, ['id' => 'room_id']);
    }

    public function getImageUrl()
    {
        // Check if the file_path is a full URL
        if (strpos($this->file_path, 'http') === 0) {
            return $this->file_path;
        }
        // Otherwise, construct the URL using the web alias
        return Yii::getAlias('@web') . $this->file_path;
    }
} 