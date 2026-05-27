<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "order_status".
 *
 * @property int $id
 * @property string $name
 * @property string $code
 * @property string|null $color
 * @property int|null $sort_order
 *
 * @property OrderStatusHistory[] $orderStatusHistories
 * @property Order[] $orders
 */
class OrderStatus extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'order_status';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name', 'code'], 'required'],
            [['sort_order'], 'integer'],
            [['name'], 'string', 'max' => 100],
            [['code'], 'string', 'max' => 50],
            [['color'], 'string', 'max' => 20],
            [['code'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Name',
            'code' => 'Code',
            'color' => 'Color',
            'sort_order' => 'Sort Order',
        ];
    }

    /**
     * Gets query for [[OrderStatusHistories]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOrderStatusHistories()
    {
        return $this->hasMany(OrderStatusHistory::class, ['status_id' => 'id']);
    }

    /**
     * Gets query for [[Orders]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOrders()
    {
        return $this->hasMany(Order::class, ['status_id' => 'id']);
    }
}
