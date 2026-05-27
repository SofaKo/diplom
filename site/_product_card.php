<?php
use yii\helpers\Html;
use yii\helpers\Url;

/** @var app\models\Product $product */

$clientId = Yii::$app->session->get('client_id');
$cart = Yii::$app->session->get('cart', []);

$inCart = isset($cart[$product->id]) ? $cart[$product->id]['quantity'] : 0;

$isFavorite = false;
if ($clientId) {
    $isFavorite = \app\models\Favorite::find()
        ->where(['client_id' => $clientId, 'product_id' => $product->id])
        ->exists();
}
?>
<div class="product-card">
    <a href="<?= Url::to(['site/product', 'slug' => $product->slug]) ?>" class="product-image-link">
        <div class="product-image-wrapper">
            <img src="<?= $product->getMainImage() ?>" 
                 alt="<?= Html::encode($product->name) ?>"
                 class="product-image">
            <?php if ($product->discount_price && $product->discount_price < $product->price): ?>
            <span class="product-badge">-<?= round((1 - $product->discount_price / $product->price) * 100) ?>%</span>
            <?php endif; ?>
        </div>
    </a>
    <!-- Кнопка избранного -->
    <button class="favorite-btn <?= $isFavorite ? 'active' : '' ?>" 
            onclick="toggleFavorite(<?= $product->id ?>, this)"
            title="<?= $isFavorite ? 'Удалить из избранного' : 'Добавить в избранное' ?>">
        <i class="<?= $isFavorite ? 'fa-solid' : 'fa-regular' ?> fa-heart"></i>
    </button>
    <div class="product-info">
        <h3 class="product-name">
            <a href="<?= Url::to(['site/product', 'slug' => $product->slug]) ?>">
                <?= Html::encode($product->name) ?>
            </a>
        </h3>
        <p class="product-desc"><?= Html::encode($product->short_description ?: mb_substr(strip_tags($product->description ?? ''), 0, 80)) ?></p>
        <div class="product-bottom">
            <div class="product-price">
                <?php if ($product->discount_price && $product->discount_price < $product->price): ?>
                    <span class="price-old"><?= number_format($product->price, 0, '', ' ') ?> ₽</span>
                    <span class="price-current"><?= number_format($product->discount_price, 0, '', ' ') ?> ₽</span>
                <?php else: ?>
                    <span class="price-current"><?= number_format($product->price, 0, '', ' ') ?> ₽</span>
                <?php endif; ?>
            </div>
            
            <!-- Блок корзины -->
            <div class="cart-control" data-product-id="<?= $product->id ?>">
                <?php if ($inCart > 0): ?>
                <div class="cart-counter">
                    <button class="cart-counter-btn minus" onclick="updateCartItem(<?= $product->id ?>, <?= $inCart - 1 ?>, this)" title="Уменьшить">
                        <i class="fa-solid fa-minus"></i>
                    </button>
                    <span class="cart-counter-value"><?= $inCart ?></span>
                    <button class="cart-counter-btn plus" onclick="updateCartItem(<?= $product->id ?>, <?= $inCart + 1 ?>, this)" title="Добавить ещё">
                        <i class="fa-solid fa-plus"></i>
                    </button>
                </div>
                <?php else: ?>
                <button class="btn-add-cart" onclick="addToCart(<?= $product->id ?>, this)">
                    <i class="fa-solid fa-basket-shopping me-1"></i>В корзину
                </button>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<style>
.product-card {
    background: white;
    border-radius: 20px;
    overflow: hidden;
    transition: all 0.3s;
    border: 1px solid #f0f0f0;
    position: relative;
}

.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 50px rgba(0,0,0,0.1);
    border-color: transparent;
}

