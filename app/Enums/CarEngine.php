<?php

namespace App\Enums;

use App\Enums\Support\EnumSupport;

enum CarEngine: string
{
    use EnumSupport;

    case PETROL = 'petrol';
    case DIESEL = 'diesel';
    case ELECTRIC = 'electric';
    case HYPBRID = 'hibrid';
}
