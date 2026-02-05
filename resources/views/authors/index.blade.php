@extends('layouts.app')
<h1>Autores</h1>
<a href="{{ route('authors.create') }}" class="btn btn-primary">Agregar Autor</a>
<a href="{{ route('home') }}" class="btn btn-primary">Volver al inicio</a>
<table border="1">
    <tr>
        <th>ID</th><th>Nombre</th><th>Nacionalidad</th><th>Acciones</th>
    </tr>
    @foreach($authors as $author)
    <tr>
        <td>{{ $author->id }}</td>
        <td>{{ $author->name }}</td>
        <td>{{ $author->nationality?->name }}</td>
        <td>
            <a href="{{ route('authors.edit', $author->id) }}" class="btn btn-secondary">Editar</a>
            <form action="{{ route('authors.destroy', $author->id) }}" method="POST" style="display:inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" onclick="return confirm('¿Eliminar Autor?')">Eliminar</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
