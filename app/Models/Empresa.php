<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Empresa extends Model
{
    protected $fillable = [
        'nome',
        'email',
        'telefone',
        'endereco',
        'status',
    ];

    public function obras(): HasMany
    {
        return $this->hasMany(Obra::class);
    }
}
