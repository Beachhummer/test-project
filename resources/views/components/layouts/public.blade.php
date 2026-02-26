@props([
    'cars' => [],
    'car' => null,
    'dateRange' => '',
    'days' => null,
    'fullPrice' => null,
    'scrollTo' => '',
])

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0"
          name="viewport">
    <title>{{ config('app_name') }}</title>
    <meta name="description"
          content="">
    <meta name="keywords"
          content="">

    <x-public.inc-header />
</head>

<body class="index-page">

    <x-public.header />

    <x-public.hero />

    <main class="main">

        <x-public.date-picker :dateRange="$dateRange" />

        <x-car-listing :cars="$cars"
                       :dateRange="$dateRange"
                       :scrollTo="$scrollTo" />

        <x-public.book-a-car :car="$car"
                             :dateRange="$dateRange"
                             :days="$days"
                             :fullPrice="$fullPrice"
                             :scrollTo="$scrollTo" />

        <x-public.contact-us />

    </main>

    <x-public.footer />

    <x-public.scroll-to-top />

    <x-public.inc-footer />

    @if (isset($scrollTo))
        <script>
            window.location.hash = "{{ $scrollTo }}";
        </script>
    @endif

</body>

</html>
