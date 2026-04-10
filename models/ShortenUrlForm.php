<?php

declare(strict_types=1);

namespace app\models;

use yii\base\Model;

class ShortenUrlForm extends Model
{
    public string $url = '';

    public function rules(): array
    {
        return [
            [['url'], 'filter', 'filter' => 'trim'],
            [['url'], 'required'],
            [['url'], 'string', 'max' => 2048],
            [['url'], 'validateHttpUrl'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'url' => 'URL',
        ];
    }

    public function validateHttpUrl(string $attribute): void
    {
        if ($this->hasErrors($attribute)) {
            return;
        }

        if (!filter_var($this->$attribute, FILTER_VALIDATE_URL)) {
            $this->addError($attribute, 'Укажите корректный URL.');
            return;
        }

        $scheme = strtolower((string) parse_url($this->$attribute, PHP_URL_SCHEME));

        if (!in_array($scheme, ['http', 'https'], true)) {
            $this->addError($attribute, 'Разрешены только ссылки с протоколом http или https.');
        }
    }
}
