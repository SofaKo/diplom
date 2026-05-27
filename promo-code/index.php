<?php

use app\models\PromoCode;
use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\PromoCodeSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Промокоды';
$this->params['breadcrumbs'][] = $this->title;

$totalCount = PromoCode::find()->count();
$activeCount = PromoCode::find()->where(['is_active' => 1])->andWhere(['>=', 'expires_at', time()])->count();
$expiredCount = PromoCode::find()->where(['<', 'expires_at', time()])->count();
$usedTotal = PromoCode::find()->sum('used_count') ?: 0;
?>

<div class="promo-admin-page">
    
    <div class="page-header">
        <div>
            <h1>Промокоды</h1>
            <p>Управление скидочными промокодами</p>
        </div>
        <a href="<?= Url::to(['promo-code/create']) ?>" class="btn-add">
            <span>+</span> Создать промокод
        </a>
    </div>

    <!-- Статистика -->
    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-icon" style="background: #eef2ff; color: #6C5CE7;"><i class="fa-solid fa-ticket"></i></div>
            <div class="stat-info">
                <span class="stat-value"><?= $totalCount ?></span>
                <span class="stat-label">Всего промокодов</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background: #e6f9ee; color: #2ecc71;"><i class="fa-solid fa-circle-check"></i></div>
            <div class="stat-info">
                <span class="stat-value"><?= $activeCount ?></span>
                <span class="stat-label">Активных</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background: #fde8e8; color: #e74c3c;"><i class="fa-regular fa-clock"></i></div>
            <div class="stat-info">
                <span class="stat-value"><?= $expiredCount ?></span>
                <span class="stat-label">Истекших</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background: #fff8e8; color: #f39c12;"><i class="fa-solid fa-chart-column"></i></div>
            <div class="stat-info">
                <span class="stat-value"><?= $usedTotal ?></span>
                <span class="stat-label">Использований</span>
            </div>
        </div>
    </div>

    <!-- Список промокодов -->
    <div class="promo-list">
        <?php if ($dataProvider->getCount() == 0): ?>
        <div class="empty-state">
            <div class="empty-icon"><i class="fa-solid fa-ticket"></i></div>
            <h3>Промокодов нет</h3>
            <p>Создайте первый промокод для привлечения клиентов</p>
            <a href="<?= Url::to(['promo-code/create']) ?>" class="btn-add">+ Создать промокод</a>
        </div>
        <?php else: ?>
            <?php foreach ($dataProvider->models as $promo): ?>
            <?php 
                $isActive = $promo->is_active && $promo->expires_at >= time() && $promo->starts_at <= time();
                $isExpired = $promo->expires_at < time();
                $maxedOut = $promo->max_uses && $promo->used_count >= $promo->max_uses;
            ?>
            <div class="promo-card <?= !$isActive ? 'inactive' : '' ?> <?= $maxedOut ? 'maxed' : '' ?>">
                <div class="promo-left">
                    <div class="promo-code-block">
                        <span class="promo-code"><?= Html::encode($promo->code) ?></span>
                        <button class="copy-btn" onclick="copyCode('<?= Html::encode($promo->code) ?>', this)" title="Копировать">
                            <i class="fa-regular fa-copy"></i>
                        </button>
                    </div>
                    <div class="promo-type">
                        <?php if ($promo->type === 'percent'): ?>
                        <span class="type-badge percent">−<?= $promo->value ?>%</span>
                        <?php else: ?>
                        <span class="type-badge fixed">−<?= number_format($promo->value, 0, '', ' ') ?> ₽</span>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="promo-center">
                    <div class="promo-details">
                        <?php if ($promo->min_order_amount > 0): ?>
                        <span>Мин. заказ: <?= number_format($promo->min_order_amount, 0, '', ' ') ?> ₽</span>
                        <?php endif; ?>
                        <?php if ($promo->max_discount): ?>
                        <span>Макс. скидка: <?= number_format($promo->max_discount, 0, '', ' ') ?> ₽</span>
                        <?php endif; ?>
                    </div>
                    <div class="promo-usage">
                        <div class="usage-bar">
                            <?php 
                            $percent = $promo->max_uses ? min(100, ($promo->used_count / $promo->max_uses) * 100) : 0;
                            ?>
                            <div class="usage-fill" style="width: <?= $percent ?>%; background: <?= $maxedOut ? '#e74c3c' : '#6C5CE7' ?>;"></div>
                        </div>
                        <span class="usage-text"><?= $promo->used_count ?>/<?= $promo->max_uses ?: '∞' ?> использовано</span>
                    </div>
                </div>
                
                <div class="promo-right">
                    <div class="promo-dates">
                    <span>С <?= date('d.m.Y', (int)$promo->starts_at) ?></span>
                    <span>По <?= date('d.m.Y', (int)$promo->expires_at) ?></span>
                    </div>
                    <div class="promo-status">
                        <?php if ($maxedOut): ?>
                        <span class="status-badge red">Лимит исчерпан</span>
                        <?php elseif ($isExpired): ?>
                        <span class="status-badge gray">Истёк</span>
                        <?php elseif ($isActive): ?>
                        <span class="status-badge green">Активен</span>
                        <?php else: ?>
                        <span class="status-badge gray">Неактивен</span>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="promo-actions">
                    <a href="<?= Url::to(['promo-code/update', 'id' => $promo->id]) ?>" class="action-btn" title="Редактировать"><i class="fa-solid fa-pen-to-square"></i></a>
                    <a href="<?= Url::to(['promo-code/delete', 'id' => $promo->id]) ?>" 
                       class="action-btn danger" data-confirm="Удалить промокод «<?= Html::encode($promo->code) ?>»?" 
                       data-method="post" title="Удалить"><i class="fa-solid fa-trash"></i></a>
                </div>
            </div>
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
        ]) ?>
    </div>
    <?php endif; ?>

