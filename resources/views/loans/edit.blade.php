@extends('layouts.app')
<h1>Editar Prestamo</h1>
<form action="{{ route('loans.update', $loan->id) }}" method="POST">
    @csrf
    @method('PUT')
    <label>
        Libro:
        <select name="book_id" required>
            <option value="{{ $loan->book_id }}">
                Actual: {{ $loan->book?->title}}</option>
            @foreach($books as $book)
                <option value="{{ $book->id }}">{{ $book->title }}</option>
            @endforeach
        </select><br>
    </label>
    <label>
        Usuario:
        <select name="user_id" required>
            <option value="{{ $loan->user_id }}">
                Actual: {{ $loan->user?->name}}</option>
            @foreach($users as $user)
                <option value="{{ $user->id }}">{{ $user->name }}</option>
            @endforeach
        </select><br>
    </label>
    <label>
        Fecha prestamo:
        <input type="date" name="loan_date" value="{{ $loan->loan_date }}" required><br>
    </label>
    <button type="submit" class="btn btn-primary">Actualizar</button>
</form>
<a href="{{ route('loans.index') }}" class="btn btn-primary">Volver</a>

