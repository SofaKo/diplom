<?php

/** @var yii\web\View $this */
/** @var app\models\Product $model */

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Товары', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$images = $model->images;
$mainImage = $model->getMainImage();
$categories = $model->categories;
?>

<div class="product-view-page">
    
    <!-- Шапка -->
    <div class="view-header">
        <div class="header-left">
            <a href="<?= Url::to(['product/index']) ?>" class="back-btn">← Назад</a>
            <div>
                <h1><?= Html::encode($model->name) ?></h1>
                <div class="header-badges">
                    <?php if ($model->is_active): ?>
                    <span class="badge-active">Активен</span>
                    <?php else: ?>
                    <span class="badge-hidden">Скрыт</span>
                    <?php endif; ?>
                    
                    <?php if ($model->in_stock): ?>
                    <span class="badge-stock">В наличии</span>
                    <?php else: ?>
                    <span class="badge-nostock">Нет в наличии</span>
                    <?php endif; ?>
                    
                    <?php if ($model->is_bouquet): ?>
                    <span class="badge-bouquet">Букет</span>
                    <?php else: ?>
                    <span class="badge-flower">Цветок</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="header-actions">
            <a href="<?= Url::to(['product/update', 'id' => $model->id]) ?>" class="btn-edit"><i class="fa-solid fa-pen-to-square me-2"></i>Редактировать</a>
            <a href="<?= Url::to(['product/delete', 'id' => $model->id]) ?>" 
               class="btn-delete" data-confirm="Удалить товар «<?= Html::encode($model->name) ?>»?" data-method="post"><i class="fa-solid fa-trash me-2"></i>Удалить</a>
        </div>
    </div>

    <div class="view-grid">
        <!-- Левая колонка -->
        <div class="view-main">
            
            <!-- Изображения -->
            <div class="view-card">
                <div class="card-header"><h3>Изображения</h3></div>
                <div class="card-body">
                    <?php if (!empty($images)): ?>
                    <div class="images-gallery">
                        <?php foreach ($images as $image): ?>
                        <div class="gallery-item <?= $image->is_main ? 'main' : '' ?>">
                            <img src="<?= '/' . $image->image_path ?>" alt="">
                            <?php if ($image->is_main): ?>
                            <span class="main-label">Главное</span>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php else: ?>
                    <div class="no-image">
                        <img src="<?= $mainImage ?>" alt="" style="max-width: 300px; border-radius: 15px;">
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Описание -->
            <?php if ($model->description): ?>
            <div class="view-card">
                <div class="card-header"><h3>Описание</h3></div>
                <div class="card-body">
                    <div class="description-text"><?= nl2br(Html::encode($model->description)) ?></div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Краткое описание -->
            <?php if ($model->short_description): ?>
            <div class="view-card">
                <div class="card-header"><h3>Краткое описание</h3></div>
                <div class="card-body">
                    <p class="short-desc"><?= Html::encode($model->short_description) ?></p>
                </div>
            </div>
            <?php endif; ?>

            <!-- Категории -->
            <?php if (!empty($categories)): ?>
            <div class="view-card">
                <div class="card-header"><h3>Категории</h3></div>
                <div class="card-body">
                    <div class="categories-tags">
                        <?php foreach ($categories as $category): ?>
                        <span class="cat-tag"><?= Html::encode($category->name) ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>

        </div>

        <!-- Правая колонка -->
        <div class="view-sidebar">
            
            <!-- Цена -->
            <div class="view-card sticky">
                <div class="card-body">
                    <div class="price-block">
                        <?php if ($model->discount_price && $model->discount_price < $model->price): ?>
                        <div class="price-old"><?= number_format($model->price, 0, '', ' ') ?> ₽</div>
                        <div class="price-current"><?= number_format($model->discount_price, 0, '', ' ') ?> ₽</div>
                        <div class="price-discount">
                            Скидка <?= round((1 - $model->discount_price / $model->price) * 100) ?>%
                        </div>
                        <?php else: ?>
                        <div class="price-current"><?= number_format($model->price, 0, '', ' ') ?> ₽</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Информация -->
            <div class="view-card">
                <div class="card-header"><h3>Информация</h3></div>
                <div class="card-body">
                    <div class="info-rows">
                        <div class="info-row">
                            <span class="info-label">ID</span>
                            <span class="info-value"><?= $model->id ?></span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Slug</span>
                            <span class="info-value mono"><?= Html::encode($model->slug) ?></span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Создан</span>
                            <span class="info-value"><?= date('d.m.Y H:i', $model->created_at) ?></span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Обновлён</span>
                            <span class="info-value"><?= date('d.m.Y H:i', $model->updated_at) ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SEO -->
            <?php if ($model->meta_title || $model->meta_description): ?>
            <div class="view-card">
                <div class="card-header"><h3>SEO</h3></div>
                <div class="card-body">
                    <?php if ($model->meta_title): ?>
                    <div class="seo-row">
                        <span class="seo-label">Title</span>
                        <span class="seo-value"><?= Html::encode($model->meta_title) ?></span>
                    </div>
                    <?php endif; ?>
                    <?php if ($model->meta_description): ?>
                    <div class="seo-row">
                        <span class="seo-label">Description</span>
                        <span class="seo-value"><?= Html::encode($model->meta_description) ?></span>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Ссылка на сайте -->
            <div class="view-card">
                <div class="card-body">
                    <a href="<?= Url::to(['/site/catalog', 'slug' => $model->slug]) ?>" 
                       target="_blank" class="btn-preview">
                        <i class="fa-solid fa-eye me-2"></i>Посмотреть на сайте
                    </a>
                </div>
            </div>

        </div>
    </div>

