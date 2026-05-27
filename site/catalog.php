<?php
/** @var yii\web\View $this */
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\LinkPager;

$this->title = $categoryModel ? Html::encode($categoryModel->name) : 'Каталог цветов';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="catalog-page">
    <h1 class="mb-4" style="font-weight: 700;"><?= Html::encode($this->title) ?></h1>
    
    <!-- Фильтры и поиск -->
    <div class="row mb-4">
        <div class="col-md-8">
            <div class="d-flex flex-wrap gap-2">
                <a href="<?= Url::to(['site/catalog']) ?>" 
                   class="btn <?= !$categoryModel && !$search ? 'btn-primary-custom' : 'btn-outline-secondary' ?> rounded-pill">
                    Все
                </a>
                <?php foreach ($categories as $cat): ?>
                <a href="<?= Url::to(['site/catalog', 'category' => $cat->slug]) ?>" 
                   class="btn <?= $categoryModel && $categoryModel->id == $cat->id ? 'btn-primary-custom' : 'btn-outline-secondary' ?> rounded-pill">
                    <?= Html::encode($cat->name) ?>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="col-md-4">
            <form action="<?= Url::to(['site/catalog']) ?>" method="get" class="d-flex">
                <input type="text" name="search" class="form-control rounded-pill me-2" 
                       placeholder="Поиск цветов..." value="<?= Html::encode($search) ?>">
                <button class="btn btn-primary-custom rounded-pill" type="submit" aria-label="Искать"><i class="fa-solid fa-magnifying-glass"></i></button>
            </form>
        </div>
    </div>
    
    <!-- Сортировка -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <p class="mb-0 text-muted">Найдено товаров: <?= count($products) ?></p>
        <div class="dropdown">
            <button class="btn btn-outline-secondary rounded-pill dropdown-toggle" type="button" data-bs-toggle="dropdown">
                Сортировка: <?php 
                    $sortLabels = [
                        'newest' => 'Новинки',
                        'price_asc' => 'Цена ↑',
                        'price_desc' => 'Цена ↓',
                        'name' => 'По названию'
                    ];
                    echo $sortLabels[$sort] ?? 'Новинки';
                ?>
            </button>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="<?= Url::current(['sort' => 'newest']) ?>">Новинки</a></li>
                <li><a class="dropdown-item" href="<?= Url::current(['sort' => 'price_asc']) ?>">Цена: по возрастанию</a></li>
                <li><a class="dropdown-item" href="<?= Url::current(['sort' => 'price_desc']) ?>">Цена: по убыванию</a></li>
                <li><a class="dropdown-item" href="<?= Url::current(['sort' => 'name']) ?>">По названию</a></li>
            </ul>
        </div>
    </div>
    
    <!-- Сетка товаров -->
    <?php if (!empty($products)): ?>
    <div class="row g-4">
        <?php foreach ($products as $product): ?>
        <div class="col-6 col-md-4 col-lg-3">
            <?= $this->render('_product_card', ['product' => $product]) ?>
        </div>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div class="text-center py-5">
        <h3 style="color: #999;"><i class="fa-regular fa-face-frown me-2"></i>Товары не найдены</h3>
        <p class="text-muted">Попробуйте изменить параметры поиска</p>
        <a href="<?= Url::to(['site/catalog']) ?>" class="btn btn-primary-custom">Смотреть все товары</a>
    </div>
    <?php endif; ?>
</div>
