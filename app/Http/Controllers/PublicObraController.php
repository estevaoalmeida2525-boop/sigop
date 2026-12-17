<?php

namespace App\Http\Controllers;

use App\Models\Obra;
use Illuminate\Http\Request;

class PublicObraController extends Controller
{
    public function index()
    {
        return response()->json(Obra::select('id', 'nome', 'provincia', 'estado', 'latitude', 'longitude')->get());
    }

    public function show(Obra $obra)
    {
        return response()->json($obra->only(['id', 'nome', 'descricao', 'provincia', 'estado', 'latitude', 'longitude', 'data_inicio', 'data_fim']));
    }
}
