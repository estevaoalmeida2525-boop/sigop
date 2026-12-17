<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Inspecao extends Model
{
    protected $fillable = [
        'obra_id',
        'fiscal_id',
        'data',
        'resultado',
        'imagens',
        'notas',
    ];

    protected $casts = [
        'data' => 'date',
        'imagens' => 'array',
    ];

    public function obra(): BelongsTo
    {
        return $this->belongsTo(Obra::class);
    }

    public function fiscal(): BelongsTo
    {
        return $this->belongsTo(User::class, 'fiscal_id');
    }
}
