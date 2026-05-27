<?php
/** @var yii\web\View $this */
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'FlowerSpace — доставка цветов';
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <div class="hero-tag">Доставка от 2 часов</div>
        <h1 class="hero-title">Цветы, которые<br>говорят за вас</h1>
        <p class="hero-text">Авторские букеты из свежих цветов с доставкой по городу.<br>Создаём настроение с 2020 года.</p>
        <div class="hero-buttons">
            <a href="<?= Url::to(['site/catalog']) ?>" class="btn-hero-primary">Смотреть каталог</a>
            <a href="<?= Url::to(['site/catalog', 'category' => 'bukety']) ?>" class="btn-hero-secondary">Готовые букеты</a>
        </div>
    </div>
    <div class="hero-stats">
        <div class="hero-stat">
            <span class="hero-stat-number">5000+</span>
            <span class="hero-stat-label">доставленных букетов</span>
        </div>
        <div class="hero-stat">
            <span class="hero-stat-number">2 часа</span>
            <span class="hero-stat-label">среднее время доставки</span>
        </div>
        <div class="hero-stat">
            <span class="hero-stat-number">98%</span>
            <span class="hero-stat-label">довольных клиентов</span>
        </div>
    </div>
</section>

<!-- Категории -->
<section class="categories-section">
    <div class="section-header">
        <h2 class="section-title">Выберите повод</h2>
        <p class="section-subtitle">Букеты для любого случая — от романтического свидания до деловой встречи</p>
    </div>
    <div class="categories-grid">
        <?php foreach ($categories as $category): ?>
        <a href="<?= Url::to(['site/catalog', 'category' => $category->slug]) ?>" class="category-card">
            <div class="category-icon">
                <?php if ($category->image): ?>
                    <img src="<?= $category->image ?>" alt="<?= Html::encode($category->name) ?>">
                <?php else: ?>
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path d="M12 2C8 2 4 6 4 10c0 4 4 9 8 13s8-9 8-13c0-4-4-8-8-8z"/>
                        <circle cx="12" cy="10" r="3"/>
                    </svg>
                <?php endif; ?>
            </div>
            <h3 class="category-name"><?= Html::encode($category->name) ?></h3>
            <span class="category-arrow">→</span>
        </a>
        <?php endforeach; ?>
    </div>
</section>

<!-- Популярные букеты -->
<?php if (!empty($popularProducts)): ?>
<section class="products-section">
    <div class="section-header">
        <h2 class="section-title">Популярные букеты</h2>
        <p class="section-subtitle">То, что выбирают чаще всего</p>
        <a href="<?= Url::to(['site/catalog']) ?>" class="section-link">Смотреть все →</a>
    </div>
    <div class="products-grid">
        <?php foreach ($popularProducts as $product): ?>
            <?= $this->render('_product_card', ['product' => $product]) ?>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- Баннер-акция -->
<section class="banner-section">
    <div class="banner-content">
        <div class="banner-badge">Акция</div>
        <h2 class="banner-title">Первый заказ со скидкой 10%</h2>
        <p class="banner-text">Используйте промокод <strong>WELCOME10</strong> при оформлении первого заказа</p>
        <a href="<?= Url::to(['site/catalog']) ?>" class="btn-banner">Выбрать букет</a>
    </div>
    <div class="banner-decoration">
        <div class="banner-circle"></div>
        <div class="banner-circle small"></div>
    </div>
</section>

<!-- Новинки -->
<?php if (!empty($newProducts)): ?>
<section class="products-section">
    <div class="section-header">
        <h2 class="section-title">Новинки</h2>
        <p class="section-subtitle">Свежие идеи букетов</p>
        <a href="<?= Url::to(['site/catalog', 'sort' => 'newest']) ?>" class="section-link">Все новинки →</a>
    </div>
    <div class="products-grid">
        <?php foreach ($newProducts as $product): ?>
            <?= $this->render('_product_card', ['product' => $product]) ?>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- Как заказать -->
