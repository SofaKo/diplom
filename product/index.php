<?php

use app\models\Product;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;

/** @var yii\web\View $this */
/** @var app\models\ProductSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Товары';
$this->params['breadcrumbs'][] = $this->title;

// Статистика
$totalCount = Product::find()->count();
$activeCount = Product::find()->where(['is_active' => 1])->count();
$inStockCount = Product::find()->where(['in_stock' => 1])->count();
$bouquetCount = Product::find()->where(['is_bouquet' => 1])->count();
$withDiscount = Product::find()->where(['is not', 'discount_price', null])->andWhere(['>', 'discount_price', 0])->count();
?>

<div class="products-admin-page">
    
    <!-- Заголовок -->
    <div class="page-header">
        <div>
            <h1>Товары</h1>
            <p>Управление каталогом магазина</p>
        </div>
        <a href="<?= Url::to(['product/create']) ?>" class="btn-add">
            <span>+</span> Добавить товар
        </a>
    </div>

    <!-- Карточки статистики -->
    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-icon" style="background: #eef2ff; color: #6C5CE7;"><i class="fa-solid fa-box"></i></div>
            <div class="stat-info">
                <span class="stat-value"><?= $totalCount ?></span>
                <span class="stat-label">Всего товаров</span>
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
            <div class="stat-icon" style="background: #e8f4fd; color: #3498db;"><i class="fa-solid fa-warehouse"></i></div>
            <div class="stat-info">
                <span class="stat-value"><?= $inStockCount ?></span>
                <span class="stat-label">В наличии</span>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon" style="background: #fde8f0; color: #e84393;"><i class="fa-solid fa-spa"></i></div>
            <div class="stat-info">
                <span class="stat-value"><?= $bouquetCount ?></span>
                <span class="stat-label">Букетов</span>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon" style="background: #fff8e8; color: #f39c12;"><i class="fa-solid fa-tags"></i></div>
            <div class="stat-info">
                <span class="stat-value"><?= $withDiscount ?></span>
                <span class="stat-label">Со скидкой</span>
            </div>
        </div>
    </div>

    <!-- Таблица -->
    <div class="table-card">
        <?php if ($dataProvider->getCount() == 0): ?>
        <div class="empty-state">
            <div class="empty-icon"><i class="fa-solid fa-box-open"></i></div>
            <h3>Товаров нет</h3>
            <p>Добавьте первый товар в каталог</p>
            <a href="<?= Url::to(['product/create']) ?>" class="btn-add">+ Добавить товар</a>
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="product-table">
                <thead>
                    <tr>
                        <th style="width: 60px;">#</th>
                        <th>Товар</th>
                        <th style="width: 130px;">Цена</th>
                        <th style="width: 110px;">Тип</th>
                        <th style="width: 110px;">Статус</th>
                        <th style="width: 110px;">Наличие</th>
                        <th style="width: 130px;">Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($dataProvider->models as $index => $product): ?>
                    <tr>
                        <td class="num"><?= $index + 1 + ($dataProvider->pagination->page * $dataProvider->pagination->pageSize) ?></td>
                        <td>
                            <div class="product-cell">
                                <div class="product-img">
                                    <img src="<?= $product->getMainImage() ?>" alt="<?= Html::encode($product->name) ?>">
                                </div>
                                <div class="product-info">
                                    <a href="<?= Url::to(['product/view', 'id' => $product->id]) ?>" class="product-name">
                                        <?= Html::encode($product->name) ?>
                                    </a>
                                    <?php if ($product->short_description): ?>
                                    <span class="product-desc"><?= Html::encode(mb_substr($product->short_description, 0, 60)) ?>...</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="price-cell">
                                <?php if ($product->discount_price && $product->discount_price < $product->price): ?>
                                <span class="price-old"><?= number_format($product->price, 0, '', ' ') ?> ₽</span>
                                <span class="price-new"><?= number_format($product->discount_price, 0, '', ' ') ?> ₽</span>
                                <?php else: ?>
                                <span class="price-new"><?= number_format($product->price, 0, '', ' ') ?> ₽</span>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td>
                            <?php if ($product->is_bouquet): ?>
                            <span class="badge badge-pink"><i class="fa-solid fa-spa me-1"></i>Букет</span>
                            <?php else: ?>
                            <span class="badge badge-green"><i class="fa-solid fa-seedling me-1"></i>Цветок</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($product->is_active): ?>
                            <span class="badge badge-success"><i class="fa-solid fa-circle-check me-1"></i>Активен</span>
                            <?php else: ?>
                            <span class="badge badge-gray">— Скрыт</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($product->in_stock): ?>
                            <span class="badge badge-blue">● В наличии</span>
                            <?php else: ?>
                            <span class="badge badge-red">● Нет</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="action-btns">
                                <a href="<?= Url::to(['product/view', 'id' => $product->id]) ?>" class="action-btn" title="Просмотр"><i class="fa-solid fa-eye"></i></a>
                                <a href="<?= Url::to(['product/update', 'id' => $product->id]) ?>" class="action-btn" title="Редактировать"><i class="fa-solid fa-pen-to-square"></i></a>
                                <a href="<?= Url::to(['product/delete', 'id' => $product->id]) ?>" 
                                   class="action-btn danger" 
                                   title="Удалить"
                                   data-confirm="Удалить «<?= Html::encode($product->name) ?>»?"
                                   data-method="post"><i class="fa-solid fa-trash"></i></a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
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

</div>

<style>
.products-admin-page {
    max-width: 1300px;
}

/* Шапка */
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
    box-shadow: 0 4px 15px rgba(108,92,231,0.2);
}

