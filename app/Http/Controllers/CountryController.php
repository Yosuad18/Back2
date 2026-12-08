<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Country;

class CountryController extends Controller
{
    public function apiIndex()
    {
        // Trae la tienda con sus personas/empleados y sus mascotas asociadas
        $countries = country::all();

        return response()->json($countries);
    }
       
    /**
     * Store a newly created resource in storage.
     *
     * @return \Illuminate\Http\Response
     */

    public function store(Request $request)
    {
        $validated = $request->validate([
            // Ajustado a las columnas que definimos antes para countries
            'pais'     => 'required|string|max:150',
            'ciudad' => 'required|string|max:150',
        ]);

        $country = Country::create($validated);

        return response()->json($country, 201);
    }
    
    public function apiStore(Request $request)
    {
        return $this->store($request);
    }

     /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

    public function apiShow($id)
    {
        // Busca la tienda por ID cargando sus relaciones de personas y mascotas
        $country = Country::findOrFail($id);
        return response()->json($country);
    }

    public function apiUpdate(Request $request, $id)
    {
        $countries = Country::findOrFail($id);

        $validated = $request->validate([
            'pais'     => 'sometimes|required|string|max:150',
            'ciudad' => 'sometimes|required|string|max:150',
        ]);

        $countries->update($validated);

        return response()->json($countries->fresh());
    }

    public function apiDestroy($id)
    {
        $country = Country::findOrFail($id);
        $country->delete();

        return response()->json(['message' => 'Tienda eliminada correctamente'], 200);
    }
}
