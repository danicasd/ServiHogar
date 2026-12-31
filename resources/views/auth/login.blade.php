@extends('layouts.app')

@section('title', 'Iniciar sesión | ServiHogar')

@section('styles')
    <link href="{{ asset('css/acceso.css') }}?v=2" rel="stylesheet">
@endsection

@section('content')

    <main class="acceso">

        <div class="container">

            <div class="row justify-content-center">

                <div class="col-12 col-md-8 col-lg-5">

                    <section class="formulario-acceso">

                        <div class="icono-acceso">
                            <i class="fa-solid fa-user"></i>
                        </div>

                        <h1>Iniciar sesión</h1>

                        <p class="texto-acceso">
                            Accede a tu cuenta de ServiHogar.
                        </p>

                        <form method="POST" action="{{ url('/login') }}">

                            @csrf

                            <!-- Correo -->
                            <div class="mb-2 text-start">

                                <label for="email" class="form-label">
                                    Correo electrónico
                                </label>

                                <input type="email"
                                       class="form-control"
                                       id="email"
                                       name="email"
                                       placeholder="tu@correo.com"
                                       autocomplete="email"
                                       required>

                            </div>

                            <!-- Contraseña -->
                            <div class="mb-3 text-start">

                                <label for="password" class="form-label">
                                    Contraseña
                                </label>

                                <input type="password"
                                       class="form-control"
                                       id="password"
                                       name="password"
                                       placeholder="Escribe tu contraseña"
                                       autocomplete="current-password"
                                       required>

                            </div>

                            <!-- Botón -->
                            <button type="submit"
                                    class="btn boton-acceso w-100">

                                Iniciar sesión

                            </button>

                        </form>

                        <p class="cambio-formulario">

                            ¿No tienes una cuenta?

                            <a href="{{ url('/register') }}">
                                Regístrate
                            </a>

                        </p>

                    </section>

                </div>

            </div>

        </div>

    </main>

@endsection