<?php
/** @var yii\web\View $this */
/** @var app\models\Order $model */

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;

$this->title = 'Заказ #' . $model->order_number;

$status = $model->status;
$statusBg = $status->color ?? '#6C5CE7';
$client = $model->client;
$allStatuses = \app\models\OrderStatus::find()->orderBy(['sort_order' => SORT_ASC])->all();
$currentSort = $status->sort_order ?? 0;
?>

<div class="order-detail-page">
    
    <!-- Шапка -->
    <div class="detail-header">
        <a href="<?= Url::to(['order/index']) ?>" class="back-btn">
            <i class="fa-solid fa-arrow-left me-1"></i>Назад
        </a>
        <div class="header-info">
            <h1>Заказ #<?= Html::encode($model->order_number) ?></h1>
            <span class="header-date">Создан <?= date('d.m.Y в H:i', $model->created_at) ?></span>
        </div>
        <span class="header-status" style="background: <?= $statusBg ?>15; color: <?= $statusBg ?>; border: 1px solid <?= $statusBg ?>30;">
            <?= $status->name ?? '—' ?>
        </span>
    </div>

    <div class="detail-grid">
        <!-- Левая колонка -->
        <div class="detail-main">
            
            <!-- Прогресс статусов -->
            <div class="card-widget">
                <h3>Статус заказа</h3>
                <div class="status-progress">
                    <div class="progress-track">
                        <?php foreach ($allStatuses as $i => $st): 
                            $done = $st->sort_order <= $currentSort;
                            $current = $st->id == $model->status_id;
                        ?>
                        <div class="progress-step <?= $done ? 'done' : '' ?> <?= $current ? 'current' : '' ?>">
                            <div class="step-circle">
                                <?= $done ? '<i class="fa-solid fa-check"></i>' : ($i + 1) ?>
                            </div>
                            <span class="step-label" title="<?= Html::encode($st->name) ?>"><?= Html::encode($st->name) ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Смена статуса -->
            <div class="card-widget">
                <h3>Изменить статус</h3>
                <?php $form = ActiveForm::begin([
                    'action' => ['order/change-status', 'id' => $model->id],
                    'method' => 'post',
                    'options' => ['class' => 'status-form'],
                ]); ?>
                <div class="form-row">
                    <select name="status_id" class="custom-select">
                        <option value="">Выберите статус</option>
                        <?php foreach ($allStatuses as $st): ?>
                        <option value="<?= $st->id ?>" <?= $model->status_id == $st->id ? 'selected' : '' ?>>
                            <?= Html::encode($st->name) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                    <input type="text" name="comment" class="custom-input" placeholder="Комментарий к изменению">
                    <button type="submit" class="btn-update">Обновить</button>
                </div>
                <?php ActiveForm::end(); ?>
            </div>

            <!-- Фото букета -->
            <div class="card-widget">
                <h3>Фото перед отправкой</h3>
                <?php if ($model->delivery_photo): ?>
                <div class="photo-preview">
                    <img src="<?= '/' . $model->delivery_photo ?>" alt="Фото букета">
                </div>
                <?php endif; ?>
                
                <form action="<?= Url::to(['order/upload-photo', 'id' => $model->id]) ?>" 
                      method="post" enctype="multipart/form-data" class="upload-form">
                    <input type="hidden" name="<?= Yii::$app->request->csrfParam ?>" 
                           value="<?= Yii::$app->request->csrfToken ?>">
                    <div class="upload-row">
                        <label class="file-label">
                            <input type="file" name="photo" accept="image/*" hidden onchange="this.form.submit()">
                            <i class="fa-solid fa-image me-2"></i><span>Выбрать фото</span>
                        </label>
                        <button type="submit" class="btn-upload">
                            <i class="fa-solid fa-upload me-1"></i>Загрузить
                        </button>
                    </div>
                </form>
            </div>

            <!-- Состав заказа -->
            <div class="card-widget">
                <h3>Состав заказа</h3>
                <div class="items-list">
                    <?php foreach ($model->orderItems as $item): ?>
                    <div class="item-row">
                        <span class="item-name"><?= Html::encode($item->product_name) ?></span>
                        <span class="item-qty">×<?= $item->quantity ?></span>
                        <span class="item-price"><?= number_format($item->total_price, 0, '', ' ') ?> ₽</span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- История -->
            <?php if (!empty($model->orderStatusHistories)): ?>
            <div class="card-widget">
                <h3>История изменений</h3>
                <div class="history-list">
                    <?php foreach ($model->orderStatusHistories as $h): ?>
                    <div class="history-item">
                        <div class="history-dot" style="background: <?= $statusBg ?>;"></div>
                        <div class="history-content">
                            <strong><?= $h->status->name ?? 'Статус изменён' ?></strong>
                            <?php if ($h->comment): ?>
                            <p><?= Html::encode($h->comment) ?></p>
                            <?php endif; ?>
                            <span class="history-time"><?= date('d.m.Y H:i', $h->created_at) ?></span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Правая колонка -->
        <div class="detail-sidebar">
            <div class="card-widget sticky">
                <h3>Детали</h3>
                
                <div class="detail-row">
                    <span>Клиент</span>
                    <strong><?= Html::encode($client->full_name ?? '—') ?></strong>
                    <small><?= Html::encode($client->phone ?? '') ?></small>
                </div>
                
                <div class="detail-row">
                    <span>Телефон для связи</span>
                    <strong><?= Html::encode($model->contact_phone) ?></strong>
                </div>
                
                <div class="detail-row">
                    <span>Адрес доставки</span>
                    <strong><?= nl2br(Html::encode($model->delivery_address)) ?></strong>
                </div>
                
                <div class="detail-row">
                    <span>Дата доставки</span>
                    <strong><?= date('d.m.Y', strtotime($model->delivery_date)) ?></strong>
                </div>
                
                <div class="detail-row">
                    <span>Время</span>
                    <strong><?= Html::encode($model->delivery_time) ?></strong>
                </div>
                
                <?php if ($model->comment): ?>
                <div class="detail-row">
                    <span>Комментарий</span>
                    <strong><?= Html::encode($model->comment) ?></strong>
                </div>
                <?php endif; ?>
                
                <div class="divider"></div>
                
                <?php if ($model->discount_amount > 0): ?>
                <div class="detail-row discount">
                    <span>Скидка (<?= Html::encode($model->promo_code) ?>)</span>
                    <strong>−<?= number_format($model->discount_amount, 0, '', ' ') ?> ₽</strong>
                </div>
                <?php endif; ?>
                
                <div class="detail-row total">
                    <span>Итого</span>
                    <strong><?= number_format($model->total_amount, 0, '', ' ') ?> ₽</strong>
                </div>
                
                <span class="payment-method">Наличными при получении</span>
            </div>
        </div>
    </div>

