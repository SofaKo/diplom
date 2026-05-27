<?php

use app\models\ProductImage;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;

/** @var yii\web\View $this */
/** @var app\models\ProductImageSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Изображения товаров';
$this->params['breadcrumbs'][] = $this->title;

$totalImages = ProductImage::find()->count();
$mainImages = ProductImage::find()->where(['is_main' => 1])->count();
?>

<div class="images-admin-page">
    
    <!-- Заголовок -->
    <div class="page-header">
        <div>
            <h1>Изображения товаров</h1>
            <p>Галерея всех загруженных изображений</p>
        </div>
    </div>

    <!-- Статистика -->
    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-icon" style="background: #eef2ff; color: #6C5CE7;"><i class="fa-regular fa-image"></i></div>
            <div class="stat-info">
                <span class="stat-value"><?= $totalImages ?></span>
                <span class="stat-label">Всего изображений</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background: #fff8e8; color: #f39c12;"><i class="fa-solid fa-star"></i></div>
            <div class="stat-info">
                <span class="stat-value"><?= $mainImages ?></span>
                <span class="stat-label">Главных фото</span>
            </div>
        </div>
    </div>

    <?php if ($dataProvider->getCount() == 0): ?>
    <div class="empty-state">
        <div class="empty-icon"><i class="fa-regular fa-image"></i></div>
        <h3>Нет изображений</h3>
        <p>Загрузите фото через страницу редактирования товара</p>
        <a href="<?= Url::to(['product/index']) ?>" class="btn-add">Перейти к товарам</a>
    </div>
    <?php else: ?>
    
    <!-- Сетка изображений -->
    <div class="images-grid">
        <?php foreach ($dataProvider->models as $image): ?>
        <?php $product = $image->product; ?>
        <div class="image-card">
            <div class="image-preview">
                <img src="<?= '/' . $image->thumb_path ?>" alt="<?= $product ? Html::encode($product->name) : 'Изображение' ?>">
                <?php if ($image->is_main): ?>
                <span class="main-badge"><i class="fa-solid fa-star me-1"></i>Главное</span>
                <?php endif; ?>
            </div>
            <div class="image-info">
                <div class="image-product">
                    <?php if ($product): ?>
                    <a href="<?= Url::to(['product/view', 'id' => $product->id]) ?>">
                        <?= Html::encode($product->name) ?>
                    </a>
                    <?php else: ?>
                    <span class="text-muted">Товар не найден</span>
                    <?php endif; ?>
                </div>
                <div class="image-meta">
                    <span>ID: <?= $image->id ?></span>
                    <span>Порядок: <?= $image->sort_order ?></span>
                    <span class="date"><?= date('d.m.Y', $image->created_at) ?></span>
                </div>
                <div class="image-actions">
                    <a href="<?= Url::to(['product-image/delete', 'id' => $image->id]) ?>" 
                       class="action-btn danger" data-confirm="Удалить изображение?" data-method="post" title="Удалить"><i class="fa-solid fa-trash"></i></a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Пагинация -->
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
.images-admin-page {
    max-width: 1300px;
}

.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
}

.page-header h1 {
    font-size: 1.8rem;
    font-weight: 700;
    margin: 0 0 3px;
    letter-spacing: -0.5px;
}

.page-header p {
    color: #888;
    margin: 0;
    font-size: 0.9rem;
}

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

.btn-add:hover {
    background: #5a4bd1;
    transform: translateY(-2px);
    color: white;
}

/* Статистика */
.stats-row {
    display: flex;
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
    flex: 1;
    max-width: 250px;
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

.stat-info {
    display: flex;
    flex-direction: column;
}

.stat-value {
    font-size: 1.3rem;
    font-weight: 700;
}

.stat-label {
    font-size: 0.78rem;
    color: #888;
}

/* Сетка */
.images-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 16px;
}

.image-card {
    background: white;
    border-radius: 20px;
    border: 1px solid #f0f0f0;
    overflow: hidden;
    transition: all 0.3s;
}

.image-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
}

.image-preview {
    position: relative;
    aspect-ratio: 1;
    background: #fafafa;
    overflow: hidden;
}

.image-preview img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s;
}

.image-card:hover .image-preview img {
    transform: scale(1.05);
}

.main-badge {
    position: absolute;
    top: 10px;
    left: 10px;
    background: #6C5CE7;
    color: white;
    font-size: 0.7rem;
    padding: 5px 12px;
    border-radius: 20px;
    font-weight: 600;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.image-info {
    padding: 14px 16px;
}

.image-product {
    margin-bottom: 8px;
}

.image-product a {
    font-weight: 600;
    font-size: 0.9rem;
    color: #333;
    text-decoration: none;
    transition: color 0.2s;
}

.image-product a:hover {
    color: #6C5CE7;
}

.image-meta {
    display: flex;
    gap: 10px;
    font-size: 0.75rem;
    color: #999;
    margin-bottom: 12px;
}

.image-meta .date {
    margin-left: auto;
}

.image-actions {
    display: flex;
    gap: 4px;
}

.action-btn {
    flex: 1;
    text-align: center;
    padding: 7px;
    border-radius: 10px;
    font-size: 0.85rem;
    text-decoration: none;
    background: #f5f5f5;
    color: #666;
    transition: all 0.2s;
}

.action-btn:hover {
    background: #e8e8ff;
    color: #6C5CE7;
    transform: scale(1.05);
}

.action-btn.star:hover {
    background: #fff8e8;
    color: #f39c12;
}

.action-btn.danger:hover {
    background: #fde8e8;
    color: #e74c3c;
}

/* Пустое состояние */
.empty-state {
    text-align: center;
    padding: 80px 20px;
    background: white;
    border-radius: 20px;
    border: 1px solid #f0f0f0;
}

.empty-icon {
    font-size: 4rem;
    margin-bottom: 15px;
    opacity: 0.5;
}

.empty-state h3 {
    font-weight: 700;
    margin-bottom: 8px;
}

.empty-state p {
    color: #999;
    margin-bottom: 20px;
}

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
    transition: all 0.2s;
}

.custom-pagination .active .page-link {
    background: #6C5CE7;
    color: white;
}

@media (max-width: 768px) {
    .images-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 480px) {
    .images-grid {
        grid-template-columns: 1fr;
    }
}
</style>
