<?php

namespace App\Http\Controllers;

use App\Models\Shop;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function apiIndex()
    {
        // Trae la tienda con sus personas/empleados y sus mascotas asociadas
        $shops = Shop::all();

        return response()->json($shops);
    }
       
    /**
     * Store a newly created resource in storage.
     *
     * @return \Illuminate\Http\Response
     */

    public function store(Request $request)
    {
        $validated = $request->validate([
            // Ajustado a las columnas que definimos antes para shops
            'lugar'     => 'required|string|max:150',
            'direccion' => 'required|string|max:150',
        ]);

        $shop = Shop::create($validated);

        return response()->json($shop, 201);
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
        $shop = Shop::findOrFail($id);
        return response()->json($shop);
    }

    public function apiUpdate(Request $request, $id)
    {
        $shops = Shop::findOrFail($id);

        $validated = $request->validate([
            'lugar'     => 'sometimes|required|string|max:150',
            'direccion' => 'sometimes|required|string|max:150',
        ]);

        $shops->update($validated);

        return response()->json($shops->fresh());
    }

    public function apiDestroy($id)
    {
        $shop = Shop::findOrFail($id);
        $shop->delete();

        return response()->json(['message' => 'Tienda eliminada correctamente'], 200);
    }

}