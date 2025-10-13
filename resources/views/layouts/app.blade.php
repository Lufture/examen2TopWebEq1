<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Bootstrap Icons  -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>
    <div id="app">
        <nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/') }}">
                    {{ config('app.name', 'Laravel') }}
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side Of Navbar -->
                    <ul class="navbar-nav me-auto">
                        @auth
                            <!-- Dashboard Link -->
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('dashboard') }}">
                                    <i class="bi bi-house-door"></i> Dashboard
                                </a>
                            </li>

                            @if(auth()->user()->role === 'administrador')
                                <!-- Admin CRUD Menu -->
                                <li class="nav-item dropdown">
                                    <a id="adminDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                        <i class="bi bi-gear"></i> Administración
                                    </a>
                                    <div class="dropdown-menu" aria-labelledby="adminDropdown">
                                        <a class="dropdown-item" href="{{ route('stores.index') }}">
                                            <i class="bi bi-shop"></i> Tiendas
                                        </a>
                                        <a class="dropdown-item" href="{{ route('rentals.index') }}">
                                            <i class="bi bi-collection-play"></i> Gestión de Rentas
                                        </a>
                                        <a class="dropdown-item" href="{{ route('users.index') }}">
                                            <i class="bi bi-people"></i> Usuarios
                                        </a>
                                        <a class="dropdown-item" href="{{ route('customers.index') }}">
                                            <i class="bi bi-person-badge"></i> Clientes
                                        </a>
                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item" href="{{ route('users.index') }}">
                                            <i class="bi bi-person-gear"></i> Usuarios
                                        </a>
                                        <a class="dropdown-item" href="{{ route('activity-logs.index') }}">
                                            <i class="bi bi-journal-text"></i> Logs de Actividad
                                        </a>
                                        <a class="dropdown-item" href="{{ route('admin.sessions') }}">
                                            <i class="bi bi-clock-history"></i> Sesiones Activas
                                        </a>
                                        <a class="dropdown-item" href="{{ route('admin.reports') }}">
                                            <i class="bi bi-graph-up"></i> Reportes
                                        </a>
                                        <div class="dropdown-divider"></div>
                                        <h6 class="dropdown-header">Reportes de Negocio</h6>
                                        <a class="dropdown-item" href="{{ route('admin.business.dashboard') }}">
                                            <i class="bi bi-speedometer2"></i> Dashboard de Reportes
                                        </a>
                                        <a class="dropdown-item" href="{{ route('admin.business.income') }}">
                                            <i class="bi bi-currency-dollar"></i> Reportes de Ingresos
                                        </a>
                                        <a class="dropdown-item" href="{{ route('admin.business.top-movies') }}">
                                            <i class="bi bi-film"></i> Películas Más Rentadas
                                        </a>
                                        <a class="dropdown-item" href="{{ route('admin.business.top-customers') }}">
                                            <i class="bi bi-people"></i> Clientes Más Activos
                                        </a>
                                    </div>
                                </li>
                            @endif

                            @if(auth()->user()->role === 'empleado' || auth()->user()->role === 'administrador')
                                <!-- Employee Menu -->
                                <li class="nav-item dropdown">
                                    <a id="employeeDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                        <i class="bi bi-briefcase"></i> Operaciones
                                    </a>
                                    <div class="dropdown-menu" aria-labelledby="employeeDropdown">
                                        <a class="dropdown-item" href="{{ route('rentals.index') }}">
                                            <i class="bi bi-collection-play"></i> Gestión de Rentas
                                        </a>
                                        @if(auth()->user()->role === 'empleado')
                                            <a class="dropdown-item" href="{{ route('customers.index') }}">
                                                <i class="bi bi-person-badge"></i> Clientes
                                            </a>
                                        @endif
                                        <a class="dropdown-item" href="{{ route('activity-logs.index') }}">
                                            <i class="bi bi-journal-text"></i> Actividad
                                        </a>
                                    </div>
                                </li>
                            @endif

                            @if(auth()->user()->role === 'cliente')
                                <!-- Customer Menu -->
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('client.catalog') }}">
                                        <i class="bi bi-film"></i> Catálogo
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('client.my-rentals') }}">
                                        <i class="bi bi-collection-play"></i> Mis Rentas
                                    </a>
                                </li>
                            @endif
                        @endauth
                    </ul>

                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav ms-auto">
                        <!-- Authentication Links -->
                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
                                </li>
                            @endif

                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    <i class="bi bi-person-circle"></i> {{ Auth::user()->name }}
                                    @if(Auth::user()->role)
                                        <small class="text-muted">({{ ucfirst(Auth::user()->role) }})</small>
                                    @endif
                                </a>

                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{ route('profile') }}">
                                        <i class="bi bi-person"></i> Mi Perfil
                                    </a>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                        onclick="event.preventDefault();
                                                    document.getElementById('logout-form').submit();">
                                        <i class="bi bi-box-arrow-right"></i> {{ __('Logout') }}
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <main class="py-4">
            @yield('content')
        </main>
    </div>
</body>
</html>
