<?php
/** @var yii\web\View $this */

use yii\helpers\Url;

$this->title = 'Вход';
?>

<div class="text-center py-5">
    <h2><i class="fa-solid fa-lock me-2"></i>Выберите тип входа</h2>
    
    <div class="row justify-content-center mt-4">
        <div class="col-md-4 mb-3">
            <a href="<?= Url::to(['client/login']) ?>" class="btn btn-primary-custom w-100 py-3">
                <i class="fa-solid fa-seedling me-2"></i>Вход для клиентов
            </a>
        </div>
        <div class="col-md-4 mb-3">
            <a href="<?= Url::to(['admin/login']) ?>" class="btn btn-outline-custom w-100 py-3">
                <i class="fa-solid fa-user-shield me-2"></i>Вход для персонала
            </a>
        </div>
    </div>
</div>
