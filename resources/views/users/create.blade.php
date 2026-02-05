@extends('layouts.app')
<h1>Crear Usuario</h1>
<form action="{{ route('users.store') }}" method="POST">
    @csrf
    <label>
        Nombre:
        <input type="text" name="name" required><br>
    </label>
    <label>
        Correo:
        <input type="text" name="email" required><br>
    </label>
    <label>
        Usuario:
        <input type="text" name="username" required><br>
    </label>
    <label>
        Contraseña:
        <input type="text" name="password" required><br>
    </label>
    <label>
        Rol:
        <select name="role" required>
            <option value="">-- Seleccione un rol --</option>
            <option value="admin">admin</option>
            <option value="user">user</option>
        </select>
    </label>
    <br>
    <button type="submit" class="btn btn-primary">Guardar</button>
</form>
<a href="{{ route('users.index') }}" class="btn btn-primary">Volver</a>

