<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\PromoCode $model */
?>

<div class="promo-form-page">
    
    <?php $form = ActiveForm::begin([
        'id' => 'promo-form',
        'options' => ['class' => 'promo-form'],
    ]); ?>

    <div class="form-grid">
        <div class="form-main">
            <div class="form-card">
                <div class="card-header">
                    <h3><?= $model->isNewRecord ? 'Новый промокод' : 'Редактирование промокода' ?></h3>
                </div>
                <div class="card-body">
                    <div class="form-row">
                        <div class="form-group flex-1">
                            <label class="form-label">Код <span class="required">*</span></label>
                            <?= $form->field($model, 'code', [
                                'template' => '{input}{error}',
                            ])->textInput([
                                'class' => 'form-input code-input',
                                'placeholder' => 'Например: WELCOME10',
                                'style' => 'text-transform: uppercase; font-family: monospace; font-size: 1.1rem; letter-spacing: 2px;',
                            ]) ?>
                        </div>
                        <button type="button" class="btn-generate" onclick="generateCode()">Сгенерировать</button>
                    </div>

                    <div class="form-row">
                        <div class="form-group flex-1">
                            <label class="form-label">Тип скидки <span class="required">*</span></label>
                            <?= $form->field($model, 'type', [
                                'template' => '{input}{error}',
                            ])->dropDownList([
                                'percent' => 'Процент (%)',
                                'fixed' => 'Фиксированная сумма (₽)',
                            ], ['class' => 'form-input form-select']) ?>
                        </div>
                        <div class="form-group flex-1">
                            <label class="form-label">Значение <span class="required">*</span></label>
                            <div class="input-with-suffix">
                                <?= $form->field($model, 'value', [
                                    'template' => '{input}{error}',
                                ])->textInput([
                                    'class' => 'form-input',
                                    'type' => 'number',
                                    'step' => '0.01',
                                    'placeholder' => '0',
                                ]) ?>
                                <span class="input-suffix" id="value-suffix">%</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-card">
                <div class="card-header"><h3>Условия</h3></div>
                <div class="card-body">
                    <div class="form-row">
                        <div class="form-group flex-1">
                            <label class="form-label">Мин. сумма заказа</label>
                            <div class="input-with-suffix">
                                <?= $form->field($model, 'min_order_amount', [
                                    'template' => '{input}{error}',
                                ])->textInput([
                                    'class' => 'form-input',
                                    'type' => 'number',
                                    'placeholder' => '0',
                                ]) ?>
                                <span class="input-suffix">₽</span>
                            </div>
                        </div>
                        <div class="form-group flex-1">
                            <label class="form-label">Макс. скидка</label>
                            <div class="input-with-suffix">
                                <?= $form->field($model, 'max_discount', [
                                    'template' => '{input}{error}',
                                ])->textInput([
                                    'class' => 'form-input',
                                    'type' => 'number',
                                    'placeholder' => 'Без ограничений',
                                ]) ?>
                                <span class="input-suffix">₽</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-card">
                <div class="card-header"><h3>Период действия</h3></div>
                <div class="card-body">
                    <div class="form-row">
                        <div class="form-group flex-1">
                            <label class="form-label">Начало действия</label>
                            <?= $form->field($model, 'starts_at', [
                                'template' => '{input}{error}',
                            ])->input('datetime-local', [
                                'class' => 'form-input',
                                'value' => $model->starts_at ? date('Y-m-d\TH:i', is_numeric($model->starts_at) ? (int)$model->starts_at : strtotime($model->starts_at)) : date('Y-m-d\TH:i'),
                            ]) ?>
                        </div>
                        <div class="form-group flex-1">
                            <label class="form-label">Окончание <span class="required">*</span></label>
                            <?= $form->field($model, 'expires_at', [
                                'template' => '{input}{error}',
                            ])->input('datetime-local', [
                                'class' => 'form-input',
                                'value' => $model->expires_at ? date('Y-m-d\TH:i', is_numeric($model->expires_at) ? (int)$model->expires_at : strtotime($model->expires_at)) : date('Y-m-d\TH:i', strtotime('+30 days')),
                            ]) ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-card">
                <div class="card-header"><h3>Лимиты</h3></div>
                <div class="card-body">
                    <div class="form-row">
                        <div class="form-group flex-1">
                            <label class="form-label">Макс. использований</label>
                            <?= $form->field($model, 'max_uses', [
                                'template' => '{input}{error}',
                            ])->textInput([
                                'class' => 'form-input',
                                'type' => 'number',
                                'placeholder' => '0 = без ограничений',
                            ]) ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="form-sidebar">
            <div class="form-card sticky-card">
                <div class="card-body">
                    <div class="sidebar-actions">
                        <?= Html::submitButton($model->isNewRecord ? 'Создать промокод' : 'Сохранить', [
                            'class' => 'btn-publish',
                        ]) ?>
                        <a href="<?= Url::to(['promo-code/index']) ?>" class="btn-cancel">Отмена</a>
                    </div>
                </div>
            </div>

            <div class="form-card">
                <div class="card-header"><h3>Статус</h3></div>
                <div class="card-body">
                    <label class="toggle-row">
                        <span>Активен</span>
                        <input type="checkbox" name="PromoCode[is_active]" value="1" 
                            class="toggle-input" <?= $model->is_active ? 'checked' : '' ?>>
                        <span class="toggle-switch"></span>
                    </label>
                </div>
            </div>
        </div>
    </div>

    <?php ActiveForm::end(); ?>
