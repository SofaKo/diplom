<?php
/** @var yii\web\View $this */
/** @var int $totalOrders */
/** @var int $newOrders */
/** @var int $totalProducts */
/** @var int $activeProducts */
/** @var int $totalClients */
/** @var int $totalCategories */
/** @var float $totalRevenue */
/** @var array $recentOrders */
/** @var array $popularProducts */
/** @var array $statusCounts */
/** @var array $ordersByDay */

use yii\helpers\Url;
use yii\helpers\Html;

$this->title = 'Дашборд';

// Подготовка данных для графика
$chartLabels = [];
$chartData = [];
$chartMax = 1;
foreach ($ordersByDay as $day) {
    $chartLabels[] = $day['date'];
    $chartData[] = $day['count'];
    if ($day['count'] > $chartMax) $chartMax = $day['count'];
}
$chartLabelsJson = json_encode($chartLabels);
$chartDataJson = json_encode($chartData);
?>

<div class="admin-dashboard">
    
    <!-- Приветствие -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 style="font-weight: 700; margin: 0;">Дашборд</h2>
            <p class="text-muted mb-0">Обзор магазина на <?= date('d.m.Y') ?></p>
        </div>
    </div>

    <!-- Основные показатели -->
    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm stat-card" style="border-radius: 20px; background: linear-gradient(135deg, #6C5CE7, #a855f7); color: white;">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <small style="opacity: 0.8;">Всего заказов</small>
                            <h2 class="mb-0" style="font-weight: 800;"><?= $totalOrders ?></h2>
                            <?php if ($newOrders > 0): ?>
                            <span style="font-size: 0.85rem; opacity: 0.9;">+<?= $newOrders ?> новых</span>
                            <?php endif; ?>
                        </div>
                        <div style="font-size: 2.5rem; opacity: 0.3;"><i class="fa-solid fa-box"></i></div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm stat-card" style="border-radius: 20px; background: linear-gradient(135deg, #00b894, #55efc4); color: white;">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <small style="opacity: 0.8;">Товаров в каталоге</small>
                            <h2 class="mb-0" style="font-weight: 800;"><?= $totalProducts ?></h2>
                            <span style="font-size: 0.85rem; opacity: 0.9;"><?= $activeProducts ?> активных</span>
                        </div>
                        <div style="font-size: 2.5rem; opacity: 0.3;"><i class="fa-solid fa-seedling"></i></div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm stat-card" style="border-radius: 20px; background: linear-gradient(135deg, #e84393, #fd79a8); color: white;">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <small style="opacity: 0.8;">Клиентов</small>
                            <h2 class="mb-0" style="font-weight: 800;"><?= $totalClients ?></h2>
                            <span style="font-size: 0.85rem; opacity: 0.9;"><?= $totalCategories ?> категорий</span>
                        </div>
                        <div style="font-size: 2.5rem; opacity: 0.3;"><i class="fa-solid fa-users"></i></div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm stat-card" style="border-radius: 20px; background: linear-gradient(135deg, #fdcb6e, #ffeaa7); color: #333;">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <small style="opacity: 0.8;">Выручка</small>
                            <h2 class="mb-0" style="font-weight: 800;"><?= number_format($totalRevenue, 0, '', ' ') ?> ₽</h2>
                            <span style="font-size: 0.85rem; opacity: 0.9;">выполненные заказы</span>
                        </div>
                        <div style="font-size: 2.5rem; opacity: 0.3;"><i class="fa-solid fa-sack-dollar"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- График заказов за неделю -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 20px;">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="fw-bold mb-0"><i class="fa-solid fa-chart-bar me-2" style="color: #6C5CE7;"></i>Заказы за последние 7 дней</h5>
                </div>
                <div class="card-body pt-2">
                    <canvas id="ordersChart" height="260"></canvas>
                </div>
            </div>
        </div>

        <!-- Статусы заказов -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 20px;">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="fw-bold mb-0"><i class="fa-solid fa-list-check me-2" style="color: #6C5CE7;"></i>По статусам</h5>
                </div>
                <div class="card-body pt-2">
                    <?php if (empty($statusCounts)): ?>
                        <p class="text-muted text-center py-4">Нет данных</p>
                    <?php else: ?>
                        <?php 
                        $totalStatusCount = array_sum(array_column($statusCounts, 'count')) ?: 1;
                        foreach ($statusCounts as $status): 
                            $barPercent = ($status['count'] / $totalStatusCount) * 100;
                        ?>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <div class="d-flex align-items-center">
                                    <span style="width: 10px; height: 10px; background: <?= $status['color'] ?>; border-radius: 50%; margin-right: 8px;"></span>
                                    <span style="font-size: 0.85rem;"><?= $status['name'] ?></span>
                                </div>
                                <span class="fw-bold" style="font-size: 0.9rem;"><?= $status['count'] ?></span>
                            </div>
                            <div style="height: 6px; background: #f0f0f0; border-radius: 3px; overflow: hidden;">
                                <div style="width: <?= $barPercent ?>%; height: 100%; background: <?= $status['color'] ?>; border-radius: 3px; transition: width 1s ease;"></div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Таблицы -->
    <div class="row g-4 mt-2">
        <!-- Последние заказы -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm" style="border-radius: 20px;">
                <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center py-3">
                    <h5 class="fw-bold mb-0"><i class="fa-solid fa-clock me-2" style="color: #6C5CE7;"></i>Последние заказы</h5>
                    <a href="<?= Url::to(['order/index']) ?>" class="btn btn-sm btn-outline-secondary rounded-pill">Все заказы →</a>
                </div>
                <div class="card-body p-0">
                    <?php if (empty($recentOrders)): ?>
                        <p class="text-muted text-center py-4">Нет заказов</p>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead style="background: #fafafa;">
                                    <tr>
                                        <th style="padding: 12px 20px;">Заказ</th>
                                        <th style="padding: 12px 20px;">Клиент</th>
                                        <th style="padding: 12px 20px;">Сумма</th>
                                        <th style="padding: 12px 20px;">Статус</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recentOrders as $order): ?>
                                    <tr style="cursor: pointer;" onclick="window.location='<?= Url::to(['order/view', 'id' => $order->id]) ?>'">
                                        <td style="padding: 12px 20px;">
                                            <strong>#<?= Html::encode($order->order_number) ?></strong><br>
                                            <small class="text-muted"><?= date('d.m.Y H:i', $order->created_at) ?></small>
                                        </td>
                                        <td style="padding: 12px 20px; vertical-align: middle;">
                                            <?= Html::encode($order->client->full_name ?? '—') ?>
                                        </td>
                                        <td style="padding: 12px 20px; vertical-align: middle; font-weight: 600;">
                                            <?= number_format($order->total_amount, 0, '', ' ') ?> ₽
                                        </td>
                                        <td style="padding: 12px 20px; vertical-align: middle;">
                                            <span class="badge" style="background: <?= $order->status->color ?? '#000' ?>; padding: 6px 14px; border-radius: 20px; color: white;">
                                                <?= $order->status->name ?? '—' ?>
                                            </span>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Популярные товары -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm" style="border-radius: 20px;">
                <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center py-3">
                    <h5 class="fw-bold mb-0"><i class="fa-solid fa-fire me-2" style="color: #e84393;"></i>Товары</h5>
                    <a href="<?= Url::to(['product/index']) ?>" class="btn btn-sm btn-outline-secondary rounded-pill">Все товары →</a>
                </div>
                <div class="card-body p-0">
                    <?php if (empty($popularProducts)): ?>
                        <p class="text-muted text-center py-4">Нет товаров</p>
                    <?php else: ?>
                        <?php foreach ($popularProducts as $product): ?>
                        <div class="d-flex align-items-center p-3" style="border-bottom: 1px solid #f5f5f5; cursor: pointer;"
                             onclick="window.location='<?= Url::to(['product/view', 'id' => $product->id]) ?>'">
                            <img src="<?= $product->getMainImage() ?>" 
                                 alt="<?= Html::encode($product->name) ?>"
                                 style="width: 50px; height: 50px; object-fit: cover; border-radius: 12px; margin-right: 15px;">
                            <div class="flex-grow-1">
                                <strong><?= Html::encode($product->name) ?></strong>
                                <br>
                                <small class="text-muted">
                                    <?= $product->is_active ? '<i class="fa-solid fa-circle-check me-1 text-success"></i>Активен' : '<i class="fa-solid fa-eye-slash me-1"></i>Скрыт' ?>
                                </small>
                            </div>
                            <strong style="color: #e84393;"><?= number_format($product->getFinalPrice(), 0, '', ' ') ?> ₽</strong>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Быстрые действия -->
    <div class="row g-3 mt-2">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="border-radius: 20px;">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3"><i class="fa-solid fa-bolt me-2" style="color: #f39c12;"></i>Быстрые действия</h5>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="<?= Url::to(['product/create']) ?>" class="btn btn-primary-custom rounded-pill px-4">
                            <i class="fa-solid fa-plus me-1"></i>Добавить товар
                        </a>
                        <a href="<?= Url::to(['category/create']) ?>" class="btn btn-outline-secondary rounded-pill px-4">
                            <i class="fa-solid fa-folder-plus me-1"></i>Добавить категорию
                        </a>
                        <a href="<?= Url::to(['promo-code/create']) ?>" class="btn btn-outline-secondary rounded-pill px-4">
                            <i class="fa-solid fa-ticket me-1"></i>Создать промокод
                        </a>
                        <a href="<?= Url::to(['order/index', 'OrderSearch[status_id]' => 1]) ?>" class="btn btn-outline-danger rounded-pill px-4">
                            <i class="fa-solid fa-exclamation-circle me-1"></i>Новые заказы (<?= $newOrders ?>)
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<style>
.admin-dashboard .table th {
    font-weight: 600;
    font-size: 0.85rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: #888;
}

.admin-dashboard .table tr:hover {
    background: #f8f9ff;
}

.stat-card {
    transition: transform 0.3s;
}

.stat-card:hover {
    transform: translateY(-3px);
}

@media (max-width: 768px) {
    .admin-dashboard h2 {
        font-size: 1.5rem;
    }
}
</style>

<!-- Подключаем Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var ctx = document.getElementById('ordersChart').getContext('2d');
    
    // Градиент для столбцов
    var gradient = ctx.createLinearGradient(0, 0, 0, 260);
    gradient.addColorStop(0, 'rgba(108, 92, 231, 0.8)');
    gradient.addColorStop(1, 'rgba(168, 85, 247, 0.2)');
    
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?= $chartLabelsJson ?>,
            datasets: [{
                label: 'Заказов',
                data: <?= $chartDataJson ?>,
                backgroundColor: gradient,
                borderColor: '#6C5CE7',
                borderWidth: 2,
                borderSkipped: false,
                borderRadius: {
                    topLeft: 10,
                    topRight: 10
                },
                borderSkipped: false,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: '#1a1a2e',
                    titleColor: '#fff',
                    bodyColor: '#fff',
                    padding: 12,
                    cornerRadius: 8,
                    displayColors: false,
                    callbacks: {
                        title: function(items) {
                            return items[0].label;
                        },
                        label: function(item) {
                            return 'Заказов: ' + item.raw;
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0,0,0,0.05)',
                        drawBorder: false
                    },
                    ticks: {
                        stepSize: 1,
                        font: {
                            size: 11
                        },
                        color: '#999'
                    },
                    max: <?= $chartMax + 2 ?>
                },
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        font: {
                            size: 11,
                            weight: '600'
                        },
                        color: '#666'
                    }
                }
            }
        }
    });
});
</script>