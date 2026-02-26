@props([
    'img' => '/assets/img/AdminLTELogo.png',
    'imgAlt' => 'AdminLTE Logo',
])

<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">

    <!-- Sidebar -->
    <div class="sidebar">

        <x-admin.sidebar-user name="Teszt Jakab"
                              img="{{ asset($img) }}" />

        <x-admin.sidebar-nav />

    </div><!-- /.sidebar -->

</aside>
