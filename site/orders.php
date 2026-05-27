<?php
/** @var yii\web\View $this */
/** @var app\models\Order[] $orders */

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Мои заказы';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="orders-page">
    <h1 class="mb-4" style="font-weight: 700;">Мои заказы</h1>
    
    <?php if (empty($orders)): ?>
        <div class="text-center py-5">
            <div style="font-size: 4rem; margin-bottom: 20px;"><i class="fa-solid fa-box-open"></i></div>
            <h3 style="font-weight: 600;">У вас пока нет заказов</h3>
            <p class="text-muted mb-4">Самое время выбрать первый букет</p>
            <a href="<?= Url::to(['site/catalog']) ?>" class="btn btn-primary-custom btn-lg">Перейти в каталог</a>
        </div>
    <?php else: ?>
        <div class="row">
            <?php foreach ($orders as $order): ?>
            <div class="col-md-6 mb-4">
                <a href="<?= Url::to(['site/order-view', 'id' => $order->id]) ?>" style="text-decoration: none; color: inherit;">
                    <div class="card border-0 shadow-sm" style="border-radius: 20px; cursor: pointer; transition: all 0.3s;">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <h5 class="fw-bold mb-1">Заказ #<?= Html::encode($order->order_number) ?></h5>
                                    <small class="text-muted"><?= date('d.m.Y H:i', $order->created_at) ?></small>
                                </div>
                                <span class="badge" style="background: <?= $order->status->color ?? '#3498db' ?>; padding: 8px 16px; border-radius: 20px; color: white; font-size: 0.85rem;">
                                    <?= $order->status->name ?? 'Новый' ?>
                                </span>
                            </div>
                            
                            <?php foreach ($order->orderItems as $item): ?>
                            <div class="d-flex align-items-center mb-2">
                                <div style="width: 40px; height: 40px; background: #f8f9fa; border-radius: 10px; 
                                            display: flex; align-items: center; justify-content: center; margin-right: 10px; font-weight: 600; font-size: 0.85rem;">
                                    <?= $item->quantity ?>×
                                </div>
                                <div class="flex-grow-1">
                                    <small><?= Html::encode($item->product_name) ?></small>
                                </div>
                                <small class="text-muted"><?= number_format($item->total_price, 0, '', ' ') ?> ₽</small>
                            </div>
                            <?php endforeach; ?>
                            
                            <hr>
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <small class="text-muted">
                                        <i class="fa-regular fa-calendar me-1"></i>
                                        <?= date('d.m.Y', strtotime($order->delivery_date)) ?> • <?= $order->delivery_time ?>
                                    </small>
                                    <?php if ($order->discount_amount > 0): ?>
                                    <br><small class="text-success">
                                        <i class="fa-solid fa-tag me-1"></i>
                                        Скидка: −<?= number_format($order->discount_amount, 0, '', ' ') ?> ₽
                                        <?php if ($order->promo_code): ?>
                                            (<?= Html::encode($order->promo_code) ?>)
                                        <?php endif; ?>
                                    </small>
                                    <?php endif; ?>
                                </div>
                                <span class="fw-bold fs-5" style="color: #FF6B9D;">
                                    <?= number_format($order->total_amount, 0, '', ' ') ?> ₽
                                </span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<style>
.orders-page .card:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 40px rgba(0,0,0,0.1) !important;
}
</style>