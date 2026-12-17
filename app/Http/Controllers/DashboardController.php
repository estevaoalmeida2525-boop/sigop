<?php

namespace App\Http\Controllers;

use App\Models\Alerta;
use App\Models\Obra;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $total_obras = Obra::count();
        $obras_em_andamento = Obra::where('estado', 'em_andamento')->count();
        $obras_concluidas = Obra::where('estado', 'concluida')->count();
        $obras_com_problemas = Alerta::where('status', 'ativo')->distinct('obra_id')->count('obra_id');

        $distribuicao_por_estado = Obra::selectRaw('estado, count(*) as count')
            ->groupBy('estado')
            ->pluck('count', 'estado');

        $obras_por_provincia = Obra::selectRaw('provincia, count(*) as count')
            ->groupBy('provincia')
            ->pluck('count', 'provincia');

        return response()->json([
            'total_obras' => $total_obras,
            'obras_em_andamento' => $obras_em_andamento,
            'obras_concluidas' => $obras_concluidas,
            'obras_com_problemas' => $obras_com_problemas,
            'distribuicao_por_estado' => $distribuicao_por_estado,
            'obras_por_provincia' => $obras_por_provincia,
        ]);
    }
}
