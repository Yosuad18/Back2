<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use Illuminate\Http\Request;
use Cloudinary\Cloudinary;

class PetController extends Controller
{
    public function apiIndex()
    {
        $Pet = Pet::all();

       return response()->json($Pet->load('shop'));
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
            'edad' => 'required|string|max:255',
            'shop_id' => 'nullable|exists:shops,id',
            'imagen' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $file = $request->file('imagen');

        $cloudinary = new Cloudinary([
            'cloud' => [
                'cloud_name' => config('services.cloudinary.cloud_name'),
                'api_key' => config('services.cloudinary.api_key'),
                'api_secret' => config('services.cloudinary.api_secret'),
            ],
            'url' => ['secure' => true],
        ]);

        $resultado = $cloudinary->uploadApi()->upload(
            $file->getRealPath(),
            [
                'folder' => 'api',
                'resource_type' => 'image',
            ]
        );

        $Pet = Pet::create([
            'nombre' => $validated['nombre'],
            'edad' => $validated['edad'],      
            'shop_id' => $validated['shop_id'] ?? null,
            'imagen_url' => $resultado['secure_url'],
            'imagen_public_id' => $resultado['public_id'],
        ]);

        return response()->json($Pet->load('shop'), 201);
    }

    public function apiStore(Request $request)
    {
        return $this->store($request);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Pet  $Pet
     * @return \Illuminate\Http\Response
     */
    public function apiShow($id)
    {
        $Pet = Pet::findOrFail($id);

        return response()->json($Pet->load('shop'));
    }

    public function apiUpdate(Request $request, $id)
    {
        $Pet = Pet::findOrFail($id);

        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'edad' => 'required|string|max:255',
            'shop_id' => 'nullable|exists:shops,id',
        ]);

        $Pet->update($validated);

        return response()->json($Pet->fresh()->load('shop'));
    }

    public function apiDestroy($id)
    {
        $Pet = Pet::findOrFail($id);
        $Pet->delete();

        return response()->json(['message' => 'Mascota eliminada correctamente.']);
    }
}
