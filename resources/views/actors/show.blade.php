@extends('layouts.app')
@section('content')
<h2>Actor #{{ $actor->actor_id }}</h2>

<ul class="list-group">
    <li class="list-group-item"><strong>Nombre:</strong> {{ $actor->first_name }}</li>
    <li class="list-group-item"><strong>Apellido:</strong> {{ $actor->last_name }}</li>
    <li class="list-group-item"><strong>Última actualización:</strong> {{ $actor->last_update }}</li>
</ul>

<a href="{{ route('actors.index') }}" class="btn btn-link mt-3">Volver</a>
@endsection
