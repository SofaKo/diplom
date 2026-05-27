<?php

/** @var yii\web\View $this */
/** @var string $content */

use app\assets\AppAsset;
use yii\bootstrap5\Html;
use yii\helpers\Url;

AppAsset::register($this);
$this->registerCssFile('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css');
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?= Html::csrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?> | Админ-панель FlowerShop</title>
    <?php $this->head() ?>
    <style>
        :root {
            --admin-primary: #6C5CE7;
            --admin-dark: #2C3E50;
            --admin-light: #F8F9FA;
        }
        
        body {
            font-family: 'Montserrat', sans-serif;
            background: #F1F2F6;
        }
        
        .admin-sidebar {
            background: var(--admin-dark);
            min-height: 100vh;
            padding: 20px;
            color: white;
        }
        
        .admin-sidebar h4 {
            color: #A29BFE;
            margin-bottom: 30px;
        }

        .admin-sidebar .brand-title,
        .admin-sidebar .nav-link {
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .admin-sidebar .brand-title i,
        .admin-sidebar .nav-link i {
            width: 18px;
            text-align: center;
        }
        
        .admin-sidebar .nav-link {
            color: #BDC3C7 !important;
            padding: 12px 15px;
            border-radius: 10px;
            margin: 5px 0;
            transition: all 0.3s;
        }
        
        .admin-sidebar .nav-link:hover,
        .admin-sidebar .nav-link.active {
            background: rgba(108, 92, 231, 0.2);
            color: white !important;
        }
        
        .admin-header {
            background: white;
            padding: 15px 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 30px;
            border-radius: 15px;
        }
        
        .admin-content {
            padding: 20px 30px;
        }
    </style>
</head>
<body>
<?php $this->beginBody() ?>

<div class="container-fluid">
    <div class="row">
        <!-- Сайдбар -->
        <div class="col-md-2 admin-sidebar">
            <h4 class="brand-title"><i class="fa-solid fa-seedling"></i><span>Админ-панель</span></h4>
            <nav class="nav flex-column">
                <a href="<?= Url::to(['admin/index']) ?>" class="nav-link <?= Yii::$app->controller->action->id == 'index' ? 'active' : '' ?>">
                    <i class="fa-solid fa-chart-line"></i><span>Дашборд</span>
                </a>
                <a href="<?= Url::to(['order/index']) ?>" class="nav-link">
                    <i class="fa-solid fa-box"></i><span>Заказы</span>
                </a>
                <a href="<?= Url::to(['product/index']) ?>" class="nav-link">
                    <i class="fa-solid fa-seedling"></i><span>Товары</span>
                </a>
                <a href="<?= Url::to(['category/index']) ?>" class="nav-link">
                    <i class="fa-regular fa-folder"></i><span>Категории</span>
                </a>
                <a href="<?= Url::to(['promo-code/index']) ?>" class="nav-link">
                    <i class="fa-solid fa-ticket"></i><span>Промокоды</span>
                </a>
                <hr style="border-color: rgba(255,255,255,0.2);">
                <a href="<?= Url::to(['admin/logout']) ?>" class="nav-link text-danger" data-method="post">
                    <i class="fa-solid fa-right-from-bracket"></i><span>Выйти</span>
                </a>
                <a href="<?= Url::to(['site/index']) ?>" class="nav-link">
                    <i class="fa-solid fa-house"></i><span>На сайт</span>
                </a>
            </nav>
        </div>
        
        <!-- Контент -->
        <div class="col-md-10">
            <div class="admin-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><?= Html::encode($this->title) ?></h5>
                <div>
                    <?= Yii::$app->user->identity->username ?? 'Гость' ?>
                    (<?= Yii::$app->user->identity->getRoleLabel() ?? '' ?>)
                </div>
            </div>
            
            <div class="admin-content">
                <?= $content ?>
            </div>
        </div>
    </div>
</div>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
