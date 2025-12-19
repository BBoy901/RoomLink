<?php
namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use Yii;

class MessageSearch extends Message
{
    public $room_title;
    public $receiver_name;

    public function rules()
    {
        return [
            [['id', 'order_id', 'sender_id', 'created_at'], 'integer'],
            [['message', 'room_title', 'receiver_name'], 'safe'],
        ];
    }

    public function scenarios()
    {
        return Model::scenarios();
    }

    public function search($params)
    {
        $query = Message::find()->with(['order.room', 'order.student', 'order.agent', 'sender']);

        // Filter based on user role
        if (!Yii::$app->user->isGuest) {
            $user = Yii::$app->user->identity;
            if ($user->role === 'student') {
                // Students see messages related to their orders
                $query->joinWith(['order'])->where(['order.student_id' => $user->id]);
            } elseif ($user->role === 'agent') {
                // Agents see messages related to their rooms
                $query->joinWith(['order.room'])->where(['room.agent_id' => $user->id]);
            }
            // Admins see all messages
        }

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => ['created_at' => SORT_DESC],
            ],
            'pagination' => [
                'pageSize' => 20,
            ],
        ]);

        $this->load($params);
        if (!$this->validate()) {
            $query->where('0=1');
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
            'order_id' => $this->order_id,
            'sender_id' => $this->sender_id,
            'created_at' => $this->created_at,
        ]);

        $query->andFilterWhere(['like', 'message', $this->message]);

        // Filter by room title
        if ($this->room_title) {
            $query->joinWith(['order.room'])->andFilterWhere(['like', 'room.title', $this->room_title]);
        }

        return $dataProvider;
    }
} 