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

    public function rules()
    {
        return [
            [['room_id', 'file_path'], 'required'],
            [['room_id'], 'integer'],
            [['file_path'], 'string', 'max' => 255],
            [['room_id'], 'exist', 'skipOnError' => true, 'targetClass' => Room::class, 'targetAttribute' => ['room_id' => 'id']],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'room_id' => 'Room ID',
            'file_path' => 'File Path',
        ];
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