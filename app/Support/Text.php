<?php

namespace App\Support;

use Illuminate\Support\Str;

class Text
{
    public static function excerpt(?string $html, int $limit = 120): string
    {
        $text = str_replace(['</p>', '<br>', '<br/>', '<br />', '</li>', '</h2>', '</h3>'], ' ', (string) $html);
        $text = html_entity_decode(strip_tags($text));

        return Str::limit(Str::squish($text), $limit);
    }
}
