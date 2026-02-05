@extends('layouts.app')
<h1>Editar Usuario</h1>
<form action="{{ route('users.update', $user->id) }}" method="POST">
    @csrf
    @method('PUT')
    <label>
        Nombre:
        <input type="text" name="name" value="{{ $user->name }}" required><br>
    </label>
    <label>
        Correo:
        <input type="text" name="email" value="{{ $user->email }}" required><br>
    </label>
    <label>
        Usuario:
        <input type="text" name="username" value="{{ $user->username }}" required><br>
    </label>
    <label>
        Contraseña:
        <input type="text" name="password"><br>
    </label>
    <label>
        Rol:
        <select name="role" required>
            <option value="{{ $user->role }}">Actual: {{ $user->role }}</option>
            <option value="admin">admin</option>
            <option value="user">user</option>
        </select>
    </label>
    <br>
    
    <button type="submit" class="btn btn-primary">Actualizar</button>
</form>
<a href="{{ route('users.index') }}" class="btn btn-primary">Volver</a>
