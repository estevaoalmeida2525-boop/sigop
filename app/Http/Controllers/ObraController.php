<?php

namespace App\Http\Controllers;

use App\Models\Obra;
use Illuminate\Http\Request;

class ObraController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Obra::with('empresa');

        if ($request->has('provincia')) {
            $query->where('provincia', $request->provincia);
        }

        if ($request->has('estado')) {
            $query->where('estado', $request->estado);
        }

        if ($request->has('empresa_id')) {
            $query->where('empresa_id', $request->empresa_id);
        }

        return response()->json($query->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
            'descricao' => 'nullable|string',
            'provincia' => 'required|string|max:255',
            'estado' => 'in:planejada,em_andamento,concluida,suspensa,cancelada',
            'empresa_id' => 'required|exists:empresas,id',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'data_inicio' => 'nullable|date',
            'data_fim' => 'nullable|date|after_or_equal:data_inicio',
        ]);

        $obra = Obra::create($request->all());

        return response()->json($obra, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Obra $obra)
    {
        return response()->json($obra->load('empresa'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Obra $obra)
    {
        $request->validate([
            'nome' => 'string|max:255',
            'descricao' => 'nullable|string',
            'provincia' => 'string|max:255',
            'estado' => 'in:planejada,em_andamento,concluida,suspensa,cancelada',
            'empresa_id' => 'exists:empresas,id',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'data_inicio' => 'nullable|date',
            'data_fim' => 'nullable|date|after_or_equal:data_inicio',
        ]);

        $obra->update($request->all());

        return response()->json($obra);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Obra $obra)
    {
        $obra->delete();

        return response()->json(['message' => 'Obra deleted']);
    }
}
