<header>

    <nav class="navbar navbar-expand-lg bg-white">

        <div class="container">

            <!-- Logo -->
            <a class="navbar-brand" href="{{ route('home') }}">

                <img src="{{ asset('img/ServiHogar_logo.svg') }}"
                     alt="Logo de ServiHogar"
                     class="logo">

            </a>

            <!-- Botón menú móvil -->
            <button class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#menuPrincipal"
                    aria-controls="menuPrincipal"
                    aria-expanded="false"
                    aria-label="Abrir menú">

                <span class="navbar-toggler-icon"></span>

            </button>

            <!-- Contenido del menú -->
            <div class="collapse navbar-collapse"
                 id="menuPrincipal">

                <ul class="navbar-nav ms-auto">

                    <li class="nav-item">

                        <a class="nav-link"
                           href="{{ route('home') }}#inicio">
                            Inicio
                        </a>

                    </li>

                    <li class="nav-item">

                        <a class="nav-link"
                           href="{{ route('home') }}#servicios">
                            Servicios
                        </a>

                    </li>

                    <li class="nav-item">

                        <a class="nav-link"
                           href="{{ route('home') }}#funciona">
                            Cómo funciona
                        </a>

                    </li>

                </ul>

                <!-- Botones de acceso -->
                <div class="acciones-bootstrap
                            d-flex
                            flex-column
                            flex-lg-row
                            gap-2
                            ms-lg-4
                            mt-3
                            mt-lg-0">

                    @guest

                        <a href="{{ route('login') }}"
                        class="btn btn-outline-success rounded-pill">

                            Iniciar sesión

                        </a>

                        <a href="{{ route('register') }}"
                        class="btn btn-success rounded-pill">

                            Registrarse

                        </a>

                    @endguest

                    @auth

                        <a href="{{ route('dashboard') }}"
                        class="btn btn-success rounded-pill">

                            <i class="fa-solid fa-user me-1"></i>

                            Mi cuenta

                        </a>

                        <form method="POST" action="{{ route('logout') }}">

                            @csrf

                            <button type="submit"
                                    class="btn btn-outline-success rounded-pill w-100">

                                Cerrar sesión

                            </button>

                        </form>

                    @endauth

                </div>

            </div>

        </div>

    </nav>

</header>