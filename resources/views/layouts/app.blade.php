<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'ServiHogar')</title>

    <!-- Bootstrap -->
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="{{ asset('css/all.min.css') }}" rel="stylesheet">

    <!-- Estilos generales de ServiHogar -->
    <link href="{{ asset('css/global.css') }}" rel="stylesheet">

    <!-- Estilos personalizados de cada página -->
    @yield('styles')

</head>

<body>

    <!-- Encabezado -->
    @include('components.navbar')

    <!-- Contenido principal -->
    @yield('content')

    <!-- Pie de página -->
    @include('components.footer')

    <!-- JavaScript de Bootstrap -->
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>

    <!-- Scripts personalizados de cada página -->
    @yield('scripts')

</body>

</html>