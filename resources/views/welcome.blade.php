@extends('layouts.app')
<!DOCTYPE html>
<html lang="es">
<head>
    <title>Biblioteca</title>
</head>
<body>
    <h1>Bienvenido a la Biblioteca</h1>
    <p>Selecciona una opción del menú para empezar.</p>

    <nav>
        @guest
        <!-- Usuario no logueado -->
            <a href="{{ route('login') }}" class="btn btn-primary">Login</a>
            <a href="{{ route('books.index') }}" class="btn btn-primary">Libros</a>
        @endguest

        @auth
            <!-- Usuario logueado -->
            @if(auth()->user()->role === 'admin')
                <!-- Solo admin -->
                <a href="{{ route('nationalities.index') }}" class="btn btn-primary">Nacionalidades</a>
                <a href="{{ route('authors.index') }}" class="btn btn-primary">Autores</a>
                <a href="{{ route('users.index') }}" class="btn btn-primary">Usuarios</a>
            @endif
            <a href="{{ route('books.index') }}" class="btn btn-primary">Libros</a>
            <a href="{{ route('loans.index') }}" class="btn btn-primary">Préstamos</a>

            <!-- Logout -->
            <form action="{{ route('logout') }}" method="POST" style="display:inline">
                @csrf
                <button type="submit" class="btn btn-secondary">Cerrar sesión</button>
            </form>
        @endauth
    </nav>
</body>
</html>
