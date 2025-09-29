@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Actores</h1>
    <a href="{{ route('actors.create') }}" class="btn btn-primary">Nuevo actor</a>
</div>

<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Apellido</th>
            <th>Última actualización</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
    @forelse($actors as $actor)
        <tr>
            <td>{{ $actor->actor_id }}</td>
            <td>{{ $actor->first_name }}</td>
            <td>{{ $actor->last_name }}</td>
            <td>{{ $actor->last_update }}</td>
            <td>
                <a href="{{ route('actors.show', $actor) }}" class="btn btn-sm btn-info">Ver</a>
                <a href="{{ route('actors.edit', $actor) }}" class="btn btn-sm btn-warning">Editar</a>
                <form action="{{ route('actors.destroy', $actor) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Eliminar actor?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Eliminar</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="5">No hay actores.</td></tr>
    @endforelse
    </tbody>
</table>

<div class="d-flex justify-content-center">
    {{ $actors->links('pagination::bootstrap-5') }}
</div>
@endsection