<section class="how-to-section">
    <div class="section-header">
        <h2 class="section-title">Как заказать</h2>
        <p class="section-subtitle">4 простых шага до идеального букета</p>
    </div>
    <div class="steps-grid">
        <div class="step-card">
            <div class="step-number">01</div>
            <h3 class="step-title">Выберите букет</h3>
            <p class="step-text">В каталоге или соберите свой</p>
        </div>
        <div class="step-card">
            <div class="step-number">02</div>
            <h3 class="step-title">Укажите адрес</h3>
            <p class="step-text">И удобное время доставки</p>
        </div>
        <div class="step-card">
            <div class="step-number">03</div>
            <h3 class="step-title">Оплатите наличными</h3>
            <p class="step-text">При получении букета</p>
        </div>
        <div class="step-card">
            <div class="step-number">04</div>
            <h3 class="step-title">Получите букет</h3>
            <p class="step-text">И дарите радость близким</p>
        </div>
    </div>
</section>

<!-- Отзывы -->
<section class="reviews-section">
    <div class="section-header">
        <h2 class="section-title">Отзывы клиентов</h2>
        <p class="section-subtitle">Что говорят о нас наши клиенты</p>
    </div>
    <div class="reviews-grid">
        <?php if (!empty($reviews)): ?>
            <?php foreach ($reviews as $review): ?>
            <?php $client = $review->client; ?>
            <div class="review-card">
                <div class="review-stars">
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <i class="fa-<?= $i <= $review->rating ? 'solid' : 'regular' ?> fa-star"></i>
                    <?php endfor; ?>
                </div>
                <p class="review-text"><?= Html::encode($review->text ?: 'Без комментария') ?></p>
                <div class="review-author">
                    <?= Html::encode($client ? $client->full_name : 'Клиент') ?>
                </div>
                <div class="review-date"><?= date('d.m.Y', $review->created_at) ?></div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="review-card">
                <div class="review-stars">
                    <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                </div>
                <p class="review-text">Заказывала букет на день рождения мамы. Доставили вовремя, цветы свежайшие, упаковка красивая. Мама в восторге!</p>
                <p class="review-author">Анна К.</p>
            </div>
            <div class="review-card">
                <div class="review-stars">
                    <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                </div>
                <p class="review-text">Лучший цветочный в городе. Всегда свежие цветы, удобный сайт, быстрая доставка. Заказываю уже третий раз.</p>
                <p class="review-author">Михаил Д.</p>
            </div>
            <div class="review-card">
                <div class="review-stars">
                    <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                </div>
                <p class="review-text">Собрали букет по фото, который я отправила. Получилось даже лучше оригинала. Спасибо за профессионализм!</p>
                <p class="review-author">Елена В.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<style>
