<x-layouts.admin>
    <x-car-from title="Update Car Form"
                uri="/admin/update/car/{{ $car->id }}"
                :car="$car"
                :js="$js"></x-car-from>
</x-layouts.admin>
