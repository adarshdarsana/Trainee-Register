<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'Training Register'))</title>

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body class="bg-light">
    <div class="min-vh-100 d-flex flex-column justify-content-center align-items-center py-4 px-3">
        <div class="text-center mb-3">
            <a href="{{ url('/') }}" class="text-decoration-none text-dark">
                <i class="bi bi-journal-text fs-1 d-block mb-1"></i>
                <h1 class="h4 fw-bold mb-0">Training Register (Proforma-A)</h1>
            </a>
        </div>

        <div class="card shadow-sm w-100" style="max-width: 440px;">
            <div class="card-body p-4">
                @yield('content')
            </div>
        </div>
    </div>
</body>
</html>
