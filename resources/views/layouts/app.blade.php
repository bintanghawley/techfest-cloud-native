<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#202429">
    <title>@yield('title', 'Project Registry') | Techfest 2026</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script src="{{ asset('js/app.js') }}" defer></script>
</head>
<body>
    <header class="site-header">
        <div class="shell header-inner">
            <a class="brand" href="{{ route('projects.index') }}" aria-label="Techfest Project Registry home">
                <span class="brand-mark" aria-hidden="true">T<span>.</span></span>
                <span>TECHFEST <strong>2026</strong></span>
            </a>
            <span class="school-name">SMK Telkom Sidoarjo</span>
        </div>
    </header>

    <main class="shell page-content">
        @if (session('success'))
            <div class="notice" role="status">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="shell footer-inner">
            <span>Techfest Project Registry</span>
            <span>Cloud Native · SMK Telkom Sidoarjo</span>
        </div>
    </footer>
</body>
</html>
