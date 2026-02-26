<?php

namespace App\Enums;

use App\Enums\Support\EnumSupport;

enum CarStatus: int
{
  use EnumSupport;

  case INACTIVE = 0;
  case ACTIVE = 1;

  public function label(): string
  {
    return match($this) {
        self::ACTIVE => 'Active',
        self::INACTIVE => 'Inactive',
    };
  }
}
