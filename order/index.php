<?php

use app\models\Order;
use app\models\OrderStatus;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;

/** @var yii\web\View $this */
/** @var app\models\OrderSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */
/** @var int $newCount */
/** @var int $inProgressCount */
/** @var int $completedCount */
/** @var int $cancelledCount */

$this->title = 'Заказы';

$orderSearch = Yii::$app->request->get('OrderSearch');
$activeStatus = $orderSearch['status_id'] ?? null;
$statuses = OrderStatus::find()->orderBy(['sort_order' => SORT_ASC])->all();
?>

<div class="orders-page">
    
    <!-- Заголовок -->
    <div class="page-header">
        <div>
            <h1>Заказы</h1>
            <p>Управление заказами магазина</p>
        </div>
    </div>

    <!-- Карточки статусов -->
    <div class="status-cards">
        <a href="<?= Url::to(['order/index']) ?>" class="status-card <?= !$activeStatus ? 'active' : '' ?>">
            <div class="status-dot" style="background: #6C5CE7;"></div>
            <div class="status-info">
                <span class="status-count"><?= $newCount + $inProgressCount + $completedCount + $cancelledCount ?></span>
                <span class="status-label">Все</span>
            </div>
        </a>
        
        <a href="<?= Url::to(['order/index', 'OrderSearch[status_id]' => 1]) ?>" class="status-card new <?= $activeStatus == 1 ? 'active' : '' ?>">
            <div class="status-dot"></div>
            <div class="status-info">
                <span class="status-count"><?= $newCount ?></span>
                <span class="status-label">Новые</span>
            </div>
        </a>
        
        <a href="<?= Url::to(['order/index', 'OrderSearch[status_id]' => '2,3,4,5']) ?>" class="status-card progress1 <?= in_array($activeStatus, ['2,3,4,5']) ? 'active' : '' ?>">
            <div class="status-dot"></div>
            <div class="status-info">
                <span class="status-count"><?= $inProgressCount ?></span>
                <span class="status-label">В работе</span>
            </div>
        </a>
        
        <a href="<?= Url::to(['order/index', 'OrderSearch[status_id]' => 6]) ?>" class="status-card completed <?= $activeStatus == 6 ? 'active' : '' ?>">
            <div class="status-dot"></div>
            <div class="status-info">
                <span class="status-count"><?= $completedCount ?></span>
                <span class="status-label">Выполнено</span>
            </div>
        </a>
        
        <a href="<?= Url::to(['order/index', 'OrderSearch[status_id]' => 7]) ?>" class="status-card cancelled <?= $activeStatus == 7 ? 'active' : '' ?>">
            <div class="status-dot"></div>
            <div class="status-info">
                <span class="status-count"><?= $cancelledCount ?></span>
                <span class="status-label">Отменено</span>
            </div>
        </a>
    </div>

    <!-- Карточки заказов -->
    <div class="orders-list">
        <?php if ($dataProvider->getCount() == 0): ?>
        <div class="empty-state">
            <div class="empty-icon"><i class="fa-solid fa-box-open"></i></div>
            <h3>Заказов нет</h3>
            <p>Когда появятся заказы, они отобразятся здесь</p>
        </div>
        <?php else: ?>
            <?php foreach ($dataProvider->models as $order): ?>
            <?php 
                $status = $order->status;
                $statusBg = $status->color ?? '#3498db';
                $client = $order->client;
            ?>
            <a href="<?= Url::to(['order/view', 'id' => $order->id]) ?>" class="order-card">
                <div class="order-left">
                    <span class="order-number">#<?= Html::encode($order->order_number) ?></span>
                    <span class="order-date"><?= date('d.m.Y', $order->created_at) ?> в <?= date('H:i', $order->created_at) ?></span>
                </div>
                
                <div class="order-center">
                    <?php if ($client): ?>
                    <div class="order-client">
                        <div class="client-avatar" style="background: <?= $statusBg ?>;">
                            <?= mb_substr($client->full_name, 0, 1) ?>
                        </div>
                        <div>
                            <strong><?= Html::encode($client->full_name) ?></strong>
                            <span><?= Html::encode($client->phone) ?></span>
                        </div>
                    </div>
                    <?php else: ?>
                    <span class="text-muted">Клиент не указан</span>
                    <?php endif; ?>
                </div>
                
                <div class="order-details">
                    <div class="order-items-preview">
                        <?php foreach (array_slice($order->orderItems, 0, 3) as $item): ?>
                        <span class="item-badge"><?= Html::encode($item->product_name) ?> ×<?= $item->quantity ?></span>
                        <?php endforeach; ?>
                        <?php if (count($order->orderItems) > 3): ?>
                        <span class="item-badge">+<?= count($order->orderItems) - 3 ?> ещё</span>
                        <?php endif; ?>
                    </div>
                    <div class="order-delivery">
                        <span><?= date('d.m', strtotime($order->delivery_date)) ?> • <?= $order->delivery_time ?></span>
                    </div>
                </div>
                
                <div class="order-right">
                    <div class="order-price">
                        <?= number_format($order->total_amount, 0, '', ' ') ?> ₽
                        <?php if ($order->discount_amount > 0): ?>
                        <small class="discount">-<?= number_format($order->discount_amount, 0, '', ' ') ?> ₽</small>
                        <?php endif; ?>
                    </div>
                    <span class="order-status-badge" style="background: <?= $statusBg ?>20; color: <?= $statusBg ?>;">
                        <?= $status->name ?? '—' ?>
                    </span>
                    <?php if ($order->delivery_photo): ?>
                    <span class="photo-badge"><i class="fa-solid fa-camera"></i></span>
                    <?php endif; ?>
                </div>
            </a>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- Пагинация -->
    <?php if ($dataProvider->getCount() > 0): ?>
    <div class="pagination-wrapper">
        <?= \yii\widgets\LinkPager::widget([
            'pagination' => $dataProvider->pagination,
            'options' => ['class' => 'custom-pagination'],
            'linkOptions' => ['class' => 'page-link'],
            'disabledPageCssClass' => 'disabled',
            'activePageCssClass' => 'active',
        ]) ?>
    </div>
    <?php endif; ?>

