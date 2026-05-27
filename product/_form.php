<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Product $model */
/** @var yii\widgets\ActiveForm $form */

$this->title = $model->isNewRecord ? 'Новый товар' : 'Редактирование: ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Товары', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$categories = \app\models\Category::find()->where(['is_active' => 1])->all();
$categoryList = [];
foreach ($categories as $cat) {
    $categoryList[$cat->id] = $cat->parent_id ? '— ' . $cat->name : $cat->name;
}
?>

<div class="product-form-page">
    
    <?php $form = ActiveForm::begin([
        'options' => ['enctype' => 'multipart/form-data', 'class' => 'product-form'],
    ]); ?>

    <div class="form-grid">
        
        <!-- Левая колонка -->
        <div class="form-main">
            
            <!-- Основная информация -->
            <div class="form-card">
                <div class="card-header">
                    <h3>Основная информация</h3>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label class="form-label">Название товара <span class="required">*</span></label>
                        <?= Html::activeTextInput($model, 'name', [
                            'class' => 'form-input',
                            'placeholder' => 'Например: Букет "Нежность"',
                        ]) ?>
                        <?= Html::error($model, 'name', ['class' => 'form-error']) ?>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Slug (URL)</label>
                        <?= Html::activeTextInput($model, 'slug', [
                            'class' => 'form-input',
                            'placeholder' => 'Автоматически сгенерируется, если оставить пустым',
                        ]) ?>
                        <?= Html::error($model, 'slug', ['class' => 'form-error']) ?>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Краткое описание</label>
                        <?= Html::activeTextarea($model, 'short_description', [
                            'class' => 'form-input form-textarea',
                            'rows' => 2,
                            'placeholder' => 'Короткое описание для карточки товара (до 500 символов)',
                        ]) ?>
                        <?= Html::error($model, 'short_description', ['class' => 'form-error']) ?>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Полное описание</label>
                        <?= Html::activeTextarea($model, 'description', [
                            'class' => 'form-input form-textarea',
                            'rows' => 5,
                            'placeholder' => 'Подробное описание товара, состав букета, размеры...',
                        ]) ?>
                        <?= Html::error($model, 'description', ['class' => 'form-error']) ?>
                    </div>
                </div>
            </div>

            <!-- Изображения -->
            <div class="form-card">
                <div class="card-header">
                    <h3>Изображения</h3>
                    <span class="card-badge">JPG, PNG, WebP • до 10 МБ</span>
                </div>
                <div class="card-body">
                    <?php if (!$model->isNewRecord && $model->images): ?>
                    <div class="images-grid">
                        <?php foreach ($model->images as $image): ?>
                        <div class="image-card">
                            <div class="image-preview">
                                <img src="<?= '/' . $image->thumb_path ?>" alt="">
                                <?php if ($image->is_main): ?>
                                <span class="main-badge">Главное</span>
                                <?php endif; ?>
                            </div>
                            <div class="image-actions">
                                <?php if (!$image->is_main): ?>
                                <a href="<?= Url::to(['product-image/set-main', 'id' => $image->id]) ?>" 
                                   class="btn-img-action" data-method="post" title="Сделать главным"><i class="fa-solid fa-star"></i></a>
                                <?php endif; ?>
                                <a href="<?= Url::to(['product-image/delete', 'id' => $image->id]) ?>" 
                                   class="btn-img-action danger" 
                                   data-confirm="Удалить изображение?" 
                                   data-method="post" title="Удалить"><i class="fa-solid fa-trash"></i></a>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>

                    <div class="upload-zone">
                        <label class="upload-label" for="upload-input">
                            <div class="upload-icon"><i class="fa-regular fa-folder-open"></i></div>
                            <span>Нажмите для выбора файлов</span>
                            <small>или перетащите их сюда</small>
                        </label>
                        <?= Html::activeFileInput($model, 'imageFiles[]', [
                            'id' => 'upload-input',
                            'multiple' => true,
                            'accept' => 'image/*',
                            'class' => 'upload-input-hidden',
                        ]) ?>
                        <div class="upload-preview" id="upload-preview"></div>
                    </div>
                </div>
            </div>

            <!-- SEO -->
            <div class="form-card">
                <div class="card-header">
                    <h3>SEO</h3>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label class="form-label">Meta Title</label>
                        <?= Html::activeTextInput($model, 'meta_title', [
                            'class' => 'form-input',
                            'placeholder' => 'Заголовок для поисковиков',
                        ]) ?>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Meta Description</label>
                        <?= Html::activeTextarea($model, 'meta_description', [
                            'class' => 'form-input form-textarea',
                            'rows' => 2,
                            'placeholder' => 'Описание для поисковиков',
                        ]) ?>
                    </div>
                </div>
            </div>

        </div>

        <!-- Правая колонка -->
        <div class="form-sidebar">
            
            <!-- Публикация -->
            <div class="form-card sticky-card">
                <div class="card-body">
                    <div class="sidebar-actions">
                        <?= Html::submitButton($model->isNewRecord ? 'Опубликовать товар' : 'Сохранить изменения', [
                            'class' => 'btn-publish',
                        ]) ?>
                        <a href="<?= Url::to(['product/index']) ?>" class="btn-cancel">Отмена</a>
                    </div>
                </div>
            </div>

            <!-- Цена -->
            <div class="form-card">
                <div class="card-header">
                    <h3>Цена</h3>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label class="form-label">Обычная цена <span class="required">*</span></label>
                        <div class="input-with-prefix">
                            <?= Html::activeTextInput($model, 'price', [
                                'class' => 'form-input',
                                'type' => 'number',
                                'step' => '0.01',
                                'placeholder' => '0',
                            ]) ?>
                            <span class="input-prefix">₽</span>
                        </div>
                        <?= Html::error($model, 'price', ['class' => 'form-error']) ?>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Цена со скидкой</label>
                        <div class="input-with-prefix">
                            <?= Html::activeTextInput($model, 'discount_price', [
                                'class' => 'form-input',
                                'type' => 'number',
                                'step' => '0.01',
                                'placeholder' => 'Оставьте пустым',
                            ]) ?>
                            <span class="input-prefix">₽</span>
                        </div>
                        <?= Html::error($model, 'discount_price', ['class' => 'form-error']) ?>
                    </div>
                </div>
            </div>

            <!-- Настройки -->
            <div class="form-card">
                <div class="card-header">
                    <h3>Настройки</h3>
                </div>
                <div class="card-body">
                    <label class="toggle-row">
                        <span>Это букет</span>
                        <?= Html::activeCheckbox($model, 'is_bouquet', [
                            'class' => 'toggle-input',
                            'label' => false,
                        ]) ?>
                        <span class="toggle-switch"></span>
                    </label>

                    <label class="toggle-row">
                        <span>В наличии</span>
                        <?= Html::activeCheckbox($model, 'in_stock', [
                            'class' => 'toggle-input',
                            'label' => false,
                        ]) ?>
                        <span class="toggle-switch"></span>
                    </label>

                    <label class="toggle-row">
                        <span>Активен (показывать на сайте)</span>
                        <?= Html::activeCheckbox($model, 'is_active', [
                            'class' => 'toggle-input',
                            'label' => false,
                        ]) ?>
                        <span class="toggle-switch"></span>
                    </label>
                </div>
            </div>

            <!-- Категории -->
            <div class="form-card">
                <div class="card-header">
                    <h3>Категории</h3>
                </div>
                <div class="card-body">
                    <div class="categories-list">
                        <?= Html::activeCheckboxList($model, 'categoryIds', $categoryList, [
                            'class' => 'cat-checkbox-list',
                            'item' => function ($index, $label, $name, $checked, $value) {
                                $isChild = strpos($label, '—') === 0;
                                return '
                                    <label class="cat-option ' . ($isChild ? 'child' : '') . '">
                                        <input type="checkbox" name="' . $name . '" value="' . $value . '" ' . ($checked ? 'checked' : '') . '>
                                        <span class="cat-checkmark"></span>
                                        <span class="cat-label">' . $label . '</span>
                                    </label>
                                ';
                            },
                        ]) ?>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <?php ActiveForm::end(); ?>
