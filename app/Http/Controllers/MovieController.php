<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;

class MovieController extends Controller
{
    // Mostrar todas las películas
    public function index()
    {
        $movies = Movie::all();
        return view('movies.index', compact('movies'));
    }

    // Formulario para crear película
    public function create()
    {
        return view('movies.create');
    }

    // Guardar película
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'director' => 'required',
            'genre' => 'nullable',
            'year' => 'nullable|integer',
            'trailer_url' => 'nullable|url',
            'description' => 'nullable'
        ]);

        Movie::create($request->all());

        return redirect('/movies')->with('success', 'Película agregada correctamente');
    }

    // Mostrar detalles
    public function show(Movie $movie)
    {
        return view('movies.show', compact('movie'));
    }

    // Formulario para editar película
    public function edit(Movie $movie)
    {
        return view('movies.edit', compact('movie'));
    }

    // Actualizar película
    public function update(Request $request, Movie $movie)
    {
        $request->validate([
            'title' => 'required',
            'director' => 'required'
        ]);

        $movie->update($request->all());

        return redirect('/movies')->with('success', 'Película actualizada');
    }

    // Eliminar película
    public function destroy(Movie $movie)
    {
        $movie->delete();

        return redirect('/movies')->with('success', 'Película eliminada');
    }
}