<?php

namespace App\Http\Controllers;

use App\Models\Alerta;
use Illuminate\Http\Request;

class AlertaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Alerta::with('obra')->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'obra_id' => 'required|exists:obras,id',
            'tipo' => 'required|in:atraso,degradacao,garantia',
            'mensagem' => 'required|string',
            'status' => 'in:ativo,resolvido',
            'data' => 'required|date',
        ]);

        $alerta = Alerta::create($request->all());

        return response()->json($alerta, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Alerta $alerta)
    {
        return response()->json($alerta->load('obra'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Alerta $alerta)
    {
        $request->validate([
            'tipo' => 'in:atraso,degradacao,garantia',
            'mensagem' => 'string',
            'status' => 'in:ativo,resolvido',
            'data' => 'date',
        ]);

        $alerta->update($request->all());

        return response()->json($alerta);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Alerta $alerta)
    {
        $alerta->delete();

        return response()->json(['message' => 'Alerta deleted']);
    }
}
