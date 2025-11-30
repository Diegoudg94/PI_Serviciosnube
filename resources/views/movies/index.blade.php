@extends('layouts.app')

@section('content')
    <h1 class="h3 mb-3">PI Películas y Tráilers</h1>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('movies.create') }}" class="btn btn-primary mb-3">
        Agregar nueva película
    </a>

    @if($movies->count() === 0)
        <p>No hay películas registradas todavía.</p>
    @else
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
            @foreach ($movies as $movie)
                <div class="col">
                    <div class="card h-100">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">{{ $movie->title }}</h5>
                            <p class="card-text mb-1"><strong>Director:</strong> {{ $movie->director }}</p>

                            @if($movie->genre)
                                <p class="card-text mb-1"><strong>Género:</strong> {{ $movie->genre }}</p>
                            @endif

                            @if($movie->year)
                                <p class="card-text mb-1"><strong>Año:</strong> {{ $movie->year }}</p>
                            @endif

                            @if($movie->description)
                                <p class="card-text mt-2">{{ $movie->description }}</p>
                            @endif

                            <div class="mt-auto d-flex gap-2 flex-wrap">
                                <a href="{{ route('movies.show', $movie) }}" class="btn btn-sm btn-outline-primary">
                                    Ver detalles
                                </a>

                                @if($movie->trailer_url)
                                    <a href="{{ $movie->trailer_url }}"
                                       class="btn btn-sm btn-outline-success"
                                       target="_blank" rel="noopener">
                                        Ver tráiler (YouTube)
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection