@extends('layouts.app')
<!DOCTYPE html>
<html lang="es">
<head>
    <title>Login - Biblioteca</title>
</head>
<body>
    <h1>Iniciar sesión</h1>

    @if($errors->any())
        <div style="color:red">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <label>
            Usuario:
            <input type="text" name="username" required><br><br>
        </label>
        <label>
            Contraseña:
            <input type="password" name="password" required><br><br>
        </label>
        <button type="submit" class="btn btn-primary">Ingresar</button>
    </form>
    <a href="{{ route('home') }}" class="btn btn-primary">Volver</a>
</body>
</html>

