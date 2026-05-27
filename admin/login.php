<?php
/** @var yii\web\View $this */
/** @var app\models\LoginForm $model */

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Вход в админ-панель';
?>

<div class="admin-login">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card shadow-sm" style="border-radius: 20px; margin-top: 100px;">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <div style="font-size: 3rem;"><i class="fa-solid fa-user-shield"></i></div>
                        <h2 style="font-weight: 700;">Админ-панель</h2>
                        <p class="text-muted">Вход для персонала</p>
                    </div>

                    <?php $form = ActiveForm::begin(); ?>

                    <?= $form->field($model, 'username', [
                        'template' => '<div class="input-group mb-3">
                            <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                            {input}
                        </div>{error}',
                    ])->textInput([
                        'placeholder' => 'Логин',
                        'autofocus' => true,
                        'style' => 'padding: 12px;',
                    ])->label(false) ?>

                    <?= $form->field($model, 'password', [
                        'template' => '<div class="input-group mb-3">
                            <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                            {input}
                        </div>{error}',
                    ])->passwordInput([
                        'placeholder' => 'Пароль',
                        'style' => 'padding: 12px;',
                    ])->label(false) ?>

                    <?= $form->field($model, 'rememberMe')->checkbox() ?>

                    <div class="form-group mt-4">
                        <?= Html::submitButton('Войти', [
                            'class' => 'btn w-100 py-3',
                            'style' => 'background: #6C5CE7; color: white; border-radius: 25px; font-weight: 600;'
                        ]) ?>
                    </div>

                    <?php ActiveForm::end(); ?>
                    
                    <div class="text-center mt-4">
                        <a href="<?= \yii\helpers\Url::to(['site/index']) ?>" class="text-muted">
                            ← Вернуться на сайт
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
