<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\ShortUrl;
use Throwable;
use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Request;
use yii\web\Response;

class ShortUrlController extends Controller
{
    public function actionRedirect(string $code): Response
    {
        $model = $this->findModel($code);
        $request = Yii::$app->request;

        try {
            $model->registerVisit(
                $this->resolveClientIp($request),
                $request->userAgent,
                $request->referrer
            );
        } catch (Throwable $exception) {
            Yii::error($exception->getMessage(), __METHOD__);
        }

        return $this->redirect($model->original_url);
    }

    public function actionStats(string $code): string
    {
        $model = $this->findModel($code);
        $visits = $model->getVisits()
            ->orderBy(['visited_at' => SORT_DESC])
            ->limit(50)
            ->all();

        return $this->render('stats', [
            'model' => $model,
            'visits' => $visits,
        ]);
    }

    protected function findModel(string $code): ShortUrl
    {
        $model = ShortUrl::findOne(['short_code' => $code]);

        if ($model === null) {
            throw new NotFoundHttpException('Короткая ссылка не найдена.');
        }

        return $model;
    }

    protected function resolveClientIp(Request $request): string
    {
        foreach (['CF-Connecting-IP', 'X-Forwarded-For', 'X-Real-IP'] as $headerName) {
            $headerValue = $request->headers->get($headerName);

            if (!$headerValue) {
                continue;
            }

            foreach (array_map('trim', explode(',', $headerValue)) as $candidate) {
                if (filter_var($candidate, FILTER_VALIDATE_IP)) {
                    return $candidate;
                }
            }
        }

        return $request->userIP ?: '0.0.0.0';
    }
}