.favorite-btn {
    position: absolute;
    top: 12px;
    right: 12px;
    background: rgba(255,255,255,0.9);
    border: none;
    width: 38px;
    height: 38px;
    border-radius: 50%;
    font-size: 1.1rem;
    cursor: pointer;
    color: #9aa0a6;
    z-index: 2;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.favorite-btn:hover {
    transform: scale(1.15);
    background: white;
    color: #FF6B9D;
}

.favorite-btn.active {
    background: rgba(255,255,255,0.95);
    color: #FF6B9D;
}

.product-image-link {
    display: block;
    text-decoration: none;
}

.product-image-wrapper {
    position: relative;
    overflow: hidden;
    aspect-ratio: 1;
    background: #fafafa;
}

.product-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s;
}

.product-card:hover .product-image {
    transform: scale(1.05);
}

.product-badge {
    position: absolute;
    top: 12px;
    left: 12px;
    background: #FF6B9D;
    color: white;
    padding: 6px 14px;
    border-radius: 50px;
    font-size: 0.8rem;
    font-weight: 600;
}

.product-info {
    padding: 20px;
}

.product-name {
    font-size: 1rem;
    font-weight: 600;
    margin-bottom: 6px;
}

.product-name a {
    color: #1a1a2e;
    text-decoration: none;
    transition: color 0.2s;
}

.product-name a:hover {
    color: #FF6B9D;
}

.product-desc {
    color: #999;
    font-size: 0.85rem;
    line-height: 1.4;
    margin-bottom: 15px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.product-bottom {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.product-price {
    display: flex;
    flex-direction: column;
}

.price-old {
    color: #bbb;
    text-decoration: line-through;
    font-size: 0.85rem;
}

.price-current {
    font-size: 1.2rem;
    font-weight: 700;
    color: #1a1a2e;
}

/* Корзина */
.cart-control {
    flex-shrink: 0;
}

.cart-counter {
    display: flex;
    align-items: center;
    background: #FF6B9D;
    border-radius: 50px;
    overflow: hidden;
}

.cart-counter-btn {
    width: 36px;
    height: 36px;
    border: none;
    background: transparent;
    color: white;
    font-size: 0.75rem;
    cursor: pointer;
    transition: all 0.2s;
    display: flex;
    align-items: center;
    justify-content: center;
}

.cart-counter-btn:hover {
    background: rgba(255,255,255,0.2);
}

.cart-counter-btn:active {
    transform: scale(0.9);
}

.cart-counter-value {
    min-width: 28px;
    text-align: center;
    color: white;
    font-weight: 700;
    font-size: 0.95rem;
    animation: countPop 0.3s ease-out;
}

@keyframes countPop {
    0% { transform: scale(1.3); }
    100% { transform: scale(1); }
}

.btn-add-cart {
    background: #1a1a2e;
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 50px;
    font-weight: 600;
    font-size: 0.85rem;
    cursor: pointer;
    transition: all 0.3s;
    white-space: nowrap;
}

.btn-add-cart:hover {
    background: #FF6B9D;
}

.btn-add-cart:active {
    transform: scale(0.95);
}
</style>

<script>
function addToCart(productId, button) {
    var clientId = <?= $clientId ? $clientId : 'null' ?>;
    
    if (!clientId) {
        if (typeof showToast === 'function') {
            showToast('Войдите в аккаунт для заказа', 'info', 'Авторизация');
        }
        setTimeout(function() {
            window.location.href = '<?= Url::to(['client/login']) ?>';
        }, 800);
        return;
    }
    
    var originalHtml = button.innerHTML;
    button.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i>';
    button.disabled = true;
    
    fetch('<?= Url::to(['site/add-to-cart']) ?>?id=' + productId)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                var control = button.closest('.cart-control');
                control.innerHTML = `
                    <div class="cart-counter">
                        <button class="cart-counter-btn minus" onclick="updateCartItem(${productId}, 0, this)" title="Уменьшить">
                            <i class="fa-solid fa-minus"></i>
                        </button>
                        <span class="cart-counter-value">1</span>
                        <button class="cart-counter-btn plus" onclick="updateCartItem(${productId}, 2, this)" title="Добавить ещё">
                            <i class="fa-solid fa-plus"></i>
                        </button>
                    </div>
                `;
                
                if (typeof showToast === 'function') {
                    showToast('Товар добавлен в корзину', 'success', 'Добавлено', 2000);
                }
                
                if (typeof updateCartBadge === 'function') {
                    updateCartBadge(data.cartCount);
                }
            } else if (data.needLogin) {
                window.location.href = '<?= Url::to(['client/login']) ?>';
            } else {
                button.innerHTML = originalHtml;
                button.disabled = false;
                if (typeof showToast === 'function') {
                    showToast(data.message || 'Ошибка', 'error', 'Ошибка');
                }
            }
        })
        .catch(function() {
            button.innerHTML = originalHtml;
            button.disabled = false;
            if (typeof showToast === 'function') {
                showToast('Ошибка соединения', 'error', 'Ошибка');
            }
        });
}

