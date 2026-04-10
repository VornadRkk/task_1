<?php

declare(strict_types=1);

namespace app\models;

use RuntimeException;
use Throwable;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;
use yii\helpers\Url;

class ShortUrl extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%short_url}}';
    }

    public function behaviors(): array
    {
        return [
            'timestamp' => [
                'class' => TimestampBehavior::class,
                'createdAtAttribute' => 'created_at',
                'updatedAtAttribute' => 'updated_at',
                'value' => time(),
            ],
        ];
    }

    public function rules(): array
    {
        return [
            [['original_url', 'short_code'], 'required'],
            [['hits', 'created_at', 'updated_at', 'last_visited_at'], 'integer'],
            [['original_url'], 'string', 'max' => 2048],
            [['short_code'], 'string', 'max' => 12],
            [['short_code'], 'match', 'pattern' => '/^[A-Za-z0-9]+$/'],
            [['short_code'], 'unique'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'original_url' => 'Исходный URL',
            'short_code' => 'Короткий код',
            'hits' => 'Количество переходов',
            'last_visited_at' => 'Последний переход',
            'created_at' => 'Создано',
            'updated_at' => 'Обновлено',
        ];
    }

    public function getVisits(): ActiveQuery
    {
        return $this->hasMany(ShortUrlVisit::class, ['short_url_id' => 'id']);
    }

    public function getAbsoluteShortUrl(): string
    {
        return Url::to(['/short-url/redirect', 'code' => $this->short_code], true);
    }

    public function getStatsUrl(): string
    {
        return Url::to(['/short-url/stats', 'code' => $this->short_code], true);
    }

    public function registerVisit(string $ipAddress, ?string $userAgent = null, ?string $referer = null): void
    {
        $transaction = static::getDb()->beginTransaction();

        try {
            $visit = new ShortUrlVisit([
                'short_url_id' => $this->id,
                'ip_address' => $ipAddress,
                'user_agent' => $userAgent,
                'referer' => $referer,
                'visited_at' => time(),
            ]);

            if (!$visit->save()) {
                throw new RuntimeException('Не удалось сохранить лог перехода.');
            }

            static::updateAllCounters(['hits' => 1], ['id' => $this->id]);
            static::updateAll(['last_visited_at' => time()], ['id' => $this->id]);
            $transaction->commit();
            $this->refresh();
        } catch (Throwable $exception) {
            $transaction->rollBack();
            throw $exception;
        }
    }
}
