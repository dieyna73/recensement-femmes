<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Tableau de bord') | {{ config('andu_demo.name') }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('andu/andu.css') }}">
</head>
<body>
<div class="app-shell">
    @include('andu.partials.sidebar')
    <div class="app-main">
        @include('andu.partials.header')
        <main class="page-wrap" id="main-content">
            @include('andu.partials.alerts')
            @yield('content')
            @include('andu.partials.footer')
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script src="{{ asset('andu/andu.js') }}"></script>
@stack('scripts')
</body>
</html>
