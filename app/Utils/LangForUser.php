<?php

namespace App\Utils;

use Illuminate\Support\Facades\Lang;

class LangForUser
{
    public static function get(?string $lang, string $key, array $replace = []): string
    {
        $locale = $lang ?: 'ru';
        return Lang::get($key, $replace, $locale);
    }
}
