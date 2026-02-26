@props([
    'cars' => [],
    'car' => null,
    'dateRange' => '',
    'days' => null,
    'fullPrice' => null,
    'scrollTo' => 'hero',
])

<x-layouts.public :car="$car"
                  :cars="$cars"
                  :dateRange="$dateRange"
                  :days="$days"
                  :fullPrice="$fullPrice"
                  :scrollTo="$scrollTo">
</x-layouts.public>
