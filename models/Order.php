<?php
namespace app\models;

use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;

class Order extends ActiveRecord
{
    public static function tableName()
    {
        return 'order';
    }

    public function behaviors()
    {
        return [
            TimestampBehavior::class => [
                'class' => TimestampBehavior::class,
                'createdAtAttribute' => 'created_at',
                'updatedAtAttribute' => false, // Order table doesn't have updated_at
            ],
        ];
    }

    public function rules()
    {
        return [
            [['student_id', 'room_id', 'agent_id', 'status'], 'required'],
            [['student_id', 'room_id', 'agent_id', 'created_at'], 'integer'],
            [['status'], 'string', 'max' => 20],
            [['status'], 'in', 'range' => ['pending', 'approved', 'rejected', 'completed', 'cancelled']],
            [['student_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['student_id' => 'id']],
            [['room_id'], 'exist', 'skipOnError' => true, 'targetClass' => Room::class, 'targetAttribute' => ['room_id' => 'id']],
            [['agent_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['agent_id' => 'id']],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'Order ID',
            'student_id' => 'Student',
            'room_id' => 'Room',
            'agent_id' => 'Agent',
            'status' => 'Status',
            'created_at' => 'Created At',
        ];
    }

    public function getStudent()
    {
        return $this->hasOne(User::class, ['id' => 'student_id']);
    }

    public function getRoom()
    {
        return $this->hasOne(Room::class, ['id' => 'room_id']);
    }

    public function getAgent()
    {
        return $this->hasOne(User::class, ['id' => 'agent_id']);
    }

    public function getMessages()
    {
        return $this->hasMany(Message::class, ['order_id' => 'id']);
    }
} 