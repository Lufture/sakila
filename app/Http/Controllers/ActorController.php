<?php
namespace App\Http\Controllers;

use App\Models\Actor;
use Illuminate\Http\Request;

class ActorController extends Controller
{
    public function index()
    {
        $actors = Actor::orderBy('actor_id')->paginate(10);
        return view('actors.index', compact('actors'));
    }

    public function create()
    {
        return view('actors.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'first_name' => 'required|string|max:45',
            'last_name'  => 'required|string|max:45',
        ]);

        $data['last_update'] = now();
        Actor::create($data);

        return redirect()->route('actors.index')->with('success', 'Actor creado correctamente.');
    }

    public function show(Actor $actor)
    {
        return view('actors.show', compact('actor'));
    }

    public function edit(Actor $actor)
    {
        return view('actors.edit', compact('actor'));
    }

    public function update(Request $request, Actor $actor)
    {
        $data = $request->validate([
            'first_name' => 'required|string|max:45',
            'last_name'  => 'required|string|max:45',
        ]);

        $data['last_update'] = now();
        $actor->update($data);

        return redirect()->route('actors.index')->with('success', 'Actor actualizado correctamente.');
    }

    public function destroy(Actor $actor)
    {
        $actor->delete();
        return redirect()->route('actors.index')->with('success', 'Actor eliminado.');
    }
}
