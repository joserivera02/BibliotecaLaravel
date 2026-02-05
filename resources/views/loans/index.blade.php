@extends('layouts.app')
<h1>Prestamos</h1>
@php
    $isAdmin = auth()->check() && auth()->user()->role === 'admin';
@endphp
@if($isAdmin)
    <a href="{{ route('loans.create') }}" class="btn btn-primary">Nuevo prestamo</a>
@endif
<a href="{{ route('home') }}" class="btn btn-primary">Volver al inicio</a>
<table border="1">
    <tr>
        <th>ID</th><th>Libro</th><th>Usuario</th><th>Fecha Prestamo</th><th>fecha Devolucion</th><th>Estado</th>
        @if($isAdmin)
            <th>Acciones</th>
        @endif
    </tr>
    @foreach($loans as $loan)
    <tr>
        <td>{{ $loan->id }}</td>
        <td>{{ $loan->book?->title }}</td>
        <td>{{ $loan->user?->name }}</td>
        <td>{{ $loan->loan_date }}</td>
        <td>{{ $loan->return_date ?? 'No devuelto' }}</td>
        <td>{{ $loan->status }}</td>
        @if($isAdmin)
            <td>
                <form action="{{ route('loans.edit', $loan->id) }}" method="get">
                    <button type="submit" class="btn btn-secondary">Editar</button>
                </form>
                <form action="{{ route('loans.returnBook', $loan->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-secondary" onclick="return confirm('¿Se confirma la recepcion del libro?')">Confirmar Devolucion</button>
                </form>
                <form action="{{ route('loans.destroy', $loan->id) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('¿Eliminar Prestamo?')">Eliminar</button>
                </form>
            </td>
        @endif
    </tr>
    @endforeach
</table>
