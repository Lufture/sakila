<?php
namespace App\Http\Controllers;

use App\Models\Film;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FilmController extends Controller
{
    public function index()
    {
        $films = Film::orderBy('film_id')->paginate(10);
        return view('films.index', compact('films'));
    }

    public function create()
    {
        $languages = DB::table('language')->pluck('name', 'language_id');
        return view('films.create', compact('languages'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'release_year' => 'nullable|integer',
            'language_id' => 'required|integer',
            'rental_duration' => 'required|integer|min:1',
            'rental_rate' => 'required|numeric',
            'length' => 'nullable|integer',
            'replacement_cost' => 'required|numeric',
            'rating' => 'nullable|in:G,PG,PG-13,R,NC-17',
            'special_features' => 'nullable|string',
        ]);

        $data['last_update'] = now();
        Film::create($data);

        return redirect()->route('films.index')->with('success', 'Película creada correctamente.');
    }

    public function show(Film $film)
    {
        return view('films.show', compact('film'));
    }

    public function edit(Film $film)
    {
        $languages = DB::table('language')->pluck('name', 'language_id');
        return view('films.edit', compact('film', 'languages'));
    }

    public function update(Request $request, Film $film)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'release_year' => 'nullable|integer',
            'language_id' => 'required|integer',
            'rental_duration' => 'required|integer|min:1',
            'rental_rate' => 'required|numeric',
            'length' => 'nullable|integer',
            'replacement_cost' => 'required|numeric',
            'rating' => 'nullable|in:G,PG,PG-13,R,NC-17',
            'special_features' => 'nullable|string',
        ]);

        $data['last_update'] = now();
        $film->update($data);

        return redirect()->route('films.index')->with('success', 'Película actualizada correctamente.');
    }

    public function destroy(Film $film)
    {
        $film->delete();
        return redirect()->route('films.index')->with('success', 'Película eliminada.');
    }
}
