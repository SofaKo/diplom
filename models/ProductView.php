<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "product_view".
 *
 * @property int $id
 * @property int $product_id
 * @property int|null $client_id
 * @property string|null $session_id
 * @property int $created_at
 *
 * @property Product $product
 */
class ProductView extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'product_view';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['product_id', 'created_at'], 'required'],
            [['product_id', 'client_id', 'created_at'], 'integer'],
            [['session_id'], 'string', 'max' => 100],
            [['product_id'], 'exist', 'skipOnError' => true, 'targetClass' => Product::class, 'targetAttribute' => ['product_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'product_id' => 'Product ID',
            'client_id' => 'Client ID',
            'session_id' => 'Session ID',
            'created_at' => 'Created At',
        ];
    }

    /**
     * Gets query for [[Product]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProduct()
    {
        return $this->hasOne(Product::class, ['id' => 'product_id']);
    }
}
