<?php

declare(strict_types=1);

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Сервис коротких ссылок + QR';
$shortenUrl = Url::to(['/site/shorten']);
?>
<section class="hero-section py-5">
    <div class="container">
        <div class="row g-4 align-items-stretch">
            <div class="col-lg-6">
                <div class="surface-card hero-card h-100 p-4 p-lg-5">
                    <span class="eyebrow">Тестовое задание</span>
                    <h1 class="display-6 mt-3 mb-3">Сервис коротких ссылок с QR-кодом, редиректом и логированием переходов.</h1>
                    <p class="lead text-secondary mb-4">
                        Форма валидирует URL, проверяет доступность ресурса, сохраняет исходную ссылку в базу
                        и через Ajax возвращает короткий адрес вместе с QR-кодом без перезагрузки страницы.
                    </p>

                    <div class="hero-metrics">
                        <div class="metric-card">
                            <span class="metric-value">Ajax</span>
                            <span class="metric-label">без перезагрузки</span>
                        </div>
                        <div class="metric-card">
                            <span class="metric-value">QR PNG</span>
                            <span class="metric-label">без сторонних API</span>
                        </div>
                        <div class="metric-card">
                            <span class="metric-value">IP logs</span>
                            <span class="metric-label">счётчик переходов</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="surface-card form-card h-100 p-4 p-lg-5">
                    <div class="mb-4">
                        <span class="eyebrow">Создание ссылки</span>
                        <h2 class="h3 mt-2 mb-2">Введите исходный URL</h2>
                        <p class="text-secondary mb-0">
                            Поддерживаются только адреса со схемой <code>http://</code> или <code>https://</code>.
                        </p>
                    </div>

                    <form id="shortener-form" class="row g-3" data-endpoint="<?= Html::encode($shortenUrl) ?>" novalidate>
                        <div class="col-12">
                            <label class="form-label fw-semibold" for="source-url">Ссылка</label>
                            <input
                                id="source-url"
                                class="form-control form-control-lg"
                                type="url"
                                name="url"
                                placeholder="https://example.com/articles/123"
                                autocomplete="off"
                                required
                            >
                        </div>

                        <div class="col-sm-auto">
                            <button id="submit-button" class="btn btn-dark btn-lg px-4" type="submit">OK</button>
                        </div>

                        <div class="col-sm">
                            <div class="form-text pt-sm-2">
                                После успешной проверки сервис покажет QR-код, короткую ссылку и переход на страницу статистики.
                            </div>
                        </div>
                    </form>

                    <div id="result-panel" class="d-none"></div>

                    <div class="row g-3 mt-2">
                        <div class="col-md-6">
                            <div class="hint-box">
                                Для редиректа используется отдельный контроллер с записью внешнего IP и referer.
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="hint-box">
                                Страница статистики показывает счётчик переходов и последние логи по каждой короткой ссылке.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
