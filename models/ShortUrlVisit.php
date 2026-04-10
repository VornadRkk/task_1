<?php

declare(strict_types=1);

namespace app\models;

use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

class ShortUrlVisit extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%short_url_visit}}';
    }

    public function rules(): array
    {
        return [
            [['short_url_id', 'ip_address', 'visited_at'], 'required'],
            [['short_url_id', 'visited_at'], 'integer'],
            [['ip_address'], 'string', 'max' => 45],
            [['referer'], 'string', 'max' => 2048],
            [['user_agent'], 'string', 'max' => 1024],
            [['short_url_id'], 'exist', 'skipOnError' => true, 'targetClass' => ShortUrl::class, 'targetAttribute' => ['short_url_id' => 'id']],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'ip_address' => 'Внешний IP',
            'referer' => 'Referer',
            'user_agent' => 'User-Agent',
            'visited_at' => 'Дата перехода',
        ];
    }

    public function getShortUrl(): ActiveQuery
    {
        return $this->hasOne(ShortUrl::class, ['id' => 'short_url_id']);
    }
}
