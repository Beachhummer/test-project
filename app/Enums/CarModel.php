<?php

namespace App\Enums;

use App\Enums\Support\EnumSupport;

enum CarModel: string
{
    use EnumSupport;

    case AUDI = 'audi';
    case BMW = 'BMW';
    case DACIA = 'dacia';
    case FORD = 'ford';
    case OPEL = 'opel';
    case VW = 'vw';
}
