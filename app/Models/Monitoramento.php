<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Monitoramento extends Model
{
    protected $fillable = [
        'obra_id',
        'data',
        'qualidade',
        'degradacao',
        'notas',
    ];

    protected $casts = [
        'data' => 'date',
    ];

    public function obra(): BelongsTo
    {
        return $this->belongsTo(Obra::class);
    }
}
