@props([
    'title' => 'Title',
    'href' => '#',
    'icon' => 'nav-icon fas fa-th',
    'badge' => false,
])

<li class="nav-item">
    <a href="{{ $href }}"
       class="nav-link">
        <i class="{{ $icon }}"></i>
        <p>
            {{ $title }}
            {{ $badge ? '<span class="right badge badge-danger">New</span>' : '' }}
        </p>
    </a>
</li>
