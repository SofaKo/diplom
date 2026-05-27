<?php
/** @var yii\web\View $this */
/** @var app\models\Client $client */
/** @var app\models\Order[] $orders */
/** @var app\models\Notification[] $notifications */
/** @var app\models\Favorite[] $favorites */
/** @var string $activeTab */

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Личный кабинет';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="profile-page">
    <!-- Профиль -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="border-radius: 20px; background: linear-gradient(135deg, #1a1a2e, #2d1f3d);">
                <div class="card-body p-4 d-flex align-items-center">
                    <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #FF6B9D, #FFA07A); 
                                border-radius: 50%; display: flex; align-items: center; justify-content: center; 
                                color: white; font-size: 1.5rem; font-weight: 700; margin-right: 20px;">
                        <?= mb_substr($client->full_name, 0, 1) ?>
                    </div>
                    <div class="text-white">
                        <h4 class="fw-bold mb-1"><?= Html::encode($client->full_name) ?></h4>
                        <p class="mb-0" style="opacity: 0.8;">
                            <?= Html::encode($client->phone) ?>
                            <?php if ($client->email): ?>
                                • <?= Html::encode($client->email) ?>
                            <?php endif; ?>
                        </p>
                    </div>
                    <a href="<?= Url::to(['client/logout']) ?>" class="btn btn-outline-light ms-auto" 
                       style="border-radius: 25px;" data-method="post">Выйти</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Табы -->
    <div class="card border-0 shadow-sm" style="border-radius: 20px; overflow: hidden;">
        <div class="card-header bg-white border-0 pt-3">
            <ul class="nav nav-pills" id="profileTabs">
                <li class="nav-item">
                    <a class="nav-link <?= $activeTab === 'orders' ? 'active' : '' ?>" 
                       href="<?= Url::to(['site/profile', 'tab' => 'orders']) ?>"
                       style="border-radius: 10px; padding: 12px 25px; font-weight: 600; margin-right: 10px;">
                        <i class="fa-solid fa-box me-2"></i>Заказы
                        <?php if (count($orders) > 0): ?>
                            <span class="badge bg-primary ms-1" style="border-radius: 50%;"><?= count($orders) ?></span>
                        <?php endif; ?>
                    </a>
                </li>
                <?php 
                    $unreadCount = 0;
                    foreach ($notifications as $n) {
                        if (!$n->is_read) $unreadCount++;
                    }
                    ?>

                    <a class="nav-link <?= $activeTab === 'notifications' ? 'active' : '' ?>" 
                    href="<?= Url::to(['site/profile', 'tab' => 'notifications']) ?>"
                    style="border-radius: 10px; padding: 12px 25px; font-weight: 600; margin-right: 10px;">
                        🔔 Уведомления
                        <?php if ($unreadCount > 0): ?>
                            <span class="badge bg-danger ms-1 notification-count" style="border-radius: 50%;"><?= $unreadCount ?></span>
                        <?php endif; ?>
                    </a>
                <li class="nav-item">
                    <a class="nav-link <?= $activeTab === 'favorites' ? 'active' : '' ?>" 
                       href="<?= Url::to(['site/profile', 'tab' => 'favorites']) ?>"
                       style="border-radius: 10px; padding: 12px 25px; font-weight: 600;">
                        <i class="fa-solid fa-heart me-2"></i>Избранное
                        <?php if (count($favorites) > 0): ?>
                            <span class="badge bg-danger ms-1" style="border-radius: 50%;"><?= count($favorites) ?></span>
                        <?php endif; ?>
                    </a>
                </li>
            </ul>
        </div>
        
        <div class="card-body p-4">
            <!-- Таб: Заказы -->
            <?php if ($activeTab === 'orders'): ?>
                <?php if (empty($orders)): ?>
                    <div class="text-center py-4">
                        <div style="font-size: 3rem; margin-bottom: 15px;"><i class="fa-solid fa-box-open"></i></div>
                        <h5 style="font-weight: 600;">У вас пока нет заказов</h5>
                        <p class="text-muted">Самое время выбрать первый букет</p>
                        <a href="<?= Url::to(['site/catalog']) ?>" class="btn btn-primary-custom">Перейти в каталог</a>
                    </div>
                <?php else: ?>
                    <?php foreach ($orders as $order): ?>
                    <div class="card border mb-3" style="border-radius: 15px;">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                <h6 class="fw-bold mb-1">
                                    <a href="<?= Url::to(['site/order-view', 'id' => $order->id]) ?>" 
                                    style="color: inherit; text-decoration: none;">
                                        Заказ #<?= Html::encode($order->order_number) ?>
                                    </a>
                                </h6>
                                    <small class="text-muted"><?= date('d.m.Y H:i', $order->created_at) ?></small>
                                </div>
                                <span class="badge" style="background: <?= $order->status->color ?? '#3498db' ?>; padding: 6px 14px; border-radius: 20px; color: white;">
                                    <?= $order->status->name ?? 'Новый' ?>
                                </span>
                            </div>
                            
                            <?php foreach ($order->orderItems as $item): ?>
                            <div class="d-flex align-items-center mb-2 py-2" style="border-bottom: 1px solid #f5f5f5;">
                                <span class="badge bg-light text-dark me-3"><?= $item->quantity ?>×</span>
                                <span class="flex-grow-1"><?= Html::encode($item->product_name) ?></span>
                                <span class="text-muted"><?= number_format($item->total_price, 0, '', ' ') ?> ₽</span>
                            </div>
                            <?php endforeach; ?>
                            
                            <div class="d-flex justify-content-between align-items-center mt-2">
                                <small class="text-muted">
                                    Доставка: <?= date('d.m.Y', strtotime($order->delivery_date)) ?> • <?= $order->delivery_time ?>
                                </small>
                                <div>
                                    <?php if ($order->discount_amount > 0): ?>
                                    <small class="text-success">−<?= number_format($order->discount_amount, 0, '', ' ') ?> ₽</small>
                                    <?php endif; ?>
                                    <span class="fw-bold ms-2" style="color: #FF6B9D;"><?= number_format($order->total_amount, 0, '', ' ') ?> ₽</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            <?php endif; ?>
            
            <!-- Таб: Уведомления -->
           <!-- Таб: Уведомления -->
