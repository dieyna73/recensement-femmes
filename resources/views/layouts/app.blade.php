<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>
        @yield('title', 'Tableau de bord')
        | Recensement des Femmes
    </title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
          rel="stylesheet">

    <link rel="stylesheet"
          href="{{ asset('css/dashboard.css') }}">

    @stack('styles')
</head>

<body>

<div class="app-shell">

    @include('partials.sidebar')

    <main class="main-content">

        @include('partials.header')

        <div class="page-wrap">

            @yield('content')

            @include('partials.footer')

        </div>

    </main>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>

<script src="{{ asset('js/dashboard.js') }}"></script>

@stack('scripts')

</body>
</html>