function updateCartItem(productId, newQuantity, button) {
    var clientId = <?= $clientId ? $clientId : 'null' ?>;
    if (!clientId) return;
    
    fetch('<?= Url::to(['site/update-cart']) ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-CSRF-Token': '<?= Yii::$app->request->csrfToken ?>'
        },
        body: 'id=' + productId + '&quantity=' + newQuantity
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            if (newQuantity <= 0) {
                var control = button.closest('.cart-control');
                control.innerHTML = `
                    <button class="btn-add-cart" onclick="addToCart(${productId}, this)">
                        <i class="fa-solid fa-basket-shopping me-1"></i>В корзину
                    </button>
                `;
            } else {
                var counter = button.closest('.cart-counter');
                var valueEl = counter.querySelector('.cart-counter-value');
                var minusBtn = counter.querySelector('.minus');
                var plusBtn = counter.querySelector('.plus');
                
                valueEl.textContent = newQuantity;
                valueEl.style.animation = 'none';
                valueEl.offsetHeight;
                valueEl.style.animation = 'countPop 0.3s ease-out';
                
                minusBtn.setAttribute('onclick', `updateCartItem(${productId}, ${newQuantity - 1}, this)`);
                plusBtn.setAttribute('onclick', `updateCartItem(${productId}, ${newQuantity + 1}, this)`);
            }
            
            if (typeof updateCartBadge === 'function') {
                updateCartBadge(newQuantity);
            }
        }
    });
}

function toggleFavorite(productId, button) {
    var clientId = <?= $clientId ? $clientId : 'null' ?>;
    
    if (!clientId) {
        if (window.location.pathname.indexOf('/admin') !== -1 || 
            window.location.pathname.indexOf('/product') !== -1) {
            if (typeof showToast === 'function') {
                showToast('Войдите как клиент, чтобы добавлять в избранное', 'info', 'Информация');
            }
            return;
        }
        window.location.href = '<?= Url::to(['client/login']) ?>';
        return;
    }
    
    var originalHtml = button.innerHTML;
    
    fetch('<?= Url::to(['site/toggle-favorite']) ?>?id=' + productId)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                if (data.action === 'added') {
                    button.innerHTML = '<i class="fa-solid fa-heart"></i>';
                    button.classList.add('active');
                } else {
                    button.innerHTML = '<i class="fa-regular fa-heart"></i>';
                    button.classList.remove('active');
                }
                if (typeof showToast === 'function') {
                    showToast(data.message, 'success', data.action === 'added' ? 'Добавлено в избранное' : 'Удалено из избранного');
                }
            } else {
                if (typeof showToast === 'function') {
                    showToast(data.message, 'error', 'Ошибка');
                }
            }
        })
        .catch(function() {
            button.innerHTML = originalHtml;
            if (typeof showToast === 'function') {
                showToast('Ошибка соединения', 'error', 'Ошибка');
            }
        });
}
</script>