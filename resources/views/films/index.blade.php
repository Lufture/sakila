@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Películas</h1>
    <a href="{{ route('films.create') }}" class="btn btn-primary">Nueva película</a>
</div>

<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Título</th>
            <th>Año</th>
            <th>Duración</th>
            <th>Tarifa</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
    @forelse($films as $film)
        <tr>
            <td>{{ $film->film_id }}</td>
            <td>{{ $film->title }}</td>
            <td>{{ $film->release_year }}</td>
            <td>{{ $film->length }}</td>
            <td>{{ $film->rental_rate }}</td>
            <td>
                <a href="{{ route('films.show', $film) }}" class="btn btn-sm btn-info">Ver</a>
                <a href="{{ route('films.edit', $film) }}" class="btn btn-sm btn-warning">Editar</a>
                <form action="{{ route('films.destroy', $film) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Eliminar película?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Eliminar</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="6">No hay películas.</td></tr>
    @endforelse
    </tbody>
</table>

<div class="d-flex justify-content-center">
    {{ $films->links('pagination::bootstrap-5') }}
</div>
@endsection
