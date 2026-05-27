<?php
/** @var yii\web\View $this */
use yii\helpers\Url;

$this->title = 'Бесплатная доставка цветов';
$this->params['meta_description'] = 'Бесплатная доставка цветов по городу без минимальной суммы заказа. Оплата наличными при получении. Доставка от 2 часов.';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="delivery-page">
    
    <!-- Hero -->
    <section class="delivery-hero" style="background: linear-gradient(135deg, #1a1a2e 0%, #2d1f3d 100%); border-radius: 30px; padding: 70px 60px; margin-bottom: 50px; color: white; text-align: center; position: relative; overflow: hidden;">
        <div class="hero-bg-icon">🚚</div>
        <span class="badge" style="background: rgba(46, 204, 113, 0.2); color: #2ecc71; padding: 10px 25px; border-radius: 50px; font-size: 0.9rem; margin-bottom: 20px; display: inline-block; border: 1px solid rgba(46,204,113,0.3);">
            <i class="fa-solid fa-check-circle me-2"></i>Наше преимущество
        </span>
        <h1 style="font-size: 3.5rem; font-weight: 800; margin-bottom: 15px; letter-spacing: -1px;">
            Доставка — <span style="color: #2ecc71;">всегда бесплатно</span>
        </h1>
        <p style="font-size: 1.3rem; opacity: 0.8; max-width: 650px; margin: 0 auto 30px;">
            Никаких минимальных сумм и скрытых условий. Просто выбираете букет, а мы привозим его бесплатно.
        </p>
        <div class="hero-features">
            <div class="hero-feature">
                <i class="fa-solid fa-check-circle" style="color: #2ecc71;"></i>
                <span>Без минимальной суммы</span>
            </div>
            <div class="hero-feature">
                <i class="fa-solid fa-check-circle" style="color: #2ecc71;"></i>
                <span>Доставка от 2 часов</span>
            </div>
            <div class="hero-feature">
                <i class="fa-solid fa-check-circle" style="color: #2ecc71;"></i>
                <span>Ежедневно 8:00–22:00</span>
            </div>
        </div>
    </section>

    <!-- Почему бесплатно -->
    <section class="mb-5">
        <h2 class="text-center mb-5" style="font-weight: 700; font-size: 2rem;">Почему доставка бесплатная?</h2>
        <div class="row g-4">
            <div class="col-md-6">
                <div class="info-card" style="background: white; border-radius: 20px; padding: 30px; border: 1px solid #f0f0f0;">
                    <div class="d-flex align-items-start gap-3">
                        <div style="width: 50px; height: 50px; background: #e6f9ee; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 1.3rem; color: #2ecc71; flex-shrink: 0;">
                            <i class="fa-solid fa-car"></i>
                        </div>
                        <div>
                            <h5 style="font-weight: 700;">Собственная служба доставки</h5>
                            <p class="text-muted mb-0">У нас свои курьеры, а не сторонние сервисы. Мы не переплачиваем посредникам, поэтому доставка для вас бесплатна.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="info-card" style="background: white; border-radius: 20px; padding: 30px; border: 1px solid #f0f0f0;">
                    <div class="d-flex align-items-start gap-3">
                        <div style="width: 50px; height: 50px; background: #eef2ff; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 1.3rem; color: #6C5CE7; flex-shrink: 0;">
                            <i class="fa-solid fa-route"></i>
                        </div>
                        <div>
                            <h5 style="font-weight: 700;">Оптимизированные маршруты</h5>
                            <p class="text-muted mb-0">Мы планируем доставку так, чтобы за один выезд доставить несколько заказов. Это снижает расходы и позволяет не брать плату с клиентов.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="info-card" style="background: white; border-radius: 20px; padding: 30px; border: 1px solid #f0f0f0;">
                    <div class="d-flex align-items-start gap-3">
                        <div style="width: 50px; height: 50px; background: #fff8e8; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 1.3rem; color: #f39c12; flex-shrink: 0;">
                            <i class="fa-solid fa-heart"></i>
                        </div>
                        <div>
                            <h5 style="font-weight: 700;">Забота о клиентах</h5>
                            <p class="text-muted mb-0">Мы хотим, чтобы вы заказывали цветы чаще. Бесплатная доставка — наша инвестиция в вашу лояльность и хорошее настроение.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="info-card" style="background: white; border-radius: 20px; padding: 30px; border: 1px solid #f0f0f0;">
                    <div class="d-flex align-items-start gap-3">
                        <div style="width: 50px; height: 50px; background: #fde8f0; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 1.3rem; color: #e84393; flex-shrink: 0;">
                            <i class="fa-solid fa-clock"></i>
                        </div>
                        <div>
                            <h5 style="font-weight: 700;">Быстрая доставка</h5>
                            <p class="text-muted mb-0">Среднее время доставки — 2 часа. Мы понимаем, что цветы нужны вовремя, поэтому работаем оперативно и без задержек.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Зоны доставки -->
    <section class="mb-5">
        <h2 class="text-center mb-4" style="font-weight: 700; font-size: 2rem;">Зоны доставки</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="delivery-card">
                    <div class="card-icon" style="background: #e6f9ee; color: #2ecc71;">
                        <i class="fa-solid fa-city"></i>
                    </div>
                    <h3>В пределах города</h3>
                    <div class="price-tag" style="color: #2ecc71;">Бесплатно</div>
                    <p class="text-muted">Без ограничений по сумме заказа</p>
                    <p class="delivery-time"><i class="fa-regular fa-clock me-2"></i>Доставка от 2 часов</p>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="delivery-card">
                    <div class="card-icon" style="background: #e6f9ee; color: #2ecc71;">
                        <i class="fa-solid fa-tree"></i>
                    </div>
                    <h3>Пригород (до 15 км)</h3>
                    <div class="price-tag" style="color: #2ecc71;">Бесплатно</div>
                    <p class="text-muted">При заказе от 3 000 ₽</p>
                    <p class="delivery-time"><i class="fa-regular fa-clock me-2"></i>Доставка от 3 часов</p>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="delivery-card">
                    <div class="card-icon" style="background: #fff8e8; color: #f39c12;">
                        <i class="fa-solid fa-clock"></i>
                    </div>
                    <h3>Срочная доставка</h3>
                    <div class="price-tag" style="color: #2ecc71;">Бесплатно</div>
                    <p class="text-muted">В пределах города — без доплаты</p>
                    <p class="delivery-time"><i class="fa-regular fa-clock me-2"></i>Доставка от 1 часа</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Как оформить -->
    <section class="mb-5">
        <div class="how-to-order" style="background: #fafafa; border-radius: 30px; padding: 60px;">
            <h2 class="text-center mb-5" style="font-weight: 700; font-size: 2rem;">Как оформить заказ</h2>
            <div class="row g-4">
                <div class="col-md-3 text-center">
                    <div class="step-circle" style="background: #eef2ff; width: 70px; height: 70px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px; font-size: 1.5rem; color: #6C5CE7; font-weight: 700;">1</div>
                    <h5 style="font-weight: 700;">Выберите букет</h5>
                    <p class="text-muted">В каталоге или соберите свой</p>
                </div>
                <div class="col-md-3 text-center">
                    <div class="step-circle" style="background: #fff8e8; width: 70px; height: 70px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px; font-size: 1.5rem; color: #f39c12; font-weight: 700;">2</div>
                    <h5 style="font-weight: 700;">Укажите адрес</h5>
                    <p class="text-muted">И удобное время доставки</p>
                </div>
                <div class="col-md-3 text-center">
                    <div class="step-circle" style="background: #fde8f0; width: 70px; height: 70px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px; font-size: 1.5rem; color: #e84393; font-weight: 700;">3</div>
                    <h5 style="font-weight: 700;">Подтвердите заказ</h5>
                    <p class="text-muted">Мы свяжемся для подтверждения</p>
                </div>
                <div class="col-md-3 text-center">
                    <div class="step-circle" style="background: #e6f9ee; width: 70px; height: 70px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px; font-size: 1.5rem; color: #2ecc71; font-weight: 700;">4</div>
                    <h5 style="font-weight: 700;">Оплатите при получении</h5>
                    <p class="text-muted">Наличными курьеру</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Оплата -->
    <section class="mb-5">
        <h2 class="text-center mb-4" style="font-weight: 700; font-size: 2rem;">Оплата</h2>
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="payment-card" style="background: white; border-radius: 20px; padding: 40px; text-align: center; border: 2px solid #e6f9ee;">
                    <div style="font-size: 3rem; margin-bottom: 15px; color: #2ecc71;">
                        <i class="fa-solid fa-money-bill-wave"></i>
                    </div>
                    <h4 style="font-weight: 700;">Наличными при получении</h4>
                    <p class="text-muted">
                        Оплатите заказ наличными курьеру, когда букет будет у вас в руках. 
                        Никаких предоплат, онлайн-платежей и скрытых комиссий.
                    </p>
                    <div class="payment-note" style="background: #f8f9fa; border-radius: 12px; padding: 15px; margin-top: 20px;">
                        <small class="text-muted">
                            <i class="fa-solid fa-info-circle me-1" style="color: #6C5CE7;"></i>
                            Пожалуйста, подготовьте сумму без сдачи или предупредите оператора о необходимости сдачи.
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Преимущества -->
    <section class="mb-5">
        <div class="benefits-banner" style="background: linear-gradient(135deg, #1a1a2e, #2d1f3d); border-radius: 30px; padding: 50px; color: white;">
            <h2 class="text-center mb-4" style="font-weight: 700; font-size: 2rem;">Почему выбирают нас</h2>
            <div class="row g-4">
                <div class="col-md-3 text-center">
                    <h5 style="font-weight: 700;">Бесплатная доставка</h5>
                    <p style="opacity: 0.7; font-size: 0.9rem;">Всегда и для всех</p>
                </div>
                <div class="col-md-3 text-center">
                    <h5 style="font-weight: 700;">Фото перед отправкой</h5>
                    <p style="opacity: 0.7; font-size: 0.9rem;">Вы видите, что получаете</p>
                </div>
                <div class="col-md-3 text-center">
                    <h5 style="font-weight: 700;">Оплата при получении</h5>
                    <p style="opacity: 0.7; font-size: 0.9rem;">Никаких предоплат</p>
                </div>
                <div class="col-md-3 text-center">
                    <h5 style="font-weight: 700;">Гарантия свежести</h5>
                    <p style="opacity: 0.7; font-size: 0.9rem;">Или вернём деньги</p>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ -->
    <section class="mb-5">
        <h2 class="text-center mb-4" style="font-weight: 700; font-size: 2rem;">Частые вопросы</h2>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                
                <div class="faq-item">
                    <h5><i class="fa-regular fa-circle-question me-2" style="color: #FF6B9D;"></i>Точно бесплатно? Без подвоха?</h5>
                    <p>Да, доставка в пределах города абсолютно бесплатна при любой сумме заказа. Никаких скрытых условий и минимальных сумм.</p>
                </div>
                
                <div class="faq-item">
                    <h5><i class="fa-regular fa-circle-question me-2" style="color: #FF6B9D;"></i>Можно ли изменить адрес доставки?</h5>
                    <p>Да, позвоните нам или напишите до передачи заказа курьеру. Если курьер уже в пути — изменение адреса может повлиять на время доставки.</p>
                </div>
                
                <div class="faq-item">
                    <h5><i class="fa-regular fa-circle-question me-2" style="color: #FF6B9D;"></i>Что если получателя нет на месте?</h5>
                    <p>Курьер свяжется с получателем по телефону. Если не удалось связаться — вернём букет в магазин и свяжемся с вами.</p>
                </div>
                
                <div class="faq-item">
                    <h5><i class="fa-regular fa-circle-question me-2" style="color: #FF6B9D;"></i>Доставляете в выходные и праздники?</h5>
                    <p>Да, мы работаем ежедневно с 8:00 до 22:00, включая выходные и праздничные дни.</p>
                </div>
                
                <div class="faq-item">
                    <h5><i class="fa-regular fa-circle-question me-2" style="color: #FF6B9D;"></i>Как быстро доставят букет?</h5>
                    <p>Среднее время доставки — 2 часа. При срочной доставке — от 1 часа. Точное время зависит от загруженности и адреса.</p>
                </div>

            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="text-center py-5" style="background: linear-gradient(135deg, #2ecc71, #27ae60); border-radius: 30px; color: white;">
        <h2 style="font-weight: 700; font-size: 2rem; margin-bottom: 10px;">Доставка всегда бесплатно</h2>
        <p style="font-size: 1.2rem; opacity: 0.9; margin-bottom: 25px;">Выберите букет, а мы привезём его бесплатно!</p>
        <a href="<?= Url::to(['site/catalog']) ?>" class="btn btn-light btn-lg" style="border-radius: 50px; padding: 16px 40px; font-weight: 700; color: #27ae60;">
            <i class="fa-solid fa-shop me-2"></i>Выбрать букет
        </a>
    </section>

