<?php
/** @var yii\web\View $this */
/** @var array $cart */

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Корзина';
$this->params['breadcrumbs'][] = $this->title;

$total = array_sum(array_map(function($item) {
    return $item['price'] * $item['quantity'];
}, $cart));
?>

<div class="cart-page">
    <h1 class="mb-4" style="font-weight: 700;">Корзина</h1>

    <?php if (empty($cart)): ?>
        <div class="text-center py-5">
            <div style="font-size: 4rem; margin-bottom: 20px;"><i class="fa-solid fa-bag-shopping"></i></div>
            <h3 style="font-weight: 600;">В корзине пусто</h3>
            <p class="text-muted mb-4">Добавьте товары из каталога</p>
            <a href="<?= Url::to(['site/catalog']) ?>" class="btn btn-primary-custom btn-lg">Перейти в каталог</a>
        </div>
    <?php else: ?>
        <div class="row">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm" style="border-radius: 20px;">
                    <div class="card-body p-4">
                        <?php foreach ($cart as $id => $item): ?>
                        <div class="cart-item d-flex align-items-center py-3" style="border-bottom: 1px solid #f0f0f0;">
                            <img src="<?= $item['image'] ?>" 
                                 alt="<?= Html::encode($item['name']) ?>"
                                 style="width: 80px; height: 80px; object-fit: cover; border-radius: 15px;">
                            <div class="ms-3 flex-grow-1">
                                <h5 style="font-weight: 600;"><?= Html::encode($item['name']) ?></h5>
                                <p class="text-muted mb-0"><?= number_format($item['price'], 0, '', ' ') ?> ₽</p>
                            </div>
                            <div class="d-flex align-items-center">
                                <button class="btn btn-outline-secondary btn-sm" 
                                        onclick="updateCart(<?= $id ?>, <?= $item['quantity'] - 1 ?>)"
                                        style="border-radius: 10px; width: 35px;">−</button>
                                <span class="mx-3 fw-bold"><?= $item['quantity'] ?></span>
                                <button class="btn btn-outline-secondary btn-sm" 
                                        onclick="updateCart(<?= $id ?>, <?= $item['quantity'] + 1 ?>)"
                                        style="border-radius: 10px; width: 35px;">+</button>
                            </div>
                            <div class="ms-4">
                                <span class="fw-bold fs-5"><?= number_format($item['price'] * $item['quantity'], 0, '', ' ') ?> ₽</span>
                            </div>
                            <button class="btn btn-link text-danger ms-3" 
                                    onclick="removeFromCart(<?= $id ?>)"
                                    style="font-size: 1.5rem;">×</button>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm" style="border-radius: 20px; position: sticky; top: 100px;">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4">Итого</h5>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Товары (<?= array_sum(array_column($cart, 'quantity')) ?> шт.)</span>
                            <span><?= number_format($total, 0, '', ' ') ?> ₽</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-4">
                            <span class="fw-bold fs-5">К оплате</span>
                            <span class="fw-bold fs-5" style="color: #FF6B9D;"><?= number_format($total, 0, '', ' ') ?> ₽</span>
                        </div>
                        <a href="<?= Url::to(['site/checkout']) ?>" class="btn btn-primary-custom w-100 py-3" style="font-size: 1.1rem;">
                            Оформить заказ
                        </a>
                        <p class="text-muted text-center mt-2 mb-0" style="font-size: 0.85rem;">
                            Оплата наличными при получении
                        </p>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
function updateCart(id, quantity) {
    fetch('<?= Url::to(['site/update-cart']) ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-CSRF-Token': '<?= Yii::$app->request->csrfToken ?>'
        },
        body: 'id=' + id + '&quantity=' + quantity
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    });
}

function removeFromCart(id) {
    if (confirm('Удалить товар из корзины?')) {
        fetch('<?= Url::to(['site/remove-from-cart']) ?>?id=' + id)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                }
            });
    }
}
</script>
