<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BaseJsonResource extends JsonResource
{
    public static bool $wrapForCollections = true;

    public static function withoutWrappingForSingle(): void
    {
        static::withoutWrapping();
    }

    public static function collection($resource)
    {
        static::$wrap = 'data'; // включаем обёртку только для коллекций
        return parent::collection($resource);
    }

    public function toResponse($request)
    {
        // Если это одиночный ресурс — убираем обертку
        static::withoutWrapping();

        return parent::toResponse($request);
    }
}
