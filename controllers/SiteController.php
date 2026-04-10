<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\ShortUrl;
use app\models\ShortenUrlForm;
use app\services\QrCodeGenerator;
use app\services\ShortCodeGenerator;
use app\services\UrlAvailabilityChecker;
use Yii;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\Response;

class SiteController extends Controller
{
    public function behaviors(): array
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'shorten' => ['POST'],
                ],
            ],
        ];
    }

    public function actions(): array
    {
        return [
            'error' => [
                'class' => \yii\web\ErrorAction::class,
            ],
        ];
    }

    public function actionIndex(): string
    {
        return $this->render('index');
    }

    public function actionShorten(): array
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $form = new ShortenUrlForm();
        $form->load(Yii::$app->request->post(), '');

        if (!$form->validate()) {
            return [
                'success' => false,
                'message' => $form->getFirstError('url') ?: 'Не удалось обработать ссылку.',
            ];
        }

        $availabilityChecker = new UrlAvailabilityChecker();

        if (!$availabilityChecker->isAvailable($form->url)) {
            return [
                'success' => false,
                'message' => 'Данный URL не доступен',
            ];
        }

        $shortUrl = ShortUrl::find()
            ->where(['original_url' => $form->url])
            ->orderBy(['id' => SORT_ASC])
            ->one();

        if ($shortUrl === null) {
            $shortUrl = new ShortUrl([
                'original_url' => $form->url,
                'short_code' => (new ShortCodeGenerator())->generate(),
            ]);

            if (!$shortUrl->save()) {
                Yii::error([
                    'message' => 'Не удалось сохранить короткую ссылку.',
                    'errors' => $shortUrl->errors,
                ], __METHOD__);

                return [
                    'success' => false,
                    'message' => 'Не удалось сохранить ссылку в базе.',
                ];
            }
        }

        $shortUrlValue = $shortUrl->getAbsoluteShortUrl();

        return [
            'success' => true,
            'message' => 'Короткая ссылка сформирована.',
            'data' => [
                'originalUrl' => $shortUrl->original_url,
                'shortCode' => $shortUrl->short_code,
                'shortUrl' => $shortUrlValue,
                'qrDataUri' => (new QrCodeGenerator())->generateDataUri($shortUrlValue),
                'statsUrl' => $shortUrl->getStatsUrl(),
                'hits' => (int) $shortUrl->hits,
                'createdAt' => Yii::$app->formatter->asDatetime($shortUrl->created_at),
            ],
        ];
    }
}
