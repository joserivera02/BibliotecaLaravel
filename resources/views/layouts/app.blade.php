<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Biblioteca')</title>
    <!-- Carga global de CSS -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header>
        @yield('header') <!-- opcional: navbar, menú -->
    </header>

    <main>
        @yield('content') <!-- aquí irá el contenido de cada página -->
    </main>

    <footer>
        @yield('footer') <!-- opcional -->
    </footer>
</body>
</html>
