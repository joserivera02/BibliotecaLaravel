@extends('layouts.app')
<h1>Usuarios</h1>
<a href="{{ route('users.create') }}" class="btn btn-primary">Crear usuario</a>
<a href="{{ route('home') }}" class="btn btn-primary">Volver al inicio</a>
<table border="1">
    <tr>
        <th>ID</th><th>Nombre</th><th>Correo</th><th>Usuario</th><th>rol</th><th>Acciones</th>
    </tr>
    @foreach($users as $user)
    <tr>
        <td>{{ $user->id }}</td>
        <td>{{ $user->name }}</td>
        <td>{{ $user->email }}</td>
        <td>{{ $user->username }}</td>
        <td>{{ $user->role }}</td>
        <td>
            <a href="{{ route('users.edit', $user->id) }}" class="btn btn-secondary">Editar</a>
            <form action="{{ route('users.destroy', $user->id) }}" method="POST" style="display:inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" onclick="return confirm('¿Eliminar Usuario?')">Eliminar</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

