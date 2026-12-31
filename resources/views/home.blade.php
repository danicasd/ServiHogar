@extends('layouts.app')

@section('title', 'ServiHogar | Servicios para tu hogar')

@section('styles')
    <link href="{{ asset('css/index.css') }}" rel="stylesheet">
@endsection

@section('content')
    <main>
        <!-- Sección principal / Hero -->
        <section id="inicio" class="principal py-5">
            <div class="container">
                <div class="row align-items-center g-5">
                    <!-- Columna izquierda: texto -->
                    <div class="col-12 col-lg-5 principal-texto">
                        <h1>
                            Soluciones para <span>tu hogar</span>,
                            a un clic de distancia.
                        </h1>
                        <p>
                            Encuentra profesionales confiables para cuidar,
                            reparar y mejorar tu hogar.
                        </p>
                        <div class="d-flex flex-column flex-sm-row gap-3 principal-botones">
                            <a href="#servicios"
                            class="btn boton-verde rounded-pill">
                                Explorar servicios
                            </a>
                            <a href="#funciona"
                            class="btn boton-azul rounded-pill">
                                Ver cómo funciona
                            </a>
                        </div>
                    </div>
                    <!-- Columna derecha: imagen y video -->
                    <div class="col-12 col-lg-7 principal-imagen text-center">
                        <img src="{{ asset('img/texto.png') }}"
                            alt="Tu hogar en buenas manos"
                            id="titulo-hero"
                            class="img-fluid">
                        <video controls
                            class="img-fluid video-hero">
                            <source src="{{ asset('video/video.mp4') }}"
                                    type="video/mp4">
                            <source src="video/video.webm"
                                    type="video/webm">
                        </video>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Beneficios -->
        <section class="beneficios">

            <div class="row g-0">

                <div class="col-6 col-lg-3">
                    <div class="beneficio">
                        <div class="beneficio-icono">
                            <i class="fa-solid fa-user-check"></i>
                        </div>
                        <p>
                            <strong>Profesionales<br>verificados</strong>
                        </p>
                    </div>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="beneficio">
                        <div class="beneficio-icono">
                            <i class="fa-solid fa-calendar"></i>
                        </div>
                        <p>
                            <strong>Agenda cuando<br>quieras</strong>
                        </p>
                    </div>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="beneficio">
                        <div class="beneficio-icono">
                            <i class="fa-solid fa-shield-halved"></i>
                        </div>
                        <p>
                            <strong>Pago seguro<br>en línea</strong>
                        </p>
                    </div>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="beneficio">
                        <div class="beneficio-icono">
                            <i class="fa-solid fa-house-circle-check"></i>
                        </div>
                        <p>
                            <strong>Servicio<br>garantizado</strong>
                        </p>
                    </div>
                </div>

            </div>

        </section>

        <!-- Servicios -->
        <section id="servicios" class="servicios container">
            <h2 class="fw-bold">Nuestros servicios</h2>
            <p class="texto-seccion">
                Todo lo que tu hogar necesita, en un solo lugar.
            </p>
            <div class="row g-4">
                <!-- Plomería -->
                <div class="col-12 col-md-6 col-lg-4">
                    <article class="servicio h-100">
                        <div class="servicio-icono">
                            <i class="fa-solid fa-faucet"></i>
                        </div>
                        <h3 class="fw-bold">Plomería</h3>
                        <p>
                            Reparación de fugas, tuberías,
                            baños e instalaciones.
                        </p>
                    </article>
                </div>
                <!-- Electricidad -->
                <div class="col-12 col-md-6 col-lg-4">
                    <article class="servicio h-100">
                        <div class="servicio-icono">
                            <i class="fa-solid fa-lightbulb"></i>
                        </div>
                        <h3 class="fw-bold">Electricidad</h3>
                        <p>
                            Instalaciones, reparaciones y
                            mantenimiento eléctrico.
                        </p>
                    </article>
                </div>
                <!-- Limpieza -->
                <div class="col-12 col-md-6 col-lg-4">
                    <article class="servicio h-100">
                        <div class="servicio-icono">
                            <i class="fa-solid fa-broom"></i>
                        </div>
                        <h3 class="fw-bold">Limpieza</h3>
                        <p>
                            Limpieza general, profunda y
                            para espacios específicos.
                        </p>
                    </article>
                </div>
                <!-- Soporte técnico -->
                <div class="col-12 col-md-6 col-lg-4">
                    <article class="servicio h-100">
                        <div class="servicio-icono">
                            <i class="fa-solid fa-computer"></i>
                        </div>
                        <h3 class="fw-bold">Soporte técnico</h3>
                        <p>
                            Mantenimiento de computadoras,
                            redes y configuración.
                        </p>
                    </article>
                </div>
                <!-- Cámaras -->
                <div class="col-12 col-md-6 col-lg-4">
                    <article class="servicio h-100">
                        <div class="servicio-icono">
                            <i class="fa-solid fa-video"></i>
                        </div>
                        <h3 class="fw-bold">Cámaras</h3>
                        <p>
                            Instalación de cámaras de seguridad
                            para casa o negocio.
                        </p>
                    </article>
                </div>
                <!-- Mantenimiento -->
                <div class="col-12 col-md-6 col-lg-4">
                    <article class="servicio h-100">
                        <div class="servicio-icono">
                            <i class="fa-solid fa-hammer"></i>
                        </div>
                        <h3 class="fw-bold">Mantenimiento</h3>
                        <p>
                            Servicios preventivos y correctivos
                            para el hogar.
                        </p>
                    </article>
                </div>
            </div>
        </section>
        <!-- Cómo funciona -->
        <section id="funciona" class="como-funciona">
            <div class="container">
                <h2 class="fw-bold text-center">
                    ¿Cómo funciona?
                </h2>
                <div class="row g-4">
                    <!-- Paso 1 -->
                    <div class="col-12 col-md-4">
                        <div class="paso h-100">
                            <span>1</span>
                            <div>
                                <h3 class="fw-bold">Elige un servicio</h3>
                                <p>
                                    Selecciona el servicio que
                                    necesitas para tu hogar.
                                </p>
                            </div>
                        </div>
                    </div>
                    <!-- Paso 2 -->
                    <div class="col-12 col-md-4">
                        <div class="paso h-100">
                            <span>2</span>
                            <div>
                                <h3 class="fw-bold">Cotiza y agenda</h3>
                                <p>
                                    Obtén precio estimado y fecha
                                    disponible.
                                </p>
                            </div>
                        </div>
                    </div>
                    <!-- Paso 3 -->
                    <div class="col-12 col-md-4">
                        <div class="paso h-100">
                            <span>3</span>
                            <div>
                                <h3 class="fw-bold">Recibe el servicio</h3>
                                <p>
                                    Un profesional llegará a tu
                                    hogar y realizará el trabajo.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- GIF -->
                <div class="gif-servihogar text-center">
                    <img
                        src="{{ asset('img/GIF.gif') }}"
                        class="img-fluid"
                        alt="Animación que muestra cómo funciona ServiHogar">
                </div>
            </div>
        </section>
        <!-- Testimonios -->
        <section class="testimonios">
            <div class="container">
                <h2 class="fw-bold">Lo que dicen nuestros clientes</h2>
                <div class="row g-4">
                    <!-- Testimonio 1 -->
                    <div class="col-12 col-md-4">
                        <article class="testimonio h-100">
                            <p class="estrellas">
                                ★★★★★
                            </p>
                            <p>
                                “Solicité una reparación de fuga
                                y el proceso fue rápido y claro.”
                            </p>
                            <strong>Mariana G.</strong>
                            <span>Plomería</span>
                        </article>
                    </div>
                    <!-- Testimonio 2 -->
                    <div class="col-12 col-md-4">
                        <article class="testimonio h-100">
                            <p class="estrellas">
                                ★★★★★
                            </p>
                            <p>
                                “La plataforma es sencilla y me ayudó
                                a encontrar el servicio que necesitaba.”
                            </p>
                            <strong>Andrea L.</strong>
                            <span>Limpieza</span>
                        </article>
                    </div>
                    <!-- Testimonio 3 -->
                    <div class="col-12 col-md-4">
                        <article class="testimonio h-100">
                            <p class="estrellas">
                                ★★★★★
                            </p>
                            <p>
                                “Excelente servicio, muy puntuales
                                y profesionales.”
                            </p>
                            <strong>Carlos R.</strong>
                            <span>Electricidad</span>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <!-- Llamado a la acción -->

        <section class="llamada-accion">

            <div class="container">

                <div class="row align-items-center g-4">

                    <!-- Texto -->
                    <div class="col-12 col-md-6">

                        <div class="llamada-texto">

                            <p class="marca">
                                Servi<span>Hogar</span>
                            </p>

                            <h2 class="fw-bold">
                                ¿Tu hogar necesita<br>
                                una <span>reparación?</span>
                            </h2>

                            <p class="llamada-descripcion">
                                Encuentra profesionales confiables y
                                agenda el servicio que necesitas de
                                forma rápida y sencilla.
                            </p>

                            <a href="{{ url('/login') }}"
                            class="boton boton-verde">
                                COTIZA AHORA
                            </a>

                        </div>

                    </div>

                    <!-- Imagen -->
                    <div class="col-12 col-md-6">

                        <div class="llamada-imagen">
                            <img src="{{ asset('img/tecnico-servihogar.png') }}"
                                alt="Técnico de ServiHogar junto a una vivienda"
                                class="img-fluid">
                        </div>

                    </div>

                </div>

            </div>

        </section>
    </main>

@endsection