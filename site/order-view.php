<?php
/** @var yii\web\View $this */
/** @var app\models\Order $order */

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Заказ #' . $order->order_number;
$this->params['breadcrumbs'][] = ['label' => 'Личный кабинет', 'url' => ['site/profile']];
$this->params['breadcrumbs'][] = ['label' => 'Мои заказы', 'url' => ['site/profile', 'tab' => 'orders']];
$this->params['breadcrumbs'][] = $this->title;

$statusColors = [
    'new' => '#3498db',
    'confirmed' => '#2ecc71',
    'processing' => '#f39c12',
    'ready_for_delivery' => '#9b59b6',
    'in_delivery' => '#e67e22',
    'completed' => '#27ae60',
    'cancelled' => '#e74c3c',
];
$statusColor = $statusColors[$order->status->code ?? ''] ?? '#3498db';

$allStatuses = \app\models\OrderStatus::find()->orderBy(['sort_order' => SORT_ASC])->all();
$currentSortOrder = $order->status->sort_order ?? 0;

$review = \app\models\Review::findOne(['order_id' => $order->id]);
$canReview = $order->status->code === 'completed' && !$review;
?>

<div class="order-view-page">
    
    <!-- Заголовок -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 style="font-weight: 700; margin-bottom: 5px;">Заказ #<?= Html::encode($order->order_number) ?></h1>
            <p class="text-muted mb-0">Создан <?= date('d.m.Y в H:i', $order->created_at) ?></p>
        </div>
        <div>
            <a href="<?= Url::to(['site/profile', 'tab' => 'orders']) ?>" class="btn btn-outline-secondary rounded-pill">
                <i class="fa-solid fa-arrow-left me-2"></i>Все заказы
            </a>
        </div>
    </div>

    <div class="row g-4">
        <!-- Левая колонка -->
        <div class="col-lg-8">
            
            <!-- Статус заказа -->
            <div class="card border-0 shadow-sm mb-4" style="border-radius: 20px; overflow: hidden;">
                <div class="card-header border-0 d-flex justify-content-between align-items-center py-3" 
                     style="background: <?= $statusColor ?>; color: white;">
                    <h5 class="mb-0 fw-bold">Статус заказа</h5>
                    <span class="badge bg-white" style="color: <?= $statusColor ?>; padding: 8px 18px; border-radius: 20px; font-size: 0.9rem;">
                        <?= $order->status->name ?? 'Неизвестно' ?>
                    </span>
                </div>
                <div class="card-body p-4">
                    <div class="status-timeline">
                        <div class="d-flex justify-content-between align-items-center">
                            <?php foreach ($allStatuses as $index => $st): ?>
                                <?php 
                                $isActive = $st->sort_order <= $currentSortOrder;
                                $isCurrent = $st->id == $order->status_id;
                                ?>
                                <div class="text-center" style="flex: 1; position: relative;">
                                    <?php if ($index < count($allStatuses) - 1): ?>
                                    <div style="position: absolute; top: 18px; left: 50%; width: 100%; height: 3px; 
                                                background: <?= $isActive ? $statusColor : '#e0e0e0' ?>; z-index: 0;"></div>
                                    <?php endif; ?>
                                    
                                    <div style="width: 36px; height: 36px; border-radius: 50%; 
                                                background: <?= $isCurrent ? $statusColor : ($isActive ? $statusColor : '#e0e0e0') ?>; 
                                                display: flex; align-items: center; justify-content: center;
                                                margin: 0 auto 8px; position: relative; z-index: 1;
                                                border: 3px solid white; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                                        <?php if ($isActive): ?>
                                            <i class="fa-solid fa-check" style="color: white; font-size: 0.8rem;"></i>
                                        <?php endif; ?>
                                    </div>
                                    <small style="font-size: 0.68rem; color: <?= $isCurrent ? $statusColor : '#999' ?>; 
                                                   font-weight: <?= $isCurrent ? '700' : '400' ?>; display: block; line-height: 1.2;">
                                        <?= Html::encode($st->name) ?>
                                    </small>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Фото букета -->
            <?php if ($order->delivery_photo): ?>
            <div class="card border-0 shadow-sm mb-4" style="border-radius: 20px; overflow: hidden;">
                <div class="card-header border-0 bg-white py-3">
                    <h5 class="mb-0 fw-bold">Фото букета перед отправкой</h5>
                </div>
                <div class="card-body p-4 text-center">
                    <img src="<?= '/' . $order->delivery_photo ?>" 
                         alt="Фото букета #<?= $order->order_number ?>"
                         style="max-width: 100%; max-height: 500px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                    <p class="text-muted mt-3 mb-0">
                        <small>Фотография сделана флористом перед отправкой. Именно этот букет был доставлен вам.</small>
                    </p>
                </div>
            </div>
            <?php endif; ?>

            <!-- Отзыв -->
            <?php if ($review): ?>
            <div class="card border-0 shadow-sm mb-4" style="border-radius: 20px;">
                <div class="card-header border-0 bg-white py-3">
                    <h5 class="mb-0 fw-bold">Ваш отзыв</h5>
                </div>
                <div class="card-body p-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                        <i class="fa-<?= $i <= $review->rating ? 'solid' : 'regular' ?> fa-star" 
                           style="color: #f39c12; font-size: 1.2rem;"></i>
                        <?php endfor; ?>
                        <span class="text-muted ms-2" style="font-size: 0.85rem;"><?= date('d.m.Y', $review->created_at) ?></span>
                    </div>
                    <?php if ($review->text): ?>
                    <p class="mb-0" style="line-height: 1.6;"><?= Html::encode($review->text) ?></p>
                    <?php else: ?>
                    <p class="text-muted mb-0">Без комментария</p>
                    <?php endif; ?>
                </div>
            </div>
            <?php elseif ($canReview): ?>
            <div class="card border-0 shadow-sm mb-4" style="border-radius: 20px; border: 2px dashed #e0e0e0;">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Оставить отзыв</h5>
                    <form id="reviewForm" onsubmit="submitReview(event, <?= $order->id ?>)">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Оценка</label>
                            <div class="rating-stars" id="ratingStars">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                <i class="fa-solid fa-star star-item" data-rating="<?= $i ?>" 
                                   style="font-size: 1.5rem; color: #f39c12; cursor: pointer; margin-right: 5px; transition: all 0.2s;"
                                   onmouseover="highlightStars(<?= $i ?>)" 
                                   onmouseout="resetStars()"
                                   onclick="setRating(<?= $i ?>)"></i>
                                <?php endfor; ?>
                            </div>
                            <input type="hidden" name="rating" id="reviewRating" value="5">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Комментарий</label>
                            <textarea name="text" class="form-control" rows="3" 
                                      style="border-radius: 12px; padding: 12px; border: 1px solid #e0e0e0;" 
                                      placeholder="Расскажите о ваших впечатлениях..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary-custom px-4">
                            <i class="fa-solid fa-paper-plane me-2"></i>Отправить отзыв
                        </button>
                    </form>
                </div>
            </div>
            <?php endif; ?>

            <!-- Состав заказа -->
            <div class="card border-0 shadow-sm mb-4" style="border-radius: 20px;">
                <div class="card-header border-0 bg-white py-3">
                    <h5 class="mb-0 fw-bold">Состав заказа</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead style="background: #fafafa;">
                                <tr>
                                    <th style="padding: 15px 20px;">Товар</th>
                                    <th style="padding: 15px 20px; text-align: center;">Кол-во</th>
                                    <th style="padding: 15px 20px; text-align: center;">Цена</th>
                                    <th style="padding: 15px 20px; text-align: right;">Сумма</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($order->orderItems as $item): ?>
                                <tr>
                                    <td style="padding: 15px 20px;">
                                        <div class="d-flex align-items-center">
                                            <?php 
                                            $product = \app\models\Product::findOne($item->product_id);
                                            $image = $product ? $product->getMainImage() : 'https://placehold.co/40x40/f8f9fa/e84393';
                                            ?>
                                            <img src="<?= $image ?>" 
                                                 alt="<?= Html::encode($item->product_name) ?>"
                                                 style="width: 45px; height: 45px; object-fit: cover; border-radius: 10px; margin-right: 12px;">
                                            <span class="fw-bold"><?= Html::encode($item->product_name) ?></span>
                                        </div>
                                    </td>
                                    <td style="padding: 15px 20px; text-align: center; vertical-align: middle;">
                                        <?= $item->quantity ?> шт.
                                    </td>
                                    <td style="padding: 15px 20px; text-align: center; vertical-align: middle;">
                                        <?= number_format($item->price, 0, '', ' ') ?> ₽
                                    </td>
                                    <td style="padding: 15px 20px; text-align: right; vertical-align: middle; font-weight: 700;">
                                        <?= number_format($item->total_price, 0, '', ' ') ?> ₽
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- История -->
            <?php if (!empty($order->orderStatusHistories)): ?>
            <div class="card border-0 shadow-sm mb-4" style="border-radius: 20px;">
                <div class="card-header border-0 bg-white py-3">
                    <h5 class="mb-0 fw-bold">История заказа</h5>
                </div>
                <div class="card-body p-4">
                    <div class="timeline">
                        <?php foreach ($order->orderStatusHistories as $history): ?>
                        <div class="d-flex mb-3" style="position: relative;">
                            <div style="min-width: 12px; height: 12px; background: <?= $statusColor ?>; border-radius: 50%; margin-top: 6px; margin-right: 15px;"></div>
                            <div>
                                <p class="mb-1 fw-bold"><?= $history->status->name ?? 'Статус изменён' ?></p>
                                <?php if ($history->comment): ?>
                                <p class="text-muted mb-1"><?= Html::encode($history->comment) ?></p>
                                <?php endif; ?>
                                <small class="text-muted"><?= date('d.m.Y H:i', $history->created_at) ?></small>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Правая колонка -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-4" style="border-radius: 20px; position: sticky; top: 100px;">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">Детали заказа</h5>
                    
                    <div class="mb-3">
                        <small class="text-muted d-block">Номер заказа</small>
                        <span class="fw-bold">#<?= Html::encode($order->order_number) ?></span>
                    </div>
                    
                    <div class="mb-3">
                        <small class="text-muted d-block">Статус</small>
                        <span class="badge" style="background: <?= $statusColor ?>; padding: 8px 16px; border-radius: 20px; color: white; font-size: 0.85rem;">
                            <?= $order->status->name ?? 'Неизвестно' ?>
                        </span>
                    </div>
                    
                    <div class="mb-3">
                        <small class="text-muted d-block">Дата создания</small>
                        <span class="fw-bold"><?= date('d.m.Y H:i', $order->created_at) ?></span>
                    </div>
                    
                    <div class="mb-3">
                        <small class="text-muted d-block">Дата доставки</small>
                        <span class="fw-bold"><?= date('d.m.Y', strtotime($order->delivery_date)) ?></span>
                    </div>
                    
                    <div class="mb-3">
                        <small class="text-muted d-block">Время доставки</small>
                        <span class="fw-bold"><?= Html::encode($order->delivery_time) ?></span>
                    </div>
                    
                    <div class="mb-3">
                        <small class="text-muted d-block">Адрес доставки</small>
                        <span class="fw-bold"><?= nl2br(Html::encode($order->delivery_address)) ?></span>
                    </div>
                    
                    <div class="mb-3">
                        <small class="text-muted d-block">Контактный телефон</small>
                        <span class="fw-bold"><?= Html::encode($order->contact_phone) ?></span>
                    </div>
                    
                    <?php if ($order->comment): ?>
                    <div class="mb-3">
                        <small class="text-muted d-block">Комментарий</small>
                        <span><?= Html::encode($order->comment) ?></span>
                    </div>
                    <?php endif; ?>
                    
                    <hr>
                    
                    <div class="mb-2 d-flex justify-content-between">
                        <span>Товары (<?= count($order->orderItems) ?>)</span>
                        <span><?= number_format(array_sum(array_map(function($i) { return $i->total_price; }, $order->orderItems)), 0, '', ' ') ?> ₽</span>
                    </div>
                    
                    <?php if ($order->discount_amount > 0): ?>
                    <div class="mb-2 d-flex justify-content-between text-success">
                        <span>Скидка<?= $order->promo_code ? ' (' . Html::encode($order->promo_code) . ')' : '' ?></span>
                        <span>−<?= number_format($order->discount_amount, 0, '', ' ') ?> ₽</span>
                    </div>
                    <?php endif; ?>
                    
                    <div class="mb-2 d-flex justify-content-between">
                        <small class="text-muted">Способ оплаты</small>
                        <small>Наличными при получении</small>
                    </div>
                    
                    <hr>
                    
                    <div class="d-flex justify-content-between">
                        <span class="fw-bold fs-5">Итого</span>
                        <span class="fw-bold fs-5" style="color: #FF6B9D;">
                            <?= number_format($order->total_amount, 0, '', ' ') ?> ₽
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.status-timeline {
    padding: 10px 0;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

.status-timeline::-webkit-scrollbar {
    height: 3px;
}

.status-timeline::-webkit-scrollbar-track {
    background: transparent;
}

.status-timeline::-webkit-scrollbar-thumb {
    background: #ddd;
    border-radius: 3px;
}

.timeline {
    position: relative;
}

.star-item {
    transition: all 0.15s;
}

.star-item:hover {
    transform: scale(1.2);
}

@media (max-width: 768px) {
    .status-timeline small {
        font-size: 0.6rem !important;
        white-space: normal;
        line-height: 1.2;
    }
    
    .table th, .table td {
        padding: 10px !important;
        font-size: 0.85rem;
    }
}
</style>

<script>
var currentRating = 5;

function highlightStars(rating) {
    var stars = document.querySelectorAll('#ratingStars .star-item');
    stars.forEach(function(star, index) {
        if (index < rating) {
            star.className = 'fa-solid fa-star star-item';
            star.style.color = '#f39c12';
        } else {
            star.className = 'fa-regular fa-star star-item';
            star.style.color = '#ddd';
        }
    });
}

function resetStars() {
    highlightStars(currentRating);
}

function setRating(rating) {
    currentRating = rating;
    document.getElementById('reviewRating').value = rating;
    highlightStars(rating);
}

function submitReview(event, orderId) {
    event.preventDefault();
    
    var rating = document.getElementById('reviewRating').value;
    var text = event.target.querySelector('textarea').value;
    var btn = event.target.querySelector('button');
    var originalText = btn.innerHTML;
    
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Отправка...';
    btn.disabled = true;
    
    fetch('<?= Url::to(['site/add-review']) ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-CSRF-Token': '<?= Yii::$app->request->csrfToken ?>'
        },
        body: 'order_id=' + orderId + '&rating=' + rating + '&text=' + encodeURIComponent(text)
    })
    .then(function(response) { return response.json(); })
    .then(function(data) {
        if (data.success) {
            // Красивое уведомление вместо alert
            if (typeof showToast === 'function') {
                showToast(data.message, 'success', 'Спасибо!', 2000);
            } else {
                alert(data.message);
            }
            // Перезагрузка через небольшую задержку
            setTimeout(function() { location.reload(); }, 1500);
        } else {
            if (typeof showToast === 'function') {
                showToast(data.message, 'error', 'Ошибка', 3000);
            } else {
                alert(data.message);
            }
            btn.innerHTML = originalText;
            btn.disabled = false;
        }
    })
    .catch(function() {
        if (typeof showToast === 'function') {
            showToast('Ошибка соединения с сервером', 'error', 'Ошибка', 3000);
        } else {
            alert('Ошибка соединения');
        }
        btn.innerHTML = originalText;
        btn.disabled = false;
    });
}

// Инициализация
highlightStars(5);
</script>