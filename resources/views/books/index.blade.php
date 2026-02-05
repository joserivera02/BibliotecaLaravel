@extends('layouts.app')
<h1>Libros</h1>
@if (session('success'))
    <div style="color: green">
        {{ session('success') }}
    </div>
@endif
@php
    $isAdmin = auth()->check() && auth()->user()->role === 'admin';
@endphp
<a href="{{ route('home') }}" class="btn btn-primary">Volver al inicio</a>
@if($isAdmin)
    <a href="{{ route('books.create') }}" class="btn btn-primary">Agregar Libro</a>
@endif
<br>
<table border="1">
    <tr>
        <th>ID</th><th>Título</th><th>Autor</th>
        @if($isAdmin)
            <th>Acciones</th>
        @endif
    </tr>
    @foreach($books as $book)
    <tr>
        <td>{{ $book->id }}</td>
        <td>{{ $book->title }}</td>
        <td>{{ $book->author?->name}}</td>
        @if($isAdmin)
            <td>
                <!-- Solo el admin puede ver estos botones -->
                    <a href="{{ route('books.edit', $book->id) }}" class="btn btn-secondary">Editar</a>
                    <form action="{{ route('books.destroy', $book->id) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('¿Eliminar libro?')">Eliminar</button>
                    </form>

            </td>
        @endif
    </tr>
    @endforeach
</table>

