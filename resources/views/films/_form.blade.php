@php $isEdit = isset($film); @endphp

<form method="POST" action="{{ $isEdit ? route('films.update', $film) : route('films.store') }}">
    @csrf
    @if($isEdit) @method('PUT') @endif

    <div class="mb-3">
        <label class="form-label">Título</label>
        <input name="title" class="form-control" value="{{ old('title', $film->title ?? '') }}" required maxlength="255">
        @error('title') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Descripción</label>
        <textarea name="description" class="form-control">{{ old('description', $film->description ?? '') }}</textarea>
        @error('description') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>

    <div class="row">
      <div class="col-md-3 mb-3">
        <label class="form-label">Año</label>
        <input name="release_year" class="form-control" value="{{ old('release_year', $film->release_year ?? '') }}">
      </div>

      <div class="col-md-3 mb-3">
        <label class="form-label">Idioma (ID)</label>
        <select name="language_id" class="form-control" required>
            @if(isset($languages))
                @foreach($languages as $id => $name)
                    <option value="{{ $id }}" {{ old('language_id', $film->language_id ?? '') == $id ? 'selected' : '' }}>{{ $name }}</option>
                @endforeach
            @else
                <option value="">(Configurar tabla language)</option>
            @endif
        </select>
      </div>

      <div class="col-md-2 mb-3">
        <label class="form-label">Duración renta</label>
        <input name="rental_duration" class="form-control" value="{{ old('rental_duration', $film->rental_duration ?? '') }}" required>
      </div>

      <div class="col-md-2 mb-3">
        <label class="form-label">Tarifa</label>
        <input name="rental_rate" class="form-control" value="{{ old('rental_rate', $film->rental_rate ?? '') }}" required>
      </div>
    </div>

    <div class="row">
      <div class="col-md-3 mb-3">
        <label class="form-label">Duración (min)</label>
        <input name="length" class="form-control" value="{{ old('length', $film->length ?? '') }}">
      </div>

      <div class="col-md-3 mb-3">
        <label class="form-label">Reemplazo (costo)</label>
        <input name="replacement_cost" class="form-control" value="{{ old('replacement_cost', $film->replacement_cost ?? '') }}" required>
      </div>

      <div class="col-md-3 mb-3">
        <label class="form-label">Rating</label>
        <select name="rating" class="form-control">
            <option value="">--</option>
            @foreach(['G','PG','PG-13','R','NC-17'] as $r)
                <option value="{{ $r }}" {{ old('rating', $film->rating ?? '') == $r ? 'selected' : '' }}>{{ $r }}</option>
            @endforeach
        </select>
      </div>
    </div>

    <div class="mb-3">
      <label class="form-label">Características especiales (comma separated)</label>
      <input name="special_features" class="form-control" value="{{ old('special_features', $film->special_features ?? '') }}">
    </div>

    <button class="btn btn-primary">{{ $isEdit ? 'Actualizar' : 'Crear' }}</button>
    <a href="{{ route('films.index') }}" class="btn btn-secondary">Cancelar</a>
</form>

