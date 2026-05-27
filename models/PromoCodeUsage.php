<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "promo_code_usage".
 *
 * @property int $id
 * @property int $promo_code_id
 * @property int $order_id
 * @property int $client_id
 * @property float $discount_applied
 * @property int $created_at
 *
 * @property Client $client
 * @property Order $order
 * @property PromoCode $promoCode
 */
class PromoCodeUsage extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'promo_code_usage';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['promo_code_id', 'order_id', 'client_id', 'discount_applied', 'created_at'], 'required'],
            [['promo_code_id', 'order_id', 'client_id', 'created_at'], 'integer'],
            [['discount_applied'], 'number'],
            [['promo_code_id', 'order_id'], 'unique', 'targetAttribute' => ['promo_code_id', 'order_id']],
            [['promo_code_id'], 'exist', 'skipOnError' => true, 'targetClass' => PromoCode::class, 'targetAttribute' => ['promo_code_id' => 'id']],
            [['order_id'], 'exist', 'skipOnError' => true, 'targetClass' => Order::class, 'targetAttribute' => ['order_id' => 'id']],
            [['client_id'], 'exist', 'skipOnError' => true, 'targetClass' => Client::class, 'targetAttribute' => ['client_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'promo_code_id' => 'Promo Code ID',
            'order_id' => 'Order ID',
            'client_id' => 'Client ID',
            'discount_applied' => 'Discount Applied',
            'created_at' => 'Created At',
        ];
    }

    /**
     * Gets query for [[Client]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getClient()
    {
        return $this->hasOne(Client::class, ['id' => 'client_id']);
    }

    /**
     * Gets query for [[Order]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOrder()
    {
        return $this->hasOne(Order::class, ['id' => 'order_id']);
    }

    /**
     * Gets query for [[PromoCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPromoCode()
    {
        return $this->hasOne(PromoCode::class, ['id' => 'promo_code_id']);
    }
}
