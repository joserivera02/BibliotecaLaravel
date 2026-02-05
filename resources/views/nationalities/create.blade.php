@extends('layouts.app')
<h1>Crear Nacionalidad</h1>
<form action="{{ route('nationalities.store') }}" method="POST">
    @csrf
    <label>
        Nombre:
        <input type="text" name="name" required><br>
    </label>
    <button type="submit" class="btn btn-primary">Guardar</button>
</form>
<a href="{{ route('nationalities.index') }}" class="btn btn-primary">Volver</a>