.btn-add:hover {
    background: #5a4bd1;
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(108,92,231,0.3);
    color: white;
}

.btn-add span {
    font-size: 1.2rem;
    font-weight: 300;
}

/* Статистика */
.stats-row {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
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
    transition: all 0.3s;
}

.stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.06);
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
    line-height: 1.2;
}

.stat-label {
    font-size: 0.78rem;
    color: #888;
}

/* Таблица */
.table-card {
    background: white;
    border-radius: 20px;
    border: 1px solid #f0f0f0;
    overflow: hidden;
}

.product-table {
    width: 100%;
    border-collapse: collapse;
}

.product-table thead th {
    background: #fafafa;
    padding: 14px 16px;
    font-size: 0.78rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: #888;
    border-bottom: 1px solid #eee;
    text-align: left;
}

.product-table tbody td {
    padding: 14px 16px;
    border-bottom: 1px solid #f5f5f5;
    vertical-align: middle;
}

.product-table tbody tr {
    transition: background 0.2s;
}

.product-table tbody tr:hover {
    background: #fafaff;
}

.product-table .num {
    color: #bbb;
    font-size: 0.85rem;
    text-align: center;
}

/* Продукт в таблице */
.product-cell {
    display: flex;
    align-items: center;
    gap: 12px;
}

.product-img {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    overflow: hidden;
    flex-shrink: 0;
    background: #fafafa;
}

.product-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.product-info {
    display: flex;
    flex-direction: column;
    min-width: 0;
}

.product-name {
    font-weight: 600;
    font-size: 0.9rem;
    color: #333;
    text-decoration: none;
    transition: color 0.2s;
}

.product-name:hover {
    color: #6C5CE7;
}

.product-desc {
    font-size: 0.78rem;
    color: #aaa;
    margin-top: 2px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

/* Цена */
.price-cell {
    display: flex;
    flex-direction: column;
}

.price-old {
    font-size: 0.8rem;
    color: #bbb;
    text-decoration: line-through;
}

.price-new {
    font-weight: 700;
    color: #333;
}

/* Бейджи */
.badge {
    display: inline-block;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 0.78rem;
    font-weight: 500;
}

.badge-pink { background: #fde8f0; color: #e84393; }
.badge-green { background: #e6f9ee; color: #00b894; }
.badge-success { background: #e6f9ee; color: #2ecc71; }
.badge-gray { background: #f5f5f5; color: #999; }
.badge-blue { background: #e8f4fd; color: #3498db; }
.badge-red { background: #fde8e8; color: #e74c3c; }

/* Кнопки действий */
.action-btns {
    display: flex;
    gap: 5px;
}

.action-btn {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    background: #f5f5f5;
    transition: all 0.2s;
    font-size: 0.9rem;
}

.action-btn:hover {
    background: #e8e8ff;
    transform: scale(1.05);
}

.action-btn.danger:hover {
    background: #fde8e8;
}

/* Пустое состояние */
.empty-state {
    text-align: center;
    padding: 60px 20px;
}

.empty-icon {
    font-size: 3rem;
    margin-bottom: 15px;
    opacity: 0.6;
}

.empty-state h3 {
    font-weight: 700;
    margin-bottom: 5px;
}

.empty-state p {
    color: #999;
    margin-bottom: 20px;
}

/* Пагинация */
.pagination-wrapper {
    padding: 15px 20px;
    display: flex;
    justify-content: center;
    border-top: 1px solid #f5f5f5;
}

.custom-pagination {
    display: flex;
    gap: 4px;
    padding: 0;
    margin: 0;
    list-style: none;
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

@media (max-width: 991px) {
    .stats-row {
        grid-template-columns: repeat(3, 1fr);
    }
}

@media (max-width: 768px) {
    .stats-row {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .product-table thead th:nth-child(3),
    .product-table tbody td:nth-child(3),
    .product-table thead th:nth-child(5),
    .product-table tbody td:nth-child(5) {
        display: none;
    }
}
</style>
