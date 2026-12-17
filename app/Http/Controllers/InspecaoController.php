<?php

namespace App\Http\Controllers;

use App\Models\Inspecao;
use App\Models\Obra;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class InspecaoController extends Controller
{
    public function index(Obra $obra)
    {
        return response()->json($obra->inspecoes->load('fiscal'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'obra_id' => 'required|exists:obras,id',
            'fiscal_id' => 'required|exists:users,id',
            'data' => 'required|date',
            'resultado' => 'required|in:aprovado,reprovado',
            'imagens' => 'nullable|array',
            'imagens.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'notas' => 'nullable|string',
        ]);

        $imagens = [];
        if ($request->hasFile('imagens')) {
            foreach ($request->file('imagens') as $image) {
                $path = $image->store('inspecoes', 'public');
                $imagens[] = $path;
            }
        }

        $inspecao = Inspecao::create([
            'obra_id' => $request->obra_id,
            'fiscal_id' => $request->fiscal_id,
            'data' => $request->data,
            'resultado' => $request->resultado,
            'imagens' => $imagens,
            'notas' => $request->notas,
        ]);

        return response()->json($inspecao, 201);
    }
}