</div>

<style>
.order-detail-page {
    max-width: 1200px;
}

/* Шапка */
.detail-header {
    display: flex;
    align-items: center;
    gap: 16px;
    margin-bottom: 30px;
    flex-wrap: wrap;
}

.back-btn {
    color: #6C5CE7;
    text-decoration: none;
    font-weight: 600;
    padding: 10px 18px;
    border-radius: 12px;
    background: #f5f5ff;
    transition: all 0.2s;
    white-space: nowrap;
    font-size: 0.9rem;
}

.back-btn:hover {
    background: #e8e8ff;
}

.header-info {
    flex: 1;
    min-width: 0;
}

.header-info h1 {
    font-size: 1.4rem;
    font-weight: 700;
    margin: 0 0 2px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.header-date {
    font-size: 0.8rem;
    color: #888;
}

.header-status {
    padding: 8px 18px;
    border-radius: 25px;
    font-weight: 600;
    font-size: 0.85rem;
    white-space: nowrap;
    flex-shrink: 0;
    max-width: 200px;
    overflow: hidden;
    text-overflow: ellipsis;
}

/* Сетка */
.detail-grid {
    display: grid;
    grid-template-columns: 1fr 360px;
    gap: 20px;
}

/* Карточки */
.card-widget {
    background: white;
    border-radius: 20px;
    padding: 24px;
    margin-bottom: 16px;
    border: 1px solid #f0f0f0;
}

.card-widget h3 {
    font-size: 1rem;
    font-weight: 700;
    margin-bottom: 18px;
}

.card-widget.sticky {
    position: sticky;
    top: 100px;
}

/* Прогресс статусов */
.status-progress {
    padding: 5px 0;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

.status-progress::-webkit-scrollbar {
    height: 3px;
}

.status-progress::-webkit-scrollbar-track {
    background: transparent;
}

.status-progress::-webkit-scrollbar-thumb {
    background: #ddd;
    border-radius: 3px;
}

.progress-track {
    display: flex;
    justify-content: space-between;
    position: relative;
    min-width: 750px;
    padding: 0 5px;
}
.progress-track::before {
    content: '';
    position: absolute;
    top: 18px;
    left: 40px;
    right: 40px;
    height: 2px;
    background: #eee;
    z-index: 0;
}

.progress-step {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 6px;
    position: relative;
    z-index: 1;
    flex: 1;
    min-width: 90px;
}

.step-circle {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: #eee;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.75rem;
    font-weight: 600;
    color: #999;
    border: 3px solid white;
}

.progress-step.done .step-circle {
    background: #6C5CE7;
    color: white;
}

.progress-step.current .step-circle {
    background: #6C5CE7;
    color: white;
    box-shadow: 0 0 0 6px rgba(108,92,231,0.2);
}

.step-label {
    font-size: 0.62rem;
    color: #999;
    text-align: center;
    white-space: normal;
    line-height: 1.2;
    max-width: 80px;
    word-break: break-word;
}

.progress-step.done .step-label,
.progress-step.current .step-label {
    color: #333;
    font-weight: 600;
}

/* Форма смены статуса */
.form-row {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.custom-select, .custom-input {
    padding: 12px 16px;
    border-radius: 12px;
    border: 1px solid #e0e0e0;
    font-size: 0.9rem;
    background: white;
    transition: all 0.2s;
}

.custom-select:focus, .custom-input:focus {
    outline: none;
    border-color: #6C5CE7;
    box-shadow: 0 0 0 3px rgba(108,92,231,0.1);
}

.custom-select {
    min-width: 200px;
}

.custom-input {
    flex: 1;
    min-width: 150px;
}

.btn-update, .btn-upload {
    background: #6C5CE7;
    color: white;
    border: none;
    padding: 12px 22px;
    border-radius: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
    font-size: 0.9rem;
    white-space: nowrap;
}

.btn-update:hover, .btn-upload:hover {
    background: #5a4bd1;
}

/* Фото */
.photo-preview {
    margin-bottom: 15px;
}

.photo-preview img {
    max-width: 100%;
    max-height: 350px;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
}

.upload-row {
    display: flex;
    gap: 10px;
    align-items: center;
    flex-wrap: wrap;
}

.file-label {
    background: #f5f5f5;
    padding: 10px 18px;
    border-radius: 12px;
    cursor: pointer;
    font-weight: 500;
    font-size: 0.9rem;
    transition: all 0.2s;
}

.file-label:hover {
    background: #eee;
}

/* Состав заказа */
.items-list {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.item-row {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px 0;
    border-bottom: 1px solid #f5f5f5;
}

.item-row:last-child {
    border-bottom: none;
}

.item-name {
    flex: 1;
    font-weight: 500;
    font-size: 0.9rem;
}

.item-qty {
    color: #888;
    font-size: 0.85rem;
}

.item-price {
    font-weight: 600;
    font-size: 0.9rem;
}

/* История */
.history-list {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.history-item {
    display: flex;
    gap: 12px;
}

.history-dot {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    margin-top: 5px;
    flex-shrink: 0;
}

.history-content strong {
    font-size: 0.85rem;
}

.history-content p {
    color: #666;
    font-size: 0.8rem;
    margin: 2px 0;
}

.history-time {
    font-size: 0.7rem;
    color: #999;
}

/* Детали справа */
.detail-row {
    margin-bottom: 14px;
}

.detail-row span {
    display: block;
    font-size: 0.7rem;
    color: #999;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 2px;
}

.detail-row strong {
    font-size: 0.9rem;
    word-break: break-word;
}

.detail-row small {
    display: block;
    color: #888;
    font-size: 0.8rem;
}

.divider {
    height: 1px;
    background: #f0f0f0;
    margin: 15px 0;
}

.detail-row.discount strong {
    color: #2ecc71;
}

.detail-row.total strong {
    font-size: 1.2rem;
    color: #6C5CE7;
}

.payment-method {
    display: block;
    text-align: center;
    color: #999;
    font-size: 0.8rem;
    margin-top: 10px;
}

@media (max-width: 991px) {
    .detail-grid {
        grid-template-columns: 1fr;
    }
    
    .card-widget.sticky {
        position: static;
    }
    
    .header-info h1 {
        font-size: 1.2rem;
    }
}

@media (max-width: 576px) {
    .form-row {
        flex-direction: column;
    }
    
    .custom-select, .custom-input {
        width: 100%;
        min-width: auto;
    }
    
    .detail-header {
        gap: 10px;
    }
    
    .header-status {
        max-width: 150px;
        font-size: 0.75rem;
    }
}
</style>