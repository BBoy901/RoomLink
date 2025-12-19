<?php
namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;

class OrderSearch extends Order
{
    public function rules()
    {
        return [
            [['id', 'student_id', 'room_id', 'agent_id', 'created_at'], 'integer'],
            [['status'], 'safe'],
        ];
    }

    public function scenarios()
    {
        return Model::scenarios();
    }

    public function search($params)
    {
        $query = Order::find();
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);
        $this->load($params);
        if (!$this->validate()) {
            $query->where('0=1');
            return $dataProvider;
        }
        $query->andFilterWhere([
            'id' => $this->id,
            'student_id' => $this->student_id,
            'room_id' => $this->room_id,
            'agent_id' => $this->agent_id,
            'created_at' => $this->created_at,
        ]);
        $query->andFilterWhere(['like', 'status', $this->status]);
        return $dataProvider;
    }
} 