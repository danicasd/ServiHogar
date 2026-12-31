@extends('layouts.app')

@section('title', 'Registrarse | ServiHogar')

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
                            <i class="fa-solid fa-user-plus"></i>
                        </div>

                        <h1>Crear una cuenta</h1>

                        <p class="texto-acceso">
                            Regístrate para comenzar a utilizar ServiHogar.
                        </p>

                        <form method="POST" action="{{ url('/register') }}">

                            @csrf

                            <!-- Nombre -->
                            <div class="mb-2 text-start">

                                <label for="name" class="form-label">
                                    Nombre completo
                                </label>

                                <input type="text"
                                       class="form-control"
                                       id="name"
                                       name="name"
                                       placeholder="Escribe tu nombre"
                                       autocomplete="name"
                                       required>

                            </div>

                            <!-- Correo -->
                            <div class="mb-2} text-start">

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
                            <div class="mb-2 text-start">

                                <label for="password" class="form-label">
                                    Contraseña
                                </label>

                                <input type="password"
                                       class="form-control"
                                       id="password"
                                       name="password"
                                       placeholder="Crea una contraseña"
                                       autocomplete="new-password"
                                       required>

                            </div>

                            <!-- Confirmar contraseña -->
                            <div class="mb-2 text-start">

                                <label for="password_confirmation"
                                       class="form-label">

                                    Confirmar contraseña

                                </label>

                                <input type="password"
                                       class="form-control"
                                       id="password_confirmation"
                                       name="password_confirmation"
                                       placeholder="Repite tu contraseña"
                                       autocomplete="new-password"
                                       required>

                            </div>

                            <!-- Botón -->
                            <button type="submit"
                                    class="btn boton-acceso w-100">

                                Registrarse

                            </button>

                        </form>

                        <p class="cambio-formulario">

                            ¿Ya tienes una cuenta?

                            <a href="{{ url('/login') }}">
                                Inicia sesión
                            </a>

                        </p>

                    </section>

                </div>

            </div>

        </div>

    </main>

@endsection