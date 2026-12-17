<?php

namespace App\Http\Controllers;

use App\Models\Monitoramento;
use App\Models\Obra;
use Illuminate\Http\Request;

class MonitoramentoController extends Controller
{
    public function index(Obra $obra)
    {
        return response()->json($obra->monitoramentos);
    }

    public function store(Request $request)
    {
        $request->validate([
            'obra_id' => 'required|exists:obras,id',
            'data' => 'required|date',
            'qualidade' => 'nullable|integer|min:1|max:10',
            'degradacao' => 'nullable|in:baixa,media,alta',
            'notas' => 'nullable|string',
        ]);

        $monitoramento = Monitoramento::create($request->all());

        return response()->json($monitoramento, 201);
    }
}