</div>

<style>
.product-form-page {
    max-width: 1300px;
}

.form-grid {
    display: grid;
    grid-template-columns: 1fr 380px;
    gap: 20px;
    align-items: start;
}

/* Карточки */
.form-card {
    background: white;
    border-radius: 20px;
    border: 1px solid #f0f0f0;
    margin-bottom: 16px;
    overflow: hidden;
}

.card-header {
    padding: 18px 24px;
    border-bottom: 1px solid #f5f5f5;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.card-header h3 {
    font-size: 0.95rem;
    font-weight: 700;
    margin: 0;
}

.card-badge {
    font-size: 0.75rem;
    color: #999;
    background: #f5f5f5;
    padding: 4px 10px;
    border-radius: 20px;
}

.card-body {
    padding: 20px 24px;
}

/* Группы */
.form-group {
    margin-bottom: 18px;
}

.form-group:last-child {
    margin-bottom: 0;
}

.form-label {
    display: block;
    font-size: 0.82rem;
    font-weight: 600;
    color: #555;
    margin-bottom: 6px;
}

.required {
    color: #e74c3c;
}

.form-input {
    width: 100%;
    padding: 12px 16px;
    border: 1px solid #e0e0e0;
    border-radius: 12px;
    font-size: 0.9rem;
    transition: all 0.2s;
    background: #fafafa;
    font-family: inherit;
}

