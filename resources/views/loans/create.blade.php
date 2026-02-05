@extends('layouts.app')
<h1>Crear Prestamo</h1>
<form action="{{ route('loans.store') }}" method="POST">
    @csrf
    <label>
        Libro:
        <select name="book_id" required>
            @if ($books->isEmpty())
                <option value="">No hay libros disponibles</option>
            @else
                <option value="">-- Seleccione --</option>
            @endif
            @foreach($books as $book)
                <option value="{{ $book->id }}">{{ $book->title }}</option>
            @endforeach
        </select><br>
    </label>
    <label>
        Usuario:
        <select name="user_id" required>
            <option value="">-- Seleccione --</option>
            @foreach($users as $user)
                <option value="{{ $user->id }}">{{ $user->name }}</option>
            @endforeach
        </select><br>
    </label>
    <label>
        Fecha prestamo:
        <input type="date" name="loan_date" required><br>
    </label>
    <button type="submit" class="btn btn-primary">Guardar</button>
</form>
<a href="{{ route('loans.index') }}" class="btn btn-primary">Volver</a>
