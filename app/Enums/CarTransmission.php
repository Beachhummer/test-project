<?php

namespace App\Enums;

use App\Enums\Support\EnumSupport;

enum CarTransmission: string
{
    use EnumSupport;

    case MANUAL = 'manual';
    case AUTOMATIC = 'automatic';
}
