@extends('layouts.app')
<h1>Editar Libro</h1>
<form action="{{ route('books.update', $book->id) }}" method="POST">
    @csrf
    @method('PUT')
    <label>
        Título:
        <input type="text" name="title" value="{{ $book->title }}" required><br>
    </label>
    <label>
        Autor:
        <select name="author_id" required>
            <option value="{{ $book->author_id }}">
                Actual: {{ $book->author?->name}}
            </option>
            @foreach($authors as $author)
                <option value="{{ $author->id }}">{{ $author->name }}</option>
            @endforeach
        </select>
    </label>
    <label>
        Descripción:
        <textarea name="description">{{ $book->description }}</textarea><br>
    </label>
    <button type="submit" class="btn btn-primary">Actualizar</button>
</form>
<a href="{{ route('books.index') }}" class="btn btn-primary">Volver</a>
