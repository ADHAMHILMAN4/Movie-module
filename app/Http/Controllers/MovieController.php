<?php

namespace App\Http\Controllers;

use App\Models\movieModel;
use Illuminate\Http\Request;

class MovieController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view("movie.index");
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("movie.view");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'units' => 'required|integer|min:1',
            'screen_start' => 'required|date',
            'screen_end' => 'required|date|after:screen_start',
        ]);

        movieModel::create($validated);

        return redirect()->route('movies.index')
                         ->with('success', 'Movie ticket created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(movieModel $movieModel)
    {
        //
    }

    public function view($id)
{
    $movie = movieModel::findOrFail($id);

    return view('movie.edit', compact('movie'));
}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(movieModel $movieModel)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
public function update(Request $request, $id)
{
    $movie = movieModel::findOrFail($id);

    $movie->update($request->validate([
        'title' => 'required|string|max:255',
        'units' => 'required|integer|min:0',
        'screen_start' => 'required|date',
        'screen_end' => 'required|date|after:screen_start',
    ]));

    return redirect()->route('movies.index')->with('success', 'Movie updated successfully.');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(movieModel $movieModel)
    {
        //
    }
}