</div>

<style>
.delivery-hero .hero-bg-icon {
    position: absolute;
    right: -30px;
    top: -30px;
    font-size: 15rem;
    opacity: 0.05;
    pointer-events: none;
}

.hero-features {
    display: flex;
    justify-content: center;
    gap: 25px;
    flex-wrap: wrap;
}

.hero-feature {
    display: flex;
    align-items: center;
    gap: 8px;
    font-weight: 600;
    font-size: 1rem;
}

.delivery-card {
    background: white;
    border-radius: 20px;
    padding: 30px;
    text-align: center;
    border: 2px solid #e6f9ee;
    height: 100%;
    transition: all 0.3s;
}

.delivery-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 40px rgba(0,0,0,0.08);
}

.card-icon {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 15px;
    font-size: 1.5rem;
}

.delivery-card h3 {
    font-weight: 700;
    font-size: 1.1rem;
    margin-bottom: 10px;
}

.price-tag {
    font-size: 1.4rem;
    font-weight: 800;
    margin-bottom: 10px;
}

.delivery-card p {
    margin-bottom: 5px;
    font-size: 0.9rem;
}

.delivery-time {
    margin-top: 15px !important;
    padding-top: 15px;
    border-top: 1px solid #f0f0f0;
    color: #888;
}

.info-card {
    transition: all 0.3s;
    height: 100%;
}

.info-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.06);
}

.faq-item {
    background: white;
    border-radius: 16px;
    padding: 20px 25px;
    margin-bottom: 12px;
    border: 1px solid #f0f0f0;
}

.faq-item h5 {
    font-weight: 700;
    margin-bottom: 8px;
    font-size: 1rem;
}

.faq-item p {
    color: #777;
    margin: 0;
    font-size: 0.9rem;
    line-height: 1.6;
}

.payment-card {
    transition: all 0.3s;
}

.payment-card:hover {
    box-shadow: 0 15px 40px rgba(0,0,0,0.08);
    transform: translateY(-3px);
}

@media (max-width: 768px) {
    .delivery-hero h1 {
        font-size: 2rem;
    }
    
    .delivery-hero {
        padding: 40px 20px;
    }
    
    .hero-features {
        flex-direction: column;
        align-items: center;
        gap: 10px;
    }
}
</style>