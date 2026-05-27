<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\ProductView $model */

$this->title = 'Create Product View';
$this->params['breadcrumbs'][] = ['label' => 'Product Views', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="product-view-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
