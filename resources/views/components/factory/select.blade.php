<div class="form-group">
    <label for="{{ $name }}">{{ $label }}</label>
    <select id="{{ $name }}"
            name="{{ $name }}"
            {{ $attributes->merge(['class' => 'form-control select2bs4']) }}>
        @foreach ($options as $value => $text)
            <option value="{{ $value }}"
                    @selected($value == $selected)>
                {{ $text }}
            </option>
        @endforeach
    </select>
</div>
