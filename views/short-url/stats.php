<?php

declare(strict_types=1);

use app\models\ShortUrl;
use app\models\ShortUrlVisit;
use yii\helpers\Html;
use yii\helpers\StringHelper;
use yii\helpers\Url;

/**
 * @var yii\web\View $this
 * @var ShortUrl $model
 * @var ShortUrlVisit[] $visits
 */

$this->title = 'Статистика короткой ссылки';
$shortUrl = $model->getAbsoluteShortUrl();
?>
<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-5">
                <div class="surface-card h-100 p-4 p-lg-5">
                    <span class="eyebrow">Карточка ссылки</span>
                    <h1 class="display-6 mt-3 mb-4">Статистика переходов</h1>

                    <div class="hero-metrics mb-4">
                        <div class="metric-card">
                            <span class="metric-value"><?= (int) $model->hits ?></span>
                            <span class="metric-label">всего переходов</span>
                        </div>
                        <div class="metric-card">
                            <span class="metric-value"><?= Yii::$app->formatter->asDatetime($model->last_visited_at) ?></span>
                            <span class="metric-label">последний визит</span>
                        </div>
                    </div>

                    <dl class="mb-0">
                        <dt class="result-label">Короткая ссылка</dt>
                        <dd class="mb-3"><?= Html::a($shortUrl, $shortUrl, ['target' => '_blank', 'rel' => 'noopener noreferrer']) ?></dd>

                        <dt class="result-label">Исходный URL</dt>
                        <dd class="mb-3"><?= Html::a($model->original_url, $model->original_url, ['target' => '_blank', 'rel' => 'noopener noreferrer']) ?></dd>

                        <dt class="result-label">Код</dt>
                        <dd class="mb-3"><code><?= Html::encode($model->short_code) ?></code></dd>

                        <dt class="result-label">Создано</dt>
                        <dd class="mb-0"><?= Yii::$app->formatter->asDatetime($model->created_at) ?></dd>
                    </dl>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="surface-card p-4 p-lg-5">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                        <div>
                            <span class="eyebrow">Логи</span>
                            <h2 class="h3 mt-2 mb-0">Последние переходы</h2>
                        </div>
                        <a class="btn btn-outline-dark" href="<?= Url::to(['/site/index']) ?>">Создать новую ссылку</a>
                    </div>

                    <?php if ($visits === []) : ?>
                        <div class="alert alert-secondary mb-0" role="alert">
                            Переходов по этой короткой ссылке пока не было.
                        </div>
                    <?php else : ?>
                        <div class="table-responsive">
                            <table class="table align-middle stats-table">
                                <thead>
                                <tr>
                                    <th scope="col">Дата</th>
                                    <th scope="col">IP</th>
                                    <th scope="col">Referer</th>
                                    <th scope="col">User-Agent</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php foreach ($visits as $visit) : ?>
                                    <tr>
                                        <td><?= Yii::$app->formatter->asDatetime($visit->visited_at, 'php:d.m.Y H:i:s') ?></td>
                                        <td><code><?= Html::encode($visit->ip_address) ?></code></td>
                                        <td>
                                            <?= $visit->referer
                                                ? Html::a(
                                                    StringHelper::truncate($visit->referer, 56),
                                                    $visit->referer,
                                                    ['target' => '_blank', 'rel' => 'noopener noreferrer']
                                                )
                                                : Html::tag('span', 'Прямой заход', ['class' => 'text-secondary']) ?>
                                        </td>
                                        <td class="small"><?= Html::encode(StringHelper::truncate($visit->user_agent ?: 'Не передан', 68)) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>
