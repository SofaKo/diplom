<?php
/** @var yii\web\View $this */
/** @var app\models\Order $order */

use yii\helpers\Url;

$this->title = 'Заказ оформлен';
?>

<div class="text-center py-5">
    <div style="font-size: 5rem; margin-bottom: 20px;"><i class="fa-solid fa-circle-check"></i></div>
    <h1 class="fw-bold mb-3">Заказ успешно оформлен!</h1>
    <p class="text-muted mb-2">Номер вашего заказа:</p>
    <h2 style="color: #FF6B9D; font-weight: 700; letter-spacing: 2px;"><?= $order->order_number ?></h2>
    <p class="text-muted mt-3">Мы свяжемся с вами для подтверждения заказа</p>
    <p class="text-muted">Контактный телефон: <strong><?= $order->contact_phone ?></strong></p>
    
    <div class="mt-4">
        <a href="<?= Url::to(['site/catalog']) ?>" class="btn btn-primary-custom btn-lg me-3">Продолжить покупки</a>
        <a href="<?= Url::to(['site/orders']) ?>" class="btn btn-outline-secondary btn-lg">Мои заказы</a>
    </div>
</div>
