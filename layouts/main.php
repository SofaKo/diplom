<?php

/** @var yii\web\View $this */
/** @var string $content */

use app\assets\AppAsset;
use app\widgets\Alert;
use yii\bootstrap5\Breadcrumbs;
use yii\bootstrap5\Html;
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;
use yii\helpers\Url;

AppAsset::register($this);

$this->registerCsrfMetaTags();
$this->registerMetaTag(['charset' => Yii::$app->charset], 'charset');
$this->registerMetaTag(['name' => 'viewport', 'content' => 'width=device-width, initial-scale=1, shrink-to-fit=no']);
$this->registerMetaTag(['name' => 'description', 'content' => $this->params['meta_description'] ?? 'Цветочный магазин с доставкой свежих цветов и букетов']);
$this->registerMetaTag(['name' => 'keywords', 'content' => $this->params['meta_keywords'] ?? 'цветы, букеты, доставка цветов, цветочный магазин']);
$this->registerLinkTag(['rel' => 'icon', 'type' => 'image/x-icon', 'href' => Yii::getAlias('@web/favicon.ico')]);
$this->registerJsFile('https://cdnjs.cloudflare.com/ajax/libs/jquery.inputmask/5.0.8/jquery.inputmask.min.js', [
    'depends' => [\yii\web\JqueryAsset::class]
]);
$this->registerCssFile('https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&display=swap');
$this->registerCssFile('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css');

$session = Yii::$app->session;
$cart = $session->get('cart', []);
$cartCount = count($cart);
$cartTotal = array_sum(array_map(function($item) {
    return $item['price'] * $item['quantity'];
}, $cart));