.form-input:focus {
    outline: none;
    border-color: #6C5CE7;
    box-shadow: 0 0 0 3px rgba(108,92,231,0.08);
    background: white;
}

.form-textarea {
    resize: vertical;
}

.form-error {
    color: #e74c3c;
    font-size: 0.78rem;
    margin-top: 4px;
    display: block;
}

/* Цена с префиксом */
.input-with-prefix {
    position: relative;
}

.input-with-prefix .form-input {
    padding-right: 40px;
}

.input-prefix {
    position: absolute;
    right: 14px;
    top: 50%;
    transform: translateY(-50%);
    font-weight: 600;
    color: #888;
    pointer-events: none;
}

/* Тогглы */
.toggle-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 10px 0;
    cursor: pointer;
    font-size: 0.9rem;
    font-weight: 500;
}

.toggle-row + .toggle-row {
    border-top: 1px solid #f5f5f5;
}

.toggle-input {
    display: none;
}

.toggle-switch {
    width: 44px;
    height: 26px;
    background: #ddd;
    border-radius: 13px;
    position: relative;
    transition: all 0.3s;
    flex-shrink: 0;
}

.toggle-switch::after {
    content: '';
    width: 22px;
    height: 22px;
    background: white;
    border-radius: 50%;
    position: absolute;
    top: 2px;
    left: 2px;
    transition: all 0.3s;
    box-shadow: 0 1px 3px rgba(0,0,0,0.2);
}

.toggle-input:checked + .toggle-switch {
    background: #6C5CE7;
}

.toggle-input:checked + .toggle-switch::after {
    left: 20px;
}

