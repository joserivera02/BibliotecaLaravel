@extends('layouts.app')
<h1>Editar Nacionalidad</h1>
<form action="{{ route('nationalities.update', $nationality->id) }}" method="POST">
    @csrf
    @method('PUT')
    <label>
        Nombre:
        <input type="text" name="name" value="{{ $nationality->name }}" required><br>
    </label>
    
    <button type="submit" class="btn btn-primary">Actualizar</button>
</form>
<a href="{{ route('nationalities.index') }}" class="btn btn-primary">Volver</a>
