<?php

use app\models\Category;
use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\CategorySearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Категории';
$this->params['breadcrumbs'][] = $this->title;

$totalCount = Category::find()->count();
$activeCount = Category::find()->where(['is_active' => 1])->count();
$parentCount = Category::find()->where(['parent_id' => null])->count();
$childCount = Category::find()->where(['is not', 'parent_id', null])->count();
$categories = Category::find()->where(['parent_id' => null])->with('categories')->all();
?>

<div class="categories-admin-page">
    
    <div class="page-header">
        <div>
            <h1>Категории</h1>
            <p>Управление категориями каталога</p>
        </div>
        <a href="<?= Url::to(['category/create']) ?>" class="btn-add">
            <span>+</span> Добавить категорию
        </a>
    </div>

    <!-- Статистика -->
    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-icon" style="background: #eef2ff; color: #6C5CE7;"><i class="fa-regular fa-folder"></i></div>
            <div class="stat-info">
                <span class="stat-value"><?= $totalCount ?></span>
                <span class="stat-label">Всего категорий</span>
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
            <div class="stat-icon" style="background: #fff8e8; color: #f39c12;"><i class="fa-regular fa-folder-open"></i></div>
            <div class="stat-info">
                <span class="stat-value"><?= $parentCount ?></span>
                <span class="stat-label">Родительских</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background: #fde8f0; color: #e84393;"><i class="fa-regular fa-file-lines"></i></div>
            <div class="stat-info">
                <span class="stat-value"><?= $childCount ?></span>
                <span class="stat-label">Подкатегорий</span>
            </div>
        </div>
    </div>

    <!-- Список категорий -->
    <div class="categories-list">
        <?php if (empty($categories)): ?>
        <div class="empty-state">
            <div class="empty-icon"><i class="fa-regular fa-folder-open"></i></div>
            <h3>Категорий нет</h3>
            <p>Создайте первую категорию для каталога</p>
            <a href="<?= Url::to(['category/create']) ?>" class="btn-add">+ Добавить категорию</a>
        </div>
        <?php else: ?>
            <?php foreach ($categories as $category): ?>
            <div class="category-group">
                <div class="category-item parent-item">
                    <div class="cat-main">
                        <div class="cat-icon" style="background: <?= $category->is_active ? '#eef2ff' : '#f5f5f5' ?>;">
                            <?= $category->image ? '<img src="' . $category->image . '" alt="">' : '<i class="fa-regular fa-folder"></i>' ?>
                        </div>
                        <div class="cat-info">
                            <span class="cat-name"><?= Html::encode($category->name) ?></span>
                            <span class="cat-slug">/<?= Html::encode($category->slug) ?></span>
                            <?php if (!$category->is_active): ?>
                            <span class="cat-badge inactive">Скрыта</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="cat-actions">
                        <a href="<?= Url::to(['category/update', 'id' => $category->id]) ?>" class="cat-btn" title="Редактировать"><i class="fa-solid fa-pen-to-square"></i></a>
                        <a href="<?= Url::to(['category/delete', 'id' => $category->id]) ?>" 
                           class="cat-btn danger" data-confirm="Удалить категорию «<?= Html::encode($category->name) ?>»?" 
                           data-method="post" title="Удалить"><i class="fa-solid fa-trash"></i></a>
                    </div>
                </div>
                
                <!-- Подкатегории -->
                <?php $children = $category->categories; ?>
                <?php if (!empty($children)): ?>
                <div class="subcategories">
                    <?php foreach ($children as $child): ?>
                    <div class="category-item child-item">
                        <div class="cat-main">
                            <div class="cat-icon small" style="background: <?= $child->is_active ? '#f8f8ff' : '#f5f5f5' ?>;">
                                <?= $child->image ? '<img src="' . $child->image . '" alt="">' : '<i class="fa-regular fa-file-lines"></i>' ?>
                            </div>
                            <div class="cat-info">
                                <span class="cat-name"><?= Html::encode($child->name) ?></span>
                                <span class="cat-slug">/<?= Html::encode($child->slug) ?></span>
                                <?php if (!$child->is_active): ?>
                                <span class="cat-badge inactive">Скрыта</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="cat-actions">
                            <a href="<?= Url::to(['category/update', 'id' => $child->id]) ?>" class="cat-btn" title="Редактировать"><i class="fa-solid fa-pen-to-square"></i></a>
                            <a href="<?= Url::to(['category/delete', 'id' => $child->id]) ?>" 
                               class="cat-btn danger" data-confirm="Удалить подкатегорию?" 
                               data-method="post" title="Удалить"><i class="fa-solid fa-trash"></i></a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

</div>

<style>
.categories-admin-page {
    max-width: 1000px;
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

.stat-icon img { width: 24px; height: 24px; object-fit: cover; border-radius: 6px; }

.stat-value { font-size: 1.3rem; font-weight: 700; }
.stat-label { font-size: 0.78rem; color: #888; }

/* Список */
.categories-list {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.category-group {
    background: white;
    border-radius: 20px;
    border: 1px solid #f0f0f0;
    overflow: hidden;
}

.category-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 16px 20px;
    transition: background 0.2s;
}

.category-item:hover {
    background: #fafafa;
}

.parent-item {
    border-bottom: 1px solid #f5f5f5;
}

.cat-main {
    display: flex;
    align-items: center;
    gap: 14px;
}

.cat-icon {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    flex-shrink: 0;
}

.cat-icon.small { width: 36px; height: 36px; border-radius: 10px; font-size: 1rem; }
.cat-icon img { width: 28px; height: 28px; object-fit: cover; border-radius: 8px; }
.cat-icon.small img { width: 22px; height: 22px; }

.cat-info {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}

.cat-name {
    font-weight: 600;
    font-size: 0.95rem;
}

.cat-slug {
    font-size: 0.8rem;
    color: #bbb;
    font-family: monospace;
}

.cat-badge {
    font-size: 0.7rem;
    padding: 3px 10px;
    border-radius: 20px;
    background: #f5f5f5;
    color: #999;
}

.cat-actions {
    display: flex;
    gap: 4px;
}

.cat-btn {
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

.cat-btn:hover { background: #e8e8ff; color: #6C5CE7; }
.cat-btn.danger:hover { background: #fde8e8; color: #e74c3c; }

/* Подкатегории */
.subcategories {
    padding-left: 30px;
}

.child-item {
    padding: 12px 20px;
    border-bottom: 1px solid #fafafa;
}

.child-item:last-child {
    border-bottom: none;
}

/* Пустое состояние */
.empty-state {
    text-align: center;
    padding: 60px 20px;
    background: white;
    border-radius: 20px;
    border: 1px solid #f0f0f0;
}

.empty-icon { font-size: 3rem; margin-bottom: 15px; opacity: 0.5; }
.empty-state h3 { font-weight: 700; margin-bottom: 5px; }
.empty-state p { color: #999; margin-bottom: 20px; }

@media (max-width: 768px) {
    .stats-row { grid-template-columns: repeat(2, 1fr); }
}
</style>
