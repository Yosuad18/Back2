<?php

namespace App\Http\Controllers;

use App\Models\Figther;
use Illuminate\Http\Request;
use Cloudinary\Cloudinary;

class FigtherController extends Controller
{
    public function apiIndex()
    {
        $Figther = Figther::all();

       return response()->json($Figther->load('country'));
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
            'categoria' => 'required|string|max:255',
            'country_id' => 'required|exists:countries,id',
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

        $Figther = Figther::create([
            'nombre' => $validated['nombre'],
            'categoria' => $validated['categoria'],      
            'country_id' => $validated['country_id'] ?? null,
            'imagen_url' => $resultado['secure_url'],
            'imagen_public_id' => $resultado['public_id'],
        ]);

        return response()->json($Figther->load('country'), 201);
    }

    public function apiStore(Request $request)
    {
        return $this->store($request);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Figther  $Figther
     * @return \Illuminate\Http\Response
     */
    public function apiShow($id)
    {
        $Figther = Figther::findOrFail($id);

        return response()->json($Figther->load('country'));
    }

    public function apiUpdate(Request $request, $id)
    {
        $Figther = Figther::findOrFail($id);

        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'categoria' => 'required|string|max:255',
            'country_id' => 'required|exists:countries,id',
        ]);

        $Figther->update($validated);

        return response()->json($Figther->fresh()->load('country'));
    }

    public function apiDestroy($id)
    {
        $Figther = Figther::findOrFail($id);
        $Figther->delete();

        return response()->json(['message' => 'Peleador eliminada correctamente.']);
    }
}
