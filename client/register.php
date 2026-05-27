<?php
/** @var yii\web\View $this */
/** @var app\models\Client $model */

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;

$this->title = 'Регистрация';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="client-register">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow-sm" style="border-radius: 20px;">
                <div class="card-body p-4 p-md-5">
                    <div class="text-center mb-4">
                        <div style="font-size: 3rem;"><i class="fa-solid fa-seedling"></i></div>
                        <h2 style="font-weight: 700; color: #333;">Регистрация</h2>
                        <p class="text-muted">Создайте аккаунт для заказа цветов</p>
                    </div>

                    <?php $form = ActiveForm::begin([
                        'id' => 'register-form',
                        'action' => Url::to(['client/register']),
                        'method' => 'post',
                    ]); ?>

                    <?= $form->field($model, 'full_name', [
                        'template' => '<div class="input-group mb-3">
                            <span class="input-group-text" style="border-radius: 25px 0 0 25px; background: var(--primary-light); border: none;"><i class="fa-solid fa-user form-icon"></i></span>
                            {input}
                        </div>{error}',
                    ])->textInput([
                        'placeholder' => 'Иванов Иван Иванович',
                        'style' => 'border-radius: 0 25px 25px 0; padding: 12px 20px; border-left: none;',
                        'id' => 'client-fullname',
                        'autofocus' => true,
                    ])->label(false) ?>

                    <?= $form->field($model, 'phone', [
                        'template' => '<div class="input-group mb-3">
                            <span class="input-group-text" style="border-radius: 25px 0 0 25px; background: var(--primary-light); border: none;"><i class="fa-solid fa-phone form-icon"></i></span>
                            {input}
                        </div>{error}',
                    ])->textInput([
                        'placeholder' => '+7 (___) ___-__-__',
                        'class' => 'form-control phone-mask',
                        'style' => 'border-radius: 0 25px 25px 0; padding: 12px 20px; border-left: none;',
                        'id' => 'client-phone',
                    ])->label(false) ?>

                    <?= $form->field($model, 'password', [
                        'template' => '<div class="input-group mb-3">
                            <span class="input-group-text" style="border-radius: 25px 0 0 25px; background: var(--primary-light); border: none;"><i class="fa-solid fa-lock form-icon"></i></span>
                            {input}
                        </div>{error}',
                    ])->passwordInput([
                        'placeholder' => 'Придумайте пароль (мин. 4 символа)',
                        'style' => 'border-radius: 0 25px 25px 0; padding: 12px 20px; border-left: none;',
                        'id' => 'client-password',
                    ])->label(false) ?>

                    <?= $form->field($model, 'email', [
                        'template' => '<div class="input-group mb-3">
                            <span class="input-group-text" style="border-radius: 25px 0 0 25px; background: var(--primary-light); border: none;"><i class="fa-solid fa-envelope form-icon"></i></span>
                            {input}
                        </div>{error}',
                    ])->textInput([
                        'placeholder' => 'example@mail.ru',
                        'type' => 'email',
                        'style' => 'border-radius: 0 25px 25px 0; padding: 12px 20px; border-left: none;',
                        'id' => 'client-email',
                    ])->label(false) ?>

                    <?= $form->field($model, 'address', [
                        'template' => '<div class="input-group mb-3">
                            <span class="input-group-text" style="border-radius: 25px 0 0 25px; background: var(--primary-light); border: none;"><i class="fa-solid fa-location-dot form-icon"></i></span>
                            {input}
                        </div>{error}',
                    ])->textarea([
                        'placeholder' => 'Город, улица, дом, квартира',
                        'style' => 'border-radius: 0 25px 25px 0; padding: 12px 20px; border-left: none;',
                        'rows' => 2,
                        'id' => 'client-address',
                    ])->label(false) ?>

                    <div class="form-group mt-4">
                        <?= Html::submitButton('Зарегистрироваться', [
                            'class' => 'btn btn-primary-custom w-100 py-3',
                            'style' => 'border-radius: 25px; font-size: 1.1rem;'
                        ]) ?>
                    </div>

                    <div class="text-center mt-4">
                        <p class="text-muted mb-2">Уже есть аккаунт?</p>
                        <?= Html::a('Войти', ['client/login'], [
                            'class' => 'btn btn-outline-custom rounded-pill px-4'
                        ]) ?>
                    </div>

                    <?php ActiveForm::end(); ?>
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
    
    $('#client-fullname').on('input', function() {
        this.value = this.value.replace(/[^a-zA-Zа-яА-ЯёЁ\\s-]/g, '');
    });
    
    $('#register-form').on('beforeSubmit', function() {
        var phone = $('#client-phone').val();
        phone = phone.replace(/\\D/g, '');
        if (phone.length === 11 && phone.startsWith('8')) {
            phone = '+7' + phone.substring(1);
        } else if (phone.length === 11 && phone.startsWith('7')) {
            phone = '+' + phone;
        } else if (phone.length === 10) {
            phone = '+7' + phone;
        }
        $('#client-phone').val(phone);
        return true;
    });
");
?>
