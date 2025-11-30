@extends('layouts.app')

@section('content')
    <h1 class="h3 mb-3">Agregar película</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Corrige los siguientes errores:</strong>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('movies.store') }}" method="POST" class="row g-3">
        @csrf

        <!-- Título -->
        <div class="col-12">
            <label class="form-label">Título *</label>
            <input
                type="text"
                name="title"
                class="form-control"
                value="{{ old('title') }}"
                required
            >
        </div>

        <!-- Director -->
        <div class="col-12">
            <label class="form-label">Director *</label>
            <input
                type="text"
                name="director"
                class="form-control"
                value="{{ old('director') }}"
                required
            >
        </div>

        <!-- Género -->
        <div class="col-12 col-md-6">
            <label class="form-label">Género</label>
            <input
                type="text"
                name="genre"
                class="form-control"
                value="{{ old('genre') }}"
            >
        </div>

        <!-- Año -->
        <div class="col-12 col-md-6">
            <label class="form-label">Año</label>
            <input
                type="number"
                name="year"
                class="form-control"
                value="{{ old('year') }}"
            >
        </div>

        <!-- Trailer URL -->
        <div class="col-12">
            <label class="form-label">URL del trailer (YouTube u otra plataforma)</label>
            <input
                type="url"
                name="trailer_url"
                class="form-control"
                value="{{ old('trailer_url') }}"
                placeholder="https://www.youtube.com/watch?v=..."
            >
        </div>

        <!-- Descripción -->
        <div class="col-12">
            <label class="form-label">Descripción</label>
            <textarea
                name="description"
                class="form-control"
                rows="3"
            >{{ old('description') }}</textarea>
        </div>

        <!-- Botones -->
        <div class="col-12 d-flex gap-2">
            <button type="submit" class="btn btn-primary">Guardar</button>
            <a href="{{ route('movies.index') }}" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
@endsection