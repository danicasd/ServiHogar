@extends('layouts.app')

@section('title', 'Mi cuenta | ServiHogar')

@section('styles')
    <link href="{{ asset('css/dashboard.css') }}" rel="stylesheet">
@endsection

@section('content')

<main class="dashboard">

    <div class="container">

        <!-- Bienvenida -->
        <section class="bienvenida-dashboard">

            <h1>¡Hola, {{ Auth::user()->name }}!</h1>

            <p>
                Bienvenido a ServiHogar. Estamos aquí para ayudarte
                a cuidar y mejorar tu hogar.
            </p>

        </section>

        <!-- Tarjetas de acceso -->
        <section class="row g-4 mb-5">

            <!-- Explorar servicios -->
            <div class="col-12 col-md-6 col-lg-4">

                <article class="tarjeta-dashboard">

                    <div class="icono-dashboard">
                        <i class="fa-solid fa-screwdriver-wrench"></i>
                    </div>

                    <h2>Explorar servicios</h2>

                    <p>
                        Encuentra profesionales para las necesidades
                        de tu hogar.
                    </p>

                    <a href="{{ route('home') }}#servicios"
                       class="btn btn-success rounded-pill w-100">

                        Explorar servicios

                    </a>

                </article>

            </div>

            <!-- Mis reservaciones -->
            <div class="col-12 col-md-6 col-lg-4">

                <article class="tarjeta-dashboard">

                    <div class="icono-dashboard">
                        <i class="fa-solid fa-calendar-days"></i>
                    </div>

                    <h2>Mis reservaciones</h2>

                    <p>
                        Consulta y administra los servicios
                        que has solicitado.
                    </p>

                    <button type="button"
                            class="btn btn-outline-success rounded-pill w-100"
                            disabled>

                        Próximamente

                    </button>

                </article>

            </div>

            <!-- Mis datos -->
            <div class="col-12 col-md-6 col-lg-4">

                <article class="tarjeta-dashboard">

                    <div class="icono-dashboard">
                        <i class="fa-solid fa-user"></i>
                    </div>

                    <h2>Mis datos</h2>

                    <p>
                        Consulta la información personal
                        de tu cuenta.
                    </p>

                    <a href="#datos-cuenta"
                       class="btn btn-success rounded-pill w-100">

                        Ver mis datos

                    </a>

                </article>

            </div>

        </section>

        <!-- Reservaciones -->
        <section class="seccion-dashboard mb-4">

            <h2>Mis próximas reservaciones</h2>

            <div class="estado-vacio">

                <i class="fa-solid fa-calendar-days"></i>

                <p>
                    Próximamente podrás consultar aquí
                    tus reservaciones.
                </p>

                <a href="{{ route('home') }}#servicios"
                   class="btn btn-success rounded-pill">

                    Explorar servicios

                </a>

            </div>

        </section>

        <!-- Información de la cuenta -->
        <section class="seccion-dashboard" id="datos-cuenta">

            <h2>Información de mi cuenta</h2>

            <div class="row g-3">

                <div class="col-12 col-md-6">

                    <p class="etiqueta-dato">Nombre completo</p>

                    <p>{{ Auth::user()->name }}</p>

                </div>

                <div class="col-12 col-md-6">

                    <p class="etiqueta-dato">Correo electrónico</p>

                    <p>{{ Auth::user()->email }}</p>

                </div>

                <div class="col-12 col-md-6">

                    <p class="etiqueta-dato">Miembro desde</p>

                    <p>{{ Auth::user()->created_at->format('d/m/Y') }}</p>

                </div>

            </div>

        </section>

    </div>

</main>

@endsection