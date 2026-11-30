<?php
namespace App\Support;
final class Arabic {
    public static function normalize(string $value): string
    {
        $value = strtr(mb_strtolower($value), ['أ'=>'ا','إ'=>'ا','آ'=>'ا','ٱ'=>'ا','ى'=>'ي']);
        $value = preg_replace('/[\p{M}ـ]+/u', '', $value);
        return trim(preg_replace('/[^\p{L}\p{N}]+/u', ' ', $value));
    }
}
