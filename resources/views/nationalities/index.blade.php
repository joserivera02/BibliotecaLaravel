@extends('layouts.app')
<h1>Nacionalidades</h1>
<a href="{{ route('nationalities.create') }}" class="btn btn-primary">Crear Nacionalidad</a>
<a href="{{ route('home') }}" class="btn btn-primary">Volver al inicio</a>
<table border="1">
    <tr>
        <th>ID</th><th>Nombre</th><th>Acciones</th>
    </tr>
    @foreach($nationalities as $nationality)
    <tr>
        <td>{{ $nationality->id }}</td>
        <td>{{ $nationality->name }}</td>
        <td>
            <a href="{{ route('nationalities.edit', $nationality->id) }}" class="btn btn-secondary">Editar</a>
            <form action="{{ route('nationalities.destroy', $nationality->id) }}" method="POST" style="display:inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" onclick="return confirm('¿Eliminar Nacionalidad?')">Eliminar</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

