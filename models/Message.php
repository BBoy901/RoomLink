<?php
namespace app\models;

use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;
use Yii;

class Message extends ActiveRecord
{
    public static function tableName()
    {
        return 'message';
    }

    public function behaviors()
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'createdAtAttribute' => 'created_at',
                'updatedAtAttribute' => false, // Message table doesn't have updated_at
            ],
        ];
    }

    public function rules()
    {
        return [
            [['order_id', 'sender_id', 'message'], 'required'],
            [['order_id', 'sender_id', 'created_at'], 'integer'],
            [['message'], 'string', 'max' => 1000],
            [['order_id'], 'exist', 'skipOnError' => true, 'targetClass' => Order::class, 'targetAttribute' => ['order_id' => 'id']],
            [['sender_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['sender_id' => 'id']],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'order_id' => 'Order',
            'sender_id' => 'Sender',
            'message' => 'Message',
            'created_at' => 'Sent At',
        ];
    }

    public function getOrder()
    {
        return $this->hasOne(Order::class, ['id' => 'order_id']);
    }

    public function getSender()
    {
        return $this->hasOne(User::class, ['id' => 'sender_id']);
    }

    public function getReceiver()
    {
        if ($this->order) {
            if ($this->sender_id === $this->order->student_id) {
                return $this->order->agent;
            } else {
                return $this->order->student;
            }
        }
        return null;
    }

    public function getRoom()
    {
        return $this->hasOne(Room::class, ['id' => 'order.room_id'])->via('order');
    }

    public function isFromCurrentUser()
    {
        return $this->sender_id === Yii::$app->user->id;
    }

    public function getFormattedTime()
    {
        return Yii::$app->formatter->asDatetime($this->created_at, 'php:M j, Y g:i A');
    }
} 