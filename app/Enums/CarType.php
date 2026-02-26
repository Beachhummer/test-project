<?php

namespace App\Enums;

use App\Enums\Support\EnumSupport;

enum CarType: string
{
    use EnumSupport;

    case SEDAN = 'sedan';
    case SUV = 'SUV';
    case HATCHBACK = 'hatchback';
    case COUPE = 'coupe';
    case TRACK = 'track';
}