/* ===== Hero Section ===== */
.hero-section {
    position: relative;
    background: linear-gradient(135deg, #1a1a2e 0%, #2d1f3d 50%, #1a1a2e 100%);
    border-radius: 30px;
    padding: 80px 60px;
    margin-bottom: 60px;
    overflow: hidden;
    min-height: 500px;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.hero-overlay {
    position: absolute;
    top: -50%;
    right: -20%;
    width: 600px;
    height: 600px;
    background: radial-gradient(circle, rgba(255,107,157,0.15) 0%, transparent 70%);
    border-radius: 50%;
    animation: float 20s ease-in-out infinite;
}

.hero-content {
    position: relative;
    z-index: 1;
    max-width: 650px;
}

.hero-tag {
    display: inline-block;
    background: rgba(255,107,157,0.15);
    color: #FF6B9D;
    padding: 8px 20px;
    border-radius: 50px;
    font-size: 0.9rem;
    font-weight: 500;
    margin-bottom: 25px;
    border: 1px solid rgba(255,107,157,0.3);
}

.hero-title {
    font-size: 4rem;
    font-weight: 800;
    color: white;
    line-height: 1.2;
    margin-bottom: 20px;
    letter-spacing: -1px;
}

.hero-text {
    font-size: 1.2rem;
    color: rgba(255,255,255,0.7);
    line-height: 1.6;
    margin-bottom: 35px;
}

.hero-buttons {
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
}
.review-date {
    font-size: 0.8rem;
    color: #aaa;
    margin-top: 4px;
}
.btn-hero-primary {
    display: inline-block;
    background: linear-gradient(135deg, #FF6B9D, #E84D7D);
    color: white;
    padding: 16px 35px;
    border-radius: 50px;
    font-weight: 600;
    font-size: 1.05rem;
    text-decoration: none;
    transition: all 0.3s;
    box-shadow: 0 10px 30px rgba(255,107,157,0.3);
}

.btn-hero-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 15px 40px rgba(255,107,157,0.4);
    color: white;
}

.btn-hero-secondary {
    display: inline-block;
    background: rgba(255,255,255,0.1);
    color: white;
    padding: 16px 35px;
    border-radius: 50px;
    font-weight: 600;
    font-size: 1.05rem;
    text-decoration: none;
    transition: all 0.3s;
    border: 1px solid rgba(255,255,255,0.2);
}

.btn-hero-secondary:hover {
    background: rgba(255,255,255,0.2);
    color: white;
}

.hero-stats {
    display: flex;
    gap: 40px;
    margin-top: 50px;
    position: relative;
    z-index: 1;
}

.hero-stat {
    text-align: center;
}

.hero-stat-number {
    display: block;
    font-size: 1.8rem;
    font-weight: 700;
    color: #FF6B9D;
}

.hero-stat-label {
    display: block;
    font-size: 0.85rem;
    color: rgba(255,255,255,0.5);
    margin-top: 5px;
}

/* ===== Sections ===== */
.section-header {
    text-align: center;
    margin-bottom: 40px;
}

.section-title {
    font-size: 2.5rem;
    font-weight: 700;
    color: #1a1a2e;
    margin-bottom: 10px;
    letter-spacing: -0.5px;
}

.section-subtitle {
    font-size: 1.1rem;
    color: #888;
    margin-bottom: 0;
}

.section-link {
    display: inline-block;
    color: #FF6B9D;
    font-weight: 600;
    text-decoration: none;
    margin-top: 10px;
    transition: all 0.3s;
}

.section-link:hover {
    color: #E84D7D;
    transform: translateX(5px);
}

/* ===== Categories ===== */
.categories-section {
    margin-bottom: 60px;
}

.categories-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 15px;
}

.category-card {
    background: white;
    border-radius: 20px;
    padding: 25px 20px;
    text-decoration: none;
    text-align: center;
    transition: all 0.3s;
    border: 1px solid #f0f0f0;
    position: relative;
    overflow: hidden;
}

.category-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 40px rgba(0,0,0,0.08);
    border-color: #FF6B9D;
}

.category-icon {
    width: 70px;
    height: 70px;
    background: linear-gradient(135deg, #FFF5F7, #FFE5ED);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 15px;
    color: #FF6B9D;
}

.category-icon img {
    width: 45px;
    height: 45px;
    object-fit: cover;
    border-radius: 50%;
}

.category-name {
    font-size: 1rem;
    font-weight: 600;
    color: #1a1a2e;
    margin: 0;
}

.category-arrow {
    position: absolute;
    right: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #ddd;
    font-size: 1.2rem;
    opacity: 0;
    transition: all 0.3s;
}

.category-card:hover .category-arrow {
    opacity: 1;
    color: #FF6B9D;
}

/* ===== Products Grid ===== */
.products-section {
    margin-bottom: 60px;
}

.products-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 25px;
}