$clientId = $session->get('client_id');
$clientName = $session->get('client_name', 'Клиент');
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="h-100">
<head>
    <title><?= Html::encode($this->title) ?> | PureFlora</title>
    <?php $this->head() ?>
    <style>
        :root {
            --primary: #FF6B9D;
            --primary-dark: #E84D7D;
            --primary-light: #FFE5ED;
            --secondary: #FFA07A;
            --accent: #FFD700;
            --dark: #2C3E50;
            --darker: #1a1a2e;
            --light: #FFF5F7;
            --white: #FFFFFF;
            --gray: #95A5A6;
            --gray-light: #ECF0F1;
            --success: #2ECC71;
            --danger: #E74C3C;
            --shadow: 0 10px 30px rgba(0,0,0,0.08);
            --shadow-hover: 0 20px 40px rgba(0,0,0,0.12);
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            --header-height: 82px;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Montserrat', -apple-system, BlinkMacSystemFont, sans-serif;
            background: linear-gradient(135deg, #fef9f9 0%, #fff5f7 50%, #fef5f9 100%);
            color: var(--dark);
            line-height: 1.6;
            overflow-x: hidden;
            min-height: 100vh;
            padding-top: calc(var(--header-height) + 16px);
        }
        
        /* Анимированный градиентный фон */
        body::before {
            content: '';
            position: fixed;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle at 30% 50%, rgba(255,107,157,0.03) 0%, transparent 50%),
                        radial-gradient(circle at 70% 80%, rgba(255,160,122,0.03) 0%, transparent 50%),
                        radial-gradient(circle at 50% 20%, rgba(255,215,0,0.03) 0%, transparent 50%);
            animation: bgFloat 20s ease-in-out infinite;
            z-index: -1;
        }
        
        @keyframes bgFloat {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            33% { transform: translate(30px, -30px) rotate(1deg); }
            66% { transform: translate(-20px, 20px) rotate(-1deg); }
        }
        
        /* Навбар */
        .navbar {
            background: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            box-shadow: 0 2px 20px rgba(0,0,0,0.06);
            transition: var(--transition);
            padding: 15px 0;
        }
        
        .navbar.scrolled {
            box-shadow: var(--shadow-hover);
            padding: 10px 0;
        }
        
        .navbar-brand {
            display: inline-flex;
            align-items: center;
            font-size: 1.8rem;
            font-weight: 800;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: -0.5px;
            transition: var(--transition);
        }
        
        .navbar-brand:hover {
            transform: scale(1.05);
        }
        
        .navbar-brand .flower-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-right: 5px;
            animation: flowerPulse 2s ease-in-out infinite;
        }

        .navbar-brand .brand-text {
            display: inline-block;
        }

        .navbar-nav .nav-link {
            display: inline-flex;
            align-items: center;
        }

        .nav-icon,
        .footer-icon,
        .form-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .nav-icon {
            margin-right: 0.55rem;
            font-size: 0.95rem;
        }
        
        @keyframes flowerPulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1) rotate(5deg); }
        }
        
        .nav-link {
            font-weight: 500;
            color: var(--dark) !important;
            margin: 0 5px;
            padding: 10px 15px !important;
            border-radius: 25px;
            transition: var(--transition);
            position: relative;
        }
        
        .nav-link:hover {
            color: var(--primary) !important;
            background: var(--primary-light);
        }
        
        .nav-link.active {
            color: var(--primary) !important;
            background: var(--primary-light);
            font-weight: 600;
        }
        
        /* Кнопка корзины */
        .cart-btn {
            position: relative;
            background: var(--primary);
            color: white !important;
            border-radius: 25px !important;
            padding: 10px 20px !important;
            margin-left: 10px !important;
            transition: var(--transition);
            font-weight: 600;
        }
        
        .cart-btn:hover {
            background: var(--primary-dark) !important;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255,107,157,0.4);
            color: white !important;
        }
        
        .cart-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: var(--accent);
            color: var(--dark);
            border-radius: 50%;
            width: 22px;
            height: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: 700;
            border: 2px solid white;
            animation: badgePop 0.3s ease-out;
        }
        
        @keyframes badgePop {
            0% { transform: scale(0); }
            50% { transform: scale(1.2); }
            100% { transform: scale(1); }
        }
        
        /* Кнопка админки */
        .admin-btn {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white !important;
            border-radius: 25px !important;
            padding: 10px 20px !important;
            margin-left: 10px !important;
            font-weight: 600;
            transition: var(--transition);
        }
        
        .admin-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102,126,234,0.4);
            color: white !important;
        }
        
        /* Мобильное меню */
        .navbar-toggler {
            border: none;
            padding: 10px;
            border-radius: 10px;
            transition: var(--transition);
        }
        
        .navbar-toggler:focus {
            box-shadow: 0 0 0 3px rgba(255,107,157,0.3);
        }
        
        /* Главный контент */
        main {
            margin-top: 0;
            min-height: 0;
            flex: 1 0 auto;
            padding-bottom: 24px;
            animation: fadeInUp 0.6s ease-out;
        }

        main [style*="position: sticky"] {
            top: calc(var(--header-height) + 24px) !important;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Контейнер */
        .container-fluid {
            max-width: 1400px;
            padding: 0 15px;
        }
        
        /* Карточки */
        .card {
            border: none;
            border-radius: 20px;
            transition: var(--transition);
            overflow: hidden;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-hover);
        }
        
        /* Кнопки */
        .btn {
            border-radius: 25px;
            padding: 10px 25px;
            font-weight: 600;
            transition: var(--transition);
            border: none;
        }
        
        .btn-primary-custom {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            box-shadow: 0 5px 15px rgba(255,107,157,0.3);
        }
        
        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255,107,157,0.5);
            color: white;
        }
        
        .btn-outline-custom {
            background: transparent;
            border: 2px solid var(--primary);
            color: var(--primary);
        }
        
        .btn-outline-custom:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-2px);
        }
        
        /* Футер */
        footer {
            background: linear-gradient(135deg, var(--darker), var(--dark)) !important;
            color: white !important;
            margin-top: auto;
            position: relative;
            overflow: hidden;
            flex-shrink: 0;
        }
        
        footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--primary), var(--secondary), var(--accent));
        }
        
        footer h5 {
            color: var(--primary);
            font-weight: 700;
            margin-bottom: 20px;
            font-size: 1.2rem;
        }
        
        footer a {
            color: #bdc3c7;
            text-decoration: none;
            transition: var(--transition);
            display: inline-block;
        }
        
        footer a:hover {
            color: var(--primary);
            transform: translateX(5px);
        }
        
        footer .social-links a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255,255,255,0.1);
            margin: 0 5px;
            transition: var(--transition);
        }
        
        footer .social-links a:hover {
            background: var(--primary);
            transform: translateY(-3px);
        }
        
        /* Уведомления */
        .alert {
            border: none;
            border-radius: 15px;
            padding: 15px 20px;
            font-weight: 500;
            animation: slideDown 0.5s ease-out;
        }
        
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border-left: 4px solid var(--success);
        }
        
        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border-left: 4px solid var(--danger);
        }
        
        .alert-warning {
            background: #fff3cd;
            color: #856404;
            border-left: 4px solid var(--accent);
        }
        
        .alert-info {
            background: #d1ecf1;
            color: #0c5460;
            border-left: 4px solid #17a2b8;
        }
        
        /* Хлебные крошки */
        .breadcrumb {
            background: transparent;
            padding: 10px 0;
            margin-bottom: 20px;
        }
        
        .breadcrumb-item a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
        }
        
        .breadcrumb-item.active {
            color: var(--gray);
        }
        
        /* Скроллбар */
        ::-webkit-scrollbar {
            width: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: var(--light);
        }
        
        ::-webkit-scrollbar-thumb {
            background: var(--primary);
            border-radius: 10px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: var(--primary-dark);
        }
        
        /* Адаптивность */
        @media (max-width: 991.98px) {
            .navbar-collapse {
                background: white;
                border-radius: 20px;
                padding: 20px;
                box-shadow: var(--shadow);
                margin-top: 15px;
            }
            
            .nav-link {
                margin: 5px 0;
            }
            
            .cart-btn, .admin-btn {
                margin: 5px 0 !important;
                display: inline-block !important;
            }
            
            .navbar-brand {
                font-size: 1.4rem;
            }
            
            main {
                padding-bottom: 20px;
            }
            
            .container-fluid {
                padding: 0 15px;
            }
        }
        
        @media (max-width: 576px) {
            .navbar-brand {
                font-size: 1.2rem;
            }
            
            h1 {
                font-size: 1.8rem;
            }
            
            h2 {
                font-size: 1.5rem;
            }
        }
        
        /* Лоадер */
        .loading {
            position: relative;
        }
        
        .loading::after {
            content: '';
            position: absolute;
            inset: 0;
            background: rgba(255,255,255,0.8);
            backdrop-filter: blur(2px);
            border-radius: inherit;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        /* Анимация для кнопок */
        @keyframes ripple {
            0% { transform: scale(0); opacity: 1; }
            100% { transform: scale(4); opacity: 0; }
        }
        
        .btn-ripple {
            position: relative;
            overflow: hidden;
        }
        
        .btn-ripple::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255,255,255,0.5);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }
        
        .btn-ripple:active::after {
            width: 300px;
            height: 300px;
        }
    </style>
