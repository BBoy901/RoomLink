<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Room;

class RoomSearch extends Model
{
    public $search_location;
    public $type;
    public $min_price;
    public $max_price;
    public $keyword;
    public $location_id;
    public $amenities_filter;

    public function rules()
    {
        return [
            [['search_location', 'type', 'keyword'], 'safe'],
            [['min_price', 'max_price', 'location_id'], 'integer'],
            ['amenities_filter', 'each', 'rule' => ['string']],
        ];
    }

    public function search($params)
    {
        $query = Room::find()->joinWith('location');

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['pageSize' => 12],
            'sort' => ['defaultOrder' => ['created_at' => SORT_DESC]],
        ]);

        if ($this->load($params, '') && $this->validate()) {
            $query->andFilterWhere(['or',
                ['like', 'location.city', $this->search_location],
                ['like', 'location.area', $this->search_location]
            ]);

            $query->andFilterWhere(['or',
                ['like', 'room.title', $this->keyword],
                ['like', 'room.description', $this->keyword],
                ['like', 'location.city', $this->keyword],
                ['like', 'location.area', $this->keyword],
            ]);

            $query->andFilterWhere(['room.location_id' => $this->location_id]);
            $query->andFilterWhere(['room.type' => $this->type]);
            $query->andFilterWhere(['>=', 'room.rent', $this->min_price]);
            $query->andFilterWhere(['<=', 'room.rent', $this->max_price]);

            if (!empty($this->amenities_filter)) {
                foreach ($this->amenities_filter as $amenity) {
                    $query->andWhere(['like', 'room.amenities', $amenity]);
                }
            }
        }

        return $dataProvider;
    }
} 