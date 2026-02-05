@extends('layouts.app')
<h1>Agregar Libro</h1>
<form action="{{ route('books.store') }}" method="POST">
    @csrf
    <label>
        Título:
        <input type="text" name="title" required><br>
    </label>
    <label>
        Autor:
        <select name="author_id" required>
        <option value="">-- Seleccione --</option>
        @foreach($authors as $author)
            <option value="{{ $author->id }}">{{ $author->name }}</option>
        @endforeach
    </select><br>
    </label>
    <label>
        Descripción:
        <textarea name="description"></textarea><br>
    </label>
    <button type="submit" class="btn btn-primary">Guardar</button>
</form>
<a href="{{ route('books.index') }}" class="btn btn-primary">Volver</a>
