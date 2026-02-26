@props([
    'bookings' => [],
])

<x-layouts.admin>
    <x-admin.bookings :bookings="$bookings"></x-admin.bookings>
</x-layouts.admin>