/* ===== Banner ===== */
.banner-section {
    background: linear-gradient(135deg, #FFF5F7, #FFE5ED);
    border-radius: 30px;
    padding: 60px;
    margin-bottom: 60px;
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.banner-content {
    max-width: 500px;
    position: relative;
    z-index: 1;
}

.banner-badge {
    display: inline-block;
    background: #FF6B9D;
    color: white;
    padding: 6px 18px;
    border-radius: 50px;
    font-size: 0.85rem;
    font-weight: 600;
    margin-bottom: 15px;
}

.banner-title {
    font-size: 2.2rem;
    font-weight: 700;
    color: #1a1a2e;
    margin-bottom: 15px;
}

.banner-text {
    font-size: 1.1rem;
    color: #666;
    margin-bottom: 25px;
}

.banner-text strong {
    color: #FF6B9D;
    font-weight: 700;
}

.btn-banner {
    display: inline-block;
    background: #1a1a2e;
    color: white;
    padding: 14px 30px;
    border-radius: 50px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s;
}

.btn-banner:hover {
    background: #2d1f3d;
    color: white;
    transform: translateY(-2px);
}

.banner-decoration {
    position: relative;
}

.banner-circle {
    width: 200px;
    height: 200px;
    border-radius: 50%;
    background: linear-gradient(135deg, rgba(255,107,157,0.3), rgba(255,160,122,0.3));
    animation: float 8s ease-in-out infinite;
}

.banner-circle.small {
    width: 100px;
    height: 100px;
    position: absolute;
    top: -30px;
    right: -30px;
    animation-delay: 2s;
}

/* ===== Steps ===== */
.how-to-section {
    margin-bottom: 60px;
}

.steps-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 25px;
}

.step-card {
    background: white;
    border-radius: 20px;
    padding: 30px 25px;
    text-align: center;
    border: 1px solid #f0f0f0;
    transition: all 0.3s;
}

.step-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 40px rgba(0,0,0,0.06);
}

.step-number {
    font-size: 2.5rem;
    font-weight: 800;
    color: #FF6B9D;
    opacity: 0.3;
    margin-bottom: 15px;
}

.step-title {
    font-size: 1.1rem;
    font-weight: 600;
    color: #1a1a2e;
    margin-bottom: 8px;
}

.step-text {
    color: #888;
    font-size: 0.9rem;
    margin: 0;
}

/* ===== Reviews ===== */
.reviews-section {
    margin-bottom: 60px;
}

.reviews-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 25px;
}

.review-card {
    background: white;
    border-radius: 20px;
    padding: 30px;
    border: 1px solid #f0f0f0;
}

.review-stars {
    color: #FFD700;
    font-size: 1.1rem;
    margin-bottom: 15px;
}

.review-text {
    color: #555;
    line-height: 1.6;
    font-size: 0.95rem;
    margin-bottom: 15px;
}

.review-author {
    font-weight: 600;
    color: #1a1a2e;
    margin: 0;
}

/* ===== Animations ===== */
@keyframes float {
    0%, 100% { transform: translateY(0) rotate(0deg); }
    33% { transform: translateY(-20px) rotate(5deg); }
    66% { transform: translateY(10px) rotate(-3deg); }
}

/* ===== Responsive ===== */
@media (max-width: 991px) {
    .hero-section {
        padding: 50px 30px;
        min-height: auto;
    }
    
    .hero-title {
        font-size: 2.8rem;
    }
    
    .hero-stats {
        flex-wrap: wrap;
        gap: 20px;
    }
    
    .banner-section {
        flex-direction: column;
        text-align: center;
        padding: 40px 30px;
    }
    
    .banner-decoration {
        margin-top: 30px;
    }
    
    .steps-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .reviews-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 768px) {
    .hero-title {
        font-size: 2rem;
    }
    
    .hero-text {
        font-size: 1rem;
    }
    
    .hero-buttons {
        flex-direction: column;
    }
    
    .section-title {
        font-size: 1.8rem;
    }
    
    .categories-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .products-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .steps-grid {
        grid-template-columns: 1fr 1fr;
    }
}
</style>