</head>
<body class="d-flex flex-column h-100">
<?php $this->beginBody() ?>

<header id="header">
    <?php
    NavBar::begin([
        'brandLabel' => '<span class="flower-icon"><i class="fa-solid fa-seedling"></i></span><span class="brand-text">PureFlora</span>',
        'brandUrl' => Yii::$app->homeUrl,
        'options' => [
            'class' => 'navbar navbar-expand-lg fixed-top',
            'id' => 'mainNav'
        ],
    ]);
    
    $menuItems = [
        ['label' => '<i class="fa-solid fa-house nav-icon"></i><span>Главная</span>', 'url' => ['/site/index']],
        ['label' => '<i class="fa-solid fa-shop nav-icon"></i><span>Каталог</span>', 'url' => ['/site/catalog']],
        ['label' => '<i class="fa-solid fa-book-open nav-icon"></i><span>О нас</span>', 'url' => ['/site/about']],
        ['label' => '<i class="fa-solid fa-phone nav-icon"></i><span>Контакты</span>', 'url' => ['/site/contact']],
    ];
    
    if ($clientId) {
        $menuItems[] = ['label' => '<i class="fa-solid fa-box nav-icon"></i><span>Мои заказы</span>', 'url' => ['/site/orders']];
        $menuItems[] = ['label' => '<i class="fa-solid fa-user nav-icon"></i><span>' . Html::encode($clientName) . '</span>', 'url' => ['/site/profile']];
        $menuItems[] = [
            'label' => '<i class="fa-solid fa-right-from-bracket nav-icon"></i><span>Выйти</span>',
            'url' => ['/client/logout'],
            'linkOptions' => ['class' => 'nav-link']
        ];
    } else {
        $menuItems[] = [
            'label' => '<i class="fa-solid fa-right-to-bracket nav-icon"></i><span>Войти</span>',
            'url' => ['/client/login'],
            'linkOptions' => ['class' => 'nav-link']
        ];
    }
    