</div>

<style>
.orders-page {
    max-width: 1200px;
}

.page-header {
    margin-bottom: 30px;
}

.page-header h1 {
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 5px;
    letter-spacing: -0.5px;
}

.page-header p {
    color: #888;
    margin: 0;
}

/* Карточки статусов */
.status-cards {
    display: flex;
    gap: 10px;
    margin-bottom: 30px;
    flex-wrap: wrap;
}

.status-card {
    background: white;
    border-radius: 16px;
    padding: 16px 22px;
    display: flex;
    align-items: center;
    gap: 12px;
    text-decoration: none;
    transition: all 0.3s;
    border: 2px solid transparent;
    min-width: 140px;
    flex: 1;
}

.status-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.06);
}

.status-card.active {
    border-color: #6C5CE7;
    box-shadow: 0 8px 25px rgba(108,92,231,0.15);
}

.status-card.new.active { border-color: #3498db; }
.status-card.progress1.active { border-color: #f39c12; }
.status-card.completed.active { border-color: #2ecc71; }
.status-card.cancelled.active { border-color: #e74c3c; }

.status-dot {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    flex-shrink: 0;
}

.status-card.new .status-dot { background: #3498db; }
.status-card.progress1 .status-dot { background: #f39c12; }
.status-card.completed .status-dot { background: #2ecc71; }
.status-card.cancelled .status-dot { background: #e74c3c; }

.status-info {
    display: flex;
    flex-direction: column;
}

.status-count {
    font-size: 1.5rem;
    font-weight: 700;
    line-height: 1.2;
}

.status-label {
    font-size: 0.8rem;
    color: #888;
}

/* Список заказов */
.orders-list {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.order-card {
    background: white;
    border-radius: 20px;
    padding: 20px 24px;
    display: flex;
    align-items: center;
    gap: 20px;
    text-decoration: none;
    color: inherit;
    transition: all 0.3s;
    border: 1px solid #f0f0f0;
}

.order-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.06);
    border-color: transparent;
}

.order-left {
    display: flex;
    flex-direction: column;
    min-width: 130px;
}

.order-number {
    font-weight: 700;
    font-size: 1rem;
    color: #6C5CE7;
}

.order-date {
    font-size: 0.8rem;
    color: #999;
    margin-top: 2px;
}

.order-center {
    flex: 1;
    min-width: 0;
}

.order-client {
    display: flex;
    align-items: center;
    gap: 10px;
}

.client-avatar {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 700;
    font-size: 0.9rem;
    flex-shrink: 0;
}

.order-client div {
    display: flex;
    flex-direction: column;
}

.order-client strong {
    font-size: 0.9rem;
}

.order-client span {
    font-size: 0.8rem;
    color: #888;
}

.order-details {
    display: flex;
    flex-direction: column;
    gap: 6px;
    min-width: 200px;
}

.order-items-preview {
    display: flex;
    flex-wrap: wrap;
    gap: 4px;
}

.item-badge {
    background: #f5f5f5;
    padding: 3px 10px;
    border-radius: 20px;
    font-size: 0.75rem;
    color: #666;
    white-space: nowrap;
}

.order-delivery {
    font-size: 0.8rem;
    color: #999;
}

.order-right {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 6px;
    min-width: 160px;
}

.order-price {
    font-size: 1.2rem;
    font-weight: 700;
}

.order-price .discount {
    display: block;
    color: #2ecc71;
    font-size: 0.8rem;
    font-weight: 500;
}

.order-status-badge {
    padding: 5px 14px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
}

.photo-badge {
    font-size: 1.2rem;
}

/* Пустое состояние */
.empty-state {
    text-align: center;
    padding: 60px 20px;
    background: white;
    border-radius: 20px;
}

.empty-icon {
    font-size: 4rem;
    margin-bottom: 15px;
    opacity: 0.6;
}

.empty-state h3 {
    font-weight: 700;
    color: #333;
}

.empty-state p {
    color: #999;
}

/* Пагинация */
.pagination-wrapper {
    margin-top: 20px;
    display: flex;
    justify-content: center;
}

.custom-pagination {
    display: flex;
    gap: 5px;
}

.custom-pagination .page-link {
    border-radius: 12px !important;
    border: none;
    padding: 8px 16px;
    color: #333;
    font-weight: 500;
    transition: all 0.2s;
}

.custom-pagination .active .page-link {
    background: #6C5CE7;
    color: white;
}

@media (max-width: 768px) {
    .order-card {
        flex-direction: column;
        align-items: flex-start;
        gap: 12px;
    }
    
    .order-right {
        flex-direction: row;
        width: 100%;
        justify-content: space-between;
        align-items: center;
    }
    
    .status-cards {
        flex-wrap: nowrap;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
    
    .status-card {
        min-width: 100px;
        flex: none;
    }
}
</style>
