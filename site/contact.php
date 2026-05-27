<?php
/** @var yii\web\View $this */
/** @var app\models\ContactForm $model */

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\captcha\Captcha;

$this->title = 'Контакты — FlowerSpace';
$this->params['breadcrumbs'][] = $this->title;
$this->params['meta_description'] = 'Контакты цветочного магазина FlowerSpace. Адрес, телефон, часы работы. Доставка цветов по городу.';
?>

<div class="contact-page">

    <!-- Заголовок -->
    <section class="text-center mb-5">
        <h1 style="font-weight: 800; font-size: 2.8rem; letter-spacing: -1px;">Свяжитесь с нами</h1>
        <p class="text-muted" style="font-size: 1.2rem;">Мы всегда рады помочь с выбором букета и ответить на ваши вопросы</p>
    </section>

    <!-- Карточки контактов -->
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100 text-center" style="border-radius: 20px; padding: 40px 20px;">
                <div style="width: 70px; height: 70px; background: linear-gradient(135deg, #FFE5ED, #FFF5F7); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-size: 1.8rem;">
                    <i class="fa-solid fa-phone"></i>
                </div>
                <h5 style="font-weight: 700;">Телефон</h5>
                <p class="mb-1"><a href="tel:+79991234567" style="color: #FF6B9D; text-decoration: none; font-weight: 600; font-size: 1.1rem;">+7 (999) 123-45-67</a></p>
                <p class="text-muted small">Ежедневно с 8:00 до 22:00</p>
                <a href="tel:+79991234567" class="btn btn-outline-custom btn-sm mt-2 rounded-pill">Позвонить</a>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100 text-center" style="border-radius: 20px; padding: 40px 20px;">
                <div style="width: 70px; height: 70px; background: linear-gradient(135deg, #FFE5ED, #FFF5F7); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-size: 1.8rem;">
                    <i class="fa-solid fa-comments"></i>
                </div>
                <h5 style="font-weight: 700;">Мессенджеры</h5>
                <p class="mb-1">
                    <a href="https://wa.me/79991234567" target="_blank" style="color: #25D366; text-decoration: none; font-weight: 600;">WhatsApp</a>
                </p>
                <p class="mb-1">
                    <a href="https://t.me/PureFlora" target="_blank" style="color: #0088cc; text-decoration: none; font-weight: 600;">Telegram</a>
                </p>
                <p class="text-muted small">Отвечаем в течение 15 минут</p>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100 text-center" style="border-radius: 20px; padding: 40px 20px;">
                <div style="width: 70px; height: 70px; background: linear-gradient(135deg, #FFE5ED, #FFF5F7); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-size: 1.8rem;">
                    <i class="fa-solid fa-location-dot"></i>
                </div>
                <h5 style="font-weight: 700;">Адрес</h5>
                <p class="mb-1 text-muted">г. Москва, ул. Цветочная, 15</p>
                <p class="text-muted small">м. Цветной бульвар, выход 3</p>
                <p class="text-muted small">Ежедневно 8:00–22:00</p>
            </div>
        </div>
    </div>

    <!-- Социальные сети -->
    <section class="text-center mb-5">
        <h3 style="font-weight: 700; margin-bottom: 25px;">Мы в социальных сетях</h3>
        <div class="d-flex justify-content-center gap-3">
            <a href="#" class="social-icon" style="background: linear-gradient(135deg, #833AB4, #E1306C); width: 55px; height: 55px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.5rem; text-decoration: none; transition: transform 0.3s;">
                <i class="fab fa-instagram"></i>
            </a>
            <a href="#" class="social-icon" style="background: #0088cc; width: 55px; height: 55px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.5rem; text-decoration: none; transition: transform 0.3s;">
                <i class="fab fa-telegram"></i>
            </a>
            <a href="#" class="social-icon" style="background: #25D366; width: 55px; height: 55px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.5rem; text-decoration: none; transition: transform 0.3s;">
                <i class="fab fa-whatsapp"></i>
            </a>
            <a href="#" class="social-icon" style="background: #0077FF; width: 55px; height: 55px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.5rem; text-decoration: none; transition: transform 0.3s;">
                <i class="fab fa-vk"></i>
            </a>
        </div>
    </section>

    <!-- Реквизиты -->
    <section class="mb-5">
        <div class="card border-0 shadow-sm" style="border-radius: 20px; padding: 40px;">
            <h3 style="font-weight: 700; margin-bottom: 25px;">Реквизиты</h3>
            <div class="row">
                <div class="col-md-6">
                    <table class="table table-borderless">
                        <tr><td class="text-muted" style="width: 180px;">ИП</td><td class="fw-bold">Иванова Анна Сергеевна</td></tr>
                        <tr><td class="text-muted">ИНН</td><td class="fw-bold">770123456789</td></tr>
                        <tr><td class="text-muted">ОГРНИП</td><td class="fw-bold">320774600123456</td></tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <table class="table table-borderless">
                        <tr><td class="text-muted" style="width: 180px;">Email</td><td class="fw-bold">hello@PureFlora.ru</td></tr>
                        <tr><td class="text-muted">Телефон</td><td class="fw-bold">+7 (999) 123-45-67</td></tr>
                        <tr><td class="text-muted">Режим работы</td><td class="fw-bold">Ежедневно 8:00–22:00</td></tr>
                    </table>
                </div>
            </div>
        </div>
    </section>

    <!-- Часы работы -->
    <section class="mb-5">
        <div class="card border-0 shadow-sm" style="border-radius: 20px; padding: 40px; background: linear-gradient(135deg, #1a1a2e, #2d1f3d); color: white;">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h3 style="font-weight: 700; margin-bottom: 15px;">График работы</h3>
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <div style="background: rgba(255,255,255,0.08); border-radius: 12px; padding: 15px;">
                                <small style="opacity: 0.7;">Пн — Пт</small>
                                <p class="mb-0 fw-bold">8:00 — 22:00</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div style="background: rgba(255,255,255,0.08); border-radius: 12px; padding: 15px;">
                                <small style="opacity: 0.7;">Сб — Вс</small>
                                <p class="mb-0 fw-bold">9:00 — 21:00</p>
                            </div>
                        </div>
                    </div>
                    <p class="mt-3 mb-0" style="opacity: 0.7;">Приём заказов через сайт — круглосуточно</p>
                </div>
                <div class="col-md-4 text-center">
                    <div style="font-size: 5rem; opacity: 0.3;"><i class="fa-regular fa-clock"></i></div>
                </div>
            </div>
        </div>
    </section>

</div>

<style>
.social-icon:hover {
    transform: translateY(-5px);
}

.contact-form .form-control:focus {
    border-color: #FF6B9D !important;
    box-shadow: 0 0 0 3px rgba(255,107,157,0.1) !important;
}

@media (max-width: 768px) {
    .about-hero {
        padding: 40px 20px;
    }
    
    h1 {
        font-size: 2rem !important;
    }
}
</style>
