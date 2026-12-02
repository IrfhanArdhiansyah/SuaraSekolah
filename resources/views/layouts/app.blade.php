<!DOCTYPE html>
<html lang="@yield('html-lang', str_replace('_', '-', app()->getLocale()))">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'SuaraSekolah - Platform Aspirasi Digital Siswa')</title>
    {{-- Google Fonts: Plus Jakarta Sans --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400..800&display=swap" rel="stylesheet">
    {{-- tabler --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/core@1.4.0/dist/css/tabler.min.css" />
    {{-- font awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css"
        integrity="sha512-QeR2VH+lsBE5LSAe1Q5EnTBbe7XTBubt8dG93Y7gidSgdMCr8nVqKcfKAMyN96SV8KDbZVTDXChatu5G2KQGzg=="
        crossorigin="anonymous" referrerpolicy="no-referrer">
    {{-- jQuery --}}
    <script src="https://code.jquery.com/jquery-3.7.1.slim.js"
        integrity="sha256-UgvvN8vBkgO0luPSUl2s8TIlOSYRoGFAX4jlCIm9Adc=" crossorigin="anonymous"></script>
    {{-- slick css --}}
    <link rel="stylesheet" type="text/css" href="//cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css" />
    <link rel="stylesheet" type="text/css" href="//cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css" />
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ filemtime(public_path('css/style.css')) }}">
    <style>
        .navbar .navbar-collapse {
            visibility: visible;
        }
    </style>
    <noscript>
        <style>
            .reveal-up, .reveal-left, .reveal-right, .reveal-fade {
                opacity: 1 !important;
                transform: none !important;
            }
        </style>
    </noscript>
    @stack('styles')
</head>

<body class="@yield('body-class') {{ request()->routeIs('home') ? 'is-home-page' : '' }}">

    @php
        $isAuthPage = request()->routeIs('login', 'register');
        $isStudentPage = request()->routeIs('dashboard', 'kirim-aspirasi', 'aspirasi-saya*', 'notifikasi', 'profil', 'admin.*');
    @endphp

    @unless ($isAuthPage || $isStudentPage)
        <x-navbar />
    @endunless

    @if (!request()->routeIs('dashboard', 'home', 'profil', 'admin.*') && !$isAuthPage && (session('success') || session('error')))
        <div class="container-xl pt-3 mt-3">
            <x-flash-alert />
        </div>
    @endif

    @yield('content')

    @if (!request()->routeIs('dashboard', 'kirim-aspirasi', 'aspirasi-saya*', 'notifikasi', 'profil', 'admin.*') && !$isAuthPage)
        <x-footer />
    @endif

    @unless ($isAuthPage || $isStudentPage)
        {{-- Floating Back to Top Button --}}
        <button class="back-to-top" id="backToTop" type="button" aria-label="Kembali ke atas">
            <x-icon name="arrow-up" aria-hidden="true" />
        </button>
    @endunless
    {{-- CDN Tabler --}}
    <script src="https://cdn.jsdelivr.net/npm/@tabler/core@1.4.0/dist/js/tabler.min.js"></script>
    {{-- Slick CDN --}}
    <script type="text/javascript" src="//cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
    @vite('resources/js/app.js')
    @stack('scripts')
    <script>
        document.querySelectorAll('[data-password-toggle]').forEach((toggle) => {
            const passwordInput = document.getElementById(toggle.getAttribute('aria-controls'));

            if (!passwordInput) return;

            toggle.addEventListener('click', () => {
                const isVisible = passwordInput.type === 'text';
                passwordInput.type = isVisible ? 'password' : 'text';
                toggle.setAttribute('aria-label', isVisible ? 'Tampilkan password' : 'Sembunyikan password');
                toggle.setAttribute('aria-pressed', String(!isVisible));
            });
        });
    </script>
</body>

</html>