if ($clientId) {
    $menuItems[] = [
        'label' => '<i class="fa-solid fa-bag-shopping nav-icon"></i><span>Корзина</span>' . ($cartCount > 0 ? '<span class="cart-badge">' . $cartCount . '</span>' : ''),
        'url' => ['/site/cart'],
        'linkOptions' => ['class' => 'nav-link cart-btn'],
        'encode' => false,
    ];
}
    
    if (!Yii::$app->user->isGuest) {
        $menuItems[] = [
            'label' => '<i class="fa-solid fa-gear nav-icon"></i><span>Админ-панель</span>',
            'url' => ['/admin/index'],
            'linkOptions' => ['class' => 'nav-link admin-btn'],
        ];
    }
    
    echo Nav::widget([
        'options' => ['class' => 'navbar-nav ms-auto align-items-lg-center'],
        'items' => $menuItems,
        'encodeLabels' => false,
    ]);
    
    NavBar::end();
    ?>
</header>

<main id="main" class="flex-shrink-0" role="main">
    <div class="container-fluid px-3 px-md-5">
        <?php if (!empty($this->params['breadcrumbs'])): ?>
            <nav aria-label="breadcrumb">
            <?= Breadcrumbs::widget([
    'homeLink' => [
        'label' => 'Главная',
        'url' => Yii::$app->homeUrl,
    ],
    'links' => $this->params['breadcrumbs'] ?? [],
    'options' => ['class' => 'breadcrumb'],
    'itemTemplate' => '<li class="breadcrumb-item">{link}</li>',
    'activeItemTemplate' => '<li class="breadcrumb-item active">{link}</li>',
]) ?>
            </nav>
        <?php endif ?>
        
        <?= Alert::widget() ?>
        
        <?= $content ?>
    </div>
</main>

<footer id="footer" class="mt-auto py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4 mb-4">
                <h5><i class="fa-solid fa-seedling footer-icon me-2"></i>PureFlora</h5>
                <p class="mb-3">Создаём прекрасные моменты с помощью свежих цветов. Доставка радости каждый день!</p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-telegram"></i></a>
                    <a href="#"><i class="fab fa-whatsapp"></i></a>
                    <a href="#"><i class="fab fa-vk"></i></a>
                </div>
            </div>
            
            <div class="col-lg-2 col-md-4 mb-4">
                <h5>Магазин</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="<?= Url::to(['site/catalog']) ?>">Каталог</a></li>
                    <li class="mb-2"><a href="<?= Url::to(['site/catalog', 'category' => 'bukety']) ?>">Букеты</a></li>
                    <li class="mb-2"><a href="<?= Url::to(['site/catalog', 'category' => 'cvety']) ?>">Цветы</a></li>
                </ul>
            </div>
            
            <div class="col-lg-2 col-md-4 mb-4">
                <h5>Клиентам</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="<?= Url::to(['client/login']) ?>">Личный кабинет</a></li>
                    <li class="mb-2"><a href="<?= Url::to(['site/orders']) ?>">История заказов</a></li>
                    <li class="mb-2"><a href="<?= Url::to(['site/delivery']) ?>">Доставка</a></li>
                                </ul>
            </div>
            
            <div class="col-lg-2 col-md-4 mb-4">
                <h5>О нас</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="<?= Url::to(['site/about']) ?>">О компании</a></li>
                    <li class="mb-2"><a href="<?= Url::to(['site/contact']) ?>">Контакты</a><span style="margin: 0 10px; color: rgba(255,255,255,0.3);">|</span>
                <a href="<?= Url::to(['admin/login']) ?>" style="color: rgba(255,255,255,0.2); font-size: 0.7rem; text-decoration: none;" title="Вход для персонала"><i class="fa-solid fa-gear"></i></a></li>
                </ul>
            </div>
            
            <div class="col-lg-2 mb-4">
                <h5>Контакты</h5>
                <p class="mb-2"><i class="fas fa-envelope me-2"></i> hello@PureFlora.ru</p>
                <p class="mb-2"><i class="fas fa-map-marker-alt me-2"></i> г. Москва, ул. Цветочная, 15</p>
                <p class="mb-0"><i class="fas fa-clock me-2"></i> Ежедневно 8:00-22:00</p>
            </div>
        </div>
        
        <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                <p class="mb-0">&copy; <?= date('Y') ?> PureFlora. Все права защищены.</p>
            </div>
            <div class="col-md-6 text-center text-md-end">
                <p class="mb-0">Сделано с <span style="color: var(--primary);"><i class="fa-solid fa-heart"></i></span> для вас</p>
            </div>
        </div>
    </div>
</footer>