</div>

<style>
.product-view-page {
    max-width: 1200px;
}

/* Шапка */
.view-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 25px;
    flex-wrap: wrap;
    gap: 15px;
}

.header-left {
    display: flex;
    align-items: flex-start;
    gap: 15px;
}

.back-btn {
    color: #6C5CE7;
    text-decoration: none;
    font-weight: 600;
    padding: 10px 18px;
    border-radius: 12px;
    background: #f5f5ff;
    white-space: nowrap;
    transition: all 0.2s;
}

.back-btn:hover { background: #e8e8ff; }

.view-header h1 {
    font-size: 1.6rem;
    font-weight: 700;
    margin: 0 0 8px;
}

.header-badges {
    display: flex;
    gap: 6px;
    flex-wrap: wrap;
}

.header-badges span {
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 0.78rem;
    font-weight: 600;
}

.badge-active { background: #e6f9ee; color: #2ecc71; }
.badge-hidden { background: #f5f5f5; color: #999; }
.badge-stock { background: #e8f4fd; color: #3498db; }
.badge-nostock { background: #fde8e8; color: #e74c3c; }
.badge-bouquet { background: #fde8f0; color: #e84393; }
.badge-flower { background: #e6f9ee; color: #00b894; }

.header-actions {
    display: flex;
    gap: 8px;
}

.btn-edit, .btn-delete {
    padding: 10px 20px;
    border-radius: 12px;
    font-weight: 600;
    text-decoration: none;
    font-size: 0.9rem;
    transition: all 0.2s;
}

.btn-edit {
    background: #6C5CE7;
    color: white;
}

.btn-edit:hover { background: #5a4bd1; color: white; }

.btn-delete {
    background: white;
    color: #e74c3c;
    border: 1px solid #fde8e8;
}

.btn-delete:hover { background: #fde8e8; }

/* Сетка */
.view-grid {
    display: grid;
    grid-template-columns: 1fr 350px;
    gap: 20px;
    align-items: start;
}

.view-card {
    background: white;
    border-radius: 20px;
    border: 1px solid #f0f0f0;
    overflow: hidden;
    margin-bottom: 16px;
}

.card-header {
    padding: 16px 20px;
    border-bottom: 1px solid #f5f5f5;
}

.card-header h3 {
    font-size: 0.95rem;
    font-weight: 700;
    margin: 0;
}

.card-body {
    padding: 20px;
}

/* Галерея */
.images-gallery {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
    gap: 12px;
}

.gallery-item {
    position: relative;
    border-radius: 15px;
    overflow: hidden;
    aspect-ratio: 1;
    background: #fafafa;
    border: 2px solid transparent;
    transition: all 0.2s;
}

.gallery-item.main {
    border-color: #6C5CE7;
}

.gallery-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.main-label {
    position: absolute;
    top: 8px;
    left: 8px;
    background: #6C5CE7;
    color: white;
    padding: 3px 10px;
    border-radius: 10px;
    font-size: 0.7rem;
    font-weight: 600;
}

.no-image {
    text-align: center;
    padding: 20px;
}

/* Описание */
.description-text {
    line-height: 1.7;
    color: #555;
}

.short-desc {
    color: #777;
    margin: 0;
}

/* Категории */
.categories-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
}

.cat-tag {
    background: #f5f5f5;
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 0.85rem;
    color: #555;
}

/* Цена */
.price-block {
    text-align: center;
}

.price-old {
    font-size: 1rem;
    color: #bbb;
    text-decoration: line-through;
}

.price-current {
    font-size: 2rem;
    font-weight: 800;
    color: #1a1a2e;
}

.price-discount {
    color: #e74c3c;
    font-weight: 600;
    font-size: 0.9rem;
    margin-top: 4px;
}

/* Инфо */
.info-rows {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.info-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.info-label {
    font-size: 0.85rem;
    color: #888;
}

.info-value {
    font-weight: 600;
    font-size: 0.9rem;
}

.mono {
    font-family: monospace;
    font-size: 0.8rem;
    color: #6C5CE7;
}

/* SEO */
.seo-row {
    margin-bottom: 12px;
}

.seo-label {
    display: block;
    font-size: 0.75rem;
    color: #999;
    text-transform: uppercase;
    margin-bottom: 3px;
}

.seo-value {
    font-size: 0.9rem;
    color: #555;
}

/* Кнопка просмотра */
.btn-preview {
    display: block;
    text-align: center;
    padding: 14px;
    background: #f5f5f5;
    border-radius: 14px;
    text-decoration: none;
    font-weight: 600;
    color: #333;
    transition: all 0.2s;
}

.btn-preview:hover {
    background: #eef2ff;
    color: #6C5CE7;
}

.sticky {
    position: sticky;
    top: 90px;
}

@media (max-width: 768px) {
    .view-grid {
        grid-template-columns: 1fr;
    }
    .sticky {
        position: static;
    }
    .view-header {
        flex-direction: column;
    }
}
</style>
