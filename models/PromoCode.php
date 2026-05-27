<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property string $code
 * @property string $type
 * @property float $value
 * @property float $min_order_amount
 * @property float $max_discount
 * @property int $max_uses
 * @property int $used_count
 * @property int $is_active
 * @property int $starts_at
 * @property int $expires_at
 * @property int $created_at
 * @property int $updated_at
 */
class PromoCode extends ActiveRecord
{
    public static function tableName()
    {
        return 'promo_code';
    }

    public function rules()
    {
        return [
            [['code', 'type', 'value'], 'required'],
            [['type'], 'string'],
            [['value', 'min_order_amount', 'max_discount'], 'number'],
            [['max_uses', 'used_count', 'is_active', 'created_at', 'updated_at'], 'integer'],
             [['starts_at', 'expires_at'], 'safe'],
            [['code'], 'string', 'max' => 50],
            [['code'], 'unique'],
            [['code'], 'match', 'pattern' => '/^[A-Z0-9]+$/', 'message' => 'Только заглавные буквы и цифры'],
            ['type', 'in', 'range' => ['percent', 'fixed']],
            [['is_active'], 'default', 'value' => 1],
            [['used_count'], 'default', 'value' => 0],
            [['min_order_amount'], 'default', 'value' => 0],
            [['max_discount'], 'default', 'value' => null],
            [['max_uses'], 'default', 'value' => null],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'code' => 'Код',
            'type' => 'Тип скидки',
            'value' => 'Значение',
            'min_order_amount' => 'Мин. сумма',
            'max_discount' => 'Макс. скидка',
            'max_uses' => 'Макс. использований',
            'used_count' => 'Использовано',
            'is_active' => 'Активен',
            'starts_at' => 'Начало',
            'expires_at' => 'Окончание',
            'created_at' => 'Создан',
            'updated_at' => 'Обновлён',
        ];
    }

    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if (!empty($this->starts_at) && !is_numeric($this->starts_at)) {
                $this->starts_at = strtotime($this->starts_at);
            }
            if (empty($this->starts_at)) {
                $this->starts_at = time();
            }

            if (!empty($this->expires_at) && !is_numeric($this->expires_at)) {
                $this->expires_at = strtotime($this->expires_at);
            }
            if (empty($this->expires_at)) {
                $this->expires_at = time() + (86400 * 30);
            }

            $this->code = strtoupper($this->code);

            return true;
        }
        return false;
    }

    public function getPromoCodeUsages()
    {
        return $this->hasMany(PromoCodeUsage::class, ['promo_code_id' => 'id']);
    }
}