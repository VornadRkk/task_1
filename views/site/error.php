<?php

declare(strict_types=1);

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = $name ?? 'Ошибка';
?>
<section class="py-5">
    <div class="container">
        <div class="surface-card p-4 p-lg-5">
            <span class="eyebrow">Ошибка</span>
            <h1 class="display-6 mt-3 mb-3"><?= Html::encode($this->title) ?></h1>
            <p class="text-secondary mb-4"><?= nl2br(Html::encode($message ?? 'Произошла ошибка.')) ?></p>
            <a class="btn btn-dark" href="<?= Url::to(['/site/index']) ?>">Вернуться на главную</a>
        </div>
    </div>
</section>
