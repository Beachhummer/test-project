@props([
    'img' => '/assets/img/AdminLTELogo.png',
    'imgAlt' => 'AdminLTELogo',
])

<!-- Preloader -->
<div class="preloader flex-column justify-content-center align-items-center">
    <img class="animation__shake"
         src="{{ asset($img) }}"
         alt="{{ $imgAlt }}"
         height="60"
         width="60">
</div>