/* Категории */
.categories-list {
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.cat-option {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px 12px;
    border-radius: 10px;
    cursor: pointer;
    transition: background 0.2s;
    font-size: 0.88rem;
}

.cat-option:hover {
    background: #f8f8ff;
}

.cat-option.child {
    padding-left: 28px;
    font-size: 0.83rem;
    color: #777;
}

.cat-option input {
    display: none;
}

.cat-checkmark {
    width: 20px;
    height: 20px;
    border: 2px solid #ddd;
    border-radius: 6px;
    flex-shrink: 0;
    transition: all 0.2s;
    position: relative;
}

.cat-option input:checked + .cat-checkmark {
    background: #6C5CE7;
    border-color: #6C5CE7;
}

.cat-option input:checked + .cat-checkmark::after {
    content: '\f00c';
    font-family: "Font Awesome 6 Free";
    font-weight: 900;
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    color: white;
    font-size: 0.7rem;
    font-weight: 700;
}

/* Изображения */
.images-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
    gap: 10px;
    margin-bottom: 16px;
}

.image-card {
    border-radius: 12px;
    overflow: hidden;
    border: 1px solid #f0f0f0;
}

.image-preview {
    position: relative;
    aspect-ratio: 1;
    background: #fafafa;
}

.image-preview img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.main-badge {
    position: absolute;
    top: 6px;
    left: 6px;
    background: #6C5CE7;
    color: white;
    font-size: 0.65rem;
    padding: 2px 8px;
    border-radius: 10px;
    font-weight: 600;
}

.image-actions {
    display: flex;
    gap: 4px;
    padding: 6px;
}

.btn-img-action {
    flex: 1;
    text-align: center;
    padding: 5px;
    border-radius: 8px;
    font-size: 0.9rem;
    text-decoration: none;
    color: #666;
    background: #f5f5f5;
    transition: all 0.2s;
}

.btn-img-action:hover {
    background: #e8e8ff;
    color: #6C5CE7;
}

.btn-img-action.danger:hover {
    background: #fde8e8;
    color: #e74c3c;
}

/* Зона загрузки */
.upload-zone {
    position: relative;
}

.upload-label {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 30px;
    border: 2px dashed #ddd;
    border-radius: 16px;
    cursor: pointer;
    transition: all 0.2s;
    background: #fafafa;
}

.upload-label:hover {
    border-color: #6C5CE7;
    background: #f8f8ff;
}

.upload-icon {
    font-size: 2rem;
    margin-bottom: 8px;
    opacity: 0.6;
}

.upload-label span {
    font-weight: 600;
    color: #555;
}

.upload-label small {
    color: #999;
    margin-top: 4px;
}

.upload-input-hidden {
    position: absolute;
    opacity: 0;
    width: 0;
    height: 0;
}

/* Кнопки сайдбара */
.sidebar-actions {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.btn-publish {
    width: 100%;
    padding: 14px;
    background: #6C5CE7;
    color: white;
    border: none;
    border-radius: 14px;
    font-weight: 600;
    font-size: 0.95rem;
    cursor: pointer;
    transition: all 0.3s;
}

.btn-publish:hover {
    background: #5a4bd1;
    transform: translateY(-1px);
    box-shadow: 0 5px 20px rgba(108,92,231,0.3);
}

.btn-cancel {
    text-align: center;
    color: #999;
    text-decoration: none;
    font-size: 0.85rem;
    padding: 8px;
    transition: color 0.2s;
}

.btn-cancel:hover {
    color: #333;
}

.sticky-card {
    position: sticky;
    top: 90px;
}

@media (max-width: 991px) {
    .form-grid {
        grid-template-columns: 1fr;
    }
    
    .sticky-card {
        position: static;
    }
}
</style>

<?php
// Превью загруженных файлов
$this->registerJs("
    document.getElementById('upload-input').addEventListener('change', function(e) {
        var preview = document.getElementById('upload-preview');
        preview.innerHTML = '';
        
        for (var i = 0; i < this.files.length; i++) {
            var file = this.files[i];
            var reader = new FileReader();
            
            reader.onload = function(event) {
                var div = document.createElement('div');
                div.className = 'preview-item';
                div.innerHTML = '<img src=\"' + event.target.result + '\" alt=\"\">';
                preview.appendChild(div);
            };
            
            reader.readAsDataURL(file);
        }
    });
");
?>
