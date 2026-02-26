<?php

use Carbon\Carbon;

if (!function_exists('split_date_range')) {
    function split_date_range(string $dateRange): array
    {
      list($startDate, $endDate) = explode(' - ', $dateRange);
      $startDate = Carbon::createFromFormat('d/m/Y', $startDate)->format('Y-m-d');
      $endDate = Carbon::createFromFormat('d/m/Y', $endDate)->format('Y-m-d');

      return [$startDate, $endDate];
    }
}
