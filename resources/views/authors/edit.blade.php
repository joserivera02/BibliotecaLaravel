@extends('layouts.app')
<h1>Editar Autor</h1>
<form action="{{ route('authors.update', $author->id) }}" method="POST">
    @csrf
    @method('PUT')
    <label>
        Nombre:
        <input type="text" name="name" value="{{ $author->name }}" required><br>
    </label>
    <label>
        Nacionalidad:
        <select name="nationality_id" required>
            <option value="{{ $author->nationality_id }}">
                Actual: {{ $author->nationality?->name}}
            </option>
            @foreach($nationalities as $nationality)
                <option value="{{ $nationality->id }}">{{ $nationality->nombre }}</option>
            @endforeach
        </select><br>
    </label>
    <button type="submit" class="btn btn-primary">Actualizar</button>
</form>
<a href="{{ route('authors.index') }}" class="btn btn-primary">Volver</a>
