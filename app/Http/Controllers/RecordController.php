<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Record;

class RecordController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function apiIndex()
    {
        $records = Record::with('figther')->get();

        return response()->json($records);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'ganadas' => 'required|string|max:255',
            'perdidas' => 'required|string|max:255',
            'figther_id' => 'required|integer|exists:figthers,id|unique:records,figther_id',
        ]);

        $record = Record::create($validated);

        return response()->json($record->load('figther'), 201);
    }

    public function apiStore(Request $request)
    {
        return $this->store($request);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Record  $Record
     * @return \Illuminate\Http\Response
     */
    public function apiShow($id)
    {
        $Record = Record::findOrFail($id);

        return response()->json($Record->load('figther'));
    }

    public function apiUpdate(Request $request, $id)
    {
        $Record = Record::findOrFail($id);

        $validated = $request->validate([
            'ganadas' => 'required|string|max:255',
            'perdidas' => 'required|string|max:255',
            'figther_id' => 'required|integer|exists:figthers,id|unique:records,figther_id,' . $Record->id,
        ]);

        $Record->update($validated);

        return response()->json($Record->fresh()->load('figther'));
    }

    public function apiDestroy($id)
    {
        $Record = Record::findOrFail($id);
        $Record->delete();

        return response()->json(['message' => 'Record eliminado correctamente.']);
    }
}
