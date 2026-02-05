@extends('layouts.app')
<h1>Agregar Autor</h1>
<form action="{{ route('authors.store') }}" method="POST">
    @csrf
    <label>
        Nombre:
        <input type="text" name="name" required><br>
    </label>
    <label>
        Nacionalidad:
        <select name="nationality_id" required>
            <option value="">-- Seleccione --</option>
            @foreach($nationalities as $nationality)
                <option value="{{ $nationality->id }}">{{ $nationality->name }}</option>
            @endforeach
        </select><br>
    </label>
    <button type="submit" class="btn btn-primary">Guardar</button>
</form>
<a href="{{ route('authors.index') }}" class="btn btn-primary">Volver</a>
