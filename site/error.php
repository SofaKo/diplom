<?php
/** @var yii\web\View $this */
/** @var string $name */
/** @var string $message */
/** @var Exception $exception */

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = $name;
?>

<div class="error-page">
    <div class="error-container">
        <div class="error-code">
            <?php 
            $code = $exception->statusCode ?? 500;
            $codes = [
                400 => '400',
                401 => '401',
                403 => '403',
                404 => '404',
                500 => '500',
                503 => '503',
            ];
            echo $codes[$code] ?? '500';
            ?>
        </div>
        
        <div class="error-icon">
            <?php if ($code == 404): ?>
                <i class="fa-solid fa-magnifying-glass"></i>
            <?php elseif ($code == 403): ?>
                <i class="fa-solid fa-lock"></i>
            <?php elseif ($code == 500): ?>
                <i class="fa-solid fa-gear"></i>
            <?php else: ?>
                <i class="fa-solid fa-triangle-exclamation"></i>
            <?php endif; ?>
        </div>
        
        <h1 class="error-title">
            <?php if ($code == 404): ?>
                Страница не найдена
            <?php elseif ($code == 403): ?>
                Доступ запрещён
            <?php elseif ($code == 500): ?>
                Ошибка сервера
            <?php else: ?>
                <?= Html::encode($name) ?>
            <?php endif; ?>
        </h1>
        
        <p class="error-message">
            <?php if ($code == 403): ?>
                У вас нет прав для просмотра этой страницы.<br>
                Возможно, нужно <a href="<?= Url::to(['client/login']) ?>">войти в аккаунт</a>.
            <?php elseif ($code == 404): ?>
                Страница, которую вы ищете, не существует или была перемещена.
            <?php else: ?>
                <?= nl2br(Html::encode($message)) ?>
            <?php endif; ?>
        </p>
        
        <div class="error-actions">
            <a href="<?= Url::to(['site/index']) ?>" class="btn-primary-custom btn-lg">
                <i class="fa-solid fa-house me-2"></i>На главную
            </a>
            <a href="<?= Url::to(['site/catalog']) ?>" class="btn-outline-custom btn-lg">
                <i class="fa-solid fa-shop me-2"></i>В каталог
            </a>
        </div>
    </div>
</div>

<style>
.error-page {
    min-height: 70vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 40px 20px;
}

.error-container {
    text-align: center;
    max-width: 500px;
}

.error-code {
    font-size: 8rem;
    font-weight: 900;
    background: linear-gradient(135deg, #FF6B9D, #FFA07A);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    line-height: 1;
    margin-bottom: 10px;
    opacity: 0.3;
}

.error-icon {
    font-size: 3rem;
    color: #FF6B9D;
    margin-top: -50px;
    margin-bottom: 20px;
}

.error-title {
    font-size: 2rem;
    font-weight: 700;
    color: #1a1a2e;
    margin-bottom: 15px;
}

.error-message {
    color: #777;
    font-size: 1.05rem;
    line-height: 1.7;
    margin-bottom: 30px;
}

.error-message a {
    color: #FF6B9D;
    text-decoration: underline;
    font-weight: 600;
}

.error-actions {
    display: flex;
    gap: 15px;
    justify-content: center;
    flex-wrap: wrap;
}

.btn-primary-custom {
    display: inline-flex;
    align-items: center;
    background: linear-gradient(135deg, #FF6B9D, #E84D7D);
    color: white;
    padding: 14px 28px;
    border-radius: 50px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s;
    box-shadow: 0 5px 15px rgba(255,107,157,0.3);
}

.btn-primary-custom:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(255,107,157,0.5);
    color: white;
}

.btn-outline-custom {
    display: inline-flex;
    align-items: center;
    border: 2px solid #FF6B9D;
    color: #FF6B9D;
    padding: 14px 28px;
    border-radius: 50px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s;
}

.btn-outline-custom:hover {
    background: #FF6B9D;
    color: white;
    transform: translateY(-2px);
}

@media (max-width: 576px) {
    .error-code {
        font-size: 5rem;
    }
    
    .error-icon {
        font-size: 2rem;
        margin-top: -30px;
    }
    
    .error-title {
        font-size: 1.5rem;
    }
}
</style>