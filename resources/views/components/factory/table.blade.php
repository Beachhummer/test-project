@props([
    'id' => 'table',
    'index' => 1,
    'editable' => false,
    'edit' => 'car',
])

<table $id="{{ $id }}"
       {{ $attributes->merge(['class' => 'table table-hover text-nowrap']) }}>
    <thead>
        <tr>
            <th>#</th>
            @foreach ($titles as $title)
                <th>{{ $title }}</th>
            @endforeach
            @if ($editable)
                <th></th>
            @endif
        </tr>
    </thead>
    <tbody>
        @foreach ($rows as $key => $row)
            <tr data-id="_{{ $row['id'] }}">
                <th>{{ $index++ }}</th>
                @foreach ($items as $item)
                    @if ($item == 'status')
                        <td class="text-center">
                            <i
                               class="{{ $row['status'] ? 'fas fa-check text-success' : 'fas fa-times text-danger' }}"></i>
                        </td>
                    @elseif ($item == 'image_path')
                        <td class="text-center">
                            <i
                               class="fas fa-image {{ !empty($row['image_path']) ? 'text-success' : 'text-danger' }}"></i>
                        </td>
                    @else
                        <td>
                            {{ $row[$item] }}
                        </td>
                    @endif
                @endforeach
                @if ($editable)
                    <td>
                        <a href="/admin/update/{{ $edit }}/{{ $row['id'] }}"
                           class="btn btn-sm btn-success">
                            Edit
                        </a>
                    </td>
                @endif
            </tr>
        @endforeach
    </tbody>
</table>
