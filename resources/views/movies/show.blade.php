@extends('layouts.app')

@section('content')
    <h1 class="h3 mb-3">{{ $movie->title }}</h1>

    <div class="row">
        <div class="col-12 col-lg-8">
            <div class="card mb-3">
                <div class="card-body">
                    <p><strong>Director:</strong> {{ $movie->director }}</p>

                    @if($movie->genre)
                        <p><strong>Género:</strong> {{ $movie->genre }}</p>
                    @endif

                    @if($movie->year)
                        <p><strong>Año:</strong> {{ $movie->year }}</p>
                    @endif

                    @if($movie->description)
                        <p class="mt-3">{{ $movie->description }}</p>
                    @endif
                </div>
            </div>

            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('movies.index') }}" class="btn btn-secondary">
                    Volver a la lista
                </a>
                <a href="{{ route('movies.edit', $movie) }}" class="btn btn-warning">
                    Editar
                </a>

                <form action="{{ route('movies.destroy', $movie) }}" method="POST"
                      onsubmit="return confirm('¿Seguro que quieres eliminar esta película?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        Eliminar
                    </button>
                </form>
            </div>
        </div>

        @if($movie->trailer_url)
            <div class="col-12 col-lg-4 mt-4 mt-lg-0">
                <h2 class="h5 mb-3">Tráiler</h2>

                {{-- Si es un enlace de YouTube clásico, intentamos incrustarlo --}}
                @php
                    $embedUrl = $movie->trailer_url;

                    // Convertir https://www.youtube.com/watch?v=XXXX a https://www.youtube.com/embed/XXXX
                    if (str_contains($movie->trailer_url, 'watch?v=')) {
                        $embedUrl = str_replace('watch?v=', 'embed/', $movie->trailer_url);
                    }
                @endphp

                <div class="ratio ratio-16x9 mb-2">
                    <iframe
                        src="{{ $embedUrl }}"
                        title="YouTube video player"
                        frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                        allowfullscreen
                    ></iframe>
                </div>

                <a href="{{ $movie->trailer_url }}" class="btn btn-sm btn-outline-success" target="_blank" rel="noopener">
                    Abrir tráiler en YouTube
                </a>
            </div>
        @endif
    </div>
@endsection