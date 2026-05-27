<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\PromoCodeUsage;

/**
 * PromoCodeUsageSearch represents the model behind the search form of `app\models\PromoCodeUsage`.
 */
class PromoCodeUsageSearch extends PromoCodeUsage
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'promo_code_id', 'order_id', 'client_id', 'created_at'], 'integer'],
            [['discount_applied'], 'number'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params)
    {
        $query = PromoCodeUsage::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'id' => $this->id,
            'promo_code_id' => $this->promo_code_id,
            'order_id' => $this->order_id,
            'client_id' => $this->client_id,
            'discount_applied' => $this->discount_applied,
            'created_at' => $this->created_at,
        ]);

        return $dataProvider;
    }
}
