<?php
/** @var yii\web\View $this */
/** @var app\models\Notification[] $notifications */

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Уведомления';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="notifications-page">
    <h1 class="mb-4" style="font-weight: 700;">Уведомления</h1>
    
    <?php if (empty($notifications)): ?>
        <div class="text-center py-5">
            <div style="font-size: 4rem; margin-bottom: 20px;"><i class="fa-solid fa-bell"></i></div>
            <h3 style="font-weight: 600;">Уведомлений нет</h3>
            <p class="text-muted">Здесь будет появляться информация о статусе заказов</p>
        </div>
    <?php else: ?>
        <?php foreach ($notifications as $notification): ?>
        <div class="card border-0 shadow-sm mb-3 <?= $notification->is_read ? '' : 'border-start border-4 border-primary' ?>" 
             style="border-radius: 15px; <?= $notification->is_read ? 'opacity: 0.8;' : '' ?>">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h6 class="fw-bold mb-1"><?= Html::encode($notification->title) ?></h6>
                        <p class="mb-0"><?= Html::encode($notification->message) ?></p>
                        <small class="text-muted"><?= date('d.m.Y H:i', $notification->created_at) ?></small>
                    </div>
                    <?php if (!$notification->is_read): ?>
                    <span class="badge bg-primary" style="border-radius: 20px;">Новое</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
