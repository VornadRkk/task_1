<?php

declare(strict_types=1);

use app\assets\AppAsset;
use yii\helpers\Html;
use yii\helpers\Url;

AppAsset::register($this);
$appName = Yii::$app->name;
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Html::encode(Yii::$app->language) ?>">
<head>
    <meta charset="<?= Html::encode(Yii::$app->charset) ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <?= Html::csrfMetaTags() ?>
    <title><?= Html::encode($this->title ? $this->title . ' | ' . $appName : $appName) ?></title>
    <?php $this->head() ?>
</head>
<body class="app-shell">
<?php $this->beginBody() ?>
<header class="app-header border-bottom">
    <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3 py-3">
        <a class="brand-link" href="<?= Url::home() ?>">ShortLink + QR</a>
        <div class="small text-uppercase tracking-label text-secondary">Yii2 Basic / MySQL / jQuery / Bootstrap</div>
    </div>
</header>
<main class="app-main">
    <?= $content ?>
</main>
<footer class="app-footer border-top">
    <div class="container py-4 d-flex flex-column flex-md-row justify-content-between gap-2">
        <span class="text-secondary small"><?= Html::encode($appName) ?></span>
        <a class="small footer-link" href="<?= Url::to(['/site/index']) ?>">На главную</a>
    </div>
</footer>
<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
