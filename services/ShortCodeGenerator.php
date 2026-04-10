<?php

declare(strict_types=1);

namespace app\services;

use app\models\ShortUrl;
use RuntimeException;

class ShortCodeGenerator
{
    private const ALPHABET = '23456789abcdefghijkmnopqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ';

    public function __construct(
        private int $length = 8
    ) {
    }

    public function generate(): string
    {
        for ($attempt = 0; $attempt < 20; $attempt++) {
            $code = $this->randomCode();

            if (!ShortUrl::find()->where(['short_code' => $code])->exists()) {
                return $code;
            }
        }

        throw new RuntimeException('Не удалось сгенерировать уникальный короткий код.');
    }

    private function randomCode(): string
    {
        $alphabetMaxIndex = strlen(self::ALPHABET) - 1;
        $result = '';

        for ($index = 0; $index < $this->length; $index++) {
            $result .= self::ALPHABET[random_int(0, $alphabetMaxIndex)];
        }

        return $result;
    }
}
