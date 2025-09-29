@extends('layouts.app')

@section('content')
<h2>Rentar Película</h2>

{{-- Mensajes de éxito --}}
@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

{{-- Mensajes de error --}}
@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

{{-- Errores de validación --}}
@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('rentals.store') }}">
    @csrf

    <div class="mb-3">
        <label class="form-label">Cliente</label>
        <select name="customer_id" class="form-control" required>
            <option value="">-- Selecciona un cliente --</option>
            @foreach($customers as $c)
                <option value="{{ $c->customer_id }}"
                    {{ old('customer_id') == $c->customer_id ? 'selected' : '' }}>
                    {{ $c->first_name }} {{ $c->last_name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Película</label>
        <select name="film_id" class="form-control" required>
            <option value="">-- Selecciona una película --</option>
            @foreach($films as $film)
                <option value="{{ $film->film_id }}"
                    {{ old('film_id') == $film->film_id ? 'selected' : '' }}>
                    {{ $film->title }}
                </option>
            @endforeach
        </select>
    </div>

    <button class="btn btn-primary">Rentar</button>
</form>
@endsection
{{-- Mensajes de éxito --}}
@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

{{-- Mensajes de error --}}
@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif
