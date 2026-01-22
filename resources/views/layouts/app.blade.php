<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laundry Management') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Additional Styles -->
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body style="font-family: var(--font-family); -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale; background-color: var(--gray-50);">
    <div style="min-height: 100vh;">
        <!-- Navigation -->
        <nav style="background-color: var(--white); box-shadow: var(--shadow-lg); border-bottom: 1px solid var(--gray-200);">
            <div style="max-width: 1280px; margin: 0 auto; padding: 0 var(--spacing);">
                <div style="display: flex; justify-content: space-between; align-items: center; height: 4rem;">
                    <div style="display: flex;">
                        <!-- Logo -->
                        <div style="flex-shrink: 0; display: flex; align-items: center;">
                            <a href="{{ url('/') }}" style="display: flex; align-items: center; text-decoration: none;">
                                <div style="width: 2rem; height: 2rem; background: var(--gradient-primary); border-radius: var(--border-radius); display: flex; align-items: center; justify-content: center; margin-right: 0.75rem;">
                                    <svg style="width: 1.25rem; height: 1.25rem; color: var(--white);" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                    </svg>
                                </div>
                                <span style="font-size: 1.25rem; font-weight: 700; color: var(--primary-700);">LaundryPro</span>
                            </a>
                        </div>

                        <!-- Navigation Links -->
                        <div style="display: flex; gap: 2rem; margin-left: 2.5rem;" class="nav-links">
                            @auth
                                @if(auth()->user()->role === 'admin')
                                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}">
                                        Dashboard
                                    </a>
                                    <a href="{{ route('admin.services.index') }}" class="nav-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
                                        Services
                                    </a>
                                    <a href="{{ route('admin.orders.index') }}" class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                                        Orders
                                    </a>
                                @else
                                    <a href="{{ route('user.dashboard') }}" class="nav-link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
                                        Dashboard
                                    </a>
                                    <a href="{{ route('user.services') }}" class="nav-link {{ request()->routeIs('user.services') ? 'active' : '' }}">
                                        Services
                                    </a>
                                @endif
                                <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                                    @csrf
                                    <button type="submit" class="nav-link" style="background: none; border: none; cursor: pointer; color: var(--gray-700); font-weight: 500; padding: 0.5rem 1rem; border-radius: var(--border-radius); transition: all 250ms ease;" onmouseover="this.style.color='var(--primary-600); this.style.backgroundColor='var(--primary-50)'" onmouseout="this.style.color='var(--gray-700); this.style.backgroundColor='transparent'">
                                        Logout
                                    </button>
                                </form>
                            @endauth
                        </div>
                    </div>

                    <!-- Settings Dropdown -->
                    <div style="display: none; align-items: center; margin-left: 1.5rem;" class="user-menu">
                        @auth
                            <div style="margin-left: 0.75rem;">
                                <div style="display: flex; align-items: center; gap: 1rem;">
                                    <span style="font-size: 0.875rem; color: var(--gray-700);">{{ auth()->user()->name }}</span>
                                    <span class="badge badge-primary" style="text-transform: capitalize;">
                                        {{ auth()->user()->role }}
                                    </span>
                                    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-secondary" style="font-size: 0.875rem; padding: 0.5rem 1rem;">
                                            Logout
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @else
                            <div style="display: flex; align-items: center; gap: 1rem;">
                                <a href="{{ route('login') }}" style="color: var(--gray-500); font-size: 0.875rem; font-weight: 500; text-decoration: none;" onmouseover="this.style.color='var(--gray-700)'" onmouseout="this.style.color='var(--gray-500)'">Login</a>
                                <a href="{{ route('register') }}" class="btn btn-primary" style="font-size: 0.875rem;">Register</a>
                            </div>
                        @endauth
                    </div>

                    <!-- Mobile menu button -->
                    <div style="margin-right: -0.5rem; display: flex; align-items: center;" class="mobile-menu">
                        <button type="button" class="mobile-menu-btn" aria-label="Toggle menu">
                            <svg style="width: 1.5rem; height: 1.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Page Content -->
        <main style="flex: 1;">
            @yield('content')
        </main>
    </div>

    <!-- Flash Messages -->
    @if (session('success'))
        <div x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 4000)" style="position: fixed; bottom: 1rem; right: 1rem; background-color: var(--secondary-500); color: var(--white); padding: 1rem 1.5rem; border-radius: var(--border-radius); box-shadow: var(--shadow-lg); z-index: 50;">
            <div style="display: flex; align-items: center;">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                {{ session('success') }}
            </div>
        </div>
    @endif

    @if (session('error'))
        <div x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 4000)" style="position: fixed; bottom: 1rem; right: 1rem; background-color: var(--status-cancelled); color: var(--white); padding: 1rem 1.5rem; border-radius: var(--border-radius); box-shadow: var(--shadow-lg); z-index: 50;">
            <div style="display: flex; align-items: center;">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                {{ session('error') }}
            </div>
        </div>
    @endif
</body>
</html>
