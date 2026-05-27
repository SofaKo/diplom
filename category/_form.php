<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;
use app\models\Category;

/** @var yii\web\View $this */
/** @var app\models\Category $model */
/** @var yii\widgets\ActiveForm $form */

$parentCategories = Category::find()->where(['parent_id' => null])->andWhere(['!=', 'id', $model->id])->all();
$parentList = ['' => 'Нет (корневая категория)'];
foreach ($parentCategories as $cat) {
    $parentList[$cat->id] = $cat->name;
}
?>

<div class="category-form-page">
    
    <?php $form = ActiveForm::begin(['options' => ['class' => 'category-form']]); ?>

    <div class="form-grid">
        <div class="form-main">
            <div class="form-card">
                <div class="card-header">
                    <h3><?= $model->isNewRecord ? 'Новая категория' : 'Редактирование категории' ?></h3>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label class="form-label">Название <span class="required">*</span></label>
                        <?= Html::activeTextInput($model, 'name', [
                            'class' => 'form-input',
                            'placeholder' => 'Например: Букеты',
                        ]) ?>
                        <?= Html::error($model, 'name', ['class' => 'form-error']) ?>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Slug (URL)</label>
                        <?= Html::activeTextInput($model, 'slug', [
                            'class' => 'form-input',
                            'placeholder' => 'Автоматически сгенерируется',
                        ]) ?>
                        <?= Html::error($model, 'slug', ['class' => 'form-error']) ?>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Описание</label>
                        <?= Html::activeTextarea($model, 'description', [
                            'class' => 'form-input form-textarea',
                            'rows' => 3,
                            'placeholder' => 'Краткое описание категории',
                        ]) ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="form-sidebar">
            <div class="form-card sticky-card">
                <div class="card-body">
                    <div class="sidebar-actions">
                        <?= Html::submitButton($model->isNewRecord ? 'Создать категорию' : 'Сохранить', [
                            'class' => 'btn-publish',
                        ]) ?>
                        <a href="<?= Url::to(['category/index']) ?>" class="btn-cancel">Отмена</a>
                    </div>
                </div>
            </div>

            <div class="form-card">
                <div class="card-header"><h3>Настройки</h3></div>
                <div class="card-body">
                    <div class="form-group">
                        <label class="form-label">Родительская категория</label>
                        <?= Html::activeDropDownList($model, 'parent_id', $parentList, [
                            'class' => 'form-input form-select',
                        ]) ?>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Порядок сортировки</label>
                        <?= Html::activeTextInput($model, 'sort_order', [
                            'class' => 'form-input',
                            'type' => 'number',
                            'placeholder' => '0',
                        ]) ?>
                    </div>

                    <label class="toggle-row">
                        <span>Активна (показывать на сайте)</span>
                        <?= Html::activeCheckbox($model, 'is_active', ['class' => 'toggle-input', 'label' => false]) ?>
                        <span class="toggle-switch"></span>
                    </label>
                </div>
            </div>
        </div>
    </div>

    <?php ActiveForm::end(); ?>
</div>

<style>
.category-form-page { max-width: 1000px; }

.form-grid {
    display: grid;
    grid-template-columns: 1fr 350px;
    gap: 20px;
    align-items: start;
}

.form-card {
    background: white;
    border-radius: 20px;
    border: 1px solid #f0f0f0;
    overflow: hidden;
    margin-bottom: 16px;
}

.card-header {
    padding: 18px 24px;
    border-bottom: 1px solid #f5f5f5;
}

.card-header h3 { font-size: 0.95rem; font-weight: 700; margin: 0; }
.card-body { padding: 20px 24px; }

.form-group { margin-bottom: 18px; }
.form-group:last-child { margin-bottom: 0; }

.form-label {
    display: block;
    font-size: 0.82rem;
    font-weight: 600;
    color: #555;
    margin-bottom: 6px;
}

.required { color: #e74c3c; }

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

.form-textarea { resize: vertical; }
.form-select { appearance: none; cursor: pointer; }
.form-error { color: #e74c3c; font-size: 0.78rem; margin-top: 4px; display: block; }

/* Тоггл */
.toggle-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 10px 0;
    cursor: pointer;
    font-size: 0.9rem;
}

.toggle-input { display: none; }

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
}

.toggle-input:checked + .toggle-switch { background: #6C5CE7; }
.toggle-input:checked + .toggle-switch::after { left: 20px; }

/* Кнопки */
.sidebar-actions { display: flex; flex-direction: column; gap: 8px; }

.btn-publish {
    width: 100%;
    padding: 14px;
    background: #6C5CE7;
    color: white;
    border: none;
    border-radius: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
}

.btn-publish:hover { background: #5a4bd1; }

.btn-cancel {
    text-align: center;
    color: #999;
    text-decoration: none;
    font-size: 0.85rem;
    padding: 8px;
}

.sticky-card { position: sticky; top: 90px; }

@media (max-width: 768px) {
    .form-grid { grid-template-columns: 1fr; }
    .sticky-card { position: static; }
}
</style>