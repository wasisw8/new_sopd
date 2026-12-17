<!DOCTYPE html>
<html lang="id" data-theme="light" data-surface="glass" data-palette="glacier">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sign in') — SIMPATDA Sanggau · Clarvo</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Urbanist:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/clarvo.css') }}">
    <script src="{{ asset('js/clarvo.js') }}"></script>
</head>
<body>
<div class="app">
    @yield('content')
</div>
@stack('scripts')
</body>
</html>
