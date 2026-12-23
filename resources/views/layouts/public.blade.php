<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name')) - Karya Notebook Komputer</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f8fafc]">
    <nav class="navbar navbar-expand-lg sticky-top" style="background-color: #1e3a5f;" data-bs-theme="dark">
        <div class="container">
            <a class="navbar-brand fw-semibold" href="/">
                <i class="fas fa-laptop me-2"></i>Karya Notebook
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                    <li class="nav-item">
                        <a class="nav-link" href="/">Katalog</a>
                    </li>
                    @auth
                        @if (Auth::user()->isAdmin())
                            <li class="nav-item">
                                <a class="nav-link" href="/admin">Dashboard</a>
                            </li>
                        @elseif (Auth::user()->isStaff())
                            <li class="nav-item">
                                <a class="nav-link" href="/staff">Dashboard</a>
                            </li>
                        @endif
                        <li class="nav-item">
                            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                @csrf
                                <button type="submit" class="nav-link btn btn-link border-0 py-2 text-white">Logout</button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="btn rounded-pill px-3 text-white" href="{{ route('login') }}" style="background-color: #1a73e8;">Login</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="text-white text-center py-4" style="background-color: #1e3a5f;">
        <p class="mb-0 small">&copy; {{ date('Y') }} Karya Notebook Komputer</p>
    </footer>

    @include('partials.chatbot', ['chatbotEndpoint' => route('chatbot.ask')])

    @stack('scripts')
</body>
</html>
