<?php

namespace App\Utils;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class CodeGenerator
{
    private function getFirstLetters(string $text): string
    {
        $slug = Str::slug($text, ' ');
        $parts = array_values(array_filter(explode(' ', strtoupper($slug))));
        if (count($parts) >= 2) {
            return substr($parts[0], 0, 1) . substr($parts[1], 0, 1);
        }

        $first = $parts[0] ?? 'X';
        return str_repeat(substr($first, 0, 1), 2);
    }

    public function generateCode(array $parts): string
    {
        $partsLetters = [];
        foreach ($parts as $part) {
            $partsLetters[] = $this->getFirstLetters($part);
        }
        $random = random_int(100, 999);
        $month = now()->format('m');
        $year = now()->format('Y');

        return implode('-', $partsLetters) . "-{$random}-{$month}-{$year}";
    }

    public function generateUniqueCode(array $parts, $model_class): string
    {
        $model = new $model_class();
        for ($i = 0; $i < 5; $i++) {
            $code = $this->generateCode($parts);
            if (!$model::where('code', $code)->exists()) {
                return $code;
            }
        }

        $base = $this->generateCode($parts);
        $suffix = random_int(10, 99);
        return "{$base}{$suffix}";
    }
}
