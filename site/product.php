<?php
/** @var yii\web\View $this */
/** @var app\models\Product $product */
/** @var app\models\Product[] $relatedProducts */

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = $product->meta_title ?: $product->name;
$this->params['meta_description'] = $product->meta_description ?: mb_substr(strip_tags($product->description), 0, 160);
$this->params['breadcrumbs'][] = ['label' => 'Каталог', 'url' => ['catalog']];
$this->params['breadcrumbs'][] = $product->name;

$images = $product->images;
$mainImage = $product->getMainImage();
$finalPrice = $product->getFinalPrice();
$hasDiscount = $product->discount_price && $product->discount_price < $product->price;
?>

<div class="product-page">
    
    <div class="product-layout">
        
        <!-- Галерея изображений -->
       <!-- Галерея изображений -->
<div class="product-gallery">
    <div class="main-image-wrapper">
        <img src="<?= $mainImage ?>" alt="<?= Html::encode($product->name) ?>" 
             class="main-image" id="mainImage">
        <?php if ($hasDiscount): ?>
        <span class="discount-badge">-<?= round((1 - $product->discount_price / $product->price) * 100) ?>%</span>
        <?php endif; ?>
    </div>
    
    <?php if (count($images) > 1): ?>
    <div class="thumbnails">
        <?php foreach ($images as $index => $image): ?>
        <div class="thumb-item <?= $image->is_main ? 'active' : '' ?>" 
             onclick="switchImage(this, '/<?= $image->image_path ?>')">
            <img src="/<?= $image->thumb_path ?>" alt="">
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>

        <!-- Информация о товаре -->
        <div class="product-info">
            <div class="product-header">
                <h1 class="product-title"><?= Html::encode($product->name) ?></h1>
                <div class="product-status">
                    <?php if ($product->in_stock): ?>
                    <span class="in-stock">В наличии</span>
                    <?php else: ?>
                    <span class="out-stock">Нет в наличии</span>
                    <?php endif; ?>
                </div>
            </div>

            <?php if ($product->short_description): ?>
            <p class="product-short-desc"><?= Html::encode($product->short_description) ?></p>
            <?php endif; ?>

            <!-- Цена -->
            <div class="price-block">
                <?php if ($hasDiscount): ?>
                <span class="old-price"><?= number_format($product->price, 0, '', ' ') ?> ₽</span>
                <span class="current-price"><?= number_format($product->discount_price, 0, '', ' ') ?> ₽</span>
                <span class="savings">Экономия <?= number_format($product->price - $product->discount_price, 0, '', ' ') ?> ₽</span>
                <?php else: ?>
                <span class="current-price"><?= number_format($product->price, 0, '', ' ') ?> ₽</span>
                <?php endif; ?>
            </div>

            <!-- Кнопки -->
            <div class="actions-block">
                <?php if ($product->in_stock): ?>
                <button class="btn-add-to-cart" onclick="addToCart(<?= $product->id ?>)">
                    Добавить в корзину за <?= number_format($finalPrice, 0, '', ' ') ?> ₽
                </button>
                <?php else: ?>
                <button class="btn-add-to-cart disabled" disabled>Нет в наличии</button>
                <?php endif; ?>
                
                <button class="btn-favorite" onclick="toggleFavorite(<?= $product->id ?>, this)" 
                        id="favBtn">
                    <?php 
                    $clientId = Yii::$app->session->get('client_id');
                    $isFav = false;
                    if ($clientId) {
                        $isFav = \app\models\Favorite::find()
                            ->where(['client_id' => $clientId, 'product_id' => $product->id])
                            ->exists();
                    }
                    ?>
                    <?= $isFav ? '❤️ В избранном' : '🤍 В избранное' ?>
                </button>
            </div>

            <!-- Детали -->
            <div class="details-list">
                <div class="detail-row">
                    <span>Бесплатная доставка от 2000 ₽</span>
                </div>
                <div class="detail-row">
                    <span>Оплата наличными при получении</span>
                </div>
                <div class="detail-row">
                    <span>Фото букета перед отправкой</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Описание -->
    <?php if ($product->description): ?>
    <div class="product-description">
        <h2>Описание</h2>
        <div class="description-content">
            <?= nl2br(Html::encode($product->description)) ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Похожие товары -->
    <?php if (!empty($relatedProducts)): ?>
    <div class="related-products">
        <h2>Похожие товары</h2>
        <div class="related-grid">
            <?php foreach ($relatedProducts as $related): ?>
            <div class="related-card">
                <a href="<?= Url::to(['site/product', 'slug' => $related->slug]) ?>">
                    <div class="related-image-wrapper">
                        <img src="<?= $related->getMainImage() ?>" alt="<?= Html::encode($related->name) ?>">
                    </div>
                    <div class="related-info">
                        <h3><?= Html::encode($related->name) ?></h3>
                        <span class="related-price"><?= number_format($related->getFinalPrice(), 0, '', ' ') ?> ₽</span>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

</div>

<style>
.product-page {
    max-width: 1100px;
    margin: 0 auto;
}

.product-layout {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 50px;
    margin-bottom: 60px;
}

/* Галерея */
.product-gallery {
    position: sticky;
    top: 100px;
    align-self: start;
}

.main-image-wrapper {
    position: relative;
    border-radius: 20px;
    overflow: hidden;
    background: #fafafa;
    aspect-ratio: 1;
}

.main-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.discount-badge {
    position: absolute;
    top: 15px;
    left: 15px;
    background: #e74c3c;
    color: white;
    padding: 8px 18px;
    border-radius: 50px;
    font-weight: 700;
    font-size: 0.9rem;
}

.thumbnails {
    display: flex;
    gap: 10px;
    margin-top: 15px;
}

