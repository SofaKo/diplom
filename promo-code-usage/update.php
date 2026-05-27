<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\PromoCodeUsage $model */

$this->title = 'Update Promo Code Usage: ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Promo Code Usages', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="promo-code-usage-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
