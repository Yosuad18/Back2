<?php

namespace App\Http\Controllers;

use App\Models\Person;
use Illuminate\Http\Request;

class PersonController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function apiIndex()
    {
        $Person = Person::all();

        return response()->json($Person->load('pet'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'pet_id' => 'required|integer|exists:pets,id|unique:people,pet_id',
        ]);

        $Person = Person::create($validated);

        return response()->json($Person->load('pet'), 201);
    }

    public function apiStore(Request $request)
    {
        return $this->store($request);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Person  $Person
     * @return \Illuminate\Http\Response
     */
    public function apiShow($id)
    {
        $Person = Person::findOrFail($id);

        return response()->json($Person->load('pet'));
    }

    public function apiUpdate(Request $request, $id)
    {
        $Person = Person::findOrFail($id);

        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'pet_id' => 'required|integer|exists:pets,id|unique:people,pet_id,' . $Person->id,
        ]);

        $Person->update($validated);

        return response()->json($Person->fresh()->load('pet'));
    }

    public function apiDestroy($id)
    {
        $Person = Person::findOrFail($id);
        $Person->delete();

        return response()->json(['message' => 'Persona eliminada correctamente.']);
    }
}
