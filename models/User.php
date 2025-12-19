<?php

namespace app\models;

use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

/**
 * @property string|null $session_token
 */
class User extends ActiveRecord implements IdentityInterface
{
    public static function tableName()
    {
        return 'user';
    }

    public static function findIdentity(
        $id
    ) {
        return static::findOne($id);
    }

    public static function findIdentityByAccessToken($token, $type = null)
    {
        return static::findOne(['accessToken' => $token]);
    }

    public static function findByUsername($username)
    {
        return static::findOne(['username' => $username]);
    }

    public function getId()
    {
        return $this->id;
    }

    public function getAuthKey()
    {
        return $this->auth_key;
    }

    public function validateAuthKey($authKey)
    {
        return $this->auth_key === $authKey;
    }

    public function validatePassword($password)
    {
        return \Yii::$app->security->validatePassword($password, $this->password_hash);
    }

    public function getRooms()
    {
        return $this->hasMany(Room::class, ['agent_id' => 'id']);
    }

    public function getStudentOrders()
    {
        return $this->hasMany(Order::class, ['student_id' => 'id']);
    }

    public function getAgentOrders()
    {
        return $this->hasMany(Order::class, ['agent_id' => 'id']);
    }

    public function getMessages()
    {
        return $this->hasMany(Message::class, ['sender_id' => 'id']);
    }
}
