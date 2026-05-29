<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'JagaCost')</title>

    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@mdi/font/css/materialdesignicons.min.css">
</head>
<body>

    @include('partials.guest.navbar')

    <main>
        @yield('content')
    </main>

    @include('partials.guest.footer')

    <x-snackbar />

    <script src="{{ asset('assets/js/auth.js') }}"></script>
</body>
</html>