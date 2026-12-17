<?php

use App\Http\Controllers\AlertaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmpresaController;
use App\Http\Controllers\InspecaoController;
use App\Http\Controllers\MonitoramentoController;
use App\Http\Controllers\ObraController;
use App\Http\Controllers\PublicObraController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Auth routes
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);
Route::middleware('auth:sanctum')->get('/me', [AuthController::class, 'me']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // Users
    Route::apiResource('users', UserController::class)->only(['index', 'store']);

    // Empresas
    Route::apiResource('empresas', EmpresaController::class);

    // Obras
    Route::apiResource('obras', ObraController::class);

    // Monitoramento
    Route::get('/obras/{obra}/monitoramento', [MonitoramentoController::class, 'index']);
    Route::post('/monitoramento', [MonitoramentoController::class, 'store']);

    // Inspections
    Route::get('/obras/{obra}/inspecoes', [InspecaoController::class, 'index']);
    Route::post('/inspecoes', [InspecaoController::class, 'store']);

    // Alertas
    Route::apiResource('alertas', AlertaController::class);

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index']);
});

// Public routes
Route::get('/public/obras', [PublicObraController::class, 'index']);
Route::get('/public/obras/{obra}', [PublicObraController::class, 'show']);