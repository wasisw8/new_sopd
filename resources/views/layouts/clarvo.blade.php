<!DOCTYPE html>
<html lang="id" data-theme="light" data-surface="glass" data-density="normal" data-palette="glacier">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Overview') — SIMPATDA Sanggau · Clarvo</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Urbanist:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @php
        $vCss = @filemtime(public_path('css/clarvo.css')) ?: 1;
        $vJs = @filemtime(public_path('js/clarvo.js')) ?: 1;
        $vDt = @filemtime(public_path('js/clarvo-datatable.js')) ?: 1;
    @endphp
    <link rel="stylesheet" href="{{ asset('css/clarvo.css') }}?v={{ $vCss }}">
    <script src="{{ asset('js/clarvo.js') }}?v={{ $vJs }}"></script>
    <script src="{{ asset('js/clarvo-datatable.js') }}?v={{ $vDt }}"></script>
    @stack('styles')
</head>
<body>
<div class="app">
    <div id="clarvo-frame" class="frame">
        @include('layouts.partials.sidebar')

        <main class="main-col">
            @include('layouts.partials.topbar')
            @include('layouts.partials.flash')

            @yield('content')
        </main>
    </div>

    @include('layouts.partials.mobile-nav')
    @include('layouts.partials.command-palette')
</div>

@stack('scripts')
</body>
</html>