<?php if ($activeTab === 'notifications'): ?>
    <?php if (empty($notifications)): ?>
        <div class="text-center py-4">
            <div style="font-size: 3rem; margin-bottom: 15px;">🔔</div>
            <h5 style="font-weight: 600;">Уведомлений нет</h5>
            <p class="text-muted">Здесь будет информация о статусе заказов</p>
        </div>
    <?php else: ?>
        <div class="d-flex justify-content-end mb-3">
            <button class="btn btn-sm btn-outline-secondary rounded-pill" onclick="readAllNotifications()">
                Отметить все прочитанными
            </button>
        </div>
        <?php foreach ($notifications as $notification): ?>
        <div class="d-flex p-3 mb-2 notification-item <?= $notification->is_read ? 'read' : 'unread' ?>" 
             style="border-radius: 12px; cursor: pointer;"
             data-id="<?= $notification->id ?>"
             onclick="readNotification(<?= $notification->id ?>, this)">
            <div class="flex-grow-1">
                <h6 class="fw-bold mb-1">
                    <?= Html::encode($notification->title) ?>
                    <?php if (!$notification->is_read): ?>
                    <span class="badge" style="background: #FF6B9D; border-radius: 20px; font-size: 0.7rem;">Новое</span>
                    <?php endif; ?>
                </h6>
                <p class="mb-1"><?= Html::encode($notification->message) ?></p>
                <small class="text-muted"><?= date('d.m.Y H:i', $notification->created_at) ?></small>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
<?php endif; ?>
            
            <!-- Таб: Избранное -->
            <?php if ($activeTab === 'favorites'): ?>
                <?php if (empty($favorites)): ?>
                    <div class="text-center py-4">
                        <div style="font-size: 3rem; margin-bottom: 15px;"><i class="fa-solid fa-heart"></i></div>
                        <h5 style="font-weight: 600;">В избранном пусто</h5>
                        <p class="text-muted">Добавляйте понравившиеся букеты в избранное</p>
                        <a href="<?= Url::to(['site/catalog']) ?>" class="btn btn-primary-custom">Перейти в каталог</a>
                    </div>
                <?php else: ?>
                    <div class="row g-3">
                        <?php foreach ($favorites as $favorite): ?>
                        <?php $product = $favorite->product; ?>
                        <?php if ($product): ?>
                        <div class="col-md-4">
                            <div class="card border" style="border-radius: 15px;">
                                <img src="<?= $product->getMainImage() ?>" 
                                     class="card-img-top" 
                                     alt="<?= Html::encode($product->name) ?>"
                                     style="height: 180px; object-fit: cover; border-radius: 15px 15px 0 0;">
                                <div class="card-body p-3">
                                    <h6 class="fw-bold"><?= Html::encode($product->name) ?></h6>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="fw-bold" style="color: #FF6B9D;"><?= number_format($product->getFinalPrice(), 0, '', ' ') ?> ₽</span>
                                        <button class="btn btn-sm btn-outline-danger" onclick="toggleFavorite(<?= $product->id ?>, this)" 
                                                style="border-radius: 20px;">
                                            <i class="fa-solid fa-heart"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
.nav-pills .nav-link {
    color: #666;
    transition: all 0.3s;
}

.nav-pills .nav-link.active {
    background: linear-gradient(135deg, #FF6B9D, #E84D7D) !important;
    color: white !important;
}

.nav-pills .nav-link:hover:not(.active) {
    background: #f8f9fa;
}
.notification-item {
    transition: all 0.3s;
    border-left: 3px solid transparent;
}

.notification-item.unread {
    background: #f8f9ff;
    border-left-color: #FF6B9D;
}

.notification-item.read {
    opacity: 0.7;
    background: white;
}

.notification-item:hover {
    background: #f5f5f5;
}
</style>

<script>
function toggleFavorite(productId, button) {
    fetch('<?= Url::to(['site/toggle-favorite']) ?>?id=' + productId)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                if (data.action === 'removed') {
                    button.closest('.col-md-4').remove();
                }
                // Можно показать уведомление
            }
        });
}
function readNotification(id, element) {
    fetch('<?= Url::to(['site/read-notification']) ?>?id=' + id)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                element.classList.remove('unread');
                element.classList.add('read');
                // Убираем бейдж "Новое"
                var badge = element.querySelector('.badge');
                if (badge) badge.remove();
                
                // Обновляем счётчик в табе
                updateNotificationCount();
            }
        });
}

function readAllNotifications() {
    fetch('<?= Url::to(['site/read-all-notifications']) ?>')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Обновляем все уведомления на странице
                document.querySelectorAll('.notification-item.unread').forEach(function(item) {
                    item.classList.remove('unread');
                    item.classList.add('read');
                    var badge = item.querySelector('.badge');
                    if (badge) badge.remove();
                });
                updateNotificationCount();
            }
        });
}

function updateNotificationCount() {
    // Обновляем счётчик в табе
    var unreadCount = document.querySelectorAll('.notification-item.unread').length;
    var badge = document.querySelector('.nav-link[href*="profile"] .badge');
    if (badge) {
        if (unreadCount > 0) {
            badge.textContent = unreadCount;
            badge.style.display = '';
        } else {
            badge.style.display = 'none';
        }
    }
}
</script>
