@props([
    'name' => 'Admin',
    'img' => '/assets/img/AdminLTELogo.png',
])

<!-- Sidebar user panel -->
<div class="user-panel mt-3 pb-3 mb-3 d-flex">
    <div class="image">
        <img src="{{ $img }}"
             class="img-circle elevation-2"
             alt="{{ $name }} user image">
    </div>
    <div class="info">
        <a href="#"
           class="d-block">{{ $name }}</a>
    </div>
</div>