<!-- Скрипт для анимации навбара при скролле -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const navbar = document.getElementById('mainNav');
    const root = document.documentElement;

    const syncLayoutMetrics = () => {
        root.style.setProperty('--header-height', `${navbar ? navbar.offsetHeight : 0}px`);
    };

    syncLayoutMetrics();
    window.addEventListener('resize', syncLayoutMetrics);

    if (navbar && 'ResizeObserver' in window) {
        const navbarObserver = new ResizeObserver(syncLayoutMetrics);
        navbarObserver.observe(navbar);
    }
    
    window.addEventListener('scroll', function() {
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });
    
    const currentUrl = window.location.pathname;
    document.querySelectorAll('.nav-link').forEach(link => {
        if (link.getAttribute('href') === currentUrl) {
            link.classList.add('active');
        }
    });
});
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('a[data-method="post"]').forEach(function(link) {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            
            var form = document.createElement('form');
            form.method = 'POST';
            form.action = this.href;
            
            // Добавляем CSRF токен
            var csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = '<?= Yii::$app->request->csrfParam ?>';
            csrfInput.value = '<?= Yii::$app->request->csrfToken ?>';
            form.appendChild(csrfInput);
            
            document.body.appendChild(form);
            form.submit();
        });
    });
});
</script>
<?php $this->endBody() ?>
<!-- Toast уведомление -->
<div id="toast" class="toast-notification">
    <div class="toast-content">
        <div class="toast-title" id="toastTitle">Успешно</div>
        <div class="toast-message" id="toastMessage">Товар добавлен в корзину</div>
    </div>
    <button class="toast-close" onclick="hideToast()">×</button>
</div>

<style>
.toast-notification {
    position: fixed;
    top: 100px;
    right: 30px;
    background: white;
    border-radius: 20px;
    padding: 18px 22px;
    display: flex;
    align-items: center;
    gap: 14px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.15);
    z-index: 9999;
    min-width: 320px;
    max-width: 420px;
    transform: translateX(120%);
    transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    border: 1px solid #f0f0f0;
}

.toast-notification.show {
    transform: translateX(0);
}

.toast-icon {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    font-weight: 700;
    flex-shrink: 0;
}

.toast-notification.success .toast-icon {
    background: #e6f9ee;
    color: #2ecc71;
}

.toast-notification.error .toast-icon {
    background: #fde8e8;
    color: #e74c3c;
}

.toast-notification.info .toast-icon {
    background: #eef2ff;
    color: #6C5CE7;
}

.toast-content {
    flex: 1;
}

.toast-title {
    font-weight: 700;
    font-size: 0.9rem;
    color: #1a1a2e;
    margin-bottom: 2px;
}

.toast-message {
    font-size: 0.85rem;
    color: #777;
    line-height: 1.3;
}

.toast-close {
    background: none;
    border: none;
    font-size: 1.2rem;
    color: #bbb;
    cursor: pointer;
    padding: 4px;
    border-radius: 50%;
    transition: all 0.2s;
    flex-shrink: 0;
}

.toast-close:hover {
    background: #f5f5f5;
    color: #333;
}

/* Прогресс-бар */
.toast-progress {
    position: absolute;
    bottom: 0;
    left: 0;
    height: 3px;
    background: #2ecc71;
    border-radius: 0 0 20px 20px;
    transition: width 0.1s linear;
}

.toast-notification.error .toast-progress {
    background: #e74c3c;
}

@media (max-width: 576px) {
    .toast-notification {
        left: 15px;
        right: 15px;
        top: 80px;
        min-width: auto;
        max-width: none;
    }
}
</style>

<script>
var toastTimer;

function showToast(message, type, title, duration) {
    type = type || 'success';
    title = title || 'Успешно';
    duration = duration || 3000;
    
    var toast = document.getElementById('toast');
    var titleEl = document.getElementById('toastTitle');
    var messageEl = document.getElementById('toastMessage');
    
    // Ищем иконку по классу, а не по id
    var icon = document.querySelector('#toast .toast-icon');
    
    if (!toast || !messageEl) {
        alert(message);
        return;
    }
    
    toast.className = 'toast-notification ' + type;
    
    if (icon) {
        if (type === 'success') icon.textContent = '✓';
        else if (type === 'error') icon.textContent = '✕';
        else icon.textContent = 'i';
    }
    
    if (titleEl) titleEl.textContent = title;
    messageEl.textContent = message;
    
    toast.classList.add('show');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(function() {
        hideToast();
    }, duration);
}

function hideToast() {
    var toast = document.getElementById('toast');
    toast.classList.remove('show');
    clearTimeout(toastTimer);
}
</script>
</body>
</html>
<?php $this->endPage() ?>
