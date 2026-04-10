(function ($) {
    'use strict';

    function escapeHtml(value) {
        return $('<div>').text(value === null || value === undefined ? '' : String(value)).html();
    }

    $(function () {
        var $form = $('#shortener-form');

        if (!$form.length) {
            return;
        }

        var $button = $('#submit-button');
        var $input = $('#source-url');
        var $panel = $('#result-panel');
        var endpoint = $form.data('endpoint');
        var csrfToken = $('meta[name="csrf-token"]').attr('content');

        function setLoading(isLoading) {
            $button.prop('disabled', isLoading);
            $button.html(
                isLoading
                    ? '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Проверяем...'
                    : 'OK'
            );
        }

        function renderError(message) {
            $panel.removeClass('d-none').html(
                '<div class="alert alert-danger mt-4 mb-0" role="alert">' + escapeHtml(message) + '</div>'
            );
        }

        function renderSuccess(data) {
            var html = [
                '<div class="result-card">',
                '    <div class="result-qr">',
                '        <img src="' + escapeHtml(data.qrDataUri) + '" alt="QR код короткой ссылки">',
                '    </div>',
                '    <div class="result-body">',
                '        <span class="eyebrow">Результат</span>',
                '        <h3 class="h4 mt-2 mb-3">Короткая ссылка готова</h3>',
                '        <div class="result-links mb-3">',
                '            <div class="mb-3">',
                '                <span class="result-label">Короткая ссылка</span>',
                '                <a href="' + escapeHtml(data.shortUrl) + '" target="_blank" rel="noopener noreferrer">' + escapeHtml(data.shortUrl) + '</a>',
                '            </div>',
                '            <div>',
                '                <span class="result-label">Исходный URL</span>',
                '                <a href="' + escapeHtml(data.originalUrl) + '" target="_blank" rel="noopener noreferrer">' + escapeHtml(data.originalUrl) + '</a>',
                '            </div>',
                '        </div>',
                '        <div class="result-meta mb-3">',
                '            <span>Код: <code>' + escapeHtml(data.shortCode) + '</code></span>',
                '            <span>Переходов: <strong>' + escapeHtml(data.hits) + '</strong></span>',
                '            <span>Создано: ' + escapeHtml(data.createdAt) + '</span>',
                '        </div>',
                '        <a class="btn btn-outline-dark" href="' + escapeHtml(data.statsUrl) + '">Открыть статистику</a>',
                '    </div>',
                '</div>'
            ];

            $panel.removeClass('d-none').html(html.join(''));
        }

        $form.on('submit', function (event) {
            event.preventDefault();

            if (!endpoint) {
                renderError('Не настроен Ajax-обработчик.');
                return;
            }

            var url = $.trim($input.val());

            if (!url) {
                renderError('Введите URL для сокращения.');
                $input.trigger('focus');
                return;
            }

            setLoading(true);
            $panel.addClass('d-none').empty();

            $.ajax({
                url: endpoint,
                method: 'POST',
                dataType: 'json',
                data: {
                    url: url,
                    _csrf: csrfToken
                }
            })
                .done(function (response) {
                    if (!response || response.success !== true || !response.data) {
                        renderError(response && response.message ? response.message : 'Сервис вернул неизвестный ответ.');
                        return;
                    }

                    renderSuccess(response.data);
                })
                .fail(function (xhr) {
                    var message = 'Не удалось выполнить запрос.';

                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        message = xhr.responseJSON.message;
                    }

                    renderError(message);
                })
                .always(function () {
                    setLoading(false);
                });
        });
    });
})(jQuery);
