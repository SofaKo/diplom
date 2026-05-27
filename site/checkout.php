<?php
/** @var yii\web\View $this */
/** @var app\models\Order $model */
/** @var app\models\Client $client */
/** @var array $cart */
/** @var float $total */
/** @var array|null $appliedPromo */

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;

$this->title = 'Оформление заказа';
$this->params['breadcrumbs'][] = ['label' => 'Корзина', 'url' => ['cart']];
$this->params['breadcrumbs'][] = $this->title;

$cartTotal = array_sum(array_map(function($item) {
    return $item['price'] * $item['quantity'];
}, $cart));
?>

<div class="checkout-page">
    <h1 class="mb-4" style="font-weight: 700;">Оформление заказа</h1>

    <div class="row">
        <div class="col-lg-8">
            <?php $form = ActiveForm::begin([
                'id' => 'checkout-form',
                'action' => Url::to(['site/checkout']),
                'method' => 'post',
            ]); ?>
            
            <div class="card border-0 shadow-sm mb-4" style="border-radius: 20px;">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Данные получателя</h5>
                    
                    <?= $form->field($client, 'full_name')->textInput([
                        'placeholder' => 'Иванов Иван Иванович',
                        'style' => 'border-radius: 12px; padding: 12px 16px;',
                    ])->label('ФИО') ?>
                    
                    <?= $form->field($client, 'phone', [
                        'template' => '<label class="form-label">{label}</label><div class="input-group">
                            <span class="input-group-text" style="border-radius: 12px 0 0 12px; background: #f8f9fa; border: 1px solid #ced4da;"><i class="fa-solid fa-phone"></i></span>
                            {input}
                        </div>{error}',
                    ])->textInput([
                        'placeholder' => '+7 (___) ___-__-__',
                        'style' => 'border-radius: 0 12px 12px 0; padding: 12px 16px; border-left: none;',
                        'class' => 'form-control phone-mask',
                        'id' => 'client-phone',
                    ])->label('Телефон') ?>
                </div>
            </div>
            
            <div class="card border-0 shadow-sm mb-4" style="border-radius: 20px;">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Доставка</h5>
                    
                    <?= $form->field($model, 'contact_phone', [
                        'template' => '<label class="form-label">{label}</label><div class="input-group">
                            <span class="input-group-text" style="border-radius: 12px 0 0 12px; background: #f8f9fa; border: 1px solid #ced4da;"><i class="fa-solid fa-phone"></i></span>
                            {input}
                        </div>{error}',
                    ])->textInput([
                        'placeholder' => '+7 (___) ___-__-__',
                        'style' => 'border-radius: 0 12px 12px 0; padding: 12px 16px; border-left: none;',
                        'class' => 'form-control phone-mask',
                        'id' => 'order-contact-phone',
                    ])->label('Контактный телефон для связи') ?>
                    
                    <?= $form->field($model, 'delivery_address')->textarea([
                        'placeholder' => 'Город, улица, дом, квартира, подъезд',
                        'style' => 'border-radius: 12px; padding: 12px 16px;',
                        'rows' => 2,
                    ])->label('Адрес доставки') ?>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <?= $form->field($model, 'delivery_date')->input('date', [
                                'style' => 'border-radius: 12px; padding: 12px 16px;',
                                'min' => date('Y-m-d'),
                            ])->label('Дата доставки') ?>
                        </div>
                        <div class="col-md-6">
                            <?= $form->field($model, 'delivery_time')->dropDownList([
                                '09:00-12:00' => '09:00 - 12:00',
                                '12:00-15:00' => '12:00 - 15:00',
                                '15:00-18:00' => '15:00 - 18:00',
                                '18:00-21:00' => '18:00 - 21:00',
                            ], [
                                'style' => 'border-radius: 12px; padding: 12px 16px;',
                            ])->label('Время доставки') ?>
                        </div>
                    </div>
                    
                    <?= $form->field($model, 'comment')->textarea([
                        'placeholder' => 'Дополнительные пожелания к заказу',
                        'style' => 'border-radius: 12px; padding: 12px 16px;',
                        'rows' => 2,
                    ])->label('Комментарий (необязательно)') ?>
                </div>
            </div>
            
            <?= Html::hiddenInput('action', 'submit') ?>
            
            <button type="submit" class="btn btn-primary-custom w-100 py-3 mb-4" style="font-size: 1.1rem;">
                Подтвердить заказ
            </button>
            
            <?php ActiveForm::end(); ?>
        </div>
        
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-4" style="border-radius: 20px; position: sticky; top: 100px;">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Ваш заказ</h5>
                    <?php foreach ($cart as $item): ?>
                    <div class="d-flex justify-content-between mb-2">
                        <span><?= Html::encode($item['name']) ?> × <?= $item['quantity'] ?></span>
                        <span><?= number_format($item['price'] * $item['quantity'], 0, '', ' ') ?> ₽</span>
                    </div>
                    <?php endforeach; ?>
                    <hr>
                    
                    <!-- Промокод -->
                    <div class="promo-block mb-3">
                        <label class="form-label fw-bold">Промокод</label>
                        
                        <?php if ($appliedPromo): ?>
                            <div class="applied-promo" style="background: #d4edda; border-radius: 12px; padding: 12px 15px;">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong style="color: #155724;"><?= Html::encode($appliedPromo['code']) ?></strong>
                                        <span class="text-success"> применён</span>
                                    </div>
                                    <a href="<?= Url::to(['site/remove-promo']) ?>" 
                                       class="text-danger" 
                                       style="text-decoration: none; font-size: 1.2rem;"
                                       title="Удалить промокод">×</a>
                                </div>
                                <small class="text-success">Скидка: −<?= number_format($appliedPromo['discount'], 0, '', ' ') ?> ₽</small>
                            </div>
                        <?php else: ?>
                            <form method="post" action="<?= Url::to(['site/checkout']) ?>" class="promo-form">
                                <input type="hidden" name="<?= Yii::$app->request->csrfParam ?>" value="<?= Yii::$app->request->csrfToken ?>">
                                <input type="hidden" name="action" value="apply_promo">
                                <div class="input-group">
                                    <input type="text" name="promo_code" class="form-control" 
                                           placeholder="Введите промокод" 
                                           style="border-radius: 12px 0 0 12px; padding: 12px 16px;"
                                           value="<?= Html::encode(Yii::$app->request->post('promo_code', '')) ?>">
                                    <button type="submit" class="btn btn-outline-secondary" 
                                            style="border-radius: 0 12px 12px 0; font-weight: 600; padding: 12px 20px;">
                                        Применить
                                    </button>
                                </div>
                            </form>
                        <?php endif; ?>
                    </div>
                    
                    <hr>
                    
                    <?php if ($appliedPromo): ?>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Сумма товаров</span>
                        <span><?= number_format($cartTotal, 0, '', ' ') ?> ₽</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2 text-success">
                        <span>Скидка по промокоду</span>
                        <span>−<?= number_format($appliedPromo['discount'], 0, '', ' ') ?> ₽</span>
                    </div>
                    <?php endif; ?>
                    
                    <div class="d-flex justify-content-between mb-4">
                        <span class="fw-bold fs-5">Итого</span>
                        <span class="fw-bold fs-5" style="color: #FF6B9D;">
                            <?= number_format($total, 0, '', ' ') ?> ₽
                        </span>
                    </div>
                    
                    <p class="text-muted text-center mb-0" style="font-size: 0.85rem;">
                        Оплата наличными при получении
                    </p>
                </div>
            </div>
            
            <!-- Доступные промокоды -->
            <div class="card border-0 shadow-sm" style="border-radius: 20px;">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-2">Доступные промокоды</h6>
                    <?php
                    $activePromos = \app\models\PromoCode::find()
                        ->where(['is_active' => 1])
                        ->andWhere(['<=', 'starts_at', time()])
                        ->andWhere(['>=', 'expires_at', time()])
                        ->all();
                    ?>
                    <?php if ($activePromos): ?>
                        <?php foreach ($activePromos as $promo): ?>
                        <div class="mb-2" style="font-size: 0.85rem;">
                            <strong><?= Html::encode($promo->code) ?></strong>
                            <?php if ($promo->type === 'percent'): ?>
                                −<?= $promo->value ?>%
                            <?php else: ?>
                                −<?= number_format($promo->value, 0, '', ' ') ?> ₽
                            <?php endif; ?>
                            <?php if ($promo->min_order_amount > 0): ?>
                                <br><small class="text-muted">Мин. заказ: <?= number_format($promo->min_order_amount, 0, '', ' ') ?> ₽</small>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted mb-0" style="font-size: 0.85rem;">Нет активных промокодов</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$this->registerJs("
    $('#client-phone').inputmask({
        mask: '+7 (999) 999-99-99',
        showMaskOnHover: false,
        showMaskOnFocus: true,
        placeholder: '_',
        clearIncomplete: true
    });
    
    $('#order-contact-phone').inputmask({
        mask: '+7 (999) 999-99-99',
        showMaskOnHover: false,
        showMaskOnFocus: true,
        placeholder: '_',
        clearIncomplete: true
    });
    
    $('#checkout-form').on('beforeSubmit', function() {
        var clientPhone = $('#client-phone').val().replace(/\\D/g, '');
        if (clientPhone.length === 11 && clientPhone.startsWith('8')) {
            clientPhone = '+7' + clientPhone.substring(1);
        } else if (clientPhone.length === 11 && clientPhone.startsWith('7')) {
            clientPhone = '+' + clientPhone;
        }
        $('#client-phone').val(clientPhone);
        
        var contactPhone = $('#order-contact-phone').val().replace(/\\D/g, '');
        if (contactPhone.length === 11 && contactPhone.startsWith('8')) {
            contactPhone = '+7' + contactPhone.substring(1);
        } else if (contactPhone.length === 11 && contactPhone.startsWith('7')) {
            contactPhone = '+' + contactPhone;
        }
        $('#order-contact-phone').val(contactPhone);
        
        return true;
    });
");
?>
