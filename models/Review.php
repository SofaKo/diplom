<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property int $order_id
 * @property int $client_id
 * @property int|null $product_id
 * @property int $rating
 * @property string|null $text
 * @property int $is_published
 * @property int $created_at
 * @property int $updated_at
 */
class Review extends ActiveRecord
{
    public static function tableName()
    {
        return 'review';
    }

    public function rules()
    {
        return [
            [['order_id', 'client_id', 'rating'], 'required'],
            [['order_id', 'client_id', 'product_id', 'rating', 'is_published', 'created_at', 'updated_at'], 'integer'],
            [['text'], 'string'],
            [['rating'], 'in', 'range' => [1, 2, 3, 4, 5]],
            [['is_published'], 'default', 'value' => 0],
            [['order_id'], 'unique', 'message' => 'Вы уже оставили отзыв к этому заказу'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'order_id' => 'Заказ',
            'client_id' => 'Клиент',
            'product_id' => 'Товар',
            'rating' => 'Оценка',
            'text' => 'Отзыв',
            'is_published' => 'Опубликован',
            'created_at' => 'Создан',
            'updated_at' => 'Обновлён',
        ];
    }

    public function getOrder()
    {
        return $this->hasOne(Order::class, ['id' => 'order_id']);
    }

    public function getClient()
    {
        return $this->hasOne(Client::class, ['id' => 'client_id']);
    }

    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if ($this->isNewRecord) {
                $this->created_at = time();
            }
            $this->updated_at = time();
            return true;
        }
        return false;
    }
}