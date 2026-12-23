<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Staff Karya Notebook</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <nav class="navbar sticky-top" style="background-color: #1e3a5f;">
        <div class="container-fluid">
            <a class="navbar-brand text-white fw-semibold" href="/staff">
                <i class="fas fa-laptop me-2"></i>Karya Notebook - Staff
            </a>
            <div class="d-flex">
                <a href="/" class="btn btn-outline-light btn-sm me-2">
                    <i class="fas fa-store"></i> Katalog
                </a>
                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button class="btn btn-outline-light btn-sm">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container-fluid py-4" style="background-color: #f8fafc; min-height: calc(100vh - 56px);">
        @yield('content')
    </div>

    @include('partials.chatbot', ['chatbotEndpoint' => route('staff.chatbot.ask')])

    @stack('scripts')
</body>
</html>
