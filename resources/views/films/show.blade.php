@extends('layouts.app')
@section('content')
<h2>Película: #{{ $film->film_id }} - {{ $film->title }}</h2>

<ul class="list-group">
    <li class="list-group-item"><strong>Descripción:</strong> {{ $film->description }}</li>
    <li class="list-group-item"><strong>Año:</strong> {{ $film->release_year }}</li>
    <li class="list-group-item"><strong>Idioma ID:</strong> {{ $film->language_id }}</li>
    <li class="list-group-item"><strong>Duración:</strong> {{ $film->length }}</li>
    <li class="list-group-item"><strong>Tarifa:</strong> {{ $film->rental_rate }}</li>
    <li class="list-group-item"><strong>Rating:</strong> {{ $film->rating }}</li>
    <li class="list-group-item"><strong>Especiales:</strong> {{ $film->special_features }}</li>
</ul>

<a href="{{ route('films.index') }}" class="btn btn-link mt-3">Volver</a>
@endsection
