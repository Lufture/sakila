@php $isEdit = isset($actor); @endphp

<form method="POST" action="{{ $isEdit ? route('actors.update', $actor) : route('actors.store') }}">
    @csrf
    @if($isEdit) @method('PUT') @endif

    <div class="mb-3">
        <label class="form-label">Nombre</label>
        <input name="first_name" value="{{ old('first_name', $actor->first_name ?? '') }}" class="form-control" maxlength="45" required>
        @error('first_name') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Apellido</label>
        <input name="last_name" value="{{ old('last_name', $actor->last_name ?? '') }}" class="form-control" maxlength="45" required>
        @error('last_name') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>

    <button class="btn btn-primary">{{ $isEdit ? 'Actualizar' : 'Crear' }}</button>
    <a href="{{ route('actors.index') }}" class="btn btn-secondary">Cancelar</a>
</form>
