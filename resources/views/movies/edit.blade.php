@extends('layouts.app')

@section('content')
    <h1 class="h3 mb-3">Editar película</h1>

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

    <form action="{{ route('movies.update', $movie) }}" method="POST" class="row g-3">
        @csrf
        @method('PUT')

        <div class="col-12">
            <label class="form-label">Título *</label>
            <input
                type="text"
                name="title"
                class="form-control"
                value="{{ old('title', $movie->title) }}"
                required
            >
        </div>

        <div class="col-12 col-md-6">
            <label class="form-label">Género</label>
            <input
                type="text"
                name="genre"
                class="form-control"
                value="{{ old('genre', $movie->genre) }}"
            >
        </div>

        <div class="col-12 col-md-6">
            <label class="form-label">Año</label>
            <input
                type="number"
                name="year"
                class="form-control"
                value="{{ old('year', $movie->year) }}"
            >
        </div>

        <div class="col-12">
            <label class="form-label">URL del trailer (YouTube u otra plataforma)</label>
            <input
                type="url"
                name="trailer_url"
                class="form-control"
                value="{{ old('trailer_url', $movie->trailer_url) }}"
                placeholder="https://www.youtube.com/watch?v=..."
            >
        </div>

        <div class="col-12">
            <label class="form-label">Descripción</label>
            <textarea
                name="description"
                class="form-control"
                rows="3"
            >{{ old('description', $movie->description) }}</textarea>
        </div>

        <div class="col-12 d-flex gap-2">
            <button type="submit" class="btn btn-primary">Actualizar</button>
            <a href="{{ route('movies.index') }}" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
@endsection