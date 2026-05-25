<!DOCTYPE html>
<html>

<head>
    <title>@yield('title')</title>

    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@mdi/font/css/materialdesignicons.min.css">
</head>

<body>
    <div class="dashboard-layout">
        @include('partials.sidebar', ['sidebar' => 'tenant-owner'])

        <div class="dashboard-main">
            @include('partials.navbar')

            <main class="dashboard-content">
                @yield('content')
            </main>

            @include('partials.footer')
        </div>
    </div>

    <x-snackbar />

    <script src="{{ asset('assets/js/modal.js') }}"></script>
    <script src="{{ asset('assets/js/currency.js') }}"></script>
    <script src="{{ asset('assets/js/sidebar.js') }}"></script>
</body>

</html>