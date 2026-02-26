@props([
    'title' => 'Admin',
])

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>

    <x-admin.inc-header />

</head>

<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">

        <x-admin.pre-loader />

        <x-admin.navbar />

        <x-admin.sidebar />

        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">
            <!-- Main content -->
            <section class="content py-3">
                <div class="container-fluid">

                    {{ $slot }}

                </div><!-- /.container-fluid -->
            </section><!-- /.content -->
        </div><!-- /.content-wrapper -->


        <!-- Control Sidebar -->
        <aside class="control-sidebar control-sidebar-dark">
            <!-- Control sidebar content goes here -->
        </aside><!-- /.control-sidebar -->
    </div><!-- ./wrapper -->

    <x-admin.footer />

    <x-admin.inc-footer />

    @yield('scripts')

</body>

</html>
