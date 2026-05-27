<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "order".
 *
 * @property int $id
 * @property string $order_number
 * @property int $client_id
 * @property string $contact_phone Контактный номер для связи по заказу
 * @property string $delivery_address
 * @property string $delivery_date
 * @property string $delivery_time Временной интервал
 * @property string|null $comment
 * @property string|null $promo_code
 * @property float|null $discount_amount
 * @property float $total_amount
 * @property int $status_id
 * @property string|null $delivery_photo Фото заказа перед доставкой
 * @property string|null $payment_method
 * @property int $created_at
 * @property int $updated_at
 *
 * @property Client $client
 * @property Notification[] $notifications
 * @property OrderItem[] $orderItems
 * @property OrderStatusHistory[] $orderStatusHistories
 * @property PromoCodeUsage[] $promoCodeUsages
 * @property PromoCode[] $promoCodes
 * @property OrderStatus $status
 */
class Order extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'order';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['order_number', 'client_id', 'contact_phone', 'delivery_address', 'delivery_date', 'delivery_time', 'total_amount', 'status_id', 'created_at', 'updated_at'], 'required'],
            [['client_id', 'status_id', 'created_at', 'updated_at'], 'integer'],
            [['delivery_address', 'comment', 'payment_method'], 'string'],
            [['delivery_date'], 'safe'],
            [['discount_amount', 'total_amount'], 'number'],
            [['order_number', 'contact_phone'], 'string', 'max' => 20],
            [['delivery_time', 'promo_code'], 'string', 'max' => 50],
            [['delivery_photo'], 'string', 'max' => 255],
            [['order_number'], 'unique'],
            [['client_id'], 'exist', 'skipOnError' => true, 'targetClass' => Client::class, 'targetAttribute' => ['client_id' => 'id']],
            [['status_id'], 'exist', 'skipOnError' => true, 'targetClass' => OrderStatus::class, 'targetAttribute' => ['status_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'order_number' => 'Order Number',
            'client_id' => 'Client ID',
            'contact_phone' => 'Contact Phone',
            'delivery_address' => 'Delivery Address',
            'delivery_date' => 'Delivery Date',
            'delivery_time' => 'Delivery Time',
            'comment' => 'Comment',
            'promo_code' => 'Promo Code',
            'discount_amount' => 'Discount Amount',
            'total_amount' => 'Total Amount',
            'status_id' => 'Status ID',
            'delivery_photo' => 'Delivery Photo',
            'payment_method' => 'Payment Method',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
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
     * Gets query for [[Notifications]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getNotifications()
    {
        return $this->hasMany(Notification::class, ['order_id' => 'id']);
    }

    /**
     * Gets query for [[OrderItems]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOrderItems()
    {
        return $this->hasMany(OrderItem::class, ['order_id' => 'id']);
    }

    /**
     * Gets query for [[OrderStatusHistories]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOrderStatusHistories()
    {
        return $this->hasMany(OrderStatusHistory::class, ['order_id' => 'id']);
    }

    /**
     * Gets query for [[PromoCodeUsages]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPromoCodeUsages()
    {
        return $this->hasMany(PromoCodeUsage::class, ['order_id' => 'id']);
    }

    /**
     * Gets query for [[PromoCodes]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPromoCodes()
    {
        return $this->hasMany(PromoCode::class, ['id' => 'promo_code_id'])->viaTable('promo_code_usage', ['order_id' => 'id']);
    }

    /**
     * Gets query for [[Status]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStatus()
    {
        return $this->hasOne(OrderStatus::class, ['id' => 'status_id']);
    }
public static function generateOrderNumber()
{
    return 'ORD-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -5));
}

public function calculateTotal()
{
    $total = 0;
    foreach ($this->orderItems as $item) {
        $total += $item->total_price;
    }
    return $total - $this->discount_amount;
}

public function applyPromoCode($code)
{
    $promoCode = PromoCode::find()
        ->where(['code' => strtoupper($code), 'is_active' => 1])
        ->andWhere(['<=', 'starts_at', time()])
        ->andWhere(['>=', 'expires_at', time()])
        ->one();

    if (!$promoCode) {
        return ['success' => false, 'message' => 'Промокод не найден или срок действия истёк'];
    }

    if ($promoCode->max_uses && $promoCode->used_count >= $promoCode->max_uses) {
        return ['success' => false, 'message' => 'Промокод больше не действителен'];
    }

    if ($promoCode->code === 'WELCOME10') {
        $clientId = Yii::$app->session->get('client_id');
        if ($clientId) {
            $hasOrder = Order::find()
                ->where(['client_id' => $clientId])
                ->andWhere(['!=', 'status_id', 7])
                ->exists();
            if ($hasOrder) {
                return ['success' => false, 'message' => 'Промокод WELCOME10 доступен только для первого заказа'];
            }
        }
    }

    $cartTotal = $this->getCartTotal();
    if ($cartTotal < $promoCode->min_order_amount) {
        return [
            'success' => false, 
            'message' => 'Минимальная сумма заказа: ' . number_format($promoCode->min_order_amount, 0, '', ' ') . ' ₽'
        ];
    }

    $discount = 0;
    if ($promoCode->type === 'percent') {
        $discount = $cartTotal * ($promoCode->value / 100);
        if ($promoCode->max_discount && $discount > $promoCode->max_discount) {
            $discount = $promoCode->max_discount;
        }
    } elseif ($promoCode->type === 'fixed') {
        $discount = min($promoCode->value, $cartTotal);
    }

    $discount = round($discount, 2);

    return [
        'success' => true, 
        'discount' => $discount,
        'total' => $cartTotal - $discount,
        'message' => 'Промокод применён! Скидка: ' . number_format($discount, 0, '', ' ') . ' ₽'
    ];
}
public function getCartTotal()
{
    $session = Yii::$app->session;
    $cart = $session->get('cart', []);
    
    return array_sum(array_map(function($item) {
        return $item['price'] * $item['quantity'];
    }, $cart));
}

public function getStatusName()
{
    return $this->status ? $this->status->name : 'Неизвестно';
}

public function canChangeStatus()
{
    $completedStatuses = ['completed', 'cancelled'];
    return !in_array($this->status->code, $completedStatuses);
}

public function beforeSave($insert)
{
    if (parent::beforeSave($insert)) {
        if ($this->isNewRecord) {
            $this->created_at = time();
            if (empty($this->order_number)) {
                $this->order_number = self::generateOrderNumber();
            }
        }
        $this->updated_at = time();
        return true;
    }
    return false;
}
}