</div>

<style>
.promo-form-page { max-width: 1000px; }
.form-grid { display: grid; grid-template-columns: 1fr 300px; gap: 20px; align-items: start; }
.form-card { background: white; border-radius: 20px; border: 1px solid #f0f0f0; overflow: hidden; margin-bottom: 16px; }
.card-header { padding: 18px 24px; border-bottom: 1px solid #f5f5f5; }
.card-header h3 { font-size: 0.95rem; font-weight: 700; margin: 0; }
.card-body { padding: 20px 24px; }
.form-row { display: flex; gap: 15px; }
.flex-1 { flex: 1; }
.form-group { margin-bottom: 0; }
.form-label { display: block; font-size: 0.82rem; font-weight: 600; color: #555; margin-bottom: 6px; }
.required { color: #e74c3c; }
.form-input { width: 100%; padding: 12px 16px; border: 1px solid #e0e0e0; border-radius: 12px; font-size: 0.9rem; background: #fafafa; font-family: inherit; transition: all 0.2s; }
.form-input:focus { outline: none; border-color: #6C5CE7; box-shadow: 0 0 0 3px rgba(108,92,231,0.08); background: white; }
.form-select { appearance: none; cursor: pointer; }
.form-error { color: #e74c3c; font-size: 0.78rem; margin-top: 4px; display: block; }
.input-with-suffix { position: relative; }
.input-with-suffix .form-input { padding-right: 40px; }
.input-suffix { position: absolute; right: 14px; top: 50%; transform: translateY(-50%); font-weight: 600; color: #888; }
.btn-generate { padding: 12px 20px; background: #f5f5f5; border: 1px solid #e0e0e0; border-radius: 12px; cursor: pointer; font-weight: 600; font-size: 0.85rem; white-space: nowrap; transition: all 0.2s; margin-top: 24px; }
.btn-generate:hover { background: #eee; }
.toggle-row { display: flex; align-items: center; justify-content: space-between; cursor: pointer; font-size: 0.9rem; padding: 10px 0; }
.toggle-input { display: none; }
.toggle-switch { width: 44px; height: 26px; background: #ddd; border-radius: 13px; position: relative; transition: all 0.3s; flex-shrink: 0; }
.toggle-switch::after { content: ''; width: 22px; height: 22px; background: white; border-radius: 50%; position: absolute; top: 2px; left: 2px; transition: all 0.3s; }
.toggle-input:checked + .toggle-switch { background: #6C5CE7; }
.toggle-input:checked + .toggle-switch::after { left: 20px; }
.sidebar-actions { display: flex; flex-direction: column; gap: 8px; }
.btn-publish { width: 100%; padding: 14px; background: #6C5CE7; color: white; border: none; border-radius: 14px; font-weight: 600; cursor: pointer; transition: all 0.3s; }
.btn-publish:hover { background: #5a4bd1; }
.btn-cancel { text-align: center; color: #999; text-decoration: none; font-size: 0.85rem; padding: 8px; }
.sticky-card { position: sticky; top: 90px; }
@media (max-width: 768px) { .form-grid { grid-template-columns: 1fr; } .form-row { flex-direction: column; gap: 15px; } .sticky-card { position: static; } }
</style>

<script>
function generateCode() {
    var chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
    var code = '';
    for (var i = 0; i < 8; i++) {
        code += chars.charAt(Math.floor(Math.random() * chars.length));
    }
    document.querySelector('.code-input').value = code;
}

document.querySelector('[name="PromoCode[type]"]').addEventListener('change', function() {
    document.getElementById('value-suffix').textContent = this.value === 'percent' ? '%' : '₽';
});
</script>