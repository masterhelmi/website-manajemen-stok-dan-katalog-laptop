<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Admin Karya Notebook</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="d-flex" style="min-height: 100vh;">
        <div class="d-none d-md-flex flex-column flex-shrink-0" style="width: 250px; background-color: #1e3a5f;">
            <a href="/admin" class="d-flex align-items-center text-white text-decoration-none py-3 px-3 border-bottom border-white-50">
                <i class="fas fa-laptop me-2"></i>
                <span class="fw-semibold">Karya Notebook</span>
            </a>
            <ul class="nav nav-pills flex-column mt-3 px-2">
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link @if(request()->routeIs('admin.dashboard')) active bg-white text-dark @endif" style="color: rgba(255,255,255,.65);">
                        <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.products.index') }}" class="nav-link @if(request()->routeIs('admin.products.*')) active bg-white text-dark @endif" style="color: rgba(255,255,255,.65);">
                        <i class="fas fa-box me-2"></i>Produk
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.categories.index') }}" class="nav-link @if(request()->routeIs('admin.categories.*')) active bg-white text-dark @endif" style="color: rgba(255,255,255,.65);">
                        <i class="fas fa-tags me-2"></i>Kategori
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.stock.index') }}" class="nav-link @if(request()->routeIs('admin.stock.*')) active bg-white text-dark @endif" style="color: rgba(255,255,255,.65);">
                        <i class="fas fa-warehouse me-2"></i>Stok
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.orders.index') }}" class="nav-link @if(request()->routeIs('admin.orders.*')) active bg-white text-dark @endif" style="color: rgba(255,255,255,.65);">
                        <i class="fas fa-shopping-cart me-2"></i>Pesanan
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.users.index') }}" class="nav-link @if(request()->routeIs('admin.users.*')) active bg-white text-dark @endif" style="color: rgba(255,255,255,.65);">
                        <i class="fas fa-users me-2"></i>User
                    </a>
                </li>
            </ul>
            <div class="mt-auto px-3 py-3 border-top border-white-50">
                <a href="/" class="text-decoration-none small" style="color: rgba(255,255,255,.65);">
                    <i class="fas fa-arrow-left me-1"></i>Kembali ke Katalog
                </a>
                <form method="POST" action="{{ route('logout') }}" class="mt-2">
                    @csrf
                    <button class="btn btn-link text-decoration-none small p-0" style="color: rgba(255,255,255,.65);">
                        <i class="fas fa-sign-out-alt me-1"></i>Logout
                    </button>
                </form>
            </div>
        </div>

        <div class="d-md-none fixed-bottom" style="background-color: #1e3a5f; z-index: 1030;">
            <div class="d-flex justify-content-around py-2">
                <a href="{{ route('admin.dashboard') }}" class="text-center text-decoration-none small" style="color: rgba(255,255,255,.65);">
                    <i class="fas fa-tachometer-alt d-block"></i>Dashboard
                </a>
                <a href="{{ route('admin.products.index') }}" class="text-center text-decoration-none small" style="color: rgba(255,255,255,.65);">
                    <i class="fas fa-box d-block"></i>Produk
                </a>
                <a href="{{ route('admin.categories.index') }}" class="text-center text-decoration-none small" style="color: rgba(255,255,255,.65);">
                    <i class="fas fa-tags d-block"></i>Kategori
                </a>
                <a href="{{ route('admin.stock.index') }}" class="text-center text-decoration-none small" style="color: rgba(255,255,255,.65);">
                    <i class="fas fa-warehouse d-block"></i>Stok
                </a>
                <a href="{{ route('admin.orders.index') }}" class="text-center text-decoration-none small" style="color: rgba(255,255,255,.65);">
                    <i class="fas fa-shopping-cart d-block"></i>Pesanan
                </a>
                <a href="{{ route('admin.users.index') }}" class="text-center text-decoration-none small" style="color: rgba(255,255,255,.65);">
                    <i class="fas fa-users d-block"></i>User
                </a>
                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button class="text-center text-decoration-none small border-0 bg-transparent p-0" style="color: rgba(255,255,255,.65);">
                        <i class="fas fa-sign-out-alt d-block"></i>Logout
                    </button>
                </form>
            </div>
        </div>

        <div class="flex-grow-1 p-4" style="background-color: #f8fafc;">
            @yield('content')
        </div>
    </div>

    @stack('scripts')
</body>
</html>
