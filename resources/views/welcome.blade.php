@extends('layouts.app')

@section('content')
<style>
    /* ======= Estilos personalizados para la landing ======= */
    .hero {
        background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=1350&q=80') no-repeat center center;
        background-size: cover;
        color: #fff;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        flex-direction: column;
        padding: 3rem 1rem;
    }

    .hero h1 {
        font-size: 3rem;
        font-weight: 700;
    }

    .hero p {
        font-size: 1.2rem;
        margin-top: 1rem;
        max-width: 600px;
    }

    .features {
        padding: 5rem 1rem;
    }

    .feature-card {
        transition: transform .2s, box-shadow .2s;
    }

    .feature-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
    }

    footer {
        background-color: #f8f9fa;
        text-align: center;
        padding: 1rem 0;
        font-size: 0.9rem;
        color: #6c757d;
    }

    @media (max-width: 768px) {
        .hero h1 {
            font-size: 2.2rem;
        }
        .hero p {
            font-size: 1rem;
        }
    }
</style>

<div class="hero">
    <div class="container">
        <img src="https://cdn-icons-png.flaticon.com/512/1041/1041916.png" alt="Logo Sakila" width="100" class="mb-4">
        <h1 class="mb-3">Bienvenido a <span class="text-warning">SakilaApp</span></h1>
        <p>Administra tus rentas de películas fácilmente. Explora nuestro catálogo, gestiona tus pagos y descubre nuevas experiencias cinematográficas.</p>

        <div class="mt-4">
            @guest
                <a href="{{ route('login') }}" class="btn btn-primary btn-lg mx-2">Iniciar sesión</a>
                <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg mx-2">Registrarse</a>
                <a href="{{ route('login') }}" class="btn btn-secondary btn-lg mx-2">Explorar catálogo</a>
            @else
                <a href="{{ route('client.catalog') }}" class="btn btn-success btn-lg mx-2">Ir al catálogo</a>
            @endguest
        </div>
    </div>
</div>

<section class="features bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">¿Por qué elegir SakilaApp?</h2>
            <p class="text-muted">Un sistema moderno para gestionar tus rentas de forma eficiente.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card feature-card h-100 border-0 shadow-sm text-center p-4">
                    <div class="mb-3">
                        <i class="bi bi-film text-primary" style="font-size: 2.5rem;"></i>
                    </div>
                    <h5 class="fw-bold">Catálogo Extenso</h5>
                    <p class="text-muted">Explora cientos de películas disponibles en todas las categorías, listas para rentar.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card feature-card h-100 border-0 shadow-sm text-center p-4">
                    <div class="mb-3">
                        <i class="bi bi-wallet2 text-success" style="font-size: 2.5rem;"></i>
                    </div>
                    <h5 class="fw-bold">Pagos Seguros</h5>
                    <p class="text-muted">Gestiona tus pagos de manera rápida, segura y completamente integrada en la plataforma.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card feature-card h-100 border-0 shadow-sm text-center p-4">
                    <div class="mb-3">
                        <i class="bi bi-person-badge text-danger" style="font-size: 2.5rem;"></i>
                    </div>
                    <h5 class="fw-bold">Gestión de Usuarios</h5>
                    <p class="text-muted">Mantén un control total de tus rentas, historial y datos personales fácilmente.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<footer>
    © 2025 SakilaApp – Todos los derechos reservados
</footer>
@endsection
