<?php
namespace app\models;

use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;

class Room extends ActiveRecord
{
    public static function tableName()
    {
        return 'room';
    }

    public function getLocation()
    {
        return $this->hasOne(Location::class, ['id' => 'location_id']);
    }

    public function getAgent()
    {
        return $this->hasOne(User::class, ['id' => 'agent_id']);
    }

    public function getRoomImages()
    {
        return $this->hasMany(RoomImage::class, ['room_id' => 'id']);
    }

    public function getOrders()
    {
        return $this->hasMany(Order::class, ['room_id' => 'id']);
    }

    // Only virtual fields should be public
    public $imageFiles;
    public $location;
    public $city;
    public $area;
    public $type;

    public function rules()
    {
        return [
            [['title', 'rent', 'description', 'status', 'city', 'area', 'type'], 'required'],
            [['title', 'description', 'amenities', 'status', 'type'], 'string'],
            [['rent'], 'number'],
            [['location_id', 'agent_id'], 'integer'],
            ['imageFiles', 'file', 'skipOnEmpty' => true, 'extensions' => 'png, jpg, jpeg', 'maxSize' => 2*1024*1024, 'maxFiles' => 10],
            [['amenities'], 'safe'],
        ];
    }

    public function behaviors()
    {
        return [
            TimestampBehavior::class,
        ];
    }

    public function getLocationDisplay()
    {
        // First try the location relationship
        if ($this->location) {
            $locationParts = [];
            if (!empty($this->location->city)) {
                $locationParts[] = $this->location->city;
            }
            if (!empty($this->location->area)) {
                $locationParts[] = $this->location->area;
            }
            if (!empty($locationParts)) {
                return implode(', ', $locationParts);
            }
        }
        
        // If location relationship failed but we have location_id, try to load it manually
        if ($this->location_id && !$this->location) {
            $location = Location::findOne($this->location_id);
            if ($location) {
                $locationParts = [];
                if (!empty($location->city)) {
                    $locationParts[] = $location->city;
                }
                if (!empty($location->area)) {
                    $locationParts[] = $location->area;
                }
                if (!empty($locationParts)) {
                    return implode(', ', $locationParts);
                }
            }
        }
        
        // Fallback to direct city/area fields (virtual fields)
        if (!empty($this->city) || !empty($this->area)) {
            $locationParts = [];
            if (!empty($this->city)) {
                $locationParts[] = $this->city;
            }
            if (!empty($this->area)) {
                $locationParts[] = $this->area;
            }
            if (!empty($locationParts)) {
                return implode(', ', $locationParts);
            }
        }
        
        // If we have location_id but no location data, show that
        if ($this->location_id) {
            return 'Location ID: ' . $this->location_id . ' (no data)';
        }
        
        return 'Location not set';
    }
} 