<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\PromoCodeUsage $model */

$this->title = 'Create Promo Code Usage';
$this->params['breadcrumbs'][] = ['label' => 'Promo Code Usages', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="promo-code-usage-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
