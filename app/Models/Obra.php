<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Obra extends Model
{
    protected $fillable = [
        'nome',
        'descricao',
        'provincia',
        'estado',
        'empresa_id',
        'latitude',
        'longitude',
        'data_inicio',
        'data_fim',
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'data_inicio' => 'date',
        'data_fim' => 'date',
    ];

    public function empresa(): BelongsTo
    {
        return $this->belongsTo(Empresa::class);
    }

    public function monitoramentos(): HasMany
    {
        return $this->hasMany(Monitoramento::class);
    }

    public function inspecoes(): HasMany
    {
        return $this->hasMany(Inspecao::class);
    }

    public function alertas(): HasMany
    {
        return $this->hasMany(Alerta::class);
    }
}