</div>

<style>
.promo-admin-page { max-width: 1100px; }

.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
}

.page-header h1 { font-size: 1.8rem; font-weight: 700; margin: 0 0 3px; letter-spacing: -0.5px; }
.page-header p { color: #888; margin: 0; font-size: 0.9rem; }

.btn-add {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #6C5CE7;
    color: white;
    padding: 12px 24px;
    border-radius: 14px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s;
}

.btn-add:hover { background: #5a4bd1; transform: translateY(-2px); color: white; }

/* Статистика */
.stats-row {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 12px;
    margin-bottom: 25px;
}

.stat-card {
    background: white;
    border-radius: 16px;
    padding: 16px 18px;
    display: flex;
    align-items: center;
    gap: 14px;
    border: 1px solid #f0f0f0;
}

.stat-icon {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    flex-shrink: 0;
}

.stat-value { font-size: 1.3rem; font-weight: 700; }
.stat-label { font-size: 0.78rem; color: #888; }

/* Список */
.promo-list {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.promo-card {
    background: white;
    border-radius: 20px;
    border: 1px solid #f0f0f0;
    padding: 20px 24px;
    display: flex;
    align-items: center;
    gap: 20px;
    transition: all 0.3s;
}

.promo-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.06);
}

.promo-card.inactive { opacity: 0.6; }
.promo-card.maxed { border-left: 3px solid #e74c3c; }

.promo-left {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 200px;
}

.promo-code-block {
    display: flex;
    align-items: center;
    gap: 6px;
}

.promo-code {
    font-size: 1.2rem;
    font-weight: 800;
    font-family: monospace;
    color: #6C5CE7;
    letter-spacing: 1px;
}

.copy-btn {
    background: none;
    border: none;
    cursor: pointer;
    font-size: 1rem;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 4px;
    border-radius: 6px;
    transition: all 0.2s;
}

.copy-btn:hover { background: #f0f0f0; }

.type-badge {
    padding: 6px 14px;
    border-radius: 20px;
    font-weight: 700;
    font-size: 0.85rem;
}

.type-badge.percent { background: #eef2ff; color: #6C5CE7; }
.type-badge.fixed { background: #fff8e8; color: #f39c12; }

.promo-center {
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.promo-details {
    display: flex;
    gap: 15px;
    font-size: 0.8rem;
    color: #888;
}

.promo-usage {
    display: flex;
    align-items: center;
    gap: 10px;
}

.usage-bar {
    width: 120px;
    height: 6px;
    background: #f0f0f0;
    border-radius: 3px;
    overflow: hidden;
}

.usage-fill {
    height: 100%;
    border-radius: 3px;
    transition: width 0.3s;
}

.usage-text {
    font-size: 0.75rem;
    color: #999;
}

.promo-right {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 8px;
    min-width: 140px;
}

.promo-dates {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    font-size: 0.78rem;
    color: #888;
    gap: 2px;
}

.status-badge {
    padding: 5px 14px;
    border-radius: 20px;
    font-size: 0.78rem;
    font-weight: 600;
}

.status-badge.green { background: #e6f9ee; color: #2ecc71; }
.status-badge.red { background: #fde8e8; color: #e74c3c; }
.status-badge.gray { background: #f5f5f5; color: #999; }

.promo-actions {
    display: flex;
    gap: 4px;
}

.action-btn {
    width: 34px;
    height: 34px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    background: #f5f5f5;
    color: #666;
    font-size: 0.85rem;
    transition: all 0.2s;
}

.action-btn:hover { background: #e8e8ff; color: #6C5CE7; transform: scale(1.05); }
.action-btn.danger:hover { background: #fde8e8; color: #e74c3c; }

/* Пустое состояние */
.empty-state {
    text-align: center;
    padding: 60px;
    background: white;
    border-radius: 20px;
    border: 1px solid #f0f0f0;
}

.empty-icon { font-size: 3rem; margin-bottom: 15px; opacity: 0.5; }
.empty-state h3 { font-weight: 700; margin-bottom: 5px; }
.empty-state p { color: #999; margin-bottom: 20px; }

/* Пагинация */
.pagination-wrapper {
    margin-top: 25px;
    display: flex;
    justify-content: center;
}

.custom-pagination {
    display: flex;
    gap: 4px;
    list-style: none;
    padding: 0;
}

.custom-pagination .page-link {
    border-radius: 10px !important;
    border: none;
    padding: 8px 14px;
    color: #333;
    font-weight: 500;
    font-size: 0.85rem;
    text-decoration: none;
}

.custom-pagination .active .page-link { background: #6C5CE7; color: white; }

@media (max-width: 900px) {
    .promo-card { flex-wrap: wrap; gap: 12px; }
    .promo-right { flex-direction: row; width: 100%; justify-content: space-between; }
    .stats-row { grid-template-columns: repeat(2, 1fr); }
}
</style>

<script>
function copyCode(code, btn) {
    navigator.clipboard.writeText(code).then(() => {
        btn.innerHTML = '<i class="fa-solid fa-check"></i>';
        setTimeout(() => btn.innerHTML = '<i class="fa-regular fa-copy"></i>', 1500);
    });
}
</script>