.thumb-item {
    width: 70px;
    height: 70px;
    border-radius: 12px;
    overflow: hidden;
    cursor: pointer;
    border: 2px solid transparent;
    transition: all 0.2s;
    opacity: 0.7;
}

.thumb-item.active,
.thumb-item:hover {
    border-color: #FF6B9D;
    opacity: 1;
}

.thumb-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* Информация */
.product-info {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.product-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 15px;
}

.product-title {
    font-size: 2rem;
    font-weight: 700;
    color: #1a1a2e;
    margin: 0;
    line-height: 1.3;
}

.in-stock {
    background: #e6f9ee;
    color: #2ecc71;
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 600;
    white-space: nowrap;
}

.out-stock {
    background: #fde8e8;
    color: #e74c3c;
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 600;
    white-space: nowrap;
}

.product-short-desc {
    color: #777;
    font-size: 1.05rem;
    line-height: 1.6;
    margin: 0;
}

/* Цена */
.price-block {
    padding: 20px 0;
    border-top: 1px solid #f0f0f0;
    border-bottom: 1px solid #f0f0f0;
}

.old-price {
    display: block;
    font-size: 1.1rem;
    color: #bbb;
    text-decoration: line-through;
}

.current-price {
    font-size: 2.2rem;
    font-weight: 800;
    color: #1a1a2e;
}

.savings {
    display: block;
    color: #e74c3c;
    font-weight: 600;
    font-size: 0.95rem;
    margin-top: 4px;
}

/* Кнопки */
.actions-block {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.btn-add-to-cart {
    width: 100%;
    padding: 18px;
    background: linear-gradient(135deg, #FF6B9D, #E84D7D);
    color: white;
    border: none;
    border-radius: 15px;
    font-weight: 700;
    font-size: 1.1rem;
    cursor: pointer;
    transition: all 0.3s;
    box-shadow: 0 8px 25px rgba(255,107,157,0.3);
}

.btn-add-to-cart:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 35px rgba(255,107,157,0.4);
}

.btn-add-to-cart.disabled {
    background: #ccc;
    cursor: not-allowed;
    box-shadow: none;
}

.btn-favorite {
    width: 100%;
    padding: 14px;
    background: white;
    border: 1px solid #e0e0e0;
    border-radius: 15px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
    font-size: 0.95rem;
}

.btn-favorite:hover {
    border-color: #FF6B9D;
    color: #FF6B9D;
}

/* Детали */
.details-list {
    background: #fafafa;
    border-radius: 15px;
    padding: 20px;
}

.detail-row {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 8px 0;
    font-size: 0.9rem;
    color: #555;
}

.detail-icon {
    font-size: 1.2rem;
}

/* Описание */
.product-description {
    margin-bottom: 60px;
}

.product-description h2 {
    font-size: 1.5rem;
    font-weight: 700;
    margin-bottom: 20px;
}

.description-content {
    background: white;
    border-radius: 20px;
    padding: 30px;
    border: 1px solid #f0f0f0;
    line-height: 1.8;
    color: #555;
    font-size: 1rem;
}

/* Похожие товары */
.related-products {
    margin-bottom: 40px;
}

.related-products h2 {
    font-size: 1.5rem;
    font-weight: 700;
    margin-bottom: 25px;
}

.related-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
}

.related-card {
    background: white;
    border-radius: 15px;
    overflow: hidden;
    border: 1px solid #f0f0f0;
    transition: all 0.3s;
}

.related-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
}

.related-card a {
    text-decoration: none;
    color: inherit;
}

.related-image-wrapper {
    aspect-ratio: 1;
    overflow: hidden;
    background: #fafafa;
}

.related-image-wrapper img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s;
}

.related-card:hover img {
    transform: scale(1.05);
}

.related-info {
    padding: 15px;
}

.related-info h3 {
    font-size: 0.9rem;
    font-weight: 600;
    margin: 0 0 8px;
}

.related-price {
    font-weight: 700;
    color: #FF6B9D;
}

@media (max-width: 768px) {
    .product-layout {
        grid-template-columns: 1fr;
        gap: 30px;
    }
    
    .product-gallery {
        position: static;
    }
    
    .product-title {
        font-size: 1.5rem;
    }
    
    .related-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}
</style>

<script>
function addToCart(productId) {
    var clientId = <?= $clientId ? $clientId : 'null' ?>;
    if (!clientId) {
        window.location.href = '<?= Url::to(['client/login']) ?>';
        return;
    }
    
    fetch('<?= Url::to(['site/add-to-cart']) ?>?id=' + productId)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast('Товар добавлен в корзину', 'success', 'Добавлено ✓');
                // Обновить счётчик корзины в шапке
                if (typeof updateCartBadge === 'function') {
                    updateCartBadge(data.cartCount);
                }
            } else {
                showToast(data.message || 'Ошибка', 'error', 'Ошибка');
            }
        });
}

function toggleFavorite(productId, button) {
    var clientId = <?= $clientId ? $clientId : 'null' ?>;
    if (!clientId) {
        window.location.href = '<?= Url::to(['client/login']) ?>';
        return;
    }
    
    fetch('<?= Url::to(['site/toggle-favorite']) ?>?id=' + productId)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                if (data.action === 'added') {
                    button.textContent = '❤️ В избранном';
                } else {
                    button.textContent = '🤍 В избранное';
                }
            }
        });
}
function switchImage(thumbElement, imagePath) {
    // Меняем главное изображение
    document.getElementById('mainImage').src = imagePath;
    
    // Убираем active у всех миниатюр
    document.querySelectorAll('.thumb-item').forEach(function(item) {
        item.classList.remove('active');
    });
    
    // Добавляем active на выбранную
    thumbElement.classList.add('active');
}
</script>