<?php

namespace App\Enums\Support;

trait EnumSupport
{
    public static function options(): array
    {
        return array_column(self::cases(), 'name', 'value');
    }
}
