<?php
/** @var yii\web\View $this */
use yii\helpers\Url;

$this->title = 'О нас — FlowerSpace';
$this->params['meta_description'] = 'Цветочный магазин FlowerSpace — свежие цветы с доставкой по городу. Создаём авторские букеты с 2020 года. Более 5000 довольных клиентов.';
$this->params['meta_keywords'] = 'о нас, цветочный магазин, доставка цветов, букеты';
?>

<div class="about-page">
    
    <!-- Hero -->
    <section class="about-hero" style="background: linear-gradient(135deg, #1a1a2e 0%, #2d1f3d 100%); border-radius: 30px; padding: 80px 60px; margin-bottom: 60px; color: white; text-align: center;">
        <span class="badge" style="background: rgba(255,107,157,0.2); color: #FF6B9D; padding: 10px 25px; border-radius: 50px; font-size: 0.9rem; margin-bottom: 20px; display: inline-block;">С 2020 года</span>
        <h1 style="font-size: 3.5rem; font-weight: 800; margin-bottom: 20px; letter-spacing: -1px;">
            FlowerSpace — <span style="color: #FF6B9D;">больше,</span><br>чем просто цветы
        </h1>
        <p style="font-size: 1.2rem; opacity: 0.8; max-width: 700px; margin: 0 auto;">
            Мы создаём эмоции и превращаем букеты в искусство. Каждый наш букет — это история, рассказанная языком цветов.
        </p>
    </section>

    <!-- Миссия и цифры -->
    <section class="row g-4 mb-5">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 25px; padding: 40px;">
                <h3 style="font-weight: 700; margin-bottom: 20px;">Наша миссия</h3>
                <p style="font-size: 1.1rem; color: #555; line-height: 1.8;">
                    Мы верим, что цветы — это универсальный язык любви, благодарности и заботы. 
                    Наша миссия — сделать этот язык доступным каждому. Мы работаем напрямую с 
                    плантациями Голландии, Эквадора и Кении, чтобы доставлять вам только самые 
                    свежие и качественные цветы по честным ценам.
                </p>
                <p style="font-size: 1.1rem; color: #555; line-height: 1.8;">
                    Каждый букет собирается вручную профессиональными флористами с учётом 
                    сезонности, сочетаемости оттенков и ваших пожеланий. Мы не используем 
                    искусственные красители и консерванты — только природная красота.
                </p>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="row g-4">
                <div class="col-6">
                    <div class="card border-0 shadow-sm text-center" style="border-radius: 20px; padding: 30px 20px; background: linear-gradient(135deg, #FFF5F7, #fff);">
                        <div style="font-size: 3rem; margin-bottom: 10px;"><i class="fa-solid fa-leaf"></i></div>
                        <h2 style="font-weight: 800; color: #FF6B9D;">5000+</h2>
                        <p class="text-muted mb-0">доставленных букетов</p>
                    </div>
                </div>
                <div class="col-6">
                    <div class="card border-0 shadow-sm text-center" style="border-radius: 20px; padding: 30px 20px; background: linear-gradient(135deg, #FFF5F7, #fff);">
                        <div style="font-size: 3rem; margin-bottom: 10px;"><i class="fa-solid fa-star"></i></div>
                        <h2 style="font-weight: 800; color: #FF6B9D;">4.9/5</h2>
                        <p class="text-muted mb-0">средняя оценка клиентов</p>
                    </div>
                </div>
                <div class="col-6">
                    <div class="card border-0 shadow-sm text-center" style="border-radius: 20px; padding: 30px 20px; background: linear-gradient(135deg, #FFF5F7, #fff);">
                        <div style="font-size: 3rem; margin-bottom: 10px;"><i class="fa-solid fa-truck"></i></div>
                        <h2 style="font-weight: 800; color: #FF6B9D;">2 часа</h2>
                        <p class="text-muted mb-0">среднее время доставки</p>
                    </div>
                </div>
                <div class="col-6">
                    <div class="card border-0 shadow-sm text-center" style="border-radius: 20px; padding: 30px 20px; background: linear-gradient(135deg, #FFF5F7, #fff);">
                        <div style="font-size: 3rem; margin-bottom: 10px;"><i class="fa-solid fa-earth-europe"></i></div>
                        <h2 style="font-weight: 800; color: #FF6B9D;">3 страны</h2>
                        <p class="text-muted mb-0">прямые поставки цветов</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Как мы работаем -->
    <section class="mb-5">
        <h2 class="text-center mb-5" style="font-weight: 700; font-size: 2.5rem;">Путь букета к вам</h2>
        <div class="row g-4">
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100" style="border-radius: 20px; padding: 30px; text-align: center;">
                    <div style="width: 60px; height: 60px; background: #FFE5ED; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-size: 1.5rem; color: #FF6B9D; font-weight: 700;">1</div>
                    <h5 style="font-weight: 700;">Поставка с плантаций</h5>
                    <p class="text-muted">Цветы срезаются на плантациях Голландии, Эквадора и Кении и доставляются к нам авиатранспортом в течение 48 часов.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100" style="border-radius: 20px; padding: 30px; text-align: center;">
                    <div style="width: 60px; height: 60px; background: #FFE5ED; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-size: 1.5rem; color: #FF6B9D; font-weight: 700;">2</div>
                    <h5 style="font-weight: 700;">Контроль качества</h5>
                    <p class="text-muted">Каждый цветок проходит строгий отбор. Мы проверяем свежесть, цвет и стойкость. Некачественные цветы отбраковываются.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100" style="border-radius: 20px; padding: 30px; text-align: center;">
                    <div style="width: 60px; height: 60px; background: #FFE5ED; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-size: 1.5rem; color: #FF6B9D; font-weight: 700;">3</div>
                    <h5 style="font-weight: 700;">Сборка букета</h5>
                    <p class="text-muted">Опытные флористы собирают букет вручную, учитывая ваши пожелания. Используем только натуральные материалы для упаковки.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100" style="border-radius: 20px; padding: 30px; text-align: center;">
                    <div style="width: 60px; height: 60px; background: #FFE5ED; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-size: 1.5rem; color: #FF6B9D; font-weight: 700;">4</div>
                    <h5 style="font-weight: 700;">Доставка</h5>
                    <p class="text-muted">Бережно доставляем букет по указанному адресу в течение 2 часов. Курьер предварительно звонит для подтверждения.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Преимущества -->
    <section class="mb-5" style="background: #fafafa; border-radius: 30px; padding: 60px;">
        <h2 class="text-center mb-5" style="font-weight: 700; font-size: 2.5rem;">Почему выбирают нас</h2>
        <div class="row g-4">
            <div class="col-md-6 mb-4">
                <div class="d-flex">
                    <div style="min-width: 50px; height: 50px; background: white; border-radius: 15px; display: flex; align-items: center; justify-content: center; margin-right: 20px; font-size: 1.5rem; box-shadow: 0 5px 15px rgba(0,0,0,0.05);"><i class="fa-solid fa-circle-check"></i></div>
                    <div>
                        <h5 style="font-weight: 700;">100% гарантия свежести</h5>
                        <p class="text-muted mb-0">Если букет не соответствует ожиданиям — вернём деньги или заменим бесплатно. Мы уверены в качестве каждого цветка.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="d-flex">
                    <div style="min-width: 50px; height: 50px; background: white; border-radius: 15px; display: flex; align-items: center; justify-content: center; margin-right: 20px; font-size: 1.5rem; box-shadow: 0 5px 15px rgba(0,0,0,0.05);"><i class="fa-solid fa-camera"></i></div>
                    <div>
                        <h5 style="font-weight: 700;">Фото букета перед отправкой</h5>
                        <p class="text-muted mb-0">Перед доставкой мы фотографируем готовый букет и отправляем вам фото. Вы видите, что именно получаете.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="d-flex">
                    <div style="min-width: 50px; height: 50px; background: white; border-radius: 15px; display: flex; align-items: center; justify-content: center; margin-right: 20px; font-size: 1.5rem; box-shadow: 0 5px 15px rgba(0,0,0,0.05);"><i class="fa-solid fa-credit-card"></i></div>
                    <div>
                        <h5 style="font-weight: 700;">Оплата при получении</h5>
                        <p class="text-muted mb-0">Никаких предоплат и скрытых комиссий. Вы платите только тогда, когда букет уже у вас в руках.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="d-flex">
                    <div style="min-width: 50px; height: 50px; background: white; border-radius: 15px; display: flex; align-items: center; justify-content: center; margin-right: 20px; font-size: 1.5rem; box-shadow: 0 5px 15px rgba(0,0,0,0.05);"><i class="fa-solid fa-palette"></i></div>
                    <div>
                        <h5 style="font-weight: 700;">Индивидуальный дизайн</h5>
                        <p class="text-muted mb-0">Можем собрать букет по вашему эскизу или фото. Учтём все пожелания по цветовой гамме и бюджету.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="d-flex">
                    <div style="min-width: 50px; height: 50px; background: white; border-radius: 15px; display: flex; align-items: center; justify-content: center; margin-right: 20px; font-size: 1.5rem; box-shadow: 0 5px 15px rgba(0,0,0,0.05);"><i class="fa-regular fa-clock"></i></div>
                    <div>
                        <h5 style="font-weight: 700;">Срочная доставка</h5>
                        <p class="text-muted mb-0">Забыли про важную дату? Доставим букет в течение 2 часов с момента заказа. Работаем ежедневно без выходных.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="d-flex">
                    <div style="min-width: 50px; height: 50px; background: white; border-radius: 15px; display: flex; align-items: center; justify-content: center; margin-right: 20px; font-size: 1.5rem; box-shadow: 0 5px 15px rgba(0,0,0,0.05);"><i class="fa-solid fa-gift"></i></div>
                    <div>
                        <h5 style="font-weight: 700;">Подарочная упаковка</h5>
                        <p class="text-muted mb-0">Каждый букет оформляется в стильную дизайнерскую упаковку. Добавьте открытку с поздравлением — бесплатно.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ -->
    <section class="mb-5">
        <h2 class="text-center mb-5" style="font-weight: 700; font-size: 2.5rem;">Часто задаваемые вопросы</h2>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="accordion" id="faqAccordion">
                    
                    <div class="card border-0 shadow-sm mb-3" style="border-radius: 15px;">
                        <div class="card-header bg-white border-0" style="border-radius: 15px;">
                            <button class="btn btn-link text-decoration-none text-dark w-100 text-start fw-bold d-flex justify-content-between align-items-center" 
                                    data-bs-toggle="collapse" data-bs-target="#faq1" style="font-size: 1.1rem;">
                                Как оформить заказ?
                                <span>+</span>
                            </button>
                        </div>
                        <div id="faq1" class="collapse" data-bs-parent="#faqAccordion">
                            <div class="card-body pt-0">
                                <p class="text-muted">Выберите понравившийся букет в каталоге, добавьте его в корзину и перейдите к оформлению. Укажите адрес доставки, удобное время и контактный телефон. Наш флорист свяжется с вами для подтверждения заказа. Оплата производится наличными при получении.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card border-0 shadow-sm mb-3" style="border-radius: 15px;">
                        <div class="card-header bg-white border-0">
                            <button class="btn btn-link text-decoration-none text-dark w-100 text-start fw-bold d-flex justify-content-between align-items-center" 
                                    data-bs-toggle="collapse" data-bs-target="#faq2" style="font-size: 1.1rem;">
                                Сколько стоит доставка?
                                <span>+</span>
                            </button>
                        </div>
                        <div id="faq2" class="collapse" data-bs-parent="#faqAccordion">
                            <div class="card-body pt-0">
                                <p class="text-muted">Доставка по городу — <strong>бесплатно</strong> при заказе от 2000 рублей. При заказе на меньшую сумму стоимость доставки составляет 300 рублей. Доставка в пригород рассчитывается индивидуально — уточняйте у оператора.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card border-0 shadow-sm mb-3" style="border-radius: 15px;">
                        <div class="card-header bg-white border-0">
                            <button class="btn btn-link text-decoration-none text-dark w-100 text-start fw-bold d-flex justify-content-between align-items-center" 
                                    data-bs-toggle="collapse" data-bs-target="#faq3" style="font-size: 1.1rem;">
                                Как долго простоят цветы?
                                <span>+</span>
                            </button>
                        </div>
                        <div id="faq3" class="collapse" data-bs-parent="#faqAccordion">
                            <div class="card-body pt-0">
                                <p class="text-muted">При правильном уходе наши цветы стоят от 7 до 14 дней. К каждому букету мы прилагаем инструкцию по уходу и пакетик подкормки. Храните букет в прохладном месте, меняйте воду каждые 2 дня и подрезайте стебли под углом 45 градусов.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card border-0 shadow-sm mb-3" style="border-radius: 15px;">
                        <div class="card-header bg-white border-0">
                            <button class="btn btn-link text-decoration-none text-dark w-100 text-start fw-bold d-flex justify-content-between align-items-center" 
                                    data-bs-toggle="collapse" data-bs-target="#faq4" style="font-size: 1.1rem;">
                                Можно ли изменить букет?
                                <span>+</span>
                            </button>
                        </div>
                        <div id="faq4" class="collapse" data-bs-parent="#faqAccordion">
                            <div class="card-body pt-0">
                                <p class="text-muted">Да, конечно! Мы можем заменить цветы, изменить цветовую гамму или размер букета. Напишите ваши пожелания в комментарии к заказу или сообщите оператору при подтверждении. Индивидуальный букет — это наша специализация.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card border-0 shadow-sm mb-3" style="border-radius: 15px;">
                        <div class="card-header bg-white border-0">
                            <button class="btn btn-link text-decoration-none text-dark w-100 text-start fw-bold d-flex justify-content-between align-items-center" 
                                    data-bs-toggle="collapse" data-bs-target="#faq5" style="font-size: 1.1rem;">
                                Есть ли скидки и промокоды?
                                <span>+</span>
                            </button>
                        </div>
                        <div id="faq5" class="collapse" data-bs-parent="#faqAccordion">
                            <div class="card-body pt-0">
                                <p class="text-muted">Да, у нас регулярно действуют акции и промокоды. Для новых клиентов — <strong>скидка 10% по промокоду WELCOME10</strong>. Также есть накопительная система скидок для постоянных покупателей. Следите за акциями в нашем Instagram и Telegram-канале.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card border-0 shadow-sm mb-3" style="border-radius: 15px;">
                        <div class="card-header bg-white border-0">
                            <button class="btn btn-link text-decoration-none text-dark w-100 text-start fw-bold d-flex justify-content-between align-items-center" 
                                    data-bs-toggle="collapse" data-bs-target="#faq6" style="font-size: 1.1rem;">
                                Что делать, если букет не понравился?
                                <span>+</span>
                            </button>
                        </div>
                        <div id="faq6" class="collapse" data-bs-parent="#faqAccordion">
                            <div class="card-body pt-0">
                                <p class="text-muted">Мы дорожим репутацией и каждым клиентом. Если вас не устроило качество букета, свяжитесь с нами в течение 24 часов — мы заменим букет или вернём деньги. Ваше удовольствие — наш приоритет.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card border-0 shadow-sm mb-3" style="border-radius: 15px;">
                        <div class="card-header bg-white border-0">
                            <button class="btn btn-link text-decoration-none text-dark w-100 text-start fw-bold d-flex justify-content-between align-items-center" 
                                    data-bs-toggle="collapse" data-bs-target="#faq7" style="font-size: 1.1rem;">
                                Как отменить заказ?
                                <span>+</span>
                            </button>
                        </div>
                        <div id="faq7" class="collapse" data-bs-parent="#faqAccordion">
                            <div class="card-body pt-0">
                                <p class="text-muted">Вы можете отменить заказ до момента его передачи в доставку. Позвоните нам или напишите в WhatsApp. Если букет уже собран и передан курьеру — отмена невозможна, так как цветы являются скоропортящимся товаром.</p>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
    </section>

    <!-- Призыв к действию -->
    <section class="text-center py-5" style="background: linear-gradient(135deg, #FF6B9D, #FFA07A); border-radius: 30px; color: white;">
        <h2 style="font-weight: 700; font-size: 2.5rem; margin-bottom: 15px;">Готовы сделать заказ?</h2>
        <p style="font-size: 1.2rem; opacity: 0.9; margin-bottom: 30px;">Первый заказ со скидкой 10% по промокоду <strong style="background: rgba(255,255,255,0.2); padding: 5px 12px; border-radius: 20px;">WELCOME10</strong></p>
        <a href="<?= Url::to(['site/catalog']) ?>" class="btn btn-light btn-lg" style="border-radius: 50px; padding: 15px 40px; font-weight: 700; color: #FF6B9D;">
            Выбрать букет
        </a>
    </section>

</div>

<style>
.about-hero {
    position: relative;
    overflow: hidden;
}

.about-hero::before {
    content: '';
    position: absolute;
    top: -30%;
    right: -10%;
    width: 400px;
    height: 400px;
    background: radial-gradient(circle, rgba(255,107,157,0.15) 0%, transparent 70%);
    border-radius: 50%;
}

.accordion .card-header button span {
    transition: transform 0.3s;
}

.accordion .card-header button[aria-expanded="true"] span {
    transform: rotate(45deg);
}

.accordion .card {
    transition: all 0.3s;
}

.accordion .card:hover {
    box-shadow: 0 10px 30px rgba(0,0,0,0.08) !important;
}

@media (max-width: 768px) {
    .about-hero {
        padding: 40px 20px;
    }
    
    .about-hero h1 {
        font-size: 2rem;
    }
}
</style>
